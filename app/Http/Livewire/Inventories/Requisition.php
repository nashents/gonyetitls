<?php

namespace App\Http\Livewire\Inventories;

use Livewire\Component;

class Requisition extends Component
{
    public function render()
    {
        // The view lists $inventories; this unfinished screen never passed it.
        return view('livewire.inventories.requisition', ['inventories' => collect()]);
    }
}
