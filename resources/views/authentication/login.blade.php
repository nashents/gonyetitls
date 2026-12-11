@extends('layouts.auth_app')
@section('title')
    Login | Gonyeti
@endsection
@section('extra-css')
<link rel="shortcut icon" type = "image/png" href="{!! asset('images/favicon.png')!!}">
<style>
    .customer-portal-link { display: flex; align-items: center; gap: 12px; margin-top: 18px; padding: 12px 14px; border: 1px solid #e5e7eb; border-left: 4px solid #f47b20; border-radius: 8px; background: #fff; color: #1f2937 !important; text-decoration: none !important; transition: .15s; }
    .customer-portal-link:hover { border-color: #1f3fbf; border-left-color: #f47b20; box-shadow: 0 2px 8px rgba(31,63,191,.12); }
    .customer-portal-link .cpl-ico { width: 38px; height: 38px; flex: 0 0 38px; border-radius: 8px; background: #1f3fbf; color: #fff; display: flex; align-items: center; justify-content: center; }
    .customer-portal-link .cpl-text { flex: 1; line-height: 1.3; }
    .customer-portal-link .cpl-text strong { display: block; font-size: 13px; color: #1f2937; }
    .customer-portal-link .cpl-text small { font-size: 12px; color: #6b7280; }
    .customer-portal-link .cpl-arrow { color: #1f3fbf; }
</style>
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
                                    <img src="{{asset('images/logo.png')}}" style="width:50%; height:50%" alt="Gonyeti TLS" >
                                    <h4 style="margin-top: -3%">{{ __('Transport Management System') }}</h4>
                                </div>
                                @include('includes.messages')
                            </div>

                            <form action="{{route('postLogin')}}" method="POST">
                                {{ csrf_field() }}
                            	<div class="form-group">
                            		<label for="exampleInputEmail1">{{ __('Username') }}</label>
                                    <input type="text" name="username" class="form-control input-lg" id="exampleInputEmail1" placeholder="{{ __('Enter Your Username') }}" autocomplete="off" value="{{ old('username') }}" required >
                            	</div>
                            	<div class="form-group">
                            		<label for="exampleInputPassword1">{{ __('Password') }}</label>
                            		<input type="password" name="password" class="form-control input-lg" id="exampleInputPassword1" placeholder="{{ __('Password') }}" required>
                            	</div>
                                @if (session('concurrent_login'))
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="end_other_sessions" value="1">
                                            {{ __('Sign out the other session and continue here') }}
                                        </label>
                                    </div>
                                @endif

                                <div class="form-group mt-20">
                                    <div class="">
                                        {{-- <a href="{{route('signup')}}" class="form-link"><small class="muted-text">Register?</small></a>
                                        <br> --}}
                                        <a href="{{ route('forgot-password') }}" class="form-link"><small class="muted-text">{{ __('Forgot Password?') }}</small></a>

                                        <button type="submit" class="btn btn-success btn-labeled pull-right">{{ __('Sign in') }}<span class="btn-label btn-label-right"><i class="fa fa-check"></i></span></button>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </form>

                            <a href="{{ route('customer.login') }}" class="customer-portal-link">
                                <span class="cpl-ico"><i class="fa-solid fa-truck-fast"></i></span>
                                <span class="cpl-text">
                                    <strong>{{ __('Are you a customer?') }}</strong>
                                    <small>{{ __('Track your trips and freight jobs on the Customer Portal') }}</small>
                                </span>
                                <i class="fa-solid fa-chevron-right cpl-arrow"></i>
                            </a>

                            <hr>

                            @include('includes.integration-strip')

                            <hr>

                            @include('includes.language-picker')

                            <p class="text-muted text-center mb-n"><small>{{ __('Copyright © Gonyeti ERP') }} {{date('Y')}}</small></p>
                        </div>
                        <!-- /.login-box -->
                    </div>
                    <!-- /.col-md-6 col-md-offset-3 -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /. -->


@endsection
