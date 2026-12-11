<div>
    <form wire:submit.prevent="update()">
            <div class="row">
                @if (Auth::user()->is_admin())
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="vat">{{ __('Currencies') }}<span class="required" style="color: red">*</span></label>
                      <select class="form-control" wire:model.debounce.300ms="currency_id" required >
                            <option value="">{{ __('Select Reporting Currency') }}</option>
                            @foreach ($currencies as $currency)
                            <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                            @endforeach
                      </select>
                        @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                @else
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="vat">{{ __('Currencies') }}<span class="required" style="color: red">*</span></label>
                      <select class="form-control" wire:model.debounce.300ms="currency_id" required disabled >
                            <option value="">{{ __('Select Reporting Currency') }}</option>
                            @foreach ($currencies as $currency)
                            <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                            @endforeach
                      </select>
                        @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                @endif  
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="vat">{{ __('Exchange Rates Frequency') }}<span class="required" style="color: red">*</span></label>
                        <select class="form-control" wire:model.debounce.300ms="frequency" required >
                            <option value="">{{ __('Select Exchange Rate Frequency') }}</option>
                            @foreach (\App\Models\ExchangeRate::FREQUENCIES as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('frequency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        @if ($frequency === 'standing')
                            <small style="display:block; margin-top:4px; color:#1f4e79; font-weight:600;"><i class="fa fa-info-circle"></i> Standing: rates never expire; each one stays in use until it is updated.</small>
                        @endif
                        <small style="color: blue"> <a href="{{route('exchange_rates.index')}}" target="_blank">{{ __('Click me to update exchange rates') }}</a></small>
                    </div>
                </div>
                 <div class="col-md-4">
                    <div class="form-group">
                        <label for="vat">{{ __('Inventory Valuation Method') }}<span class="required" style="color: red">*</span></label>
                      <select class="form-control" wire:model.debounce.300ms="valuation_method" required {{ Auth::user()->is_admin() ? '' : 'disabled' }} >
                            <option value="">{{ __('Select Valuation Method') }}</option>
                            <option value="AVCO">{{ __('AVCO') }}</option>
                            <option value="FIFO">{{ __('FIFO') }}</option>
                      </select>
                        @error('valuation_method') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="vat">{{ __('Default Trip Rate') }}</label>
                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="default_rate" placeholder="{{ __('Default Trip Rate') }}" >
                        @error('default_rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="vat">{{ __('Default Trip Weight') }}</label>
                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="default_weight" placeholder="{{ __('Default Trip Weight') }}" >
                        @error('default_weight') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="vat">{{ __('Interest Rate') }}</label>
                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="interest" placeholder="{{ __('Company Loans Interest %') }}" >
                        @error('interest') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-10" style="margin-top:30px;">
                        <input type="checkbox" wire:model.debounce.300ms="rates_managed_by_finance"   class="line-style" />
                        <label for="one" class="radio-label">{{ __('Trip Rates Managed By Finance') }}</label>
                        @error('rates_managed_by_finance') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-10" style="margin-top:30px;">
                        <input type="checkbox" wire:model.defer="freight_costing_managed_by_finance" class="line-style" />
                        <label for="one" class="radio-label">{{ __('Freight Costing Managed By Finance') }}</label>
                        <div style="font-size:12px; line-height:1.4; color:#555; margin-top:3px;">
                            When ticked, only the Finance department and Super Admins see freight job costing:
                            the Costing tab, the Costing column on the jobs list and the estimated revenue / cost.
                        </div>
                    </div>
                </div>
            </div>
         
            <div class="btn-group" role="group" style="float: right;">
                <button type="submit" class="btn btn-success btn-wide btn-rounded" ><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
            </div>
            <br>
            <hr>
            
           
    </form>
</div>
