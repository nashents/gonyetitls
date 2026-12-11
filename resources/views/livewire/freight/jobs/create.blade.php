<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('New Freight Job') }}</h5>
                                <small style="color: green">{{ __('Asterisk') }} <span style="color: red">(*)</span> {{ __('sign indicates all mandatory fields.') }}</small>
                            </div>
                        </div>
                        <div class="panel-body">
                            <form wire:submit.prevent="store()" class="p-20">

                                <h6 class="underline mt-20 mb-20"><strong>Customer &amp; Service</strong></h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Customer') }} @if ($this->isConsolidation())<small class="text-muted">{{ __('(optional - Consolidation)') }}</small>@else<span class="required text-danger">*</span>@endif</label>
                                            <select class="form-control" wire:model="customer_id">
                                                <option value="">{{ $this->isConsolidation() ? "None (container job)" : "Select Customer" }}</option>
                                                @foreach ($customers as $customer)
                                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('customer_id') <span class="text-danger error">{{ $message }}</span> @enderror
                                            <small><a href="{{ route('customers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Customer') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('customers')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Customer Reference') }}</label>
                                            <input type="text" class="form-control" wire:model="customer_reference">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Freight Service Type') }}</label>
                                            <select class="form-control" wire:model="freight_service_type_id">
                                                <option value="">{{ __('Select Service Type') }}</option>
                                                @foreach ($freight_service_types as $type)
                                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('freight.settings.service-types') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Service Type') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('freight_service_types')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Import/Export') }}</label>
                                            <select class="form-control" wire:model="import_export_type">
                                                <option value="">{{ __('Select') }}</option>
                                                <option value="import">{{ __('Import') }}</option>
                                                <option value="export">{{ __('Export') }}</option>
                                                <option value="cross_trade">{{ __('Cross Trade') }}</option>
                                                <option value="domestic">{{ __('Domestic') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Primary Transport Mode') }} <span class="required text-danger">*</span></label>
                                            <select class="form-control" wire:model="primary_transport_mode">
                                                <option value="">{{ __('Select Mode') }}</option>
                                                <option value="sea">{{ __('Sea') }}</option>
                                                <option value="air">{{ __('Air') }}</option>
                                                <option value="road">{{ __('Road') }}</option>
                                                <option value="rail">{{ __('Rail') }}</option>
                                                <option value="courier">{{ __('Courier') }}</option>
                                                <option value="multimodal">{{ __('Multimodal') }}</option>
                                            </select>
                                            @error('primary_transport_mode') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Incoterm') }}</label>
                                            <select class="form-control" wire:model="incoterm">
                                                <option value="">{{ __('Select') }}</option>
                                                @foreach ($incoterms as $code => $label)
                                                    <option value="{{ $code }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Currency') }}</label>
                                            <select class="form-control" wire:model="currency_id">
                                                <option value="">{{ __('Select Currency') }}</option>
                                                @foreach ($currencies as $currency)
                                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('currencies.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Currency') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('currencies')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Quotation') }}</label>
                                            <select class="form-control" wire:model="quotation_id">
                                                <option value="">{{ __('None') }}</option>
                                                @foreach ($quotations as $quotation)
                                                    <option value="{{ $quotation->id }}">{{ $quotation->quotation_number }} - {{ $quotation->customer?->name }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('quotations.create') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Quotation') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('quotations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('Origin') }}</label>
                                            <select class="form-control" wire:model="from">
                                                <option value="">{{ __('Select Origin') }}</option>
                                                @foreach ($destinations as $destination)
                                                    <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : '' }} {{ $destination->city }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('Destination') }}</label>
                                            <select class="form-control" wire:model="to">
                                                <option value="">{{ __('Select Destination') }}</option>
                                                @foreach ($destinations as $destination)
                                                    <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : '' }} {{ $destination->city }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>{{ __('Salesperson') }}</label>
                                            <select class="form-control" wire:model="salesperson_id">
                                                <option value="">{{ __('None') }}</option>
                                                @foreach ($officers as $officer)
                                                    <option value="{{ $officer->user_id }}">{{ $officer->name }} {{ $officer->surname }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>{{ __('Operations Officer') }}</label>
                                            <select class="form-control" wire:model="operations_officer_id">
                                                <option value="">{{ __('None') }}</option>
                                                @foreach ($officers as $officer)
                                                    <option value="{{ $officer->user_id }}">{{ $officer->name }} {{ $officer->surname }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>{{ __('Clearing Officer') }}</label>
                                            <select class="form-control" wire:model="clearing_officer_id">
                                                <option value="">{{ __('None') }}</option>
                                                @foreach ($officers as $officer)
                                                    <option value="{{ $officer->user_id }}">{{ $officer->name }} {{ $officer->surname }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="underline mt-20 mb-20"><strong>{{ __('Shipment Details') }}</strong></h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>{{ __('Shipment Type') }}</label>
                                            <select class="form-control" wire:model="shipment_type">
                                                <option value="">{{ __('Select Type') }}</option>
                                                <option value="FCL">{{ __('FCL') }}</option>
                                                <option value="LCL">{{ __('LCL') }}</option>
                                                <option value="Breakbulk">{{ __('Breakbulk') }}</option>
                                                <option value="Bulk">{{ __('Bulk') }}</option>
                                                <option value="RoRo">{{ __('RoRo') }}</option>
                                                <option value="Consolidation">{{ __('Consolidation') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>{{ __('Booking Reference') }}</label>
                                            <input type="text" class="form-control" wire:model="booking_reference">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>{{ __('Freight Terms') }}</label>
                                            <select class="form-control" wire:model="freight_terms">
                                                <option value="">{{ __('Select') }}</option>
                                                <option value="prepaid">{{ __('Prepaid') }}</option>
                                                <option value="collect">{{ __('Collect') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('Loading Point') }}</label>
                                            <select class="form-control" wire:model="loading_point_id">
                                                <option value="">{{ __('Select Loading Point') }}</option>
                                                @foreach ($loading_points as $loading_point)
                                                    <option value="{{ $loading_point->id }}">{{ $loading_point->name }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('loading_points.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Loading Point') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('loading_points')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('Offloading Point') }}</label>
                                            <select class="form-control" wire:model="offloading_point_id">
                                                <option value="">{{ __('Select Offloading Point') }}</option>
                                                @foreach ($offloading_points as $offloading_point)
                                                    <option value="{{ $offloading_point->id }}">{{ $offloading_point->name }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('offloading_points.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Offloading Point') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('offloading_points')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('ETD') }}</label>
                                            <input type="datetime-local" class="form-control" wire:model="etd">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('ETA') }}</label>
                                            <input type="datetime-local" class="form-control" wire:model="eta">
                                        </div>
                                    </div>
                                    @if (\App\Models\Company::freightCostingVisibleTo())
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Estimated Revenue') }}</label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.defer="estimated_revenue" placeholder="0.00">
                                            @error('estimated_revenue') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Estimated Cost') }}</label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.defer="estimated_cost" placeholder="0.00">
                                            @error('estimated_cost') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <h6 class="underline mt-20 mb-20"><strong>{{ __('Cargo') }}</strong></h6>
                                @foreach ($cargo_rows as $index => $row)
                                    <div class="row mb-10" style="background-color: #f5f5f5; padding: 10px; border-radius: 5px;">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>{{ __('Commodity') }}</label>
                                                <select class="form-control" wire:model="cargo_rows.{{ $index }}.cargo_id">
                                                    <option value="">{{ __('Select') }}</option>
                                                    @foreach ($cargos as $cargo)
                                                        <option value="{{ $cargo->id }}">{{ $cargo->name }}</option>
                                                    @endforeach
                                                </select>
                                                <small><a href="{{ route('cargos.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }}</a></small>
                                                <a href="#" wire:click.prevent="refresh('cargos')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label>{{ __('Description') }}</label>
                                                <input type="text" class="form-control" wire:model="cargo_rows.{{ $index }}.commodity">
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label>{{ __('HS Code') }}</label>
                                                <input type="text" class="form-control" wire:model="cargo_rows.{{ $index }}.hs_code">
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label>{{ __('Qty') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model="cargo_rows.{{ $index }}.quantity">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>{{ __('UOM') }}</label>
                                                <select class="form-control" wire:model="cargo_rows.{{ $index }}.uom">
                                                    <option value="">{{ __('Select') }}</option>
                                                    @foreach ($uoms as $uom)
                                                        <option value="{{ $uom->abbreviation ?: $uom->name }}">{{ $uom->name }}{{ $uom->abbreviation ? ' ('.$uom->abbreviation.')' : '' }}</option>
                                                    @endforeach
                                                </select>
                                                <small><a href="{{ route('units_of_measure.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }}</a></small>
                                                <a href="#" wire:click.prevent="refresh('uoms')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label>{{ __('Packages') }}</label>
                                                <input type="number" class="form-control" wire:model="cargo_rows.{{ $index }}.packages">
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label>{{ __('Gross Wt') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model="cargo_rows.{{ $index }}.gross_weight">
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label>{{ __('CBM') }}</label>
                                                <input type="number" step="any" min="0" class="form-control" wire:model="cargo_rows.{{ $index }}.cbm">
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label title="{{ __('The weight the carrier bills on: the greater of the actual gross weight and the volumetric weight. Leave blank to use the gross weight.') }}">{{ __('Chargeable Wt') }} <i class="fa fa-info-circle" style="color:#1f4e79;"></i></label>
                                                <input type="number" step="any" min="0" class="form-control" wire:model="cargo_rows.{{ $index }}.chargeable_weight">
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label>{{ __('DG') }}</label><br>
                                                <input type="checkbox" wire:model="cargo_rows.{{ $index }}.is_dangerous_goods">
                                                @if (count($cargo_rows) > 1)
                                                    <a href="#" wire:click.prevent="removeCargoRow({{ $index }})" class="btn btn-xs btn-danger" style="margin-left:8px;" title="{{ __('Remove cargo line') }}"><i class="fa fa-trash"></i></a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                <a href="#" wire:click.prevent="addCargoRow" class="btn btn-xs btn-info mb-20"><i class="fa fa-plus"></i> {{ __('Add Cargo Line') }}</a>

                                <h6 class="underline mt-20 mb-20"><strong>{{ __('Parties') }}</strong></h6>
                                @foreach ($party_rows as $index => $row)
                                    <div class="row mb-10" style="background-color: #f5f5f5; padding: 10px; border-radius: 5px;">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>{{ __('System List') }}</label>
                                                <select class="form-control" wire:model="party_rows.{{ $index }}.party_type">
                                                    <option value="">{{ __('Select') }}</option>
                                                    @foreach ($partyOptions as $option)
                                                        <option value="{{ $option }}">{{ \Illuminate\Support\Str::plural(ucwords(str_replace('_', ' ', $option))) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                {{-- Required once a party type is picked (rules: required_with party_type) --}}
                                                <label>{{ __('Party') }} @if (!empty($row['party_type']))<span class="required text-danger">*</span>@endif</label>
                                                <select class="form-control" wire:model="party_rows.{{ $index }}.party_id">
                                                    <option value="">{{ __('Select') }}</option>
                                                    @if (!empty($row['party_type']) && isset($partyModels[$row['party_type']]))
                                                        @foreach ($partyModels[$row['party_type']] as $partyRecord)
                                                            <option value="{{ $partyRecord['id'] }}">{{ $partyRecord['name'] }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @error('party_rows.' . $index . '.party_id') <span class="text-danger error">{{ $message }}</span> @enderror
                                                @php
                                                    $partyRoutes =['customer' => 'customers.index', 'vendor' => 'vendors.index', 'consignee' => 'consignees.index', 'broker' => 'brokers.index', 'agent' => 'agents.index', 'transporter' => 'transporters.index', 'clearing_agent' => 'clearing_agents.index'];
                                                @endphp
                                                @if (!empty($row['party_type']) && isset($partyRoutes[$row['party_type']]))
                                                    <small><a href="{{ route($partyRoutes[$row['party_type']]) }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }} {{ ucfirst(str_replace('_', ' ', $row['party_type'])) }}</a></small>
                                                    <a href="#" wire:click.prevent="refreshPartyOptions({{ $index }})" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                {{-- Required once a party is picked (rules: required_with party_id) --}}
                                                <label>{{ __('Role') }} @if (!empty($row['party_id']))<span class="required text-danger">*</span>@endif</label>
                                                <select class="form-control" wire:model="party_rows.{{ $index }}.role">
                                                    <option value="">{{ __('Select Role') }}</option>
                                                    <option value="shipper">{{ __('Shipper') }}</option>
                                                    <option value="consignee">{{ __('Consignee') }}</option>
                                                    <option value="notify_party">{{ __('Notify Party') }}</option>
                                                    <option value="forwarding_agent">{{ __('Forwarding Agent') }}</option>
                                                    <option value="overseas_agent">{{ __('Overseas Agent') }}</option>
                                                    <option value="shipping_line">{{ __('Shipping Line') }}</option>
                                                    <option value="airline">{{ __('Airline') }}</option>
                                                    <option value="customs_broker">{{ __('Customs Broker') }}</option>
                                                    <option value="warehouse">{{ __('Warehouse') }}</option>
                                                    <option value="port">{{ __('Port') }}</option>
                                                    <option value="terminal">{{ __('Terminal') }}</option>
                                                    <option value="inspection_agent">{{ __('Inspection Agent') }}</option>
                                                    <option value="container_depot">{{ __('Container Depot') }}</option>
                                                </select>
                                                @error('party_rows.' . $index . '.role') <span class="text-danger error">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label>&nbsp;</label><br>
                                            @if (count($party_rows) > 1)
                                                <a href="#" wire:click.prevent="removePartyRow({{ $index }})" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                                <a href="#" wire:click.prevent="addPartyRow" class="btn btn-xs btn-info mb-20"><i class="fa fa-plus"></i> {{ __('Add Party') }}</a>

                                <h6 class="underline mt-20 mb-20"><strong>{{ __('Notes') }}</strong></h6>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <textarea class="form-control" rows="3" wire:model="notes"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-20">
                                    <div class="col-md-12">
                                        <div class="btn-group pull-right">
                                            <button type="submit" class="btn btn-primary btn-wide btn-rounded"><i class="fa fa-save"></i> {{ __('Save Freight Job') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
