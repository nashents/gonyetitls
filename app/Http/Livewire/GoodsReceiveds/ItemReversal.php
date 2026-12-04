<?php

namespace App\Http\Livewire\GoodsReceiveds;

use App\Models\GoodsReceived;
use App\Models\GoodsReceivedItemReversal;
use App\Services\GoodsReceiveds\GoodsReceivedItemReversalService;
use App\Services\GoodsReceiveds\GoodsReceivedReversalService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

/**
 * "Reverse items" modal, placed once per GRV list page: tick the wrong items, say how
 * many of each to reverse, tick the dispatch lines (trucks) the wrong goods come back
 * from, and reverse just those lines + that quantity.
 *
 * Row keys are wire-safe ("i12" = inventory 12, "t5" = tyre, "a3" = asset); the
 * service uses "inventory_id:12".
 */
class ItemReversal extends Component
{
    private const PREFIX = ['i' => 'inventory_id', 't' => 'tyre_id', 'a' => 'asset_id'];

    public $goods_received_id;
    public $selected = [];   // row keys
    public $qty = [];        // row key => qty to reverse
    public $lines = [];      // row key => [dispatch_item ids ticked]
    public $comments;

    protected $listeners = ['openGrvItemReversal' => 'open'];

    public function open($id)
    {
        $this->resetErrorBag();
        $this->goods_received_id = $id;
        $this->selected = [];
        $this->qty = [];
        $this->lines = [];
        $this->comments = null;
        $this->dispatchBrowserEvent('show-grvItemReversalModal');
    }

    /** A newly ticked item starts as "the whole item, from every dispatch line". */
    public function updatedSelected()
    {
        $grv = GoodsReceived::find($this->goods_received_id);
        if (!$grv) {
            return;
        }
        $fresh = array_diff($this->selected, array_keys($this->qty));
        if ($fresh) {
            $preview = app(GoodsReceivedItemReversalService::class)->preview($grv, array_map([$this, 'serviceKey'], array_values($fresh)));
            foreach ($fresh as $rowKey) {
                $p = $preview[$this->serviceKey($rowKey)] ?? null;
                if ($p) {
                    $this->qty[$rowKey] = $this->fmt($p['received']);
                    $this->lines[$rowKey] = array_map('strval', array_column($p['lines'], 'id'));
                }
            }
        }
        // Forget unticked items.
        $this->qty = array_intersect_key($this->qty, array_flip($this->selected));
        $this->lines = array_intersect_key($this->lines, array_flip($this->selected));
    }

    public function reverse()
    {
        $this->validate([
            'selected' => 'required|array|min:1',
            'comments' => 'required|string|min:3',
        ], [
            'selected.required' => 'Tick the items to reverse.',
            'comments.required' => 'Please explain why these items are being reversed.',
        ]);

        $grv = GoodsReceived::findOrFail($this->goods_received_id);

        try {
            app(GoodsReceivedItemReversalService::class)->reverse($grv, $this->selection(), $this->comments, Auth::id());
        } catch (ValidationException $e) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => collect($e->errors())->flatten()->implode(' ')]);
            return;
        } catch (\Throwable $e) {
            report($e);
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => $e->getMessage()]);
            return;
        }

        $message = 'Items reversed: the ticked dispatch lines were taken back, the reversed quantity left stock and the supplier bill was reposted.';
        if ($grv->sageMapping()->exists()) {
            $message .= ' This GRV was synced to Sage: adjust the receipt in Sage by hand.';
        }
        session()->flash('success', $message);

        return redirect(url()->previous());
    }

    /** Service selection: "inventory_id:12" => ['qty' => .., 'lines' => [..]]. */
    private function selection(): array
    {
        $out = [];
        foreach ($this->selected as $rowKey) {
            $out[$this->serviceKey($rowKey)] = [
                'qty' => $this->qty[$rowKey] ?? null,
                'lines' => array_map('intval', $this->lines[$rowKey] ?? []),
            ];
        }

        return $out;
    }

    private function serviceKey(string $rowKey): string
    {
        return (self::PREFIX[$rowKey[0]] ?? 'inventory_id') . ':' . substr($rowKey, 1);
    }

    private function rowKey(string $column, int $id): string
    {
        return array_search($column, self::PREFIX, true) . $id;
    }

    private function fmt($n): string
    {
        return rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
    }

    public function render()
    {
        $grv = $this->goods_received_id ? GoodsReceived::find($this->goods_received_id) : null;
        $items = [];
        $reversed = collect();
        $preview = [];

        if ($grv) {
            $grvReversal = app(GoodsReceivedReversalService::class);
            foreach ($grvReversal->items($grv) as [$column, $model]) {
                $received = $column === 'tyre_id' ? 1
                    : (float) ($model->qty ?? 1) * (($column === 'inventory_id' && is_numeric($model->weight) && (float) $model->weight > 0) ? (float) $model->weight : 1);
                $items[] = [
                    'key' => $this->rowKey($column, $model->id),
                    'label' => $grvReversal->label($model),
                    'serial' => $model->serial_number ?? null,
                    'received' => $received,
                    'balance' => $model->balance,
                    'amount' => (float) $model->subtotal,
                    'can_split' => $column !== 'tyre_id' && $received > 1,
                ];
            }

            $models = ['inventories' => \App\Models\Inventory::class, 'tyres' => \App\Models\Tyre::class, 'assets' => \App\Models\Asset::class];
            $reversed = GoodsReceivedItemReversal::with('user')->where('goods_received_id', $grv->id)->get()
                ->map(function ($r) use ($models, $grvReversal) {
                    $model = isset($models[$r->item_type]) ? $models[$r->item_type]::withTrashed()->find($r->item_id) : null;
                    return [
                        'label' => $model ? $grvReversal->label($model) : "{$r->item_type} #{$r->item_id}",
                        'qty' => (float) $r->qty,
                        'full' => (bool) $r->full,
                        'amount' => (float) $r->amount,
                        'date' => optional($r->created_at)->format('Y-m-d'),
                        'by' => $r->user ? trim($r->user->name . ' ' . $r->user->surname) : '',
                        'comments' => $r->comments,
                    ];
                });

            if ($this->selected) {
                $byService = app(GoodsReceivedItemReversalService::class)->preview($grv, $this->selection());
                foreach ($this->selected as $rowKey) {
                    if (isset($byService[$this->serviceKey($rowKey)])) {
                        $preview[$rowKey] = $byService[$this->serviceKey($rowKey)];
                    }
                }
            }
        }

        return view('livewire.goods-receiveds.item-reversal', compact('grv', 'items', 'reversed', 'preview'));
    }
}
