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
                                {{-- Products are pull-only when Sage is active — hide create/import. --}}
                                @unless ($this->sageEnabled)
                                @if ($department == "tyre")
                                <a href="{{route('tyre_products.create')}}" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Product') }}</a>
                                @elseif ($department == "inventory")
                                <a href="{{route('inventory_products.create')}}" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Product') }}</a>
                                @elseif ($department == "asset")
                                <a href="{{route('products.create')}}" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Product') }}</a>
                                @endif
                                  <a href="" data-toggle="modal" data-target="#importModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import Products (Pastel)') }}</a>
                                @endunless
                                @if ($this->sageEnabled)
                                <button wire:click="pullFromSage" wire:loading.attr="disabled" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-cloud-download"></i>{{ __('Pull from Sage') }}</button>
                                @endif
                                <a href="#" wire:click="exportProductsExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click="exportProductsCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click="exportProductsPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                <a href="#" wire:click="exportStockValuationExcel()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-line-chart"></i>{{ __('Stock Valution') }}</a>
                            </div>
                        </div>
                       
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search products...') }}">
                                </div>
                            </div>
                            <small style="color: green">
                                {{ __('Average Lead Time(ALT): is the days difference from purchase order submission to the supplier to the receiving of items in store.') }} <br>
                                {{ __('Total Value: is the average cost of the items in store across multiple currency converted to the base currency.') }}
                            </small>
                            @include('partials.dashboard-drilldown')
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Image') }}
                                    </th>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('Code') }}
                                    </th>
                                    <th class="th-sm">{{ __('ID/Part#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Item(s) in Inventory') }}
                                    </th>
                                    <th class="th-sm">{{ __('UOM') }}
                                    </th>
                                    <th class="th-sm">{{ __('Buy Price') }}
                                    </th>
                                    <th class="th-sm">{{ __('Sell Price') }}
                                    </th>
                                    <th class="th-sm">{{ __('Total Value') }}
                                    </th>
                                    <th class="th-sm">{{ __('ALT(Days)') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($products))
                                <tbody>
                                    @forelse ($products as $product)
                                  <tr>
                                    <td class="text-center">
                                        <img src="{{ asset('images/uploads/' . ($product->filename ?: 'noimage.png')) }}" alt="{{ $product->name }}" style="height:40px; width:40px; object-fit:cover; border-radius:4px;">
                                    </td>
                                    <td>
                                        {{$product->name}} {{$product->model}} {{$product->brand ? "(".$product->brand->name.")" : ""}}
                                        @if ($this->sageEnabled)
                                        <br>
                                        @php $sm = $product->sageMapping; @endphp
                                        <small class="badge bg-{{ $sm ? ($sm->sync_status === 'synced' ? 'success' : ($sm->sync_status === 'failed' ? 'danger' : ($sm->sync_status === 'requires_attention' ? 'warning' : 'secondary'))) : 'secondary' }}"
                                               title="{{ $sm->last_error ?? '' }}">{{ __('Sage:') }} {{ $sm ? ucwords(str_replace('_',' ', $sm->sync_status)) : 'Not synced' }}</small>
                                        @endif
                                        <small>
                                            <br>
                                            <strong>{{ __('Min Stock Level') }}</strong> {{number_format($product->min ? $product->min : 0)}}
                                            <br>
                                            <strong>{{ __('Max Stock Level') }}</strong> {{number_format($product->max ? $product->max : 0)}}
                                        </small>
                                    </td>
                                    <td>{{$product->product_number}}</td>
                                    <td>{{$product->identification_number}}</td>
                                    <td style="white-space:nowrap;">
                                        @php
                                            // On hand = what is physically in stores (pending dispatches only
                                            // take stock down once approved). On hold = qty on dispatches still
                                            // waiting for approval. Available = what can still be dispatched.
                                            if ($department == "tyre") {
                                                $onHand = (float) ($product->tyres_in_stock ?? 0);
                                                $onHold = (float) ($product->tyres_on_hold ?? 0);
                                            } elseif (in_array($department, ['inventory', 'asset'])) {
                                                $rows = $department == "inventory" ? $product->inventories : $product->assets;
                                                $onHand = (float) $rows->sum('balance');
                                                $onHold = (float) $rows->sum(fn ($r) => min((float) $r->balance, (float) $r->reserved_qty));
                                            } else {
                                                $onHand = $onHold = 0;
                                            }
                                            $fmtQty = fn ($v) => rtrim(rtrim(number_format($v, 2), '0'), '.');
                                        @endphp
                                        @if (in_array($department, ['tyre', 'inventory', 'asset']))
                                            <span title="{{ __('Physically in stores') }}">{{ __('On hand:') }} <strong>{{ $fmtQty($onHand) }}</strong></span>
                                            @if ($onHold > 0)
                                                <br><span class="badge bg-warning" title="{{ __('On dispatches still waiting for approval. Still in stores, but already promised.') }}">{{ __('On hold:') }} {{ $fmtQty($onHold) }} (pending dispatches)</span>
                                                <br><span title="{{ __('On hand minus on hold: what can still be dispatched') }}">{{ __('Available:') }} <strong>{{ $fmtQty(max(0, $onHand - $onHold)) }}</strong></span>
                                            @endif
                                        @endif
                                    </td>
                                    <td>{{$product->unit_of_measure}}</td>
                                    <td>
                                        @if ($product->price)
                                            {{ $base_currency->name }} {{ $base_currency->symbol }}{{ number_format($product->price, 2) }}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($product->sell_price)
                                            {{ $base_currency->name }} {{ $base_currency->symbol }}{{ number_format($product->sell_price, 2) }}
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $totalValue = $this->calculateTotalValue($product->id);
                                        @endphp

                                        @if ($totalValue)
                                            {{ $base_currency->name }} {{ $base_currency->symbol }}{{ number_format($totalValue, 2) }}
                                        @else
                                            {{ $base_currency->name }} {{ $base_currency->symbol }}0.00
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $days = $this->calculateAvgLeadTime($product->id);
                                        @endphp
                                         {{$days ? $days: ""}}
                                    </td>
                                   
                                    <td><span class="badge bg-{{$product->status == 1 ? "success" : "danger"}}">{{$product->status == 1 ? "Active" : "Inactive"}}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{route('products.show',$product->id )}}"  ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                @unless ($this->sageEnabled)
                                                @if ($department == "tyre")
                                                <li><a href="{{route('tyre_products.edit',$product->id )}}"  ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                @elseif ($department == "inventory")
                                                <li><a href="{{route('inventory_products.edit',$product->id )}}"  ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                @elseif ($department == "asset")
                                                <li><a href="{{route('products.edit',$product->id )}}"  ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                @endif

                                                <li><a href="#" data-toggle="modal" data-target="#productDeleteModal{{ $product->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                @endunless
                                            </ul>
                                        </div>
                                        @include('products.delete')
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="12">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Products Found ....') }}
                                        </div>
                                       
                                    </td>
                                  </tr>  
                                    @endforelse
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                              </table>
                             {{ $products->links() }} 

                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.row -->

        </div>
        <!-- /.container-fluid -->
    </section>



      <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="importModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Product(s)') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="importProducts()" method="POST" enctype="multipart/form-data">
                  
                <div class="modal-body">
                   <div class="form-group">
                        <label for="name">{{ __('Upload Products Excel File') }}<span class="required" style="color: red">*</span></label>
                        @include('includes.import-template-link', ['template' => 'Products Import File.xlsx'])
                        <input type="file" class="form-control" wire:model.debounce.300ms="importFile"placeholder="{{ __('Upload Products File') }}" required>
                        @error('importFile') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button  type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>


</div>

