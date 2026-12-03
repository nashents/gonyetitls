@extends('layouts.emails')
@section('title')
Maintenance Reminders | {{$company->name}}
@endsection
@section('heading')
Maintenance Reminders
@endsection
@section('content')
@php
    $groups = [
        'overdue' => ['label' => 'Overdue', 'color' => '#c0392b'],
        'due_soon' => ['label' => 'Due soon', 'color' => '#d35400'],
    ];
    $byStatus = collect($reminders)->groupBy('status');
@endphp
<p style="margin:0 0 18px 0;">These Maintenance Planner items need attention as of {{ now()->format('d M Y') }}.</p>

@foreach ($groups as $status => $meta)
    @if ($byStatus->has($status))
        <p style="margin:16px 0 6px 0;font-weight:bold;color:{{ $meta['color'] }};">
            {{ $meta['label'] }} ({{ $byStatus[$status]->count() }})
        </p>
        <table role="presentation" style="width:100%;border-collapse:collapse;font-size:13px;">
            @foreach ($byStatus[$status] as $reminder)
                <tr>
                    <td style="padding:6px 8px;border-bottom:1px solid #eef0f3;white-space:nowrap;vertical-align:top;font-weight:bold;">{{ $reminder['unit'] }}</td>
                    <td style="padding:6px 8px;border-bottom:1px solid #eef0f3;">{{ $reminder['item'] }}</td>
                    <td style="padding:6px 8px;border-bottom:1px solid #eef0f3;white-space:nowrap;color:{{ $meta['color'] }};">{{ $reminder['remaining'] }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@endforeach

@include('emails.partials.button', ['url' => route('maintenance_schedules.index'), 'label' => 'Open Maintenance Planning'])

<p style="margin:24px 0 0 0;font-size:12px;color:#777777;">
    When the work is done, close the job card and tick the item, or use Mark Done on Maintenance Planning. You get this email because you head the Workshop department or are set up to receive Maintenance Reminders. It is sent at most once a day.
</p>
@endsection
