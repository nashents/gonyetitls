@extends('layouts.customer_portal')

@section('title', __($title))

@section('content')
    @livewire($component, $params ?? [])
@endsection
