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
 * "Reverse items" modal, placed once per GRV list page: tick the wrong items,
 * see exactly which dispatch lines hold them, and reverse those lines + items.
 */
class ItemReversal extends Component
{
    public $goods_received_id;
    public $selected = [];
    public $comments;

    protected $listeners = ['openGrvItemReversal' => 'open'];

    public function open($id)
    {
        $this->resetErrorBag();
        $this->goods_received_id = $id;
        $this->selected = [];
        $this->comments = null;
        $this->dispatchBrowserEvent('show-grvItemReversalModal');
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
            app(GoodsReceivedItemReversalService::class)->reverse($grv, $this->selected, $this->comments, Auth::id());
        } catch (ValidationException $e) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => collect($e->errors())->flatten()->implode(' ')]);
            return;
        } catch (\Throwable $e) {
            report($e);
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => $e->getMessage()]);
            return;
        }

        $message = 'Items reversed: their dispatch lines were taken back, the items left stock and the supplier bill was reposted.';
        if ($grv->sageMapping()->exists()) {
            $message .= ' This GRV was synced to Sage: adjust the receipt in Sage by hand.';
        }
        session()->flash('success', $message);

        return redirect(url()->previous());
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
                $items[] = [
                    'key' => $column . ':' . $model->id,
                    'label' => $grvReversal->label($model),
                    'serial' => $model->serial_number ?? null,
                    'qty' => $model->qty ?? 1,
                    'balance' => $model->balance,
                    'amount' => $model->subtotal,
                ];
            }
            $models = ['inventories' => \App\Models\Inventory::class, 'tyres' => \App\Models\Tyre::class, 'assets' => \App\Models\Asset::class];
            $reversed = GoodsReceivedItemReversal::with('user')->where('goods_received_id', $grv->id)->get()
                ->map(function ($r) use ($models, $grvReversal) {
                    $model = isset($models[$r->item_type]) ? $models[$r->item_type]::withTrashed()->find($r->item_id) : null;
                    return [
                        'label' => $model ? $grvReversal->label($model) : "{$r->item_type} #{$r->item_id}",
                        'qty' => (float) $r->qty,
                        'amount' => (float) $r->amount,
                        'date' => optional($r->created_at)->format('Y-m-d'),
                        'by' => $r->user ? trim($r->user->name . ' ' . $r->user->surname) : '',
                        'comments' => $r->comments,
                    ];
                });
            if ($this->selected) {
                $preview = app(GoodsReceivedItemReversalService::class)->preview($grv, $this->selected);
            }
        }

        return view('livewire.goods-receiveds.item-reversal', compact('grv', 'items', 'reversed', 'preview'));
    }
}
