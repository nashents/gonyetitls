{{-- resources/views/includes/sidebar.blade.php --}}

@if($companyColor)
    <style>
        .bg-black-300 { background-color: {{ $companyColor }}; }
    </style>
@endif

@php
    use App\Support\Menu;

    // Decode JSON that may come as string from DB
    $json = function ($val) {
        if ($val === null) return null;
        if (is_array($val)) return $val;
        if (is_string($val)) {
            $decoded = json_decode($val, true);
            return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }
        return null;
    };

    // Inherit visibility: child(null) -> parent visibility
    $inheritVis = function ($childVis, $parentVis) use ($json) {
        $child = $json($childVis);
        return $child !== null ? $child : $json($parentVis);
    };

    // Route params can also be JSON string
    $routeParams = function ($val) use ($json) {
        $decoded = $json($val);
        return is_array($decoded) ? $decoded : [];
    };

    // Master data is pull-only when Sage is active — hide its "Create ..." menu
    // links (mirrors the create/edit buttons hidden on the index screens).
    $sageActive = \App\Services\Sage\SageIntegration::enabledForUser();
    $sageLockedRoutes = [
        'horses.create',
        'drivers.create',
        'products.create',
        'assets.create',
        'inventory_products.create',
        'tyre_products.create',
    ];
@endphp

    <style>
    /* --- Module Group collapse styles --- */
    .nav-group-toggle{
        display:flex;
        align-items:center;
        justify-content:space-between;
        padding:10px 12px;
        cursor:pointer;
        user-select:none;
        font-weight:600;
    }

    .nav-group-title{
        display:inline-block;
    }

    .nav-group-list{
        display:none;
        padding-left:0;
        margin:0;
        list-style:none;
    }

    .nav-group.open > .nav-group-list{
        display:block;
    }

    .group-arrow{
        transition: transform .2s ease;
    }

    .nav-group.open .group-arrow{
        transform: rotate(90deg);
    }

    /* --- Sidebar search --- */
    #sidebar .sidebar-content{ background:inherit; }
    .sidebar-search{
        position:sticky;
        top:0;
        z-index:5;
        padding:8px 10px;
        background:inherit;
    }
    .sidebar-search-box{
        display:flex;
        align-items:center;
        gap:6px;
        padding:0 6px 0 10px;
        border-radius:4px;
        border:1px solid rgba(255,255,255,.2);
        background:rgba(255,255,255,.1);
    }
    .sidebar-search-box:focus-within{ border-color:rgba(255,255,255,.5); }
    .sidebar-search-icon{
        flex:0 0 auto;
        color:rgba(255,255,255,.6);
        font-size:12px;
    }
    #sidebar .sidebar-search-input{
        flex:1 1 auto;
        min-width:0;
        width:auto;
        height:auto;
        margin:0;
        padding:6px 0;
        border:0;
        background:transparent;
        box-shadow:none;
        color:#fff;
        font-size:13px;
        outline:none;
    }
    #sidebar .sidebar-search-input::placeholder{ color:rgba(255,255,255,.6); }
    .sidebar-search-clear{
        flex:0 0 auto;
        background:none;
        border:0;
        color:rgba(255,255,255,.7);
        font-size:18px;
        line-height:1;
        cursor:pointer;
        padding:0 4px;
    }
    .sidebar-search-empty{
        padding:10px 14px;
        color:rgba(255,255,255,.6);
        font-size:13px;
        display:none;
    }
    .side-nav li.search-first > a{
        background:rgba(255,255,255,.12);
    }

    /* optional: small spacing so it looks like your old nav-header */
    .nav-group{
        margin-top: 6px;
    }
</style>

