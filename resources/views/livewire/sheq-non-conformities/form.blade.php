<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Source') }}<span class="required" style="color: red">*</span></label>
            <select class="form-control" wire:model.debounce.300ms="source" required>
                <option value="">{{ __('Select Option') }}</option>
                <option value="audit">{{ __('Audit') }}</option>
                <option value="inspection">{{ __('Inspection') }}</option>
                <option value="incident">{{ __('Incident') }}</option>
                <option value="customer_complaint">{{ __('Customer Complaint') }}</option>
                <option value="contractor">{{ __('Contractor') }}</option>
                <option value="process">{{ __('Process / Product') }}</option>
                <option value="stop_and_fix">{{ __('Stop & Fix / Stop Note') }}</option>
                <option value="other">{{ __('Other') }}</option>
            </select>
            @error('source') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
            <label>{{ __('Raised By') }}</label>
            <select class="form-control" wire:model.debounce.300ms="raised_by_id">
                <option value="">{{ __('Select Option') }}</option>
                @foreach ($employees as $employee)
                    <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Date Raised') }}<span class="required" style="color: red">*</span></label>
            <input type="date" class="form-control" wire:model.debounce.300ms="date_raised" required>
            @error('date_raised') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Classification') }}</label>
            <select class="form-control" wire:model.debounce.300ms="classification">
                <option value="major">{{ __('Major') }}</option>
                <option value="minor">{{ __('Minor') }}</option>
                <option value="observation">{{ __('Observation') }}</option>
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Status') }}</label>
            <select class="form-control" wire:model.debounce.300ms="status">
                <option value="open">{{ __('Open') }}</option>
                <option value="investigation">{{ __('Under Investigation') }}</option>
                <option value="actions">{{ __('Actions In Progress') }}</option>
                <option value="closed">{{ __('Closed') }}</option>
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>{{ __('Description of Non-Conformity') }}<span class="required" style="color: red">*</span></label>
            <textarea class="form-control" wire:model.debounce.300ms="description" rows="2" required></textarea>
            @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Immediate Action (Correction)') }}</label>
            <textarea class="form-control" wire:model.debounce.300ms="immediate_action" rows="2"></textarea>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Root Cause') }}</label>
            <textarea class="form-control" wire:model.debounce.300ms="root_cause" rows="2"></textarea>
        </div>
    </div>
</div>
