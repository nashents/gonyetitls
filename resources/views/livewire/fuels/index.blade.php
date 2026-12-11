<div>
    <style id="fuel-orders-ui-polish">
        .fuel-toolbar { margin-bottom: 15px; }
        .fuel-toolbar .input-group { margin-bottom: 8px; }
        .fuel-meta, .auth-meta { display: block; color: #6c757d; line-height: 1.35; }
        .fuel-balance-card { border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px 12px; background: #f9fafb; margin-top: 8px; }
        .fuel-balance-card strong { display: block; font-size: 12px; color: #6c757d; text-transform: uppercase; }
        .fuel-balance-card span { font-size: 16px; font-weight: 700; }
        .fuel-form-section { border: 1px solid #e5e7eb; border-radius: 6px; padding: 15px; margin-bottom: 15px; background: #fff; }
        .fuel-form-section-title { font-size: 14px; font-weight: 700; margin-bottom: 12px; color: #2f3640; border-bottom: 1px solid #eee; padding-bottom: 8px; }
        .fuel-table th { white-space: nowrap; }
        .fuel-table td { vertical-align: top !important; }
        .row-fillup-initial { border-left: 4px solid #28a745; }
        .row-fillup-topup { border-left: 4px solid #ffc107; }
        .amount-cell, .qty-cell { text-align: right; white-space: nowrap; }
        .guard-alert ul { margin-bottom: 0; padding-left: 20px; }
    </style>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div>
                                @include('includes.messages')
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="panel-title">
                                <h5>{{ __('Fuel Orders Management') }}</h5>
                                <div class="row mb-10">
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('Equipment Type') }}
                                            </span>
                                            <select wire:model="filter_type" class="form-control" aria-label="...">
                                                <option value="">{{ __('All') }}</option>
                                                <option value="Horse">{{ __('Horse') }}</option>
                                                <option value="Vehicle">{{ __('Vehicle') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ $filter_type === 'Vehicle' ? 'Vehicles' : 'Horses' }}
                                            </span>
                                            <select wire:model="filter_equipment_id" class="form-control" aria-label="..." @if (! $filter_type) disabled @endif>
                                                <option value="">{{ $filter_type ? 'All ' . ($filter_type === 'Vehicle' ? 'Vehicles' : 'Horses') : 'Select Equipment Type first' }}</option>
                                                @foreach ($this->filterEquipment as $equipment)
                                                    <option value="{{ $equipment->id }}">{{ $equipment->identifier_label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                        {{ __('Fueling Station') }}
                                      </span>
                                      <select wire:model="container_id" class="form-control" aria-label="..." >
                                        <option value="">{{ __('All Fueling Stations') }}</option>
                                        @foreach ($containers as $container)
                                        <option value="{{ $container->id }}">{{ $container->name }}</option>
                                        @endforeach
                                     </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                <div class="col-lg-3">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                  {{ __('Filter By') }}
                                  </span>
                                  <select wire:model.debounce.300ms="fuel_filter" class="form-control" aria-label="..." >
                                    <option value="created_at">{{ __('Order Created At') }}</option>
                              </select>
                                    </div>
                                    <!-- /input-group -->
                                </div>
                        
                               
                                <!-- /input-group -->
                            </div>
                            <div class="row">
                                @if ($fuel_filter == "created_at")
                                <div class="col-lg-2" style="margin-right: 1px">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                  {{ __('From') }}
                                  </span>
                                  <input type="date" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                    </div>
                                    <!-- /input-group -->
                                </div>
                                <div class="col-lg-2" >
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                  {{ __('To') }}
                                  </span>
                                  <input type="date" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                    </div>
                                    <!-- /input-group -->
                                </div>
                                @elseif ($fuel_filter == "start_date")
                                <div class="col-lg-2" style="margin-right:1px">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                  {{ __('From') }}
                                  </span>
                                  <input type="datetime-local" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                    </div>
                                    <!-- /input-group -->
                                </div>
                                <div class="col-lg-2" style="margin-left: 1px">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                  {{ __('To') }}
                                  </span>
                                  <input type="datetime-local" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                    </div>
                                    <!-- /input-group -->
                                </div>
                                @endif
                                <div class="col-lg-3">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                            {{ __('Status') }}
                                        </span>
                                        <select wire:model="filter_authorization" class="form-control" aria-label="...">
                                            <option value="">{{ __('All') }}</option>
                                            <option value="pending">{{ __('Pending') }}</option>
                                            <option value="approved">{{ __('Approved') }}</option>
                                            <option value="rejected">{{ __('Rejected') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <a href="#" wire:click.prevent="clearFilters()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-refresh"></i>{{ __('CLEAR FILTERS') }}</a>
                                </div>
                            </div>
                            <a href="" data-toggle="modal" data-target="#fuelModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Fuel Order') }}</a>
                            <div class="btn-group">
                                <button class="btn btn-default border-primary btn-rounded btn-wide dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-bars"></i> {{ __('Bulk Actions') }} @if (count($selectedRows)) ({{ count($selectedRows) }} selected) @endif <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu">
                                    @unless (count($selectedRows))
                                        <li><a href="#" wire:click.prevent="$emitTo('fuels.bulk-create', 'openBulkCreate')"><i class="fas fa-gas-pump"></i> {{ __('Bulk Create Orders') }}</a></li>
                                    @endunless
                                    <li>
                                        @if (count($selectedRows))
                                            <a href="#" wire:click.prevent="generateSchedule()"><i class="fa fa-file-text-o"></i> {{ __('Bulk Generate Order Schedule (') }}{{ count($selectedRows) }})</a>
                                        @else
                                            <a href="#" onclick="return false;" title="{{ __('Tick the fuel orders to put on the schedule first') }}" style="cursor: not-allowed; opacity: 0.5;"><i class="fa fa-file-text-o"></i> {{ __('Bulk Generate Order Schedule') }}</a>
                                        @endif
                                    </li>
                                </ul>
                            </div>
                            <a href="#" wire:click="exportFuelsExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                            <a href="#" wire:click="exportFuelsCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                            <a href="#" wire:click="exportFuelsPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                            @if (Auth::user()->is_admin() && $missingTripExpensesCount > 0)
                                <a href="#" wire:click="backfillMissingTripExpenses()" wire:loading.attr="disabled" class="btn btn-warning btn-rounded btn-wide"
                                    onclick="return confirm('Create/fix {{ $missingTripExpensesCount }} trip expense record(s) for fuel orders with a trip attached (missing records and ones with no amount)?')">
                                    <i class="fa fa-wrench"></i> {{ __('Fix Trip Expenses (') }}{{ $missingTripExpensesCount }})
                                </a>
                            @endif

                            </div>
                            <div class="col-md-5" style="float: right;">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search Fuel Orders....') }}">
                                </div>

                            </div>
                            <br>

                            @if (Auth::user()->is_admin() && count($unresolvableFuelTripExpenses) > 0)
                                <div class="alert alert-danger" style="font-size:12px; clear: both;">
                                    <strong><i class="fa fa-exclamation-triangle"></i> {{ count($unresolvableFuelTripExpenses) }} fuel order(s) have no price recorded anywhere</strong>
                                    (no amount, quantity, or unit price to compute from) - the "Fix Trip Expenses" button can't fill these in on its own. Open each one and enter the real cost:
                                    <br>
                                    @foreach ($unresolvableFuelTripExpenses as $u)
                                        <a href="{{ route('fuels.edit', $u['fuel_id']) }}" target="_blank" class="mr-10">
                                            {{ __('Fuel #') }}{{ $u['order_number'] ?? $u['fuel_id'] }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                            {{-- Legend --}}
                            <div class="mb-10" style="font-size:12px; clear: both;">
                                <span class="badge badge-success">&nbsp;</span> Initial fill
                                &nbsp;&nbsp;
                                <span class="badge badge-warning">&nbsp;</span> {{ __('Top Up') }}
                            </div>

                            @include('partials.dashboard-drilldown')
                            <table class="table table-hover table-bordered table-sm align-middle" cellspacing="0" width="100%">
                                <thead class="thead-light">
                                    <tr>
                                        <th><input type="checkbox" wire:model="selectPageRows" title="{{ __('Select this page') }}"></th>
                                        <th>{{ __('FOrder#') }}</th>
                                        <th>{{ __('Fuel Request') }}</th>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Order For') }}</th>
                                        <th>{{ __('Station') }}</th>
                                        <th>{{ __('Fill Up') }}</th>
                                        <th class="text-right">{{ __('Qty (l)') }}</th>
                                        <th class="text-right">{{ __('Amount') }}</th>
                                        <th>Auth</th>
                                        <th class="text-center">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @isset($fuels)
                                        @forelse($fuels as $fuel)
                                            @php
                                                $isInitial   = $fuel->fillup == 1;
                                                $rowAccent    = $isInitial ? '#E8F5E9' : '#FFF8E1'; // light green / light amber
                                                $borderAccent = $isInitial ? '#2E7D32' : '#F57C00'; // darker green / darker amber
                                                $fillupLabel = $isInitial ? 'Initial' : 'Top Up';
                                                $fillupBadge = $isInitial ? 'success' : 'warning';

                                                $datePattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                                $formattedDate = preg_match($datePattern, $fuel->date)
                                                    ? \Carbon\Carbon::parse($fuel->date)->format('d M Y g:i A')
                                                    : $fuel->date;

                                                $fuelRequest = $fuel->fuel_request ?? null;
                                            @endphp

                                            <tr wire:key="{{ 'bb3207-159-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($fuel->id ?? '') }}" 
                                                style="background-color:{{ $rowAccent }}; border-left: 6px solid {{ $borderAccent }};"
                                            >

                                                <td><input type="checkbox" wire:model="selectedRows" value="{{ $fuel->id }}"></td>

                                                {{-- FOrder# --}}
                                                <td>
                                                    <strong>{{ $fuel->order_number }}</strong>@if ($fuel->supplied_by_customer) <span class="badge bg-info" title="Supplied by {{ $fuel->customer ? $fuel->customer->name : 'customer' }} - no supplier bill">{{ __('Customer fuel') }}</span>@endif
                                                    <div class="fuel-meta text-muted">
                                                        @if ($fuel->reference)<small><strong>{{ __('Ref:') }}</strong> {{ $fuel->reference }}</small><br>@endif
                                                        <small><strong>{{ __('By:') }}</strong> {{ optional($fuel->user)->name }} {{ optional($fuel->user)->surname }}</small><br>
                                                        <small><strong>{{ __('On:') }}</strong> {{ $fuel->created_at }}</small>
                                                    </div>
                                                    @if ($this->sageEnabled)
                                                        @php $sm = $fuel->sageMapping; $ss = optional($sm)->sync_status; $approved = $fuel->authorization === 'approved'; @endphp
                                                        <small class="badge bg-{{ $sm ? ($ss === 'synced' ? 'success' : ($ss === 'failed' ? 'danger' : ($ss === 'requires_attention' ? 'warning' : 'secondary'))) : 'secondary' }}"
                                                               title="{{ optional($sm)->last_error ?? '' }}">{{ __('Sage Diesel:') }} {{ $sm ? ucwords(str_replace('_',' ', $ss)) : 'Not synced' }}</small>
                                                        @if ($approved)
                                                            @if ($ss === 'synced')
                                                                <a href="#" wire:click.prevent="syncFuelToSage({{ $fuel->id }})" wire:loading.attr="disabled" title="{{ __('Re-sync to Sage') }}"><i class="fa fa-refresh"></i></a>
                                                            @elseif (in_array($ss, ['failed','requires_attention']))
                                                                <a href="#" wire:click.prevent="syncFuelToSage({{ $fuel->id }})" wire:loading.attr="disabled" style="color:#d9534f" title="{{ __('Retry Sage sync') }}"><i class="fa fa-refresh"></i> {{ __('Retry') }}</a>
                                                            @else
                                                                <a href="#" wire:click.prevent="syncFuelToSage({{ $fuel->id }})" wire:loading.attr="disabled" title="{{ __('Sync to Sage') }}"><i class="fa fa-cloud-upload"></i> {{ __('Sync') }}</a>
                                                            @endif
                                                        @endif
                                                    @endif
                                                </td>

                                                {{-- Fuel Request --}}
                                                <td>
                                                    @if($fuelRequest)
                                                        <a href="{{ route('fuel_requests.show', $fuelRequest->id) }}" target="_blank">
                                                            {{ $fuelRequest->request_number }}
                                                        </a><br>
                                                        <div class="fuel-meta text-muted">
                                                            <small><strong>{{ __('Requested By:') }}</strong> {{ optional($fuelRequest->employee)->name }} {{ optional($fuelRequest->employee)->surname }}</small><br>
                                                            <small>
                                                                <strong>{{ __('Requested For:') }}</strong>
                                                                @if($fuelRequest->horse) <br>
                                                                    {{ $fuelRequest->horse->identifier_label }}
                                                                @elseif($fuelRequest->vehicle) <br>
                                                                    {{ $fuelRequest->vehicle->identifier_label }}
                                                                @elseif($fuelRequest->asset) <br>
                                                                    {{ optional($fuelRequest->asset->product->brand)->name }}
                                                                    {{ optional($fuelRequest->asset->product)->name }}
                                                                @else
                                                                    Other
                                                                @endif
                                                            </small><br>
                                                            <small><strong>{{ __('Fuel Type:') }}</strong> {{ $fuelRequest->fuel_type }}</small><br>
                                                            <small><strong>{{ __('Requested Qty:') }}</strong> {{ $fuelRequest->quantity ? $fuelRequest->quantity . 'l' : '-' }}</small>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>

                                                {{-- Date --}}
                                                <td><small>{{ $formattedDate }}</small></td>

                                                {{-- Order For --}}
                                                <td>
                                                    @if($fuel->type === 'Horse' && isset($fuel->horse))
                                                        <span class="badge badge-info">{{ __('Horse') }}</span>
                                                        {{ $fuel->horse->identifier_label }}
                                                    @elseif($fuel->type === 'Vehicle' && isset($fuel->vehicle))
                                                        <span class="badge badge-info">{{ __('Vehicle') }}</span>
                                                        {{ $fuel->vehicle->identifier_label }}
                                                    @elseif($fuel->type === 'Asset' && isset($fuel->asset))
                                                        <span class="badge badge-info">{{ __('Asset') }}</span>
                                                        {{ optional($fuel->asset->product->brand)->name }}
                                                        {{ optional($fuel->asset->product)->name }}
                                                    @elseif($fuel->type === 'Other')
                                                        <span class="badge badge-secondary">{{ __('Other') }}</span>
                                                    @endif

                                                    @if(in_array($fuel->type, ['Horse', 'Vehicle']) && isset($fuel->trip))
                                                        @php
                                                            $from = App\Models\Destination::find($fuel->trip->from);
                                                            $to   = App\Models\Destination::find($fuel->trip->to);
                                                        @endphp
                                                        <div class="fuel-meta text-muted">
                                                            <small><strong>{{ __('Trip:') }}</strong> {{ $fuel->trip->trip_number }}{{ $fuel->trip->trip_ref ? '/' . $fuel->trip->trip_ref : '' }}
                                                            {{ optional($from?->country)->name }} {{ $from?->city }} -
                                                            {{ optional($to?->country)->name }} {{ $to?->city }}</small>
                                                        </div>
                                                        @php $fuel_allocations = $fuel->trip_allocations()->with('trip:id,trip_number')->get(); @endphp
                                                        @if ($fuel_allocations->count() > 1 || $fuel->unallocatedQuantity() > 0)
                                                            <div class="fuel-meta text-muted">
                                                                <small><strong>{{ __('Split:') }}</strong>
                                                                    @foreach ($fuel_allocations as $allocation)
                                                                        {{ $allocation->trip?->trip_number }} {{ number_format((float) ($allocation->quantity ?? $fuel->quantity), 2) }} L{{ !$loop->last ? ',' : '' }}
                                                                    @endforeach
                                                                    @if ($fuel->unallocatedQuantity() > 0)
                                                                        | <span class="text-warning">{{ __('Unallocated') }} {{ number_format($fuel->unallocatedQuantity(), 2) }} L</span>
                                                                    @endif
                                                                </small>
                                                            </div>
                                                        @endif
                                                    @endif
                                                    @if ($fuel->shift)
                                                        <div class="fuel-meta text-muted">
                                                            <small><strong>{{ __('Shift:') }}</strong> {{ $fuel->shift->shift_number }}</small>
                                                        </div>
                                                    @endif
                                                    @if ($fuel->comments)
                                                        <div class="fuel-meta text-muted">
                                                            <small><strong>{{ __('Comments:') }}</strong> {{ $fuel->comments }}</small>
                                                        </div>
                                                    @endif
                                                </td>

                                                {{-- Station --}}
                                                <td>
                                                    @if ($fuel->container)
                                                        {{ ucfirst($fuel->container->name) }}
                                                    @elseif ($fuel->source_horse)
                                                        Truck: {{ $fuel->source_horse->identifier_label }}
                                                    @endif
                                                    <div class="fuel-meta text-muted">
                                                        <small><strong>{{ __('Fuel Type:') }}</strong> {{ $fuel->container->fuel_type ?? $fuel->fuel_type ?? '' }}</small>
                                                    </div>
                                                </td>

                                                {{-- Fill Up --}}
                                                <td><span class="badge badge-{{ $fillupBadge }}">{{ $fillupLabel }}</span></td>

                                                {{-- Qty --}}
                                                <td class="text-right">
                                                    <span class="font-weight-bold">{{ number_format((float) ($fuel->quantity ?? 0), 2) }}</span>
                                                    <div>
                                                        @if($fuel->is_full_tank)
                                                            <span class="badge badge-success mt-1">{{ __('Full Tank') }}</span>
                                                        @else
                                                            <span class="badge badge-warning mt-1">{{ __('Partial') }}</span>
                                                        @endif
                                                    </div>
                                                </td>

                                                {{-- Amount --}}
                                                <td class="text-right">
                                                    {{ optional($fuel->currency)->symbol }}{{ number_format((float) ($fuel->amount ?? 0), 2) }}
                                                    <div class="fuel-meta text-muted"><small>{{ optional($fuel->currency)->name }}</small></div>

                                                    @if ($fuel->currency_id && $company && (int) $fuel->currency_id !== (int) $company->currency_id)
                                                        <hr class="my-1">
                                                        <small>
                                                            {{ $company->currency?->name }} {{ $company->currency?->symbol }}
                                                            {{ number_format(
                                                                    (float) (is_numeric($fuel->exchange_amount)
                                                                        ? $fuel->exchange_amount
                                                                        : preg_replace('/[^\d\.\-]/', '', (string) ($fuel->exchange_amount ?? 0))
                                                                    ),
                                                                    2
                                                                ) }}
                                                            <br>
                                                            <strong>{{ __('Rate:') }}</strong>
                                                            {{ is_numeric($fuel->exchange_rate)
                                                                ? number_format((float) $fuel->exchange_rate, 4)
                                                                : ($fuel->exchange_rate ?: '-') }}
                                                        </small>
                                                    @endif
                                                </td>

                                                {{-- Authorization --}}
                                                <td>
                                                    @php
                                                        $authStatus = $fuel->authorization;
                                                        $badgeClass = match($authStatus) {
                                                            'approved' => 'success',
                                                            'rejected' => 'danger',
                                                            default    => 'warning',
                                                        };
                                                    @endphp
                                                    <span class="badge badge-{{ $badgeClass }}">{{ ucfirst($authStatus ?? 'pending') }}</span>

                                                    @if($fuel->authorized_by_id)
                                                        @php $authorizer = App\Models\User::find($fuel->authorized_by_id); @endphp
                                                        <div class="fuel-meta text-muted"><small><strong>{{ __('Auth By:') }}</strong> {{ optional($authorizer)->name }} {{ optional($authorizer)->surname }}</small></div>
                                                    @endif
                                                    @if($fuel->authorization_date)
                                                        <div class="fuel-meta text-muted"><small><strong>{{ __('Date:') }}</strong> {{ $fuel->authorization_date }}</small></div>
                                                    @endif
                                                    @if($fuel->reason)
                                                        <div class="fuel-meta text-muted"><small><strong>{{ __('Comments:') }}</strong> {{ $fuel->reason }}</small></div>
                                                    @endif
                                                </td>

                                                {{-- Actions --}}
                                                <td class="text-center line-height-35 table-dropdown">
                                                    <div class="dropdown">
                                                        <button class="btn btn-default btn-sm dropdown-toggle" type="button"
                                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-bars"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-right">
                                                            <li>
                                                                <a href="{{ route('fuels.show', $fuel->id) }}">
                                                                    <i class="fa fa-eye color-default"></i> {{ __('View') }}
                                                                </a>
                                                            </li>
                                                            @if($fuel->authorization === 'approved')
                                                                <li>
                                                                    <a href="{{ route('fuels.preview', $fuel->id) }}">
                                                                        <i class="fa fa-file-invoice color-primary"></i> {{ __('Preview') }}
                                                                    </a>
                                                                </li>
                                                            @endif
                                                            @if($fuel->authorization === 'pending' || in_array('Super Admin', $role_names))
                                                                <li>
                                                                    <a href="#" wire:click.prevent="edit({{ $fuel->id }})">
                                                                        <i class="fa fa-edit color-success"></i> {{ __('Edit') }}
                                                                    </a>
                                                                </li>
                                                            @endif
                                                            @php
                                                                $deleteBlockedReason = $fuel->deleteBlockedReason(Auth::id());
                                                            @endphp
                                                            <li>
                                                                @if($deleteBlockedReason)
                                                                    <a href="#" onclick="return false;" title="{{ $deleteBlockedReason }}"
                                                                        style="cursor: not-allowed; opacity: 0.5;">
                                                                        <i class="fa fa-trash color-danger"></i> {{ __('Delete') }}
                                                                    </a>
                                                                @else
                                                                    <a href="#" wire:click.prevent="delete({{ $fuel->id }})">
                                                                        <i class="fa fa-trash color-danger"></i> {{ __('Delete') }}
                                                                    </a>
                                                                @endif
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>

                                            </tr>

                                        @empty
                                            <tr>
                                                <td colspan="11" class="text-center text-muted py-3" style="font-size: 17px;">
                                                    {{ __('No Fuel Orders Found.') }}
                                                </td>
                                            </tr>
                                        @endforelse
                                    @else
                                        <tr>
                                            <td colspan="10" class="text-center">
                                                <img src="{{ asset('images/nodata.png') }}" alt="No data" style="max-width: 300px; padding: 2rem 0;">
                                            </td>
                                        </tr>
                                    @endisset
                                </tbody>
                            </table>

                              <nav class="text-center" style="float: right">
                                <ul class="pagination rounded-corners">
                                    @if (isset($fuels))
                                        {{ $fuels->links() }} 
                                    @endif 
                                </ul>
                            </nav>    

                             

                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.row -->

        </div>
        <!-- /.container-fluid -->
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                <center> <strong>{{ __('Are you sure you want to delete this Fuel Order?') }}</strong> </center>
                </div>
                <form wire:submit.prevent="destroy()" >
                <div class="modal-footer no-border">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-black btn-wide btn-rounded" ><i class="fa fa-trash"></i>{{ __('Delete') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="fuelModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog  mw-100 w-70" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-plus"></i> {{ __('Add Fuel Order') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="mb-10">
                        <input type="checkbox" wire:model.debounce.300ms="attach_fuel_request"   class="line-style" />
                        <label for="one" class="radio-label">{{ __('Attach fuel request to this order.') }}</label>
                        @error('attach_fuel_request') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                    @if (!is_null($attach_fuel_request) && $attach_fuel_request == "True")
                        <div class="form-group">
                            <label for="horses">{{ __('Fuel Requisitions') }}<span class="required" style="color: red">*</span></label>
                            <input type="text" wire:model.debounce.300ms="searchRequest" placeholder="{{ __('Search requests...') }}" class="form-control">
                            <select wire:model.debounce.300ms="selectedFuelRequest" class="form-control" required size="4">
                                <option value="">{{ __('Select Fuel Request') }}</option>
                                @foreach ($fuel_requests as $fuel_request)
                                    <option value="{{$fuel_request->id}}">{{ __('CreatedBy:') }} {{$fuel_request->user?->name}} {{$fuel_request->user?->surname}} RequestedBy: {{$fuel_request->employee?->name}} {{$fuel_request->employee?->surname}} RequestFor:
                                        @if ($fuel_request->horse)
                                            {{$fuel_request->horse?->identifier_label}}
                                        @elseif ($fuel_request->vehicle)
                                            {{$fuel_request->vehicle?->identifier_label}}
                                        @elseif ($fuel_request->asset)
                                            {{$fuel_request->asset->product->brand ? $fuel_request->asset->product->brand->name : ""}} {{$fuel_request->asset->product ? $fuel_request->asset->product->name : ""}}
                                        @else
                                            Other
                                        @endif
                                        FuelType: {{$fuel_request->fuel_type}} Qty: {{$fuel_request->quantity ? $fuel_request->quantity."l" : ""}}
                                    </option>
                                @endforeach
                            </select>
                            @error('selectedFuelRequest') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    @endif
                    <div class="row">
                        @if ($type == "Horse")
                            <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Fuel Source') }}<span class="required" style="color: red">*</span></label>
                                        <div class="mb-10">
                                            <input type="radio" wire:model.debounce.300ms="fuel_source" value="station" class="line-style" required/>
                                            <label for="one" class="radio-label">{{ __('Fueling Station') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="fuel_source" value="truck" class="line-style" required/>
                                            <label for="one" class="radio-label">{{ __('Another Truck') }}</label>
                                        </div>
                                    </div>
                            </div>
                        @endif
                        <div class="{{ $type == "Horse" ? "col-md-8" : "col-md-12" }}">
                            @if ($type == "Horse" && $fuel_source == "truck")
                                <div class="form-group">
                                    <label for="source_horse">{{ __('Source Truck') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="selectedSourceHorse" class="form-control" required>
                                        <option value="">{{ __('Select Source Truck') }}</option>
                                        @foreach ($horses as $horse)
                                            @continue($horse->id == $selectedHorse)
                                            <option value="{{$horse->id}}">{{$horse->identifier_label}}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedSourceHorse') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    @if ($selectedSourceHorse)
                                        <div class="fuel-balance-card">
                                            <strong>{{ __('Available Fuel Balance') }}</strong>
                                            @if (is_numeric($source_horse_balance))
                                                <span>{{ number_format($source_horse_balance, 2) }} L</span>
                                            @else
                                                <span class="text-danger">{{ __('Not set') }}</span>
                                                <a href="#" wire:click.prevent="openSourceHorseBalanceModal({{ $selectedSourceHorse }})">{{ __('Click here to update') }}</a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="form-group">
                                    <label for="vendors">{{ __('Fueling Station') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="selectedContainer" class="form-control" required>
                                        <option value="">{{ __('Select Fueling Station') }}</option>
                                        @include('containers._station_options')
                                    </select>
@include('containers._station_vendor_note')
                                    @error('selectedContainer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    <small>  <a href="{{ route('containers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Fueling Station') }}</a></small> <a href="#" wire:click.prevent="refreshStations" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    @if (!is_null($selectedContainer) && isset($selected_container) )
                                        @if ($selected_container->purchase_type == "Bulk Buy")
                                            <div class="fuel-balance-card">
                                                @if (isset($container_balance))
                                                    <strong>{{ __('Quantity Balance') }}</strong>
                                                    <span>{{ number_format($this->effectiveContainerBalance ?? $container_balance ?? 0, 2) }} L</span>
                                                @endif
                                                @if (isset($account_balance))
                                                    <strong class="mt-1">{{ __('Account Balance') }}</strong>
                                                    <span>{{$selected_container->currency?->symbol}}{{ number_format($this->effectiveAccountBalance ?? $account_balance ?? 0, 2) }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                        <div class="form-group">
                            <label for="exampleInputEmail13">{{ __('Select where to deduct from') }}<span class="required" style="color: red">*</span></label>
                            <div class="mb-10">
                                <input type="radio" wire:model.debounce.300ms="deduct_from" value="account"  class="line-style"  required/>
                                <label for="one" class="radio-label">Account Balance($)</label>
                                <input type="radio" wire:model.debounce.300ms="deduct_from" value="quantity"  class="line-style"  required/>
                                <label for="one" class="radio-label">{{ __('Quantity Balance(l)') }}</label>
                            </div>     
                        </div>
                    @endif
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date">{{ __('Fuel Type') }}<span class="required" style="color: red">*</span></label>
                                <select class="form-control" wire:model.debounce.300ms="fuel_type" required @if($fuel_type_locked) disabled @endif>
                                    <option value="">{{ __('Select Fuel Type') }}</option>
                                    <option value="Diesel">{{ __('Diesel') }}</option>
                                    <option value="Petrol">{{ __('Petrol') }}</option>
                                </select>
                                @error('fuel_type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date">{{ __('Fill Up Date') }}<span class="required" style="color: red">*</span></label>
                                <input type="datetime-local" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter FillUp Date') }}" required>
                                @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label for="gender">{{ __('Type for fillup') }}<span class="required" style="color: red">*</span></label>
                                    <div class="radio">
                                        <label>
                                        <input type="radio" wire:model.debounce.300ms="fillup" id="optionsRadios1" value="1" required {{ isset($fuel_trip) ? "disabled" : "" }}>
                                        {{ __('Initial') }}
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                        <input type="radio"  wire:model.debounce.300ms="fillup" id="optionsRadios2" value="0" >
                                        {{ __('Top Up') }}
                                        </label>
                                    </div>
                                    @if (isset($fuel_trip))
                                    <small style="color:red">{{ __('An initial fuel order created already.') }}</small>
                                    @endif
                                </div>   
                                @error('fillup') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="quantity">{{ __('Quantity') }}<span class="required text-danger">*</span></label>
                                @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                    <input type="number" step="any"  max="{{$container_balance}}" class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Qty') }}"  required/>
                                @else
                                    <input type="number" step="any"  class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Qty') }}"  required/>
                                @endif
                                @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                @if (isset($trip_fuel) && isset($horse_fuel_total))
                                    @if ($trip_fuel > $horse_fuel_total)
                                    <small style="color: red">{{ __('Total horse fuel is less than trip fuel.') }}</small>
                                    @endif
                                @endif
                              
                                @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                    @if (isset($container_balance) && isset($quantity))
                                        @if (($this->effectiveContainerBalance ?? $container_balance) < $quantity)
                                        <small class="text-danger">{{ __('Fuel order exceeds') }} {{ number_format($this->effectiveContainerBalance ?? $container_balance ?? 0, 2) }} litres, which is the fueling station balance.</small>
                                        @endif
                                    @endif
                                @endif
                                @if (isset($fuel_tank_capacity) && $fuel_tank_capacity > 0)
                                    @if ($fuel_tank_capacity < $quantity)
                                        <small style="color: red">{{ __('Fuel order exceeds') }} {{ $fuel_tank_capacity }} litres, which is horse fuel tank capacity.</small>
                                    @endif
                                @else   
                                    @if ($selected_horse)
                                        <small style="color: green">{{ __('Horse') }} <a href="{{ route('horses.show',$selected_horse->id) }}" target="_blank" style="color: blue">{{ __('Horse') }} {{ $selected_horse->registration_number }}</a> {{ __('fuel tank capacity not set.') }}</small>
                                    @endif
                                @endif
                               
                            </div>
                        </div>
                       <div class="col-md-4">
                            <div class="form-group">
                                <label for="is_full_tank">
                                    {{ __('Full Tank Refill?') }} <span class="required text-danger">*</span>
                                </label>

                                <select class="form-control"
                                        wire:model.defer="is_full_tank"
                                        required>
                                    <option value="">{{ __('Select Option') }}</option>
                                    <option value="1">{{ __('Yes - Tank Filled Completely') }}</option>
                                    <option value="0">{{ __('No - Partial Refill') }}</option>
                                </select>

                                @error('is_full_tank')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="currencies">{{ __('Currencies') }}</label>
                                <select class="form-control" wire:model.debounce.300ms="selectedCurrency" >
                                    <option value="">{{ __('Select Currency') }} </option>
                                    @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                    @endforeach
                                </select>
                                @error('selectedCurrency') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                            @if (!is_null($selectedCurrency))
                                @if ($company)
                                    @if ($selectedCurrency != $company->currency_id)
                                    <div class="form-group">
                                        <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate"  placeholder="Exchange Rate {{$selected_currency ? "From ".$selected_currency->name : ""}} {{$company->currency ? "To ".$company->currency->name : ""}}" required>
                                        @error('exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small style="color: green">{{$selected_currency ? " 1 ".$selected_currency->name." is how much in" : ""}} {{$company->currency ? $company->currency->name." ?" : ""}}</small>
                                        <small>{{$exchange_amount ? "The converted amount is: ".$exchange_amount : ""}}</small> <br>
                                    </div> 
                                    @endif
                                @endif
                            @endif
                        </div>
                    </div>
                   
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="reference">{{ __('Reference') }}</label>
                                <input type="text" class="form-control" maxlength="255" wire:model.debounce.300ms="reference" placeholder="{{ __('Enter Reference (optional)') }}">
                                @error('reference') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="unit_price">{{ __('Rate') }}</label>
                                <input type="number" class="form-control" step="any" min="0"  wire:model.debounce.300ms="unit_price" placeholder="{{ __('Enter Fuel Price') }}" >
                                @error('unit_price') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="amount">{{ __('Total') }}</label>
                                <input type="number" step="any" min="0" class="form-control"  wire:model.debounce.300ms="amount" placeholder="{{ __('Enter Fillup Total') }}">
                                @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy" && $deduct_from == "account")
                                    @if (isset($account_balance) && isset($amount))
                                        @if ($account_balance < $amount)
                                        <small class="text-danger">{{ __('Fuel total amount exceeds') }} {{$selected_container->currency?->symbol}}{{ number_format($this->effectiveAccountBalance ?? $account_balance ?? 0, 2) }}, which is the fueling station money account balance.</small>
                                        @endif
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row">
                    <div class="form-group">
                             <div class="col-sm-10">
                                <label for="gender">{{ __('Fuel Order For?') }}<span class="required" style="color: red">*</span></label>
                                <div class="mb-10">
                                    <input type="radio" wire:model.debounce.300ms="type" value="Horse"  class="line-style" required  />
                                    <label for="one" class="radio-label">{{ __('Horse') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="type" value="Vehicle"  class="line-style" />
                                    <label for="one" class="radio-label">{{ __('Vehicle') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="type" value="Asset"  class="line-style"  />
                                    <label for="one" class="radio-label">{{ __('Asset') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="type" value="Other"  class="line-style"  />
                                    <label for="one" class="radio-label">{{ __('Other') }}</label>
                                </div>  
                            </div>
                            @error('type') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                     @if ($type == "Horse" || $type == "Vehicle")
                        <div class="row">
                            <div class="col-md-3">
                                @if ($type == "Horse")
                                    <div class="form-group">
                                        <label for="horses">{{ __('Horses') }}<span class="required" style="color: red">*</span></label>
                                        <input type="text" wire:model.debounce.300ms="searchHorse" placeholder="{{ __('Search horses...') }}" class="form-control">
                                        <select wire:model.debounce.300ms="selectedHorse" class="form-control" required size="4">
                                            <option value="">{{ __('Select Horse') }}</option>
                                            @foreach ($horses as $horse)
                                                <option value="{{$horse->id}}">{{$horse->identifier_label}}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedHorse') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @elseif($type == "Vehicle")
                                    <div class="form-group">
                                        <label for="vehicles">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                                        <input type="text" wire:model.debounce.300ms="searchHorse" placeholder="{{ __('Search horses...') }}" class="form-control">
                                        <select wire:model.debounce.300ms="selectedVehicle" class="form-control" required size="4">
                                            <option value="">{{ __('Select Vehicle') }}</option>
                                            @foreach ($vehicles as $vehicle)
                                                <option value="{{$vehicle->id}}"> {{$vehicle->identifier_label}} </option>
                                            @endforeach
                                        </select>
                                        @error('selectedVehicle') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="employees">{{ __('Employees(Driver)') }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" wire:model.debounce.300ms="searchEmployee" placeholder="{{ __('Search employees...') }}" class="form-control">
                                    <select wire:model.debounce.300ms="employee_id" class="form-control" required size="4">
                                        <option value="">{{ __('Select Employee') }}</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{$employee->id}}">{{ $employee->name }} {{$employee->surname}}</option>
                                        @endforeach
                                    </select>
                                    @error('employee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="trips">{{ __('Trips') }}</label>
                                    <input type="text" wire:model.debounce.300ms="searchTrip" placeholder="{{ __('Search trips...') }}" class="form-control">
                                    <select wire:model="pickTrip" class="form-control" size="4">
                                        <option value="">{{ __('Select trip(s) - pick one to add it') }}</option>
                                            @foreach ($trips as $trip)
                                            <option value="{{$trip->id}}">{{ $trip->trip_number }}{{ $trip->trip_ref ? "/".$trip->trip_ref : "" }} | {{$trip->start_date}} |
                                                @if ($trip->horse)
                                                    {{ $trip->horse ? $trip->horse->identifier_label : "" }}
                                                @endif
                                                @if ($trip->vehicle)
                                                    {{ $trip->vehicle ? $trip->vehicle->identifier_label : "" }}
                                                @endif
                                                |
                                                @php
                                                    $from = $trip->fromDestination ?? App\Models\Destination::find($trip->from);
                                                    $to = $trip->toDestination ?? App\Models\Destination::find($trip->to);
                                                @endphp
                                                From: {{$from ? $from->country->name : ""}} {{$from ? $from->city : ""}} {{$trip->loading_point ? $trip->loading_point->name : ""}} To: {{$to ? $to->country->name : ""}} {{$to ? $to->city : ""}} {{$trip->offloading_point ? $trip->offloading_point->name : ""}}</option>
                                            @endforeach
                                    </select>
                                    @error('selectedTrip') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mileage">{{ __('Mileage') }}<span class="required" style="color: red">*</span></label>
                                    @if ($mileage_is_live_from_cartrack)
                                        <span class="badge badge-success" title="{{ __('Pulled live from Cartrack') }}">{{ __('Live from Cartrack') }}</span>
                                    @endif
                                    @if ($mileage_is_live_from_ezytrack)
                                        <span class="badge badge-success" title="{{ __('Pulled live from EzyTrack') }}">{{ __('Live from EzyTrack') }}</span>
                                    @endif
                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="mileage" placeholder="{{ __('Enter Horse Mileage') }}" required>
                                    @error('mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="hours">{{ __('Hours') }}</label>
                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="hours" placeholder="{{ __('Enter Engine Hours') }}" >
                                    @error('hours') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        @include('livewire.fuels._trip_allocations')
                        @if ($selectedTrip)
                        <div class="row">
                            @include('livewire.fuels._customer_supplied', ['part' => 'funding', 'flag' => 'supplied_by_customer', 'customerField' => 'fuel_customer_id', 'customers' => $customers, 'selectable' => !$this->isBulkBuy && !($type == 'Horse' && $fuel_source == 'truck'), 'col' => 'col-md-6'])
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fuel_category">{{ __('Category') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="fuel_category" class="form-control" required>
                                        <option value="">{{ __('Select Category') }}</option>
                                        <option value="Self">{{ __('Self') }}</option>
                                        <option value="Transporter">{{ __('Transporter') }}</option>
                                        <option value="Customer">{{ __('Customer') }}</option>
                                    </select>
                                    @error('fuel_category') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            @include('livewire.fuels._customer_supplied', ['part' => 'customer', 'flag' => 'supplied_by_customer', 'customerField' => 'fuel_customer_id', 'customers' => $customers, 'selectable' => !$this->isBulkBuy && !($type == 'Horse' && $fuel_source == 'truck'), 'col' => 'col-md-6'])
                        </div>
                        @endif
                    @elseif($type == "Asset")
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="drivers">{{ __('Categories') }}</label>
                                <select wire:model.debounce.300ms="selectedCategory" class="form-control">
                                    <option value="">{{ __('Select Category') }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{$category->id}}">{{$category->name}} </option>
                                    @endforeach
                                </select>
                                    @error('selectedCategory') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="drivers">{{ __('Sub Categories') }}</label>
                                    <select wire:model.debounce.300ms="selectedCategoryValue" class="form-control">
                                        <option value="">{{ __('Select Sub Category') }}</option>
                                        @foreach ($category_values as $category_value)
                                            <option value="{{$category_value->id}}">{{$category_value->name}} </option>
                                        @endforeach
                                    </select>
                                    @error('selectedCategoryValue') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="drivers">{{ __('Assets') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="asset_id" class="form-control" required size="4">
                                        <option value="">{{ __('Select Asset') }}</option>
                                        @if (!is_null($selectedCategory))
                                        @foreach ($assets as $asset)
                                            <option value="{{$asset->id}}">{{$asset->product->brand ? $asset->product->brand->name : ""}} {{$asset->product ? $asset->product->name : ""}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    @error('asset_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    @endif
                   
                    <div class="form-group">
                        <label for="file">{{ __('Comments') }}</label>
                       <textarea wire:model.debounce.300ms="comments" class="form-control" cols="30" rows="4" placeholder="Write fuel order comments..."></textarea>
                        @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    @if($this->fuelOrderBlocked)
                        <div class="alert alert-danger guard-alert text-left" style="width:100%;">
                            <strong>{{ __('Cannot save fuel order:') }}</strong>
                            <ul>
                                @foreach($this->fuelOrderIssues as $issue)
                                    <li>{{ $issue }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @error('fuel_guard')
                        <div class="alert alert-danger text-left" style="width:100%;">{{ $message }}</div>
                    @enderror
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="store" @if($this->fuelOrderBlocked) disabled @endif><i class="fa fa-save"></i>{{ __('Save') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="fuelEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog  mw-100 w-70" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-edit"></i> {{ __('Edit Fuel Order') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                    <div class="modal-body">
                                <div class="mb-10">
                        <input type="checkbox" wire:model.debounce.300ms="attach_fuel_request"   class="line-style" />
                        <label for="one" class="radio-label">{{ __('Attach fuel request to this order.') }}</label>
                        @error('attach_fuel_request') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                    @if (!is_null($attach_fuel_request) && $attach_fuel_request == "True")
                        <div class="form-group">
                            <label for="horses">{{ __('Fuel Requisitions') }}<span class="required" style="color: red">*</span></label>
                            <input type="text" wire:model.debounce.300ms="searchRequest" placeholder="{{ __('Search requests...') }}" class="form-control">
                            <select wire:model.debounce.300ms="selectedFuelRequest" class="form-control" required size="4">
                                <option value="">{{ __('Select Fuel Request') }}</option>
                                @foreach ($fuel_requests as $fuel_request)
                                    <option value="{{$fuel_request->id}}">{{ __('CreatedBy:') }} {{$fuel_request->user?->name}} {{$fuel_request->user?->surname}} RequestedBy: {{$fuel_request->employee?->name}} {{$fuel_request->employee?->surname}} RequestFor:
                                        @if ($fuel_request->horse)
                                            {{$fuel_request->horse?->identifier_label}}
                                        @elseif ($fuel_request->vehicle)
                                            {{$fuel_request->vehicle?->identifier_label}}
                                        @elseif ($fuel_request->asset)
                                            {{$fuel_request->asset->product->brand ? $fuel_request->asset->product->brand->name : ""}} {{$fuel_request->asset->product ? $fuel_request->asset->product->name : ""}}
                                        @else
                                            Other
                                        @endif
                                        FuelType: {{$fuel_request->fuel_type}} Qty: {{$fuel_request->quantity ? $fuel_request->quantity."l" : ""}}
                                    </option>
                                @endforeach
                            </select>
                            @error('selectedFuelRequest') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    @endif
                    <div class="row">
                        @if ($type == "Horse")
                            <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Fuel Source') }}<span class="required" style="color: red">*</span></label>
                                        <div class="mb-10">
                                            <input type="radio" wire:model.debounce.300ms="fuel_source" value="station" class="line-style" required/>
                                            <label for="one" class="radio-label">{{ __('Fueling Station') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="fuel_source" value="truck" class="line-style" required/>
                                            <label for="one" class="radio-label">{{ __('Another Truck') }}</label>
                                        </div>
                                    </div>
                            </div>
                        @endif
                        <div class="{{ $type == "Horse" ? "col-md-8" : "col-md-12" }}">
                            @if ($type == "Horse" && $fuel_source == "truck")
                                <div class="form-group">
                                    <label for="source_horse">{{ __('Source Truck') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="selectedSourceHorse" class="form-control" required>
                                        <option value="">{{ __('Select Source Truck') }}</option>
                                        @foreach ($horses as $horse)
                                            @continue($horse->id == $selectedHorse)
                                            <option value="{{$horse->id}}">{{$horse->identifier_label}}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedSourceHorse') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    @if ($selectedSourceHorse)
                                        <div class="fuel-balance-card">
                                            <strong>{{ __('Available Fuel Balance') }}</strong>
                                            @if (is_numeric($source_horse_balance))
                                                <span>{{ number_format($source_horse_balance, 2) }} L</span>
                                            @else
                                                <span class="text-danger">{{ __('Not set') }}</span>
                                                <a href="#" wire:click.prevent="openSourceHorseBalanceModal({{ $selectedSourceHorse }})">{{ __('Click here to update') }}</a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="form-group">
                                    <label for="vendors">{{ __('Fueling Station') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="selectedContainer" class="form-control" required>
                                        <option value="">{{ __('Select Fueling Station') }}</option>
                                        @include('containers._station_options')
                                    </select>
@include('containers._station_vendor_note')
                                    @error('selectedContainer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    <small>  <a href="{{ route('containers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Fueling Station') }}</a></small> <a href="#" wire:click.prevent="refreshStations" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    @if (!is_null($selectedContainer) && isset($selected_container) )
                                        @if ($selected_container->purchase_type == "Bulk Buy")
                                            <div class="fuel-balance-card">
                                                @if (isset($container_balance))
                                                    <strong>{{ __('Quantity Balance') }}</strong>
                                                    <span>{{ number_format($this->effectiveContainerBalance ?? $container_balance ?? 0, 2) }} L</span>
                                                @endif
                                                @if (isset($account_balance))
                                                    <strong class="mt-1">{{ __('Account Balance') }}</strong>
                                                    <span>{{$selected_container->currency?->symbol}}{{ number_format($this->effectiveAccountBalance ?? $account_balance ?? 0, 2) }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date">{{ __('Fuel Type') }}<span class="required" style="color: red">*</span></label>
                                <select class="form-control" wire:model.debounce.300ms="fuel_type" required @if($fuel_type_locked) disabled @endif>
                                    <option value="">{{ __('Select Fuel Type') }}</option>
                                    <option value="Diesel">{{ __('Diesel') }}</option>
                                    <option value="Petrol">{{ __('Petrol') }}</option>
                                </select>
                                @error('fuel_type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date">{{ __('Fill Up Date') }}<span class="required" style="color: red">*</span></label>
                                <input type="datetime-local" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter FillUp Date') }}" required>
                                @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label for="gender">{{ __('Type for fillup') }}<span class="required" style="color: red">*</span></label>
                                    <div class="radio">
                                        <label>
                                        <input type="radio" wire:model.debounce.300ms="fillup" id="optionsRadios1" value="1" required {{ isset($fuel_trip) ? "disabled" : "" }}>
                                        {{ __('Initial') }}
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                        <input type="radio"  wire:model.debounce.300ms="fillup" id="optionsRadios2" value="0" >
                                        {{ __('Top Up') }}
                                        </label>
                                    </div>
                                    @if (isset($fuel_trip))
                                    <small style="color:red">{{ __('An initial fuel order created already.') }}</small>
                                    @endif
                                </div>   
                                @error('fillup') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="quantity">{{ __('Quantity') }}<span class="required text-danger">*</span></label>
                                @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                    <input type="number" step="any"  max="{{$container_balance}}" class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Qty') }}"  required/>
                                @else
                                    <input type="number" step="any"  class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Qty') }}"  required/>
                                @endif
                                @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                @if (isset($trip_fuel) && isset($horse_fuel_total))
                                    @if ($trip_fuel > $horse_fuel_total)
                                    <small style="color: red">{{ __('Total horse fuel is less than trip fuel.') }}</small>
                                    @endif
                                @endif
                              
                                @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                    @if (isset($container_balance) && isset($quantity))
                                        @if (($this->effectiveContainerBalance ?? $container_balance) < $quantity)
                                        <small class="text-danger">{{ __('Fuel order exceeds') }} {{ number_format($this->effectiveContainerBalance ?? $container_balance ?? 0, 2) }} litres, which is the fueling station balance.</small>
                                        @endif
                                    @endif
                                @endif
                                @if (isset($fuel_tank_capacity) && $fuel_tank_capacity > 0)
                                    @if ($fuel_tank_capacity < $quantity)
                                        <small style="color: red">{{ __('Fuel order exceeds') }} {{ $fuel_tank_capacity }} litres, which is horse fuel tank capacity.</small>
                                    @endif
                                @else   
                                    @if ($selected_horse)
                                        <small style="color: green">{{ __('Horse') }} <a href="{{ route('horses.show',$selected_horse->id) }}" target="_blank" style="color: blue">{{ __('Horse') }} {{ $selected_horse->registration_number }}</a> {{ __('fuel tank capacity not set.') }}</small>
                                    @endif
                                @endif
                               
                            </div>
                        </div>
                       <div class="col-md-4">
                            <div class="form-group">
                                <label for="is_full_tank">
                                    {{ __('Full Tank Refill?') }} <span class="required text-danger">*</span>
                                </label>

                                <select class="form-control"
                                        wire:model.defer="is_full_tank"
                                        required>
                                    <option value="">{{ __('Select Option') }}</option>
                                    <option value="1">{{ __('Yes - Tank Filled Completely') }}</option>
                                    <option value="0">{{ __('No - Partial Refill') }}</option>
                                </select>

                                @error('is_full_tank')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="currencies">{{ __('Currencies') }}</label>
                                <select class="form-control" wire:model.debounce.300ms="selectedCurrency" >
                                    <option value="">{{ __('Select Currency') }} </option>
                                    @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                    @endforeach
                                </select>
                                @error('selectedCurrency') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                            @if (!is_null($selectedCurrency))
                                @if ($company)
                                    @if ($selectedCurrency != $company->currency_id)
                                    <div class="form-group">
                                        <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate"  placeholder="Exchange Rate {{$selected_currency ? "From ".$selected_currency->name : ""}} {{$company->currency ? "To ".$company->currency->name : ""}}" required>
                                        @error('exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small style="color: green">{{$selected_currency ? " 1 ".$selected_currency->name." is how much in" : ""}} {{$company->currency ? $company->currency->name." ?" : ""}}</small>
                                        <small>{{$exchange_amount ? "The converted amount is: ".$exchange_amount : ""}}</small> <br>
                                    </div> 
                                    @endif
                                @endif
                            @endif
                        </div>
                    </div>
                   
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="reference">{{ __('Reference') }}</label>
                                <input type="text" class="form-control" maxlength="255" wire:model.debounce.300ms="reference" placeholder="{{ __('Enter Reference (optional)') }}">
                                @error('reference') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="unit_price">{{ __('Rate') }}</label>
                                <input type="number" class="form-control" step="any" min="0"  wire:model.debounce.300ms="unit_price" placeholder="{{ __('Enter Fuel Price') }}" >
                                @error('unit_price') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="amount">{{ __('Total') }}</label>
                                <input type="number" step="any" min="0" class="form-control"  wire:model.debounce.300ms="amount" placeholder="{{ __('Enter Fillup Total') }}">
                                @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy" && $deduct_from == "account")
                                    @if (isset($account_balance) && isset($amount))
                                        @if ($account_balance < $amount)
                                        <small class="text-danger">{{ __('Fuel total amount exceeds') }} {{$selected_container->currency?->symbol}}{{ number_format($this->effectiveAccountBalance ?? $account_balance ?? 0, 2) }}, which is the fueling station money account balance.</small>
                                        @endif
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row">
                    <div class="form-group">
                             <div class="col-sm-10">
                                <label for="gender">{{ __('Fuel Order For?') }}<span class="required" style="color: red">*</span></label>
                                <div class="mb-10">
                                    <input type="radio" wire:model.debounce.300ms="type" value="Horse"  class="line-style" required  />
                                    <label for="one" class="radio-label">{{ __('Horse') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="type" value="Vehicle"  class="line-style" />
                                    <label for="one" class="radio-label">{{ __('Vehicle') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="type" value="Asset"  class="line-style"  />
                                    <label for="one" class="radio-label">{{ __('Asset') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="type" value="Other"  class="line-style"  />
                                    <label for="one" class="radio-label">{{ __('Other') }}</label>
                                </div>  
                            </div>
                            @error('type') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                     @if ($type == "Horse" || $type == "Vehicle")
                        <div class="row">
                            <div class="col-md-3">
                                @if ($type == "Horse")
                                    <div class="form-group">
                                        <label for="horses">{{ __('Horses') }}<span class="required" style="color: red">*</span></label>
                                        <input type="text" wire:model.debounce.300ms="searchHorse" placeholder="{{ __('Search horses...') }}" class="form-control">
                                        <select wire:model.debounce.300ms="selectedHorse" class="form-control" required size="4">
                                            <option value="">{{ __('Select Horse') }}</option>
                                            @foreach ($horses as $horse)
                                                <option value="{{$horse->id}}">{{$horse->identifier_label}}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedHorse') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @elseif($type == "Vehicle")
                                    <div class="form-group">
                                        <label for="vehicles">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                                        <input type="text" wire:model.debounce.300ms="searchHorse" placeholder="{{ __('Search horses...') }}" class="form-control">
                                        <select wire:model.debounce.300ms="selectedVehicle" class="form-control" required size="4">
                                            <option value="">{{ __('Select Vehicle') }}</option>
                                            @foreach ($vehicles as $vehicle)
                                                <option value="{{$vehicle->id}}"> {{$vehicle->identifier_label}} </option>
                                            @endforeach
                                        </select>
                                        @error('selectedVehicle') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="employees">{{ __('Employees(Driver)') }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" wire:model.debounce.300ms="searchEmployee" placeholder="{{ __('Search employees...') }}" class="form-control">
                                    <select wire:model.debounce.300ms="employee_id" class="form-control" required size="4">
                                        <option value="">{{ __('Select Employee') }}</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{$employee->id}}">{{ $employee->name }} {{$employee->surname}}</option>
                                        @endforeach
                                    </select>
                                    @error('employee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="trips">{{ __('Trips') }}</label>
                                    <input type="text" wire:model.debounce.300ms="searchTrip" placeholder="{{ __('Search trips...') }}" class="form-control">
                                    <select wire:model="pickTrip" class="form-control" size="4">
                                        <option value="">{{ __('Select trip(s) - pick one to add it') }}</option>
                                            @foreach ($trips as $trip)
                                            <option value="{{$trip->id}}">{{ $trip->trip_number }}{{ $trip->trip_ref ? "/".$trip->trip_ref : "" }} | {{$trip->start_date}} |
                                                @if ($trip->horse)
                                                    {{ $trip->horse ? $trip->horse->identifier_label : "" }}
                                                @endif
                                                @if ($trip->vehicle)
                                                    {{ $trip->vehicle ? $trip->vehicle->identifier_label : "" }}
                                                @endif
                                                |
                                                @php
                                                    $from = $trip->fromDestination ?? App\Models\Destination::find($trip->from);
                                                    $to = $trip->toDestination ?? App\Models\Destination::find($trip->to);
                                                @endphp
                                                From: {{$from ? $from->country->name : ""}} {{$from ? $from->city : ""}} {{$trip->loading_point ? $trip->loading_point->name : ""}} To: {{$to ? $to->country->name : ""}} {{$to ? $to->city : ""}} {{$trip->offloading_point ? $trip->offloading_point->name : ""}}</option>
                                            @endforeach
                                    </select>
                                    @error('selectedTrip') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mileage">{{ __('Mileage') }}<span class="required" style="color: red">*</span></label>
                                    @if ($mileage_is_live_from_cartrack)
                                        <span class="badge badge-success" title="{{ __('Pulled live from Cartrack') }}">{{ __('Live from Cartrack') }}</span>
                                    @endif
                                    @if ($mileage_is_live_from_ezytrack)
                                        <span class="badge badge-success" title="{{ __('Pulled live from EzyTrack') }}">{{ __('Live from EzyTrack') }}</span>
                                    @endif
                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="mileage" placeholder="{{ __('Enter Horse Mileage') }}" required>
                                    @error('mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="hours">{{ __('Hours') }}</label>
                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="hours" placeholder="{{ __('Enter Engine Hours') }}" >
                                    @error('hours') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        @include('livewire.fuels._trip_allocations')
                        @if ($selectedTrip)
                        <div class="row">
                            @include('livewire.fuels._customer_supplied', ['part' => 'funding', 'flag' => 'supplied_by_customer', 'customerField' => 'fuel_customer_id', 'customers' => $customers, 'selectable' => !$this->isBulkBuy && !($type == 'Horse' && $fuel_source == 'truck'), 'col' => 'col-md-6'])
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fuel_category">{{ __('Category') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="fuel_category" class="form-control" required>
                                        <option value="">{{ __('Select Category') }}</option>
                                        <option value="Self">{{ __('Self') }}</option>
                                        <option value="Transporter">{{ __('Transporter') }}</option>
                                        <option value="Customer">{{ __('Customer') }}</option>
                                    </select>
                                    @error('fuel_category') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            @include('livewire.fuels._customer_supplied', ['part' => 'customer', 'flag' => 'supplied_by_customer', 'customerField' => 'fuel_customer_id', 'customers' => $customers, 'selectable' => !$this->isBulkBuy && !($type == 'Horse' && $fuel_source == 'truck'), 'col' => 'col-md-6'])
                        </div>
                        @endif
                    @elseif($type == "Asset")
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="drivers">{{ __('Categories') }}</label>
                                <select wire:model.debounce.300ms="selectedCategory" class="form-control">
                                    <option value="">{{ __('Select Category') }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{$category->id}}">{{$category->name}} </option>
                                    @endforeach
                                </select>
                                    @error('selectedCategory') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="drivers">{{ __('Sub Categories') }}</label>
                                    <select wire:model.debounce.300ms="selectedCategoryValue" class="form-control">
                                        <option value="">{{ __('Select Sub Category') }}</option>
                                        @foreach ($category_values as $category_value)
                                            <option value="{{$category_value->id}}">{{$category_value->name}} </option>
                                        @endforeach
                                    </select>
                                    @error('selectedCategoryValue') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="drivers">{{ __('Assets') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="asset_id" class="form-control" required size="4">
                                        <option value="">{{ __('Select Asset') }}</option>
                                        @if (!is_null($selectedCategory))
                                        @foreach ($assets as $asset)
                                            <option value="{{$asset->id}}">{{$asset->product->brand ? $asset->product->brand->name : ""}} {{$asset->product ? $asset->product->name : ""}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    @error('asset_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    @endif
                   
                    <div class="form-group">
                        <label for="file">{{ __('Comments') }}</label>
                       <textarea wire:model.debounce.300ms="comments" class="form-control" cols="30" rows="4" placeholder="Write fuel order comments..."></textarea>
                        @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    @if($this->fuelOrderBlocked)
                        <div class="alert alert-danger guard-alert text-left" style="width:100%;">
                            <strong>{{ __('Cannot update fuel order:') }}</strong>
                            <ul>
                                @foreach($this->fuelOrderIssues as $issue)
                                    <li>{{ $issue }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @error('fuel_guard')
                        <div class="alert alert-danger text-left" style="width:100%;">{{ $message }}</div>
                    @enderror
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="update" @if($this->fuelOrderBlocked) disabled @endif><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="fuelTopupModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-plus"></i>{{ __('Fuel Top Up') }}  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="storeTopup()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group">
                                 <div class="col-sm-10">
                                    <label for="gender">{{ __('Fuel Order For?') }}<span class="required" style="color: red">*</span></label>
                                    <div class="mb-10">
                                        <input type="radio" wire:model.debounce.300ms="type" value="Horse"  class="line-style"  />
                                        <label for="one" class="radio-label">{{ __('Horse') }}</label>
                                        <input type="radio" wire:model.debounce.300ms="type" value="Vehicle"  class="line-style" />
                                        <label for="one" class="radio-label">{{ __('Vehicle') }}</label>
                                        <input type="radio" wire:model.debounce.300ms="type" value="Asset"  class="line-style"  />
                                        <label for="one" class="radio-label">{{ __('Asset') }}</label>
                                        <input type="radio" wire:model.debounce.300ms="type" value="Other"  class="line-style"  />
                                        <label for="one" class="radio-label">{{ __('Other') }}</label>
                                    </div>  
                                </div>
                                @error('type') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                       
                         @if (isset($type) && $type == "Horse")
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="horses">{{ __('Horses') }}<span class="required" style="color: red">*</span></label>
                                   <select wire:model.debounce.300ms="selectedHorse" class="form-control" required>
                                       <option value="">{{ __('Select Horse') }}</option>
                                      @foreach ($horses as $horse)
                                          <option value="{{$horse->id}}">{{$horse->identifier_label}}</option>
                                      @endforeach
                                   </select>
                                    @error('selectedHorse') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="trips">{{ __('Trips') }}</label>
                                   <select wire:model.debounce.300ms="selectedTrip" class="form-control" >
                                       <option value="">{{ __('Select Trip') }}</option>
                                      @foreach ($trips as $trip)
                                      <option value="{{$trip->id}}">{{ $trip->trip_number }}{{ $trip->trip_ref ? "/".$trip->trip_ref : "" }} | {{ $trip->horse ? $trip->horse->registration_number : "" }} | <strong>{{ __('From:') }}</strong> {{$trip->loading_point ? $trip->loading_point->name : ""}} <strong>{{ __('To:') }}</strong> {{$trip->offloading_point ? $trip->offloading_point->name : ""}}</option>
                                      @endforeach
                                   </select>
                                    @error('selectedTrip') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                     
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="mileage">{{ __('Mileage') }}<span class="required" style="color: red">*</span></label>
                                    @if ($mileage_is_live_from_cartrack)
                                        <span class="badge badge-success" title="{{ __('Pulled live from Cartrack') }}">{{ __('Live from Cartrack') }}</span>
                                    @endif
                                    @if ($mileage_is_live_from_ezytrack)
                                        <span class="badge badge-success" title="{{ __('Pulled live from EzyTrack') }}">{{ __('Live from EzyTrack') }}</span>
                                    @endif
                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="mileage" placeholder="{{ __('Enter Horse Mileage') }}" required>
                                    @error('mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                              <div class="col-md-4">
                            <div class="form-group">
                                <label for="hours">{{ __('Hours') }}</label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="hours" placeholder="{{ __('Enter Engine Hours') }}" >
                                @error('hours') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="vendors">{{ __('Fueling Station') }}<span class="required" style="color: red">*</span></label>
                                   <select wire:model.debounce.300ms="selectedContainer" class="form-control" required>
                                       <option value="">{{ __('Select Fueling Station') }}</option>
                                      @include('containers._station_options')
                                   </select>
@include('containers._station_vendor_note')
                                    @error('selectedContainer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    <small>  <a href="{{ route('containers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Fueling Station') }}</a></small> <a href="#" wire:click.prevent="refreshStations" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a> 
                                    @if (!is_null($selectedContainer) && isset($selected_container) )
                                        @if ($selected_container->purchase_type == "Bulk Buy")
                                            <div class="fuel-balance-card">
                                                @if (isset($container_balance))
                                                    <strong>{{ __('Quantity Balance') }}</strong>
                                                    <span>{{ number_format($this->effectiveContainerBalance ?? $container_balance ?? 0, 2) }} L</span>
                                                @endif
                                                @if (isset($account_balance))
                                                    <strong class="mt-1">{{ __('Account Balance') }}</strong>
                                                    <span>{{$selected_container->currency?->symbol}}{{ number_format($this->effectiveAccountBalance ?? $account_balance ?? 0, 2) }}</span>
                                                @endif
                                            </div>
                                        @endif 
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date">{{ __('Fill Up Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="datetime-local" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter FillUp Date') }}" required>
                                    @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="col-sm-10">
                                        <label for="gender">{{ __('Type for fillup') }}<span class="required" style="color: red">*</span></label>
                                        <div class="radio">
                                            <label>
                                            <input type="radio" wire:model.debounce.300ms="fillup" id="optionsRadios1" value="1" required>
                                            {{ __('Initial') }}
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                            <input type="radio"  wire:model.debounce.300ms="fillup" id="optionsRadios2" value="0" required>
                                            {{ __('Top Up') }}
                                            </label>
                                        </div>
                                        </div>
                                        @error('fillup') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quantity">{{ __('Quantity') }}</label>

                                    @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                        <input type="number" step="any"  max="{{$container_balance}}" class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Qty') }}"  />
                                    @else
                                        <input type="number" step="any"  class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Qty') }}"  />
                                    @endif
                                    @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    @if (isset($trip_fuel) && isset($horse_fuel_total))
                                        @if ($trip_fuel > $horse_fuel_total)
                                        <small style="color: red">{{ __('Total horse fuel is less than trip fuel.') }}</small>
                                        @endif
                                    @endif
                                
                                    @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                        @if (isset($container_balance) && isset($quantity))
                                            @if ($container_balance < $quantity)
                                            <small style="color: red">{{ __('Fuel order exceeds') }} {{ $container_balance }} litres, which is the fueling station balance.</small>
                                            @endif
                                        @endif
                                    @endif
                                
                                    @if (isset($fuel_tank_capacity) && $fuel_tank_capacity > 0)
                                        @if ($fuel_tank_capacity < $quantity)
                                            <small style="color: red">{{ __('Fuel order exceeds') }} {{ $fuel_tank_capacity }} litres, which is horse fuel tank capacity.</small>
                                        @endif
                                    @else   
                                        @if ($selected_horse)
                                            <small style="color: green">{{ __('Horse') }} <a href="{{ route('horses.show',$selected_horse->id) }}" target="_blank" style="color: blue">{{ __('Horse') }} {{ $selected_horse->registration_number }}</a> {{ __('fuel tank capacity not set.') }}</small>
                                        @endif
                                    @endif
                                   
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="currencies">{{ __('Currencies') }}</label>
                                    <select class="form-control" wire:model.debounce.300ms="selectedCurrency" >
                                        <option value="">{{ __('Select Currency') }} </option>
                                        @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedCurrency') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                                @if (!is_null($selectedCurrency))
                                @if ($company)
                                    @if ($selectedCurrency != $company->currency_id)
                                    <div class="form-group">
                                        <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate"  placeholder="Exchange Rate {{$selected_currency ? "From ".$selected_currency->name : ""}} {{$company->currency ? "To ".$company->currency->name : ""}}" required>
                                        @error('exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small style="color: green">{{$selected_currency ? " 1 ".$selected_currency->name." is how much in" : ""}} {{$company->currency ? $company->currency->name." ?" : ""}}</small>
                                        <small>{{$exchange_amount ? "The converted amount is: ".$exchange_amount : ""}}</small> <br>
                                    </div> 
                                    @endif
                                @endif
                            @endif
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="unit_price">{{ __('Rate') }}</label>
                                    <input type="number" class="form-control" step="any" min="0"  wire:model.debounce.300ms="unit_price" placeholder="{{ __('Enter Fuel Price') }}" >
                                    @error('unit_price') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">{{ __('Total') }}</label>
                                    <input type="number" step="any" min="0" class="form-control"  wire:model.debounce.300ms="amount" placeholder="{{ __('Enter Fillup Total') }}">
                                    @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="file">{{ __('Comments') }}</label>
                           <textarea wire:model.debounce.300ms="comments" class="form-control" cols="30" rows="4" placeholder="Write fuel order comments..."></textarea>
                            @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
    
                        @elseif (isset($type) && $type == "Vehicle")
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vehicles">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                                   <select wire:model.debounce.300ms="selectedVehicle" class="form-control" required>
                                       <option value="">{{ __('Select Vehicle') }}</option>
                                      @foreach ($vehicles as $vehicle)
                                          <option value="{{$vehicle->id}}"> {{$vehicle->identifier_label}} </option>
                                      @endforeach
                                   </select>
                                    @error('selectedVehicle') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="employees">{{ __('Employees') }}<span class="required" style="color: red">*</span></label>
                                   <select wire:model.debounce.300ms="employee_id" class="form-control" required>
                                       <option value="">{{ __('Select Employee') }}</option>
                                      @foreach ($employees as $employee)
                                          <option value="{{$employee->id}}">{{ $employee->name }} {{$employee->surname}}</option>
                                      @endforeach
                                   </select>
                                    @error('employee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="trips">{{ __('Trips') }}</label>
                           <select wire:model.debounce.300ms="selectedTrip" class="form-control" >
                               <option value="">{{ __('Select Trip') }}</option>
                              @foreach ($trips as $trip)
                              <option value="{{$trip->id}}">{{ $trip->trip_number }}{{ $trip->trip_ref ? "/".$trip->trip_ref : "" }} | {{ $trip->horse ? $trip->horse->registration_number : "" }} | <strong>{{ __('From:') }}</strong> {{$trip->loading_point ? $trip->loading_point->name : ""}} <strong>{{ __('To:') }}</strong> {{$trip->offloading_point ? $trip->offloading_point->name : ""}}</option>
                              @endforeach
                           </select>
                            @error('selectedTrip') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="mileage">{{ __('Mileage') }}<span class="required" style="color: red">*</span></label>
                                    @if ($mileage_is_live_from_cartrack)
                                        <span class="badge badge-success" title="{{ __('Pulled live from Cartrack') }}">{{ __('Live from Cartrack') }}</span>
                                    @endif
                                    @if ($mileage_is_live_from_ezytrack)
                                        <span class="badge badge-success" title="{{ __('Pulled live from EzyTrack') }}">{{ __('Live from EzyTrack') }}</span>
                                    @endif
                                    <input type="text" class="form-control" wire:model.debounce.300ms="mileage" required placeholder="{{ __('Enter Vehicle Mileage') }}">
                                    @error('mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                              <div class="col-md-4">
                            <div class="form-group">
                                <label for="hours">{{ __('Hours') }}</label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="hours" placeholder="{{ __('Enter Engine Hours') }}" >
                                @error('hours') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="vendors">{{ __('Fueling Station') }}<span class="required" style="color: red">*</span></label>
                                   <select wire:model.debounce.300ms="selectedContainer" class="form-control" required>
                                       <option value="">{{ __('Select Fueling Station') }}</option>
                                      @include('containers._station_options')
                                   </select>
@include('containers._station_vendor_note')
                                    @error('selectedContainer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    <small>  <a href="{{ route('containers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Fueling Station') }}</a></small> <a href="#" wire:click.prevent="refreshStations" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a> 
                                    @if (!is_null($selectedContainer) && isset($selected_container) )
                                        @if ($selected_container->purchase_type == "Bulk Buy")
                                            <div class="fuel-balance-card">
                                                @if (isset($container_balance))
                                                    <strong>{{ __('Quantity Balance') }}</strong>
                                                    <span>{{ number_format($this->effectiveContainerBalance ?? $container_balance ?? 0, 2) }} L</span>
                                                @endif
                                                @if (isset($account_balance))
                                                    <strong class="mt-1">{{ __('Account Balance') }}</strong>
                                                    <span>{{$selected_container->currency?->symbol}}{{ number_format($this->effectiveAccountBalance ?? $account_balance ?? 0, 2) }}</span>
                                                @endif
                                            </div>
                                        @endif 
                                    @endif
                                </div>
                            </div>
                        </div>
                     
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date">{{ __('Fill Up Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter FillUp Date') }}" required>
                                    @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                 <div class="col-sm-10">
                                    <label for="gender">{{ __('Type for fillup') }}<span class="required" style="color: red">*</span></label>
                                    <div class="radio">
                                        <label>
                                        <input type="radio" wire:model.debounce.300ms="fillup" id="optionsRadios1" value="1" required>
                                        {{ __('Initial') }}
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                        <input type="radio"  wire:model.debounce.300ms="fillup" id="optionsRadios2" value="0" required>
                                        {{ __('Top Up') }}
                                        </label>
                                    </div>
                                </div>
                                @error('fillup') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quantity">{{ __('Quantity') }}</label>
                                    @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                        <input type="number" step="any"  max="{{$container_balance}}" class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Qty') }}"  />
                                    @else
                                        <input type="number" step="any"  class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Qty') }}"  />
                                    @endif
                                    @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    @if (isset($trip_fuel) && isset($horse_fuel_total))
                                        @if ($trip_fuel > $horse_fuel_total)
                                        <small style="color: red">{{ __('Total horse fuel is less than trip fuel.') }}</small>
                                        @endif
                                    @endif
                                
                                    @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                        @if (isset($container_balance) && isset($quantity))
                                            @if ($container_balance < $quantity)
                                            <small style="color: red">{{ __('Fuel order exceeds') }} {{ $container_balance }} litres, which is the fueling station balance.</small>
                                            @endif
                                        @endif
                                    @endif
                                
                                    @if (isset($fuel_tank_capacity) && $fuel_tank_capacity > 0)
                                        @if ($fuel_tank_capacity < $quantity)
                                            <small style="color: red">{{ __('Fuel order exceeds') }} {{ $fuel_tank_capacity }} litres, which is horse fuel tank capacity.</small>
                                        @endif
                                    @else   
                                        @if ($selected_horse)
                                            <small style="color: green">{{ __('Horse') }} <a href="{{ route('horses.show',$selected_horse->id) }}" target="_blank" style="color: blue">{{ __('Horse') }} {{ $selected_horse->registration_number }}</a> {{ __('fuel tank capacity not set.') }}</small>
                                        @endif
                                    @endif
                                </div>
                                
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="currencies">{{ __('Currencies') }}</label>
                                    <select class="form-control" wire:model.debounce.300ms="selectedCurrency" >
                                        <option value="">{{ __('Select Currency') }} </option>
                                        @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedCurrency') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                               @if (!is_null($selectedCurrency))
                                @if ($company)
                                    @if ($selectedCurrency != $company->currency_id)
                                    <div class="form-group">
                                        <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate"  placeholder="Exchange Rate {{$selected_currency ? "From ".$selected_currency->name : ""}} {{$company->currency ? "To ".$company->currency->name : ""}}" required>
                                        @error('exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small style="color: green">{{$selected_currency ? " 1 ".$selected_currency->name." is how much in" : ""}} {{$company->currency ? $company->currency->name." ?" : ""}}</small>
                                        <small>{{$exchange_amount ? "The converted amount is: ".$exchange_amount : ""}}</small> <br>
                                    </div> 
                                    @endif
                                    @endif
                                @endif
                            </div>
                        </div>
                       
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="unit_price">{{ __('Rate') }}</label>
                                    <input type="number" class="form-control" step="any" min="0"  wire:model.debounce.300ms="unit_price" placeholder="{{ __('Enter Fuel Price') }}" >
                                    @error('unit_price') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">{{ __('Total') }}</label>
                                    <input type="number" step="any" min="0" class="form-control"  wire:model.debounce.300ms="amount" placeholder="{{ __('Enter Fillup Total') }}">
                                    @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                      
                        <div class="form-group">
                            <label for="file">{{ __('Comments') }}</label>
                           <textarea wire:model.debounce.300ms="comments" class="form-control" cols="30" rows="4" placeholder="Write fuel order comments..."></textarea>
                            @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
    
                    @elseif (isset($type) && $type == "Asset")
    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="drivers">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="selectedCategory" class="form-control" required >
                                   <option value="">{{ __('Select Category') }}</option>
                                  @foreach ($categories as $category)
                                      <option value="{{$category->id}}">{{$category->name}} </option>
                                  @endforeach
                               </select>
                                @error('selectedCategory') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="drivers">{{ __('Sub Categories') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="selectedCategoryValue" class="form-control" required >
                                   <option value="">{{ __('Select Sub Category') }}</option>
                                  @foreach ($category_values as $category_value)
                                      <option value="{{$category_value->id}}">{{$category_value->name}} </option>
                                  @endforeach
                               </select>
                                @error('selectedCategoryValue') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="drivers">{{ __('Assets') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="asset_id" class="form-control" required >
                                   <option value="">{{ __('Select Asset') }}</option>
                                   @if (!is_null($selectedCategory))
                                   @foreach ($assets as $asset)
                                      <option value="{{$asset->id}}">{{$asset->product->brand ? $asset->product->brand->name : ""}} {{$asset->product ? $asset->product->name : ""}}</option>
                                  @endforeach
                                  @endif
                               </select>
                                @error('asset_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vendors">{{ __('Fueling Station') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="selectedContainer" class="form-control" required>
                                   <option value="">{{ __('Select Fueling Station') }}</option>
                                  @include('containers._station_options')
                               </select>
@include('containers._station_vendor_note')
                                @error('selectedContainer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                <small>  <a href="{{ route('containers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Fueling Station') }}</a></small> <a href="#" wire:click.prevent="refreshStations" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a> 
                                @if (!is_null($selectedContainer) && isset($selected_container) )
                                    @if ($selected_container->purchase_type == "Bulk Buy")
                                        @if (isset($container_balance))
                                            <br>
                                            <small style="color:green">{{ __('Available fuel balance is') }} {{ number_format($container_balance ?? 0 , 2) }}ltrs</small>    
                                        @endif
                                        @if (isset($account_balance))
                                            <br>
                                            <small style="color:green">{{ __('Available account balance is') }} {{$selected_container->currency?->symbol}}{{ number_format($account_balance ?? 0 , 2) }}</small>    
                                        @endif
                                    @endif 
                                @endif
                        </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date">{{ __('Fill Up Date') }}<span class="required" style="color: red">*</span></label>
                                <input type="datetime-local" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter FillUp Date') }}" required>
                                @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                 <div class="col-sm-10">
                                    <label for="gender">{{ __('Type for fillup') }}<span class="required" style="color: red">*</span></label>
                                    <div class="radio">
                                        <label>
                                        <input type="radio" wire:model.debounce.300ms="fillup" id="optionsRadios1" value="1" required>
                                        {{ __('Initial') }}
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                        <input type="radio"  wire:model.debounce.300ms="fillup" id="optionsRadios2" value="0" required>
                                        {{ __('Top Up') }}
                                        </label>
                                    </div>
                                </div>
                                @error('fillup') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quantity">{{ __('Quantity') }}</label>
                                @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                    <input type="number" step="any"  max="{{$container_balance}}" class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Qty') }}"  />
                                @else
                                    <input type="number" step="any"  class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Qty') }}"  />
                                @endif
                                @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                @if (isset($trip_fuel) && isset($horse_fuel_total))
                                    @if ($trip_fuel > $horse_fuel_total)
                                    <small style="color: red">{{ __('Total horse fuel is less than trip fuel.') }}</small>
                                    @endif
                                @endif
                              
                                @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                    @if (isset($container_balance) && isset($quantity))
                                        @if (($this->effectiveContainerBalance ?? $container_balance) < $quantity)
                                        <small class="text-danger">{{ __('Fuel order exceeds') }} {{ number_format($this->effectiveContainerBalance ?? $container_balance ?? 0, 2) }} litres, which is the fueling station balance.</small>
                                        @endif
                                        
                                    @endif
                                @endif
                               
                                @if (isset($fuel_tank_capacity) && $fuel_tank_capacity > 0)
                                    @if ($fuel_tank_capacity < $quantity)
                                        <small style="color: red">{{ __('Fuel order exceeds') }} {{ $fuel_tank_capacity }} litres, which is horse fuel tank capacity.</small>
                                    @endif
                                @else   
                                    @if ($selected_horse)
                                        <small style="color: green">{{ __('Horse') }} <a href="{{ route('horses.show',$selected_horse->id) }}" target="_blank" style="color: blue">{{ __('Horse') }} {{ $selected_horse->registration_number }}</a> {{ __('fuel tank capacity not set.') }}</small>
                                    @endif
                                @endif
                            </div>
                            
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="currencies">{{ __('Currencies') }}</label>
                                <select class="form-control" wire:model.debounce.300ms="selectedCurrency" >
                                    <option value="">{{ __('Select Currency') }} </option>
                                    @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                    @endforeach
                                </select>
                                @error('selectedCurrency') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                            @if (!is_null($selectedCurrency))
                                @if ($company)
                                    @if ($selectedCurrency != $company->currency_id)
                                    <div class="form-group">
                                        <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate"  placeholder="Exchange Rate {{$selected_currency ? "From ".$selected_currency->name : ""}} {{$company->currency ? "To ".$company->currency->name : ""}}" required>
                                        @error('exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small style="color: green">{{$selected_currency ? " 1 ".$selected_currency->name." is how much in" : ""}} {{$company->currency ? $company->currency->name." ?" : ""}}</small>
                                        <small>{{$exchange_amount ? "The converted amount is: ".$exchange_amount : ""}}</small> <br>
                                    </div> 
                                    @endif
                                @endif
                            @endif
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="unit_price">{{ __('Rate') }}</label>
                                <input type="number" class="form-control" step="any" min="0"  wire:model.debounce.300ms="unit_price" placeholder="{{ __('Enter Fuel Price') }}" >
                                @error('unit_price') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="amount">{{ __('Total') }}</label>
                                <input type="number" step="any" min="0" class="form-control"  wire:model.debounce.300ms="amount" placeholder="{{ __('Enter Fillup Total') }}">
                                @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="file">{{ __('Comments') }}</label>
                       <textarea wire:model.debounce.300ms="comments" class="form-control" cols="30" rows="4" placeholder="Write fuel order comments..."></textarea>
                        @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
    
                    @elseif (isset($type) && $type == "Other")
                    <div class="form-group">
                        <label for="vendors">{{ __('Fueling Station') }}<span class="required" style="color: red">*</span></label>
                       <select wire:model.debounce.300ms="selectedContainer" class="form-control" required>
                           <option value="">{{ __('Select Fueling Station') }}</option>
                          @include('containers._station_options')
                       </select>
@include('containers._station_vendor_note')
                        @error('selectedContainer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        <small>  <a href="{{ route('containers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Fueling Station') }}</a></small> <a href="#" wire:click.prevent="refreshStations" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a> 
                        @if (!is_null($selectedContainer) && isset($selected_container) )
                            @if ($selected_container->purchase_type == "Bulk Buy")
                                @if (isset($container_balance))
                                    <br>
                                    <small style="color:green">{{ __('Available fuel balance is') }} {{ number_format($container_balance ?? 0 , 2) }}ltrs</small>    
                                @endif
                                @if (isset($account_balance))
                                    <br>
                                    <small style="color:green">{{ __('Available account balance is') }} {{$selected_container->currency?->symbol}}{{ number_format($account_balance ?? 0 , 2) }}</small>    
                                @endif
                            @endif 
                        @endif
                    </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date">{{ __('Fill Up Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="datetime-local" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter FillUp Date') }}" required>
                                    @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                             <div class="col-md-6">
                                <div class="form-group">
                                    <div class="col-sm-10">
                                        <label for="gender">{{ __('Type for fillup') }}<span class="required" style="color: red">*</span></label>
                                        <div class="radio">
                                            <label>
                                            <input type="radio" wire:model.debounce.300ms="fillup" id="optionsRadios1" value="1" required>
                                            {{ __('Initial') }}
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                            <input type="radio"  wire:model.debounce.300ms="fillup" id="optionsRadios2" value="0" required>
                                            {{ __('Top Up') }}
                                            </label>
                                        </div>
                                    </div>
                                    @error('fillup') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                              
                                <div class="form-group">
                                    <label for="quantity">{{ __('Quantity') }}</label>
                                    @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                        <input type="number" step="any"  max="{{$container_balance}}" class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Qty') }}"  />
                                    @else
                                        <input type="number" step="any"  class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Qty') }}"  />
                                    @endif
                                    @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    @if (isset($trip_fuel) && isset($horse_fuel_total))
                                        @if ($trip_fuel > $horse_fuel_total)
                                        <small style="color: red">{{ __('Total horse fuel is less than trip fuel.') }}</small>
                                        @endif
                                    @endif
                                
                                    @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                        @if (isset($container_balance) && isset($quantity))
                                            @if ($container_balance < $quantity)
                                            <small style="color: red">{{ __('Fuel order exceeds') }} {{ $container_balance }} litres, which is the fueling station balance.</small>
                                            @endif
                                        @endif
                                    @endif
                                
                                    @if (isset($fuel_tank_capacity) && $fuel_tank_capacity > 0)
                                        @if ($fuel_tank_capacity < $quantity)
                                            <small style="color: red">{{ __('Fuel order exceeds') }} {{ $fuel_tank_capacity }} litres, which is horse fuel tank capacity.</small>
                                        @endif
                                    @else   
                                        @if ($selected_horse)
                                            <small style="color: green">{{ __('Horse') }} <a href="{{ route('horses.show',$selected_horse->id) }}" target="_blank" style="color: blue">{{ __('Horse') }} {{ $selected_horse->registration_number }}</a> {{ __('fuel tank capacity not set.') }}</small>
                                        @endif
                                    @endif
                                </div>
                                
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="currencies">{{ __('Currencies') }}</label>
                                    <select class="form-control" wire:model.debounce.300ms="selectedCurrency" >
                                        <option value="">{{ __('Select Currency') }} </option>
                                        @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedCurrency') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                                @if (!is_null($selectedCurrency))
                                @if ($company)
                                    @if ($selectedCurrency != $company->currency_id)
                                    <div class="form-group">
                                        <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate"  placeholder="Exchange Rate {{$selected_currency ? "From ".$selected_currency->name : ""}} {{$company->currency ? "To ".$company->currency->name : ""}}" required>
                                        @error('exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small style="color: green">{{$selected_currency ? " 1 ".$selected_currency->name." is how much in" : ""}} {{$company->currency ? $company->currency->name." ?" : ""}}</small>
                                        <small>{{$exchange_amount ? "The converted amount is: ".$exchange_amount : ""}}</small> <br>
                                    </div> 
                                    @endif
                                @endif
                            @endif
                            </div>
                        </div>
                       
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="unit_price">{{ __('Rate') }}</label>
                                    <input type="number" class="form-control" step="any" min="0"  wire:model.debounce.300ms="unit_price" placeholder="{{ __('Enter Fuel Price') }}" >
                                    @error('unit_price') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">{{ __('Total') }}</label>
                                    <input type="number" step="any" min="0" class="form-control"  wire:model.debounce.300ms="amount" placeholder="{{ __('Enter Fillup Total') }}">
                                    @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                            <div class="form-group">
                                <label for="file">{{ __('Comments') }}<span class="required" style="color: red">*</span></label>
                                    <textarea wire:model.debounce.300ms="comments" class="form-control" cols="30" rows="4" required placeholder="Write fuel order comments..."></textarea>
                                @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                    @endif
                </div>
                <div class="modal-footer">
                    @if($this->fuelOrderBlocked)
                        <div class="alert alert-danger guard-alert text-left" style="width:100%;">
                            <strong>{{ __('Cannot save fuel order:') }}</strong>
                            <ul>
                                @foreach($this->fuelOrderIssues as $issue)
                                    <li>{{ $issue }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @error('fuel_guard')
                        <div class="alert alert-danger text-left" style="width:100%;">{{ $message }}</div>
                    @enderror
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="store" @if($this->fuelOrderBlocked) disabled @endif><i class="fa fa-save"></i>{{ __('Save') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="quickFuelBalanceModal" tabindex="-1" role="dialog" aria-labelledby="quickFuelBalanceModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="quickFuelBalanceModalLabel"><i class="fa fa-tint"></i> {{ __('Update Truck Fuel Balance') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></h4>
                </div>
                <form wire:submit.prevent="updateSourceHorseBalance()">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="quickBalanceValue">{{ __('Available Fuel Balance (Litres)') }}<span class="required" style="color: red">*</span></label>
                            <input type="number" step="any" min="0" class="form-control" wire:model.defer="quickBalanceValue" placeholder="{{ __('Enter available fuel balance') }}">
                            @error('quickBalanceValue') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

