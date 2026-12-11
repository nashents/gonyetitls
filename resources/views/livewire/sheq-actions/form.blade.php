<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Title') }}<span class="required" style="color: red">*</span></label>
            <input type="text" class="form-control" wire:model.debounce.300ms="title" required>
            @error('title') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Source') }}</label>
            <select class="form-control" wire:model.debounce.300ms="source">
                <option value="">{{ __('Select Option') }}</option>
                <option value="audit">{{ __('Audit') }}</option>
                <option value="incident">{{ __('Incident') }}</option>
                <option value="inspection">{{ __('Inspection') }}</option>
                <option value="drill">{{ __('Emergency Drill') }}</option>
                <option value="meeting">{{ __('Meeting') }}</option>
                <option value="risk_assessment">{{ __('Risk Assessment') }}</option>
                <option value="non_conformity">{{ __('Non-Conformity') }}</option>
                <option value="hygiene_survey">{{ __('Hygiene Survey') }}</option>
                <option value="change">{{ __('Change Management') }}</option>
                <option value="engagement">{{ __('Leadership Engagement') }}</option>
                <option value="management_review">{{ __('Management Review') }}</option>
                <option value="evaluation">{{ __('Compliance Evaluation') }}</option>
                <option value="other">{{ __('Other') }}</option>
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Department') }}</label>
            <select class="form-control" wire:model.debounce.300ms="department_id">
                <option value="">{{ __('Select Option') }}</option>
                @foreach ($departments as $department)
                    <option value="{{$department->id}}">{{$department->name}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('Responsible Person') }}<span class="required" style="color: red">*</span></label>
            <select class="form-control" wire:model.debounce.300ms="employee_id" required>
                <option value="">{{ __('Select Option') }}</option>
                @foreach ($employees as $employee)
                    <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                @endforeach
            </select>
            @error('employee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Priority') }}</label>
            <select class="form-control" wire:model.debounce.300ms="priority">
                <option value="low">{{ __('Low') }}</option>
                <option value="medium">{{ __('Medium') }}</option>
                <option value="high">{{ __('High') }}</option>
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Due Date') }}<span class="required" style="color: red">*</span></label>
            <input type="date" class="form-control" wire:model.debounce.300ms="due_date" required>
            @error('due_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Reference') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="reference" placeholder="{{ __('e.g. source record number') }}">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>{{ __('Description') }}</label>
            <textarea class="form-control" wire:model.debounce.300ms="description" cols="30" rows="3"></textarea>
        </div>
    </div>
</div>
