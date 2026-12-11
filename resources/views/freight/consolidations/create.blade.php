@extends('layouts.app')

@section('title')
    Consolidations | Create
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
                                        <li><a href="{{route('freight.consolidations.index')}}"><i class="fa fa-list"></i> {{ __('Consolidations') }}</a></li>
            							<li class="active"> <i class="fas fa-plus"></i> {{ __('Create') }}</li>
            						</ul>
                                </div>
                                <!-- /.col-md-6 -->
                            </div>
                            <!-- /.row -->
                        </div>
                        <!-- /.container-fluid -->

                        @livewire('freight.consolidations.create')
                        <!-- /.section -->

                    </div>
                    <!-- /.main-page -->

@endsection
