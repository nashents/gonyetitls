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
    Document Custody | @if (isset(Auth::user()->employee->company))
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
                                        <li><a href="{{ route('documents.custody.mine') }}"><i class="fa fa-exchange"></i> {{ __('My Document Hand-overs') }}</a></li>
                                        @if($document->category === 'trip' && $document->trip)
                                            <li><a href="{{ route('trips.show', $document->trip_id) }}"><i class="fa fa-truck"></i> {{ $document->trip->trip_number ?: 'Trip #'.$document->trip_id }}</a></li>
                                        @endif
                                        <li class="active">{{ $document->title }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        @livewire('documents.custody', ['document' => $document])
                    </div>

@endsection

@section('extra-js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
@endsection
