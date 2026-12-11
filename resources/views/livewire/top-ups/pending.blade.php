<div>
    <section class="section">
        <x-loading/>
        <div class="top_up-fluid">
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
                                @if ($selectedRows)
                                <br>
                                <div class="row">
                                    <div class="col-lg-2" >
                                        <div class="dropdown">
                                            <button class="btn btn-default border-primary btn-rounded btn-wide dropdown-toggle" type="button" id="menu12" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="fa fa-bars"></i> {{ __('Bulk Actions') }}
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu bg-gray" aria-labelledby="menu12">
                                                <li><a href="#"  wire:click="showBulkyAuthorize()"><i class="fa fa-gavel"></i>{{ __('Authorize Fuel TopUps') }}</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-6" style="margin-top: 3px; margin-left: -20px;">
                                    <span >{{ __('selected') }} {{ count($selectedRows) }} fuel top up(s) to authorize.</span>
                                    </div>
                                </div>
                                <br>
                                @endif
                            </div>
                            <table id="ordersTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">
                                        <input type="checkbox" wire:model.debounce.300ms="selectPageRows" >
                                    </th>
                                    <th class="th-sm">{{ __('Fuel Station#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Station') }}
                                    </th>
                                    <th class="th-sm">{{ __('Date') }}
                                    </th>
                                    <th class="th-sm">{{ __('Fuel Type') }}
                                    </th>
                                     <th class="th-sm">{{ __('Ccy') }}
                                    </th>
                                    <th class="th-sm">{{ __('Acc Amt') }}
                                    </th>
                                    <th class="th-sm">{{ __('Qty') }}
                                    </th>
                                    <th class="th-sm">{{ __('Rate') }}
                                    </th>
                                    <th class="th-sm">{{ __('Amount') }}
                                    </th>
                                    <th class="th-sm">Auth
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($top_ups))
                                <tbody>
                                    @forelse ($top_ups as $top_up)
                                  <tr wire:key="{{ 'ef3f35-69-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($top_up->id ?? '') }}">
                                    <td><input type="checkbox" wire:model.debounce.300ms="selectedRows" id="{{ $top_up->id }}" value="{{ $top_up->id }}"></td>
                                     <td>
                                        @if ($top_up->container)
                                             <a href="{{ route('containers.show',$top_up->container->id) }}" target="_blank" rel="noopener noreferrer" style="color: blue">{{ $top_up->container ? $top_up->container->container_number : "" }}</a>
                                        @endif
                                    </td>
                                    <td>{{$top_up->container ? $top_up->container->name : ""}}</td>
                                    <td>{{$top_up->date}}</td>
                                    <td>{{$top_up->fuel_type}}</td>
                                    <td>{{$top_up->currency ? $top_up->currency->name : ""}}</td>
                                    <td>
                                        @if ($top_up->account_amount)
                                             {{$top_up->currency ? $top_up->currency->symbol : ""}}{{number_format($top_up->account_amount,2)}}
                                        @endif
                                    </td>
                                    <td>{{$top_up->quantity ? $top_up->quantity."l" : ""}}</td>
                                    <td>
                                        @if ($top_up->rate)
                                             {{$top_up->currency ? $top_up->currency->symbol : ""}}{{number_format($top_up->rate,2)}}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($top_up->amount)
                                            {{$top_up->currency ? $top_up->currency->symbol : ""}}{{number_format($top_up->amount,2)}}        
                                        @endif
                                    </td>
                                    <td><span class="badge bg-{{($top_up->authorization == 'approved') ? 'success' : (($top_up->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($top_up->authorization == 'approved') ? 'approved' : (($top_up->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{route('top_ups.show',$top_up->id)}}"  ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                <li><a href="#" wire:click="authorize({{$top_up->id}})"><i class="fas fa-gavel color-success"></i> {{ __('Authorization') }}</a></li>
                                            </ul>
                                        </div>
                                      
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="9">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Pending Fuel TopUps Found ....') }}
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
                                    @if (isset($top_ups))
                                        {{ $top_ups->links() }} 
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
        <!-- /.top_up-fluid -->
    </section>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="bulkyAuthorizationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-gavel"></i>{{ __('Bulk Authorize Fuel Top Up(s)') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="authorizeSelectedRows()" >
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
                        <input type="checkbox" wire:model.debounce.300ms="stay_on_page" class="line-style" id="stay_on_page_bulk" />
                        <label for="stay_on_page_bulk" class="radio-label">Stay on this page after authorizing (don't redirect to Approved/Rejected)</label>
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="authorizationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-gavel"></i> {{ __('Authorize Fuel Top Up') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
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

