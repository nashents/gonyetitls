@extends('layouts.app')
@section('content')

@section('extra-css')
    @if (isset(Auth::user()->employee->company))
    <link rel="shortcut icon" type = "image/png" href="{!! asset('images/uploads/'.Auth::user()->employee->company->logo)!!}">
    @elseif (Auth::user()->company)
    <link rel="shortcut icon" type = "image/png" href="{!! asset('images/uploads/'.Auth::user()->company->logo)!!}">
    @endif
@endsection
@section('title')
    Truck Positions | @if (isset(Auth::user()->employee->company))
    {{Auth::user()->employee->company->name}}
    @elseif (Auth::user()->company)
    {{Auth::user()->company->name}}
    @endif
@endsection

@section('body-id')
<body class="top-navbar-fixed">
@endsection

                    <div class="main-page">
                        <div class="container-fluid">
                            <div class="row page-title-div">
                              @include('includes.top-message')
                            </div>
                            <div class="row breadcrumb-div">
                                <div class="col-md-6">
                                    <ul class="breadcrumb">
            							<li><a href="{{route('dashboard.index')}}"><i class="fa fa-home"></i> {{ __('Home') }}</a></li>
            							<li><a href="{{route('trips.index')}}"><i class="fa fa-truck"></i> {{ __('Trips') }}</a></li>
            							<li class="active"> <i class="fas fa-map-marker-alt"></i> {{ __('Truck Positions') }}</li>
            						</ul>
                                </div>
                            </div>
                        </div>

                        @livewire('trips.trip-positions', ['trip' => $trip])

                    </div>

@endsection

@section('extra-js')
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{config('services.google.maps_key')}}">
    </script>
@endsection
