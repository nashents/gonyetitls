<div>
    <div wire:ignore.self
         class="modal"
         id="statusModal"
         tabindex="-1"
         role="dialog">

        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title">
                        <i class="fas fa-edit"></i>
                        {{ __('Update Trip') }} {{ $trip_number }} Status
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form wire:submit.prevent="update">
                    <div class="modal-body">

                        {{-- ===== STATUS / DATE / NOTES ===== --}}
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Trip Status') }} <span class="text-danger">*</span></label>
                                    <select class="form-control"
                                            wire:model="selectedStatus"
                                            required>
                                        <option value="">{{ __('Select Status') }}</option>
                                        @foreach ([
                                            'Scheduled', 'Started',
                                            'Loading Point', 'Loaded',
                                            'InTransit',
                                            'Offloading Point', 'Offloaded',
                                            'OnHold', 'Cancelled',
                                        ] as $s)
                                            <option value="{{ $s }}">{{ $s }}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedStatus')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Status Date') }} <span class="text-danger">*</span></label>
                                    <input type="datetime-local" class="form-control"
                                           wire:model.debounce.300ms="trip_status_date"
                                           required>
                                    @error('trip_status_date')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Status Notes') }}</label>
                                    <textarea class="form-control"
                                              wire:model.debounce.300ms="trip_status_description"
                                              rows="2"
                                              placeholder="Additional notes..."></textarea>
                                    @error('trip_status_description')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- ===== MILEAGE / HOURS ===== --}}
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __('Starting Mileage') }}</label>
                                    <input type="number" step="any" class="form-control"
                                           wire:model.debounce.300ms="starting_mileage"
                                           placeholder="{{ __('Starting mileage') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __('Ending Mileage') }}</label>
                                    <input type="number" step="any" class="form-control"
                                           wire:model.debounce.300ms="ending_mileage"
                                           placeholder="{{ __('Ending mileage') }}">
                                    @error('ending_mileage')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __('Starting Hours') }}</label>
                                    <input type="number" step="any" class="form-control"
                                           wire:model.debounce.300ms="starting_hours"
                                           placeholder="{{ __('Starting hours') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __('Ending Hours') }}</label>
                                    <input type="number" step="any" class="form-control"
                                           wire:model.debounce.300ms="ending_hours"
                                           placeholder="{{ __('Ending hours') }}">
                                    @error('ending_hours')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- ============================================================ --}}
                        {{-- Only show delivery note fields for Loaded / Offloaded        --}}
                        {{-- ============================================================ --}}
                        @if (in_array($selectedStatus, ['Loaded', 'Offloaded']))

                            @php
                                $user              = Auth::user();
                                $employee          = $user->employee;
                                $company = $employee->company;
                                $driver = $employee?->driver;
                                $notDriver = !$driver;
                               
                                $units_of_measures = App\Models\UnitsOfMeasure::orderBy('name', 'asc')->get();
                                $department_names  = $employee?->departments?->pluck('name')->toArray() ?? [];
                                $role_names        = $user?->roles?->pluck('name')->toArray() ?? [];
                                $showFreight = !$driver && (
                                    !$company->rates_managed_by_finance
                                    || in_array('Finance', $department_names)
                                    || in_array('Super Admin', $role_names)
                                );
                                $canEditRates      = !(
                                    $employee->company->rates_managed_by_finance == 1 &&
                                    ! (in_array('Finance', $department_names) || in_array('Super Admin', $role_names))
                                );
                            @endphp

                            {{-- ======================================================== --}}
                            {{-- PATH A — NEW: per-TTO cards                              --}}
                            {{-- ======================================================== --}}
                            @if ($useTtoPath && $trip_transport_orders->count() > 0)

                                @foreach ($trip_transport_orders as $tto)
                                    @php
                                        $transport_order = $tto->transport_order;
                                        $cargo_type      = $transport_order?->cargo?->type;
                                        $ttoId           = $tto->id;
                                        $hasTransporter  = ($transport_order?->transporter_agreement == true)
                                                        || $trip_transporter_agreement;
                                    @endphp

                                    <div class="card mb-3 border">
                                        <div class="card-header bg-light py-2">
                                            <strong>
                                                <i class="fas fa-truck mr-1"></i>
                                                {{ __('Transport Order:') }} {{ $transport_order?->reference ?? "Order# $ttoId" }}
                                            </strong>
                                            @if ($cargo_type)
                                                <span class="badge badge-secondary ml-2">{{ $cargo_type }}</span>
                                            @endif
                                        </div>
                                        <div class="card-body">
                                            @include('livewire.trips.partials.freight-calc-radios')
                                            @include('livewire.trips.partials.tto-loading-fields', [
                                                'ttoId'             => $ttoId,
                                                'cargo_type'        => $cargo_type,
                                                'units_of_measures' => $units_of_measures,
                                                'canEditRates'      => $canEditRates,
                                                'hasTransporter'    => $hasTransporter,
                                            ])
                                            @if ($selectedStatus === 'Offloaded')
                                                @include('livewire.trips.partials.tto-offloading-fields', [
                                                    'ttoId'             => $ttoId,
                                                    'cargo_type'        => $cargo_type,
                                                    'units_of_measures' => $units_of_measures,
                                                    'canEditRates'      => $canEditRates,
                                                    'hasTransporter'    => $hasTransporter,
                                                ])
                                            @endif
                                        </div>
                                    </div>
                                @endforeach

                            {{-- ======================================================== --}}
                            {{-- PATH B — LEGACY: single flat delivery note               --}}
                            {{-- ======================================================== --}}
                            @else

                                @php $hasTransporter = $trip_transporter_agreement; @endphp

                                <div class="card mb-3 border">
                                    <div class="card-header bg-light py-2">
                                        <strong>
                                            <i class="fas fa-truck mr-1"></i>
                                            {{ __('Loading / Offloading Details') }}
                                        </strong>
                                        @if ($trip_cargo_type)
                                            <span class="badge badge-secondary ml-2">{{ $trip_cargo_type }}</span>
                                        @endif
                                    </div>
                                    <div class="card-body">

                                        @include('livewire.trips.partials.freight-calc-radios')

                                        {{-- Loading Details --}}
                                        <h6 class="font-weight-bold mt-3 mb-2 border-bottom pb-1">{{ __('Loading Details') }}</h6>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>{{ __('Date') }} <span class="text-danger">*</span></label>
                                                    <input type="datetime-local" class="form-control"
                                                           wire:model.debounce.300ms="loaded_date"
                                                           {{ $selectedStatus === 'Offloaded' ? 'disabled' : '' }}
                                                           required>
                                                    @error('loaded_date')
                                                        <span class="text-danger small">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>{{ __('Distance') }}</label>
                                                    <input type="number" step="any" class="form-control"
                                                           wire:model.debounce.300ms="distance"
                                                           placeholder="{{ __('Trip distance') }}"
                                                           {{ $selectedStatus === 'Offloaded' ? 'disabled' : '' }}>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>{{ __('Weight') }}</label>
                                                    <input type="number" step="any" class="form-control"
                                                           wire:model.debounce.300ms="loaded_weight"
                                                           placeholder="{{ __('Loading weight') }}"
                                                           {{ $selectedStatus === 'Offloaded' ? 'disabled' : '' }}>
                                                </div>
                                            </div>
                                        </div>

                                        @if ($trip_cargo_type === 'Solid')
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('Quantity') }}</label>
                                                        <input type="number" step="any" class="form-control"
                                                               wire:model.debounce.300ms="loaded_quantity"
                                                               placeholder="{{ __('Loaded quantity') }}"
                                                               {{ $selectedStatus === 'Offloaded' ? 'disabled' : '' }}>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('Unit of Measure') }}</label>
                                                        <select class="form-control"
                                                                wire:model.debounce.300ms="units_of_measure_id">
                                                            <option value="">{{ __('Select UOM') }}</option>
                                                            @foreach ($units_of_measures as $uom)
                                                                <option value="{{ $uom->id }}">{{ $uom->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($trip_cargo_type === 'Liquid')
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Litreage @ Ambient Meter Readings</label>
                                                        <input type="number" step="any" class="form-control"
                                                               wire:model.debounce.300ms="loaded_litreage"
                                                               placeholder="Meter @ ambient"
                                                               {{ $selectedStatus === 'Offloaded' ? 'disabled' : '' }}>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Litreage @ 20°C Meter Readings</label>
                                                        <input type="number" step="any" class="form-control"
                                                               wire:model.debounce.300ms="loaded_litreage_at_20"
                                                               placeholder="Meter @ 20°C"
                                                               {{ $selectedStatus === 'Offloaded' ? 'disabled' : '' }}>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>{{ __('Unit of Measure') }}</label>
                                                        <select class="form-control"
                                                                wire:model.debounce.300ms="units_of_measure_id">
                                                            <option value="">{{ __('Select UOM') }}</option>
                                                            @foreach ($units_of_measures as $uom)
                                                                <option value="{{ $uom->id }}">{{ $uom->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Litreage @ Ambient Dips</label>
                                                        <input type="number" step="any" class="form-control"
                                                               wire:model.debounce.300ms="loaded_dip_litreage"
                                                               placeholder="Dips @ ambient"
                                                               {{ $selectedStatus === 'Offloaded' ? 'disabled' : '' }}>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Litreage @ 20°C Dips</label>
                                                        <input type="number" step="any" class="form-control"
                                                               wire:model.debounce.300ms="loaded_dip_litreage_at_20"
                                                               placeholder="Dips @ 20°C"
                                                               {{ $selectedStatus === 'Offloaded' ? 'disabled' : '' }}>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @if ($showFreight)
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>{{ __('Currency') }}</label>
                                                    <select class="form-control"
                                                            wire:model.debounce.300ms="currency_id"
                                                            disabled>
                                                        <option value="">{{ __('Select Currency') }}</option>
                                                        @foreach ($currencies as $currency)
                                                            <option value="{{ $currency->id }}">
                                                                {{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>{{ __('Customer Rate') }}</label>
                                                    <input type="number" step="any" class="form-control"
                                                           wire:model.debounce.300ms="loaded_rate"
                                                           placeholder="{{ __('Customer rate') }}"
                                                           {{ ($selectedStatus === 'Offloaded' || ! $canEditRates) ? 'disabled' : '' }}>
                                                    @error('loaded_rate')
                                                        <span class="text-danger small">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>{{ __('Customer Freight') }}</label>
                                                    <input type="number" step="any" class="form-control"
                                                           wire:model.debounce.300ms="loaded_freight"
                                                           placeholder="{{ __('Customer freight') }}"
                                                           {{ ($selectedStatus === 'Offloaded' || ! $canEditRates) ? 'disabled' : '' }}>
                                                    @error('loaded_freight')
                                                        <span class="text-danger small">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        @if ($hasTransporter)
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('Transporter Rate') }}</label>
                                                        <input type="number" step="any" class="form-control"
                                                               wire:model.debounce.300ms="transporter_loaded_rate"
                                                               placeholder="{{ __('Transporter rate') }}"
                                                               {{ ($selectedStatus === 'Offloaded' || ! $canEditRates) ? 'disabled' : '' }}>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('Transporter Freight') }}</label>
                                                        <input type="number" step="any" class="form-control"
                                                               wire:model.debounce.300ms="transporter_loaded_freight"
                                                               placeholder="{{ __('Transporter freight') }}"
                                                               {{ ($selectedStatus === 'Offloaded' || ! $canEditRates) ? 'disabled' : '' }}>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @endif

                                        {{-- Offloading Details --}}
                                        @if ($selectedStatus === 'Offloaded')

                                            <h6 class="font-weight-bold mt-4 mb-2 border-bottom pb-1">{{ __('Offloading Details') }}</h6>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>{{ __('Date') }} <span class="text-danger">*</span></label>
                                                        <input type="datetime-local" class="form-control"
                                                               wire:model.debounce.300ms="offloaded_date"
                                                               required>
                                                        @error('offloaded_date')
                                                            <span class="text-danger small">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>{{ __('Distance') }}</label>
                                                        <input type="number" step="any" class="form-control"
                                                               wire:model.debounce.300ms="offloaded_distance"
                                                               placeholder="{{ __('Trip distance') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>{{ __('Weight') }}</label>
                                                        <input type="number" step="any" class="form-control"
                                                               wire:model.debounce.300ms="offloaded_weight"
                                                               placeholder="{{ __('Offloaded weight') }}">
                                                    </div>
                                                </div>
                                            </div>

                                            @if ($trip_cargo_type === 'Solid')
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>{{ __('Quantity') }}</label>
                                                            <input type="number" step="any" class="form-control"
                                                                   wire:model.debounce.300ms="offloaded_quantity"
                                                                   placeholder="{{ __('Offloaded quantity') }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>{{ __('Unit of Measure') }}</label>
                                                            <select class="form-control"
                                                                    wire:model.debounce.300ms="units_of_measure_id"
                                                                    disabled>
                                                                <option value="">{{ __('Select UOM') }}</option>
                                                                @foreach ($units_of_measures as $uom)
                                                                    <option value="{{ $uom->id }}">{{ $uom->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            @elseif ($trip_cargo_type === 'Liquid')
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Litreage @ Ambient Meter Readings</label>
                                                            <input type="number" step="any" class="form-control"
                                                                   wire:model.debounce.300ms="offloaded_litreage"
                                                                   placeholder="Meter @ ambient">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Litreage @ 20°C Meter Readings</label>
                                                            <input type="number" step="any" class="form-control"
                                                                   wire:model.debounce.300ms="offloaded_litreage_at_20"
                                                                   placeholder="Meter @ 20°C">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>{{ __('Unit of Measure') }}</label>
                                                            <select class="form-control"
                                                                    wire:model.debounce.300ms="units_of_measure_id"
                                                                    disabled>
                                                                <option value="">{{ __('Select UOM') }}</option>
                                                                @foreach ($units_of_measures as $uom)
                                                                    <option value="{{ $uom->id }}">{{ $uom->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Litreage @ Ambient Dips</label>
                                                            <input type="number" step="any" class="form-control"
                                                                   wire:model.debounce.300ms="offloaded_dip_litreage"
                                                                   placeholder="Dips @ ambient">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Litreage @ 20°C Dips</label>
                                                            <input type="number" step="any" class="form-control"
                                                                   wire:model.debounce.300ms="offloaded_dip_litreage_at_20"
                                                                   placeholder="Dips @ 20°C">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Shoretank Reading @ Ambient</label>
                                                            <input type="number" step="any" class="form-control"
                                                                   wire:model.debounce.300ms="shoretank_litreage"
                                                                   placeholder="Shoretank @ ambient">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Shoretank Reading @ 20°C</label>
                                                            <input type="number" step="any" class="form-control"
                                                                   wire:model.debounce.300ms="shoretank_litreage_at_20"
                                                                   placeholder="Shoretank @ 20°C">
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if ($showFreight)
                                        
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>{{ __('Currency') }}</label>
                                                        <select class="form-control"
                                                                wire:model.debounce.300ms="currency_id"
                                                                disabled>
                                                            <option value="">{{ __('Select Currency') }}</option>
                                                            @foreach ($currencies as $currency)
                                                                <option value="{{ $currency->id }}">
                                                                    {{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>{{ __('Customer Rate') }}</label>
                                                        <input type="number" step="any" class="form-control"
                                                               wire:model.debounce.300ms="offloaded_rate"
                                                               placeholder="{{ __('Offloading rate') }}"
                                                               {{ ! $canEditRates ? 'disabled' : '' }}>
                                                        @error('offloaded_rate')
                                                            <span class="text-danger small">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>{{ __('Customer Freight') }}</label>
                                                        <input type="number" step="any" class="form-control"
                                                               wire:model.debounce.300ms="offloaded_freight"
                                                               placeholder="{{ __('Offloading freight') }}"
                                                               {{ ! $canEditRates ? 'disabled' : '' }}>
                                                        @error('offloaded_freight')
                                                            <span class="text-danger small">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            @if ($hasTransporter)
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>{{ __('Transporter Rate') }}</label>
                                                            <input type="number" step="any" class="form-control"
                                                                   wire:model.debounce.300ms="transporter_offloaded_rate"
                                                                   placeholder="{{ __('Transporter offloading rate') }}"
                                                                   {{ ! $canEditRates ? 'disabled' : '' }}>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>{{ __('Transporter Freight') }}</label>
                                                            <input type="number" step="any" class="form-control"
                                                                   wire:model.debounce.300ms="transporter_offloaded_freight"
                                                                   placeholder="{{ __('Transporter offloading freight') }}"
                                                                   {{ ! $canEditRates ? 'disabled' : '' }}>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @endif

                                            <div class="form-group mt-2">
                                                <label>{{ __('Comments') }}</label>
                                                <textarea class="form-control"
                                                          wire:model.debounce.300ms="comments"
                                                          placeholder="Additional offloading notes..."
                                                          rows="3"></textarea>
                                            </div>

                                        @endif {{-- /Offloaded --}}

                                    </div>{{-- /card-body --}}
                                </div>{{-- /card --}}

                            @endif {{-- /path A vs B --}}

                        @endif {{-- /Loaded|Offloaded --}}

                    </div>{{-- /modal-body --}}

                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button"
                                    class="btn btn-gray btn-wide btn-rounded"
                                    data-dismiss="modal">
                                <i class="fa fa-times"></i> {{ __('Close') }}
                            </button>
                            <button type="submit"
                                    class="btn bg-success btn-wide btn-rounded">
                                <i class="fa fa-refresh"></i> {{ __('Update') }}
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        window.addEventListener('show-statusModal', () => {
            $('#statusModal').modal({ backdrop: 'static', keyboard: false });
            $('#statusModal').modal('show');
        });
        window.addEventListener('hide-statusModal', () => {
            $('#statusModal').modal('hide');
        });
    </script>
</div>