<div>
    <x-loading/>

    <section class="section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                                <div>
                                    <h5 style="margin:0;">
                                        <i class="fa fa-truck"></i>
                                        {{ $isDriver ? 'My Captured Trips' : 'Driver Captured Trips' }}
                                    </h5>
                                    <small class="text-muted">
                                        @if ($isDriver)
                                            Loads a client gave you directly. Capture the trip with your PODs; an admin checks it and creates the trip.
                                        @else
                                            Trips drivers captured themselves. Create the trip (rates and freight are added there) or reject the capture.
                                        @endif
                                    </small>
                                </div>
                                @if ($isDriver)
                                    <button type="button" class="btn btn-default border-primary btn-rounded btn-wide" wire:click="openCapture">
                                        <i class="fa fa-plus-square-o"></i> {{ __('Capture Trip') }}
                                    </button>
                                @endif
                            </div>
                        </div>

                        <div class="panel-body">
                            <div class="row" style="margin-bottom:10px;">
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="statusFilter">
                                        <option value="">{{ __('All statuses') }}</option>
                                        @foreach ($statuses as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="search" class="form-control" wire:model.debounce.400ms="search" placeholder="Search reference, client, horse, POD#{{ $isDriver ? '' : ', driver' }}">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-sm table-responsive">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Ref') }}</th>
                                            @unless ($isDriver)<th>{{ __('Driver') }}</th>@endunless
                                            <th>{{ __('Horse') }}</th>
                                            <th>{{ __('Client') }}</th>
                                            <th>{{ __('Cargo') }}</th>
                                            <th>{{ __('From') }}</th>
                                            <th>{{ __('To') }}</th>
                                            <th>{{ __('Loaded on') }}</th>
                                            <th>{{ __('Offloaded on') }}</th>
                                            <th>{{ __('Amount loaded') }}</th>
                                            <th>{{ __('POD#') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th class="th-sm">{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($captures as $capture)
                                            <tr wire:key="capture-{{ $capture->id }}">
                                                <td>{{ $capture->reference }}</td>
                                                @unless ($isDriver)
                                                    <td>{{ $capture->driver->employee->name ?? '' }} {{ $capture->driver->employee->surname ?? '' }}</td>
                                                @endunless
                                                <td>{{ $capture->horse ? \App\Support\FleetIdentifier::label($capture->horse) : '' }}</td>
                                                <td>
                                                    {{ $capture->customerLabel() }}
                                                    @if (! $capture->customer_id && $capture->customer_name)
                                                        <span class="badge bg-warning" title="{{ __('Not in the customer list') }}">{{ __('new') }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $capture->cargoLabel() }}</td>
                                                <td>{{ $capture->fromLabel() }}</td>
                                                <td>{{ $capture->toLabel() }}</td>
                                                <td>{{ optional($capture->start_date)->format('d M Y') }}</td>
                                                <td>{{ $capture->offloaded ? optional($capture->end_date)->format('d M Y') : 'Not yet' }}</td>
                                                <td>
                                                    {{ $capture->loadedSummary() }}
                                                </td>
                                                <td>
                                                    {{ $capture->pod_numbers }}
                                                    @if (count($capture->attachments ?? []))
                                                        <span class="badge bg-info"><i class="fa fa-paperclip"></i> {{ count($capture->attachments) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($capture->status === 'pending')
                                                        <span class="badge bg-warning">{{ __('Pending') }}</span>
                                                    @elseif ($capture->status === 'converted')
                                                        <span class="badge bg-success">{{ __('Trip') }} {{ $capture->trip->trip_number ?? 'created' }}</span>
                                                    @else
                                                        <span class="badge bg-danger" title="{{ $capture->rejection_reason }}">{{ __('Rejected') }}</span>
                                                    @endif
                                                </td>
                                                <td class="w-10 line-height-35 table-dropdown">
                                                    <div class="dropdown">
                                                        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-bars"></i>
                                                            <span class="caret"></span>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a href="#" wire:click.prevent="view({{ $capture->id }})"><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                            @if ($canReview && $capture->status === 'pending')
                                                                <li><a href="{{ route('trips.create', ['capture' => $capture->id]) }}"><i class="fa fa-plus color-success"></i> {{ __('Create Trip') }}</a></li>
                                                                <li><a href="#" wire:click.prevent="showReject({{ $capture->id }})"><i class="fa fa-ban color-danger"></i> {{ __('Reject') }}</a></li>
                                                            @endif
                                                            @if ($capture->trip_id)
                                                                <li><a href="{{ route('trips.show', $capture->trip_id) }}"><i class="fa fa-road color-primary"></i> {{ __('Open Trip') }}</a></li>
                                                            @endif
                                                            @if ($isDriver && $capture->status === 'pending')
                                                                <li><a href="#" wire:click.prevent="withdraw({{ $capture->id }})" wire:confirm="Withdraw this capture?"><i class="fa fa-trash color-danger"></i> {{ __('Withdraw') }}</a></li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ $isDriver ? 12 : 13 }}" class="text-center text-muted">{{ __('No captured trips.') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            {{ $captures->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Capture form (drivers): driver-safe fields only, no rates/freight/currency/expenses --}}
    @if ($isDriver)
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="captureModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fa fa-plus"></i> {{ __('Capture Trip') }}
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                    </h4>
                </div>
                <form wire:submit.prevent="store">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('Horse') }}<span style="color:red">*</span></label>
                                    <select class="form-control" wire:model="horse_id">
                                        <option value="">{{ __('Select horse') }}</option>
                                        @foreach ($horses as $horse)
                                            <option value="{{ $horse->id }}">{{ \App\Support\FleetIdentifier::label($horse) }}</option>
                                        @endforeach
                                    </select>
                                    @error('horse_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('Trailer(s)') }}</label>
                                    <select class="form-control" wire:model="trailer_ids" multiple size="3">
                                        @foreach ($trailers as $trailer)
                                            <option value="{{ $trailer->id }}">{{ \App\Support\FleetIdentifier::label($trailer) }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">{{ __('Hold Ctrl to pick more than one.') }}</small>
                                    @error('trailer_ids.*') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('Client') }}<span style="color:red">*</span></label>
                                    <select class="form-control" wire:model="customer_id">
                                        <option value="">{{ __('Not in the list') }}</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                    @if (! $customer_id)
                                        <input type="text" class="form-control" style="margin-top:6px;" wire:model.defer="customer_name" placeholder="{{ __('Client name') }}">
                                    @endif
                                    @error('customer_name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('Cargo') }}<span style="color:red">*</span></label>
                                    <select class="form-control" wire:model="cargo_id">
                                        <option value="">{{ __('Not in the list') }}</option>
                                        @foreach ($cargos as $cargo)
                                            <option value="{{ $cargo->id }}">{{ $cargo->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" class="form-control" style="margin-top:6px;" wire:model.defer="cargo_description" placeholder="{{ $cargo_id ? 'Extra details (optional)' : 'What did you carry?' }}">
                                    @error('cargo_description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('From (town)') }}</label>
                                    <select class="form-control" wire:model.defer="from_destination_id">
                                        <option value="">{{ __('Select town') }}</option>
                                        @foreach ($destinations as $d)
                                            <option value="{{ $d->id }}">{{ $d->country->name ?? '' }} {{ $d->city }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>{{ __('Loading point') }}</label>
                                    <select class="form-control" wire:model.defer="loading_point_id">
                                        <option value="">{{ __('Select loading point') }}</option>
                                        @foreach ($loadingPoints as $lp)
                                            <option value="{{ $lp->id }}">{{ $lp->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" class="form-control" style="margin-top:6px;" wire:model.defer="loading_place" placeholder="{{ __('Or type where you loaded') }}">
                                    @error('loading_place') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('To (town)') }}</label>
                                    <select class="form-control" wire:model.defer="to_destination_id">
                                        <option value="">{{ __('Select town') }}</option>
                                        @foreach ($destinations as $d)
                                            <option value="{{ $d->id }}">{{ $d->country->name ?? '' }} {{ $d->city }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>{{ __('Offloading point') }}</label>
                                    <select class="form-control" wire:model.defer="offloading_point_id">
                                        <option value="">{{ __('Select offloading point') }}</option>
                                        @foreach ($offloadingPoints as $op)
                                            <option value="{{ $op->id }}">{{ $op->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" class="form-control" style="margin-top:6px;" wire:model.defer="offloading_place" placeholder="{{ __('Or type where you offloaded / are going') }}">
                                    @error('offloading_place') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        @php
                            $pickedCargoType = optional($cargos->firstWhere('id', (int) $cargo_id))->type;
                            $cargoTypeLocked = in_array($pickedCargoType, ['Solid', 'Liquid'], true);
                        @endphp
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Loading date') }}<span style="color:red">*</span></label>
                                    <input type="date" class="form-control" wire:model.defer="start_date" max="{{ now()->toDateString() }}">
                                    @error('start_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>{{ __('Cargo type') }}<span style="color:red">*</span></label>
                                    <div>
                                        <label style="font-weight:normal; margin-right:15px;">
                                            <input type="radio" wire:model="cargo_type" value="Solid" @if($cargoTypeLocked) disabled @endif> {{ __('Solid (tonnes, bags, units)') }}
                                        </label>
                                        <label style="font-weight:normal;">
                                            <input type="radio" wire:model="cargo_type" value="Liquid" @if($cargoTypeLocked) disabled @endif> {{ __('Liquid (litres)') }}
                                        </label>
                                    </div>
                                    @if ($cargoTypeLocked)<small class="text-muted">{{ __('Set by the cargo you picked.') }}</small>@endif
                                    @error('cargo_type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        @if ($cargo_type === 'Liquid')
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Litres loaded (ambient)') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.defer="litreage">
                                        @error('litreage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Litres loaded at 20°C') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.defer="litreage_at_20">
                                        @error('litreage_at_20') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Temperature (°C)') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.defer="temperature">
                                        @error('temperature') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        @elseif ($cargo_type === 'Solid')
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Quantity loaded') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.defer="quantity" placeholder="{{ __('e.g. tonnes, bags or units') }}">
                                        @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Gross weight') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.defer="weight">
                                        @error('weight') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Net weight') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.defer="net_weight">
                                        @error('net_weight') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label style="font-weight:normal;"><input type="checkbox" wire:model="offloaded"> {{ __('Already offloaded') }}</label>
                                </div>
                            </div>
                            @if ($offloaded)
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Offloading date') }}<span style="color:red">*</span></label>
                                        <input type="date" class="form-control" wire:model.defer="end_date" max="{{ now()->toDateString() }}">
                                        @error('end_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            @endif
                        </div>
                        @if ($offloaded && $cargo_type === 'Liquid')
                            <div class="row">
                                <div class="col-md-4 col-md-offset-4">
                                    <div class="form-group">
                                        <label>{{ __('Litres offloaded (ambient)') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.defer="offloaded_litreage">
                                        @error('offloaded_litreage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Litres offloaded at 20°C') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.defer="offloaded_litreage_at_20">
                                        @error('offloaded_litreage_at_20') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        @elseif ($offloaded && $cargo_type === 'Solid')
                            <div class="row">
                                <div class="col-md-4 col-md-offset-4">
                                    <div class="form-group">
                                        <label>{{ __('Quantity offloaded') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.defer="offloaded_quantity">
                                        @error('offloaded_quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Weight offloaded') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.defer="offloaded_weight">
                                        @error('offloaded_weight') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('POD / delivery note number(s)') }}</label>
                                    <input type="text" class="form-control" wire:model.defer="pod_numbers" placeholder="{{ __('Separate with commas') }}">
                                    @error('pod_numbers') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('POD photos / scans') }}</label>
                                    <input type="file" class="form-control" wire:model="pods" multiple accept="image/*,application/pdf">
                                    <div wire:loading wire:target="pods"><small class="text-muted">{{ __('Uploading...') }}</small></div>
                                    @error('pods') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    @error('pods.*') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>{{ __('Notes') }}</label>
                            <textarea class="form-control" rows="2" wire:model.defer="notes" placeholder="Anything the office should know (who gave you the load, contact person, etc.)"></textarea>
                            @error('notes') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer no-border">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-default btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i> {{ __('Close') }}</button>
                            <button type="submit" class="btn btn-primary btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="store,pods"><i class="fa fa-save"></i> {{ __('Submit') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- View --}}
    <div wire:ignore.self class="modal fade" id="captureViewModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fa fa-eye"></i> {{ __('Captured Trip') }} {{ $viewing->reference ?? '' }}
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                    </h4>
                </div>
                <div class="modal-body">
                    @if ($viewing)
                        <table class="table table-sm table-bordered">
                            <tr><th style="width:30%">{{ __('Driver') }}</th><td>{{ $viewing->driver->employee->name ?? '' }} {{ $viewing->driver->employee->surname ?? '' }}</td></tr>
                            <tr><th>{{ __('Horse') }}</th><td>{{ $viewing->horse ? \App\Support\FleetIdentifier::label($viewing->horse) : '' }}</td></tr>
                            <tr><th>{{ __('Trailer(s)') }}</th><td>{{ $viewing->trailers()->map(fn ($t) => \App\Support\FleetIdentifier::label($t))->implode(', ') }}</td></tr>
                            <tr><th>{{ __('Client') }}</th><td>{{ $viewing->customerLabel() }}</td></tr>
                            <tr><th>{{ __('Cargo') }}</th><td>{{ $viewing->cargoLabel() }}@if ($viewing->cargoTypeLabel()) ({{ $viewing->cargoTypeLabel() }})@endif</td></tr>
                            <tr><th>{{ __('From') }}</th><td>{{ $viewing->fromLabel() }}</td></tr>
                            <tr><th>{{ __('To') }}</th><td>{{ $viewing->toLabel() }}</td></tr>
                            <tr><th>{{ __('Loading date') }}</th><td>{{ optional($viewing->start_date)->format('d M Y') }}</td></tr>
                            <tr><th>{{ __('Offloaded') }}</th><td>{{ $viewing->offloaded ? 'Yes, ' . optional($viewing->end_date)->format('d M Y') : 'Not yet' }}</td></tr>
                            @foreach ($viewing->measureRows() as $label => $value)
                                <tr><th>{{ $label }}</th><td>{{ $value }}</td></tr>
                            @endforeach
                            <tr><th>{{ __('POD number(s)') }}</th><td>{{ $viewing->pod_numbers }}</td></tr>
                            <tr><th>{{ __('Notes') }}</th><td style="white-space:pre-line;">{{ $viewing->notes }}</td></tr>
                            <tr><th>{{ __('Captured') }}</th><td>{{ optional($viewing->created_at)->format('d M Y H:i') }}</td></tr>
                            <tr><th>{{ __('Status') }}</th><td>{{ $viewing->statusLabel() }}
                                @if ($viewing->reviewer) by {{ $viewing->reviewer->name }} {{ $viewing->reviewer->surname }} on {{ optional($viewing->reviewed_at)->format('d M Y') }} @endif
                                @if ($viewing->rejection_reason)<br><strong>{{ __('Reason:') }}</strong> {{ $viewing->rejection_reason }}@endif
                            </td></tr>
                        </table>
                        <h5><i class="fa fa-paperclip"></i> {{ __('POD files') }}</h5>
                        @forelse ($viewing->attachments ?? [] as $file)
                            <div><a href="{{ asset('myfiles/documents/' . $file) }}" target="_blank"><i class="fa fa-file-o"></i> {{ $file }}</a></div>
                        @empty
                            <small class="text-muted">{{ __('No files uploaded.') }}</small>
                        @endforelse
                    @endif
                </div>
                <div class="modal-footer no-border">
                    @if ($viewing && $canReview && $viewing->isPending())
                        <a href="{{ route('trips.create', ['capture' => $viewing->id]) }}" class="btn btn-success btn-rounded"><i class="fa fa-plus"></i> {{ __('Create Trip') }}</a>
                    @endif
                    <button type="button" class="btn btn-default btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i> {{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Reject --}}
    @if ($canReview)
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="captureRejectModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fa fa-ban"></i> {{ __('Reject Captured Trip') }}
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                    </h4>
                </div>
                <form wire:submit.prevent="reject">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>{{ __('Reason (the driver sees this)') }}<span style="color:red">*</span></label>
                            <textarea class="form-control" rows="3" wire:model.defer="rejection_reason"></textarea>
                            @error('rejection_reason') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer no-border">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-default btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i> {{ __('Close') }}</button>
                            <button type="submit" class="btn btn-danger btn-wide btn-rounded"><i class="fa fa-ban"></i> {{ __('Reject') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
