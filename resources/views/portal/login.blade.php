<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('portal.partials.head')
    <title>Customer Portal Login | Gonyeti ERP</title>
    <style>
        body { background: #fff; }
        .auth { display: flex; min-height: 100vh; }
        .auth-hero {
            flex: 1.1; color: #fff; padding: 48px 56px; display: flex; flex-direction: column; justify-content: space-between;
            background:
                radial-gradient(circle at 85% 15%, rgba(244,123,32,.35), transparent 40%),
                radial-gradient(circle at 10% 90%, rgba(255,255,255,.10), transparent 45%),
                linear-gradient(135deg, var(--brand) 0%, #0f1f66 100%);
            position: relative; overflow: hidden;
        }
        .auth-hero::after {
            content: ""; position: absolute; right: -120px; bottom: -120px; width: 380px; height: 380px; border-radius: 50%;
            border: 48px solid rgba(255,255,255,.06);
        }
        .hero-logo { background: #fff; border-radius: 14px; padding: 10px 16px; display: inline-block; box-shadow: 0 8px 24px rgba(0,0,0,.15); }
        .hero-logo img { height: 46px; width: auto; }
        .hero-copy h1 { color: #fff; font-weight: 700; font-size: 34px; line-height: 1.25; margin: 0 0 14px; max-width: 520px; }
        .hero-copy h1 span { color: var(--accent); }
        .hero-copy p { color: rgba(255,255,255,.8); font-size: 15px; max-width: 480px; margin: 0 0 30px; }
        .features { list-style: none; padding: 0; margin: 0; display: grid; gap: 14px; max-width: 480px; }
        .features li { display: flex; gap: 14px; align-items: flex-start; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); border-radius: 12px; padding: 14px 16px; backdrop-filter: blur(2px); }
        .features .f-ico { width: 38px; height: 38px; flex: 0 0 38px; border-radius: 10px; background: rgba(255,255,255,.15); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px; }
        .features .f-title { font-weight: 600; font-size: 14px; color: #fff; }
        .features .f-text { font-size: 12px; color: rgba(255,255,255,.75); }
        .hero-foot { font-size: 12px; color: rgba(255,255,255,.6); position: relative; z-index: 1; }

        .auth-form { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 24px; background: var(--bg); }
        .form-card { width: 100%; max-width: 420px; background: #fff; border-radius: 16px; padding: 36px 34px; box-shadow: 0 10px 40px rgba(16,24,40,.08); border-top: 4px solid var(--brand); }
        .form-card .mobile-logo { display: none; text-align: center; margin-bottom: 18px; }
        .form-card .mobile-logo img { height: 44px; }
        .form-card h2 { font-weight: 700; font-size: 24px; margin: 0 0 6px; }
        .form-card .lead-text { color: var(--muted); font-size: 13px; margin: 0 0 26px; }
        .field { margin-bottom: 18px; }
        .field label { font-size: 12px; font-weight: 600; color: var(--ink); margin-bottom: 6px; display: block; }
        .input-ico { position: relative; }
        .input-ico > i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 14px; }
        .input-ico .form-control { height: 46px; border-radius: 10px; border: 1px solid var(--line); padding-left: 40px; font-size: 14px; box-shadow: none; }
        .input-ico .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(31,63,191,.12); }
        .input-ico .toggle-pin { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); border: 0; background: none; color: var(--muted); padding: 6px 8px; }
        .pin-input { letter-spacing: .5em; font-weight: 600; }
        .btn-login { width: 100%; height: 46px; border-radius: 10px; font-size: 15px; font-weight: 600; margin-top: 6px; }
        .help { margin-top: 22px; padding: 12px 14px; border-radius: 10px; background: #f8fafc; border: 1px dashed var(--line); font-size: 12px; color: var(--muted); }
        .help i { color: var(--accent); margin-right: 6px; }
        .alt-link { text-align: center; margin-top: 20px; font-size: 13px; color: var(--muted); }
        .alt-link a { font-weight: 600; }
        .alert { border-radius: 10px; font-size: 13px; }

        @media (max-width: 991px) {
            .auth-hero { display: none; }
            .form-card .mobile-logo { display: block; }
        }
    </style>
</head>
<body>
<div class="auth">
    <section class="auth-hero">
        <div>
            <span class="hero-logo"><img src="{{ asset('images/logo.png') }}" alt="Gonyeti ERP"></span>
        </div>

        <div class="hero-copy">
            <h1>{{ __('Track every shipment and trip,') }} <span>{{ __('in real time.') }}</span></h1>
            <p>{{ __('One place to follow your cargo from origin to delivery, whether it moves by sea, air or road.') }}</p>
            <ul class="features">
                <li>
                    <span class="f-ico"><i class="fa-solid fa-ship"></i></span>
                    <span>
                        <div class="f-title">{{ __('Freight job tracking') }}</div>
                        <div class="f-text">{{ __('Milestones, container stages and shipment ETAs for your freight jobs.') }}</div>
                    </span>
                </li>
                <li>
                    <span class="f-ico"><i class="fa-solid fa-truck-fast"></i></span>
                    <span>
                        <div class="f-title">{{ __('Trip tracking') }}</div>
                        <div class="f-text">{{ __('Live trip status from loading point to offloading, with full status history.') }}</div>
                    </span>
                </li>
                <li>
                    <span class="f-ico"><i class="fa-solid fa-file-lines"></i></span>
                    <span>
                        <div class="f-title">{{ __('Documents in one place') }}</div>
                        <div class="f-text">{{ __('Access the documents shared with you on each job.') }}</div>
                    </span>
                </li>
            </ul>
        </div>

        <div class="hero-foot">&copy; {{ date('Y') }} Gonyeti ERP. All rights reserved.</div>
    </section>

    <section class="auth-form">
        <div class="form-card">
            <div class="mobile-logo"><img src="{{ asset('images/logo.png') }}" alt="Gonyeti ERP"></div>

            <h2>{{ __('Customer Portal Login') }}</h2>
            <p class="lead-text">{{ __('Sign in with the email address and PIN your service provider sent you.') }}</p>

            @if (session('error'))
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('customer.postLogin') }}">
                @csrf
                <div class="field">
                    <label for="email">{{ __('Email address') }}</label>
                    <div class="input-ico">
                        <i class="fa-regular fa-envelope"></i>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@company.com" required autofocus autocomplete="username">
                    </div>
                </div>
                <div class="field">
                    <label for="pin">{{ __('PIN') }}</label>
                    <div class="input-ico">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="pin" name="password" class="form-control pin-input" maxlength="4" inputmode="numeric" pattern="[0-9]*" placeholder="&bull;&bull;&bull;&bull;" required autocomplete="current-password">
                        <button type="button" class="toggle-pin" title="{{ __('Show PIN') }}" onclick="var i=document.getElementById('pin');var s=i.type==='password';i.type=s?'text':'password';this.firstElementChild.className=s?'fa-regular fa-eye-slash':'fa-regular fa-eye';">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-brand btn-login">{{ __('Sign in') }} <i class="fa-solid fa-arrow-right" style="margin-left:6px;"></i></button>
            </form>

            <div class="help">
                <i class="fa-solid fa-circle-info"></i>
                {{ __("Don't have a PIN or forgot it? Contact your account manager and they will send you a new one.") }}
            </div>

            <div class="alt-link">
                {{ __('Staff member?') }} <a href="{{ route('login') }}">{{ __('Log in to Gonyeti ERP') }}</a>
            </div>

            @include('includes.language-picker', ['lpStyle' => 'text-align:center; margin-top:14px;'])
        </div>
    </section>
</div>
</body>
</html>
