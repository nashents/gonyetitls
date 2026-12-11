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
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="panel-title">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('Filter By') }}
                                            </span>
                                            <select wire:model.debounce.300ms="purchase_filter" class="form-control" aria-label="..." >
                                                <option value="created_at">{{ __('PO Created At') }}</option>
                                                <option value="date">{{ __('PO Date') }}</option>
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-lg-2" >
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('From') }}
                                            </span>
                                            <input type="date" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-lg-2" >
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('To') }}
                                            </span>
                                            <input type="date" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                <!-- /input-group -->
                                </div>
                            </div> 
                            <br>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                         <th class="th-sm">{{ __('Purchase#') }}
                                        </th>
                                        <th class="th-sm">{{ __('CreatedBy') }}
                                        </th>
                                        <th class="th-sm">
                                            {{ __('Date') }}
                                           <hr style="margin-top:2px; margin-bottom:2px">
                                            {{ __('Expiry') }}
                                        </th>
                                        <th class="th-sm">{{ __('Vendor') }}
                                        </th>
                                        <th class="th-sm">{{ __('Summary') }}
                                        </th>
                                        <th class="th-sm">{{ __('Ccy') }}
                                        </th>
                                        <th class="th-sm">{{ __('Total') }}
                                        </th>
                                        <th class="th-sm">Auth
                                        </th>
                                        <th class="th-sm">{{ __('Action') }}
                                        </th>
                                      </tr>
                                </thead>
                                @if (isset($purchases))
                                <tbody>
                                    @forelse ($purchases as $purchase)
                                    <tr wire:key="{{ '43c26c-78-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($purchase->id ?? '') }}">
                                        <td>{{$purchase->purchase_number}}</td>
                                        <td>
                                            @if ($purchase->user)
                                                 {{$purchase->user ? $purchase->user->name : ""}} {{$purchase->user ? $purchase->user->surname : ""}}
                                                @if ($purchase->user->employee)
                                                    <br>
                                                    <small><strong>{{$purchase->user->employee->departments ? $purchase->user->employee->departments->first()->name : ""}}</strong></small>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            {{$purchase->date}}
                                           <hr style="margin-top:2px; margin-bottom:2px">
                                            <span class="badge bg-{{Carbon\Carbon::now() < $purchase->expiry ? 'success' : 'danger' }}">{{Carbon\Carbon::parse($purchase->expiry)->format('d-m-Y')}}</span>
                                        </td>
                                        <td>{{$purchase->vendor ? $purchase->vendor->name : ""}}</td>
                                        <td>
                                            @foreach ($purchase->purchase_products as $purchase_product )
                                                @if ($purchase_product->product)
                                                        {{$purchase_product->product ? $purchase_product->product->name : ""}} {{$purchase_product->product->brand ? $purchase_product->product->brand->name : ""}} ({{$purchase_product->qty}}) <br>
                                                @endif
                                            @endforeach
                                            
                                            @if ($purchase->description)
                                                <br>
                                                <i><strong>{{ __('Notes:') }} </strong> {{$purchase->description}}</i>
                                            @endif
                                        </td>
                                        <td>{{$purchase->currency ? $purchase->currency->name : ""}}</td>
                                        <td>
                                            {{$purchase->currency ? $purchase->currency->symbol : ""}}{{number_format($purchase->total ? $purchase->total : 0,2)}}

                                             @if (Auth::user()->employee->company->currency_id != $purchase->currency_id)
                                            <br>
                                            <small>
                                                <strong>{{ __('Exc Rate:') }}</strong> {{$purchase->exchange_rate}} <br>
                                                <strong>{{ __('Exc Total:') }}</strong> {{Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->name : ""}} {{Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->symbol : ""}}{{number_format($purchase->exchange_amount,2)}}
                                            </small>
                                        @endif
                                        </td>
                                        <td><span class="badge bg-{{($purchase->authorization == 'approved') ? 'success' : (($purchase->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($purchase->authorization == 'approved') ? 'approved' : (($purchase->authorization == 'rejected') ? 'rejected' : 'pending') }}</span>
                                            @php
                                                $user = App\Models\User::find($purchase->authorized_by_id);
                                            @endphp
                                            @if ($user)
                                                <br>
                                               <small><strong style="background-color: orange">{{ __('AuthBy:') }} {{$user->name}} {{$user->surname}}</strong></small>  
                                            @endif
                                            @if ($purchase->authorization_comments)
                                            <br>
                                            <small><strong style="background-color: orange">{{ __('Auth Comments:') }} {{$purchase->authorization_comments}}</strong></small>  
                                            @endif 
                                        </td>
                                        <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a href="{{route('purchases.show',$purchase->id)}}" ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                    <li><a href="#" wire:click="authorize({{$purchase->id}})"><i class="fas fa-gavel color-success"></i> {{ __('Authorization') }}</a></li>
                                                </ul>
                                            </div>
                                            @include('purchases.delete')
                                    </td>
                                      </tr>
                                  @empty
                                  <tr>
                                    <td colspan="12">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Purchase Orders Found ....') }}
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
                                    @if (isset($purchases))
                                        {{ $purchases->links() }} 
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="purchaseAuthorizationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-gavel"></i> {{ __('Authorize Purchase Order') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Authorize') }}</label>
                    <select class="form-control" wire:model.debounce.300ms="authorize">
                        <option value="">{{ __('Select Decision') }}</option>
                        <option value="approved">{{ __('Approve') }}</option>
                        <option value="rejected">{{ __('Reject') }}</option>
                    </select>
                        @error('authorize') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="comment">{{ __('Comment') }}</label>
                  <textarea class="form-control" wire:model.debounce.300ms="comments" cols="30" rows="3"></textarea>
                        @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <input type="checkbox" wire:model.debounce.300ms="stay_on_page" class="line-style" id="stay_on_page" />
                        <label for="stay_on_page" class="radio-label">Stay on this page after authorizing (don't redirect to Approved/Rejected)</label>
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
