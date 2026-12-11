@extends('layouts.app')

@section('title')
    Import Freight Jobs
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
                            <div class="row breadcrumb-div">
                                <div class="col-md-6">
                                    <ul class="breadcrumb">
            							<li><a href="{{route('dashboard.index')}}"><i class="fa fa-home"></i> {{ __('Home') }}</a></li>
            							<li class="active"> <i class="fas fa-file-import"></i> {{ __('Import Freight Jobs') }}</li>
            						</ul>
                                </div>
                            </div>
                        </div>

                        @livewire('freight.imports.freight-jobs-import')

                    </div>

@endsection
