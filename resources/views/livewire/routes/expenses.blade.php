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
                                <a href="#" data-toggle="modal" data-target="#expenseModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i> {{ __('Expense') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search expenses...') }}">
                                </div>
                            </div>
                            <table id="expensesTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Expense') }}
                                    </th>
                                    <th class="th-sm">{{ __('Category') }}
                                    </th>
                                    <th class="th-sm">{{ __('MOP') }}
                                    </th>
                                    <th class="th-sm">{{ __('Vendor') }}
                                    </th>
                                    <th class="th-sm">{{ __('Currency') }}
                                    </th>
                                    <th class="th-sm">{{ __('Amount') }}
                                    </th>
                                    <th class="th-sm">{{ __('Rate') }}
                                    </th>
                                    <th class="th-sm" title="{{ __('Amount converted to base currency') }}">{{ __('Amount (') }}{{ $baseCurrencyName }})
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($route_expenses))
                                <tbody>
                                    @forelse ($route_expenses as $route_expense)
                                  <tr wire:key="{{ 'ab9a44-44-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($route_expense->id ?? '') }}">
                                    <td>{{$route_expense->expense ? $route_expense->expense->name : ""}} @if ($route_expense->source == 'fuel') <span class="badge bg-info" title="Auto-generated from the route's fuel fields">{{ __('Auto') }}</span> @endif</td>
                                    <td>{{$route_expense->category}}</td>
                                    <td>{{$route_expense->payment_method ? $route_expense->payment_method->name : ""}}</td>
                                    <td>{{$route_expense->vendor ? $route_expense->vendor->name : ""}}</td>
                                    <td>{{$route_expense->currency ? $route_expense->currency->name : ""}}</td>
                                    <td>{{number_format($route_expense->amount ? $route_expense->amount : 0,2)}}</td>
                                    <td>{{ (float) $route_expense->exchange_rate > 0 ? rtrim(rtrim(number_format((float) $route_expense->exchange_rate, 6), '0'), '.') : '' }}</td>
                                    <td>
                                        @if (!is_null($route_expense->base_amount))
                                            {{ number_format($route_expense->base_amount, 2) }}
                                        @else
                                            <span class="text-danger" title="{{ __('Foreign currency with no conversion rate. Edit to add one.') }}">{{ __('No rate') }}</span>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-{{$route_expense->status == 1 ? "success" : "danger"}}">{{$route_expense->status == 1 ? "Active" : "Inactive"}}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        @if ($route_expense->source == 'fuel')
                                            <small class="text-muted">{{ __('Edit via Route') }}</small>
                                        @else
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#"  wire:click="edit({{$route_expense->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#"  wire:click="removeExpense({{$route_expense->id}})" ><i class="fa fa-trash color-danger"></i> {{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @endif

                                </td>
                                  </tr>
                                  @empty
                                        <tr>
                                            <td colspan="10">
                                                <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                    {{ __('No Expenses Found ....') }}
                                                </div>
                                               
                                            </td>
                                          </tr>
                                        @endforelse
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                              </table>
                                 <nav class="text-center" style="float: right">
                                    <ul class="pagination rounded-corners">
                                        @if (isset($route_expenses))
                                            {{ $route_expenses->links() }} 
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

    <div data-backdrop="static" data-keyboard="false" class="modal fade" id="expenseDeleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-danger">
            <div class="modal-body">
               <center> <strong>{{ __('Are you sure you want to delete this Route Expense?') }}</strong> </center> 
            </div>
            <form wire:submit.prevent="delete()">
            <div class="modal-footer no-border">
                <div class="btn-group" role="group">
                    <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                    <button type="submit" class="btn bg-black btn-wide btn-rounded" ><i class="fa fa-trash"></i>{{ __('Delete') }}</button>
                </div>
                <!-- /.btn-group -->
            </div>
        </form>
        </div>
    </div>
