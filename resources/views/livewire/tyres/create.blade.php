<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('Add Tyre(s) to Inventory') }}</h5>
                            </div>
                        </div>
                        <div class="panel-body">
                        <form wire:submit.prevent="store()" >
                             <div class="form-group">
                                    <label for="country">{{ __('Goods Received Vouchers') }} <span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="selectedGoodsReceived" class="form-control" required>
                                        <option value="">{{ __('Select GRV') }}</option>
                                        @foreach ($goods_receiveds as $goods_received)
                                         <option value="{{$goods_received->id}}">{{ __('GRV#:') }} {{$goods_received->goods_received_number}} Receiveing Date: {{$goods_received->date}} ReceivedBy: {{$goods_received->employee ? $goods_received->employee->name : ""}} {{$goods_received->employee ? $goods_received->employee->surname : ""}} Vendor: {{$goods_received->vendor ? $goods_received->vendor->name : ""}} {{$goods_received->delivery_number ? "Delivery#: ".$goods_received->delivery_number : ""}} {{$goods_received->delivery_date ? "Delivery Date: ".$goods_received->delivery_date : ""}} {{$goods_received->driver_name ? "Driver Name: ".$goods_received->driver_name : ""}} </option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('goods_receiveds.tyres') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Goods Received Voucher') }}</a></small><a href="#" wire:click.prevent="refresh('goods_receiveds')" class="float-end"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    @error('selectedGoodsReceived') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            <div class="row">
                                           <div class="col-md-4">
                                        <label for="exampleInputEmail13">{{ __('Select source of items') }}<span class="required" style="color: red">*</span></label>
                                            <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="source" value="Purchase"  class="line-style"  />
                                                <label for="one" class="radio-label">{{ __('Purchase Order') }}</label>
                                                <input type="radio" wire:model.debounce.300ms="source" value="Transfer"  class="line-style"  />
                                                <label for="one" class="radio-label">{{ __('Store Transfer Order') }}</label>
                                            </div>   
                                            <div class="form-group">
                                            @if ($source == "Purchase")
                                                <label for="country">{{ __('Purchase Orders') }}</label>
                                                <select wire:model.debounce.300ms="selectedPurchase" class="form-control" >
                                                    <option value="">{{ __('Select Purchase Order') }}</option>
                                                    @foreach ($purchases as $purchase)
                                                    @if ($purchase->inventories && $purchase->inventories->count() > 0)
                                                        <option value="{{$purchase->id}}" style="color: orange">{{$purchase->purchase_number}} | {{ $purchase->date }} | {{$purchase->vendor ? $purchase->vendor->name : ""}} | {{ $purchase->currency ? $purchase->currency->name : "" }} {{ $purchase->currency ? $purchase->currency->symbol : "" }}{{number_format($purchase->total,2)}}</option>
                                                    @else
                                                        <option value="{{$purchase->id}}">{{$purchase->purchase_number}} | {{ $purchase->date }} | {{$purchase->vendor ? $purchase->vendor->name : ""}} | {{ $purchase->currency ? $purchase->currency->name : "" }} {{ $purchase->currency ? $purchase->currency->symbol : "" }}{{number_format($purchase->total,2)}}</option>
                                                    @endif
                                                
                                                    @endforeach
                                                </select>
                                                <small>  <a href="{{ route('tyre_purchases.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Purchase Order') }}</a></small><a href="#" wire:click.prevent="refresh('tyre_purchases')" style="float: right" class="float-end"><i class="fa fa-refresh" aria-hidden="true"></i></a> 
                                                <br>
                                                <small style="color: green">{{ __('NB: All fully / partially received purchase orders will appear in orange') }}</small>
                                                @error('selectedPurchase') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            @elseif($source == "Transfer")
                                                <label for="country">{{ __('Transfer Orders') }}</label>
                                                <select wire:model.debounce.300ms="selectedTransfer" class="form-control" >
                                                    <option value="">{{ __('Select Transfer Order') }}</option>
                                                    @foreach ($transfers as $transfer)
                                                    @php

                                                        $from_store = App\Models\Store::find($transfer->from);
                                                        $to_store = App\Models\Store::find($transfer->to);

                                                    @endphp
                                                    @if ($transfer->inventories && $transfer->inventories->count() > 0)
                                                        <option value="{{$transfer->id}}" style="color: orange">{{$transfer->purchase_number}} | {{ $purchase->date }} | {{$purchase->vendor ? $purchase->vendor->name : ""}} | {{ $purchase->currency ? $purchase->currency->name : "" }} {{ $purchase->currency ? $purchase->currency->symbol : "" }}{{number_format($purchase->total,2)}}</option>
                                                    @else
                                                        <option value="{{$transfer->id}}">{{$transfer->transfer_number}} {{ $transfer->date }} From {{$from_store?->name}} To {{$to_store?->name}} </option>
                                                    @endif
                                                
                                                    @endforeach
                                                </select>
                                                <small>  <a href="{{ route('inventory_purchases.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Purchase Order') }}</a></small> 
                                                <br>
                                                <small style="color: green">{{ __('NB: All fully / partially received purchase orders will appear in orange') }}</small>
                                                @error('selectedPurchase') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            @endif
                                    </div>
                                        </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="country">{{ __('Vendors') }}</label>
                                        <select wire:model.debounce.300ms="vendor_id" class="form-control">
                                            <option value="">{{ __('Select Vendor') }}</option>
                                            @foreach ($vendors as $vendor)
                                            <option value="{{$vendor->id}}">{{$vendor->name}}</option>
                                            @endforeach
                                        </select>
                                        @error('vendor_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="name">{{ __('Currencies') }} <span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="selectedCurrency" class="form-control" required>
                                            <option value="">{{ __('Select Currency') }}</option>
                                        @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                        @endforeach
                                        </select>
                                        @error('selectedCurrency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                    @if (!is_null($selectedCurrency))
                                    @if (Auth::user()->employee->company)
                                        @if ($selectedCurrency != Auth::user()->employee->company->currency_id)
                                        <div class="form-group">
                                            <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate"  placeholder="Exchange Rate {{$selected_currency ? "From ".$selected_currency->name : ""}} {{Auth::user()->employee->company->currency ? "To ".Auth::user()->employee->company->currency->name : ""}}" required>
                                            @error('exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small style="color: green">{{$selected_currency ? " 1 ".$selected_currency->name." is how much in" : ""}} {{Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->name." ?" : ""}}</small>
                                            <small>{{$exchange_amount ? "The converted amount is: ".$exchange_amount : ""}}</small>
                                        </div> 
                                        @endif
                                    @endif
                                    @endif
                                </div> 
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="Product">{{ __('Expense Category') }}</label>
                                        <select wire:model.debounce.300ms="selectedAccount" class="form-control" {{$selectedPurchase ? "disabled" : ""}}>
                                            <option value="">{{ __('Select Category') }}</option>
                                            @foreach ($expense_accounts as $account)
                                                <option value="{{$account->id}}">{{$account->name}}</option>
                                            @endforeach
                                        </select>
                                        {{-- <small>  <a href="{{ route('accounts.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> New Category</a></small>  --}}
                                        @error('selectedAccount') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>
                         
                          
                           <div class="mt-30" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                            <div class="row">
                                    <div class="col-md-6">
                                        @if ($source == "Transfer" && $selectedTransfer)
                                            <div class="form-group">
                                                <label for="country">{{ __('Product(s)') }}<span class="required" style="color: red">*</span></label>
                                                <select wire:model.debounce.300ms="selectedTransferItem.0" class="form-control" required>
                                                    <option value="">{{ __('Select Product') }}</option>
                                                    @foreach ($transfer_items as $transfer_item)
                                                        <option value="{{$transfer_item->id}}"> 
                                                            @if ($transfer_item->product)
                                                                {{$transfer_item->product ? $transfer_item->product->name : ""}} {{$transfer_item->product->brand ? $transfer_item->product->brand->name : ""}} {{$transfer_item->product ? $transfer_item->product->identification_number : ""}}        
                                                            @endif
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('selectedTransferItem.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        @elseif ($source == "Purchase" && $selectedPurchase)
                                            <div class="form-group">
                                                <label for="country">{{ __('Product(s) - from this Purchase Order') }}<span class="required" style="color: red">*</span></label>
                                                <select wire:model.debounce.300ms="selectedPurchaseProduct.0" class="form-control" required>
                                                    <option value="">{{ __('Select Product') }}</option>
                                                    @foreach ($purchase_products as $purchase_product)
                                                        <option value="{{$purchase_product->id}}">{{$purchase_product->product ? $purchase_product->product->product_number : ""}} - {{$purchase_product->product ? $purchase_product->product->name : ""}} {{$purchase_product->product && $purchase_product->product->identification_number ? "(".$purchase_product->product->identification_number.")" : ""}}</option>
                                                    @endforeach
                                                </select>
                                                @error('selectedPurchaseProduct.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        @else
                                            <div class="form-group">
                                                <label for="country">{{ __('Product(s)') }}<span class="required" style="color: red">*</span></label>
                                                <div class="mb-10">
                                                    <input type="checkbox" wire:model.debounce.300ms="all_products"   class="line-style" />
                                                        <label for="one" class="radio-label">{{ __('Show all products') }}</label>
                                                    @error('all_products') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                                <select wire:model.debounce.300ms="selectedProduct.0" class="form-control" required>
                                                    <option value="">{{ __('Select Product') }}</option>
                                                    @foreach ($products as $product)
                                                        <option value="{{$product->id}}" @if($product->department !== $department) disabled title="You can't use this product in {{ $department }} - it's a {{ $product->department }} product." @endif> {{ $product->product_number }} - {{ $product->name }} {{ $product->identification_number ? "(".$product->identification_number.")" : "" }} @if($product->department !== $department)&mdash; {{ ucfirst($product->department) }} product, not usable here @endif</option>
                                                    @endforeach
                                                </select>
                                                 <small><a href="{{ route('inventory_products.create') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Product') }}</a></small><a href="#" wire:click.prevent="refresh('products')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>  
                                                @error('selectedProduct.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                           
                                        @endif
                                       
                                    </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="purchase_date">{{ __('Description') }}</label>
                                        <textarea  class="form-control" wire:model.debounce.300ms="item_description.0" cols="30" rows="2" disabled></textarea>
                                        @error('item_description.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="width">{{ __('Type') }}</label>
                                      <select class="form-control" wire:model.debounce.300ms="type.0" >
                                        <option value="">{{ __('Select Type') }}</option>
                                        <option value="Diff">{{ __('Diff') }}</option>
                                        <option value="Multipurpose">{{ __('Multipurpose') }}</option>
                                        <option value="Steer">{{ __('Steer') }}</option>
                                      </select>
                                        @error('type.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                               
                              

                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="width">{{ __('Width') }}<i>{{ __('(mL)') }}</i> /</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="width.0"   />
                                        @error('width.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small style="color: green">205 / 65 R 15 </small>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="aspect_ratio">{{ __('A/Ratio (R)') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="aspect_ratio.0"  required />
                                        @error('aspect_ratio.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="diameter">{{ __('Diameter/Rim') }}<i>{{ __('(in)') }}</i><span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="diameter.0"   required />
                                        @error('diameter.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="width">{{ __('Tread Depth') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="thread_depth.0"  placeholder="{{ __('Tyre Tread Depth') }}" />
                                        @error('thread_depth.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="width">{{ __('Tyre Pressure(PSI)') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="pressure_psi.0"  placeholder="{{ __('Standard (PSI)') }}" />
                                        @error('pressure_psi.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="aspect_ratio">{{ __('Lifespan in (Kms)') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="life_span.0" placeholder="{{ __('Tyre life span in kilometers') }}" />
                                        @error('life_span.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name">{{ __('Serial#') }}</label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="serial_number.0" placeholder="{{ __('Serial# / UniqueID') }}"/>
                                        @error('serial_number.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                    </div>
                                    <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="name">{{ __('Qty') }} <span class="required" style="color: red">*</span></label>
                                                <input type="number" step="any" min="1" class="form-control" wire:model.debounce.300ms="qty.0" {{ filled($serial_number[0] ?? null) ? 'disabled' : '' }} required/>
                                                @error('qty.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                   
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="name">{{ __('Rate') }}</label>
                                            <input type="number" step="any" min="1" class="form-control" wire:model.debounce.300ms="amount.0"  />
                                            @error('amount.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="subheading">{{ __('Taxes') }}</label>
                                            <select wire:model.debounce.300ms="selectedTax.0"  class="form-control">
                                                 <option value="">{{ __('Select Tax') }}</option>
                                                    @foreach ($tax_accounts as $tax)
                                                       <option value="{{$tax->id}}">{{$tax->abbreviation}}</option> 
                                                    @endforeach
                                                </select>
                                                <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small> 
                                            @error('selectedTax.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>   
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="name">{{ __('Additional Cost') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="cost.0"/>
                                                @error('cost.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                            </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="store">{{ __('Store') }}</label>
                                            <select wire:model.debounce.300ms="selectedStore.0" class="form-control" {{$source == "Transfer" ? "disabled" : ""}}>
                                                <option value="">{{ __('Default') }}</option>
                                                @foreach ($stores as $store)
                                                <option value="{{$store->id}}">{{$store->name}}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('stores.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Store') }}</a></small><a href="#" wire:click.prevent="refresh('stores')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            @error('selectedStore.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                            </div>
                    
                            </div>
                            <br>
                           

                            @foreach ($inputs as $key => $value)
                            <div wire:key="row-{{ $value }}" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                            <div class="row">
                            <div class="col-md-6">
                                    @if ($source == "Transfer" && $selectedTransfer)
                                            <div class="form-group">
                                            <label for="country">{{ __('Product(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="selectedTransferItem.{{$value}}" class="form-control" required>
                                                <option value="">{{ __('Select Product') }}</option>
                                                @foreach ($transfer_items as $transfer_item)
                                                    @if ($transfer_item->product)
                                                        {{$transfer_item->product ? $transfer_item->product->name : ""}} {{$transfer_item->product->brand ? $transfer_item->product->brand->name : ""}} {{$transfer_item->product ? $transfer_item->product->identification_number : ""}}        
                                                    @endif
                                                @endforeach
                                            </select>
                                            @error('selectedTransferItem.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($source == "Purchase" && $selectedPurchase)
                                        <div class="form-group">
                                            <label for="country">{{ __('Product(s) - from this Purchase Order') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="selectedPurchaseProduct.{{$value}}" class="form-control" required>
                                                <option value="">{{ __('Select Product') }}</option>
                                                @foreach ($purchase_products as $purchase_product)
                                                    <option value="{{$purchase_product->id}}">{{$purchase_product->product ? $purchase_product->product->product_number : ""}} - {{$purchase_product->product ? $purchase_product->product->name : ""}} {{$purchase_product->product && $purchase_product->product->identification_number ? "(".$purchase_product->product->identification_number.")" : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('selectedPurchaseProduct.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @else
                                        <div class="form-group">
                                            <label for="country">{{ __('Product(s)') }}<span class="required" style="color: red">*</span></label>
                                            <div class="mb-10">
                                                <input type="checkbox" wire:model.debounce.300ms="all_products"   class="line-style" />
                                                    <label for="one" class="radio-label">{{ __('Show all products') }}</label>
                                                @error('all_products') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                            <select wire:model.debounce.300ms="selectedProduct.{{$value}}" class="form-control" required>
                                                <option value="">{{ __('Select Product') }}</option>
                                                @foreach ($products as $product)
                                                    <option value="{{$product->id}}" @if($product->department !== $department) disabled title="You can't use this product in {{ $department }} - it's a {{ $product->department }} product." @endif>{{ $product->product_number }} - {{ $product->name }} {{ $product->identification_number ? "(".$product->identification_number.")" : "" }} @if($product->department !== $department)&mdash; {{ ucfirst($product->department) }} product, not usable here @endif</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('inventory_products.create') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Product') }}</a></small><a href="#" wire:click.prevent="refresh('products')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>  
                                            @error('selectedProduct.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @endif
                                    
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="purchase_date">{{ __('Description') }}</label>
                                        <textarea  class="form-control" wire:model.debounce.300ms="item_description.{{$value}}" cols="30" rows="2" disabled></textarea>
                                        @error('item_description.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="width">{{ __('Type') }}</label>
                                      <select class="form-control" wire:model.debounce.300ms="type.{{$value}}" >
                                        <option value="">{{ __('Select Type') }}</option>
                                        <option value="Diff">{{ __('Diff') }}</option>
                                        <option value="Multipurpose">{{ __('Multipurpose') }}</option>
                                        <option value="Steer">{{ __('Steer') }}</option>
                                        <option value="Supersingle">{{ __('Supersingle') }}</option>
                                      </select>
                                        @error('type.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                              
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="width">{{ __('Width') }}<i>{{ __('(mL)') }}</i> /</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="width.{{$value}}" placeholder="{{ __('Enter Tyre Width') }}" />
                                        @error('width.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="aspect_ratio">{{ __('Aspect Ratio (R)') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="aspect_ratio.{{$value}}"  placeholder="{{ __('Enter Tyre Aspect Ratio') }}" required/>
                                        @error('aspect_ratio.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="diameter">{{ __('Diameter/Rim') }}<i>{{ __('(in)') }}</i><span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="diameter.{{$value}}"  placeholder="{{ __('Enter Tyre Diameter') }}" required/>
                                        @error('diameter.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="width">{{ __('Tread Depth') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="thread_depth.{{ $value }}"  placeholder="{{ __('Tyre Tread Depth') }}" />
                                        @error('thread_depth.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="width">{{ __('Tyre Pressure(PSI)') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="pressure_psi.{{ $value }}"  placeholder="{{ __('Standard (PSI)') }}" />
                                        @error('pressure_psi.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="aspect_ratio">{{ __('Lifespan in (Kms)') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="life_span.{{ $value }}" placeholder="{{ __('Tyre life span in KMs') }}" />
                                        @error('life_span.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                               
                               
                                <!-- /.col-md-6 -->
                            </div>
                           
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name">{{ __('Serial#') }}</label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="serial_number.{{$value}}" placeholder="{{ __('Serial#/UniqueID') }}"/>
                                        @error('serial_number.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                               <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="name">{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" min="1" class="form-control" wire:model.debounce.300ms="qty.{{$value}}" {{ filled($serial_number[$value] ?? null) ? 'disabled' : '' }} required/>
                                        @error('qty.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                    
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name">{{ __('Rate') }}</label>
                                        <input type="number" step="any" min="1" class="form-control" wire:model.debounce.300ms="amount.{{$value}}"/>
                                        @error('amount.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="subheading">{{ __('Taxes') }}</label>
                                            <select wire:model.debounce.300ms="selectedTax.{{$value}}"  class="form-control">
                                                 <option value="">{{ __('Select Tax') }}</option>
                                                    @foreach ($tax_accounts as $tax)
                                                       <option value="{{$tax->id}}">{{$tax->abbreviation}}</option> 
                                                    @endforeach
                                                </select>
                                                <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small> 
                                            @error('selectedTax.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>  
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="name">{{ __('Additional Cost') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="cost.{{$value}}"/>
                                                @error('cost.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                            </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="store">{{ __('Store') }}</label>
                                            <select wire:model.debounce.300ms="selectedStore.{{$value}}" class="form-control" {{$source == "Transfer" ? "disabled" : ""}}>
                                                <option value="">{{ __('Default') }}</option>
                                                @foreach ($stores as $store)
                                                <option value="{{$store->id}}">{{$store->name}}</option>
                                                @endforeach
                                            </select>
                                            @error('selectedStore.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                        </div>
                                    </div>
                            </div>
                             </div>
                             <br>
                            @endforeach
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i> {{ __('Tyre(s)') }}</button>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="purchase_date">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                        <input type="date" class="form-control" wire:model.debounce.300ms="purchase_date" placeholder="{{ __('Purchase Date') }}" required>
                                        @error('purchase_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="condition">{{ __('Conditions') }}</label>
                                        <select wire:model.debounce.300ms="condition" class="form-control" >
                                            <option value="">{{ __('Select Condition') }}</option>
                                            <option value="New">{{ __('New') }}</option>
                                            <option value="Refurbished">{{ __('Refurbished') }}</option>
                                            <option value="Second Hand">{{ __('Second Hand') }}</option>
                                        </select>
                                        @error('condition') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                               
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="condition">{{ __('Purchase Types') }}</label>
                                        <select wire:model.debounce.300ms="purchase_type" class="form-control" >
                                            <option value="">{{ __('Select Purchase Type') }}</option>
                                            <option value="Owned">{{ __('Owned') }}</option>
                                            <option value="Rented">{{ __('Rented') }}</option>
                                            <option value="Leased">{{ __('Leased') }}</option>
                                        </select>
                                        @error('purchase_type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="purchase_date">{{ __('Warranty Expiry Date') }}</label>
                                        <input type="date" class="form-control" wire:model.debounce.300ms="warranty_exp_date" placeholder="{{ __('Warranty Expiry Date') }}">
                                        @error('warranty_exp_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="purchase_date">{{ __('Useful Life') }}</label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="life" placeholder="{{ __('Useful Life') }}">
                                        @error('life') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                               
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="condition">{{ __('Depriciation Types') }}</label>
                                        <select wire:model.debounce.300ms="depreciation_type" class="form-control" >
                                            <option value="">{{ __('Select Depriciation Type') }}</option>
                                            <option value="Declining Balance">{{ __('Declining Balance') }}</option>
                                            <option value="Double Declining Balance">{{ __('Double Declining Balance') }}</option>
                                            <option value="Straight line">{{ __('Straight line') }}</option>
                                            <option value="Sum of the years digit">{{ __('Sum of the years digit') }}</option>
                                        </select>
                                        @error('depreciation_type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="residual_value">{{ __('Residual Value') }}</label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="residual_value" placeholder="{{ __('Enter Product Residual Value') }}">
                                        @error('residual_value') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="description">{{ __('Description') }}</label>
                                        <textarea wire:model.debounce.300ms="description" class="form-control" cols="30" rows="5"></textarea>
                                        @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-md-12">
                                    <div class="btn-group pull-right mt-10" >
                                    <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                                        <button type="submit" class="btn bg-success btn-wide btn-rounded" > <i class="fa fa-save"></i>{{ __('Create') }}</button>
                                    </div>
                                </div>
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




</div>