<div id="sidebar" style="overflow-y:auto;height:100vh;"
     class="left-sidebar fixed-sidebar bg-black-300 box-shadow tour-three">
    <div class="sidebar-content">

        {{-- user info --}}
        <div class="user-info closed">
            @if ($user)
                <img src="{{ $user->profile_url }}"
                     alt="{{ $user->name }} {{ $user->surname }}"
                     class="img-circle profile-img" style="width:90px;height:90px">
            @endif
            <h6 class="title">{{ $user?->name }} {{ $user?->surname }}</h6>
            <small class="info">{{ $employee?->post }}</small>
        </div>

        <div class="sidebar-search">
            <div class="sidebar-search-box">
                <i class="fas fa-search sidebar-search-icon"></i>
                <input type="text" id="sidebarSearch" class="sidebar-search-input"
                       placeholder="{{ __('Search menu... (Ctrl+K)') }}" autocomplete="off">
                <button type="button" id="sidebarSearchClear" class="sidebar-search-clear" title="{{ __('Clear') }}" style="display:none;">&times;</button>
            </div>
        </div>

        <div class="sidebar-nav">
            <ul class="side-nav color-gray">

                @foreach($menuGroups as $group)

                    @php
                        // ✅ group active + visibility
                        $groupVis = $json($group->visibility);

                        if (!($group->is_active ?? true)) {
                            continue;
                        }

                        if (!Menu::isVisible($groupVis, $menuCtx)) {
                            continue;
                        }

                        // Per-user module locks (App\Support\ModuleAccess)
                        if (\App\Support\ModuleAccess::isGroupBlocked($group)) {
                            continue;
                        }

                        // ✅ only keep modules that are active AND visible (with inherited visibility)
                        $visibleModules = $group->modules
                            ->sortBy('sort_order')
                            ->filter(function ($m) use ($groupVis, $inheritVis, $menuCtx, $sageActive, $sageLockedRoutes) {
                                if (!($m->is_active ?? true)) return false;
                                if ($sageActive && in_array($m->route_name, $sageLockedRoutes, true)) return false;
                                // "HR access: drivers only" users: hide payroll + admin-staff screens
                                if (\App\Support\HrAccess::isBlockedRoute($m->route_name)) return false;
                                if (\App\Support\ModuleAccess::isModuleBlocked($m)) return false;

                                $mVis = $inheritVis($m->visibility, $groupVis);
                                return Menu::isVisible($mVis, $menuCtx);
                            });

                        // ✅ if group has nothing to show, skip header
                        if ($visibleModules->isEmpty()) {
                            continue;
                        }

                        // ✅ determine if this group contains the active route (module or any submodule)
                        $groupActive = $visibleModules->contains(function ($m) {
                            if (Menu::isActive($m->route_name, $m->slug)) return true;

                            foreach ($m->sub_modules ?? [] as $s) {
                                if (Menu::isActive($s->route_name, $s->slug)) return true;
                            }
                            return false;
                        });

                        $groupKey = 'mg_' . $group->id;
                    @endphp

                    {{-- ✅ Collapsible Module Group --}}
                    <li class="nav-group {{ $groupActive ? 'open' : '' }}"
                        data-group="{{ $groupKey }}"
                        data-active="{{ $groupActive ? 1 : 0 }}">

                        <a href="javascript:void(0)"
                           class="nav-group-toggle"
                           aria-expanded="{{ $groupActive ? 'true' : 'false' }}">
                            <span class="nav-group-title" data-en="{{ $group->name }}">{{ \App\Support\Localization::label($group->name) }}</span>
                            <i class="fas fa-angle-right group-arrow"></i>
                        </a>

                        <ul class="nav-group-list">

                            @foreach($visibleModules as $module)

                                @php
                                    // ✅ module effective visibility (inherit from group if null)
                                    $moduleVis = $inheritVis($module->visibility, $groupVis);

                                    // ✅ visible + active submodules (inherit from module if null)
                                    $visibleSubs = $module->sub_modules
                                        ->sortBy('sort_order')
                                        ->filter(function ($s) use ($moduleVis, $inheritVis, $menuCtx, $sageActive, $sageLockedRoutes) {
                                            if (!($s->is_active ?? true)) return false;
                                            if ($sageActive && in_array($s->route_name, $sageLockedRoutes, true)) return false;
                                            if (\App\Support\HrAccess::isBlockedRoute($s->route_name)) return false;

                                            $sVis = $inheritVis($s->visibility, $moduleVis);
                                            return Menu::isVisible($sVis, $menuCtx);
                                        });

                                    $hasChildren = $visibleSubs->count() > 0;

                                    // ✅ URLs
                                    $moduleParams = Menu::resolveRouteParams($routeParams($module->route_params), $menuCtx);
                                    $moduleHref   = Menu::href($module->route_name, $module->url, $moduleParams);

                                    // If module is just a container, keep it non-clickable
                                    $parentHref = ($hasChildren && empty($module->route_name) && empty($module->url))
                                        ? 'javascript:void(0)'
                                        : $moduleHref;

                                    // ✅ Active state
                                    $moduleActive = Menu::isActive($module->route_name, $module->slug);

                                    if ($hasChildren) {
                                        foreach ($visibleSubs as $sub) {
                                            if (Menu::isActive($sub->route_name, $sub->slug)) {
                                                $moduleActive = true;
                                                break;
                                            }
                                        }
                                    }

                                    // ✅ badges
                                    $badgeKey = is_string($module->badge_key) ? $module->badge_key : null;
                                    $badgeVal = $badgeKey ? (int) ($menuBadges[$badgeKey] ?? 0) : 0;
                                @endphp

                                @if($hasChildren)
                                    <li class="has-children {{ $moduleActive ? 'active open' : '' }}">
                                        <a href="{{ $parentHref }}">
                                            @if($module->icon)<i class="{{ $module->icon }}"></i>@endif
                                            <span data-en="{{ $module->name }}">{{ \App\Support\Localization::label($module->name) }}</span>

                                            @if($badgeVal > 0)
                                                <span class="label label-success ml-5">{{ $badgeVal }}</span>
                                            @endif

                                            <i class="fas fa-angle-right arrow"></i>
                                        </a>

                                        <ul class="child-nav {{ $moduleActive ? 'show' : '' }}">
                                            @foreach($visibleSubs as $sub)
                                                @php
                                                    $subParams = Menu::resolveRouteParams($routeParams($sub->route_params), $menuCtx);
                                                    $subHref   = Menu::href($sub->route_name, $sub->url, $subParams);
                                                    $subActive = Menu::isActive($sub->route_name, $sub->slug);

                                                    $subBadgeKey = is_string($sub->badge_key) ? $sub->badge_key : null;
                                                    $subBadgeVal = $subBadgeKey ? (int) ($menuBadges[$subBadgeKey] ?? 0) : 0;
                                                @endphp

                                                <li class="{{ $subActive ? 'active' : '' }}">
                                                    <a href="{{ $subHref }}">
                                                        @if($sub->icon)<i class="{{ $sub->icon }}"></i>@endif
                                                        <span data-en="{{ $sub->name }}">{{ \App\Support\Localization::label($sub->name) }}</span>

                                                        @if($subBadgeVal > 0)
                                                            <span class="label label-success ml-5">{{ $subBadgeVal }}</span>
                                                        @endif
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @else
                                    <li class="{{ $moduleActive ? 'active' : '' }}">
                                        <a href="{{ $moduleHref }}">
                                            @if($module->icon)<i class="{{ $module->icon }}"></i>@endif
                                            <span data-en="{{ $module->name }}">{{ \App\Support\Localization::label($module->name) }}</span>

                                            @if($badgeVal > 0)
                                                <span class="label label-success ml-5">{{ $badgeVal }}</span>
                                            @endif
                                        </a>
                                    </li>
                                @endif

                            @endforeach

                        </ul>
                    </li>
                @endforeach

            </ul>
            <div class="sidebar-search-empty" id="sidebarSearchEmpty">{{ __('No menu items match.') }}</div>
        </div>
    </div>
