<div>
    <form wire:submit.prevent="update()">
            <small style="color: red">{{ __('Every update you make will be effected to all employees!!.') }}</small>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="vat">{{ __('Leave Accrual Rate') }}</label>
                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="accrual_rate" placeholder="{{ __('Accural Rate For All Employees') }}" >
                        @error('accrual_rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="vat">{{ __('Maximum Leave Days') }}</label>
                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="maximum_leave_days" placeholder="{{ __('Maximum leave days for all employees') }}" >
                        @error('maximum_leave_days') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="vat">{{ __('Days Calculation') }}<span class="required" style="color: red">*</span></label>
                        <select class="form-control" wire:model.debounce.300ms="days_calculation" required>
                            <option value="">{{ __('Select Option') }}</option>
                            <option value="include_weekends">{{ __('Include Weekends') }}</option>
                            <option value="exclude_weekends">{{ __('Exclude Weekends') }}</option>
                            <option value="one_weekend_day">{{ __('1 Weekend Day') }}</option>
                        </select>
                        @error('days_calculation') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
         
            <div class="btn-group" role="group" style="float: right;">
                <button type="submit" class="btn btn-success btn-wide btn-rounded" ><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
            </div>
            <br>
            <hr>
            
           
    </form>
</div>
