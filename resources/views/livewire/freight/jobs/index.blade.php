<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ $lockedAuthorization ? ucfirst($lockedAuthorization) . ' ' : '' }}Freight Jobs</h5>
                            </div>
                            <div>
                                @include('includes.messages')
                            </div>
                        </div>
                        <div class="panel-body p-20">
                            <div class="row mb-20">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" wire:model.debounce.300ms="search" placeholder="{{ __('Search job #, customer ref, customer, origin, destination') }}">
                                </div>
                                <div class="col-md-2">
                                    <select class="form-control" wire:model="filter_customer_id">
                                        <option value="">{{ __('All Customers') }}</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select class="form-control" wire:model="filter_freight_service_type_id">
                                        <option value="">{{ __('All Service Types') }}</option>
                                        @foreach ($freight_service_types as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <select class="form-control" wire:model="filter_status">
                                        <option value="">{{ __('All Statuses') }}</option>
                                        @foreach (['draft','confirmed','in_progress','customs_clearance','port_storage','transport_arranged','delivered','invoiced','closed','cancelled'] as $status)
                                            <option value="{{ $status }}">{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @unless ($lockedAuthorization)
                                    <div class="col-md-1">
                                        <select class="form-control" wire:model="filter_authorization">
                                            <option value="">{{ __('All Authorizations') }}</option>
                                            <option value="pending">{{ __('Pending') }}</option>
                                            <option value="approved">{{ __('Approved') }}</option>
                                            <option value="rejected">{{ __('Rejected') }}</option>
                                        </select>
                                    </div>
                                @endunless
                                {{-- Remembered per user (user_preferences 'freight_jobs.sort') until they pick another. --}}
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <select class="form-control" wire:model="sort_by" title="{{ __('Sort by') }}">
                                            <option value="">{{ __('Sort: Default') }}</option>
                                            @foreach (\App\Models\FreightJob::SORTS as $key => $label)
                                                <option value="{{ $key }}">{{ __('Sort:') }} {{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <span class="input-group-btn">
                                            <button type="button" class="btn btn-default" wire:click="toggleSortDir" @if (!$sort_by) disabled @endif
                                                title="{{ $sort_dir === 'asc' ? 'Ascending (A→Z, oldest first) - click for descending' : 'Descending (Z→A, newest first) - click for ascending' }}">
                                                <i class="fa {{ $sort_dir === 'asc' ? 'fa-sort-amount-asc' : 'fa-sort-amount-desc' }}"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Toolbar below the filters, same buttons as the other modules (e.g. + Trip on Trips). --}}
                            <div class="mb-20">
                                @if ($this->canCreateHere)
                                    <a href="{{ route('freight.jobs.create') }}" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-plus-square-o"></i>{{ __('Freight Job') }}</a>
                                @endif
                                <a href="#" wire:click.prevent="exportFreightJobsExcel()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click.prevent="exportFreightJobsCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click.prevent="exportFreightJobsPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                @if (Auth::user()?->is_admin && ! $lockedAuthorization)
                                    {{-- System administrators only, on Manage Jobs only (not the Pending/Approved/Rejected
                                         lists that share this view): load / roll back sample jobs for new users. --}}
                                    <a href="{{ route('freight.demo-data') }}" class="btn btn-default border-primary btn-rounded btn-wide pull-right" title="{{ __('Load or roll back sample freight jobs') }}"><i class="fa fa-flask"></i>{{ __('Demo Data') }}</a>
                                @endif
                            </div>

                            @if ($pendingAuthorizationCount > 0 && $filter_authorization !== 'pending' && $lockedAuthorization !== 'pending')
                                <div class="alert alert-warning">
                                    <i class="fa fa-gavel"></i> {{ $pendingAuthorizationCount }} freight job{{ $pendingAuthorizationCount > 1 ? 's are' : ' is' }} waiting for authorization.
                                    <a href="{{ route('freight.jobs.pending') }}"><strong>{{ __('Show them') }}</strong></a>
                                </div>
                            @endif

                            @if ($this->showAuthorizeControls && !empty($selectedRows))
                                {{-- Same Bulk Actions pattern as Pending/Rejected Trips --}}
                                <div class="mb-10">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-default border-primary btn-rounded btn-wide dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa fa-bars"></i> {{ __('Bulk Actions') }} <span class="caret"></span>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a href="#" wire:click.prevent="showBulkAuthorize()"><i class="fa fa-gavel"></i> {{ __('Authorize Jobs') }}</a></li>
                                        </ul>
                                    </div>
                                    <span style="margin-left:10px;">{{ __('selected') }} {{ count($selectedRows) }} job(s) to authorize.</span>
                                    <a href="#" wire:click.prevent="$set('selectedRows', [])" style="margin-left:10px;">{{ __('Clear selection') }}</a>
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            @if ($this->showAuthorizeControls)
                                                <th><input type="checkbox" wire:model="selectPageRows" title="{{ __('Select all jobs on this page to authorize') }}"></th>
                                            @endif
                                            <th>{{ __('Job #') }}</th>
                                            <th>{{ __('Customer') }}</th>
                                            <th>{{ __('Service') }}</th>
                                            <th>{{ __('Documents') }}</th>
                                            <th>{{ __('Shipment') }}</th>
                                            <th>Origin &rarr; Destination</th>
                                            <th>{{ __('Port Exposure') }}</th>
                                            @php $showCosting = \App\Models\Company::freightCostingVisibleTo(); @endphp
                                            @if ($showCosting)
                                                <th title="{{ __('Approved/invoiced charges vs verified/approved costs') }}">{{ __('Costing') }}</th>
                                            @endif
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $jobStatusColors = [
                                                'draft' => 'default',
                                                'confirmed' => 'primary',
                                                'in_progress' => 'info',
                                                'customs_clearance' => 'warning',
                                                'port_storage' => 'warning',
                                                'transport_arranged' => 'info',
                                                'delivered' => 'success',
                                                'invoiced' => 'success',
                                                'closed' => 'default',
                                                'cancelled' => 'danger',
                                            ];
                                        @endphp
                                        @forelse ($jobs as $job)
                                            @php
                                                $primaryShipment = $job->shipments->sortByDesc('id')->first();
                                                $masterBl = $primaryShipment?->transport_documents
                                                    ->whereIn('document_type', ['master_bill_of_lading', 'master_air_waybill'])
                                                    ->first();
                                                $declaration = $primaryShipment?->customs_declarations->first();
                                                $primaryContainer = $primaryShipment?->containers->first();
                                                $consigneeParty = $primaryShipment?->parties->firstWhere('party_type', 'consignee');
                                                $consigneeName = $consigneeParty?->party()?->name;
                                                $storageExposure = $primaryContainer?->exposures->firstWhere('charge_type', 'port_storage');
                                                $demurrageExposure = $primaryContainer?->exposures->firstWhere('charge_type', 'demurrage');
                                                $daysUntilArrival = ($primaryShipment?->eta && !$primaryShipment->actual_arrival)
                                                    ? now()->startOfDay()->diffInDays($primaryShipment->eta->startOfDay(), false)
                                                    : null;
                                            @endphp
                                            <tr wire:key="freight-job-{{ $job->id }}">
                                                @if ($this->showAuthorizeControls)
                                                    <td><input type="checkbox" wire:model="selectedRows" value="{{ $job->id }}"></td>
                                                @endif
                                                <td style="white-space:nowrap">
                                                    {{ $job->job_number }}
                                                    <br><small class="text-muted">{{ __('ETD:') }} {{ $primaryShipment?->etd?->format('d M Y') ?? '-' }}</small>
                                                    <br><small class="text-muted">{{ __('ETA:') }} {{ $primaryShipment?->eta?->format('d M Y') ?? '-' }}</small>
                                                </td>
                                                <td>{{ $job->customer_label }}</td>
                                                <td>
                                                    <strong>{{ __('Type:') }}</strong> {{ $job->freight_service_type?->name ?? '-' }}<br>
                                                    <strong>{{ __('Mode:') }}</strong> {{ ucfirst($job->primary_transport_mode ?? '-') }}
                                                </td>
                                                <td>
                                                    <strong>{{ __('Master BL:') }}</strong> {{ $masterBl?->document_number ?? '-' }}<br>
                                                    <strong>{{ __('Declaration:') }}</strong> {{ $declaration?->declaration_number ?? '-' }}
                                                </td>
                                                <td>
                                                    <strong>{{ __('Consignee:') }}</strong> {{ $consigneeName ?? '-' }}<br>
                                                    <strong>{{ __('Line:') }}</strong> {{ $primaryContainer?->shipping_line?->name ?? '-' }}<br>
                                                    <strong>{{ __('Container Type:') }}</strong> {{ $primaryContainer?->container_type ?? '-' }}<br>
                                                    <strong>{{ __('Container#:') }}</strong> {{ $primaryContainer?->container_number ?? '-' }}
                                                </td>
                                                <td>
                                                    @if ($job->fromDestination || $job->toDestination)
                                                        {{ $job->fromDestination ? trim(($job->fromDestination->country->name ?? '') . ' ' . $job->fromDestination->city) : '-' }}
                                                        &rarr;
                                                        {{ $job->toDestination ? trim(($job->toDestination->country->name ?? '') . ' ' . $job->toDestination->city) : '-' }}
                                                    @else
                                                        {{ $job->origin }} &rarr; {{ $job->destination }}
                                                    @endif
                                                </td>
                                                <td>
                                                    <strong>{{ __('Storage Days:') }}</strong> {{ $storageExposure?->chargeable_days ?? ($primaryContainer ? 0 : '-') }}<br>
                                                    <strong>{{ __('Demurrage Days:') }}</strong> {{ $demurrageExposure?->chargeable_days ?? ($primaryContainer ? 0 : '-') }}
                                                </td>
                                                @if ($showCosting)
                                                <td style="white-space:nowrap">
                                                    @php
                                                        $sym = $job->currency?->symbol;
                                                        $revenue = (float) $job->actual_revenue;
                                                        $cost = (float) $job->actual_cost;
                                                        $profit = $revenue - $cost;
                                                        $marginPct = $revenue != 0.0 ? round($profit / $revenue * 100, 1) : null;
                                                        $accrued = (float) ($job->accrued_cost ?? 0);
                                                    @endphp
                                                    <a href="{{ route('freight.jobs.show', $job->id) }}#costing" title="{{ __('Open the Costing tab') }}" style="color:inherit; text-decoration:none;">
                                                        <strong>{{ __('Revenue:') }}</strong> {{ $sym }}{{ number_format($revenue, 2) }}<br>
                                                        <strong>{{ __('Cost:') }}</strong> {{ $sym }}{{ number_format($cost, 2) }}<br>
                                                        <strong>{{ __('GP:') }}</strong>
                                                        <span style="color: {{ $profit < 0 ? '#d9534f' : ($profit > 0 ? '#3c763d' : 'inherit') }}; font-weight:600;">{{ $sym }}{{ number_format($profit, 2) }}</span>
                                                        @if ($marginPct !== null)
                                                            <small>({{ $marginPct }}%)</small>
                                                        @endif
                                                    </a>
                                                    @if ($accrued > 0)
                                                        <br><small style="color:#c77a00;" title="{{ __('Cost lines still Received / Pending Verification / Disputed - not yet in Cost') }}">+ {{ $sym }}{{ number_format($accrued, 2) }} unverified cost</small>
                                                    @endif
                                                    @if ($job->estimated_revenue !== null || $job->estimated_cost !== null)
                                                        <br><small class="text-muted" title="{{ __('Estimated revenue / cost') }}">{{ __('Est.') }} {{ $sym }}{{ number_format((float) $job->estimated_revenue, 2) }} / {{ $sym }}{{ number_format((float) $job->estimated_cost, 2) }}</small>
                                                    @endif
                                                </td>
                                                @endif
                                                <td>
                                                    <span class="label label-{{ $jobStatusColors[$job->status] ?? 'info' }} label-wide">{{ ucwords(str_replace('_', ' ', $job->status)) }}</span>
                                                    <br><span class="label label-{{ ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'][$job->authorization] ?? 'default' }} label-wide" style="margin-top:4px; display:inline-block" title="{{ $job->authorization_comments }}">{{ ucfirst($job->authorization) }}</span>
                                                    @if ($daysUntilArrival !== null)
                                                        <br><small class="text-muted">{{ $daysUntilArrival > 0 ? $daysUntilArrival . ' days until arrival' : ($daysUntilArrival === 0 ? 'Arriving today' : abs($daysUntilArrival) . ' days overdue' ) }}</small>
                                                    @endif
                                                    <br><small class="text-muted">{{ __('Created') }} {{ $job->created_at->format('d M Y') }}</small>
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-bars"></i> <span class="caret"></span>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-right">
                                                            <li><a href="{{ route('freight.jobs.show', $job->id) }}"><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                            <li><a href="{{ route('freight.jobs.edit', $job->id) }}"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                            @if ($this->showAuthorizeControls)
                                                                <li><a href="#" wire:click.prevent="authorizeJob({{ $job->id }})"><i class="fas fa-gavel color-success"></i> {{ __('Authorization') }}</a></li>
                                                            @endif
                                                            <li role="separator" class="divider"></li>
                                                            <li class="dropdown-header">{{ __('Documents') }}</li>
                                                            <li><a href="{{ route('freight.jobs.sheet', $job->id) }}" target="_blank"><i class="fa fa-file-text color-default"></i> {{ __('Job Sheet') }}</a></li>
                                                            <li><a href="{{ route('freight.jobs.bill_of_lading', $job->id) }}" target="_blank"><i class="fa fa-file-text-o color-default"></i> {{ __('Bill of Lading') }}</a></li>
                                                            @foreach ($job->documents as $document)
                                                                <li><a href="{{ asset('myfiles/documents/' . $document->filename) }}" target="_blank"><i class="fa fa-download color-default"></i> {{ $document->title ?: $document->filename }}</a></li>
                                                            @endforeach
                                                            <li role="separator" class="divider"></li>
                                                            <li><a href="#" wire:click.prevent="delete({{ $job->id }})" wire:confirm="Delete freight job {{ $job->job_number }}? This cannot be undone."><i class="fa fa-trash color-danger"></i> {{ __('Delete') }}</a></li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ ($this->showAuthorizeControls ? 11 : 10) - ($showCosting ? 0 : 1) }}" class="text-center">{{ __('No freight jobs found.') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @include('livewire.freight.partials.pagination', ['paginator' => $jobs])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('livewire.freight.jobs.partials.authorization-modals')
</div>
