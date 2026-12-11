<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('Edit Product') }}</h5>
                            </div>
                        </div>
                        <div class="panel-body">
                        <form wire:submit.prevent="update()" >
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="country">{{ __('Class') }}<span class="required" style="color: red">*</span></label>
                                       <select wire:model.debounce.300ms="department" class="form-control" required>
                                           <option value="">{{ __('Select Department') }}</option>
                                           <option value="asset">{{ __('Assets') }}</option>
                                           <option value="inventory">{{ __('Inventory') }}</option>
                                           <option value="tyre">{{ __('Tyres') }}</option>
                                       </select>
                                        @error('department') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="country">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                       <select wire:model.debounce.300ms="selectedCategory" class="form-control" required>
                                           <option value="">{{ __('Select Category') }}</option>
                                         @foreach ($categories as $category)
                                            <option value="{{$category->id}}">{{$category->name}}</option>
                                         @endforeach
                                       </select>
                                       <small>  <a href="#" data-toggle="modal" data-target="#categoryModal" ><i class="fa fa-plus-square-o"></i> {{ __('New Category') }}</a></small><a href="#" wire:click.prevent="refresh('categories')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>  
                                        @error('selectedCategory') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="country">{{ __('Sub Categories') }}</label>
                                       <select wire:model.debounce.300ms="selectedCategoryValue" class="form-control">
                                           <option value="">{{ __('Select Sub Category') }}</option>
                                         @foreach ($category_values as $value)
                                            <option value="{{$value->id}}">{{$value->name}}</option>
                                         @endforeach
                                       </select>
                                       <small><a href="#" data-toggle="modal" data-target="#categoryValueModal" ><i class="fa fa-plus-square-o"></i> {{ __('New Sub Category') }}</a></small><a href="#" wire:click.prevent="refresh('subcategories')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>  
                                        @error('selectedCategoryValue') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="brand">{{ __('Brands') }}</label>
                                       <select wire:model.debounce.300ms="brand_id" class="form-control">
                                           <option value="">{{ __('Select Brand') }}</option>
                                         @foreach ($brands as $brand)
                                            <option value="{{$brand->id}}">{{$brand->name}}</option>
                                         @endforeach
                                       </select>
                                       <small><a href="#" data-toggle="modal" data-target="#brandModal" ><i class="fa fa-plus-square-o"></i> {{ __('New Brand') }}</a></small><a href="#" wire:click.prevent="refresh('brands')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        @error('brand_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                            </div>
                             <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Product Name, Model etc') }}" required>
                                        @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        @if ($duplicateProductId && $duplicateProductEditRoute)
                                            <br>
                                            <a href="{{ route($duplicateProductEditRoute, $duplicateProductId) }}" target="_blank">
                                                <i class="fa fa-edit"></i> {{ __('Edit that product instead') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="subheading">{{ __('Type') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="type" class="form-control" required>
                                            <option value="">{{ __('Select Type') }}</option>
                                            <option value="Inventory">{{ __('Inventory Item') }}</option>
                                            <option value="Non Inventory">{{ __('Non Inventory Item') }}</option>
                                        </select>
                                        @error('type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name">{{ __('Identification#') }}</label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="identification_number" placeholder="{{ __('Product ID# eg Model#/Part#') }}" >
                                        @error('identification_number') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                 <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name">{{ __('Unit Of Measure') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.debounce.300ms="unit_of_measure" required>
                                            <option value="">{{ __('Select Unit Of Measure') }}</option>
                                            @foreach ($units_of_measure as $uom)
                                                <option value="{{$uom->name}}">{{$uom->name}} ({{$uom->abbreviation}})</option>
                                            @endforeach
                                        </select>
                                        @error('unit_of_measure') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="name">{{ __('Min Qty') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="min" placeholder="{{ __('Min Inventory Level') }}" >
                                        @error('min') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="name">{{ __('Max Qty') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="max" placeholder="{{ __('Max Inventory Level') }}" >
                                        @error('max') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                             <h6 class="underline mt-20 mb-20"><strong>{{ __('Usage & Tracking Rules') }}</strong></h6>
                                <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-10">
                                        <input type="checkbox" wire:model.debounce.300ms="is_trackable"   class="line-style"  />
                                        <label for="one" class="radio-label">{{ __('Track this item after dispatch') }}</label>
                                        @error('is_trackable') <span class="text-danger error">{{ $message }}</span>@enderror <br>
                                        <small style="color: green">{{ __('Keep lifecycle history of this item across store and vehicle usage') }}</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-10">
                                        <input type="checkbox" wire:model.debounce.300ms="is_serialized"   class="line-style"  />
                                        <label for="one" class="radio-label">{{ __('Track individual units (serialization)') }}</label>
                                        @error('is_serialized') <span class="text-danger error">{{ $message }}</span>@enderror <br>
                                         <small style="color: green">{{ __('Each unit is tracked separately using serial numbers') }}</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-10">
                                        <input type="checkbox" wire:model.debounce.300ms="requires_fitment"   class="line-style"  />
                                        <label for="one" class="radio-label">{{ __('Require fitment on a vehicle') }} </label>
                                        @error('requires_position') <span class="text-danger error">{{ $message }}</span>@enderror <br>
                                        <small style="color: green">{{ __('This item must be linked to a workshop ticket and a vehicle') }}</small>
                                    </div>
                                </div>
                             
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-10">
                                        <input type="checkbox" wire:model.debounce.300ms="requires_position"   class="line-style"  />
                                        <label for="one" class="radio-label">{{ __('Require position/slot when installing') }} </label>
                                        @error('requires_position') <span class="text-danger error">{{ $message }}</span>@enderror <br>
                                        <small style="color: green">{{ __('User must select where the item is fitted on the vehicle') }}</small>
                                    </div>
                                </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('Fitment Mode') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.debounce.300ms="fitment_mode" required>
                                            <option value="">{{ __('Select Fitment Mode') }}</option>
                                            <option value="single_unit">{{ __('Single Unit') }}</option>
                                            <option value="quantity_split">{{ __('Quantity Split') }}</option>
                                            <option value="bulk_issue">{{ __('Bulk Issue') }}</option>
                                        </select>
                                        @error('fitment_mode') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                              <h6 class="underline mt-20 mb-20"><strong>{{ __('Billing Information') }}</strong></h6>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-10">
                                        <input type="checkbox" wire:model.debounce.300ms="buy"   class="line-style" />
                                        <label for="one" class="radio-label">{{ __('Buy this?') }}</label>
                                        @error('buy') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-10">
                                        <label for=""></label>
                                        <input type="checkbox" wire:model.debounce.300ms="sell"   class="line-style"/>
                                        <label for="one" class="radio-label">{{ __('Sell this?') }}</label>
                                        @error('sell') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">
                              
                                @if (!is_null($buy) && $buy == True)
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="subheading">{{ __('Expense Accounts') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="expense_account_id" class="form-control" required>
                                            <option value="">{{ __('Select Expense Account') }}</option>
                                                @foreach ($expense_accounts as $account)
                                                <option value="{{$account->id}}">{{$account->name}} </option> 
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('accounts.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Expense Account') }}</a></small><a href="#" wire:click.prevent="refresh('expense_accounts')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>  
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
                                              <small><a href="{{ route('accounts.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Income Account') }}</a></small><a href="#" wire:click.prevent="refresh('income_accounts')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>  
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
                                @endif
                               
                            </div>
                           
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="store_id"><a href="{{route('stores.index')}}" style="color:blue" target="_blank">{{ __('Default Store') }}</a></label>
                               <select wire:model.debounce.300ms="store_id" class="form-control">
                                   <option value="">{{ __('Default store') }}</option>
                                 @foreach ($stores as $store)
                                    <option value="{{$store->id}}">{{$store->name}}</option>
                                 @endforeach
                               </select>
                               <small class="text-muted">{{ __('Leave blank to use the default store.') }}</small>
                                @error('store_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        @include('livewire.products.partials.stores-multi')
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="subheading">{{ __('Tax Categories') }}</label>
                                <select wire:model.debounce.300ms="selectedTax" class="form-control">
                                    <option value="">{{ __('Select Tax') }}</option>
                                        @foreach ($tax_accounts as $tax)
                                         <option value="{{$tax->id}}">{{$tax->abbreviation}}</option>  
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('accounts.tax') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small><a href="#" wire:click.prevent="refresh('taxes')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>  
                                @error('selectedTax') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="manufacturer">{{ __('Manufacturer') }}</label>
                              <input type="text" class="form-control" placeholder="{{ __('Enter Product Manufacturer') }}" wire:model.debounce.300ms="manufacturer">
                                @error('manufacturer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                            </div>
                    </div>

                            <div class="row">
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="footer">{{ __('Additional Notes') }}</label>
                                       <textarea class="form-control" wire:model.debounce.300ms="description" cols="30" rows="3" ></textarea>
                                        @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="image">{{ __('Product Image') }}</label>
                                            <small>{{ __('Selected Image:') }} <img src="{{asset('images/uploads/'.$previous_image)}}" alt="" style="width: 25%; height:25%;"></small>
                                            <br>
                                            <br>
                                          <input type="file" class="form-control" wire:model.debounce.300ms="image" placeholder="{{ __('Enter Product Image') }}">
                                            @error('image') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="brand">{{ __('Status') }}</label>
                                               <select wire:model.debounce.300ms="status" class="form-control">
                                                   <option value="">{{ __('Select Option') }}</option>
                                                   <option value="1">{{ __('Active') }}</option>
                                                   <option value="0">{{ __('InActive') }}</option>
                                               </select>
                                                @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                            </div>
               
                           
                        </div>
                        <div class="modal-footer">
                            <div class="btn-group" role="group">
                                <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                                <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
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


    
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="brandModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Brand') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="storeBrand()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="selectedCategory" class="form-control" required>
                                        <option value="">{{ __('Select Category') }}</option>
                                        @foreach ($categories as $category)
                                            <option value="{{$category->id}}">{{$category->name}}</option>
                                        @endforeach
                                </select>
                                <small><a href="#" data-toggle="modal" data-target="#categoryModal" ><i class="fa fa-plus-square-o"></i> {{ __('New Category') }}</a></small> 
                                @error('selectedCategory') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Sub Categories') }}</label>
                                <select wire:model.debounce.300ms="selectedCategoryValue" class="form-control" >
                                    <option value="">{{ __('Select Sub Category') }}</option>
                                    @if (!is_null($selectedCategory))
                                    @foreach ($category_values as $value)
                                    <option value="{{$value->id}}">{{$value->name}}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <small><a href="#" data-toggle="modal" data-target="#categoryValueModal" ><i class="fa fa-plus-square-o"></i> {{ __('New Sub Category') }}</a></small> 
                                @error('selectedCategoryValue') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="brand_name" placeholder="{{ __('Enter Brand Name') }}" required />
                                @error('brand_name') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="categoryValueModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Sub Category') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="storeSubCategory()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="selectedCategory" class="form-control" required>
                                    <option value="">{{ __('Select Category') }}</option>
                                    @foreach ($categories as $category)
                                    <option value="{{$category->id}}">{{$category->name}}</option>
                                    @endforeach
                                </select>
                                <small>  <a href="#" data-toggle="modal" data-target="#categoryModal" ><i class="fa fa-plus-square-o"></i> {{ __('New Category') }}</a></small> 
                                @error('selectedCategory') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Sub Category') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="sub_category_name" placeholder="{{ __('Enter Sub-category') }}" required>
                                @error('sub_category_name') <span class="error" style="color:red">{{ $message }}</span> @enderror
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


    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="categoryModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Category') }}  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="storeCategory()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Category') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="category_name" required>
                        @error('category_name') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
