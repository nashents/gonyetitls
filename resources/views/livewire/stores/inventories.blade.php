<div>
    <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
        <thead>
            <th class="th-sm">{{ __('Product') }}
            </th>
            <th class="th-sm">{{ __('Qty') }}
            </th>
            <th class="th-sm">{{ __('Capacity & Bal') }}
            </th>
            <th class="th-sm">{{ __('Date') }}
            </th>
            <th class="th-sm">{{ __('Ccy') }}
            </th>
            <th class="th-sm">{{ __('Rate') }}
            </th>
            <th class="th-sm">{{ __('Tax') }}
            </th>
            <th class="th-sm">{{ __('Cost') }}
            </th>
            <th class="th-sm">{{ __('Total') }}
            </th>
            <th class="th-sm">{{ __('Status') }}
            </th>
            <th class="th-sm">{{ __('Action') }}
            </th>
          </tr>
        </thead>
        @if (isset($inventories))
        <tbody>
            @forelse ($inventories as $inventory)
          <tr>
            <td>{{$inventory->product->brand ? $inventory->product->brand->name : ""}} {{$inventory->product ? $inventory->product->name : ""}}</td>
            <td>{{$inventory->qty}}</td>
            <td>
                @if ($inventory->weight)
                    <strong>{{ __('Capacity:') }} </strong> {{$inventory->weight}}
                @endif
                @if ($inventory->balance)
                    <strong>{{ __('Bal:') }} </strong> {{$inventory->balance ? $inventory->balance : ""}}  {{$inventory->measurement ? $inventory->measurement : $inventory->product->unit_of_measure}}
                @endif
                    
            </td>
            <td>
                @if ($inventory->purchase_date)
                    {{Carbon\Carbon::parse($inventory->purchase_date)->format('Y-m-d')}}        
                @endif
            </td>
            <td>{{$inventory->currency ? $inventory->currency->name : ""}}</td>
            <td>
                {{$inventory->currency ? $inventory->currency->symbol : ""}}{{number_format($inventory->amount ? $inventory->amount : 0,2)}}  
            </td>
            <td>
                {{$inventory->currency ? $inventory->currency->symbol : ""}}{{number_format($inventory->tax_amount ? $inventory->tax_amount : 0,2)}}  
            </td>
            <td>
                {{$inventory->currency ? $inventory->currency->symbol : ""}}{{number_format($inventory->cost ? $inventory->cost : 0,2)}}  
            </td>
            <td>
                {{$inventory->currency ? $inventory->currency->symbol : ""}}{{number_format($inventory->total ? $inventory->total: 0,2)}}
                @if (Auth::user()->employee->company->currency_id != $inventory->currency_id)
                    <br>
                    <small>
                        <strong>{{ __('Exc Rate:') }}</strong> {{number_format($inventory->exchange_rate,2)}} <br>
                        <strong>{{ __('Exc Total:') }}</strong> {{Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->name : ""}} {{Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->symbol : ""}}{{number_format($inventory->exchange_amount,2)}}
                    </small>
                @endif
            </td>
            <td><span class="badge bg-{{$inventory->status == 1 ? "success" : "danger"}}">{{$inventory->status == 1 ? "Instore" : "Out Of stock"}}</span></td>
            <td class="w-10 line-height-35 table-dropdown">
                <div class="dropdown">
                    <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-bars"></i>
                        <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a href="{{route('inventories.show',$inventory->id )}}"  ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                    </ul>
                </div>
                @include('inventories.delete')
        </td>
          </tr>
          @empty
          <tr>
            <td colspan="9">
                <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                    {{ __('No inventory items from store found ....') }}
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
            @if (isset($inventories))
                {{ $inventories->links() }} 
            @endif 
        </ul>
    </nav>    


    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="transferModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
      <div class="modal-dialog" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add transfer') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
              </div>
              <form wire:submit.prevent="transfer()" >
              <div class="modal-body">
                  <div class="row">
                      <div class="col-md-6">
                          <div class="form-group">
                              <label for="name">{{ __('From') }}<span class="required" style="color: red">*</span></label>
                              <select class="form-control" wire:model.debounce.300ms="store_id" required disabled>
                                      <option value="">{{ __('Select Store') }}</option>
                                      @foreach ($stores as $store)
                                          <option value="{{$store->id}}">{{$store->name}}</option>
                                      @endforeach
                              </select>
                              @error('store_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                          </div>
                      </div>
                      <div class="col-md-6">
                          <div class="form-group">
                              <label for="name">{{ __('To') }}<span class="required" style="color: red">*</span></label>
                              <select class="form-control" wire:model.debounce.300ms="to" required>
                                      <option value="">{{ __('Select Store') }}</option>
                                      @foreach ($stores as $store)
                                      @if ($store->id != $store_id)
                                      <option value="{{$store->id}}">{{$store->name}}</option> 
                                      @endif 
                                      @endforeach
                              </select>
                              @error('to') <span class="error" style="color:red">{{ $message }}</span> @enderror
                          </div>
                      </div>
                  </div>
                  
                  <div class="row">
                      <div class="col-md-6">
                          <div class="form-group">
                              <label for="name">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                              <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter Date') }}" required>
                              @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                          </div>
                      </div>
                      <div class="col-md-6">
                          <div class="form-group">
                              <label for="name">{{ __('Comments') }}</label>
                              <textarea  class="form-control" wire:model.debounce.300ms="comments" cols="30" rows="4"></textarea>
                              @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

</div>
