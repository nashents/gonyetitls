<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Type') }}<span class="required" style="color: red">*</span></label>
            <select class="form-control" wire:model.debounce.300ms="type" required>
                <option value="internal">{{ __('Internal') }}</option>
                <option value="external">{{ __('External') }}</option>
            </select>
            @error('type') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Framework') }}</label>
            <select class="form-control" wire:model="framework">
                <option value="swot">{{ __('SWOT') }}</option>
                <option value="pestel">{{ __('PESTEL') }}</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Category') }}<span class="required" style="color: red">*</span></label>
            <select class="form-control" wire:model.debounce.300ms="category" required>
                <option value="">{{ __('Select Option') }}</option>
                @if ($framework == 'pestel')
                    <option value="political">{{ __('Political') }}</option>
                    <option value="economic">{{ __('Economic') }}</option>
                    <option value="social">{{ __('Social') }}</option>
                    <option value="technological">{{ __('Technological') }}</option>
                    <option value="environmental">{{ __('Environmental (incl. climate)') }}</option>
                    <option value="legal">{{ __('Legal') }}</option>
                @else
                    <option value="strength">{{ __('Strength') }}</option>
                    <option value="weakness">{{ __('Weakness') }}</option>
                    <option value="opportunity">{{ __('Opportunity') }}</option>
                    <option value="threat">{{ __('Threat') }}</option>
                @endif
            </select>
            @error('category') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-3">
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
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Issue Description') }}<span class="required" style="color: red">*</span></label>
            <textarea class="form-control" wire:model.debounce.300ms="description" rows="3" required></textarea>
            @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Impact on Management System Outcomes') }}</label>
            <textarea class="form-control" wire:model.debounce.300ms="impact" rows="3"></textarea>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Next Review Date') }}</label>
            <input type="date" class="form-control" wire:model.debounce.300ms="review_date">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Status') }}</label>
            <select class="form-control" wire:model.debounce.300ms="status">
                <option value="open">{{ __('Open') }}</option>
                <option value="monitored">{{ __('Monitored') }}</option>
                <option value="closed">{{ __('Closed') }}</option>
            </select>
        </div>
    </div>
</div>
