<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Type') }}<span class="required" style="color: red">*</span></label>
            <select class="form-control" wire:model.debounce.300ms="type" required>
                <option value="">{{ __('Select Option') }}</option>
                <option value="walk">{{ __('Leadership Walk / Visible Felt Leadership') }}</option>
                <option value="observation">{{ __('Planned Job Observation') }}</option>
                <option value="stand_down">{{ __('Stand-Down Session') }}</option>
                <option value="inspection_tour">{{ __('Inspection Tour') }}</option>
            </select>
            @error('type') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Leader') }}<span class="required" style="color: red">*</span></label>
            <select class="form-control" wire:model.debounce.300ms="leader_id" required>
                <option value="">{{ __('Select Option') }}</option>
                @foreach ($employees as $employee)
                    <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                @endforeach
            </select>
            @error('leader_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Date') }}<span class="required" style="color: red">*</span></label>
            <input type="date" class="form-control" wire:model.debounce.300ms="engagement_date" required>
            @error('engagement_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Area / Location Visited') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="area">
        </div>
    </div>
    <div class="col-md-4">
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
            <label>{{ __('Observations') }}</label>
            <textarea class="form-control" wire:model.debounce.300ms="observations" rows="2"></textarea>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Positive Findings') }}</label>
            <textarea class="form-control" wire:model.debounce.300ms="positives" rows="2"></textarea>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Concerns / Issues Raised') }}</label>
            <textarea class="form-control" wire:model.debounce.300ms="concerns" rows="2"></textarea>
        </div>
    </div>
</div>
