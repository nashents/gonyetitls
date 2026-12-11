@extends('layouts.customer_portal')

@section('title', 'Job ' . $jobNumber)

@section('content')
    @livewire('portal.job-show', ['jobId' => $jobId])
@endsection
