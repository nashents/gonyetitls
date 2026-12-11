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
                              
                                </div>
                              
                                <div class="col-md-5" style="float: right; padding-right:2px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search Bookings...') }}">
                                    </div>
                                </div>

                                <table  class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <thead >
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
                                        <th class="th-sm">{{ __('AuthorizedBy') }}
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
                                      <tr wire:key="{{ 'd289c6-82-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($booking->id ?? '') }}">
                                        <td>{{ucfirst($booking->booking_number)}}
                                            @if (\App\Services\Sage\SageIntegration::enabledForUser() && $booking->authorization === 'approved')
                                                @php $sm = optional($booking->ticket)->sageMapping; $ss = optional($sm)->sync_status; @endphp
                                                <br>
                                                <small class="badge bg-{{ $sm ? ($ss === 'synced' ? 'success' : ($ss === 'failed' ? 'danger' : ($ss === 'requires_attention' ? 'warning' : 'secondary'))) : 'secondary' }}"
                                                       title="{{ $sm->last_error ?? '' }}">{{ __('Sage Job Card:') }} {{ $sm ? ucwords(str_replace('_',' ', $ss)) : 'Not synced' }}</small>
                                                @if ($ss === 'synced')
                                                    <a href="#" wire:click.prevent="syncJobCardToSage({{ $booking->id }})" wire:loading.attr="disabled" title="{{ __('Re-sync job card to Sage') }}"><i class="fa fa-refresh"></i></a>
                                                @elseif (in_array($ss, ['failed','requires_attention']))
                                                    <a href="#" wire:click.prevent="syncJobCardToSage({{ $booking->id }})" wire:loading.attr="disabled" style="color:#d9534f" title="{{ __('Retry Sage sync') }}"><i class="fa fa-refresh"></i> {{ __('Retry') }}</a>
                                                @else
                                                    <a href="#" wire:click.prevent="syncJobCardToSage({{ $booking->id }})" wire:loading.attr="disabled" title="{{ __('Sync job card to Sage') }}"><i class="fa fa-cloud-upload"></i> {{ __('Sync') }}</a>
                                                @endif
                                            @endif
                                        </td>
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
                                        @php
                                            $user = App\Models\User::find($booking->authorized_by_id);
                                        @endphp
                                         <td>  {{ $user ? $user->name : "" }} {{ $user ? $user->surname : "" }}</td>
                                        <td><span class="badge bg-{{$booking->status == 1 ? "warning" : "success"}}">{{$booking->status == 1 ? "Open" : "Closed"}}</span></td>
                                        <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a href="{{route('bookings.show', $booking->id)}}"><i class="fa fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                    {{-- <li><a href="#" wire:click="authorize({{$booking->id}})"><i class="fas fa-gavel color-success"></i>Authorization</a></li> --}}
                                                </ul>
                                            </div>
                                      

                                    </td>
                                      </tr>
                                      @empty
                                      <tr>
                                        <td colspan="11">
                                            <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                {{ __('No Approved Bookings Found ....') }}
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
