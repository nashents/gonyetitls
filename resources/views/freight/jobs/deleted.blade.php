@extends('layouts.app')

@section('title')
    Deleted Freight Jobs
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
                                        <li><a href="{{ route('freight.jobs.index') }}"><i class="fas fa-ship"></i> {{ __('Freight Jobs') }}</a></li>
                                        <li class="active"><i class="fas fa-trash"></i> {{ __('Deleted') }}</li>
            						</ul>
                                </div>
                                <!-- /.col-md-6 -->
                            </div>
                            <!-- /.row -->
                        </div>
                        <!-- /.container-fluid -->

                        @livewire('freight.jobs.deleted')
                        <!-- /.section -->

                    </div>
                    <!-- /.main-page -->

@endsection
