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
                                <a href="" data-toggle="modal" data-target="#tyre_assignmentModal" wire:click="$set('searchTyres', '')" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Assignment') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" autocomplete="off" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search assignments...') }}">
                                </div>
                            </div>
                            <div class="col-md-2" style="float: right">
                                <div class="form-group">
                                    <select wire:model="statusFilter" class="form-control">
                                        <option value="">{{ __('All Assignments') }}</option>
                                        <option value="active">{{ __('Active') }}</option>
                                        <option value="inactive">{{ __('Unassigned') }}</option>
                                    </select>
                                </div>
                            </div>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Tyre') }}
                                    </th>
                                    <th class="th-sm">{{ __('Specifications') }}
                                    </th>
                                    <th class="th-sm">{{ __('Location') }}
                                    </th>
                                    <th class="th-sm">{{ __('Fitting Mileage') }}
                                    </th>
                                    <th class="th-sm">{{ __('Current Mileage') }}
                                    </th>
                                    <th class="th-sm">{{ __('Tyre Life(Kms)') }}
                                    </th>
                                    <th class="th-sm">{{ __('Assigned By / On') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($tyre_assignments))
                                <tbody>
                                    @forelse ($tyre_assignments as $tyre_assignment)
                                  <tr wire:key="{{ 'b9573b-43-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($tyre_assignment->id ?? '') }}">
                                    <td>
                                        @if ($tyre_assignment->tyre)
                                            @if ($tyre_assignment->tyre->product)
                                            {{$tyre_assignment->tyre->product->name}} {{$tyre_assignment->tyre->product->brand ? $tyre_assignment->tyre->product->brand->name : ""}} <br>
                                            {{ __('SN#:') }} {{$tyre_assignment->tyre ? $tyre_assignment->tyre->serial_label : ""}}
                                            @endif
                                       
                                        @endif
                                    </td>
                                    <td>{{$tyre_assignment->tyre ? $tyre_assignment->tyre->width : ""}}/ {{$tyre_assignment->tyre ? $tyre_assignment->tyre->aspect_ratio : ""}} R {{$tyre_assignment->tyre ? $tyre_assignment->tyre->diameter : ""}}</td>
                                    <td>
                                        @if ($tyre_assignment->horse)
                                        Horse | {{$tyre_assignment->horse->identifier_label}}
                                        @elseif ($tyre_assignment->trailer)
                                        Trailer | {{$tyre_assignment->trailer->identifier_label}}
                                        @elseif ($tyre_assignment->vehicle)
                                        Vehicle | {{$tyre_assignment->vehicle->identifier_label}}
                                        @endif
                                        <br>
                                        <small><strong>{{$tyre_assignment->axle}} {{$tyre_assignment->position}}</strong></small>
                                    </td>
                                    <td>{{$tyre_assignment->starting_odometer ? $tyre_assignment->starting_odometer."Kms" : ""}}</td>
                                    <td>
                                        @if ($tyre_assignment->status != 1)
                                            {{$tyre_assignment->ending_odometer ? $tyre_assignment->ending_odometer."Kms" : ""}}
                                            <br><small class="text-muted">{{ __('at removal') }}</small>
                                        @elseif ($tyre_assignment->horse)
                                            {{$tyre_assignment->horse->mileage ? $tyre_assignment->horse->mileage."Kms" : ""}}
                                            @elseif ($tyre_assignment->vehicle)
                                            {{$tyre_assignment->vehicle->mileage ? $tyre_assignment->vehicle->mileage."Kms" : ""}}
                                            @elseif ($tyre_assignment->trailer)
                                            {{$tyre_assignment->trailer->mileage ? $tyre_assignment->trailer->mileage."Kms" : ""}}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($tyre_assignment->tyre)
                                            {{$tyre_assignment->tyre->mileage ? $tyre_assignment->tyre->mileage."Kms" : ""}}
                                        @endif
                                    </td>
                                    <td>
                                        {{$tyre_assignment->user ? $tyre_assignment->user->name." ".$tyre_assignment->user->surname : ""}}
                                        @if ($tyre_assignment->created_at)
                                            <br><small>{{$tyre_assignment->created_at->format('Y-m-d H:i')}}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($tyre_assignment->status == 1)
                                            <span class="badge bg-success">{{ __('Active') }}</span>
                                            @if ($tyre_assignment->date_fitted)
                                                <br><small>{{ __('Fitted:') }} {{$tyre_assignment->date_fitted}}</small>
                                            @endif
                                        @else
                                            <span class="badge bg-warning">{{ __('Unassigned') }}</span>
                                            @if ($tyre_assignment->unassigned_date)
                                                <br><small>{{$tyre_assignment->unassigned_date}}{{$tyre_assignment->unassignedBy ? " by ".$tyre_assignment->unassignedBy->name." ".$tyre_assignment->unassignedBy->surname : ""}}</small>
                                            @endif
                                            @if ($tyre_assignment->unassignment_reason)
                                                <br><small><em>{{\Illuminate\Support\Str::limit($tyre_assignment->unassignment_reason, 60)}}</em></small>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{route('tyre_assignments.show',$tyre_assignment->id)}}" ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                @if ($tyre_assignment->status == 1)
                                                <li><a href="#"  wire:click="edit({{$tyre_assignment->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#"  wire:click="unAssignment({{$tyre_assignment->id}})" ><i class="fa fa-unlink color-warning"></i> {{ __('Unassign') }}</a></li>
                                                @endif
                                                <li><a href="#" data-toggle="modal" data-target="#tyre_assignmentDeleteModal{{ $tyre_assignment->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('tyre_assignments.delete')
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="10">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Tyre Assignments Found ....') }}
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
                                    @if (isset($tyre_assignments))
                                        {{ $tyre_assignments->links() }} 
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="tyre_assignmentModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog  mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Tyre - Assignment') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <label for="name">{{ __('Tyre Assignment for?') }}<span class="required" style="color: red">*</span></label>
                    <div class="mb-10">
                        <input type="radio" wire:model.debounce.300ms="type" value="Horse"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Horse') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Trailer"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Trailer') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Vehicle"  class="line-style" />
                        <label for="one" class="radio-label">{{ __('Vehicle') }}</label>
                    </div>      
                  
                    <div class="form-group">
                        <label for="name">{{ __('Tyres') }}<span class="required" style="color: red">*</span></label>
                         <input type="text" autocomplete="off" wire:model.debounce.300ms="searchTyres" placeholder="{{ __('Search tyres...') }}" class="form-control">
                        <select class="form-control" wire:model.debounce.300ms="tyre_id" required  size="4" >
                            <option value="">{{ __('Select Tyre') }}</option>
                            @foreach ($tyres as $tyre)
                                <option value="{{$tyre->id}}"> {{$tyre->tyre_number}} {{$tyre->product && $tyre->product->brand ? $tyre->product->brand->name : ""}} {{$tyre->product ? $tyre->product->name : ""}} SN#: {{$tyre->serial_label}} - {{$tyre->width}} / {{$tyre->aspect_ratio}} R {{$tyre->diameter}} </option>
                            @endforeach
                        </select>
                        @error('tyre_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            @if ($type == "Horse")
                                <div class="form-group">
                                    <label for="name">{{ __('Horses') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="horse_id" required>
                                        <option value="">{{ __('Select Horse') }}</option>
                                        @foreach ($horses as $horse)
                                            <option value="{{$horse->id}}">{{$horse->identifier_label}} </option>
                                        @endforeach
                                    </select>
                                    @error('horse_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            @elseif ($type == "Trailer")
                                <div class="form-group">
                                    <label for="name">{{ __('Trailers') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="trailer_id" required>
                                        <option value="">{{ __('Select Trailer') }}</option>
                                        @foreach ($trailers as $trailer)
                                            <option value="{{$trailer->id}}">{{$trailer->identifier_label}}  </option>
                                        @endforeach
                                    </select>
                                    @error('trailer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            @elseif ($type == "Vehicle")
                                <div class="form-group">
                                    <label for="name">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="vehicle_id" required>
                                        <option value="">{{ __('Select vehicle') }}</option>
                                        @foreach ($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}">{{$vehicle->identifier_label}} </option>
                                        @endforeach
                                    </select>
                                    @error('vehicle_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Fitting Mileage') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="starting_odometer" placeholder="{{ __('Enter Starting Mileage') }}" required>
                                @error('starting_odometer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Wheel Axles') }}<span class="required" style="color: red">*</span></label>
                               <select class="form-control" wire:model.debounce.300ms="axle" required>
                                    <option value="">{{ __('Select Wheel Axle') }}</option>
                                    <option value="Steering Axle">{{ __('Steering Axle') }}</option>
                                    <option value="Drive Axle">{{ __('Drive Axle') }}</option>
                                    <option value="Front Axle">{{ __('Front Axle') }}</option>
                                    <option value="Middle Axle">{{ __('Middle Axle') }}</option>
                                    <option value="Rear Axle">{{ __('Rear Axle') }}</option>
                                    <option value="Diff Axle">{{ __('Diff Axle') }}</option>
                                    <option value="Spare Wheel">{{ __('Spare Wheel') }}</option>

                               </select>
                                @error('axle') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Wheel Positions') }}<span class="required" style="color: red">*</span></label>
                              <select class="form-control" wire:model.debounce.300ms="position" required>
                                <option value="">{{ __('Select Wheel Position') }}</option>
                                <option value="Front">{{ __('Front Left') }}</option>
                                <option value="Front Right">{{ __('Front Right') }}</option>
                                <option value="Front Left Inside">{{ __('Front Left Inside') }}</option>
                                <option value="Front Left Outside">{{ __('Front Left Outside') }}</option>
                                <option value="Front Right Inside">{{ __('Front Right Inside') }}</option>
                                <option value="Front Right Outside">{{ __('Front Right Outside') }}</option>
                                <option value="Middle Left Inside">{{ __('Middle Left Inside') }}</option>
                                <option value="Middle Left Outside">{{ __('Middle Left Outside') }}</option>
                                <option value="Middle Right Inside">{{ __('Middle Right Inside') }}</option>
                                <option value="Middle Right Outside">{{ __('Middle Right Outside') }}</option>
                                <option value="Rear Left Inside">{{ __('Rear Left Inside') }}</option>
                                <option value="Rear Left Outside">{{ __('Rear Left Outside') }}</option>
                                <option value="Rear Right Inside">{{ __('Rear Right Inside') }}</option>
                                <option value="Rear Right Outside">{{ __('Rear Right Outside') }}</option>
                                <option value="Spare Wheel">{{ __('Spare Wheel') }}</option>
                              </select>
                                @error('position') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="name">{{ __('Comments') }}</label>
                       <textarea wire:model.debounce.300ms="description" class="form-control" cols="30" rows="5" placeholder="Enter Details"></textarea>
                        @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="tyre_assignmentEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Tyre - Assignment') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                        <label for="name">{{ __('Tyre Assignment for?') }}<span class="required" style="color: red">*</span></label>
                    <div class="mb-10">
                        <input type="radio" wire:model.debounce.300ms="type" value="Horse"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Horse') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Trailer"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Trailer') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Vehicle"  class="line-style" />
                        <label for="one" class="radio-label">{{ __('Vehicle') }}</label>
                    </div>      
                  
                    <div class="form-group">
                        <label for="name">{{ __('Tyres') }}<span class="required" style="color: red">*</span></label>
                         <input type="text" autocomplete="off" wire:model.debounce.300ms="searchTyres" placeholder="{{ __('Search tyres...') }}" class="form-control">
                        <select class="form-control" wire:model.debounce.300ms="tyre_id" required  size="4" >
                            <option value="">{{ __('Select Tyre') }}</option>
                            @foreach ($tyres as $tyre)
                                <option value="{{$tyre->id}}"> {{$tyre->tyre_number}} {{$tyre->product && $tyre->product->brand ? $tyre->product->brand->name : ""}} {{$tyre->product ? $tyre->product->name : ""}} SN#: {{$tyre->serial_label}} - {{$tyre->width}} / {{$tyre->aspect_ratio}} R {{$tyre->diameter}} </option>
                            @endforeach
                        </select>
                        @error('tyre_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                  
                    <div class="row">
                        <div class="col-md-6">
                            @if ($type == "Horse")
                                <div class="form-group">
                                    <label for="name">{{ __('Horses') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="horse_id" required>
                                        <option value="">{{ __('Select Horse') }}</option>
                                        @foreach ($horses as $horse)
                                           <option value="{{$horse->id}}">{{$horse->identifier_label}} </option>
                                        @endforeach
                                    </select>
                                    @error('horse_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            @elseif ($type == "Trailer")
                                <div class="form-group">
                                    <label for="name">{{ __('Trailers') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="trailer_id" required>
                                        <option value="">{{ __('Select Trailer') }}</option>
                                        @foreach ($trailers as $trailer)
                                            <option value="{{$trailer->id}}">{{$trailer->identifier_label}} </option>
                                        @endforeach
                                    </select>
                                    @error('trailer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            @elseif ($type == "Vehicle")
                                <div class="form-group">
                                    <label for="name">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="vehicle_id" required>
                                        <option value="">{{ __('Select vehicle') }}</option>
                                        @foreach ($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}">{{$vehicle->identifier_label}}</option>
                                        @endforeach
                                    </select>
                                    @error('vehicle_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Fitting Mileage') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="starting_odometer" placeholder="{{ __('Enter Starting Mileage') }}" required>
                                @error('starting_odometer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Wheel Axles') }}<span class="required" style="color: red">*</span></label>
                               <select class="form-control" wire:model.debounce.300ms="axle" required>
                                    <option value="">{{ __('Select Wheel Axle') }}</option>
                                    <option value="Steering Axle">{{ __('Steering Axle') }}</option>
                                    <option value="Drive Axle">{{ __('Drive Axle') }}</option>
                                    <option value="Front Axle">{{ __('Front Axle') }}</option>
                                    <option value="Middle Axle">{{ __('Middle Axle') }}</option>
                                    <option value="Rear Axle">{{ __('Rear Axle') }}</option>
                                    <option value="Diff Axle">{{ __('Diff Axle') }}</option>
                                    <option value="Spare Wheel">{{ __('Spare Wheel') }}</option>

                               </select>
                                @error('axle') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Wheel Positions') }}<span class="required" style="color: red">*</span></label>
                              <select class="form-control" wire:model.debounce.300ms="position" required>
                                <option value="">{{ __('Select Wheel Position') }}</option>
                                <option value="Front">{{ __('Front Left') }}</option>
                                <option value="Front Right">{{ __('Front Right') }}</option>
                                <option value="Front Left Inside">{{ __('Front Left Inside') }}</option>
                                <option value="Front Left Outside">{{ __('Front Left Outside') }}</option>
                                <option value="Front Right Inside">{{ __('Front Right Inside') }}</option>
                                <option value="Front Right Outside">{{ __('Front Right Outside') }}</option>
                                <option value="Middle Left Inside">{{ __('Middle Left Inside') }}</option>
                                <option value="Middle Left Outside">{{ __('Middle Left Outside') }}</option>
                                <option value="Middle Right Inside">{{ __('Middle Right Inside') }}</option>
                                <option value="Middle Right Outside">{{ __('Middle Right Outside') }}</option>
                                <option value="Rear Left Inside">{{ __('Rear Left Inside') }}</option>
                                <option value="Rear Left Outside">{{ __('Rear Left Outside') }}</option>
                                <option value="Rear Right Inside">{{ __('Rear Right Inside') }}</option>
                                <option value="Rear Right Outside">{{ __('Rear Right Outside') }}</option>
                                <option value="Spare Wheel">{{ __('Spare Wheel') }}</option>
                              </select>
                                @error('position') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="name">{{ __('Comments') }}</label>
                       <textarea wire:model.debounce.300ms="description" class="form-control" cols="30" rows="5" placeholder="Enter Details"></textarea>
                        @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="unAssignmentModal" tabindex="-1" role="dialog" aria-labelledby="unAssignmentModalLabel" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="unAssignmentModalLabel"><i class="fa fa-unlink"></i> {{ __('Unassign Tyre') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="updateAssignment()" >
                <div class="modal-body">
                    @if ($unassign_tyre_label)
                        <p><strong>{{$unassign_tyre_label}}</strong>
                        @if ($unassign_starting_odometer)
                            <br><small>{{ __('Fitting Mileage:') }} {{$unassign_starting_odometer}}Kms</small>
                        @endif
                        </p>
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="ending_odometer">{{ __('Unassignment Mileage') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.defer="ending_odometer" placeholder="{{ __('Enter Mileage') }}" required>
                                @error('ending_odometer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="unassigned_date">{{ __('Unassignment Date') }}<span class="required" style="color: red">*</span></label>
                                <input type="date" max="{{date('Y-m-d')}}" class="form-control" wire:model.defer="unassigned_date" required>
                                @error('unassigned_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="unassignment_reason">{{ __('Reason') }}<span class="required" style="color: red">*</span></label>
                        <textarea wire:model.defer="unassignment_reason" class="form-control" cols="30" rows="4" placeholder="e.g. Worn out, puncture, rotation, sent for retread..." required></textarea>
                        @error('unassignment_reason') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <input type="checkbox" wire:model.defer="dispose_tyre" class="line-style" id="dispose_tyre" />
                        <label for="dispose_tyre" class="radio-label">{{ __('Unassign and mark the tyre(s) as disposed') }}</label>
                        <br><small class="text-muted">{{ __('Otherwise the tyre stays out of stores, unassigned, ready to be fitted to another unit. It never goes back into stock.') }}</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-warning btn-wide btn-rounded"><i class="fa fa-unlink"></i>{{ __('Unassign') }}</button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

</div>

