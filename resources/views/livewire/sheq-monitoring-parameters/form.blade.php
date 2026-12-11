<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Parameter Name') }}<span class="required" style="color: red">*</span></label>
            <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('e.g. Water Consumption, Effluent pH') }}" required>
            @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Category') }}<span class="required" style="color: red">*</span></label>
            <select class="form-control" wire:model.debounce.300ms="category" required>
                <option value="">{{ __('Select Option') }}</option>
                <option value="water">{{ __('Water') }}</option>
                <option value="energy">{{ __('Energy') }}</option>
                <option value="fuel">{{ __('Fuel / Hydrocarbons') }}</option>
                <option value="waste">{{ __('Waste') }}</option>
                <option value="emissions">{{ __('Air Emissions') }}</option>
                <option value="effluent">{{ __('Effluent') }}</option>
                <option value="consumables">{{ __('Consumables (e.g. Paper)') }}</option>
                <option value="other">{{ __('Other') }}</option>
            </select>
            @error('category') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
<div class="form-group">
    <label>{{ __('Description') }}</label>
    <textarea class="form-control" wire:model.debounce.300ms="description" rows="3" placeholder="What is measured, why it matters and how the reading is taken"></textarea>
    @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Unit') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="unit" placeholder="{{ __('e.g. kL, kWh, L, kg') }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Limit / Target Value') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="limit_value">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Limit Type') }}</label>
            <select class="form-control" wire:model.debounce.300ms="limit_type">
                <option value="max">{{ __('Maximum (breach if above)') }}</option>
                <option value="min">{{ __('Minimum (breach if below)') }}</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Monitoring Frequency') }}</label>
            <select class="form-control" wire:model.debounce.300ms="frequency">
                <option value="">{{ __('Select Option') }}</option>
                <option value="daily">{{ __('Daily') }}</option>
                <option value="weekly">{{ __('Weekly') }}</option>
                <option value="monthly">{{ __('Monthly') }}</option>
                <option value="quarterly">{{ __('Quarterly') }}</option>
                <option value="annually">{{ __('Annually') }}</option>
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Active') }}</label>
            <select class="form-control" wire:model.debounce.300ms="is_active">
                <option value="1">{{ __('Yes') }}</option>
                <option value="0">{{ __('No') }}</option>
            </select>
        </div>
    </div>
</div>
