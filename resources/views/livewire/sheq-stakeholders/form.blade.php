<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Name') }}<span class="required" style="color: red">*</span></label>
            <input type="text" class="form-control" wire:model.debounce.300ms="name" required>
            @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Type') }}<span class="required" style="color: red">*</span></label>
            <select class="form-control" wire:model.debounce.300ms="type" required>
                <option value="internal">{{ __('Internal') }}</option>
                <option value="external">{{ __('External') }}</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Category') }}</label>
            <select class="form-control" wire:model.debounce.300ms="category">
                <option value="">{{ __('Select Option') }}</option>
                <option value="worker">{{ __('Workers') }}</option>
                <option value="customer">{{ __('Customer') }}</option>
                <option value="supplier">{{ __('Supplier / Contractor') }}</option>
                <option value="regulator">{{ __('Regulator / Authority') }}</option>
                <option value="community">{{ __('Community') }}</option>
                <option value="shareholder">{{ __('Shareholder / Owner') }}</option>
                <option value="insurer">{{ __('Insurer') }}</option>
                <option value="other">{{ __('Other') }}</option>
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>{{ __('Needs & Expectations') }}<span class="required" style="color: red">*</span></label>
            <textarea class="form-control" wire:model.debounce.300ms="needs_expectations" rows="3" required></textarea>
            @error('needs_expectations') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Becomes Compliance Obligation?') }}</label>
            <select class="form-control" wire:model.debounce.300ms="becomes_obligation">
                <option value="0">{{ __('No') }}</option>
                <option value="1">{{ __('Yes') }}</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Department') }}</label>
            <select class="form-control" wire:model.debounce.300ms="department_id">
                <option value="">{{ __('Organisation-Wide') }}</option>
                @foreach ($departments as $department)
                    <option value="{{$department->id}}">{{$department->name}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Engagement Method') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="engagement_method" placeholder="{{ __('e.g. Meetings, Surveys') }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Engagement Frequency') }}</label>
            <select class="form-control" wire:model.debounce.300ms="engagement_frequency">
                <option value="">{{ __('Select Option') }}</option>
                <option value="weekly">{{ __('Weekly') }}</option>
                <option value="monthly">{{ __('Monthly') }}</option>
                <option value="quarterly">{{ __('Quarterly') }}</option>
                <option value="annually">{{ __('Annually') }}</option>
                <option value="as_needed">{{ __('As Needed') }}</option>
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Status') }}</label>
            <select class="form-control" wire:model.debounce.300ms="status">
                <option value="active">{{ __('Active') }}</option>
                <option value="inactive">{{ __('Inactive') }}</option>
            </select>
        </div>
    </div>
</div>
