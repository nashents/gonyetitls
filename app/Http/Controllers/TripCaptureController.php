<?php

namespace App\Http\Controllers;

/**
 * Trips > Capture Trip (drivers) / Driver Captures (reviewers). Access rules
 * live in App\Http\Livewire\TripCaptures\Index.
 */
class TripCaptureController extends Controller
{
    public function index()
    {
        return view('trip_captures.index');
    }
}
