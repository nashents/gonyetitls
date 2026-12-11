@extends('layouts.app')
@section('content')

@section('extra-css')
    @if (Auth::user()->employee->company)
    <link rel="shortcut icon" type = "image/png" href="{!! asset('images/uploads/'.Auth::user()->employee->company->logo)!!}">
    @elseif (Auth::user()->company)
    <link rel="shortcut icon" type = "image/png" href="{!! asset('images/uploads/'.Auth::user()->company->logo)!!}">
    @endif
@endsection
@section('title')
    Bills |@if (Auth::user()->employee->company)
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
                            <!-- /.row -->
                            <div class="row breadcrumb-div">
                                <div class="col-md-6">
                                    <ul class="breadcrumb">
            							<li><a href="{{route('dashboard.index')}}"><i class="fa fa-home"></i> {{ __('Home') }}</a></li>
                                        <li><a href="{{route('bills.index')}}"><i class="fa fa-list"></i> {{ __('All Bills') }}</a></li>
            							<li class="active"> <i class="fa fa-check"></i> {{ __('Approved Bills') }}</li>
            						</ul>
                                </div>
                            </div>
                            <!-- /.row -->
                        </div>
                        @livewire('bills.approved')
                    </div>


             


@endsection

@section('extra-js')
    <script>
    $(document).ready( function () {
        $('#billsTable').DataTable();
    } );
    </script>
@endsection

