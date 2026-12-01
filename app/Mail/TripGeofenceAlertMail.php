<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * "Truck reached a loading point / offloading point / border / milestone"
 * (TripGeofenceService). Not queued: it is sent from a background process
 * already and must not depend on a queue worker running.
 */
class TripGeofenceAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $company;
    public $event;
    public $trip;

    public function __construct($company, $event, $trip)
    {
        $this->company = $company;
        $this->event = $event;
        $this->trip = $trip;
    }

    public function build()
    {
        $truck = $this->trip->horse?->registration_number ?? $this->trip->vehicle?->registration_number ?? 'Truck';

        return $this->view('emails.trip_geofence_alert')
            ->from($this->company->noreply)
            ->subject("{$truck} reached {$this->event->type_label}: {$this->event->point_name} (Trip " . ($this->trip->trip_number ?? $this->trip->id) . ')');
    }
}
