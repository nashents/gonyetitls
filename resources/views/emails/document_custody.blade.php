@extends('layouts.emails')
@section('title')
{{ $headline }} | {{ $company->name ?? config('app.name') }}
@endsection
@section('heading')
{{ $headline }}
@endsection
@section('content')
@php
    $m = $movement;
    $doc = $m->document;
    $forClient = in_array($event, ['client_review', 'client_withdrawn']);
    $clientAnswered = $m->respondedInPortal();

    if ($forClient) {
        // What the client sees: no internal desks, conditions or staff notes beyond the message to them.
        $rows = [
            'Document' => $doc->title,
            'Sent by' => $m->fromLabel() . ($company ? ', ' . $company->name : ''),
            'Sent on' => optional($m->handed_over_at)->format('d M Y H:i'),
            'Purpose' => $m->purpose,
            'Please respond by' => optional($m->respond_by)->format('d M Y'),
            'Message' => $m->handover_notes,
        ];
    } else {
        $rows = [
            'Document' => $doc->title,
            'From' => $m->fromLabel(),
            'To' => $m->toLabel(),
            'Handed over' => optional($m->handed_over_at)->format('d M Y H:i'),
            'Location' => $m->location,
            'Purpose' => $m->purpose,
            'Condition at hand-over' => $m->handover_condition,
            'Hand-over notes' => $m->handover_notes,
        ];
        if ($clientAnswered) {
            $rows['Client decision'] = $m->reviewLabel();
            $rows['Responded'] = optional($m->received_at)->format('d M Y H:i');
            $rows['Client comments'] = $m->receipt_notes;
            $rows['Marked-up copy'] = $m->receipt_file ? 'Attached in the system' : null;
        } elseif (in_array($event, ['received', 'rejected'])) {
            $rows[$event === 'received' ? 'Received' : 'Rejected'] = optional($m->received_at)->format('d M Y H:i');
            if ($event === 'received') { $rows['Condition on receipt'] = $m->receipt_condition; }
            $rows[$event === 'received' ? 'Receipt notes' : 'Reason'] = $m->receipt_notes;
        }
    }
@endphp
<p style="margin:0 0 14px 0;">Hi {{ $recipientName }},</p>
<p style="margin:0 0 14px 0;">
    @if ($event === 'client_review')
        <strong>{{ $m->fromLabel() }}</strong> has sent you <strong>{{ $doc->title }}</strong> for your comments and review. Please open it in the Customer Portal, then approve it or tell us what needs to change.
    @elseif ($event === 'client_withdrawn')
        The review request for <strong>{{ $doc->title }}</strong> has been withdrawn. You do not need to respond to it.
    @elseif ($clientAnswered && $event === 'received')
        <strong>{{ $m->toLabel() }}</strong> has <strong style="color:#16a34a;">approved</strong> <strong>{{ $doc->title }}</strong> in the Customer Portal.
    @elseif ($clientAnswered && $event === 'rejected')
        <strong>{{ $m->toLabel() }}</strong> has <strong style="color:#c0392b;">requested changes</strong> to <strong>{{ $doc->title }}</strong>. Their comments are below. The document is back with {{ $m->fromLabel() }} to update and send again.
    @elseif ($event === 'handed_over')
        <strong>{{ $m->fromLabel() }}</strong> has handed <strong>{{ $doc->title }}</strong> over to you. Please confirm you have received it, and in what condition, by signing for it in the system.
    @elseif ($event === 'received')
        <strong>{{ $m->toLabel() }}</strong> has confirmed receipt of <strong>{{ $doc->title }}</strong>.
    @elseif ($event === 'rejected')
        <strong>{{ $m->toLabel() }}</strong> has <strong style="color:#c0392b;">rejected</strong> the hand-over of <strong>{{ $doc->title }}</strong>. The document is still recorded as being with {{ $m->fromLabel() }}.
    @elseif ($event === 'cancelled')
        The hand-over of <strong>{{ $doc->title }}</strong> from {{ $m->fromLabel() }} to you has been cancelled. You do not need to sign for it.
    @endif
</p>
@include('emails.partials.details', ['rows' => $rows])
@include('emails.partials.button', ['url' => $actionUrl, 'label' => $actionLabel])
<p style="margin:10px 0 0 0;font-size:12px;color:#777777;">
    @if ($forClient)
        You will be asked to sign in to the Customer Portal with your email and PIN first.
    @else
        You will be asked to log in first if you are not signed in.
    @endif
</p>
@endsection
