{{-- Job fields for Bulk Schedule: $prefix is '' for the shared job or "rows.N." for one trip; $job holds its current values. --}}
@php($sm = $prefix === '' ? '' : ' input-sm')
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Customer') }}<span class="required" style="color: red">*</span></label>
            <select wire:model.defer="{{ $prefix }}customer_id" class="form-control{{ $sm }}">
                <option value="">{{ __('Select Customer') }}</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                @endforeach
            </select>
            @error($prefix.'customer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label>{{ __('Trip Type') }}<span class="required" style="color: red">*</span></label>
            <select wire:model="{{ $prefix }}trip_type_id" class="form-control{{ $sm }}">
                <option value="">{{ __('Select') }}</option>
                @foreach ($tripTypes as $tripType)
                    <option value="{{ $tripType->id }}">{{ $tripType->name }}</option>
                @endforeach
            </select>
            @error($prefix.'trip_type_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label>{{ __('Cargo') }}<span class="required" style="color: red">*</span></label>
            <select wire:model="{{ $prefix }}cargo_id" class="form-control{{ $sm }}">
                <option value="">{{ __('Select') }}</option>
                @foreach ($cargos as $cargo)
                    <option value="{{ $cargo->id }}">{{ $cargo->name }}{{ $cargo->type ? ' ('.$cargo->type.')' : '' }}</option>
                @endforeach
            </select>
            @error($prefix.'cargo_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label>{{ __('Consignee') }}</label>
            <select wire:model.defer="{{ $prefix }}consignee_id" class="form-control{{ $sm }}">
                <option value="">{{ __('None') }}</option>
                @foreach ($consignees as $consignee)
                    <option value="{{ $consignee->id }}">{{ $consignee->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label>{{ __('Consignor') }}</label>
            <select wire:model.defer="{{ $prefix }}consignor_id" class="form-control{{ $sm }}">
                <option value="">{{ __('None') }}</option>
                @foreach ($consignors as $consignor)
                    <option value="{{ $consignor->id }}">{{ $consignor->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('From') }}<span class="required" style="color: red">*</span></label>
            <select wire:model.defer="{{ $prefix }}from" class="form-control{{ $sm }}">
                <option value="">{{ __('Select Origin') }}</option>
                @foreach ($destinations as $destination)
                    <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : '' }} {{ $destination->city }}</option>
                @endforeach
            </select>
            @error($prefix.'from') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Loading Point') }}</label>
            <select wire:model.defer="{{ $prefix }}loading_point_id" class="form-control{{ $sm }}">
                <option value="">{{ __('Select Loading Point') }}</option>
                @foreach ($loadingPoints as $point)
                    <option value="{{ $point->id }}">{{ ucfirst($point->name) }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('To') }}<span class="required" style="color: red">*</span></label>
            <select wire:model.defer="{{ $prefix }}to" class="form-control{{ $sm }}">
                <option value="">{{ __('Select Destination') }}</option>
                @foreach ($destinations as $destination)
                    <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : '' }} {{ ucfirst($destination->city) }}</option>
                @endforeach
            </select>
            @error($prefix.'to') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Offloading Point') }}</label>
            <select wire:model.defer="{{ $prefix }}offloading_point_id" class="form-control{{ $sm }}">
                <option value="">{{ __('Select Offloading Point') }}</option>
                @foreach ($offloadingPoints as $point)
                    <option value="{{ $point->id }}">{{ ucfirst($point->name) }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Freight Calculation') }}</label>
            <select wire:model="{{ $prefix }}freight_calculation" class="form-control{{ $sm }}">
                <option value="">{{ __('None') }}</option>
                @foreach (\App\Http\Livewire\Trips\BulkCreate::FREIGHT_CALCULATIONS as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
            @error($prefix.'freight_calculation') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label>{{ __('Currency') }}</label>
            <select wire:model="{{ $prefix }}currency_id" class="form-control{{ $sm }}" title="{{ __('Leave blank to use the company currency') }}">
                <option value="">{{ __('Company currency') }}</option>
                @foreach ($currencies as $currency)
                    <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                @endforeach
            </select>
            @error($prefix.'currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    @if ($this->isForeign($job['currency_id']))
        <div class="col-md-2">
            <div class="form-group">
                <label>{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                <input type="number" step="any" min="0" wire:model.lazy="{{ $prefix }}exchange_rate" class="form-control{{ $sm }}">
                @error($prefix.'exchange_rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
            </div>
        </div>
    @endif
    <div class="col-md-2">
        <div class="form-group">
            <label>{{ __('Customer Rate') }}</label>
            <input type="number" step="any" min="0" wire:model.lazy="{{ $prefix }}rate" class="form-control{{ $sm }}">
            @error($prefix.'rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-1">
        <div class="form-group">
            <label>{{ __('Km') }}</label>
            <input type="number" step="any" min="0" wire:model.lazy="{{ $prefix }}distance" class="form-control{{ $sm }}">
            @error($prefix.'distance') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-1">
        <div class="form-group">
            <label>{{ __('UOM') }}</label>
            <select wire:model.defer="{{ $prefix }}units_of_measure_id" class="form-control{{ $sm }}">
                <option value=""></option>
                @foreach ($unitsOfMeasures as $uom)
                    <option value="{{ $uom->id }}">{{ $uom->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-{{ $this->isForeign($job['currency_id']) ? 1 : 3 }}">
        <div class="form-group">
            <label>{{ __('Cargo Details') }}</label>
            <input type="text" wire:model.defer="{{ $prefix }}cargo_details" class="form-control{{ $sm }}" placeholder="{{ __('Optional') }}">
        </div>
    </div>
</div>
@if ($this->isCrossBorder($job['trip_type_id']))
    {{-- Independent lists: e.g. one border crossed, with a port agent AND a border agent. --}}
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label><a href="{{ route('borders.index') }}" target="_blank" style="color: blue">{{ __('Border(s)') }}</a></label>
                <div style="max-height: 110px; overflow-y: auto; border: 1px solid #ddd; border-radius: 3px; padding: 4px 8px;">
                    @forelse ($borders as $border)
                        <label wire:key="{{ $prefix }}border-{{ $border->id }}" style="display: inline-block; min-width: 180px; font-weight: normal; margin: 0 8px 2px 0;">
                            <input type="checkbox" wire:model.defer="{{ $prefix }}border_ids" value="{{ $border->id }}"> {{ $border->name }}
                        </label>
                    @empty
                        <small class="text-muted">{{ __('No borders set up yet.') }}</small>
                    @endforelse
                </div>
                @error($prefix.'border_ids') <span class="error" style="color:red">{{ $message }}</span> @enderror
                @if ($errors->has($prefix.'border_ids.*')) <span class="error" style="color:red">{{ __('A selected border no longer exists.') }}</span> @endif
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label><a href="{{ route('clearing_agents.index') }}" target="_blank" style="color: blue">{{ __('Clearing Agent(s)') }}</a></label>
                <div style="max-height: 110px; overflow-y: auto; border: 1px solid #ddd; border-radius: 3px; padding: 4px 8px;">
                    @forelse ($clearingAgents as $clearingAgent)
                        <label wire:key="{{ $prefix }}clearing-agent-{{ $clearingAgent->id }}" style="display: inline-block; min-width: 180px; font-weight: normal; margin: 0 8px 2px 0;">
                            <input type="checkbox" wire:model.defer="{{ $prefix }}clearing_agent_ids" value="{{ $clearingAgent->id }}"> {{ $clearingAgent->name }}
                        </label>
                    @empty
                        <small class="text-muted">{{ __('No clearing agents set up yet.') }}</small>
                    @endforelse
                </div>
                @error($prefix.'clearing_agent_ids') <span class="error" style="color:red">{{ $message }}</span> @enderror
                @if ($errors->has($prefix.'clearing_agent_ids.*')) <span class="error" style="color:red">{{ __('A selected clearing agent no longer exists.') }}</span> @endif
            </div>
        </div>
    </div>
@endif
