<?php

namespace App\Http\Livewire\Corridors;

use App\Models\Corridor;
use Livewire\Component;

/**
 * Trips for a corridor.
 *
 * This file used to declare App\Http\Livewire\Routes\Trips (a copy of the
 * route trips component), which clashed with the real Routes\Trips class and
 * crashed any request where Livewire loaded every component (for example the
 * Accounts Receivable page). Trips are not linked to corridors, so the list is
 * empty; the component only has to render without errors.
 */
class Trips extends Component
{
    public $corridor_id;

    public function mount($id = null)
    {
        $this->corridor_id = $id;
    }

    public function exportTripsCSV()
    {
        return null;
    }

    public function exportTripsPDF()
    {
        return null;
    }

    public function exportTripsExcel()
    {
        return null;
    }

    public function render()
    {
        $corridor = $this->corridor_id ? Corridor::find($this->corridor_id) : null;

        return view('livewire.corridors.trips', [
            'route' => $corridor ?? new Corridor(),
            'trips' => collect(),
        ]);
    }
}
