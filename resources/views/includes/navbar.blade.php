{{-- resources/views/includes/navbar.blade.php --}}
{{-- NOTE: This Blade assumes you registered NavbarComposer and it shares:
     $user, $employee, $company, $department_names, $role_names,
     $license (['color','text'] or null),
     $reminders, $expired_reminders, $reminders_count
--}}

<nav class="navbar top-navbar bg-white box-shadow">
    <div class="container-fluid">
        <div class="row">
            <div class="navbar-header no-padding">
                <a class="navbar-brand" href="{{ route('dashboard.index') }}">
                    @if ($company && !empty($company->logo))
                        <img src="{{ asset('images/uploads/'.$company->logo) }}" alt="{{ $company->name }}" class="logo">
                    @endif
                </a>

                <span class="small-nav-handle hidden-sm hidden-xs"><i class="fa fa-outdent"></i></span>

                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse-1" aria-expanded="false">
                    <span class="sr-only">{{ __('Toggle navigation') }}</span>
                    <i class="fa fa-ellipsis-v"></i>
                </button>

                <button type="button" class="navbar-toggle mobile-nav-toggle">
                    <i class="fa fa-bars"></i>
                </button>
            </div>
            <!-- /.navbar-header -->

            <div class="collapse navbar-collapse" id="navbar-collapse-1">
                <ul class="nav navbar-nav" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
                    <li class="hidden-sm hidden-xs"><a href="#" class="user-info-handle"><i class="fa fa-user"></i></a></li>
                    <li class="hidden-sm hidden-xs"><a href="#" class="full-screen-handle"><i class="fa fa-arrows-alt"></i></a></li>
                    <li><a href="#">{{ __('Version:') }} {{ config('app.version') }}</a></li>
                </ul>

                <ul class="nav navbar-nav navbar-right" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">

                    {{-- License banner (employee-company only) --}}
                    @if ($employee && $license)
                        <li style="color: {{ $license['color'] }}; margin:12px">
                            {{ $license['text'] }}
                        </li>
                    @endif

                    {{-- Create new --}}
                    @if ($employee)
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle bg-default tour-one" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                {{ __('Create new') }} <span class="caret"></span>
                            </a>

                            @php $sageActive = \App\Services\Sage\SageIntegration::enabledForUser(); @endphp
                            <ul class="dropdown-menu" style="overflow-x:auto; width:50px; height:400px;">
                                @if (in_array('Human Resources', $department_names) || in_array('Super Admin', $role_names))
                                    {{-- Driver is pull-only master data when Sage is active. --}}
                                    @unless ($sageActive)
                                    <li><a href="{{ route('drivers.create') }}"><i class="fa fa-plus-square-o"></i>{{ __('Driver') }}</a></li>
                                    @endunless
                                    @unless (\App\Support\HrAccess::isBlockedRoute('employees.create'))
                                    <li><a href="{{ route('employees.create') }}"><i class="fa fa-plus-square-o"></i>{{ __('Employee') }}</a></li>
                                    @endunless
                                @endif

                                @if (in_array('Finance', $department_names) || in_array('Super Admin', $role_names))
                                    <li role="separator" class="divider"></li>
                                    {{-- Asset is pull-only master data when Sage is active. --}}
                                    @unless ($sageActive)
                                    <li><a href="{{ route('assets.create') }}"><i class="fa fa-plus-square-o"></i>{{ __('Asset') }}</a></li>
                                    @endunless
                                    <li><a href="{{ route('bills.create') }}"><i class="fa fa-plus-square-o"></i>{{ __('Bill') }}</a></li>
                                    <li><a href="{{ route('invoices.create') }}"><i class="fa fa-plus-square-o"></i>{{ __('Invoice') }}</a></li>
                                    <li><a href="{{ route('quotations.create') }}"><i class="fa fa-plus-square-o"></i>{{ __('Quotation') }}</a></li>
                                @endif

                                @if (in_array('Transport & Logistics', $department_names) || in_array('Super Admin', $role_names))
                                    <li role="separator" class="divider"></li>
                                    <li><a href="{{ route('fuels.index') }}"><i class="fa fa-plus-square-o"></i>{{ __('Fuel') }}</a></li>
                                    {{-- Horse is pull-only master data when Sage is active. --}}
                                    @unless ($sageActive)
                                    <li><a href="{{ route('horses.create') }}"><i class="fa fa-plus-square-o"></i>{{ __('Horse') }}</a></li>
                                    @endunless
                                    <li><a href="{{ route('trailers.index') }}"><i class="fa fa-plus-square-o"></i>{{ __('Trailer') }}</a></li>
                                    <li><a href="{{ route('shifts.index') }}"><i class="fa fa-plus-square-o"></i>{{ __('Shift') }}</a></li>
                                    @if (\App\Support\DriverRestrictions::isRestrictedDriver(Auth::user()))
                                    <li><a href="{{ route('trip_captures.index') }}"><i class="fa fa-plus-square-o"></i>{{ __('Capture Trip') }}</a></li>
                                    @else
                                    <li><a href="{{ route('trips.create') }}"><i class="fa fa-plus-square-o"></i>{{ __('Trip') }}</a></li>
                                    @endif
                                    <li><a href="{{ route('vehicles.create') }}"><i class="fa fa-plus-square-o"></i>{{ __('Vehicle') }}</a></li>
                                @endif

                                @if (in_array('Workshop', $department_names) || in_array('Super Admin', $role_names))
                                    <li role="separator" class="divider"></li>
                                    <li><a href="{{ route('bookings.create') }}"><i class="fa fa-plus-square-o"></i>{{ __('Booking') }}</a></li>
                                @endif

                                @if (in_array('Stores', $department_names) || in_array('Super Admin', $role_names))
                                    <li role="separator" class="divider"></li>
                                    <li><a href="{{ route('inventories.create') }}"><i class="fa fa-plus-square-o"></i>{{ __('Inventory') }}</a></li>
                                    <li><a href="{{ route('tyres.create') }}"><i class="fa fa-plus-square-o"></i>{{ __('Tyre') }}</a></li>
                                @endif
                            </ul>
                        </li>

                        {{-- Reports --}}
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle bg-primary tour-one" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-line-chart"></i> {{ __('Reports') }} <span class="caret"></span>
                            </a>

                            <ul class="dropdown-menu" style="overflow-x:auto; width:50px; height:400px;">
                                @if ((in_array('Finance', $department_names) && in_array('Admin', $role_names)) || in_array('Super Admin', $role_names))
                                    <li><a href="{{ route('reports.index') }}"><i class="fa fa-plus-square-o"></i>{{ __('Financial Statements') }}</a></li>
                                    <li><a href="{{ route('creditors.reports') }}"><i class="fa fa-plus-square-o"></i>{{ __('Creditors') }}</a></li>
                                    <li><a href="{{ route('debtors.reports') }}"><i class="fa fa-plus-square-o"></i>{{ __('Debtors') }}</a></li>
                                @endif

                                @if (in_array('Stores', $department_names) || in_array('Super Admin', $role_names))
                                    <li><a href="{{ route('reports.grv_vs_dispatches') }}"><i class="fa fa-plus-square-o"></i>{{ __('GRVs vs Dispatches') }}</a></li>
                                @endif

                                @if ((in_array('Transport & Logistics', $department_names) && in_array('Admin', $role_names)) || in_array('Super Admin', $role_names))
                                    @if (!Auth::user()->driver)
                                        <li><a href="{{ route('trips.reports') }}"><i class="fa fa-plus-square-o"></i>{{ __('Trips') }}</a></li>
                                        <li><a href="{{ route('reports.fuel_consumption') }}"><i class="fa fa-plus-square-o"></i>{{ __('F/Consumption') }}</a></li>

                                        <li role="separator" class="divider"></li>
                                        <li><a href="#"><strong>{{ __('Age Pyramids') }}</strong></a></li>
                                        <li><a href="{{ route('customers.age') }}"><i class="fa fa-plus-square-o"></i>{{ __('Customers Age') }}</a></li>
                                        <li><a href="{{ route('drivers.age') }}"><i class="fa fa-plus-square-o"></i>{{ __('Drivers Age') }}</a></li>
                                        <li><a href="{{ route('employees.age') }}"><i class="fa fa-plus-square-o"></i>{{ __('Employees Age') }}</a></li>
                                        <li><a href="{{ route('horses.age') }}"><i class="fa fa-plus-square-o"></i>{{ __('Horses Age') }}</a></li>
                                        <li><a href="{{ route('trailers.age') }}"><i class="fa fa-plus-square-o"></i>{{ __('Trailers Age') }}</a></li>
                                        <li><a href="{{ route('vehicles.age') }}"><i class="fa fa-plus-square-o"></i>{{ __('Vehicles Age') }}</a></li>
                                        <li><a href="{{ route('vendors.age') }}"><i class="fa fa-plus-square-o"></i>{{ __('Vendors Age') }}</a></li>

                                        <li role="separator" class="divider"></li>
                                        <li><a href="#"><strong>{{ __('Next Service') }}</strong></a></li>
                                        <li><a href="{{ route('horses.mileage') }}"><i class="fa fa-plus-square-o"></i>{{ __('Horses') }}</a></li>
                                        <li><a href="{{ route('trailers.mileage') }}"><i class="fa fa-plus-square-o"></i>{{ __('Trailers') }}</a></li>
                                        <li><a href="{{ route('vehicles.mileage') }}"><i class="fa fa-plus-square-o"></i>{{ __('Vehicles') }}</a></li>

                                        <li role="separator" class="divider"></li>
                                        <li><a href="#"><strong>{{ __('Perfomance') }}</strong></a></li>
                                        <li><a href="{{ route('drivers.performance') }}"><i class="fa fa-plus-square-o"></i>{{ __('Drivers') }}</a></li>
                                        <li><a href="{{ route('horses.performance') }}"><i class="fa fa-plus-square-o"></i>{{ __('Horses') }}</a></li>

                                        <li><a href="#"><strong>Profit &amp; Loss</strong></a></li>
                                        <li><a href="{{ route('horses.statement.index') }}"><i class="fa fa-plus-square-o"></i>{{ __('Horses') }}</a></li>
                                        <li><a href="{{ route('transporters.statement.index') }}"><i class="fa fa-plus-square-o"></i>{{ __('Transporters') }}</a></li>
                                    @endif
                                @endif
                            </ul>
                        </li>

                        {{-- Operational Notifications (pending authorizations) --}}
                       @php
                            $pendingCounts = $pendingCounts ?? [];

                            $isSuperAdmin = in_array('Super Admin', $role_names);
                            $isAdmin      = in_array('Admin', $role_names);
                            $isEditAuthorizer = $isEditAuthorizer ?? false;

                            // Admins + Super Admin see pending notifications; an Edit
                            // Authorizer (see EditAuthorizationService) sees this dropdown
                            // too even if they hold neither role, since pending edit
                            // authorization requests are scoped per-authorizer, not per-department.
                            $canSeeDropdown = $isSuperAdmin || $isAdmin || $isEditAuthorizer;

                            $pendingMap = [
                                'trips' => ['label' => 'Trip', 'route' => 'trips.pending', 'icon'  => 'fa-truck'],
                                'bookings' => ['label' => 'Booking', 'route' => 'bookings.pending', 'icon'  => 'fa-calendar'],
                                'invoices' => ['label' => 'Invoice', 'route' => 'invoices.pending', 'icon'  => 'fa-file-text-o'],
                                'bills' => ['label' => 'Bill', 'route' => 'bills.pending', 'icon'  => 'fa-file-o'],
                                'credit_notes' => ['label' => 'Credit Note', 'route' => 'credit_notes.pending', 'icon'  => 'fa-file-text'],
                                'purchases' => ['label' => 'Purchase', 'route' => 'inventory_purchases.pending', 'icon'  => 'fa-shopping-cart'],
                                'transfers' => ['label' => 'Transfer', 'route' => 'transfers.pending', 'icon'  => 'fa-exchange'],
                                'dispatches' => ['label' => 'Dispatch', 'route' => 'inventory_dispatches.pending', 'icon'  => 'fa-send'],
                                'retreads' => ['label' => 'Retread', 'route' => 'retreads.pending', 'icon'  => 'fa-circle-o-notch'],
                                'recoveries' => ['label' => 'Recovery', 'route' => 'recoveries.pending', 'icon'  => 'fa-life-ring'],
                                'topups' => ['label' => 'Top Up', 'route' => 'top_ups.pending', 'icon'  => 'fa-level-up'],
                                'gate_passes' => ['label' => 'Gate Pass', 'route' => 'gate_passes.pending', 'icon'  => 'fa-sign-out'],
                                'waste_collections' => ['label' => 'Waste Collection', 'route' => 'waste_collections.pending', 'icon'  => 'fa-recycle'],
                                'waste_disposals' => ['label' => 'Waste Disposal', 'route' => 'waste_disposals.pending', 'icon'  => 'fa-trash'],
                                'requisitions' => ['label' => 'Requisition', 'route' => 'requisitions.pending', 'icon'  => 'fa-list-alt'],
                                'payment_requisitions' => ['label' => 'Payment Requisition', 'route' => 'requisitions.pending', 'icon'  => 'fa-list-alt'],
                                'loans' => ['label' => 'Loan', 'route' => 'loans.pending', 'icon'  => 'fa-credit-card'],
                                'leaves' => ['label' => 'Leave', 'route' => 'leaves.pending', 'icon'  => 'fa-plane'],
                                'fuels' => ['label' => 'Fuel Order', 'route' => 'fuels.pending', 'icon'  => 'fa-cart-shopping'],
                                'fuel_requests' => ['label' => 'Fuel Request', 'route' => 'fuel_requests.pending', 'icon'  => 'fa-gas-pump'],
                                'overdue_tickets' => ['label' => 'Overdue Ticket','route' => 'tickets.index', 'icon'  => 'fa-wrench'],
                                'edit_authorizations' => ['label' => 'Edit Authorization', 'route' => 'edit_authorizers.pending', 'icon'  => 'fa-user-clock'],
                                'freight_jobs' => ['label' => 'Freight Job', 'route' => 'freight.jobs.pending', 'icon'  => 'fa-ship'],

                            ];

                            // Departments are ONLY for visibility (not data filtering)
                            $deptKeys = [
                                'Human Resource' => ['leaves', 'loans'],
                                'Finance' => ['bills', 'invoices', 'credit_notes', 'requisitions','payment_requisitions'],
                                'Transport & Logistics' => ['trips', 'bookings', 'gate_passes', 'topups', 'recoveries' , 'fuel_requests','fuels'],
                                'Stores' => ['purchases', 'transfers', 'dispatches', 'retreads', 'topups' , 'fuel_requests','fuels'],
                                'Workshop' => ['bookings','overdue_tickets'],
                                'HSEQ' => [ 'waste_collections', 'waste_disposals'],
                                'Freight Forwarding & Clearing' => ['freight_jobs'],
                            ];

                            // Build user departments (belongsToMany)
                            $employeeDepartments = collect($employee?->departments ?? [])
                                ->pluck('name')
                                ->filter()
                                ->values();

                            // Allowed keys:
                            // - Super Admin: everything
                            // - Admin: union of keys for all their departments
                            if ($isSuperAdmin) {
                                $allowedKeys = array_keys($pendingMap);
                            } else {
                                $allowedKeys = $employeeDepartments
                                    ->flatMap(fn ($deptName) => $deptKeys[$deptName] ?? [])
                                    ->unique()
                                    ->values()
                                    ->toArray();

                                // Edit-authorization visibility is per-authorizer
                                // (see EditAuthorizationService), not per-department.
                                if ($isEditAuthorizer) {
                                    $allowedKeys[] = 'edit_authorizations';
                                }
                            }

                            // IMPORTANT: total is ALWAYS sum of what they can see
                            $pendingTotal = collect($allowedKeys)
                                ->sum(fn ($k) => (int) ($pendingCounts[$k] ?? 0));

                            // List is ONLY what they can see
                            $sortedPendingMap = collect($pendingMap)
                                ->only($allowedKeys)
                                ->sortBy(fn ($item) => $item['label'])
                                ->toArray();
                        @endphp

                        @if ($canSeeDropdown)
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown"
                                role="button" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-tasks"></i>
                                    @if ($pendingTotal > 0)
                                        <span class="badge badge-warning">{{ $pendingTotal }}</span>
                                    @endif
                                </a>

                                <ul class="dropdown-menu" style="max-height:400px; overflow-y:auto;">
                                    <li class="dropdown-header">
                                        <strong>{{ __('Operational Notifications') }}</strong>
                                    </li>

                                    @if ($pendingTotal === 0)
                                        <li>
                                            <a href="#">
                                                <i class="fa fa-check text-success"></i>
                                                {{ __('No pending items') }}
                                            </a>
                                        </li>
                                    @else
                                        @foreach ($sortedPendingMap as $key => $meta)
                                            @php $count = (int) ($pendingCounts[$key] ?? 0); @endphp
                                            @if ($count > 0)
                                                @php
                                                    $routeParams = [];
                                                    if ($meta['route'] === 'gate_passes.pending') {
                                                        $routeParams = ['department' => 'security'];
                                                    }
                                                    if ($key === 'overdue_tickets') {
                                                        $routeParams['overdue'] = 1;
                                                    }elseif ($key === 'freight_jobs') {
                                                        // dedicated Pending Freight Jobs page, no params
                                                    }elseif ($key === 'payment_requisitions') {
                                                        $routeParams['payment_notifications'] = 1;
                                                    }
                                                    else {
                                                        $routeParams['notifications'] = 1;
                                                    }
                                                @endphp
                                                <li>
                                                    <a href="{{ route($meta['route'], $routeParams) }}">
                                                        <i class="fa {{ $meta['icon'] }}"></i>
                                                        @php
                                                            $pendingLabel = $meta['label'];
                                                            if ($count > 1) {
                                                                if (preg_match('/(s|ch|sh|x)$/', $pendingLabel)) {
                                                                    $pendingLabel .= 'es';
                                                                } elseif (preg_match('/[^aeiou]y$/', $pendingLabel)) {
                                                                    $pendingLabel = substr($pendingLabel, 0, -1) . 'ies';
                                                                } else {
                                                                    $pendingLabel .= 's';
                                                                }
                                                            }
                                                        @endphp
                                                        {{ \App\Support\Localization::msg(':p1 pending :p2', ['p1' => $count, 'p2' => \App\Support\Localization::label($pendingLabel)]) }}
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    @endif
                                </ul>
                            </li>
                        @endif

                        {{-- Notifications / Reminders --}}
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle tour-one" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-bell"></i>
                                @if ($reminders_count > 0)
                                    <span class="badge badge-danger">{{ $reminders_count }}</span>
                                @endif
                            </a>

                           @php $useTall = (($reminders?->count() + $expired_reminders?->count() + $mileage_reminders?->count() + min(($freight_reminders ?? collect())->count(), 15) + ($document_handovers ?? collect())->count() + ($trip_location_alerts ?? collect())->count() + min(($maintenance_reminders ?? collect())->count(), 15) + min(($recruitment_reminders ?? collect())->count(), 15)) > 10); @endphp

                            <ul class="dropdown-menu" style="{{ $useTall ? "overflow-x:auto; height:400px;" : "" }}">
                                <li style="margin: 10px">
                                    <center>
                                        <li><a href="{{ route('reminders.index') }}"><i class="fa fa-plus-square-o"></i> {{ __('New Reminder') }}</a></li>
                                    </center>
                                </li>

                                @if (isset($maintenance_reminders) && $maintenance_reminders->count() > 0)
                                    <div class="clearfix"></div>
                                    <li role="separator" class="divider"></li>
                                    <li><a href="{{ route('maintenance_schedules.index') }}"><strong style="color:gray">{{ __('Maintenance Due (') }}{{ $maintenance_reminders->where('status', 'overdue')->count() }} overdue)</strong></a></li>
                                    @foreach ($maintenance_reminders->take(15) as $mr)
                                        <li>
                                            <a href="{{ route('maintenance_schedules.index') }}">
                                                <i class="fa fa-wrench" style="color: {{ $mr['status'] === 'overdue' ? '#c0392b' : '#d35400' }}"></i>
                                                {{ $mr['unit'] }}: {{ $mr['item'] }}
                                                <small class="text-muted">({{ $mr['status'] === 'overdue' ? 'Overdue' : 'Due soon' }}, {{ $mr['remaining'] }})</small>
                                            </a>
                                        </li>
                                    @endforeach
                                    @if ($maintenance_reminders->count() > 15)
                                        <li><a href="{{ route('maintenance_schedules.index') }}"><small>+ {{ $maintenance_reminders->count() - 15 }} more maintenance items &rarr;</small></a></li>
                                    @endif
                                @endif

                                @if (isset($recruitment_reminders) && $recruitment_reminders->count() > 0)
                                    <div class="clearfix"></div>
                                    <li role="separator" class="divider"></li>
                                    <li><a href="{{ route('recruitment-reminders.index') }}"><strong style="color:gray">{{ __('Recruitment Reminders (') }}{{ $recruitment_reminders->filter(fn ($r) => $r->daysLeft() < 0)->count() }} overdue)</strong></a></li>
                                    @foreach ($recruitment_reminders->take(15) as $rr)
                                        @php $rrDays = $rr->daysLeft(); @endphp
                                        <li>
                                            <a href="{{ route('recruitment-reminders.index') }}">
                                                <i class="fa fa-user-plus" style="color: {{ $rrDays < 0 ? '#c0392b' : ($rrDays === 0 ? '#d35400' : '#2980b9') }}"></i>
                                                {{ $rr->title }}
                                                <small class="text-muted">({{ $rrDays < 0 ? 'Overdue ' . abs($rrDays) . 'd' : ($rrDays === 0 ? 'Due today' : 'Due ' . $rr->due_at->format('d M')) }})</small>
                                            </a>
                                        </li>
                                    @endforeach
                                    @if ($recruitment_reminders->count() > 15)
                                        <li><a href="{{ route('recruitment-reminders.index') }}"><small>+ {{ $recruitment_reminders->count() - 15 }} more recruitment reminders &rarr;</small></a></li>
                                    @endif
                                @endif

                                @if (isset($trip_location_alerts) && $trip_location_alerts->count() > 0)
                                    <div class="clearfix"></div>
                                    <li role="separator" class="divider"></li>
                                    <li><a href="{{ route('trips.index') }}"><strong style="color:gray">{{ __('Trip Location Alerts (24h)') }}</strong></a></li>
                                    @foreach ($trip_location_alerts as $alert)
                                        <li>
                                            <a href="{{ route('trips.show', $alert->trip_id) }}">
                                                <i class="fa {{ $alert->icon }}" style="color: #2471a3"></i>
                                                {{ $alert->trip?->horse?->registration_number ?? $alert->trip?->vehicle?->registration_number ?? 'Truck' }}
                                                at {{ $alert->type_label }} {{ $alert->point_name }}
                                                @if ($alert->status_to)
                                                    <span class="label label-info">&rarr; {{ $alert->status_to }}</span>
                                                @endif
                                                <small class="text-muted">{{ __('(Trip') }} {{ $alert->trip?->trip_number ?? $alert->trip_id }}, {{ $alert->arrived_at?->diffForHumans() }})</small>
                                            </a>
                                        </li>
                                    @endforeach
                                @endif

                                @if (isset($document_handovers) && $document_handovers->count() > 0)
                                    <div class="clearfix"></div>
                                    <li role="separator" class="divider"></li>
                                    <li><a href="{{ route('documents.custody.mine') }}"><strong style="color:gray">{{ __('Documents to sign for') }}</strong></a></li>
                                    @foreach ($document_handovers as $handover)
                                        <li>
                                            <a href="{{ route('documents.custody', ['document' => $handover->document_id, 'action' => 'receive']) }}">
                                                <i class="fa fa-exchange" style="color: #f0ad4e"></i>
                                                {{ $handover->document->title }} from {{ $handover->fromLabel() }}
                                                <small class="text-muted">({{ optional($handover->handed_over_at)->diffForHumans() }})</small>
                                            </a>
                                        </li>
                                    @endforeach
                                @endif

                                @if ($reminders && $reminders->count() > 0)
                                    <div class="clearfix"></div>
                                    <li role="separator" class="divider"></li>

                                    <li><a href="#"><strong style="color:gray">{{ __('Valid Reminders') }}</strong></a></li>

                                    @foreach ($reminders as $reminder)
                                        <li>
                                            <a href="{{ route('fitnesses.show', $reminder->id) }}">
                                                <i class="fa fa-bell" style="color: green"></i>
                                                {{ optional($reminder->reminder_item)->name }}

                                                @if ($reminder->horse)
                                                    for {{ optional($reminder->horse)->registration_number }}
                                                @elseif ($reminder->vehicle)
                                                    for {{ optional($reminder->vehicle)->registration_number }}
                                                @elseif ($reminder->trailer)
                                                    for {{ optional($reminder->trailer)->registration_number }}
                                                @elseif ($reminder->employee)
                                                    for {{ optional($reminder->employee)->name }} {{ optional($reminder->employee)->surname }}
                                                @elseif ($reminder->customer)
                                                    for {{ $reminder->customer->name }}
                                                @elseif ($reminder->vendor)
                                                    for {{ $reminder->vendor->name }}
                                                @endif

                                                expires on {{ \Carbon\Carbon::parse($reminder->expires_at)->format('Y-m-d') }}
                                            </a>
                                        </li>
                                    @endforeach
                                @endif

                                @if ($expired_reminders && $expired_reminders->count() > 0)
                                    <li role="separator" class="divider"></li>

                                    <li><a href="#"><strong style="color:gray">{{ __('Expired Reminders') }}</strong></a></li>

                                    @foreach ($expired_reminders as $reminder)
                                        <li>
                                            <a href="{{ route('fitnesses.show', $reminder->id) }}">
                                                <i class="fa fa-bell" style="color: red"></i>
                                                {{ optional($reminder->reminder_item)->name }}

                                                @if ($reminder->horse)
                                                    for {{ optional($reminder->horse)->registration_number }}
                                                @elseif ($reminder->vehicle)
                                                    for {{ optional($reminder->vehicle)->registration_number }}
                                                @elseif ($reminder->trailer)
                                                    for {{ optional($reminder->trailer)->registration_number }}
                                                @elseif ($reminder->employee)
                                                    for {{ optional($reminder->employee)->name }} {{ optional($reminder->employee)->surname }}
                                                @elseif ($reminder->customer)
                                                    for {{ $reminder->customer->name }}
                                                @elseif ($reminder->vendor)
                                                    for {{ $reminder->vendor->name }}
                                                @endif

                                                expired on {{ \Carbon\Carbon::parse($reminder->expires_at)->format('Y-m-d') }}
                                            </a>
                                        </li>
                                    @endforeach
                                @endif

                                @if ($mileage_reminders && $mileage_reminders->count() > 0)
                                    <li role="separator" class="divider"></li>

                                    <li><a href="#"><strong style="color: gray">{{ __('Workshop / Service Due') }}</strong></a></li>

                                    @foreach ($mileage_reminders as $asset)
                                        @php
                                            $gap = $asset->mileage_gap;

                                            if ($gap <= 0) {
                                                $icon_color = 'darkred';
                                                $urgency    = 'OVERDUE by ' . number_format(abs($gap)) . ' km';
                                            } elseif ($gap <= 100) {
                                                $icon_color = 'red';
                                                $urgency    = number_format($gap) . ' km remaining';
                                            } elseif ($gap <= 500) {
                                                $icon_color = 'orangered';
                                                $urgency    = number_format($gap) . ' km remaining';
                                            } elseif ($gap <= 1000) {
                                                $icon_color = 'orange';
                                                $urgency    = number_format($gap) . ' km remaining';
                                            } else {
                                                $icon_color = 'goldenrod';
                                                $urgency    = number_format($gap) . ' km remaining';
                                            }

                                            $asset_icon = match($asset->asset_type) {
                                                'horse'   => 'fa-horse',
                                                'vehicle' => 'fa-truck',
                                                'trailer' => 'fa-trailer',
                                                default   => 'fa-wrench',
                                            };
                                        @endphp

                                       <li>
                                            <a href="{{ $asset->asset_route }}">
                                                <i class="fa fa-wrench" style="color: {{ $icon_color }}"></i>
                                                <i class="fa {{ $asset_icon }}" style="color: gray; font-size: 11px"></i>
                                                {{ $asset->asset_label }}
                                                &mdash; {{ $urgency }}
                                                <small style="color: gray">
                                                    {{ __('(current:') }} {{ number_format($asset->mileage) }} km &bull; service at {{ number_format($asset->next_service) }} km)
                                                </small>
                                            </a>
                                        </li>
                                        @endforeach
                                @endif

                                @if (isset($freight_reminders) && $freight_reminders->count() > 0)
                                    <li role="separator" class="divider"></li>

                                    <li><a href="{{ route('freight.jobs.index') }}"><strong style="color: gray">{{ __('Freight Operations') }}</strong></a></li>

                                    @foreach ($freight_reminders->take(15) as $freight_reminder)
                                        @php
                                            $freight_color = ['overdue' => 'red', 'today' => 'orangered', 'upcoming' => 'goldenrod'][$freight_reminder['severity']] ?? 'gray';
                                        @endphp
                                        <li>
                                            <a href="{{ $freight_reminder['url'] }}">
                                                <i class="fa {{ $freight_reminder['icon'] }}" style="color: {{ $freight_color }}"></i>
                                                <strong>{{ $freight_reminder['job_number'] }}</strong>
                                                &mdash; {{ $freight_reminder['message'] }}
                                            </a>
                                        </li>
                                    @endforeach

                                    @if ($freight_reminders->count() > 15)
                                        <li><a href="{{ route('freight.jobs.index') }}"><small>+ {{ $freight_reminders->count() - 15 }} more freight reminders &rarr;</small></a></li>
                                    @endif
                                @endif
                            </ul>
                        </li>
                    @endif

                    {{-- Language switcher (App\Support\Localization) --}}
                    @if ($user)
                        @php
                            $lxCurrent = \App\Support\Localization::current();
                            $lxOwn = \App\Support\Localization::userChoice();
                            $lxCompany = \App\Support\Localization::currentCompanyLocale() ?? \App\Support\Localization::systemDefault();
                        @endphp
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" title="{{ __('Language') }}">
                                <i class="fa fa-globe"></i> {{ strtoupper($lxCurrent) }} <span class="caret"></span>
                            </a>
                            <ul class="dropdown-menu" style="max-height:400px; overflow-y:auto;">
                                <li class="dropdown-header">{{ __('Language') }}</li>
                                <li>
                                    <a href="{{ route('language.switch', 'default') }}">
                                        <i class="fa fa-check" style="width:14px; visibility:{{ $lxOwn ? 'hidden' : 'visible' }};"></i>
                                        {{ __('Company default') }} ({{ \App\Support\Localization::nativeName($lxCompany) }})
                                    </a>
                                </li>
                                <li role="separator" class="divider"></li>
                                @foreach (\App\Support\Localization::supported() as $lxCode => $lxLang)
                                    <li>
                                        <a href="{{ route('language.switch', $lxCode) }}" lang="{{ $lxCode }}">
                                            <i class="fa fa-check" style="width:14px; visibility:{{ $lxOwn === $lxCode ? 'visible' : 'hidden' }};"></i>
                                            {{ $lxLang['native'] }}
                                            @if ($lxLang['native'] !== $lxLang['name'])
                                                <small class="text-muted">{{ $lxLang['name'] }}</small>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endif

                    {{-- Profile dropdown --}}
                    @if ($user)
                        <li class="dropdown tour-two">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                {{ ucfirst($user->name) }} {{ ucfirst($user->surname) }} <span class="caret"></span>
                            </a>

                            <ul class="dropdown-menu profile-dropdown">
                                <li class="profile-menu bg-gray">
                                    <div class="">
                                        @if ($company)
                                            <img src="{{ asset('images/uploads/'.$company->logo) }}" alt="{{ $company->name }}" class="img-circle profile-img">
                                            <div class="profile-name">
                                                <h6>{{ $company->name }}</h6>
                                            </div>
                                        @endif
                                        <div class="clearfix"></div>
                                    </div>
                                </li>

                                @if (in_array('Super Admin', $role_names) && $company)
                                    <li><a href="{{ route('company-profile', $company->id) }}"><i class="fa fa-cog"></i>{{ __('Business Settings') }}</a></li>
                                @endif

                                <li role="separator" class="divider"></li>

                                <li class="profile-menu bg-gray">
                                    <div class="">
                                        <img src="{{ $user->profile_url }}" alt="{{ ucfirst($user->name) }} {{ ucfirst($user->surname) }}" class="img-circle profile-img" style="width: 50px; height:50px">
                                        <div class="profile-name">
                                            <h6>{{ ucfirst($user->name) }} {{ ucfirst($user->surname) }}</h6>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </li>

                                @if ($employee)
                                    <li><a href="{{ route('profile', $user->id) }}"><i class="fa fa-cog"></i>{{ __('Profile Settings') }}</a></li>
                                @endif

                                <li><a href="{{ route('logout') }}" class="color-danger"><i class="fa fa-sign-out"></i> {{ __('Logout') }}</a></li>
                            </ul>
                        </li>
                    @endif
                    <!-- /.dropdown -->
                </ul>
                <!-- /.nav navbar-nav navbar-right -->
            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</nav>