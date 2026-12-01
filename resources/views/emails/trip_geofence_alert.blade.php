@extends('layouts.emails')
@section('title')
Trip Location Alert | {{$company->name}}
@endsection
@section('heading')
Trip Location Alert
@endsection
@section('content')
@php
    $truck = $trip->horse?->registration_number ?? $trip->vehicle?->registration_number;
    $driver = $trip->driver?->employee ? trim($trip->driver->employee->name . ' ' . $trip->driver->employee->surname) : null;
    $mapUrl = ($event->latitude && $event->longitude)
        ? 'https://www.google.com/maps?q=' . $event->latitude . ',' . $event->longitude
        : null;
@endphp
<p style="margin:0 0 18px 0;">
    <strong>{{ $truck ?? 'The truck' }}</strong> has reached the {{ strtolower($event->type_label) }}
    <strong>{{ $event->point_name }}</strong>.
</p>
@if ($event->status_to)
<p style="margin:0 0 18px 0;padding:10px 12px;background:#eef6ff;border-left:4px solid #2471a3;">
    Trip status was updated automatically from <strong>{{ $event->status_from }}</strong> to <strong>{{ $event->status_to }}</strong>.
</p>
@endif

@include('emails.partials.details', ['rows' => [
    'Trip' => $trip->trip_number ?? $trip->id,
    'Truck' => $truck,
    'Driver' => $driver,
    'Customer' => $trip->customer?->name,
    $event->type_label => $event->point_name,
    'Arrived' => $event->arrived_at?->format('d M Y H:i'),
    'Distance from point' => $event->distance_m !== null ? number_format($event->distance_m) . ' m' : null,
    'Trip status' => $trip->trip_status,
]])

@include('emails.partials.button', ['url' => route('trips.show', $trip->id), 'label' => 'View Trip'])

@if ($mapUrl)
    <p style="margin:12px 0 0 0;font-size:13px;"><a href="{{ $mapUrl }}" target="_blank" style="color:#1a56db;">See the truck's position on Google Maps</a></p>
@endif

<p style="margin:24px 0 0 0;font-size:12px;color:#777777;">
    You get this email because you created this trip or are set up to receive Trip Location Alerts. Each point alerts once per trip.
</p>
@endsection
