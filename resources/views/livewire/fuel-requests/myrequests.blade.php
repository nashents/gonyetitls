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
                                <center>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="float: right">
                                        <a class="dashboard-stat-2 bg-primary" href="#">
                                            <div class="stat-content">
                                                <span class="name">{{$fuel_balance ? $fuel_balance  : "No fuel allocation found"}}</span>
                                            </div>
                                            <span class="stat-footer"><i class="fa fa-arrow-up color-success"></i> {{ __('FUEL BALANCE') }}</span>
                                        </a>
                                        <!-- /.dashboard-stat-2 -->
                                    </div>
                                </center>

                            </div>
                             <div class="panel-title">
                                <div class="row">
                                
                                <div class="col-lg-3">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                            {{ __('Filter By') }}
                                        </span>
                                    <select wire:model.debounce.300ms="fuel_request_filter" class="form-control" aria-label="..." >
                                        <option value="created_at">{{ __('Fuel Request Created At') }}</option>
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
                             <a href="" data-toggle="modal" data-target="#fuel_requestModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Fuel Request') }}</a>
                           
                            </div>
                            
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-5" style="float: right;">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search fuel requests....') }}">
                                </div>   
                            </div>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>

                                    <th class="th-sm">{{ __('Request#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Employee') }}
                                    </th>
                                    <th class="th-sm">
                                        {{ __('RequestFor') }}
                                    </th>
                                    <th class="th-sm">{{ __('Fuel Type') }}
                                    </th>
                                    <th class="th-sm">{{ __('Qty') }}
                                    </th>
                                    <th class="th-sm">{{ __('Reason') }}
                                    </th>
                                    <th class="th-sm">Auth
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($fuel_requests))
                                    <tbody>
                                        @forelse ($fuel_requests as $fuel_request)
                                            <tr wire:key="{{ '84392f-95-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($fuel_request->id ?? '') }}">
                                                <td>
                                                    {{$fuel_request->request_number}} <br>
                                                   <small class="text-muted">
                                                        <strong>{{ __('CreatedBy:') }}</strong> {{$fuel_request->user?->name}} {{$fuel_request->user?->surname}} <br>
                                                        <strong>{{ __('CreatedOn:') }}</strong> {{$fuel_request->created_at}}<br>
                                                        @if ($fuel_request->allocation)
                                                            <strong>{{ __('Allocation#:') }}</strong>{{ucfirst($fuel_request->allocation ? $fuel_request->allocation->allocation_number : "")}}
                                                        @endif
                                                    </small>
                                                </td>
                                                <td>{{ucfirst($fuel_request->employee->name)}} {{ucfirst($fuel_request->employee->surname)}}</td>
                                                <td>
                                                    @if ($fuel_request->horse)
                                                         Horse | {{$fuel_request->horse ? $fuel_request->horse->identifier_label : ""}}
                                                    @elseif($fuel_request->vehicle)
                                                         Vehicle | {{ $fuel_request->vehicle ? $fuel_request->vehicle->identifier_label : "" }}
                                                    @elseif($fuel_request->asset)
                                                         Asset | {{$fuel_request->asset->product->brand ? $fuel_request->asset->product->brand->name : ""}} {{$fuel_request->asset->product ? $fuel_request->asset->product->name : ""}}
                                                    @else
                                                        Other
                                                    @endif
                                                </td>
                                                <td>{{$fuel_request->fuel_type}}</td>
                                                <td>{{$fuel_request->quantity ? $fuel_request->quantity."Litres" : ""}}</td>
                                                <td>{{$fuel_request->reason }}</td>
                                                <td>
                                                    <span class="badge bg-{{($fuel_request->authorization == 'approved') ? 'success' : (($fuel_request->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($fuel_request->authorization == 'approved') ? 'approved' : (($fuel_request->authorization == 'rejected') ? 'rejected' : 'pending') }}</span>
                                                    @if ($fuel_request->authorized_by_id)
                                                        @php
                                                            $user = App\Models\User::find($fuel_request->authorized_by_id);
                                                        @endphp
                                                        <br>
                                                        <small style="background-color: orange"><strong >{{ __('AuthBy:') }} </strong> {{$user?->name}} {{$user?->surname}}</small>  
                                                    @endif
                                                    @if ($fuel_request->authorization_date)
                                                        <br>
                                                        <small style="background-color: orange"><strong >{{ __('Date:') }} </strong> {{$fuel_request->authorization_date}}</small>  
                                                    @endif
                                                    @if ($fuel_request->authorization_comments)
                                                        <br>
                                                        <small style="background-color: orange"><strong >{{ __('Comments:') }} </strong> {{$fuel_request->authorization_comments}}</small>  
                                                    @endif 
                                                </td>
                                                <td class="w-10 line-height-35 table-dropdown">
                                                    <div class="dropdown">
                                                        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-bars"></i>
                                                            <span class="caret"></span>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            @if ($fuel_request->status == "pending")
                                                                <li><a href="#"  wire:click.prevent="edit({{$fuel_request->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                                <li><a href="#" wire:click.prevent="delete({{$fuel_request->id}})" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                            @endif
                                                            
                                                        </ul>
                                                    </div>
                                                   
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8">
                                                    <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                        {{ __('No Fuel Requests Found ....') }}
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
                                    @if (isset($fuel_requests))
                                        {{ $fuel_requests->links() }} 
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                    <center> <strong>{{ __('Are you sure you want to delete this Fuel Request?') }}</strong> </center>
                </div>
                <form wire:submit.prevent="destroy()" >
                    <div class="modal-footer no-border">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button type="submit" class="btn bg-black btn-wide btn-rounded" ><i class="fa fa-trash"></i>{{ __('Delete') }}</button>
                        </div>
                        <!-- /.btn-group -->
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="fuel_requestModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Fuel Request') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="mb-10">
                        <input type="checkbox" wire:model.debounce.300ms="from_allocation"   class="line-style" />
                        <label for="one" class="radio-label">{{ __('Generate request from allocation') }}</label>
                        @error('from_allocation') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                    @if ($from_allocation)
                        <div class="form-group">
                            <label for="request_type">{{ __('Allocations') }}<span class="required" style="color: red">*</span></label>
                            <select wire:model.debounce.300ms="selectedAllocation" class="form-control" required>
                                <option value="">{{ __('Select Allocation') }}</option>
                                @foreach ($allocations as $allocation)
                                <option value="{{ $allocation->id }}">{{ $allocation->allocation_number }} {{ $allocation->fuel_type }} {{ $allocation->quantity }}L  Expires On: {{ $allocation->expiry_date }}</option>
                                @endforeach
                            </select>
                            @error('selectedAllocation') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fuel_type">{{ __('Fuel Type') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="fuel_type" class="form-control" required disabled>
                                    <option value="">{{ __('Select Fuel Type') }}</option>
                                    <option value="Petrol">{{ __('Petrol') }}</option>
                                    <option value="Diesel">{{ __('Diesel') }}</option>
                                </select>
                                    @error('fuel_type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quantity">{{ __('Quantity') }}<span class="required" style="color: red">*</span></label>
                                    @if (isset($fuel_balance))
                                    <input type="number" step="any" min="0" max="{{$fuel_balance}}"  class="form-control" wire:model.debounce.300ms="quantity" placeholder="Enter quantity below or equal to {{$fuel_balance}} Litres" required >  
                                    @else
                                    <input type="number" step="any" min="0"   class="form-control" wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Quantity') }}" required >  
                                    @endif
                                
                                    @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-md-6">
                                
                            </div>
                            <div class="col-md-6">
                                <label for="gender">{{ __('Fuel request for?') }}<span class="required" style="color: red">*</span></label>
                                <div class="mb-10">
                                    <input type="radio" wire:model.debounce.300ms="category" value="Horse"  class="line-style" required  />
                                    <label for="one" class="radio-label">{{ __('Horse') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="category" value="Vehicle"  class="line-style" />
                                    <label for="one" class="radio-label">{{ __('Vehicle') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="category" value="Asset"  class="line-style"  />
                                    <label for="one" class="radio-label">{{ __('Asset') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="category" value="Other"  class="line-style"  />
                                    <label for="one" class="radio-label">{{ __('Other') }}</label>
                                </div>  
                                @error('category') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="request_type">{{ __('Employees') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="selectedEmployee" class="form-control" required disabled>
                                        <option value="">{{ __('Select Employee') }}</option>
                                        @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}">{{ $employee->name }} {{ $employee->surname }}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedEmployee') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                @if ($category == "Horse")
                                    <div class="form-group">
                                        <label for="horses">{{ __('Horses') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="selectedHorse" class="form-control" required>
                                            <option value="">{{ __('Select Horse') }}</option>
                                            @foreach ($horses as $horse)
                                                <option value="{{$horse->id}}">{{$horse->identifier_label}}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedHorse') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @elseif($category == "Vehicle")
                                    <div class="form-group">
                                        <label for="vehicles">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="selectedVehicle" class="form-control" required>
                                            <option value="">{{ __('Select Vehicle') }}</option>
                                            @foreach ($vehicles as $vehicle)
                                                <option value="{{$vehicle->id}}"> {{$vehicle->identifier_label}} </option>
                                            @endforeach
                                        </select>
                                        @error('selectedVehicle') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @elseif($category == "Vehicle")
                                    <div class="form-group">
                                        <label for="drivers">{{ __('Assets') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="asset_id" class="form-control" required >
                                            <option value="">{{ __('Select Asset') }}</option>
                                            @if (!is_null($selectedCategory))
                                            @foreach ($assets as $asset)
                                                <option value="{{$asset->id}}">{{$asset->product->brand ? $asset->product->brand->name : ""}} {{$asset->product ? $asset->product->name : ""}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                        @error('asset_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fuel_type">{{ __('Fuel Type') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="fuel_type" class="form-control" required >
                                    <option value="">{{ __('Select Fuel Type') }}</option>
                                    <option value="Petrol">{{ __('Petrol') }}</option>
                                    <option value="Diesel">{{ __('Diesel') }}</option>
                                </select>
                                    @error('fuel_type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quantity">{{ __('Quantity') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" min="0"   class="form-control" wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Quantity') }}" required >  
                                    @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="quantity">{{ __('Reason for request?') }}<span class="required" style="color: red">*</span></label>
                            <textarea class="form-control" wire:model.debounce.300ms="reason"  cols="30" rows="2" placeholder="Explain why you want fuel?"></textarea>
                            @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    @endif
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="fuel_requestEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Edit Fuel Request') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                    <div class="mb-10">
                        <input type="checkbox" wire:model.debounce.300ms="from_allocation"   class="line-style" />
                        <label for="one" class="radio-label">{{ __('Generate request from allocation') }}</label>
                        @error('from_allocation') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                    @if ($from_allocation)
                        <div class="form-group">
                            <label for="request_type">{{ __('Allocations') }}<span class="required" style="color: red">*</span></label>
                            <select wire:model.debounce.300ms="selectedAllocation" class="form-control" required>
                                <option value="">{{ __('Select Allocation') }}</option>
                                @foreach ($allocations as $allocation)
                                <option value="{{ $allocation->id }}">{{ $allocation->allocation_number }} {{ $allocation->fuel_type }} {{ $allocation->quantity }}L  Expires On: {{ $allocation->expiry_date }}</option>
                                @endforeach
                            </select>
                            @error('selectedAllocation') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fuel_type">{{ __('Fuel Type') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="fuel_type" class="form-control" required disabled>
                                    <option value="">{{ __('Select Fuel Type') }}</option>
                                    <option value="Petrol">{{ __('Petrol') }}</option>
                                    <option value="Diesel">{{ __('Diesel') }}</option>
                                </select>
                                    @error('fuel_type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quantity">{{ __('Quantity') }}<span class="required" style="color: red">*</span></label>
                                    @if (isset($fuel_balance))
                                    <input type="number" step="any" min="0" max="{{$fuel_balance}}"  class="form-control" wire:model.debounce.300ms="quantity" placeholder="Enter quantity below or equal to {{$fuel_balance}} Litres" required >  
                                    @else
                                    <input type="number" step="any" min="0"   class="form-control" wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Quantity') }}" required >  
                                    @endif
                                
                                    @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-md-6">
                                
                            </div>
                            <div class="col-md-6">
                                <label for="gender">{{ __('Fuel request for?') }}<span class="required" style="color: red">*</span></label>
                                <div class="mb-10">
                                    <input type="radio" wire:model.debounce.300ms="category" value="Horse"  class="line-style" required  />
                                    <label for="one" class="radio-label">{{ __('Horse') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="category" value="Vehicle"  class="line-style" />
                                    <label for="one" class="radio-label">{{ __('Vehicle') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="category" value="Asset"  class="line-style"  />
                                    <label for="one" class="radio-label">{{ __('Asset') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="category" value="Other"  class="line-style"  />
                                    <label for="one" class="radio-label">{{ __('Other') }}</label>
                                </div>  
                                @error('category') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="request_type">{{ __('Employees') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="selectedEmployee" class="form-control" required disabled>
                                        <option value="">{{ __('Select Employee') }}</option>
                                        @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}">{{ $employee->name }} {{ $employee->surname }}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedEmployee') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                @if ($category == "Horse")
                                    <div class="form-group">
                                        <label for="horses">{{ __('Horses') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="selectedHorse" class="form-control" required>
                                            <option value="">{{ __('Select Horse') }}</option>
                                            @foreach ($horses as $horse)
                                                <option value="{{$horse->id}}">{{$horse->identifier_label}}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedHorse') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @elseif($category == "Vehicle")
                                    <div class="form-group">
                                        <label for="vehicles">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="selectedVehicle" class="form-control" required>
                                            <option value="">{{ __('Select Vehicle') }}</option>
                                            @foreach ($vehicles as $vehicle)
                                                <option value="{{$vehicle->id}}"> {{$vehicle->identifier_label}} </option>
                                            @endforeach
                                        </select>
                                        @error('selectedVehicle') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @elseif($category == "Vehicle")
                                    <div class="form-group">
                                        <label for="drivers">{{ __('Assets') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="asset_id" class="form-control" required >
                                            <option value="">{{ __('Select Asset') }}</option>
                                            @if (!is_null($selectedCategory))
                                            @foreach ($assets as $asset)
                                                <option value="{{$asset->id}}">{{$asset->product->brand ? $asset->product->brand->name : ""}} {{$asset->product ? $asset->product->name : ""}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                        @error('asset_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fuel_type">{{ __('Fuel Type') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="fuel_type" class="form-control" required >
                                    <option value="">{{ __('Select Fuel Type') }}</option>
                                    <option value="Petrol">{{ __('Petrol') }}</option>
                                    <option value="Diesel">{{ __('Diesel') }}</option>
                                </select>
                                    @error('fuel_type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quantity">{{ __('Quantity') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" min="0"   class="form-control" wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Quantity') }}" required >  
                                    @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="quantity">{{ __('Reason for request?') }}<span class="required" style="color: red">*</span></label>
                            <textarea class="form-control" wire:model.debounce.300ms="reason"  cols="30" rows="2" placeholder="Explain why you want fuel?"></textarea>
                            @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    @endif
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

