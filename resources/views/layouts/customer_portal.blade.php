<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('portal.partials.head')
    @php
        $portalCustomer = \App\Support\CustomerPortal::customer();
        $portalCompany = \App\Support\CustomerPortal::company();
        $portalSections = $portalCustomer ? \App\Support\CustomerPortal::sections() : ['jobs' => false, 'trips' => false];
        $initials = $portalCustomer?->initials ?: strtoupper(substr((string) $portalCustomer?->name, 0, 2));
    @endphp
    <title>@yield('title', 'Customer Portal') | {{ $portalCompany?->name ?? 'Customer Portal' }}</title>
    @livewireStyles
    <style>
        .topbar { background: #fff; border-bottom: 1px solid var(--line); position: sticky; top: 0; z-index: 50; }
        .topbar-inner { max-width: 1320px; margin: 0 auto; padding: 0 20px; display: flex; align-items: center; gap: 18px; height: 68px; }
        .brandmark { display: flex; align-items: center; gap: 12px; text-decoration: none !important; }
        .brandmark img { height: 40px; width: auto; max-width: 140px; object-fit: contain; }
        .brandmark .b-name { font-weight: 600; font-size: 14px; color: var(--ink); line-height: 1.2; }
        .brandmark .b-sub { font-size: 11px; color: var(--accent); font-weight: 600; letter-spacing: .06em; text-transform: uppercase; }
        .mainnav { display: flex; gap: 2px; height: 100%; flex: 1; overflow-x: auto; scrollbar-width: thin; }
        .mainnav a { display: flex; align-items: center; gap: 7px; padding: 0 11px; color: var(--muted); font-weight: 500; font-size: 13.5px; border-bottom: 3px solid transparent; white-space: nowrap; }
        @media (max-width: 1280px) { .userbox .u-text { display: none; } }
        .mainnav a:hover { color: var(--brand); opacity: 1; }
        .mainnav a.active { color: var(--brand); border-bottom-color: var(--brand); }
        .userbox { display: flex; align-items: center; gap: 12px; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--brand); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 600; font-size: 13px; }
        .userbox .u-name { font-size: 13px; font-weight: 600; line-height: 1.2; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .userbox .u-mail { font-size: 11px; color: var(--muted); max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .logout { color: var(--muted); font-size: 16px; padding: 6px; }
        .logout:hover { color: var(--cancelled); }
        .page { max-width: 1320px; margin: 0 auto; padding: 26px 20px 40px; min-height: calc(100vh - 68px - 60px); }
        .page-title { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 22px; }
        .page-title h3 { margin: 0; font-weight: 600; font-size: 22px; }
        .page-title p { margin: 4px 0 0; color: var(--muted); font-size: 13px; }
        .portal-footer { text-align: center; color: var(--muted); font-size: 12px; padding: 18px; border-top: 1px solid var(--line); background: #fff; }
        .portal-footer strong { color: var(--brand); }
        .portal-footer .erp { color: var(--accent); }
        @media (max-width: 767px) {
            .topbar-inner { flex-wrap: wrap; height: auto; padding: 10px 14px 0; gap: 10px; }
            .brandmark { flex: 1; }
            .userbox .u-text { display: none; }
            .mainnav { order: 3; flex-basis: 100%; height: 44px; }
            .page { padding: 18px 12px 30px; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ $portalCustomer ? route('customer.dashboard') : route('customer.login') }}" class="brandmark">
                <img src="{{ asset('images/uploads/' . ($portalCompany?->logo ?? 'logo.png')) }}" alt="{{ $portalCompany?->name ?? 'Gonyeti ERP' }}">
                <span>
                    <span class="b-name">{{ $portalCompany?->name ?? 'Gonyeti ERP' }}</span><br>
                    <span class="b-sub">{{ __('Customer Portal') }}</span>
                </span>
            </a>

            @if ($portalCustomer)
                <nav class="mainnav">
                    <a href="{{ route('customer.dashboard') }}" class="{{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-gauge-high"></i> {{ __('Overview') }}
                    </a>
                    @if ($portalSections['jobs'])
                        <a href="{{ route('customer.jobs') }}" class="{{ request()->routeIs('customer.jobs*') ? 'active' : '' }}">
                            <i class="fa-solid fa-ship"></i> {{ __('Freight Jobs') }}
                        </a>
                    @endif
                    @if ($portalSections['trips'])
                        <a href="{{ route('customer.trips') }}" class="{{ request()->routeIs('customer.trips*') ? 'active' : '' }}">
                            <i class="fa-solid fa-truck-fast"></i> {{ __('Trips') }}
                        </a>
                    @endif
                    @if ($portalSections['quotations'] ?? false)
                        <a href="{{ route('customer.quotations') }}" class="{{ request()->routeIs('customer.quotations*') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-signature"></i> {{ __('Quotations') }}
                        </a>
                    @endif
                    @if ($portalSections['billing'] ?? false)
                        <a href="{{ route('customer.invoices') }}" class="{{ request()->routeIs('customer.invoices*') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-invoice"></i> {{ __('Invoices') }}
                        </a>
                        <a href="{{ route('customer.payments') }}" class="{{ request()->routeIs('customer.payments*') ? 'active' : '' }}">
                            <i class="fa-solid fa-money-bill-wave"></i> {{ __('Payments') }}
                        </a>
                        <a href="{{ route('customer.statement') }}" class="{{ request()->routeIs('customer.statement*') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-invoice-dollar"></i> {{ __('Statement') }}
                        </a>
                    @endif
                    @if ($portalSections['documents'] ?? false)
                        @php $portalAwaitingReviews = \App\Support\CustomerPortal::pendingDocumentReviews(); @endphp
                        <a href="{{ route('customer.documents') }}" class="{{ request()->routeIs('customer.documents*') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-pen"></i> {{ __('Documents') }}
                            @if ($portalAwaitingReviews)
                                <span style="background:var(--accent);color:#fff;border-radius:999px;font-size:11px;font-weight:600;padding:1px 7px;line-height:16px;">{{ $portalAwaitingReviews }}</span>
                            @endif
                        </a>
                    @endif
                </nav>

                @include('includes.language-picker', ['lpStyle' => 'margin:0; white-space:nowrap;'])

                <div class="userbox">
                    <span class="avatar">{{ $initials }}</span>
                    <span class="u-text">
                        <div class="u-name">{{ $portalCustomer->name }}</div>
                        <div class="u-mail">{{ $portalCustomer->email }}</div>
                    </span>
                    <a href="{{ route('customer.logout') }}" class="logout" title="{{ __('Log out') }}"><i class="fa-solid fa-right-from-bracket"></i></a>
                </div>
            @endif
        </div>
    </header>

    <main class="page">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="portal-footer">
        &copy; {{ date('Y') }} {{ $portalCompany?->name }} &middot; Powered by <strong>Gonyeti</strong> <span class="erp">{{ __('ERP') }}</span>
    </footer>

    @livewireScripts
</body>
</html>
