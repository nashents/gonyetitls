@extends('layouts.emails')
@section('title')
Recruitment Reminder | {{ $company->name }}
@endsection
@section('heading')
Recruitment Reminder
@endsection
@section('content')
@php
    $status = $daysLeft < 0
        ? '<strong style="color:#c0392b;">Overdue by ' . abs($daysLeft) . ' day' . (abs($daysLeft) === 1 ? '' : 's') . '</strong>'
        : ($daysLeft === 0 ? '<strong style="color:#d35400;">Due today</strong>' : 'Due in ' . $daysLeft . ' day' . ($daysLeft === 1 ? '' : 's'));
    $application = $candidate?->application;
@endphp
<p style="margin:0 0 14px 0;">{!! $status !!}: <strong>{{ $reminder->title }}</strong></p>
@include('emails.partials.details', ['rows' => [
    'Type' => $reminder->type,
    'Candidate' => $reminder->candidateName(),
    'Application' => $application?->application_number,
    'Post' => $application?->job_posting?->job_title?->title,
    'Status' => $candidate?->status,
    'Due' => $reminder->due_at->format('d M Y'),
    'Notes' => $reminder->notes,
    'Set by' => $reminder->user ? trim($reminder->user->name . ' ' . $reminder->user->surname) : null,
]])
@include('emails.partials.button', ['url' => route('recruitment-reminders.index'), 'label' => 'Open Reminders'])
<p style="margin:20px 0 0 0;font-size:12px;color:#777777;">
    Mark the reminder as done to stop further emails.
</p>
@endsection
