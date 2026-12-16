<div class="modal-body">
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label>{{ __('Name') }} <span class="required" style="color: red">*</span></label>
                <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('e.g. Annual') }}">
                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>{{ __('Code') }}</label>
                <input type="text" class="form-control" wire:model.debounce.300ms="code" placeholder="{{ __('e.g. AL') }}">
                @error('code') <span class="error" style="color:red">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>{{ __('Entitlement / Year') }}</label>
                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="entitlement" placeholder="e.g. 30">
                @error('entitlement') <span class="error" style="color:red">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    <hr>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label>{{ __('Monthly Accrual Rate') }}</label>
                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="monthly_accrual_rate" placeholder="e.g. 2.5">
                @error('monthly_accrual_rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>{{ __('Max Carry Forward Days') }}</label>
                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="max_carry_forward_days" placeholder="e.g. 30">
                @error('max_carry_forward_days') <span class="error" style="color:red">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>{{ __('Max Consecutive Days') }}</label>
                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="max_consecutive_days" placeholder="{{ __('Optional') }}">
                @error('max_consecutive_days') <span class="error" style="color:red">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label>{{ __('Maximum Leave Days') }}</label>
                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="maximum_leave_days" placeholder="e.g. 60">
                @error('maximum_leave_days') <span class="error" style="color:red">{{ $message }}</span> @enderror
                <small class="text-muted">{{ __('Balance ceiling applied to employees on this leave type - accrual stops growing once this is reached.') }}</small>
            </div>
        </div>

        <div class="col-md-8">
            <div class="form-group">
                <label style="margin-top:25px;">
                    <input type="checkbox" wire:model="cut_excess_on_rollover">
                    {{ __('Cut days above the Maximum Leave Days on 1 January') }}
                </label>
                <br>
                <small class="text-muted">{{ __('Ticked: at the year-end rollover any balance above the maximum is cut back to it. Unticked: days already above the maximum are kept, accrual just stops adding more.') }}</small>
            </div>
        </div>
    </div>

    <hr>

    <div class="row">
        <div class="col-md-3">
            <label>
                <input type="checkbox" wire:model="is_paid">
                {{ __('Paid Leave') }}
            </label>
        </div>

        <div class="col-md-3">
            <label>
                <input type="checkbox" wire:model="is_accruable">
                {{ __('Accruable') }}
            </label>
        </div>

        <div class="col-md-3">
            <label>
                <input type="checkbox" wire:model="carry_forward_allowed">
                {{ __('Carry Forward') }}
            </label>
        </div>

        <div class="col-md-3">
            <label>
                <input type="checkbox" wire:model="active">
                {{ __('Active') }}
            </label>
        </div>
    </div>

    <br>

    <div class="row">
        <div class="col-md-3">
            <label>
                <input type="checkbox" wire:model="requires_medical_report">
                {{ __('Requires Medical Report') }}
            </label>
        </div>

        <div class="col-md-3">
            <label>
                <input type="checkbox" wire:model="requires_attachment">
                {{ __('Requires Attachment') }}
            </label>
        </div>

        <div class="col-md-3">
            <label>
                <input type="checkbox" wire:model="requires_hod_approval">
                {{ __('HOD Approval') }}
            </label>
        </div>

        <div class="col-md-3">
            <label>
                <input type="checkbox" wire:model="requires_management_approval">
                {{ __('Management Approval') }}
            </label>
        </div>
    </div>

    <hr>

    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label>{{ __('Description') }}</label>
                <textarea class="form-control" rows="3" wire:model.debounce.300ms="description" placeholder="Enter description"></textarea>
                @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>
</div>