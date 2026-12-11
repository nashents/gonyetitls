<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('Free Day Policies') }}</h5>
                                <small style="color: green">Leave "Shipping Line" blank for a generic default that applies when no line-specific policy exists.</small>
                            </div>
                        </div>
                        <div class="panel-body">
                            <form wire:submit.prevent="savePolicy" class="mb-20">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>{{ __('Charge Type') }}</label>
                                            <select class="form-control" wire:model="policy_charge_type">
                                                <option value="">{{ __('Select') }}</option>
                                                @foreach ($chargeTypes as $code => $label)
                                                    <option value="{{ $code }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('freight.settings.charge-types') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('charge_types')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            @error('policy_charge_type') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>{{ __('Shipping Line') }}</label>
                                            @if (!$policyLineAllowed)
                                                <select class="form-control" disabled>
                                                    <option>{{ __('Generic Default (port authority charge)') }}</option>
                                                </select>
                                                <small style="color: #c77a00">{{ __('This charge is levied by the port/terminal, not the shipping line.') }}</small>
                                            @else
                                                <select class="form-control" wire:model="policy_shipping_line_id">
                                                    <option value="">{{ __('Generic Default') }}</option>
                                                    @foreach ($shippingLines as $line)
                                                        <option value="{{ $line->id }}">{{ $line->name }}</option>
                                                    @endforeach
                                                </select>
                                                <small><a href="{{ route('freight.settings.shipping-lines') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }}</a></small>
                                                <a href="#" wire:click.prevent="refresh('shipping_lines')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Free Days') }}</label>
                                            <input type="number" class="form-control" wire:model="policy_free_days">
                                            @error('policy_free_days') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-save"></i></button>
                                    </div>
                                </div>
                            </form>

                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr><th>{{ __('Charge Type') }}</th><th>{{ __('Shipping Line') }}</th><th>{{ __('Free Days') }}</th><th></th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($policies as $policy)
                                        <tr wire:key="{{ '85f7f9-61-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($policy->id ?? '') }}">
                                            <td>{{ $chargeTypeLabels[$policy->charge_type] ?? $policy->charge_type }}</td>
                                            <td>{{ $policy->shipping_line?->name ?? 'Generic Default' }}</td>
                                            <td>{{ $policy->free_days }}</td>
                                            <td>
                                                <a href="#" wire:click.prevent="editPolicy({{ $policy->id }})" class="btn btn-xs btn-default"><i class="fa fa-edit"></i></a>
                                                <a href="#" wire:click.prevent="deletePolicy({{ $policy->id }})" wire:confirm="Remove this free day policy?" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center">{{ __('No free day policies configured yet.') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                            @include('livewire.freight.partials.pagination', ['paginator' => $policies])
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('Rate Tiers') }}</h5>
                                <small style="color: green">Leave "Day To" blank for the final, open-ended tier.</small>
                            </div>
                        </div>
                        <div class="panel-body">
                            <form wire:submit.prevent="saveTier" class="mb-20">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('Charge Type') }}</label>
                                            <select class="form-control" wire:model="tier_charge_type">
                                                <option value="">{{ __('Select') }}</option>
                                                @foreach ($chargeTypes as $code => $label)
                                                    <option value="{{ $code }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('freight.settings.charge-types') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('charge_types')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            @error('tier_charge_type') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('Shipping Line') }}</label>
                                            @if (!$tierLineAllowed)
                                                <select class="form-control" disabled>
                                                    <option>{{ __('Generic Default (port authority charge)') }}</option>
                                                </select>
                                                <small style="color: #c77a00">{{ __('This charge is levied by the port/terminal, not the shipping line.') }}</small>
                                            @else
                                                <select class="form-control" wire:model="tier_shipping_line_id">
                                                    <option value="">{{ __('Generic Default') }}</option>
                                                    @foreach ($shippingLines as $line)
                                                        <option value="{{ $line->id }}">{{ $line->name }}</option>
                                                    @endforeach
                                                </select>
                                                <small><a href="{{ route('freight.settings.shipping-lines') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }}</a></small>
                                                <a href="#" wire:click.prevent="refresh('shipping_lines')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Day From') }}</label>
                                            <input type="number" class="form-control" wire:model="tier_day_from">
                                            @error('tier_day_from') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Day To') }}</label>
                                            <input type="number" class="form-control" wire:model="tier_day_to">
                                            @error('tier_day_to') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Rate/Day') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model="tier_rate">
                                            @error('tier_rate') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>{{ __('Currency') }}</label>
                                            <select class="form-control" wire:model="tier_currency_id">
                                                <option value="">{{ __('Select') }}</option>
                                                @foreach ($currencies as $currency)
                                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('currencies.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }}</a></small>
                                            <a href="#" wire:click.prevent="refresh('currencies')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{ __('Save Tier') }}</button>
                            </form>

                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr><th>{{ __('Charge Type') }}</th><th>{{ __('Shipping Line') }}</th><th>{{ __('Days') }}</th><th>{{ __('Rate') }}</th><th></th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($tiers as $tier)
                                        <tr wire:key="{{ '85f7f9-161-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($tier->id ?? '') }}">
                                            <td>{{ $chargeTypeLabels[$tier->charge_type] ?? $tier->charge_type }}</td>
                                            <td>{{ $tier->shipping_line?->name ?? 'Generic Default' }}</td>
                                            <td>{{ $tier->day_from }}{{ $tier->day_to ? ' - '.$tier->day_to : '+' }}</td>
                                            <td>{{ $tier->currency?->symbol }}{{ number_format($tier->rate, 2) }}</td>
                                            <td>
                                                <a href="#" wire:click.prevent="editTier({{ $tier->id }})" class="btn btn-xs btn-default"><i class="fa fa-edit"></i></a>
                                                <a href="#" wire:click.prevent="deleteTier({{ $tier->id }})" wire:confirm="Remove this rate tier?" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center">{{ __('No rate tiers configured yet.') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                            @include('livewire.freight.partials.pagination', ['paginator' => $tiers])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
