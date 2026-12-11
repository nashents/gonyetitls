<div>
    <div class="row mt-30">
        <x-loading/>

        <!-- /.col-md-3 -->

        <div class="col-md-10 col-md-offset-1">

            <ul class="nav nav-tabs nav-justified" role="tablist">
                <li role="presentation" class="active"><a href="#basic" aria-controls="basic" role="tab" data-toggle="tab"><strong>{{ __('Product Details') }}</strong> </a></li>
                <li role="presentation"><a href="#attributes" aria-controls="attributes" role="tab" data-toggle="tab">{{ __('Product Attributes') }}</a></li>
                <li role="presentation"><a href="#inventory" aria-controls="inventory" role="tab" data-toggle="tab">{{ __('Inventory') }}</a></li>

            </ul>
            <div class="tab-content bg-white p-15">
                <div role="tabpanel" class="tab-pane active" id="basic">
                    <table class="table table-striped">
                        <tbody class="text-center line-height-35 ">
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Product Number') }}</th>
                                <td class="w-20 line-height-35">{{$product->product_number}} </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Product Image') }}</th>
                                <td class="w-20 line-height-35"> <img src="{{asset('images/uploads/'.$product->filename)}}" alt="" style="height:25%; width:25%;"></td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Category') }}</th>
                                <td class="w-20 line-height-35">{{$product->category ? $product->category->name : ""}} {{$product->category_value ? $product->category_value->name : ""}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Department') }}</th>
                                <td class="w-20 line-height-35">{{ucfirst($product->department)}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Store / Warehouse') }}</th>
                                <td class="w-20 line-height-35">{{ $product->store ? $product->store->name : "-" }}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Brand') }}</th>
                                <td class="w-20 line-height-35">{{$product->brand ? $product->brand->name : ""}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Name') }}</th>
                                <td class="w-20 line-height-35">{{$product->name}}</td>
                            </tr>
                            @if ($product->model)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Model') }}</th>
                                <td class="w-20 line-height-35">{{$product->model}}</td>
                            </tr>
                            @endif
                             <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Usage & Tracking Rules') }}</th>
                                <td class="w-20 line-height-35"> 
                                    {{ __('Track this item after dispatch ?') }}  {{$product->is_trackable ? "Yes" : "No"}} <br>
                                    {{ __('Track individual units (serialization) ?') }}  {{$product->is_serialized  ? "Yes" : "No"}} <br>
                                    {{ __('Require fitment on a vehicle ?') }}  {{$product->requires_fitment  ? "Yes" : "No"}} <br>
                                    {{ __('Require position/slot when installing ?') }}  {{$product->requires_position  ? "Yes" : "No"}} <br>
                                    {{ __('Fitment Mode:') }}   {{$product->fitment_mode}}
                                </td>
                            </tr>
                            @if ($product->buy == True)
                            @php
                                $expense_account = App\Models\Account::find($product->expense_account_id);
                            @endphp
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Buying Price') }}</th>
                                <td class="w-20 line-height-35">{{$product->price}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Expense Account') }}</th>
                                <td class="w-20 line-height-35">{{$expense_account ? $expense_account->name : ""}}</td>
                            </tr>
                            @endif
                            @if ($product->sell == True)
                            @php
                                $income_account = App\Models\Account::find($product->account_id);
                            @endphp
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Selling Price') }}</th>
                                <td class="w-20 line-height-35">{{$product->sell_price}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Income Account') }}</th>
                                <td class="w-20 line-height-35">{{$income_account ? $income_account->name : ""}}</td>
                            </tr>
                            @endif
                            @php
                            $account = App\Models\Account::find($product->tax_id);
                            @endphp
                            @if (isset($account))
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Tax') }}</th>
                                <td class="w-20 line-height-35">{{$account->name}} ({{$account->rate ? $account->rate."%" : ""}})</td>
                            </tr>
                            @endif
                           
                            @if ($product->product_attributes->count()>0)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Attributes') }}</th>
                                    <td class="w-20 line-height-35">[
                                        @foreach ($product->product_attributes as $product_attribute)
                                             {{$product_attribute->attribute ? $product_attribute->attribute->name : ""}} - {{$product_attribute->attribute_value ? $product_attribute->attribute_value->name : ""}},
                                        @endforeach]
                                    </td>
                                </tr>
                            @endif
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Manufacturer') }}</th>
                                <td class="w-20 line-height-35">{{$product->manufacturer}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Specifications') }}</th>
                                <td class="w-20 line-height-35">{{$product->description}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Status') }}</th>
                                <td class="w-20 line-height-35"><span class="badge bg-{{$product->status == 1 ? "success" : "danger"}}">{{$product->status == 1 ? "Active" : "Inactive"}}</span></td>
                            </tr>

                        </tbody>
                    </table>
                  
                </div>
               
                <div role="tabpanel" class="tab-pane" id="attributes">
                    @livewire('products.product-attributes', ['id' => $product->id])
                </div>
                <div role="tabpanel" class="tab-pane" id="inventory">
                    @livewire('products.items', ['id' => $product->id,'department' => $product->department])
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="btn-group pull-right mt-10" >
                           <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                            {{-- <button type="submit" wire:click="store({{$inspection->id}})" class="btn bg-success btn-wide btn-rounded" > <i class="fa fa-save"></i>Save</button> --}}
                        </div>
                    </div>
                    </div>



                <!-- /.section-title -->
            </div>
        </div>
        <!-- /.col-md-9 -->
    </div>


</div>
