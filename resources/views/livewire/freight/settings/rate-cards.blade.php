<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('Freight Rate Cards') }}</h5>
                                <small style="color: green">Buying rates (paid to suppliers) and Selling rates (billed to customers). A blank field means "any". On a freight job's Costing, a cost/charge line is priced from the most specific active card matching its charge type and supplier/customer, plus the job's service type, mode, origin, destination, cargo and container type.</small>
                            </div>
                        </div>
                        <div class="panel-body">
                            <form wire:submit.prevent="save" class="mb-20">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{ __('Direction') }}</label>
                                            <select class="form-control" wire:model="direction">
                                                @foreach ($directions as $code => $label)
                                                    <option value="{{ $code }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    @if ($direction === 'buy')
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>{{ __('Vendor') }}</label>
                                                <select class="form-control" wire:model="vendor_id">
                                                    <option value="">{{ __('Any') }}</option>
                                                    @foreach ($vendors as $vendor)
                                                        <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                                    @endforeach
                                                </select>
                                                <small><a href="{{ route('vendors.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vendor') }}</a></small>
                                                <a href="#" wire:click.prevent="refresh('vendors')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                    @else
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>{{ __('Customer') }}</label>
                                                <select class="form-control" wire:model="customer_id">
                                                    <option value="">{{ __('Any') }}</option>
                                                    @foreach ($customers as $customer)
                                                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                                    @endforeach
                                                </select>
                                                <small><a href="{{ route('customers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Customer') }}</a></small>
                                                <a href="#" wire:click.prevent="refresh('customers')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Charge Type') }}</label>
                                            <select class="form-control" wire:model="charge_type_id">
                                                <option value="">{{ __('Any') }}</option>
                                                @foreach ($chargeTypes as $type)
                                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('freight.settings.charge-types') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Charge Type') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('charge_types')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{ __('Mode') }}</label>
                                            <select class="form-control" wire:model="mode">
                                                <option value="">{{ __('Any') }}</option>
                                                @foreach ($modes as $code => $label)
                                                    <option value="{{ $code }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{ __('Container Type') }}</label>
                                            <select class="form-control" wire:model="container_type">
                                                <option value="">{{ __('Any') }}</option>
                                                @foreach ($containerTypes as $type)
                                                    <option value="{{ $type }}">{{ $type }}</option>
                                                @endforeach
                                                @if ($container_type && !in_array($container_type, $containerTypes))
                                                    <option value="{{ $container_type }}">{{ $container_type }} (old value)</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Origin') }}</label>
                                            <select class="form-control" wire:model="origin_id">
                                                <option value="">{{ __('Any') }}</option>
                                                @foreach ($destinations as $destination)
                                                    <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : '' }} {{ $destination->city }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Destination') }}</label>
                                            <select class="form-control" wire:model="destination_id">
                                                <option value="">{{ __('Any') }}</option>
                                                @foreach ($destinations as $destination)
                                                    <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : '' }} {{ $destination->city }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Commodity') }}</label>
                                            <select class="form-control" wire:model="cargo_id">
                                                <option value="">{{ __('Any') }}</option>
                                                @foreach ($cargos as $cargo)
                                                    <option value="{{ $cargo->id }}">{{ $cargo->name }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('cargos.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Cargo') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('cargos')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Currency') }}</label>
                                            <select class="form-control" wire:model="currency_id">
                                                <option value="">{{ __('Select') }}</option>
                                                @foreach ($currencies as $currency)
                                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('currencies.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Currency') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('currencies')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{ __('Rate Basis') }}</label>
                                            <select class="form-control" wire:model="rate_basis">
                                                <option value="">{{ __('Select') }}</option>
                                                @foreach ($rateBases as $code => $label)
                                                    <option value="{{ $code }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{ __('Rate') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model="rate">
                                        </div>
                                    </div>
                                    @if ($direction === 'sell')
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>{{ __('Markup Type') }}
                                                    <i class="fa fa-info-circle text-info" style="cursor: help;"
                                                       title="{{ __('How the margin is added on top of the Rate when this card prices a job line. Percentage: Markup Value is a % of the Rate (Rate 1,000 + 15% = 1,150). Fixed: Markup Value is a flat amount added per unit, in the card currency (Rate 1,000 + 200 = 1,200). None: the Rate is charged as is.') }}"></i>
                                                </label>
                                                <select class="form-control" wire:model="markup_type">
                                                    <option value="">{{ __('None') }}</option>
                                                    @foreach ($markupTypes as $code => $label)
                                                        <option value="{{ $code }}">{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>{{ __('Markup Value') }}
                                                    <i class="fa fa-info-circle text-info" style="cursor: help;"
                                                       title="{{ __('The percentage (e.g. 15 for 15%) or the fixed amount per unit, depending on Markup Type.') }}"></i>
                                                </label>
                                                <input type="number" step="any" class="form-control" wire:model="markup_value">
                                            </div>
                                        </div>
                                    @endif
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{ __('Effective From') }}</label>
                                            <input type="date" class="form-control" wire:model="effective_from">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{ __('Effective To') }}</label>
                                            <input type="date" class="form-control" wire:model="effective_to">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Freight Service Type') }}</label>
                                            <select class="form-control" wire:model="freight_service_type_id">
                                                <option value="">{{ __('Any') }}</option>
                                                @foreach ($serviceTypes as $serviceType)
                                                    <option value="{{ $serviceType->id }}">{{ $serviceType->name }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('freight.settings.service-types') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Service Type') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('service_types')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label>{{ __('Notes') }}</label>
                                            <input type="text" class="form-control" wire:model="notes">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-save"></i> {{ __('Save') }}</button>
                                    </div>
                                </div>
                            </form>

                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>{{ __('Direction') }}</th><th>{{ __('Party') }}</th><th>{{ __('Charge Type') }}</th><th>{{ __('Service Type') }}</th><th>{{ __('Mode') }}</th><th>{{ __('Route') }}</th><th>{{ __('Rate') }}</th><th>{{ __('Active') }}</th><th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rateCards as $card)
                                        <tr wire:key="{{ 'ba19c6-214-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($card->id ?? '') }}">
                                            <td>{{ $directions[$card->direction] ?? $card->direction }}</td>
                                            <td>{{ $card->vendor?->name ?? $card->customer?->name ?? 'Any' }}</td>
                                            <td>{{ $card->charge_type?->name ?? 'Any' }}</td>
                                            <td>{{ $card->freight_service_type?->name ?? 'Any' }}</td>
                                            <td>{{ $modes[$card->mode] ?? ucfirst($card->mode ?? 'Any') }}</td>
                                            <td>{{ $card->origin?->city ?? 'Any' }} &rarr; {{ $card->destination?->city ?? 'Any' }}</td>
                                            <td>{{ $card->currency?->symbol }}{{ $card->rate !== null ? number_format($card->rate, 2) : '-' }} {{ $card->rate_basis }}</td>
                                            <td>{{ $card->is_active ? 'Yes' : 'No' }}</td>
                                            <td>
                                                <a href="#" wire:click.prevent="edit({{ $card->id }})" class="btn btn-xs btn-default"><i class="fa fa-edit"></i></a>
                                                <a href="#" wire:click.prevent="delete({{ $card->id }})" wire:confirm="Remove this rate card?" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="9" class="text-center">{{ __('No rate cards configured yet.') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                            @include('livewire.freight.partials.pagination', ['paginator' => $rateCards])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
