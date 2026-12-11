{{--
    Location search + pin link + coordinates + alert radius, for places that
    raise trip location alerts (borders, route milestones). Pair with
    HandlesMapLocation (mapNameField() => 'place_search' so a picked place
    doesn't overwrite the record's own name) and partials.google-places-autocomplete.

    Params: $searchId ('autocomplete' | 'autocomplete-edit'), $defaultRadius (metres).
--}}
<div class="form-group">
    <label>{{ __('Search location on Google Maps') }}</label>
    <input type="text" class="form-control" id="{{ $searchId }}" wire:ignore placeholder="{{ __('Type a place, then pick a suggestion to fill the coordinates') }}">
</div>
<div class="form-group">
    <label>{{ __('Google Maps Location Pin') }}</label>
    <input type="text" class="form-control" wire:model.debounce.300ms="location" placeholder="{{ __('Paste Google Maps pin link (or type lat/long below)') }}">
    @error('location') <span class="error" style="color:red">{{ $message }}</span> @enderror
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Latitude') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="lat" placeholder="e.g. -22.2167">
            @error('lat') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Longitude') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="long" placeholder="e.g. 29.9833">
            @error('long') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Alert radius (m)') }}</label>
            <input type="number" min="100" max="50000" step="50" class="form-control" wire:model.defer="radius_m" placeholder="{{ $defaultRadius }}">
            @error('radius_m') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
<small class="text-muted">Trucks on active trips within this distance count as "arrived", so a live position slightly off the pin still alerts. Blank = {{ number_format($defaultRadius) }} m.</small>
