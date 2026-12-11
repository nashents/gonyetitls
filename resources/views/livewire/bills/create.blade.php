<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 ">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('New Bill') }}</h5>
                            </div>
                        </div>
                        <div class="panel-body">
                        <form wire:submit.prevent="store()" >
                        <div class="modal-body">
                            
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name">{{ __('Bill#') }}<span class="required" style="color: red">*</span></label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="bill_number" placeholder="{{ __('Enter Bill Number') }}" required >
                                        @error('bill_number') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group" >
                                        <label for="name">{{ __('Bill For?') }}</label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model="bill_for" value="Asset" name="optradio" >{{ __('Asset') }}
                                          </label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model="bill_for" value="Driver" name="optradio" >{{ __('Driver') }}
                                          </label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model="bill_for" value="Horse" name="optradio" >{{ __('Horse') }}
                                          </label>
                                          <label class="radio-inline">
                                            <input type="radio" wire:model="bill_for" value="Trailer" name="optradio">{{ __('Trailer') }}
                                          </label>
                                          <label class="radio-inline">
                                            <input type="radio" wire:model="bill_for" value="Transporter" name="optradio">{{ __('Transporter') }}
                                          </label>
                                          <label class="radio-inline">
                                            <input type="radio" wire:model="bill_for" value="Vehicle" name="optradio">{{ __('Vehicle') }}
                                          </label>
                                    </div>
                                    @if ($bill_for == "Transporter")  
                                            <div class="form-group">
                                                <label for="country">{{ __('Transporter(s)') }}<span class="required" style="color: red">*</span></label>
                                                <select wire:model.debounce.300ms="transporter_id" class="form-control" required>
                                                        <option value="">{{ __('Select Transporter') }}</option>
                                                    @foreach ($transporters as $transporter)
                                                        <option value="{{$transporter->id}}">{{$transporter->name}} </option> 
                                                    @endforeach
                                                </select>
                                                @error('transporter_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                    @elseif ($bill_for == "Vehicle")  
                                        <div class="form-group">
                                            <label for="country">{{ __('Vehicle(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="vehicle_id" class="form-control" required>
                                                    <option value="">{{ __('Select Vehicle') }}</option>
                                                @foreach ($vehicles as $vehicle)
                                                <option value="{{$vehicle->id}}"> {{ $vehicle->identifier_label }} {{$vehicle->vehicle_make ? $vehicle->vehicle_make->name : ""}} {{$vehicle->vehicle_model ? $vehicle->vehicle_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('vehicle_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($bill_for == "Asset")  
                                        <div class="form-group">
                                            <label for="country">{{ __('Asset(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="asset_id" class="form-control" required>
                                                    <option value="">{{ __('Select Asset') }}</option>
                                                @foreach ($assets as $asset)
                                                <option value="{{$asset->id}}"> {{$asset->product->brand ? $asset->product->brand->name : ""}} {{$asset->product ? $asset->product->name : ""}} {{$asset->product ? $asset->product->identification_number : ""}} {{$asset->serial_number ? "SN: ".$asset->serial_number : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('asset_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($bill_for == "Horse")  
                                    <div class="form-group">
                                        <label for="country">{{ __('Horse(s)') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="horse_id" class="form-control" required>
                                                <option value="">{{ __('Select Horse') }}</option>
                                            @foreach ($horses as $horse)
                                            <option value="{{$horse->id}}"> {{ $horse->identifier_label }} {{$horse->horse_make ? $horse->horse_make->name : ""}} {{$horse->horse_model ? $horse->horse_model->name : ""}}</option>
                                            @endforeach
                                        </select>
                                        @error('horse_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                    @elseif ($bill_for == "Driver")  
                                    <div class="form-group">
                                        <label for="country">{{ __('Driver(s)') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="driver_id" class="form-control" required>
                                                <option value="">{{ __('Select Driver') }}</option>
                                            @foreach ($drivers as $driver)
                                                <option value="{{$driver->id}}">{{$driver->employee ? $driver->employee->name : ""}} {{$driver->employee ? $driver->employee->surname : ""}}</option> 
                                            @endforeach
                                        </select>
                                        @error('driver_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                    @elseif ($bill_for == "Trailer")  
                                        <div class="form-group">
                                            <label for="country">{{ __('Trailer(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="trailer_id" class="form-control" required>
                                                    <option value="">{{ __('Select Trailer') }}</option>
                                                @foreach ($trailers as $trailer)
                                                    <option value="{{$trailer->id}}">{{ $trailer->identifier_label }}</option> 
                                                @endforeach
                                            </select>
                                            @error('trailer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @endif
                                    
                                </div>
                                <div class="col-md-3">
                                    @if (isset($bill_for))
                                    <div class="form-group">
                                        <label for="country">{{ __('Vendor(s)') }}</label>
                                        <select wire:model.debounce.300ms="selectedVendor" class="form-control">
                                            <option value="">{{ __('Select Vendor') }}</option>
                                            @foreach ($vendors as $vendor)
                                                <option value="{{$vendor->id}}">{{$vendor->name}} </option> 
                                            @endforeach
                                        </select>
                                        @error('selectedVendor') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        <small> <a href="{{ route('vendors.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vendor') }}</a></small> 
                                    </div>
                                    @else
                                    <div class="form-group">
                                        <label for="country">{{ __('Vendor(s)') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="selectedVendor" class="form-control" required>
                                            <option value="">{{ __('Select Vendor') }}</option>
                                            @foreach ($vendors as $vendor)
                                                <option value="{{$vendor->id}}">{{$vendor->name}} </option> 
                                            @endforeach
                                        </select>
                                        @error('selectedVendor') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        <small> <a href="{{ route('vendors.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vendor') }}</a></small> 
                                    </div> 
                                    @endif
                                   
                                </div>
                           
                             
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="country">{{ __('Currencies') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="selectedCurrency" class="form-control" required>
                                           <option value="">{{ __('Select Currency') }}</option>
                                         @foreach ($currencies as $currency)
                                         <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>                                      
                                         @endforeach
                                      
                                       </select>
                                        @error('selectedCurrency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        <small>  <a href="{{ route('currencies.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Currency') }}</a></small> 
                                    </div>
                                     @if (!is_null($selectedCurrency))
                                        @if ($company)
                                            @if ($selectedCurrency != $company->currency_id)
                                            <div class="form-group">
                                                <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate"  placeholder="Exchange Rate {{$selected_currency ? "From ".$selected_currency->name : ""}} {{$company->currency ? "To ".$company->currency->name : ""}}" required>
                                                @error('exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small style="color: green">{{$selected_currency ? " 1 ".$selected_currency->name." is how much in" : ""}} {{$company->currency ? $company->currency->name." ?" : ""}}</small>
                                                <small>{{$exchange_amount ? "The converted amount is: ".$exchange_amount : ""}}</small> <br>
                                            </div> 
                                            @endif
                                        @endif
                                    @endif
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name">{{ __('Bill Date') }}<span class="required" style="color: red">*</span></label>
                                        <input type="date" class="form-control" wire:change="billDate()" wire:model.debounce.300ms="bill_date" placeholder="{{ __('Enter Bill Date') }}" required >
                                        @error('bill_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name">{{ __('Due Date') }}</label>
                                        <input type="date" class="form-control" wire:model.debounce.300ms="due_date" placeholder="{{ __('Enter Due Date') }}"  >
                                        @error('due_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="invoice_number">{{ __('Invoice#') }}</label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="invoice_number" placeholder="{{ __('Vendor Invoice#') }}" >
                                        @error('invoice_number') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="subheading">{{ __('Notes') }}</label>
                                        <textarea class="form-control" wire:model.debounce.300ms="notes" cols="30" rows="3"></textarea>
                                        @error('notes') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                    </div>
                              
                            </div>
                          
                     
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="country">{{ __('Items') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="selectedProduct.0" class="form-control" required>
                                            <option value="">{{ __('Select Item') }}</option>
                                                @foreach ($products as $product)
                                                    <option value="{{$product->id}}">
                                                        <strong>{{$product->name}}</strong> {{$product->description ? "| ".$product->description : ""}}
                                                    </option> 
                                                @endforeach
                                            </select>
                                            <small><a href="#" wire:click="showItem({{0}})"><i class="fa fa-plus-square-o"></i> {{ __('New Product / Service') }}</a></small> 
                                        @error('selectedProduct.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="subheading">{{ __('Expense Accounts') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="selectedAccount.0" class="form-control" required>
                                                <option value="">{{ __('Select Expense Account') }}</option>
                                                @foreach ($expense_accounts->groupBy('account_type.name') as $typeName => $accounts)
                                                    <optgroup label="{{ $typeName }}">
                                                        @foreach ($accounts as $account)
                                                            <option value="{{ $account->id }}">{{ $account->name }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                        @error('selectedAccount.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name">{{ __('Description') }}</label>
                                       <textarea wire:model.debounce.300ms="description.0" class="form-control" cols="30" rows="1" placeholder="Enter Description"></textarea>
                                        @error('description.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="name">{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="1" class="form-control" wire:model.debounce.300ms="qty.0"  required />
                                        @error('qty.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="name">{{ __('Price') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="amount.0" required />
                                        @error('amount.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="subheading">{{ __('Taxes') }}</label>
                                        <select wire:model.debounce.300ms="selectedTax.0"  class="form-control">
                                             <option value="">{{ __('Select Tax Category') }}</option>
                                                @foreach ($tax_accounts as $tax)
                                                   <option value="{{$tax->id}}">{{$tax->abbreviation}}</option> 
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small> 
                                        @error('selectedTax.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>      
                               
                            </div>
                            @foreach ($inputs as $key => $value)
                                <div class="row"> 
                                    <div class="col-md-2">
                                        <div class="form-group">
                                             <label for="country">{{ __('Items') }}<span class="required" style="color: red">*</span></label>
                                                <select wire:model.debounce.300ms="selectedProduct.{{ $value }}" class="form-control" required>
                                                    <option value="">{{ __('Select Item') }}</option>
                                                    @foreach ($products as $product)
                                                    <option value="{{$product->id}}">
                                                        <strong>{{$product->name}}</strong> {{$product->description ? "| ".$product->description : ""}}
                                                    </option>
                                                    @endforeach
                                                </select>
                                                <small><a href="#" wire:click="showItem({{$value}})"><i class="fa fa-plus-square-o"></i> {{ __('New Product / Service') }}</a></small> 
                                            @error('selectedProduct.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                        </div> 
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                 <label for="subheading">{{ __('Expense Accounts') }}<span class="required" style="color: red">*</span></label>
                                                <select wire:model.debounce.300ms="selectedAccount.{{$value}}" class="form-control" required>
                                                    <option value="">{{ __('Select Expense Account') }}</option>
                                                    @foreach ($expense_accounts->groupBy('account_type.name') as $typeName => $accounts)
                                                        <optgroup label="{{ $typeName }}">
                                                            @foreach ($accounts as $account)
                                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endforeach
                                                </select>
                                                @error('selectedAccount.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="name">{{ __('Description') }}</label>
                                               <textarea wire:model.debounce.300ms="description.{{ $value }}" class="form-control" cols="30" rows="1" placeholder="Enter Description"></textarea>
                                                @error('description.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label for="name">{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                                <input type="number" step="any" min="1" class="form-control" wire:model.debounce.300ms="qty.{{ $value }}" placeholder="" required />
                                                @error('qty.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label for="name">{{ __('Price') }}<span class="required" style="color: red">*</span></label>
                                                <input type="number" step="any" min="1" class="form-control" wire:model.debounce.300ms="amount.{{ $value }}" placeholder="" required />
                                                @error('amount.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                      
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="subheading">{{ __('Taxes') }}</label>
                                                <select wire:model.debounce.300ms="selectedTax.{{$value}}"  class="form-control">
                                                     <option value="">{{ __('Select Tax Category') }}</option>
                                                        @foreach ($tax_accounts as $tax)
                                                           <option value="{{$tax->id}}">{{$tax->abbreviation}}</option> 
                                                        @endforeach
                                                    </select>
                                                    <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small> 
                                                @error('selectedTax.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>      

                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for=""></label>
                                            <button class="btn btn-danger btn-rounded btn-xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button class="btn btn-success btn-rounded btn-xs" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i>{{ __('Item') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="btn-group" role="group">
                                <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                                <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                            </div>
                            <!-- /.btn-group -->
                        </div>
                    </form>
                        </div>
                    </div>
                </div>
                <!-- /.col-md-6 -->


            </div>

        </div>
        <!-- /.container-fluid -->
    </section>


    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="product_serviceModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog  mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('New Product / Service') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="storeItem()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="comment">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="item_name" placeholder="{{ __('Enter Item Name') }}" required>
                                @error('item_name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="comment">{{ __('Description') }}</label>
                            <textarea class="form-control" wire:model.debounce.300ms="item_description" cols="30" rows="4"></textarea>
                                @error('item_description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-10">
                                <label for=""></label>
                                <input type="checkbox" wire:model.debounce.300ms="sell"   class="line-style" />
                                <label for="one" class="radio-label">{{ __('Sell this?') }}</label>
                                @error('sell') <span class="text-danger error">{{ $message }}</span>@enderror
                                <br>
                                <small>{{ __('Allow this product or service to be added to Invoices.') }}</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-10">
                                <input type="checkbox" wire:model.debounce.300ms="buy"   class="line-style" disabled/>
                                <label for="one" class="radio-label">{{ __('Buy this?') }}</label>
                                @error('buy') <span class="text-danger error">{{ $message }}</span>@enderror
                                <br>
                                <small>{{ __('Allow this product or service to be added to Bills.') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @if (!is_null($sell) && $sell == True)
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="subheading">{{ __('Income Accounts') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="income_account_id" class="form-control" required>
                                    <option value="">{{ __('Select Income Account') }}</option>
                                        @foreach ($income_accounts as $account)
                                        <option value="{{$account->id}}">{{$account->name}} </option> 
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('accounts.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Income Account') }}</a></small> 
                                @error('income_account_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="name">{{ __('Selling Price') }}</label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="sell_price" placeholder="{{ __('Enter Selling Price') }}">
                                @error('sell_price') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        @else
                        <div class="col-md-6">

                        </div>
                        @endif
                              
                        @if (!is_null($buy) && $buy == True)
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="subheading">{{ __('Expense Category') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="expense_account_id" class="form-control" required>
                                    <option value="">{{ __('Select Category') }}</option>
                                        @foreach ($expense_accounts->groupBy('account_type.name') as $typeName => $accounts)
                                            <optgroup label="{{ $typeName }}">
                                                @foreach ($accounts as $account)
                                                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('accounts.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Expense Account') }}</a></small> 
                                @error('expense_account_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="name">{{ __('Buying Price') }}</label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="buy_price" placeholder="{{ __('Enter Buying Price') }}">
                                @error('buy_price') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        @endif
                       
                       
                    </div>
                    <div class="form-group">
                        <label for="subheading">{{ __('Sales Tax') }}</label>
                        <select wire:model.debounce.300ms="tax_id" class="form-control">
                             <option value="">{{ __('Select Tax Category') }}</option>
                                @foreach ($tax_accounts as $tax)
                                <option value="{{$tax->id}}">{{$tax->abbreviation}}</option> 
                                @endforeach
                            </select>
                            <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small> 
                        @error('tax_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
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


</div>
