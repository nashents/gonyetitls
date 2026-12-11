<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div>
                                @include('includes.messages')
                            </div>

                            <div class="panel-title">
                                <a href="#" data-toggle="modal" data-target="#deductionModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Deduction') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <table id="deductionsTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('Ccy') }}
                                    </th>
                                    <th class="th-sm">{{ __('Description') }}
                                    </th>
                                    <th class="th-sm">{{ __('Calculate By') }}
                                    </th>
                                    <th class="th-sm">{{ __('Percentage Of') }}
                                    </th>
                                    <th class="th-sm">{{ __('Amount') }}
                                    </th>
                                    <th class="th-sm">{{ __('Percentage') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if ($deductions->count()>0)
                                <tbody>
                                    @foreach ($deductions as $deduction)
                                  <tr wire:key="{{ 'bf6079-43-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($deduction->id ?? '') }}">
                                    <td>
                                        {{$deduction->name}}
                                        @if ($deduction->isShared())
                                            <br><small class="text-muted" title="{{ __('Shared premium') }}">{{ __('Premium') }} {{ number_format((float) $deduction->premium, 2) }}: company {{ rtrim(rtrim(number_format($deduction->employerPercentage(), 2), "0"), ".") }}% / employee {{ rtrim(rtrim(number_format($deduction->employeePercentage(), 2), "0"), ".") }}%</small>
                                        @endif
                                        @if ((float) $deduction->paye_credit_percentage > 0)
                                            <br><small class="text-muted">{{ __('PAYE credit') }} {{ rtrim(rtrim(number_format((float) $deduction->paye_credit_percentage, 2), "0"), ".") }}%</small>
                                        @endif
                                    </td>
                                    <td>{{$deduction->currency ? $deduction->currency->name : ""}}</td>
                                    <td>{{$deduction->description}}</td>
                                    <td>{{ $deduction->isShared() ? "Shared premium" : ($deduction->calculate_by === "percentage" ? "Percentage" : "Fixed Amount") }}</td>
                                    <td>{{ $deduction->isPercentage() ? ($deduction->calculateOn() === "basic" ? "Basic" : "Gross") : "" }}</td>
                                    <td>{{$deduction->amount}}</td>
                                    <td>{{$deduction->percentage}}</td>
                                    @php $isSystem = $deduction->isSystem(); @endphp
                                    <td>
                                        <span class="badge bg-{{$deduction->status == 1 ? "success" : "danger"}}">{{$deduction->status == 1 ? "Active" : "Inactive"}}</span>
                                        @if ($isSystem)
                                            <br><small class="text-muted" title="{{ __('Used by payroll - name, status and delete are locked') }}"><i class="fa fa-lock"></i> {{ __('System') }}</small>
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#"  wire:click.prevent="edit({{$deduction->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                @unless ($isSystem)
                                                    @if ($deduction->status == 1)
                                                        <li wire:key="deactivate-{{ $deduction->id }}"><a href="#" wire:click.prevent="toggleStatus({{ $deduction->id }})"><i class="fa fa-toggle-off color-warning"></i> {{ __('Deactivate') }}</a></li>
                                                    @else
                                                        <li wire:key="activate-{{ $deduction->id }}"><a href="#" wire:click.prevent="toggleStatus({{ $deduction->id }})"><i class="fa fa-toggle-on color-success"></i> {{ __('Activate') }}</a></li>
                                                    @endif
                                                @endunless
                                                @if ($isSystem)
                                                    <li class="disabled"><a href="#" onclick="return false;" title="{{ __('Core system deduction used by payroll') }}"><i class="fa fa-lock"></i> {{ __('Delete (locked)') }}</a></li>
                                                @else
                                                    <li><a href="#" data-toggle="modal" data-target="#deductionDeleteModal{{ $deduction->id }}" ><i class="fa fa-trash color-danger"></i> {{ __('Delete') }}</a></li>
                                                @endif
                                            </ul>
                                        </div>
                                        @include('deductions.delete')
                                </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                              </table>

                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.row -->

        </div>
        <!-- /.container-fluid -->
    </section>
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="deductionModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-70" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Deduction') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                     <div class="row">
                        <div class="col-md-6">
                             <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required />
                                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                         <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Currencies') }}</label>
                                <select wire:model.debounce.300ms="currency_id" class="form-control"  >
                                    <option value="">{{ __('Select Currency') }}</option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                    @endforeach
                                </select>
                                @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @if ($contribution_type !== 'shared')
                        <div wire:key="add-deduction-calculation">
                            <h5 class="underline mt-10">{{ __('Calculation') }}</h5>
                            @include('deductions.calculation-fields', ['fieldKey' => 'add'])
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Description') }}</label>
                              <textarea class="form-control" wire:model.debounce.300ms="description" placeholder="Enter Description" cols="30" rows="3"></textarea>
                                @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @include('deductions.shared-premium-fields', ['fieldKey' => 'add'])
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="deductionEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-70" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Deduction') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                     <div class="row">
                        <div class="col-md-6">
                             <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required @if($is_system) readonly title="{{ __('Core system deduction used by payroll - name cannot be changed') }}" @endif />
                                @if ($is_system)<small class="text-muted"><i class="fa fa-lock"></i> {{ __('System deduction: name and status are locked.') }}</small>@endif
                                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Currencies') }}</label>
                                <select wire:model.debounce.300ms="currency_id" class="form-control"  >
                                    <option value="">{{ __('Select Currency') }}</option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                    @endforeach
                                </select>
                                @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @if ($contribution_type !== 'shared')
                        <div wire:key="edit-deduction-calculation">
                            <h5 class="underline mt-10">{{ __('Calculation') }}</h5>
                            @include('deductions.calculation-fields', ['fieldKey' => 'edit'])
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Description') }}</label>
                              <textarea class="form-control" wire:model.debounce.300ms="description" placeholder="Enter Description" cols="30" rows="3"></textarea>
                                @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">{{ __('Status') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="status" class="form-control" required @if($is_system) disabled @endif>
                                    <option value="1">{{ __('Active') }}</option>
                                    <option value="0">{{ __('Inactive') }}</option>
                                </select>
                                @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @include('deductions.shared-premium-fields', ['fieldKey' => 'edit'])
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>



</div>

