<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('Edit Salary') }}</h5>
                            </div>
                        </div>
                        <div class="panel-body">
                        <form wire:submit.prevent="update()" >
                        <div class="modal-body">
                          
                            <div class="form-group">
                                <label for="country">{{ __('Employees') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="selectedEmployee" class="form-control" required disabled>
                                   <option value="">{{ __('Select Employee') }}</option>
                                 @foreach ($employees as $employee)
                                    <option value="{{$employee->id}}"> {{$employee->name}} {{$employee->surname}} {{$employee->employee_number ? "(".$employee->employee_number.")" : ""}}</option>
                                 @endforeach
                               </select>
                                @error('selectedEmployee') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                           

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">{{ __('Salary Frequency') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="frequency" class="form-control" required>
                                            <option value="">{{ __('Select Option') }}</option>
                                            <option value="daily">{{ __('Daily') }}</option>
                                            <option value="weekly">{{ __('Weekly') }}</option>
                                            <option value="fortnightly">{{ __('Fortnightly') }}</option>
                                            <option value="monthly">{{ __('Monthly') }}</option>
                                        </select>
                                        @error('frequency') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">{{ __('Currencies') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="currency_id" class="form-control" required>
                                            <option value="">{{ __('Select Currency') }}</option>
                                            @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>                                      
                                            @endforeach
                                        </select>
                                        @error('currency_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="name">{{ __('Basic Salary') }}<span class="required" style="color: red">*</span></label>
                                        <input  type="number" step="any"  class="form-control" wire:model.debounce.300ms="basic" placeholder="{{ __('Enter Basic Salary') }}" required>
                                        @error('basic') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                               
                            </div>
                        
                         
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="underline mt-10">{{ __('Earnings') }}</h5>
                                   <label for="">{{ __('Allowances (Earnings)') }}</label> 
                                   <div class="row">  
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <select wire:model.debounce.300ms="selectedAllowance.0" class="form-control">
                                                    <option value="">{{ __('Select an earning') }}</option>
                                                    @foreach ($allowances as $allowance)
                                                        <option value="{{ $allowance->id }}">{{ $allowance->name }}</option>
                                                    @endforeach
                                                </select>
                                                <small><a href="{{ route('earnings.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Earning') }}</a></small> 
                                                @error('selectedAllowance.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input  type="number" step="any"  class="form-control" wire:model.debounce.300ms="allowance_amount.0" placeholder="{{ __('Enter Amount') }}">
                                                @error('allowance_amount.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                
                                    <div class="row">
                                        @foreach ($inputs as $key => $value)
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <select wire:model.debounce.300ms="selectedAllowance.{{ $value }}" class="form-control">
                                                        <option value="">{{ __('Select an earning') }}</option>
                                                        @foreach ($allowances as $allowance)
                                                            <option value="{{ $allowance->id }}">{{ $allowance->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <small><a href="{{ route('earnings.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Earning') }}</a></small> 
                                                @error('selectedAllowance.'. $value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <input  type="number" step="any"  class="form-control" wire:model.debounce.300ms="allowance_amount.{{ $value }}" placeholder="{{ __('Enter Amount') }}">
                                                    @error('allowance_amount.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label for=""></label>
                                                    <button class="btn btn-danger btn-rounded btn-sm"   wire:click.prevent="remove({{$key}}, {{$value}})"> <i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i>{{ __('Earning') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="underline mt-10">{{ __('Deductions') }}</h5>
                                    <label for="">{{ __('Default Deductions') }}</label>
                                    <div class="mb-10">
                                        <input type="checkbox" wire:model.debounce.300ms="paye"   class="line-style" />
                                        <label for="one" class="radio-label">{{ __('PAYE') }}</label>
                                        @error('paye') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="mb-10">
                                        <input type="checkbox" wire:model.debounce.300ms="aids_levy"   class="line-style" />
                                        <label for="one" class="radio-label">{{ __('Aids Levy') }}</label>
                                        @error('aids_levy') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                    <label for="">{{ __('Custom Deductions') }}</label>
                                    <div class="row">  
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <select wire:model.debounce.300ms="selectedDeduction.0" class="form-control">
                                                    <option value="">{{ __('Select a deduction') }}</option>
                                                    @foreach ($deductions as $deduction)
                                                        <option value="{{ $deduction->id }}">{{ $deduction->name }}</option>
                                                    @endforeach
                                                </select>
                                                <small><a href="{{ route('deductions.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Deductions') }}</a></small> 
                                                @error('selectedDeduction.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input  type="number" step="any"  class="form-control" wire:model.debounce.300ms="deduction_amount.0" placeholder="{{ __('Enter Amount') }}">
                                                @error('deduction_amount.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                
                                    <div class="row">
                                        @foreach ($deductions_inputs as $key => $value)
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <select wire:model.debounce.300ms="selectedDeduction.{{ $value }}" class="form-control">
                                                        <option value="">{{ __('Select Deduction Item') }}</option>
                                                        @foreach ($deductions as $deduction)
                                                            <option value="{{ $deduction->id }}">{{ $deduction->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error('selectedDeduction.'. $value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <input  type="number" step="any"  class="form-control" wire:model.debounce.300ms="deduction_amount.{{ $value }}" placeholder="{{ __('Enter Amount') }}">
                                                    @error('deduction_amount.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label for=""></label>
                                                    <button class="btn btn-danger btn-rounded btn-sm"   wire:click.prevent="deductionsRemove({{$key}}, {{$value}})"> <i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="row  mb-10">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="deductionsAdd({{$l}})"> <i class="fa fa-plus"></i>{{ __('Deduction') }}</button>
                                            </div>
                                        </div>
                                    </div>

                                    <label for="">{{ __('Loan') }}</label>
                                    <div class="row">
                                        <div class="col-md-12">
                                        <div class="form-group">
                                            <select wire:model.debounce.300ms="selectedLoan.0" class="form-control">
                                                <option value="">{{ __('Select Loan') }}</option>
                                                @foreach ($loans as $loan)
                                                <option value="{{ $loan->id }}"> {{ $loan->loan_number }} {{ $loan->loan_type ? $loan->loan_type->name : "" }} Monthly Installments: {{$loan->currency ? $loan->currency->name : ""}} {{$loan->currency ? $loan->currency->symbol : ""}}{{number_format($loan->payment_per_month ? $loan->payment_per_month : 0,2)}}</option>
                                                @endforeach
                                            </select>
                                            @error('selectedLoan.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                        </div>
                                    </div>

                                        @foreach ($loans_inputs as $key => $value)
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="form-group">
                                                    <select wire:model.debounce.300ms="selectedLoan.{{ $value }}" class="form-control">
                                                        <option value="">{{ __('Select Loan') }} </option>
                                                        @foreach ($loans as $loan)
                                                        <option value="{{ $loan->id }}"> {{ $loan->loan_number }} {{ $loan->loan_type ? $loan->loan_type->name : "" }} Monthly Installments: {{$loan->currency ? $loan->currency->name : ""}} {{$loan->currency ? $loan->currency->symbol : ""}}{{number_format($loan->payment_per_month ? $loan->payment_per_month : 0,2)}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>     
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label for=""></label>
                                                    <button class="btn btn-danger btn-rounded btn-sm"   wire:click.prevent="loansRemove({{$key}}, {{$value}})"> <i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                   
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="loansAdd({{$j}})"> <i class="fa fa-plus"></i>{{ __('Loan') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                         
                        </div>
                        <div class="modal-footer">
                            <div class="btn-group" role="group">
                                <button type="button" onclick="goBack()" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</button>
                                <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
                            </div>
                            <!-- /.btn-group -->
                        </div>
                    </form>





                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>
                <!-- /.col-md-6 -->


            </div>

        </div>
        <!-- /.container-fluid -->
    </section>


</div>
