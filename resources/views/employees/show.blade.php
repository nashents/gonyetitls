@extends('layouts.app')
@section('content')

@section('extra-css')
    @if (isset(Auth::user()->employee->company))
    <link rel="shortcut icon" type = "image/png" href="{!! asset('images/uploads/'.Auth::user()->employee->company->logo)!!}">
    @elseif (Auth::user()->company)
    <link rel="shortcut icon" type = "image/png" href="{!! asset('images/uploads/'.Auth::user()->company->logo)!!}">
    @endif

     <style>

        .pin-blur {
            display: inline-block;
            filter: blur(6px);
            transition: 0.2s ease-in-out;
            cursor: pointer;
        }

        .pin-blur:hover {
            filter: blur(0);
        }
    </style>

@endsection
@section('title')
    Employees | @if (isset(Auth::user()->employee->company))
    {{Auth::user()->employee->company->name}}
    @elseif (Auth::user()->company)
    {{Auth::user()->company->name}}
    @endif
@endsection

@section('body-class')
<body class="top-navbar-fixed">
@endsection


                    <div class="main-page">
                        <div class="container-fluid">
                            <div class="row page-title-div">
                                <div class="col-md-6">
                                    @if (isset($employee->driver))
                                    <h4 class="title">{{ __('Driver Details') }} </h4>
                                    @else
                                    <h4 class="title">{{ __('Employee Details') }} </h4>
                                    @endif


                                </div>
                                <!-- /.col-md-6 -->

                                <!-- /.col-md-6 text-right -->
                            </div>
                            <!-- /.row -->
                            <div class="row breadcrumb-div">
                                <div class="col-md-6">
                                    <ul class="breadcrumb">
            							<li><a href="{{route('dashboard.index')}}"><i class="fa fa-home"></i> {{ __('Home') }}</a></li>
                                        @if (isset($employee->driver))
                                        <li><a href="{{route('drivers.index')}}"><i class="fa fa-list"></i> {{ __('Drivers') }}</a></li>
            							<li class="active"><i class="fa fa-eye"></i> {{ __('Driver Details') }}</li>
                                        @else
                                        <li><a href="{{route('employees.index')}}"><i class="fa fa-list"></i> {{ __('Employees') }}</a></li>
            							<li class="active"><i class="fa fa-eye"></i> {{ __('Employee Details') }}</li>
                                        @endif

            						</ul>
                                </div>
                                <!-- /.col-md-6 -->

                                <!-- /.col-md-6 -->
                            </div>
                            <!-- /.row -->

                            @livewire('employees.show', ['id' => $employee->id])
                            <!-- /.row -->
                        </div>
                        <!-- /.container-fluid -->


                    </div>
                    <!-- /.main-page -->


                    <!-- /.right-sidebar -->



        <!-- ========== PAGE JS FILES ========== -->

@endsection
@section('extra-js')
<script>
    $(document).ready( function () {
        $('#documentsTable').DataTable();
    } );
    </script>
<script>
    $(document).ready( function () {
        $('#cash_flowsTable').DataTable();
    } );
    </script>
<script>
    $(document).ready( function () {
        $('#tripsTable').DataTable();
    } );
    </script>
<script>
    $(document).ready( function () {
        $('#departmentsTable').DataTable();
    } );
    </script>
        <script>
            $(document).ready( function () {
                $('#fitnessesTable').DataTable();
            } );
            </script>
<script>
    $(document).ready( function () {
        $('#recoveriesTable').DataTable();
    } );
    </script>
<script>
    $(document).ready( function () {
        $('#allowancesTable').DataTable();
    } );
    </script>
@endsection
