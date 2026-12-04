<?php

namespace App\Http\Livewire\GoodsReceiveds;

use App\Models\GoodsReceived;
use App\Services\GoodsReceiveds\GoodsReceivedDispatchStatus;
use Livewire\Component;

/**
 * View-only modal (placed once per GRV list page) showing, per received item,
 * what has been dispatched, on which dispatch numbers, and what is left.
 */
class DispatchStatus extends Component
{
    public $goods_received_id;

    protected $listeners = ['showGrvDispatchStatus' => 'open'];

    public function open($id)
    {
        $this->goods_received_id = $id;
        $this->dispatchBrowserEvent('show-grvDispatchStatusModal');
    }

    public function render()
    {
        $grv = $this->goods_received_id
            ? GoodsReceived::withTrashed()->find($this->goods_received_id)
            : null;

        return view('livewire.goods-receiveds.dispatch-status', [
            'grv' => $grv,
            'rows' => $grv ? app(GoodsReceivedDispatchStatus::class)->forGoodsReceived($grv) : collect(),
        ]);
    }
}
