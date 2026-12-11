<?php

namespace App\Http\Livewire\Portal;

use App\Models\TripStatus;
use App\Support\CustomerPortal;
use Livewire\Component;

/**
 * Customer Portal > Trip tracking page. Shows operational details only:
 * never rates, freight, costs or internal comments.
 */
class TripShow extends Component
{
    public $tripId;

    public function mount($tripId)
    {
        // Re-scoped to the signed-in customer (defense in depth with the controller).
        $this->tripId = CustomerPortal::trips()->findOrFail((int) $tripId)->id;
    }

    public function render()
    {
        $trip = CustomerPortal::trips()
            ->with([
                'fromDestination.country', 'toDestination.country',
                'loading_point:id,name', 'offloading_point:id,name',
                'horse:id,registration_number,fleet_number', 'trailers:trailers.id,trailers.registration_number',
                'cargo:id,name', 'units_of_measure:id,name,abbreviation',
                'driver.employee:id,name,surname',
            ])
            ->findOrFail($this->tripId);

        $statuses = TripStatus::withoutGlobalScopes()
            ->where('trip_id', $trip->id)
            ->whereNull('deleted_at')
            ->orderByDesc('date')->orderByDesc('id')
            ->get(['id', 'status', 'date', 'description']);

        return view('livewire.portal.trip-show', [
            'trip' => $trip,
            'statuses' => $statuses,
        ]);
    }
}
