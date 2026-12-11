<div>
    @if ($job->authorization !== 'approved')
        <div class="row mt-30">
            <div class="col-md-12">
                <div class="alert alert-{{ $job->authorization === 'rejected' ? 'danger' : 'warning' }}" style="margin-bottom:0">
                    @if ($job->authorization === 'rejected')
                        <i class="fa fa-ban"></i> <strong>{{ __('This freight job was rejected') }}</strong>
                        {{ $job->authorized_by ? 'by ' . $job->authorized_by->name . ' ' . $job->authorized_by->surname : '' }}
                        {{ $job->authorization_date ? 'on ' . $job->authorization_date->format('d M Y H:i') : '' }}.
                        @if ($job->authorization_comments) Reason: {{ $job->authorization_comments }}. @endif
                        Edit the job and save it to send it for authorization again.
                    @else
                        <i class="fa fa-gavel"></i> <strong>{{ __('This freight job is waiting for authorization.') }}</strong>
                        It stays in Draft and can't raise bills or invoices until it is approved.
                    @endif
                    {{-- Like Trips: pending and rejected items can be authorized from their own page. --}}
                    @if ($this->canAuthorize)
                        <a href="#" wire:click.prevent="authorizeJob({{ $job->id }})" class="btn btn-xs btn-primary" style="margin-left:10px"><i class="fas fa-gavel"></i> {{ __('Authorization') }}</a>
                    @endif
                </div>
            </div>
        </div>
    @endif
    <div class="row mt-30">
        <div class="col-md-3">
            <div class="panel border-primary no-border border-3-top">
                <div class="panel-heading">
                    <div class="panel-title">
                        <h5>{{ $job->job_number }}</h5>
                    </div>
                    <div class="mt-10">
                        <a href="{{ route('freight.jobs.edit', $job->id) }}" class="btn btn-xs btn-default"><i class="fa fa-edit"></i> {{ __('Edit') }}</a>
                        <a href="{{ route('freight.jobs.sheet', $job->id) }}" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-file-text"></i> {{ __('Job Sheet') }}</a>
                        <a href="{{ route('freight.jobs.bill_of_lading', $job->id) }}" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-file-text-o"></i> {{ __('Bill of Lading') }}</a>
                    </div>
                </div>
                <div class="panel-body">
                    <table class="table table-striped">
                        <tbody>
                            <tr>
                                <th>{{ __('Customer') }}</th>
                                <td>{{ $job->customer_label }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Service Type') }}</th>
                                <td>{{ $job->freight_service_type?->name }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Status') }}</th>
                                <td><span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $job->status)) }}</span></td>
                            </tr>
                            <tr>
                                <th>{{ __('Authorization') }}</th>
                                <td>
                                    <span class="badge bg-{{ ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'][$job->authorization] ?? 'default' }}">{{ ucfirst($job->authorization) }}</span>
                                    @if ($job->authorized_by)
                                        <br><small class="text-muted">{{ __('by') }} {{ $job->authorized_by->name }} {{ $job->authorized_by->surname }}{{ $job->authorization_date ? ', ' . $job->authorization_date->format('d M Y') : '' }}</small>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>{{ __('Mode') }}</th>
                                <td>{{ ucfirst($job->primary_transport_mode ?? '') }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Route') }}</th>
                                <td>
                                    @if ($job->fromDestination || $job->toDestination)
                                        {{ $job->fromDestination ? trim(($job->fromDestination->country->name ?? '') . ' ' . $job->fromDestination->city) : '-' }}
                                        &rarr;
                                        {{ $job->toDestination ? trim(($job->toDestination->country->name ?? '') . ' ' . $job->toDestination->city) : '-' }}
                                    @else
                                        {{ $job->origin }} &rarr; {{ $job->destination }}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>{{ __('Opened') }}</th>
                                <td>{{ $job->opened_at?->format('d M Y') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.col-md-3 -->

        <div class="col-md-9">
            {{-- Business Settings "Freight Costing Managed By Finance": costing + estimates for Finance / Super Admin only. --}}
            @php $showCosting = \App\Models\Company::freightCostingVisibleTo(); @endphp
            <ul class="nav nav-tabs nav-justified" role="tablist">
                <li role="presentation" class="active" wire:ignore.self><a href="#overview" aria-controls="overview" role="tab" data-toggle="tab">{{ __('Overview') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#shipment" aria-controls="shipment" role="tab" data-toggle="tab">{{ __('Shipment') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#cargo" aria-controls="cargo" role="tab" data-toggle="tab">{{ __('Cargo') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#parties" aria-controls="parties" role="tab" data-toggle="tab">{{ __('Parties') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#containers" aria-controls="containers" role="tab" data-toggle="tab">{{ __('Containers') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#transport" aria-controls="transport" role="tab" data-toggle="tab">{{ __('Transport') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#transport-documents" aria-controls="transport-documents" role="tab" data-toggle="tab">{{ __('Transport Documents') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#customs" aria-controls="customs" role="tab" data-toggle="tab">{{ __('Customs') }}</a></li>
                @if ($showCosting)
                <li role="presentation" wire:ignore.self><a href="#costing" aria-controls="costing" role="tab" data-toggle="tab">{{ __('Costing') }}</a></li>
                @endif
                <li role="presentation" wire:ignore.self><a href="#timeline" aria-controls="timeline" role="tab" data-toggle="tab">{{ __('Timeline') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#documents" aria-controls="documents" role="tab" data-toggle="tab">{{ __('Documents') }}</a></li>
                <li role="presentation" wire:ignore.self><a href="#reminders" aria-controls="reminders" role="tab" data-toggle="tab">{{ __('Reminders') }}
                    @if ($openReminders = $job->reminders()->open()->count())<span class="badge" style="background:#d35400">{{ $openReminders }}</span>@endif</a></li>
            </ul>
            <div class="tab-content bg-white p-15">

                <div role="tabpanel" wire:ignore.self class="tab-pane active" id="overview">
                    <table class="table table-striped">
                        <tbody class="line-height-35">
                            <tr>
                                <th class="w-20">{{ __('Customer Reference') }}</th>
                                <td>{{ $job->customer_reference }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Incoterm') }}</th>
                                <td>{{ \App\Models\FreightJob::INCOTERMS[$job->incoterm] ?? $job->incoterm }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Currency') }}</th>
                                <td>{{ $job->currency ? $job->currency->name . " (" . $job->currency->symbol . ") " . $job->currency->fullname : "" }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Import/Export') }}</th>
                                <td>{{ ucfirst($job->import_export_type ?? '') }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Origin Country') }}</th>
                                <td>{{ $job->fromDestination?->country?->name ?? $job->origin_country?->name }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Destination Country') }}</th>
                                <td>{{ $job->toDestination?->country?->name ?? $job->destination_country?->name }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Salesperson') }}</th>
                                <td>{{ $job->salesperson?->name }} {{ $job->salesperson?->surname }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Operations Officer') }}</th>
                                <td>{{ $job->operations_officer?->name }} {{ $job->operations_officer?->surname }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Clearing Officer') }}</th>
                                <td>{{ $job->clearing_officer?->name }} {{ $job->clearing_officer?->surname }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Quotation') }}</th>
                                <td>{{ $job->quotation?->quotation_number }}</td>
                            </tr>
                            @if ($showCosting)
                            <tr>
                                <th>{{ __('Estimated Revenue') }}</th>
                                <td>{{ $job->currency?->symbol }}{{ number_format($job->estimated_revenue ?? 0, 2) }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Estimated Cost') }}</th>
                                <td>{{ $job->currency?->symbol }}{{ number_format($job->estimated_cost ?? 0, 2) }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th>{{ __('Notes') }}</th>
                                <td>{{ $job->notes }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div role="tabpanel" wire:ignore.self class="tab-pane" id="shipment">
                    <div class="mb-10 text-right">
                        @livewire('freight.shipments.add-shipment', ['jobId' => $job->id], key('add-shipment-'.$job->id))
                    </div>
                    @forelse ($job->shipments as $shipment)
                        <div class="panel border-primary no-border border-3-top mb-20">
                            <div class="panel-heading">
                                <div class="panel-title">
                                    <h6>{{ $shipment->shipment_number }} &mdash; {{ ucfirst($shipment->mode ?? '') }} / {{ $shipment->shipment_type }}</h6>
                                </div>
                            </div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <tbody>
                                        <tr>
                                            <th class="w-20">{{ __('Loading Point') }}</th>
                                            <td>{{ $shipment->loading_point?->name ?? $shipment->port_of_loading?->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Offloading Point') }}</th>
                                            <td>{{ $shipment->offloading_point?->name ?? $shipment->port_of_discharge?->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('ETD') }}</th>
                                            <td>{{ $shipment->etd?->format('d M Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('ETA') }}</th>
                                            <td>{{ $shipment->eta?->format('d M Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Booking Reference') }}</th>
                                            <td>{{ $shipment->booking_reference }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Status') }}</th>
                                            <td><span class="label label-info label-wide">{{ ucwords(str_replace('_', ' ', $shipment->status)) }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    @empty
                        <p class="text-center">{{ __('No shipments recorded for this job yet.') }}</p>
                    @endforelse
                </div>

                <div role="tabpanel" wire:ignore.self class="tab-pane" id="cargo">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>{{ __('Shipment') }}</th>
                                <th>{{ __('Commodity') }}</th>
                                <th>{{ __('HS Code') }}</th>
                                <th>{{ __('Qty') }}</th>
                                <th>{{ __('Packages') }}</th>
                                <th>{{ __('Gross Wt') }}</th>
                                <th>{{ __('CBM') }}</th>
                                <th>{{ __('Chargeable Wt') }}</th>
                                <th>{{ __('DG') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($cargoRows as $row)
                                @php [$shipment, $cargoItem] = [$row['shipment'], $row['item']]; @endphp
                                    <tr>
                                        <td>{{ $shipment->shipment_number }}</td>
                                        <td>{{ $cargoItem->commodity ?? $cargoItem->cargo?->name }}</td>
                                        <td>{{ $cargoItem->hs_code }}</td>
                                        <td>{{ $cargoItem->quantity }} {{ $cargoItem->uom }}</td>
                                        <td>{{ $cargoItem->packages }}</td>
                                        <td>{{ $cargoItem->gross_weight }}</td>
                                        <td>{{ $cargoItem->cbm }}</td>
                                        <td>{{ $cargoItem->chargeable_weight }}</td>
                                        <td>{{ $cargoItem->is_dangerous_goods ? 'Yes' : 'No' }}</td>
                                    </tr>
                            @empty
                                <tr><td colspan="9" class="text-center">{{ __('No cargo recorded for this job yet.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('livewire.freight.partials.pagination', ['paginator' => $cargoRows])
                </div>

                <div role="tabpanel" wire:ignore.self class="tab-pane" id="parties">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>{{ __('Shipment') }}</th>
                                <th>{{ __('Role') }}</th>
                                <th>{{ __('System List') }}</th>
                                <th>{{ __('Party') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($partyRows as $row)
                                @php [$shipment, $party] = [$row['shipment'], $row['party']]; @endphp
                                    <tr>
                                        <td>{{ $shipment->shipment_number }}</td>
                                        <td>{{ ucwords(str_replace('_', ' ', $party->role)) }}</td>
                                        <td>{{ \Illuminate\Support\Str::plural(ucwords(str_replace('_', ' ', $party->party_type))) }}</td>
                                        <td>{{ $party->party()?->name }}</td>
                                    </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">{{ __('No parties recorded for this job yet.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('livewire.freight.partials.pagination', ['paginator' => $partyRows])
                </div>

                <div role="tabpanel" wire:ignore.self class="tab-pane" id="containers">
                    @include('livewire.freight.jobs.partials.consolidation-tracking', ['section' => 'containers'])
                    @forelse ($job->shipments as $shipment)
                        <h6 class="underline mt-10 mb-10"><strong>{{ $shipment->shipment_number }}</strong></h6>
                        @livewire('freight.shipments.containers', ['shipmentId' => $shipment->id], key('containers-'.$shipment->id))
                    @empty
                        <p class="text-center">{{ __('No shipments recorded for this job yet.') }}</p>
                    @endforelse
                </div>

                <div role="tabpanel" wire:ignore.self class="tab-pane" id="transport">
                    @forelse ($job->shipments as $shipment)
                        <h6 class="underline mt-10 mb-10"><strong>{{ $shipment->shipment_number }}</strong></h6>
                        @livewire('freight.shipments.legs', ['shipmentId' => $shipment->id], key('legs-'.$shipment->id))
                    @empty
                        <p class="text-center">{{ __('No shipments recorded for this job yet.') }}</p>
                    @endforelse
                </div>

                <div role="tabpanel" wire:ignore.self class="tab-pane" id="transport-documents">
                    @forelse ($job->shipments as $shipment)
                        <h6 class="underline mt-10 mb-10"><strong>{{ $shipment->shipment_number }}</strong></h6>
                        @livewire('freight.shipments.transport-documents', ['shipmentId' => $shipment->id], key('transport-documents-'.$shipment->id))
                    @empty
                        <p class="text-center">{{ __('No shipments recorded for this job yet.') }}</p>
                    @endforelse
                </div>

                <div role="tabpanel" wire:ignore.self class="tab-pane" id="customs">
                    @forelse ($job->shipments as $shipment)
                        <h6 class="underline mt-10 mb-10"><strong>{{ $shipment->shipment_number }}</strong></h6>
                        @livewire('freight.shipments.customs-declarations', ['shipmentId' => $shipment->id], key('customs-declarations-'.$shipment->id))
                    @empty
                        <p class="text-center">{{ __('No shipments recorded for this job yet.') }}</p>
                    @endforelse
                </div>

                @if ($showCosting)
                <div role="tabpanel" wire:ignore.self class="tab-pane" id="costing">
                    @livewire('freight.jobs.costing', ['jobId' => $job->id], key('costing-'.$job->id))
                </div>
                @endif

                <div role="tabpanel" wire:ignore.self class="tab-pane" id="timeline">
                    @include('livewire.freight.jobs.partials.consolidation-tracking', ['section' => 'timeline'])
                    @livewire('freight.shipments.milestones', ['jobId' => $job->id], key('milestones-'.$job->id))
                </div>

                <div role="tabpanel" wire:ignore.self class="tab-pane" id="documents">
                    @livewire('documents.index', ['id' => $job->id, 'category' => 'freight_job'])
                </div>

                <div role="tabpanel" wire:ignore.self class="tab-pane" id="reminders">
                    @livewire('freight.jobs.reminders', ['jobId' => $job->id], key('reminders-'.$job->id))
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="btn-group pull-right mt-10">
                            <a href="{{ route('freight.jobs.index') }}" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i> {{ __('Back') }}</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- /.col-md-9 -->
    </div>

    @include('livewire.freight.jobs.partials.authorization-modals')
</div>