</div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="expenseModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog  mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Expense') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="from">{{ __('Expenses') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="expense_id.0" class="form-control" required >
                                        <option value="">{{ __('Select Expense') }}</option>
                                        @foreach ($expenses as $expense)
                                                <option value="{{ $expense->id }}">{{ $expense->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('expense_id.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="from">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="category.0" class="form-control" required >
                                        <option value="">{{ __('Select Category') }}</option>
                                        <option value="Customer">{{ __('Customer') }}</option>
                                        <option value="Self">{{ __('Self') }}</option>
                                        <option value="Transporter">{{ __('Transporter') }}</option>
                                    </select>
                                    @error('category.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="payment_method_id">{{ __('Payment Methods') }}</label>
                                    <select wire:model.debounce.300ms="payment_method_id.0" class="form-control">
                                        <option value="">{{ __('Select Payment Method') }}</option>
                                        @foreach ($payment_methods as $payment_method)
                                        <option value="{{ $payment_method->id }}">{{ $payment_method->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('payment_method_id.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="from">{{ __('Currencies') }}</label>
                                    <select wire:model.debounce.300ms="currency_id.0" class="form-control">
                                        <option value="">{{ __('Select Currency') }}</option>
                                        @foreach ($currencies as $currency)
                                                <option value="{{ $currency->id }}">{{ $currency->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('currency_id.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Amount') }}</label>
                                    <input type="number" min="1" class="form-control" wire:model.debounce.300ms="amount.0" placeholder="{{ __('Enter expense mmount for the route') }}"/>
                                    @error('amount.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>{{ __('Vendor') }}</label>
                                    <select wire:model.debounce.300ms="vendor_id.0" class="form-control">
                                        <option value="">{{ __('Select Vendor') }}</option>
                                        @foreach ($vendors as $vendor)
                                            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('vendor_id.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        @if ($this->isForeign(is_array($currency_id) ? ($currency_id[0] ?? null) : null))
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Conversion Rate to') }} {{ $baseCurrencyName }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate.0" placeholder="1 {{ optional($currencies->firstWhere('id', is_array($currency_id) ? ($currency_id[0] ?? null) : null))->name }} = ? {{ $baseCurrencyName }}"/>
                                    @error('exchange_rate.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        @endif
                
                        @foreach ($inputs as $key => $value)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="from">{{ __('Expenses') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="expense_id.{{$value}}" class="form-control" required >
                                            <option value="">{{ __('Select Expense') }}</option>
                                            @foreach ($expenses as $expense)
                                                    <option value="{{ $expense->id }}">{{ $expense->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('expense_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="from">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="category.{{$value}}" class="form-control" required >
                                            <option value="">{{ __('Select Category') }}</option>
                                            <option value="Customer">{{ __('Customer') }}</option>
                                            <option value="Self">{{ __('Self') }}</option>
                                            <option value="Transporter">{{ __('Transporter') }}</option>
                                        </select>
                                        @error('category.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="payment_method_id">{{ __('Payment Methods') }}</label>
                                    <select wire:model.debounce.300ms="payment_method_id.{{$value}}" class="form-control">
                                        <option value="">{{ __('Select Payment Method') }}</option>
                                        @foreach ($payment_methods as $payment_method)
                                        <option value="{{ $payment_method->id }}">{{ $payment_method->name }}</option>
                                        @endforeach
                                    </select>
                                        @error('payment_method_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="from">{{ __('Currencies') }}</label>
                                        <select wire:model.debounce.300ms="currency_id.{{$value}}" class="form-control">
                                            <option value="">{{ __('Select Currency') }}</option>
                                            @foreach ($currencies as $currency)
                                                    <option value="{{ $currency->id }}">{{ $currency->name}}</option>
                                            @endforeach
                                        </select>
                                        @error('currency_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="name">{{ __('Amount') }}</label>
                                        <input type="number" min="1" class="form-control" wire:model.debounce.300ms="amount.{{$value}}" placeholder="{{ __('Enter expense mmount for the route') }}"/>
                                        @error('amount.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                 <div class="col-md-1" style="margin-top:27px;" >
                                    <button class="btn btn-danger btn-rounded btn-sm" wire:click.prevent="remove({{ $key }})">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-11">
                                    <div class="form-group">
                                        <label>{{ __('Vendor') }}</label>
                                        <select wire:model.debounce.300ms="vendor_id.{{$value}}" class="form-control">
                                            <option value="">{{ __('Select Vendor') }}</option>
                                            @foreach ($vendors as $vendor)
                                                <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('vendor_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            @if ($this->isForeign(is_array($currency_id) ? ($currency_id[$value] ?? null) : null))
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Conversion Rate to') }} {{ $baseCurrencyName }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate.{{$value}}" placeholder="1 {{ optional($currencies->firstWhere('id', is_array($currency_id) ? ($currency_id[$value] ?? null) : null))->name }} = ? {{ $baseCurrencyName }}"/>
                                        @error('exchange_rate.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group text-end mt-10" style="float: right">
                                    <button class="btn btn-success btn-rounded btn-sm" wire:click.prevent="add({{ $i }})">
                                        <i class="fa fa-plus"></i> {{ __('Expense') }}
                                    </button>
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
        <div class="modal-dialog  mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Expense') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
           <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="from">{{ __('Expenses') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="expense_id" class="form-control" required >
                                    <option value="">{{ __('Select Expense') }}</option>
                                    @foreach ($expenses as $expense)
                                            <option value="{{ $expense->id }}">{{ $expense->name }}</option>
                                    @endforeach
                                </select>
                                @error('expense_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="from">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="category" class="form-control" required >
                                    <option value="">{{ __('Select Category') }}</option>
                                    <option value="Customer">{{ __('Customer') }}</option>
                                    <option value="Self">{{ __('Self') }}</option>
                                    <option value="Transporter">{{ __('Transporter') }}</option>
                                </select>
                                @error('category') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="from">{{ __('Currencies') }}</label>
                                <select wire:model.debounce.300ms="currency_id" class="form-control">
                                    <option value="">{{ __('Select Currency') }}</option>
                                    @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}">{{ $currency->name}}</option>
                                    @endforeach
                                </select>
                                @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Amount') }}</label>
                                <input type="number" min="1" class="form-control" wire:model.debounce.300ms="amount" placeholder="{{ __('Enter expense mmount for the route') }}"/>
                                @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                         <div class="col-md-4">
                            <div class="form-group">
                                <label for="from">{{ __('Status') }}</label>
                                <select wire:model.debounce.300ms="status" class="form-control">
                                    <option value="">{{ __('Select Option') }}</option>
                                    <option value="1">{{ __('Active') }}</option>
                                    <option value="0">{{ __('InActive') }}</option>
                                </select>
                                @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @if ($this->isForeign($currency_id))
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __('Conversion Rate to') }} {{ $baseCurrencyName }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate" placeholder="1 {{ optional($currencies->firstWhere('id', $currency_id))->name }} = ? {{ $baseCurrencyName }}"/>
                                @error('exchange_rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Payment Method') }}</label>
                                <select wire:model.debounce.300ms="payment_method_id" class="form-control">
                                    <option value="">{{ __('Select Payment Method') }}</option>
                                    @foreach ($payment_methods as $payment_method)
                                        <option value="{{ $payment_method->id }}">{{ $payment_method->name }}</option>
                                    @endforeach
                                </select>
                                @error('payment_method_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Vendor') }}</label>
                                <select wire:model.debounce.300ms="vendor_id" class="form-control">
                                    <option value="">{{ __('Select Vendor') }}</option>
                                    @foreach ($vendors as $vendor)
                                        <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                    @endforeach
                                </select>
                                @error('vendor_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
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

