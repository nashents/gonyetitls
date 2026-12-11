@extends('layouts.customer_portal')

@section('title', 'Trip ' . $tripNumber)

@section('content')
    @livewire('portal.trip-show', ['tripId' => $tripId])
@endsection
