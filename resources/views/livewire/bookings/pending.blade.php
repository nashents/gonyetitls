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

                                <div class="panel-title">
                                    <h5>{{ __('Date Range') }}</h5>
                                    <div class="row">
                                        <div class="col-lg-2" style="margin-right: 7px">
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                        {{ __('From') }}
                                        </span>
                                        <input type="date" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                        <div class="col-lg-2" style="margin-left: 7px">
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
                                                        <li><a href="#"  wire:click="showBulkyAuthorize()"><i class="fa fa-gavel"></i>{{ __('Authorize Bookings') }}</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-6" style="margin-top: 3px; margin-left: -20px;">
                                            <span >{{ __('selected') }} {{ count($selectedRows) }} booking(s) to authorize.</span>
                                            </div>
                                        </div>
                                    <br>
                                @endif
                                </div>

                                
                            </div>
                            <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                              
                                <div class="col-md-5" style="float: right; padding-right:2px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search Bookings...') }}">
                                    </div>
                                </div>

                                <table  class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <thead>
                                        <th class="th-sm">
                                            <input type="checkbox" wire:model.debounce.300ms="selectPageRows" >
                                        </th>
                                        <th class="th-sm">{{ __('Booking#') }}
                                        </th>
                                        <th class="th-sm">{{ __('CreatedBy') }}
                                        </th>
                                        <th class="th-sm">{{ __('RequestedBy') }}
                                        </th>
                                        <th class="th-sm">{{ __('AssignedTo') }}
                                        </th>
                                        <th class="th-sm">{{ __('BookingFor') }}
                                        </th>
                                        <th class="th-sm">{{ __('JobType') }}
                                        </th>
                                        <th class="th-sm">{{ __('Date') }}
                                        </th>
                                        <th class="th-sm">Auth
                                        </th>
                                        <th class="th-sm">{{ __('Status') }}
                                        </th>
                                        <th class="th-sm">{{ __('Actions') }}
                                        </th>

                                      </tr>
                                    </thead>
                                    @if (isset($bookings))
                                    <tbody>
                                        @forelse ($bookings as $booking)
                                      <tr wire:key="{{ '5ab1e7-103-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($booking->id ?? '') }}">
                                        <td><input type="checkbox" wire:model.debounce.300ms="selectedRows" id="{{ $booking->id }}" value="{{ $booking->id }}"></td>
                                        <td>{{ucfirst($booking->booking_number)}}</td>
                                        <td>{{ucfirst($booking->user ? $booking->user->name : "")}} {{ucfirst($booking->user ? $booking->user->surname : "")}}</td>
                                        <td>{{ucfirst($booking->employee ? $booking->employee->name : "")}} {{ucfirst($booking->employee ? $booking->employee->surname : "")}}</td>
                                        <td>
                                            @if (isset($booking->employees) && $booking->employees->count()>0)
                                                @foreach ($booking->employees as $mechanic)
                                                    {{ $mechanic->name }} {{ $mechanic->surname }}
                                                    <br>
                                                @endforeach
                                            @elseif(isset($booking->vendor))
                                                {{ucfirst($booking->vendor->name)}}  
                                            @endif
                                        </td>
                                        <td>
                                           @if (isset($booking->horse))
                                                Horse |  {{ $booking->horse->identifier_label }}
                                                @elseif(isset($booking->vehicle))
                                                Vehicle |  {{ $booking->vehicle->identifier_label }}
                                                @elseif(isset($booking->asset))
                                                Asset | {{$booking->asset->product->brand ? $booking->asset->product->brand->name : ""}} {{ucfirst($booking->asset->product ? $booking->asset->product->name : "")}}  {{$booking->asset->serial_number}}
                                                @elseif(isset($booking->trailer))
                                                Trailer | {{$booking->trailer->identifier_label}}
                                            @endif
                                        </td>
                                           <td>{{ucfirst($booking->service_type ? $booking->service_type->name : "")}}</td>
                                        <td>{{$booking->in_date}} @ {{$booking->in_time}}</td>
                                        <td><span class="badge bg-{{($booking->authorization == 'approved') ? 'success' : (($booking->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($booking->authorization == 'approved') ? 'approved' : (($booking->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                        <td><span class="badge bg-{{$booking->status == 1 ? "warning" : "success"}}">{{$booking->status == 1 ? "Open" : "Closed"}}</span></td>
                                        <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a href="{{route('bookings.show', $booking->id)}}"><i class="fa fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                    <li><a href="#" wire:click="authorize({{$booking->id}})"><i class="fas fa-gavel color-success"></i>{{ __('Authorization') }}</a></li>
                                                </ul>
                                            </div>
                                    </td>
                                      </tr>
                                      @empty
                                      <tr>
                                        <td colspan="10">
                                            <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                {{ __('No Pending Bookings Found ....') }}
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
                                        @if (isset($bookings))
                                            @if ($bookings->count()>0)
                                                {{ $bookings->links() }} 
                                            @endif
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="bulkyAuthorizationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-gavel"></i>{{ __('Bulk Authorize Booking(s)') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="authorizeSelectedRows()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Authorize') }}<span class="required" style="color: red">*</span></label>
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
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-gavel"></i> {{ __('Authorize Booking') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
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
