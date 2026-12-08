@extends('layouts.emails')
@section('title')
Trip Captured by Driver | {{ $company->name ?? '' }}
@endsection
@section('heading')
Trip Captured by Driver
@endsection
@section('content')
<p style="margin:0 0 14px 0;">
    <strong>{{ $driverName }}</strong> captured a trip that needs review. Create the trip (add rates and freight) or reject the capture.
</p>
@include('emails.partials.details', ['rows' => array_merge([
    'Reference' => $capture->reference,
    'Driver' => $driverName,
    'Horse' => $capture->horse ? \App\Support\FleetIdentifier::label($capture->horse) : null,
    'Trailer(s)' => $capture->trailers()->map(fn ($t) => \App\Support\FleetIdentifier::label($t))->implode(', ') ?: null,
    'Client' => $capture->customerLabel() . (! $capture->customer_id && $capture->customer_name ? ' (not in customer list)' : ''),
    'Cargo' => $capture->cargoLabel() . ($capture->cargoTypeLabel() ? ' (' . $capture->cargoTypeLabel() . ')' : ''),
    'From' => $capture->fromLabel(),
    'To' => $capture->toLabel(),
    'Loading date' => optional($capture->start_date)->format('d M Y'),
    'Offloaded' => $capture->offloaded ? 'Yes, ' . optional($capture->end_date)->format('d M Y') : 'Not yet',
], $capture->measureRows(), [
    'POD number(s)' => $capture->pod_numbers,
    'POD files' => count($capture->attachments ?? []) ? count($capture->attachments) . ' attached in the system' : null,
    'Driver notes' => $capture->notes,
])])
@include('emails.partials.button', ['url' => route('trip_captures.index'), 'label' => 'Open Driver Captures'])
<p style="margin:20px 0 0 0;font-size:12px;color:#777777;">
    You get this email because you can authorize trips.
</p>
@endsection
