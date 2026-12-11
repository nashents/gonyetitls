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
                                {{-- Expenses are pull-only when Sage is active — hide create/import. --}}
                                @unless ($this->sageEnabled)
                                <a href="" data-toggle="modal" data-target="#expenseModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Expense') }}</a>
                                <a href="" data-toggle="modal" data-target="#expenseImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                @endunless
                                {{-- Sage is active: pull non-inventory items in as expenses (each also linked to a product). --}}
                                @if ($this->sageEnabled)
                                <button wire:click="pullFromSage" wire:loading.attr="disabled" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-cloud-download"></i> {{ __('Pull from Sage') }}</button>
                                @endif
                                <a href="#" wire:click="exportExpensesExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click="exportExpensesCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click="exportExpensesPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                {{-- Backfill: create + link a non-inventory billable product for any expense missing one. --}}
                                <button wire:click="syncMissingProducts" wire:loading.attr="disabled" class="btn btn-default border-success btn-rounded btn-wide"><i class="fa fa-link"></i> {{ __('Sync expenses with missing products') }}</button>
                                {{-- Repair "core" expenses (Fuel - COGS, formerly Fuel Topup; Transporter Payment) that fuel/trip billing looks up by name - re-points a drifted account back to its correct default and restores it if deleted. --}}
                                <button wire:click="resolveDefaultExpenses" wire:loading.attr="disabled" class="btn btn-default border-warning btn-rounded btn-wide"><i class="fa fa-wrench"></i> {{ __('Resolve Default Expenses') }}</button>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search expenses...') }}">
                                </div>
                            </div>
                            <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Account Type') }}
                                    </th>
                                    <th class="th-sm">{{ __('Account') }}
                                    </th>
                                    <th class="th-sm">{{ __('Type') }}
                                    </th>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('MOP') }}
                                    </th>
                                    <th class="th-sm">{{ __('Currency') }}
                                    </th>
                                    <th class="th-sm">{{ __('Amount') }}
                                    </th>
                                    <th class="th-sm">{{ __('Tax') }}
                                    </th>
                                    <th class="th-sm">{{ __('Item Type') }}
                                    </th>
                                    <th class="th-sm">{{ __('Frequency') }}
                                    </th>
                                    <th class="th-sm">{{ __('Description') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if ($expenses->count()>0)
                                <tbody>
                                    @foreach ($expenses as $expense)
                                  <tr wire:key="{{ 'dca697-71-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($expense->id ?? '') }}">

                                    <td>
                                        @if ($expense->account)
                                        {{ucfirst($expense->account->account_type ? $expense->account->account_type->name : "")}}
                                        @endif
                                    </td>
                                    <td>{{ucfirst($expense->account ? $expense->account->name : "")}}</td>
                                    <td>{{ucfirst($expense->type)}}</td>
                                    <td>{{ucfirst($expense->name)}}
                                        <br>
                                        @if ($expense->product_id && $expense->product)
                                            <small class="badge bg-success" title="Linked to product {{ $expense->product->product_number }}">{{ __('Product synced') }}</small>
                                        @else
                                            <small class="badge bg-secondary">{{ __('Not synced to product') }}</small>
                                        @endif
                                        @if ($expense->billable ?? true)
                                            <br><small class="badge bg-success" title="{{ __('Trip expenses raise a supplier bill') }}"><i class="fa fa-file-text-o"></i> {{ __('Billable') }}</small>
                                        @else
                                            <br><small class="badge bg-secondary" title="{{ __('Trip cost only - no bill is created') }}"><i class="fa fa-ban"></i> {{ __('Non-billable') }}</small>
                                        @endif
                                        @unless ($expense->visible_on_trip_sheet ?? true)
                                            <br><small class="badge bg-warning" title="{{ __('Not shown on driver trip sheets') }}"><i class="fa fa-eye-slash"></i> {{ __('Hidden on trip sheet') }}</small>
                                        @endunless
                                        @if ($this->sageEnabled)
                                            @php $sageId = optional($expense->sageMapping)->external_id ?: optional(optional($expense->product)->sageMapping)->external_id; @endphp
                                            <br>
                                            @if ($sageId)
                                                <small class="badge bg-success" title="Sage item: {{ $sageId }}"><i class="fa fa-check"></i> {{ __('Sage synced') }}</small>
                                            @else
                                                <small class="badge bg-secondary">{{ __('Not synced to Sage') }}</small>
                                            @endif
                                        @endif
                                    </td>
                                    <td>{{$expense->payment_method ? $expense->payment_method->name : ""}}</td>
                                    <td>{{$expense->currency ? $expense->currency->name : ""}}</td>
                                    <td>
                                        @if ($expense->amount)
                                        {{$expense->currency ? $expense->currency->symbol : ""}}{{number_format($expense->amount,2)}}
                                        @endif
                                    </td>
                                    <td>{{$expense->tax ? $expense->tax->abbreviation : ""}}</td>
                                    <td>{{$expense->item_type}}</td>
                                    <td>{{$expense->frequency}}</td>
                                    <td>{{$expense->description}}</td>
                                    <td><span class="badge bg-{{$expense->status == 1 ? "success" : "danger"}}">{{$expense->status == 1 ? "Active" : "Inactive"}}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{ route('expenses.show', $expense->id) }}"  ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                @if ($expense->user_id != Null && !$expense->is_locked)
                                                @unless ($this->sageEnabled)
                                                <li><a href="#"  wire:click="edit({{$expense->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                @endunless
                                                @endif
                                                <li><a href="#" wire:click.prevent="toggleTripSheetVisibility({{$expense->id}})"><i class="fa fa-{{ ($expense->visible_on_trip_sheet ?? true) ? 'eye-slash' : 'eye' }} color-primary"></i> {{ ($expense->visible_on_trip_sheet ?? true) ? 'Hide on' : 'Show on' }} Trip Sheet</a></li>
                                                @unless ($expense->is_locked)
                                                <li><a href="#" wire:click.prevent="toggleBillable({{$expense->id}})"><i class="fa fa-{{ ($expense->billable ?? true) ? 'ban' : 'file-text-o' }} color-primary"></i> {{ __('Mark as') }} {{ ($expense->billable ?? true) ? 'Non-billable' : 'Billable' }}</a></li>
                                                @endunless
                                                @unless ($expense->is_locked)
                                                @unless ($this->sageEnabled)
                                                <li><a href="#" data-toggle="modal" data-target="#expenseDeleteModal{{ $expense->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                @endunless
                                                @endunless
                                               
                                            </ul>
                                        </div>
                                        @include('expenses.delete')
                                </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                              </table>
                              <nav class="text-center" style="float: right">
                                <ul class="pagination rounded-corners">
                                    @if (isset($expenses))
                                        {{ $expenses->links() }} 
                                    @endif 
                                </ul>
                            </nav>  

                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.row -->

        </div>
        <!-- /.container-fluid -->
    </section>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="expenseImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Expense(s)') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="importExpenses()" enctype="multipart/form-data">
                  
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Upload Expenses Excel File') }}<span class="required" style="color: red">*</span></label>
                        @include('includes.import-template-link', ['template' => 'Trip Expenses Import File.xlsx'])
                        <input type="file" class="form-control" wire:model.debounce.300ms="importFile" placeholder="{{ __('Upload Loading Points File') }}" required>
                        @error('importFile') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button  type="submit"  class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="expenseModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-plus"></i> {{ __('Add Expense') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Accounts') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="account_id" class="form-control" required>
                                <option value="">{{ __('Select Account') }}</option>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                                @endforeach
                               </select>
                               <small>  <a href="{{ route('accounts.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Expense Account') }}</a></small> <br> 
                                @error('account_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Type') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="type" class="form-control" required>
                                <option value="">{{ __('Select Expense Type') }}</option>
                                <option value="Direct">{{ __('Direct Expense') }}</option>
                                <option value="Indirect">{{ __('InDirect Expense') }}</option>
                               </select>
                                @error('type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                   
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
                                <label for="name">{{ __('Payment Methods') }}</label>
                               <select wire:model.debounce.300ms="payment_method_id" class="form-control">
                                <option value="">{{ __('Select Payment Method') }}</option>
                                @foreach ($payment_methods as $payment_method)
                                    <option value="{{ $payment_method->id }}">{{ $payment_method->name }}</option>
                                @endforeach
                               </select>
                               <small>  <a href="{{ route('payment_methods.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Payment Method') }}</a></small> <br> 
                               @error('payment_method_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                   
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Currency') }}</label>
                               <select wire:model.debounce.300ms="currency_id" class="form-control">
                                <option value="">{{ __('Select Currency') }}</option>
                                @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                @endforeach
                               </select>
                                @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Amount') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="amount" placeholder="{{ __('Enter Amount') }}" />
                                @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Tax') }}</label>
                               <select wire:model.debounce.300ms="tax_id" class="form-control">
                                <option value="">{{ __('Select Tax') }}</option>
                                @foreach ($taxes as $tax)
                                    <option value="{{ $tax->id }}">{{ $tax->abbreviation }}</option>
                                @endforeach
                               </select>
                               <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small>
                                @error('tax_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Frequency') }}</label>
                               <select wire:model.debounce.300ms="frequency" class="form-control">
                                <option value="">{{ __('Select Frequency') }}</option>
                                <option value="Once Off">{{ __('Once Off') }}</option>
                                <option value="Weekly">{{ __('Weekly') }}</option>
                                <option value="Monthly">{{ __('Monthly') }}</option>
                                <option value="Quarterly">{{ __('Quarterly') }}</option>
                                <option value="Yearly">{{ __('Yearly') }}</option>
                               </select>
                                @error('frequency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Description') }}</label>
                                    <textarea class="form-control" wire:model.debounce.300ms="description"  cols="30" rows="7"></textarea>
                                @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Trip Sheet') }}</label>
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" wire:model.defer="visible_on_trip_sheet" value="1"> {{ __('Visible on Trip Sheet') }}
                                    </label>
                                </div>
                                <small class="text-muted">Applies to every trip sheet. Uncheck to hide this expense from drivers' trip sheets (e.g. fuel).</small>
                            </div>
                            <div class="form-group">
                                <label>{{ __('Billing') }}</label>
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" wire:model.defer="billable" value="1"> {{ __('Billable') }}
                                    </label>
                                </div>
                                <small class="text-muted">Uncheck to keep this expense as a trip cost only - no bill is created at trip authorization or on the Trip Expenses tab (e.g. a share of fuel already billed by the truck's fuel order).</small>
                            </div>
                        </div>
                    </div>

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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="expenseEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-edit"></i> {{ __('Edit Expense') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Expense Accounts') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="account_id" class="form-control" required>
                                <option value="">{{ __('Select Account') }}</option>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                                @endforeach
                               </select>
                                @error('account_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Type') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="type" class="form-control" required>
                                <option value="">{{ __('Select Expense Type') }}</option>
                                <option value="Direct">{{ __('Direct Expense') }}</option>
                                <option value="Indirect">{{ __('InDirect Expense') }}</option>
                               </select>
                                @error('type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                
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
                                <label for="name">{{ __('Payment Methods') }}</label>
                               <select wire:model.debounce.300ms="payment_method_id" class="form-control">
                                <option value="">{{ __('Select Payment Method') }}</option>
                                @foreach ($payment_methods as $payment_method)
                                    <option value="{{ $payment_method->id }}">{{ $payment_method->name }}</option>
                                @endforeach
                               </select>
                               <small>  <a href="{{ route('payment_methods.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Payment Method') }}</a></small> <br> 
                               @error('payment_method_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Currency') }}</label>
                               <select wire:model.debounce.300ms="currency_id" class="form-control">
                                <option value="">{{ __('Select Currency') }}</option>
                                @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                @endforeach
                               </select>
                                @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Amount') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="amount" placeholder="{{ __('Enter Amount') }}" />
                                @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Frequency') }}</label>
                               <select wire:model.debounce.300ms="frequency" class="form-control">
                                <option value="">{{ __('Select Frequency') }}</option>
                                <option value="Once Off">{{ __('Once Off') }}</option>
                                <option value="Weekly">{{ __('Weekly') }}</option>
                                <option value="Monthly">{{ __('Monthly') }}</option>
                                <option value="Quarterly">{{ __('Quarterly') }}</option>
                                <option value="Yearly">{{ __('Yearly') }}</option>
                               </select>
                                @error('frequency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Tax') }}</label>
                               <select wire:model.debounce.300ms="tax_id" class="form-control">
                                <option value="">{{ __('Select Tax') }}</option>
                                @foreach ($taxes as $tax)
                                    <option value="{{ $tax->id }}">{{ $tax->abbreviation }}</option>
                                @endforeach
                               </select>
                               <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small>
                                @error('tax_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Status') }}</label>
                               <select wire:model.debounce.300ms="status" class="form-control">
                                <option value="">{{ __('Select Status') }}</option>
                                <option value="1">{{ __('Active') }}</option>
                                <option value="0">{{ __('InActive') }}</option>
                               </select>
                                @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Description') }}</label>
                                    <textarea class="form-control" wire:model.debounce.300ms="description"  cols="30" rows="7"></textarea>
                                @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Trip Sheet') }}</label>
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" wire:model.defer="visible_on_trip_sheet" value="1"> {{ __('Visible on Trip Sheet') }}
                                    </label>
                                </div>
                                <small class="text-muted">Applies to every trip sheet. Uncheck to hide this expense from drivers' trip sheets (e.g. fuel).</small>
                            </div>
                            @unless ($is_locked)
                            <div class="form-group">
                                <label>{{ __('Billing') }}</label>
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" wire:model.defer="billable" value="1"> {{ __('Billable') }}
                                    </label>
                                </div>
                                <small class="text-muted">Uncheck to keep this expense as a trip cost only - no bill is created at trip authorization or on the Trip Expenses tab (e.g. a share of fuel already billed by the truck's fuel order).</small>
                            </div>
                            @endunless
                        </div>
                    </div>  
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

