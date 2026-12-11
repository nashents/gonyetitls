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
                                <a href="#" data-toggle="modal" data-target="#logModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Log') }}</a>
                                {{-- <a href="" data-toggle="modal" data-target="#logsImportModal" class="btn btn-default border-primary btn-wide"><i class="fa fa-upload"></i>Import</a> --}}
                                {{-- <a href="#" wire:click="exportlogsExcel()"  class="btn btn-default border-primary btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click="exportlogsCSV()" class="btn btn-default border-primary btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click="exportlogsPDF()" class="btn btn-default border-primary btn-wide"><i class="fa fa-download"></i>PDF</a> --}}
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                            <table id="logsTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Log#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Driver') }}
                                    </th>
                                    <th class="th-sm">{{ __('Vehicle') }}
                                    </th>
                                    <th class="th-sm">{{ __('From') }}
                                    </th>
                                    <th class="th-sm">{{ __('Departure') }}
                                    </th>
                                    <th class="th-sm">{{ __('Starting Mileage') }}
                                    </th>
                                    <th class="th-sm">{{ __('To') }}
                                    </th>
                                    <th class="th-sm">{{ __('Arrival') }}
                                    </th>
                                    <th class="th-sm">{{ __('Ending Mileage') }}
                                    </th>
                                    <th class="th-sm">{{ __('Distance') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if ($logs->count()>0)
                                <tbody>
                                    @foreach ($logs as $log)
                                  <tr wire:key="{{ 'd54f0c-54-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($log->id ?? '') }}">
                                    <td>{{$log->log_number}}</td>
                                    <td>{{$log->employee ? $log->employee->name : ""}} {{$log->employee ? $log->employee->surname : ""}}</td>
                                    <td>
                                        @if ($log->vehicle)
                                        {{$log->vehicle->registration_number}} {{$log->vehicle->vehicle_make ? $log->vehicle->vehicle_make->name : ""}} {{$log->vehicle->vehicle_make ? $log->vehicle->vehicle_model->name : ""}} 
                                        @endif
                                    </td> 
                                    <td>{{$log->from}}</td>
                                    <td>{{$log->departure_datetime}}</td>
                                    <td>
                                        @if ($log->starting_mileage)
                                        {{$log->starting_mileage}}Kms
                                        @endif
                                    </td>
                                    <td>{{$log->to}}</td>
                                    <td>{{$log->arrival_datetime}}</td>
                                    <td>
                                        @if ($log->ending_mileage)
                                        {{$log->ending_mileage}}Kms
                                        @endif
                                    </td>
                                    <td>
                                        @if ($log->distance)
                                        {{$log->distance}}Kms 
                                        @endif
                                    </td>
                                    <td><span class="badge bg-{{$log->status == 1 ? "warning" : "success"}}">{{$log->status == 1 ? "Open" : "Closed"}}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{ route('logs.show', $log->id) }}" ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                <li><a href="#"  wire:click="edit({{$log->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                @if ($log->status == 1)
                                                <li><a href="#"  wire:click="editUpdate({{$log->id}})" ><i class="fa fa-refresh color-primary"></i> {{ __('Update') }}</a></li>
                                                @endif
                                              
                                                <li><a href="#" data-toggle="modal" data-target="#logDeleteModal{{ $log->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('logs.delete')
                                </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                              </table>

                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.row -->

        </div>
        <!-- /.container-fluid -->
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="logModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Trip Log') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="country">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" wire:model.debounce.300ms="searchVehicle" placeholder="{{ __('Search Using: Vehicle Reg#, Vehicle Make, Vehicle Model...') }}" class="form-control" >
                       <select wire:model.debounce.300ms="selectedVehicle" class="form-control" required size="4">
                           <option value="">{{ __('Select Vehicle') }}</option>
                           @if (!is_null($selectedEmployee))
                                @foreach ($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}">{{ $vehicle->vehicle_make ? $vehicle->vehicle_make->name : "" }} {{ $vehicle->vehicle_model ? $vehicle->vehicle_model->name : "" }}{{ $vehicle->registration_number }}</option>
                                @endforeach
                           @endif                         
                       </select>
                        @error('selectedVehicle') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('From') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="from" placeholder="{{ __('Enter Current Location') }}" required />
                                @error('from') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('To') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="to" placeholder="{{ __('Enter Destination Location') }}" required />
                                @error('to') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>   
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Departure Date & Time') }}<span class="required" style="color: red">*</span></label>
                                <input type="datetime-local" class="form-control" wire:model.debounce.300ms="departure_datetime" placeholder="{{ __('Enter Departure Date & Time') }}" required />
                                @error('departure_datetime') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Arrival Date & Time') }}</label>
                                <input type="datetime-local" class="form-control" wire:model.debounce.300ms="arrival_datetime" placeholder="{{ __('Enter Destination Arrival Date & Time') }}" />
                                @error('arrival_datetime') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Starting Mileage') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="starting_mileage" placeholder="{{ __('Enter Starting Mileage') }}" required />
                                @error('starting_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Ending Mileage') }}</label>
                                <input type="number" min="{{ $starting_mileage }}" step="any" class="form-control" wire:model.debounce.300ms="ending_mileage" placeholder="{{ __('Enter Ending Mileage') }}"  />
                                @error('ending_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                @if (!is_null($ending_mileage) && !is_null($starting_mileage))
                                    @if ($ending_mileage < $starting_mileage)
                                        <small style="color: red" >{{ __('Ending mileage cannot be less than Starting mileage') }}</small>
                                    @endif
                                @endif
                            </div>
                        </div>
                     </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Starting Mileage Image') }}<span class="required" style="color: red">*</span></label>
                                <input type="file" step="any" class="form-control" wire:model.debounce.300ms="starting_mileage_image" placeholder="{{ __('Upload Image') }}" required />
                                @error('starting_mileage_image') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Ending Mileage Image') }}</label>
                                <input type="file"  class="form-control" wire:model.debounce.300ms="ending_mileage_image" placeholder="{{ __('Upload Image') }}"  />
                                @error('ending_mileage_image') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                     </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Distance') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="distance" placeholder="{{ __('Trip Distance') }}" disabled required />
                                    @error('distance') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Notes') }}</label>
                                   <textarea class="form-control" wire:model.debounce.300ms="notes" cols="30" rows="4"></textarea>
                                    @error('notes') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="logEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Trip Log') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="country">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" wire:model.debounce.300ms="searchVehicle" placeholder="{{ __('Search Using: Vehicle Reg#, Vehicle Make, Vehicle Model...') }}" class="form-control" >
                       <select wire:model.debounce.300ms="selectedVehicle" class="form-control" required size="4">
                           <option value="">{{ __('Select Vehicle') }}</option>
                           @if (!is_null($selectedEmployee))
                                @foreach ($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}">{{ $vehicle->vehicle_make ? $vehicle->vehicle_make->name : "" }} {{ $vehicle->vehicle_model ? $vehicle->vehicle_model->name : "" }}{{ $vehicle->registration_number }}</option>
                                @endforeach
                           @endif                         
                       </select>
                        @error('selectedVehicle') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('From') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="from" placeholder="{{ __('Enter Current Location') }}" required />
                                @error('from') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('To') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="to" placeholder="{{ __('Enter Destination Location') }}" required />
                                @error('to') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>   
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Departure Date & Time') }}<span class="required" style="color: red">*</span></label>
                                <input type="datetime-local" class="form-control" wire:model.debounce.300ms="departure_datetime" placeholder="{{ __('Enter Departure Date & Time') }}" required />
                                @error('departure_datetime') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Arrival Date & Time') }}</label>
                                <input type="datetime-local" class="form-control" wire:model.debounce.300ms="arrival_datetime" placeholder="{{ __('Enter Destination Arrival Date & Time') }}" />
                                @error('arrival_datetime') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Starting Mileage') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="starting_mileage" placeholder="{{ __('Enter Starting Mileage') }}" required />
                                @error('starting_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Ending Mileage') }}</label>
                                <input type="number" min="{{ $starting_mileage }}" step="any" class="form-control" wire:model.debounce.300ms="ending_mileage" placeholder="{{ __('Enter Ending Mileage') }}"  />
                                @error('ending_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                @if (!is_null($ending_mileage) && !is_null($starting_mileage))
                                @if ($ending_mileage < $starting_mileage)
                                    <small style="color: red" >{{ __('Ending mileage cannot be less than Starting mileage') }}</small>
                                @endif
                            @endif
                            </div>
                        </div>
                     </div>
                     <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Starting Mileage Image') }}<span class="required" style="color: red">*</span></label>
                                <small>{{ __('Selected Image:') }}</small><img src="{{ asset('images/uploads/'.$selected_starting_mileage_image) }}" style="width:50%; height:50%" alt="">
                                <input type="file" step="any" class="form-control" wire:model.debounce.300ms="starting_mileage_image" placeholder="{{ __('Upload Image') }}" required />
                                @error('starting_mileage_image') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Ending Mileage Image') }}</label>
                                <small>{{ __('Selected Image:') }}</small><img src="{{ asset('images/uploads/'.$selected_ending_mileage_image) }}" style="width:50%; height:50%" alt="">
                                <input type="file"  class="form-control" wire:model.debounce.300ms="ending_mileage_image" placeholder="{{ __('Upload Image') }}"  />
                                @error('ending_mileage_image') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                     </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Distance') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="distance" placeholder="{{ __('Trip Distance') }}" disabled required />
                                    @error('distance') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Notes') }}</label>
                                   <textarea class="form-control" wire:model.debounce.300ms="notes" cols="30" rows="4"></textarea>
                                    @error('notes') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="logUpdateModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Update Trip Log') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="updateLog()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="country">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" wire:model.debounce.300ms="searchVehicle" placeholder="{{ __('Search Using: Vehicle Reg#, Vehicle Make, Vehicle Model...') }}" class="form-control" >
                       <select wire:model.debounce.300ms="selectedVehicle" class="form-control" required size="4">
                           <option value="">{{ __('Select Vehicle') }}</option>
                           @if (!is_null($selectedEmployee))
                                @foreach ($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}">{{ $vehicle->vehicle_make ? $vehicle->vehicle_make->name : "" }} {{ $vehicle->vehicle_model ? $vehicle->vehicle_model->name : "" }}{{ $vehicle->registration_number }}</option>
                                @endforeach
                           @endif                         
                       </select>
                        @error('selectedVehicle') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('From') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="from" placeholder="{{ __('Enter Current Location') }}" required />
                                @error('from') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('To') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="to" placeholder="{{ __('Enter Destination Location') }}" required />
                                @error('to') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>   
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Departure Date & Time') }}<span class="required" style="color: red">*</span></label>
                                <input type="datetime-local" class="form-control" wire:model.debounce.300ms="departure_datetime" placeholder="{{ __('Enter Departure Date & Time') }}" required />
                                @error('departure_datetime') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Arrival Date & Time') }}<span class="required" style="color: red">*</span></label>
                                <input type="datetime-local" class="form-control" wire:model.debounce.300ms="arrival_datetime" placeholder="{{ __('Enter Destination Arrival Date & Time') }}" required/>
                                @error('arrival_datetime') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Starting Mileage') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="starting_mileage" placeholder="{{ __('Enter Starting Mileage') }}" required />
                                @error('starting_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Ending Mileage') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" min="{{ $starting_mileage }}" step="any" class="form-control" wire:model.debounce.300ms="ending_mileage" placeholder="{{ __('Enter Ending Mileage') }}" required />
                                @error('ending_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                @if (isset($ending_mileage) && ($ending_mileage < $starting_mileage))
                                    <small style="color: red" >{{ __('Ending mileage cannot be less than Starting mileage') }}</small>
                                @endif
                                
                            </div>
                        </div>
                     </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Distance') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="distance" placeholder="{{ __('Trip Distance') }}" disabled required />
                                    @error('distance') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Notes') }}</label>
                                   <textarea class="form-control" wire:model.debounce.300ms="notes" cols="30" rows="4"></textarea>
                                    @error('notes') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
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

