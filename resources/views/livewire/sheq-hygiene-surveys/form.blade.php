<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Stressor') }}<span class="required" style="color: red">*</span></label>
            <select class="form-control" wire:model.debounce.300ms="stressor" required>
                <option value="">{{ __('Select Option') }}</option>
                <option value="noise">{{ __('Noise') }}</option>
                <option value="dust">{{ __('Dust') }}</option>
                <option value="illumination">{{ __('Illumination') }}</option>
                <option value="heat">{{ __('Heat') }}</option>
                <option value="vibration">{{ __('Vibration') }}</option>
                <option value="ergonomics">{{ __('Ergonomics') }}</option>
                <option value="other">{{ __('Other') }}</option>
            </select>
            @error('stressor') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Department') }}<span class="required" style="color: red">*</span></label>
            <select class="form-control" wire:model.debounce.300ms="department_id" required>
                <option value="">{{ __('Select Option') }}</option>
                @foreach ($departments as $department)
                    <option value="{{$department->id}}">{{$department->name}}</option>
                @endforeach
            </select>
            @error('department_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Area Surveyed') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="area">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Survey Date') }}<span class="required" style="color: red">*</span></label>
            <input type="date" class="form-control" wire:model.debounce.300ms="survey_date" required>
            @error('survey_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Surveyor / Service Provider') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="surveyor">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Next Survey Date') }}</label>
            <input type="date" class="form-control" wire:model.debounce.300ms="next_survey_date">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Measured Result') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="result" placeholder="{{ __('e.g. 88 dBA') }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Limit / Standard') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="limit_standard" placeholder="{{ __('e.g. 85 dBA OEL') }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Exceeds Limit?') }}</label>
            <select class="form-control" wire:model.debounce.300ms="exceeds_limit">
                <option value="0">{{ __('No') }}</option>
                <option value="1">{{ __('Yes') }}</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Status') }}</label>
            <select class="form-control" wire:model.debounce.300ms="status">
                <option value="open">{{ __('Open') }}</option>
                <option value="closed">{{ __('Closed') }}</option>
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>{{ __('Findings / Recommendations') }}</label>
            <textarea class="form-control" wire:model.debounce.300ms="findings" rows="2"></textarea>
        </div>
    </div>
</div>
