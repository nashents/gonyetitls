@extends('layouts.app')

@section('title')
    {{ isset($authorization) ? ucfirst($authorization) . ' ' : '' }}Freight Jobs
@endsection

@section('body-id')
<body class="top-navbar-fixed">
@endsection

@section('content')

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
            							@if (isset($authorization))
                                        <li><a href="{{ route('freight.jobs.index') }}"><i class="fas fa-ship"></i> {{ __('Freight Jobs') }}</a></li>
                                        <li class="active">{{ ucfirst($authorization) }}</li>
                                    @else
                                        <li class="active"> <i class="fas fa-ship"></i> {{ __('Freight Jobs') }}</li>
                                    @endif
            						</ul>
                                </div>
                                <!-- /.col-md-6 -->
                            </div>
                            <!-- /.row -->
                        </div>
                        <!-- /.container-fluid -->

                        @livewire('freight.jobs.index', ['authorization' => $authorization ?? null])
                        <!-- /.section -->

                    </div>
                    <!-- /.main-page -->

@endsection
