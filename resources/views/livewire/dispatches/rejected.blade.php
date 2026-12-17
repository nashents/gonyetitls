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
                                 <div class="row">       
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('Filter By') }}
                                            </span>
                                            <select wire:model.debounce.300ms="dispatch_filter" class="form-control" aria-label="..." >
                                                <option value="created_at">{{ __('Dispatch Created At') }}</option>
                                                <option value="date">{{ __('Dispatch Date') }}</option>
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
                                </div>
                             </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                             @include('partials.reversal-filter', ['class' => 'col-md-3', 'style' => 'padding-left:0px'])
                             <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search dispatches...') }}">
                                </div>
                            </div>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Dispatch#') }}
                                    </th>
                                    <th class="th-sm">{{ __('DispatchedBy') }}
                                    </th>
                                    <th class="th-sm">{{ __('Date') }}
                                    </th>
                                    <th class="th-sm">{{ __('RequestedBy') }}
                                    </th>
                                    <th class="th-sm">{{ __('Narration') }}
                                    </th>
                                    <th class="th-sm">{{ __('Items') }}
                                    </th>
                                    
                                    <th class="th-sm">{{ __('Qty') }}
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
                                 @if (isset($dispatches))
                                <tbody>
                                    @forelse ($dispatches as $dispatch)
                                  <tr wire:key="{{ '510f05-85-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($dispatch->id ?? '') }}">
                                                                        <td>{{$dispatch->dispatch_number}}</td>
                                    <td>{{$dispatch->user ? $dispatch->user->name : ""}} {{$dispatch->user ? $dispatch->user->surname : ""}}</td>
                                    <td>{{$dispatch->date}}</td>
                                    <td>
                                        @php
                                            $requested_by = App\Models\Employee::find($dispatch->requested_by_id);
                                        @endphp
                                        @if ($requested_by)
                                            {{$requested_by->name}} {{$requested_by->surname}}
                                        @endif
                                    </td>
                                <td>
                                        @if ($dispatch->ticket)
                                           <strong>{{ __('Ticket#:') }} </strong><a href="">{{$dispatch->ticket ? $dispatch->ticket->ticket_number : ""}}</a>
                                        @endif
                                        @if ($dispatch->horse)
                                           <strong>{{ __('Horse:') }} </strong><a href="">{{$dispatch->horse ? $dispatch->horse->identifier_label : ""}}
                                            @if ($dispatch->horse->horse_make)
                                                {{$dispatch->horse->horse_make ? $dispatch->horse->horse_make->name : ""}} {{$dispatch->horse->horse_model ? $dispatch->horse->horse_model->name : ""}}
                                           @endif
                                        </a>
                                        @endif
                                        @if ($dispatch->vehicle)
                                            <strong>{{ __('Vehicle:') }} </strong><a href="">{{$dispatch->vehicle ? $dispatch->vehicle->identifier_label : ""}}</a>
                                        @endif
                                        @if ($dispatch->trailer)
                                           <strong></strong>  {{ __('Trailer:') }}<a href="">{{$dispatch->trailer ? $dispatch->trailer->identifier_label : ""}}</a>
                                        @endif
                                                @if ($dispatch->employee)
                                                    <strong>{{ __('Employee:') }}</strong> {{$dispatch->employee ? $dispatch->employee->name : ""}} {{$dispatch->employee ? $dispatch->employee->surname : ""}} <br>
                                                @php
                                                    $asset_department = App\Models\Department::find($dispatch->department_id);
                                                @endphp
                                                @if ( $asset_department )
                                                    <strong>{{ __('Department:') }}</strong> {{ $asset_department->name}} <br>
                                                @endif
                                                @if ($dispatch->branch)
                                                    <strong>{{ __('Branch:') }}</strong> {{$dispatch->branch ? $dispatch->branch->name : ""}}
                                                @endif
                                        @endif
                                         @if ($dispatch->vendor)
                                            <strong>{{ __('Vendor:') }} </strong>{{$dispatch->vendor ? $dispatch->vendor->name : ""}}
                                        @endif
                                    </td>
                                  <td>
                                        @if ($dispatch->dispatch_items)
                                            @foreach ($dispatch->dispatch_items as $dispatch_item)
                                                @if ($dispatch_item->stock_number)<strong>{{ $dispatch_item->stock_number }}</strong> @endif
                                                @if ($dispatch_item->inventory)
                                                    {{$dispatch_item->inventory->product ? $dispatch_item->inventory->product->name : ""}} 
                                                @elseif($dispatch_item->asset)
                                                    {{$dispatch_item->asset->product ? $dispatch_item->asset->product->name : ""}}
                                                @elseif($dispatch_item->product)
                                                    {{$dispatch_item->product ? $dispatch_item->product->name : ""}}
                                                @elseif($dispatch_item->tyre)
                                                    {{$dispatch_item->tyre->product ? $dispatch_item->tyre->product->name : ""}}
                                                @endif
                                                @php
                                                    $dispatch_source = $dispatch_item->inventory ?? $dispatch_item->asset ?? $dispatch_item->tyre;
                                                    $dispatch_unit = optional($dispatch_source)->measurement
                                                        ?? optional(optional($dispatch_source)->product)->unit_of_measure
                                                        ?? optional($dispatch_item->product)->unit_of_measure;
                                                @endphp
                                                @if ($dispatch_item->qty)
                                                    x {{is_numeric($dispatch_item->qty) ? (float) $dispatch_item->qty : $dispatch_item->qty}} {{$dispatch_unit ? "(".$dispatch_unit.")" : ""}}
                                                @endif
                                                @if (!$loop->last)<br>@endif
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>{{$dispatch->dispatch_items->sum('qty')}}</td>
                                    <td>{{$dispatch->currency ? $dispatch->currency->name : ""}}</td>
                                    <td> {{$dispatch->currency ? $dispatch->currency->symbol : ""}}{{number_format($dispatch->total ? $dispatch->total : 0 , 2)}}</td>
                                     <td>
                                        <span class="badge bg-{{($dispatch->authorization == 'approved') ? 'success' : (($dispatch->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($dispatch->authorization == 'approved') ? 'approved' : (($dispatch->authorization == 'rejected') ? 'rejected' : 'pending') }}</span>
                                        @include('livewire.dispatches.partials.reversal-badges', ['dispatch' => $dispatch])
                                        @if ($dispatch->isReversed())
                                            <span class="badge bg-dark">{{ __('reversed') }}</span>
                                        @endif
                                        @php
                                            $user = App\Models\User::find($dispatch->authorized_by_id);
                                        @endphp
                                        <small>
                                        @if ($user && in_array($dispatch->authorization, ['approved', 'rejected'], true))
                                            <br>
                                          <strong>{{$dispatch->authorization == "approved" ? "ApprovedBy" : "RejectedBy"}}:</strong> {{$user->name}} {{$user->surname}}
                                        @endif
                                        @if ($dispatch->authorization_date)
                                            <br>
                                         <strong>{{ __('AuthorizedOn:') }}</strong> {{Carbon\Carbon::parse($dispatch->authorization_date)->format('Y-m-d')}}
                                        @endif
                                        @if ($dispatch->authorization_comments)
                                            <br>
                                         <strong>{{ __('Comments:') }}</strong> {{$dispatch->authorization_comments}}
                                        @endif
                                        @if ($dispatch->isReversed())
                                            <br>
                                          <strong>{{ __('ReversedBy:') }}</strong> {{$dispatch->reversed_by ? $dispatch->reversed_by->name.' '.$dispatch->reversed_by->surname : ""}}
                                            <br>
                                          <strong>{{ __('ReversedOn:') }}</strong> {{$dispatch->reversed_at->format('Y-m-d')}}
                                            <br>
                                          <strong>{{ __('ReversalReason:') }}</strong> {{$dispatch->reversal_comments}}
                                        @endif
                                        </small>
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                               <li><a href="{{route('dispatches.show',$dispatch->id)}}"  ><i class="fas fa-eye color-default"></i> {{ __('View') }}</a></li>
                                               @if (!$dispatch->isReversed())
                                               <li><a href="#" wire:click.prevent="revertToPending({{$dispatch->id}})"><i class="fas fa-undo color-warning"></i> {{ __('Revert to Pending') }}</a></li>
                                               @else
                                               <li><a href="#" wire:click.prevent="$emitTo('dispatches.line-reversal', 'openCancelReversal', {{$dispatch->id}})"><i class="fas fa-redo color-success"></i> {{ __('Cancel reversal') }}</a></li>
                                               @endif
                                            </ul>
                                        </div>
                                        @include('dispatches.delete')
                                </td>
                                  </tr>
                                    @empty
                                  <tr>
                                    <td colspan="10">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Rejected Dispatches Found ....') }}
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
                                    @if (isset($dispatches))
                                        {{ $dispatches->links() }} 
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

     <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="reverseModal" tabindex="-1" role="dialog" aria-labelledby="reverseModalLabel" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="reverseModalLabel"><i class="fas fa-undo"></i> {{ __('Revert Dispatch') }} @if($dispatch) #{{$dispatch->dispatch_number}} @endif to Pending <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="confirmRevertToPending()" >
                <div class="modal-body">
                    <p>{{ __('This will move the dispatch back to') }} <strong>{{ __('Pending') }}</strong> {{ __('so it can be authorized again.') }}</p>
                    <div class="form-group">
                        <label for="revert_comments">{{ __('Reason') }}<span class="required" style="color: red">*</span></label>
                        <textarea class="form-control" wire:model.debounce.300ms="revert_comments" cols="30" rows="3" placeholder="Why is this rejected dispatch being sent back to pending?"></textarea>
                        @error('revert_comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>

                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-warning btn-wide btn-rounded"><i class="fa fa-undo"></i>{{ __('Revert to Pending') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>

    @livewire('dispatches.line-reversal')
</div>

