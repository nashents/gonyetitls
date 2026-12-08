<?php

namespace App\Mail;

use App\Models\DriverTripCapture;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Tells capture reviewers a driver captured a trip (DriverTripCaptureNotifier).
 * Not queued, so it goes out even without a queue worker. Never name
 * properties $from / $to (Mailable uses them).
 */
class DriverTripCapturedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $company;
    public $capture;

    public function __construct($company, DriverTripCapture $capture)
    {
        $this->company = $company;
        $this->capture = $capture;
    }

    public function build()
    {
        $driver = $this->capture->driver?->employee;
        $driverName = trim(($driver->name ?? '') . ' ' . ($driver->surname ?? '')) ?: 'A driver';

        $mail = $this->view('emails.driver_trip_captured', [
                'company' => $this->company,
                'capture' => $this->capture,
                'driverName' => $driverName,
            ])
            ->subject("Trip captured by {$driverName} ({$this->capture->reference}) - review needed");

        if ($this->company && $this->company->noreply) {
            $mail->from($this->company->noreply, $this->company->name);
        }

        return $mail;
    }
}
