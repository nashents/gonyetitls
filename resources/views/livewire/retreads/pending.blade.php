<div>
    <style>
        .modal-lg {
        max-width: 80%;
    }
    </style>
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
                            <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                                <div class="panel-title">
                                    <div class="row">
                                    
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                      {{ __('Filter By') }}
                                      </span>
                                      <select wire:model.debounce.300ms="retread_filter " class="form-control" aria-label="..." >
                                        <option value="created_at">{{ __('Retread Created At') }}</option>
                                  </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    @if ($retread_filter  == "created_at")
                                    <div class="col-lg-2" style="margin-right: 7px">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                      {{ __('From') }}
                                      </span>
                                      <input type="date" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-lg-2" style="margin-left: 30px">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                      {{ __('To') }}
                                      </span>
                                      <input type="date" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                              
                                    @endif
                                   
                                    <!-- /input-group -->
                                </div>
                              
                               
                                </div>
                                <br>
                                <div class="col-md-3" style="float: right; padding-right:0px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search retreads...') }}">
                                    </div>
                                </div>
                
                                <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <thead>
                                      <tr>
                                        <th class="th-sm">{{ __('Retread#') }}
                                        </th>
                                        <th class="th-sm">{{ __('Vendor') }}
                                        </th>
                                        <th class="th-sm">{{ __('Account') }}
                                        </th>
                                        <th class="th-sm">{{ __('Date') }}
                                        </th>
                                        <th class="th-sm">{{ __('Tyre(s)') }}
                                        </th>
                                        <th class="th-sm">{{ __('Currency') }}
                                        </th>
                                        <th class="th-sm">{{ __('Total') }}
                                        </th>
                                        <th class="th-sm">{{ __('Status') }}
                                        </th>
                                        <th class="th-sm">Auth
                                        </th>
                                        <th class="th-sm">{{ __('Action') }}
                                        </th>
                                      </tr>
                                    </thead>
                                    @if (isset($retreads))
                                    <tbody>
                                        @forelse ($retreads as $retread)
                                      <tr wire:key="{{ 'dc8157-95-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($retread->id ?? '') }}">
                                        <td>{{$retread->retread_number}}</td>
                                        <td>{{$retread->vendor ? $retread->vendor->name : ""}}</td>
                                        <td>{{$retread->account ? $retread->account->name : ""}}</td>
                                        <td>{{$retread->date}}</td>
                                        <td>
                                            @foreach ($retread->retread_tyres as $retread_tyre)
                                                {{$retread_tyre->tyre->product ? $retread_tyre->tyre->product->name : ""}} {{$retread_tyre->tyre ? $retread_tyre->tyre->width : ""}} / {{$retread_tyre->tyre ? $retread_tyre->tyre->aspect_ratio : ""}} R {{$retread_tyre->tyre ? $retread_tyre->tyre->diameter : ""}}
                                                <br>
                                            @endforeach
                                        </td>
                                        <td>{{$retread->currency ? $retread->currency->name : ""}}</td>
                                        <td>{{$retread->currency ? $retread->currency->symbol : ""}}{{$retread->total ? number_format($retread->total,2) : ""}}</td>
                                        <td><span class="badge bg-{{$retread->status == 1 ? "warning" : "success"}}">{{$retread->status == 1 ? "Open" : "Closed"}}</span></td>
                                        <td><span class="badge bg-{{($retread->authorization == 'approved') ? 'success' : (($retread->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($retread->authorization == 'approved') ? 'approved' : (($retread->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                        <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a href="{{route('retreads.show', $retread->id)}}"><i class="fa fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                    <li><a href="#" wire:click="authorize({{$retread->id}})"><i class="fas fa-gavel color-success"></i> {{ __('Authorization') }}</a></li>
                                                </ul>
                                            </div>
                                            @include('retreads.delete')
                                    </td>
                                      </tr>
                                      @empty
                                      <tr>
                                        <td colspan="9">
                                            <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                {{ __('No Pending Retreads Found ....') }}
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
                                        @if (isset($retreads))
                                            {{ $retreads->links() }} 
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
        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="authorizationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-gavel"></i> {{ __('Authorize Retreads') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="update()" >
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">{{ __('Authorize') }}</label>
                        <select class="form-control" wire:model.debounce.300ms="authorize" required>
                            <option value="">{{ __('Select Decision') }}</option>
                            <option value="approved">{{ __('Approve') }}</option>
                            <option value="rejected">{{ __('Reject') }}</option>
                        </select>
                            @error('authorize') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="reason">{{ __('Comments') }}</label>
                           <textarea wire:model.debounce.300="comments" class="form-control" cols="30" rows="5"></textarea>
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
