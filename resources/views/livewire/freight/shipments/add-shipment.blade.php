<div style="display:inline-block">
    @if ($consolidationNumber)
    <small class="text-muted"><i class="fa fa-cubes"></i> {{ __('Part of consolidation') }} {{ $consolidationNumber }} - one shipment per job. Extra containers go on the master shipment; a client's further cargo is a new job added to the consolidation.</small>
    @else
    <a href="#" class="btn btn-xs btn-info" data-toggle="modal" data-target="#addShipmentModal{{ $job->id }}">
        <i class="fa fa-plus"></i> {{ __('Add Shipment') }}
    </a>

    <div wire:ignore.self class="modal fade text-left" id="addShipmentModal{{ $job->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form wire:submit.prevent="store">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        <h4 class="modal-title">{{ __('Add Shipment to') }} {{ $job->job_number }}</h4>
                    </div>
                    <div class="modal-body">
                        <h6 class="underline mt-10 mb-10"><strong>{{ __('Shipment Details') }}</strong></h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __('Mode') }} <span class="required text-danger">*</span></label>
                                    <select class="form-control" wire:model="mode">
                                        <option value="">{{ __('Select Mode') }}</option>
                                        <option value="sea">{{ __('Sea') }}</option>
                                        <option value="air">{{ __('Air') }}</option>
                                        <option value="road">{{ __('Road') }}</option>
                                        <option value="rail">{{ __('Rail') }}</option>
                                        <option value="courier">{{ __('Courier') }}</option>
                                        <option value="multimodal">{{ __('Multimodal') }}</option>
                                    </select>
                                    @error('mode') <span class="text-danger error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __('Loading Point') }}</label>
                                    <select class="form-control" wire:model="loading_point_id">
                                        <option value="">{{ __('Select') }}</option>
                                        @foreach ($loading_points as $loading_point)
                                            <option value="{{ $loading_point->id }}">{{ $loading_point->name }}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('loading_points.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Loading Point') }}</a></small>
                                    <a href="#" wire:click.prevent="refresh('loading_points')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __('Offloading Point') }}</label>
                                    <select class="form-control" wire:model="offloading_point_id">
                                        <option value="">{{ __('Select') }}</option>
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __('Booking Reference') }}</label>
                                    <input type="text" class="form-control" wire:model="booking_reference">
                                </div>
                            </div>
                            <div class="col-md-3">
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

                        <h6 class="underline mt-20 mb-10"><strong>{{ __('Cargo') }}</strong></h6>
                        @foreach ($cargo_rows as $index => $row)
                            <div class="row mb-10">
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="cargo_rows.{{ $index }}.cargo_id">
                                        <option value="">{{ __('Commodity') }}</option>
                                        @foreach ($cargos as $cargo)
                                            <option value="{{ $cargo->id }}">{{ $cargo->name }}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('cargos.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }}</a></small>
                                    <a href="#" wire:click.prevent="refresh('cargos')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" wire:model="cargo_rows.{{ $index }}.commodity" placeholder="{{ __('Description') }}">
                                </div>
                                <div class="col-md-2">
                                    <input type="number" step="any" class="form-control" wire:model="cargo_rows.{{ $index }}.quantity" placeholder="{{ __('Qty') }}">
                                </div>
                                <div class="col-md-1">
                                    <input type="number" step="any" class="form-control" wire:model="cargo_rows.{{ $index }}.gross_weight" placeholder="{{ __('Gross Wt') }}">
                                </div>
                                <div class="col-md-1">
                                    <input type="number" step="any" min="0" class="form-control" wire:model="cargo_rows.{{ $index }}.cbm" placeholder="{{ __('CBM') }}">
                                </div>
                                <div class="col-md-2">
                                    @if (count($cargo_rows) > 1)
                                        <a href="#" wire:click.prevent="removeCargoRow({{ $index }})" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        <a href="#" wire:click.prevent="addCargoRow" class="btn btn-xs btn-info mb-20"><i class="fa fa-plus"></i> {{ __('Add Cargo Line') }}</a>

                        <h6 class="underline mt-20 mb-10"><strong>{{ __('Parties') }}</strong></h6>
                        @foreach ($party_rows as $index => $row)
                            <div class="row mb-10">
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="party_rows.{{ $index }}.party_type">
                                        <option value="">{{ __('System List') }}</option>
                                        @foreach ($partyOptions as $option)
                                            <option value="{{ $option }}">{{ \Illuminate\Support\Str::plural(ucwords(str_replace('_', ' ', $option))) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-control" wire:model="party_rows.{{ $index }}.party_id">
                                        <option value="">{{ __('Select Party') }}</option>
                                        @if (!empty($row['party_type']) && isset($partyModels[$row['party_type']]))
                                            @foreach ($partyModels[$row['party_type']] as $partyRecord)
                                                <option value="{{ $partyRecord['id'] }}">{{ $partyRecord['name'] }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @php
                                        $partyRoutes = ['customer' => 'customers.index', 'vendor' => 'vendors.index', 'consignee' => 'consignees.index', 'broker' => 'brokers.index', 'agent' => 'agents.index', 'transporter' => 'transporters.index', 'clearing_agent' => 'clearing_agents.index'];
                                    @endphp
                                    @if (!empty($row['party_type']) && isset($partyRoutes[$row['party_type']]))
                                        <small><a href="{{ route($partyRoutes[$row['party_type']]) }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }} {{ ucfirst(str_replace('_', ' ', $row['party_type'])) }}</a></small>
                                        <a href="#" wire:click.prevent="refreshPartyOptions({{ $index }})" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    @endif
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="party_rows.{{ $index }}.role">
                                        <option value="">{{ __('Select Role') }}</option>
                                        <option value="shipper">{{ __('Shipper') }}</option>
                                        <option value="consignee">{{ __('Consignee') }}</option>
                                        <option value="notify_party">{{ __('Notify Party') }}</option>
                                        <option value="forwarding_agent">{{ __('Forwarding Agent') }}</option>
                                        <option value="shipping_line">{{ __('Shipping Line') }}</option>
                                        <option value="airline">{{ __('Airline') }}</option>
                                        <option value="customs_broker">{{ __('Customs Broker') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    @if (count($party_rows) > 1)
                                        <a href="#" wire:click.prevent="removePartyRow({{ $index }})" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        <a href="#" wire:click.prevent="addPartyRow" class="btn btn-xs btn-info"><i class="fa fa-plus"></i> {{ __('Add Party') }}</a>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-gray" data-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{ __('Save Shipment') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        window.addEventListener('hide-addShipmentModal-{{ $job->id }}', event => {
            $('#addShipmentModal{{ $job->id }}').modal('hide');
        })
    </script>
    @endif
</div>
