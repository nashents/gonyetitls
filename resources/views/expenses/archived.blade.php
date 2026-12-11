@extends('layouts.app')
@section('content')
@section('title')
    Archived Expenses|@if (isset(Auth::user()->employee->company)){{Auth::user()->employee->company->name}}@elseif (Auth::user()->company){{Auth::user()->company->name}}@endif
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
                    <li><a href="{{route('expenses.index')}}">{{ __('Expenses') }}</a></li>
                    <li class="active"><i class="fas fa-archive"></i> {{ __('Archived Expenses') }}</li>
                </ul>
            </div>
        </div>

        @livewire('expenses.archived')

    </div>
</div>

@endsection