</div>

    <script>
document.addEventListener('DOMContentLoaded', function () {
    const groups = document.querySelectorAll('.nav-group');

    groups.forEach(group => {
        const isActive = group.dataset.active === '1';

        // Closed on every load unless the group holds the active page.
        // (Old saved open/closed state is cleared so it no longer re-opens groups.)
        localStorage.removeItem('sidebar_group_' + group.dataset.group);
        group.classList.toggle('open', isActive);

        const toggle = group.querySelector('.nav-group-toggle');
        if (!toggle) return;
        toggle.setAttribute('aria-expanded', isActive ? 'true' : 'false');

        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            const openNow = group.classList.toggle('open');
            toggle.setAttribute('aria-expanded', openNow ? 'true' : 'false');
        });
    });

    /* ---------- Sidebar search ---------- */
    const input = document.getElementById('sidebarSearch');
    const clearBtn = document.getElementById('sidebarSearchClear');
    const emptyMsg = document.getElementById('sidebarSearchEmpty');
    if (!input) return;

    const norm = s => (s || '').toLowerCase().replace(/\s+/g, ' ').trim();
    const textOf = el => norm(el ? el.textContent + ' ' + (el.dataset.en || '') : '');
    const setChildNav = (li, show) => {
        const nav = li.querySelector(':scope > .child-nav');
        if (nav) nav.style.display = show ? 'block' : 'none';
    };

    function resetSidebar() {
        document.querySelectorAll('#sidebar .side-nav li').forEach(li => {
            li.style.display = '';
            li.classList.remove('search-first');
        });
        groups.forEach(group => {
            const isActive = group.dataset.active === '1';
            group.classList.toggle('open', isActive);
            group.querySelectorAll('.has-children').forEach(li => {
                setChildNav(li, li.classList.contains('open'));
            });
        });
        emptyMsg.style.display = 'none';
    }

    function runSearch() {
        const q = norm(input.value);
        clearBtn.style.display = q ? '' : 'none';
        if (!q) { resetSidebar(); return; }

        const terms = q.split(' ');
        const matches = t => terms.every(w => t.includes(w));
        let first = null;
        let any = false;

        groups.forEach(group => {
            const groupHit = matches(textOf(group.querySelector('.nav-group-title')));
            let groupHasMatch = false;

            group.querySelectorAll(':scope > .nav-group-list > li').forEach(mod => {
                mod.classList.remove('search-first');
                const modText = textOf(mod.querySelector(':scope > a > span'));
                const modHit = groupHit || matches(modText);
                const subs = mod.querySelectorAll(':scope > .child-nav > li');
                let subHit = false;

                subs.forEach(sub => {
                    sub.classList.remove('search-first');
                    const hit = modHit || matches(textOf(sub.querySelector('a > span')) + ' ' + modText);
                    sub.style.display = hit ? '' : 'none';
                    if (hit) {
                        subHit = true;
                        if (!first) first = sub;
                    }
                });

                const show = modHit || subHit;
                mod.style.display = show ? '' : 'none';
                if (subs.length) {
                    setChildNav(mod, show);
                } else if (show && !first) {
                    first = mod;
                }
                if (show) groupHasMatch = true;
            });

            group.style.display = groupHasMatch ? '' : 'none';
            group.classList.toggle('open', groupHasMatch);
            if (groupHasMatch) any = true;
        });

        if (first) first.classList.add('search-first');
        emptyMsg.style.display = any ? 'none' : 'block';
    }

    input.addEventListener('input', runSearch);

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            const target = document.querySelector('#sidebar li.search-first > a');
            if (target && target.getAttribute('href') && !target.getAttribute('href').startsWith('javascript')) {
                e.preventDefault();
                window.location.href = target.href;
            }
        } else if (e.key === 'Escape') {
            input.value = '';
            runSearch();
            input.blur();
        }
    });

    clearBtn.addEventListener('click', function () {
        input.value = '';
        runSearch();
        input.focus();
    });

    // Ctrl+K / Cmd+K focuses the menu search from anywhere
    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            input.focus();
            input.select();
        }
    });
});
</script>
