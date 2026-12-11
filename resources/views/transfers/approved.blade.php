@extends('layouts.app')

@section('extra-css')
    @if (Auth::user()->employee->company)
    <link rel="shortcut icon" type = "image/png" href="{!! asset('images/uploads/'.Auth::user()->employee->company->logo)!!}">
    @elseif (Auth::user()->company)
    <link rel="shortcut icon" type = "image/png" href="{!! asset('images/uploads/'.Auth::user()->company->logo)!!}">
    @endif
@endsection
@section('title')
    Transfers | @if (Auth::user()->employee->company)
    {{Auth::user()->employee->company->name}}
    @elseif (Auth::user()->company)
    {{Auth::user()->company->name}}
    @endif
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
                                        @if ($department == "tyre")
                                            <li><a href="{{route('tyre_transfers.index')}}"><i class="fa fa-list"></i> {{ __('All Tyre Transfers') }}</a></li>
                                            <li class="active"> <i class="fa fa-check"></i> {{ __('Approved Tyre Transfers') }}</li>
                                        @elseif ($department == "inventory")
                                            <li><a href="{{route('inventory_transfers.index')}}"><i class="fa fa-list"></i> {{ __('All Inventory Transfers') }}</a></li>
                                            <li class="active"> <i class="fa fa-check"></i> {{ __('Approved Inventory Transfers') }}</li>
                                        @endif
            							
            						</ul>
                                </div>
                                <!-- /.col-md-6 -->

                            </div>
                            <!-- /.row -->
                        </div>
                        <!-- /.container-fluid -->

                        @livewire('transfers.approved',['department' => "tyre"])
                        <!-- /.section -->

                    </div>
                    <!-- /.main-page -->

        <!-- ========== PAGE JS FILES ========== -->


@endsection

@section('extra-js')
    <script>
    $(document).ready( function () {
        $('#transfersTable').DataTable();
    } );
    </script>
@endsection
