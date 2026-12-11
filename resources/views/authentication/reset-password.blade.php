@extends('layouts.auth_app')
@section('title')
    Reset Password | Gonyeti
@endsection
@section('extra-css')
<link rel="shortcut icon" type = "image/png" href="{!! asset('images/favicon.png')!!}">
@endsection
@section('body-id')
<body class="">
@endsection
@section('content')

            <div class="login-bg">
                <div class="row">
                    <div class="col-md-4 col-md-offset-4">
                        <div class="login-box">
                            <div class="panel-heading">
                                <div class="panel-title text-center">
                                    <img src="{{asset('images/logo.png')}}" style="width:50%; height:50%" alt="Gonyeti ERP" >
                                    <h4 style="margin-top: -3%">{{ __('Transport Management System') }}</h4>
                                </div>
                                @include('includes.messages')
                            </div>

                            @livewire('authentication.reset-password',['token'=>$token, 'user'=> $user])

                            <hr>

                            <p class="text-muted text-center mb-n"><small>{{ __('Copyright © Gonyeti ERP') }} {{date('Y')}}</small></p>
                        </div>
                        <!-- /.login-box -->
                    </div>
                </div>
                <!-- /.row -->
            </div>

@endsection
