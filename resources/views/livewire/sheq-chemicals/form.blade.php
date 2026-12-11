<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Chemical Name') }}<span class="required" style="color: red">*</span></label>
            <input type="text" class="form-control" wire:model.debounce.300ms="name" required>
            @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Trade Name') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="trade_name">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Supplier') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="supplier">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Hazard Class') }}</label>
            <select class="form-control" wire:model.debounce.300ms="hazard_class">
                <option value="">{{ __('Select Option') }}</option>
                <option value="flammable">{{ __('Flammable') }}</option>
                <option value="corrosive">{{ __('Corrosive') }}</option>
                <option value="toxic">{{ __('Toxic') }}</option>
                <option value="oxidising">{{ __('Oxidising') }}</option>
                <option value="explosive">{{ __('Explosive') }}</option>
                <option value="compressed_gas">{{ __('Compressed Gas') }}</option>
                <option value="health_hazard">{{ __('Health Hazard') }}</option>
                <option value="environmental_hazard">{{ __('Environmental Hazard') }}</option>
                <option value="irritant">{{ __('Irritant') }}</option>
            </select>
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
            <label>{{ __('Storage Location') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="storage_location">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Quantity') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="quantity">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Unit of Measure') }}</label>
            <select class="form-control" wire:model.debounce.300ms="unit_of_measure">
                <option value="">{{ __('Select Option') }}</option>
                @foreach ($unit_of_measures as $uom)
                    <option value="{{$uom->name}}">{{$uom->name}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('SDS Available?') }}</label>
            <select class="form-control" wire:model.debounce.300ms="sds_available">
                <option value="0">{{ __('No') }}</option>
                <option value="1">{{ __('Yes') }}</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('SDS Review Date') }}</label>
            <input type="date" class="form-control" wire:model.debounce.300ms="sds_review_date">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Storage Bunded?') }}</label>
            <select class="form-control" wire:model.debounce.300ms="storage_bunded">
                <option value="0">{{ __('No') }}</option>
                <option value="1">{{ __('Yes') }}</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Spill Kit Available?') }}</label>
            <select class="form-control" wire:model.debounce.300ms="spill_kit_available">
                <option value="0">{{ __('No') }}</option>
                <option value="1">{{ __('Yes') }}</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('HCS Coordinator') }}</label>
            <select class="form-control" wire:model.debounce.300ms="coordinator_id">
                <option value="">{{ __('Select Option') }}</option>
                @foreach ($employees as $employee)
                    <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('Status') }}</label>
            <select class="form-control" wire:model.debounce.300ms="status">
                <option value="in_use">{{ __('In Use') }}</option>
                <option value="phased_out">{{ __('Phased Out') }}</option>
                <option value="banned">{{ __('Banned') }}</option>
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Licence / Permit Required') }}</label>
            <input type="text" class="form-control" wire:model.debounce.300ms="licence_required">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Incompatible With') }}</label>
            <textarea class="form-control" wire:model.debounce.300ms="incompatible_with" rows="2"></textarea>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('PPE Required') }}</label>
            <textarea class="form-control" wire:model.debounce.300ms="ppe_required" rows="2"></textarea>
        </div>
    </div>
</div>
