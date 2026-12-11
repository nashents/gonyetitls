@php
    $portalColor = \App\Support\CustomerPortal::color();
    $portalAccent = \App\Support\CustomerPortal::ACCENT_COLOR;
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="shortcut icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
    :root {
        --brand: {{ $portalColor }};
        --accent: {{ $portalAccent }};
        --ink: #1f2937;
        --muted: #6b7280;
        --line: #e5e7eb;
        --bg: #f3f5f9;
        --done: #16a34a;
        --active: #2563eb;
        --hold: #d97706;
        --pending: #6b7280;
        --cancelled: #dc2626;
    }
    html, body { font-family: "Poppins", sans-serif; color: var(--ink); background: var(--bg); }
    a { color: var(--brand); }
    a:hover, a:focus { color: var(--brand); opacity: .85; text-decoration: none; }
    h1, h2, h3, h4, h5, h6 { font-family: "Poppins", sans-serif; color: var(--ink); }
    .text-muted { color: var(--muted) !important; }

    .btn-brand { background: var(--brand); border-color: var(--brand); color: #fff; font-weight: 500; border-radius: 8px; }
    .btn-brand:hover, .btn-brand:focus { color: #fff; filter: brightness(1.1); }
    .btn-soft { background: #fff; border: 1px solid var(--line); color: var(--ink); border-radius: 8px; font-weight: 500; }
    .btn-soft:hover { border-color: var(--brand); color: var(--brand); }

    /* cards */
    .p-card { background: #fff; border-radius: 12px; box-shadow: 0 1px 3px rgba(16,24,40,.06), 0 1px 2px rgba(16,24,40,.04); border-top: 3px solid var(--brand); margin-bottom: 22px; }
    .p-card-head { padding: 16px 20px; border-bottom: 1px solid var(--line); display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
    .p-card-head h5 { margin: 0; font-weight: 600; font-size: 15px; }
    .p-card-head h5 i { color: var(--brand); margin-right: 6px; }
    .p-card-body { padding: 18px 20px; }

    /* status pills */
    .pill { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 500; white-space: nowrap; }
    .pill::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    .pill-done { background: #dcfce7; color: var(--done); }
    .pill-active { background: #dbeafe; color: var(--active); }
    .pill-hold { background: #fef3c7; color: var(--hold); }
    .pill-pending { background: #f3f4f6; color: var(--pending); }
    .pill-cancelled { background: #fee2e2; color: var(--cancelled); }

    /* tables */
    .p-table { width: 100%; margin: 0; }
    .p-table th { font-size: 11px; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); font-weight: 600; padding: 10px 14px; border-bottom: 1px solid var(--line); background: #fafbfc; white-space: nowrap; }
    .p-table td { padding: 12px 14px; border-bottom: 1px solid #f0f1f3; vertical-align: middle; font-size: 13px; }
    .p-table tbody tr:hover { background: #f9fafb; }
    .p-table tbody tr:last-child td { border-bottom: 0; }
    .p-ref { font-weight: 600; color: var(--ink); }
    .p-sub { display: block; font-size: 11px; color: var(--muted); }
    .route { display: inline-flex; align-items: center; gap: 8px; }
    .route i { color: var(--accent); font-size: 11px; }

    /* filters */
    .p-filters { display: flex; gap: 10px; flex-wrap: wrap; }
    .p-filters .form-control { border-radius: 8px; border-color: var(--line); box-shadow: none; height: 36px; font-size: 13px; }
    .p-filters .search { position: relative; min-width: 240px; }
    .p-filters .search i { position: absolute; left: 11px; top: 11px; color: var(--muted); font-size: 13px; }
    .p-filters .search .form-control { padding-left: 32px; }

    /* progress stepper */
    .stepper { display: flex; align-items: flex-start; margin: 6px 0 4px; }
    .stepper .step { flex: 1; text-align: center; position: relative; font-size: 11px; color: var(--muted); }
    .stepper .step::before { content: ""; position: absolute; top: 13px; left: -50%; width: 100%; height: 3px; background: var(--line); z-index: 0; }
    .stepper .step:first-child::before { display: none; }
    .stepper .dot { width: 28px; height: 28px; border-radius: 50%; background: #fff; border: 3px solid var(--line); display: inline-flex; align-items: center; justify-content: center; position: relative; z-index: 1; font-size: 11px; color: var(--muted); margin-bottom: 6px; }
    .stepper .step.done::before, .stepper .step.current::before { background: var(--brand); }
    .stepper .step.done .dot { background: var(--brand); border-color: var(--brand); color: #fff; }
    .stepper .step.current .dot { border-color: var(--brand); color: var(--brand); box-shadow: 0 0 0 4px rgba(0,0,0,.04); }
    .stepper .step.done, .stepper .step.current { color: var(--ink); font-weight: 500; }

    /* timeline */
    .timeline { list-style: none; padding: 0; margin: 0; position: relative; }
    .timeline::before { content: ""; position: absolute; left: 7px; top: 6px; bottom: 6px; width: 2px; background: var(--line); }
    .timeline li { position: relative; padding: 0 0 18px 28px; }
    .timeline li:last-child { padding-bottom: 0; }
    .timeline li::before { content: ""; position: absolute; left: 0; top: 4px; width: 16px; height: 16px; border-radius: 50%; background: #fff; border: 3px solid var(--brand); }
    .timeline li:first-child::before { background: var(--brand); }
    .timeline .t-title { font-weight: 600; font-size: 13px; }
    .timeline .t-date { font-size: 12px; color: var(--muted); }
    .timeline .t-desc { font-size: 12px; color: var(--ink); margin-top: 2px; }

    /* key/value grid */
    .kv { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 16px 22px; }
    .kv .k { font-size: 11px; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); font-weight: 600; }
    .kv .v { font-size: 14px; font-weight: 500; margin-top: 2px; word-break: break-word; }

    .empty { text-align: center; padding: 40px 20px; color: var(--muted); }
    .empty i { font-size: 34px; color: #cbd5e1; display: block; margin-bottom: 10px; }

    .pagination > .active > a, .pagination > .active > span, .pagination > .active > a:hover { background: var(--brand); border-color: var(--brand); }
    .pagination > li > a { color: var(--brand); }
</style>
