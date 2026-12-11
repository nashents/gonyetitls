<?php

namespace App\Http\Livewire\Products;

use App\Models\Asset;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Tyre;
use Livewire\Component;

class Items extends Component
{
    public $product;
    public $department;
    public $items;

    public function mount($id, $department){

        $this->product = Product::find($id);
        $this->department = $department;



    }

    /** Deleting every inventory item of a product is for is_admin users only. */
    private function denyUnlessAdmin(): bool
    {
        if (\Illuminate\Support\Facades\Auth::user()?->is_admin()) {
            return false;
        }
        $this->dispatchBrowserEvent('hide-removeModal');
        $this->dispatchBrowserEvent('alert', [
            'type' => 'error',
            'message' => \App\Support\Localization::msg("Only an admin can delete all inventory items."),
        ]);

        return true;
    }

    public function deleteShow(){
        if ($this->denyUnlessAdmin()) {
            return;
        }
        $this->dispatchBrowserEvent('show-removeModal');
    }

    public function deleteItems(){
        if ($this->denyUnlessAdmin()) {
            return;
        }

        if (!empty($this->items)) {
            foreach ($this->items as $item) {
                $item->delete();
            }
        }

        $this->dispatchBrowserEvent('hide-removeModal');
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("All Inventory Items Deleted Successfully!!")
        ]);
    }
    public function render()
    {
        $map = [
            'tyre' => Tyre::class,
            'inventory' => Inventory::class,
            'asset' => Asset::class,
        ];

        $model = $map[$this->department] ?? null;

        // Tyre has no rack/bin relation — only eager-load what the model actually has.
        $with = [
            'product.brand', 'product.category', 'product.category_value',
            'store', 'currency',
            'goods_received',
            // Only lines that still hold stock: a GRV item reversal (or a dispatch
            // line reversal) stamps reversed_at, and a reversed/rejected dispatch
            // never took the item out of stores.
            'dispatch_items' => fn ($q) => $q->whereNull('reversed_at')
                ->whereHas('dispatch', fn ($d) => $d->whereNull('reversed_at')
                    ->where(fn ($a) => $a->whereNull('authorization')->orWhere('authorization', '!=', 'rejected')))
                ->orderBy('id'),
            'dispatch_items.dispatch',
        ];
        if ($this->department !== 'tyre') {
            $with[] = 'rack';
            $with[] = 'bin';
        }

        // Every instance regardless of stock/disposed status — this list exists to
        // trace a product's full history (received via which GRV, dispatched where),
        // so hiding out-of-stock/disposed rows would defeat the point.
        $this->items = $model
            ? $model::where('product_id', $this->product->id)
                ->with($with)
                ->orderByDesc('created_at')
                ->get()
            : collect();

        return view('livewire.products.items',[
            'items' => $this->items
        ]);
    }
}
