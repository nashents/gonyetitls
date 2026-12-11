<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="panel">
                        <div class="panel-body">
                            <form wire:submit.prevent="update()" >
                                <h5 class="underline mt-30">{{ __('Inspection For ?') }}</h5>
                                <div class="mb-10">
                                    <input type="radio" wire:model.debounce.300ms="type" value="Horse"  class="line-style"  />
                                    <label for="one" class="radio-label">{{ __('Horse') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="type" value="Trailer"  class="line-style"  />
                                    <label for="one" class="radio-label">{{ __('Trailer') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="type" value="Vehicle"  class="line-style" />
                                    <label for="one" class="radio-label">{{ __('Vehicle') }}</label>
                                   
                                </div>       
                       
                                <hr>  
                                @if (!is_null($type))
                                    @if ($type == "Horse")
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('Horses') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="horse_id" required>
                                                    <option value="">{{ __('Select Horse') }}</option>
                                                    @foreach ($horses as $horse)
                                                        <option value="{{ $horse->id }}">{{ $horse->registration_number }} | {{ $horse->horse_make ? $horse->horse_make->name : "" }} {{ $horse->horse_model ? $horse->horse_model->name : "" }} </option>
                                                    @endforeach
                                                </select>
                                                @error('horse_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('Mileage') }}<span class="required" style="color: red">*</span></label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="mileage" placeholder="{{ __('Enter Odometer Mileage') }}" required >
                                                @error('mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('Driver') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="driver_id" required>
                                                    <option value="">{{ __('Select Driver') }}</option>
                                                    @foreach ($drivers as $driver)
                                                        <option value="{{ $driver->id }}">{{ $driver->employee ? $driver->employee->name : ""}} {{$driver->employee ? $driver->employee->surname : ""}}</option>
                                                    @endforeach
                                                </select>
                                                @error('driver_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                    @elseif ($type == "Vehicle")
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="vehicle_id" required>
                                                    <option value="">{{ __('Select Vehicle') }}</option>
                                                    @foreach ($vehicles as $vehicle)
                                                        <option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }} | {{ $vehicle->vehicle_make ? $vehicle->vehicle_make->name : "" }} {{ $vehicle->vehicle_model ? $vehicle->vehicle_model->name : "" }} </option>
                                                    @endforeach
                                                </select>
                                                @error('vehicle_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('Mileage') }}<span class="required" style="color: red">*</span></label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="mileage" placeholder="{{ __('Enter Odometer Mileage') }}" required>
                                                @error('mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('Employee') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="employee_id" required>
                                                    <option value="">{{ __('Select Employee') }}</option>
                                                    @foreach ($employees as $employee)
                                                        <option value="{{ $employee->id }}">{{ $employee->name}} {{ $employee->surname}}</option>
                                                    @endforeach
                                                </select>
                                                @error('employee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                    @elseif ($type == "Trailer")
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('Trailers') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="trailer_id" required>
                                                    <option value="">{{ __('Select Trailer') }}</option>
                                                    @foreach ($trailers as $trailer)
                                                        <option value="{{ $trailer->id }}"> {{ $trailer->registration_number }} | {{ $trailer->make}} {{ $trailer->model }} </option>
                                                    @endforeach
                                                </select>
                                                @error('trailer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('Mileage') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="mileage" placeholder="{{ __('Enter Odometer Mileage') }}" >
                                                @error('mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('Driver') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="driver_id" required>
                                                    <option value="">{{ __('Select Driver') }}</option>
                                                    @foreach ($drivers as $driver)
                                                        <option value="{{ $driver->id }}">{{ $driver->employee ? $driver->employee->name : ""}} {{$driver->employee ? $driver->employee->surname : ""}}</option>
                                                    @endforeach
                                                </select>
                                                @error('driver_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                @endif
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">{{ __('Checklists') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="selectedChecklistCategory" required>
                                                    <option value="">{{ __('Select Checklist') }}</option>
                                                    @foreach ($checklist_categories as $checklist_categories)
                                                        <option value="{{ $checklist_categories->id }}">{{ $checklist_categories->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('selectedChecklistCategory') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">{{ __('Inspection Date') }}<span class="required" style="color: red">*</span></label>
                                                <input type="datetime-local" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Date') }}" required>
                                                @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                      
                                    </div>
                            
                                @if (!is_null($selectedChecklistCategory))
                                <small> <a href="{{ route('checklist_categories.show',$selectedChecklistCategory) }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('Add items to checklist') }} </a></small><a href="#" wire:click.prevent="refresh('checklist_categories')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>  <br> 
                                <div  style="height: 500px; overflow: auto">
                                        @if ($checklist_category->name != "Tyre Inspection")

                                <table id="inspectionsTable" class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <caption><strong>{{$checklist_category->name}}</strong></caption>
                                    <thead >
                                     <tr>
                                        <th class="th-sm">{{ __('Item') }}
                                        </th>
                                        <th class="th-sm">{{ __('Actions') }}
                                        </th>
                                      </tr>
                                    </thead>
                
                                    <tbody>
                                       @foreach ($category_checklists as $key => $category_checklist)
                                        
                                      <tr>
                                        <td>{{$category_checklist->checklist_sub_category ? $category_checklist->checklist_sub_category->name : ""}} {{$category_checklist->checklist_item ? $category_checklist->checklist_item->name : ""}} <small>(<strong>{{$category_checklist->condition}}</strong>)</small>
                                            <input type="hidden" wire:model.debounce.300ms="checklist_item_id.{{$category_checklist->id}}" value="{{$category_checklist->checklist_item->id}}">
                                            
                                         <br>
                                         <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Observations') }}</label>
                                           <textarea  wire:model.debounce.300ms="comments.{{$category_checklist->id}}" wire:key="{{ $category_checklist->id }}" class="form-control" cols="15" rows="3"></textarea>
                                        </div>
                                        </td>
                                        <td>
                                            <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="status.{{$category_checklist->id}}" wire:key="{{ $category_checklist->id }}" value="{{$yes}}"  class="line-style" required/>
                                                <label for="one" class="radio-label">{{ __('Yes') }}</label>
                                            </div>
                                            <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="status.{{$category_checklist->id}}"wire:key="{{ $category_checklist->id }}"  value="{{$no}}" class="line-style" required/>
                                                <label for="three" class="radio-label">{{ __('No') }}</label>
                                            </div>
                                        </td>
                 
                                      </tr>
                
                                      @endforeach
                                    </tbody>
                
                                  </table>

                                @else
                                    <!--
                                        This is the table for all tyre inspections
                                    -->
                                    
                                    <table id="inspectionsTable" class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <caption><strong>{{$checklist_category->name}}</strong></caption>
                                    <thead >
                                     <tr>
                                        <th class="th-sm" style="width: 15%;">{{ __('Tyre') }}
                                        </th>
                                        <th class="th-sm" style="width: 7%;">{{ __('Depth') }}
                                        </th>
                                        <th class="th-sm" style="width: 7%;">{{ __('PSI') }}
                                        </th>
                                         <th class="th-sm" style="width: 8%;">{{ __('Wear') }}
                                        </th>
                                        <th class="th-sm" style="width: 8%;">{{ __('Sidewall') }}
                                        </th>
                                        <th class="th-sm" style="width: 8%;">{{ __('Valve') }}
                                        </th>
                                        <th class="th-sm" style="width: 10%;">{{ __('Nuts Torqued') }}
                                        </th>
                                        <th class="th-sm" style="width: 7%;">{{ __('Axle') }}
                                        </th>
                                        <th class="th-sm" style="width: 10%;">{{ __('Rim') }}
                                        </th>
                                        <th class="th-sm" style="width: 7%;">{{ __('Rating') }}
                                        </th>
                                        <th class="th-sm" style="width: 10%;">{{ __('Actions') }}
                                        </th>
                                      </tr>
                                    </thead>
                
                                    <tbody>
                                        @if (isset($tyre_assignments))
                                            
                                       
                                       @foreach ($tyre_assignments as $key => $tyre_assignment)
                                        
                                      <tr>
                                        <td>
                                            <strong>{{$tyre_assignment->tyre->product ? $tyre_assignment->tyre->product->name : ""}} {{$tyre_assignment->tyre->product->brand ? $tyre_assignment->tyre->product->brand->name : ""}} {{$tyre_assignment->tyre->serial_number}}</strong> <br> {{$tyre_assignment->axle}} {{$tyre_assignment->position}}
                                            <input type="hidden" wire:model.debounce.300ms="tyre_id.{{$tyre_assignment->id}}" value="{{$tyre_assignment->tyre->id}}">
                                            <input type="hidden" wire:model.debounce.300ms="tyre_assignment_id.{{$tyre_assignment->id}}" value="{{$tyre_assignment->id}}">
                                         <br>
                                         <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Notes') }}</label>
                                           <textarea  wire:model.debounce.300ms="notes.{{$tyre_assignment->id}}" wire:key="{{$tyre_assignment->id}}" class="form-control" cols="15" rows="3"></textarea>
                                        </div>
                                        </td>
                                        <td>
                                            <div class="form-group">
                                                <input type="number" step="any" wire:model.debounce.300ms="tread_depth_mm.{{$tyre_assignment->id}}" wire:key="{{$tyre_assignment->id}}" class="form-control">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-group">
                                                <input type="number" step="any" wire:model.debounce.300ms="pressure_psi.{{$tyre_assignment->id}}" wire:key="{{$tyre_assignment->id}}" class="form-control">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-group">
                                                <select wire:model.debounce.300ms="wear_pattern.{{$tyre_assignment->id}}" wire:key="{{$tyre_assignment->id}}" class="form-control">
                                                    <option value="" disabled>{{ __('Select Wear Pattern') }}</option>
                                                    <option value="Even">{{ __('Even') }}</option>
                                                    <option value="Inner Edge">{{ __('Inner Edge') }}</option>
                                                    <option value="Outer Edge">{{ __('Outer Edge') }}</option>
                                                    <option value="Center">{{ __('Center') }}</option>
                                                    <option value="Cupping">{{ __('Cupping') }}</option>
                                                    <option value="Feathering">{{ __('Feathering') }}</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-group">
                                                <select wire:model.debounce.300ms="sidewall_damage.{{$tyre_assignment->id}}" wire:key="{{$tyre_assignment->id}}" class="form-control">
                                                    <option value="" disabled>{{ __('Select Sidewall Damage') }}</option>
                                                    <option value="None">{{ __('None') }}</option>
                                                    <option value="Cuts">{{ __('Cuts') }}</option>
                                                    <option value="Bulges">{{ __('Bulges') }}</option>
                                                    <option value="Cracks">{{ __('Cracks') }}</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td>
                                           <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="valve_ok.{{$tyre_assignment->id}}" wire:key="{{ $tyre_assignment->id }}" value="1"  class="line-style" required/>
                                                <label for="one" class="radio-label">{{ __('Tight') }}</label>
                                            </div>
                                            <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="valve_ok.{{$tyre_assignment->id}}"wire:key="{{ $tyre_assignment->id }}"  value="0" class="line-style" required/>
                                                <label for="three" class="radio-label">{{ __('Leaking') }}</label>
                                            </div> 
                                        </td>
                                        <td>
                                           <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="wheel_nuts_torqued.{{$tyre_assignment->id}}" wire:key="{{ $tyre_assignment->id }}" value="1"  class="line-style" required/>
                                                <label for="one" class="radio-label">{{ __('Yes') }}</label>
                                            </div>
                                            <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="wheel_nuts_torqued.{{$tyre_assignment->id}}"wire:key="{{ $tyre_assignment->id }}"  value="0" class="line-style" required/>
                                                <label for="three" class="radio-label">{{ __('No') }}</label>
                                            </div> 
                                        </td>
                                        <td>
                                           <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="axle_match.{{$tyre_assignment->id}}" wire:key="{{ $tyre_assignment->id }}" value="1"  class="line-style" required/>
                                                <label for="one" class="radio-label">{{ __('Yes') }}</label>
                                            </div>
                                            <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="axle_match.{{$tyre_assignment->id}}"wire:key="{{ $tyre_assignment->id }}"  value="0" class="line-style" required/>
                                                <label for="three" class="radio-label">{{ __('No') }}</label>
                                            </div> 
                                        </td>
                                        <td>
                                             <div class="form-group">
                                                <select wire:model.debounce.300ms="rim_condition.{{$tyre_assignment->id}}" wire:key="{{$tyre_assignment->id}}" class="form-control">
                                                    <option value="" disabled>{{ __('Select Sidewall Damage') }}</option>
                                                    <option value="OK">OK</option>
                                                    <option value="Bent">{{ __('Bent') }}</option>
                                                    <option value="Cracked">{{ __('Cracked') }}</option>
                                                    <option value="Rusty">{{ __('Rusty') }}</option>
                                                </select>
                                            </div>
                                        </td>
                                         <td>
                                           <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="rating.{{$tyre_assignment->id}}" wire:key="{{ $tyre_assignment->id }}" value="1"  class="line-style" required/>
                                                <label for="one" class="radio-label">1</label>
                                            </div>
                                            <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="rating.{{$tyre_assignment->id}}"wire:key="{{ $tyre_assignment->id }}"  value="2" class="line-style" required/>
                                                <label for="three" class="radio-label">2</label>
                                            </div> 
                                            <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="rating.{{$tyre_assignment->id}}"wire:key="{{ $tyre_assignment->id }}"  value="3" class="line-style" required/>
                                                <label for="three" class="radio-label">3</label>
                                            </div> 
                                            <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="rating.{{$tyre_assignment->id}}"wire:key="{{ $tyre_assignment->id }}"  value="4" class="line-style" required/>
                                                <label for="three" class="radio-label">4</label>
                                            </div> 
                                            <div class="mb-10">
                                                <input type="radio" wire:model.debounce.300ms="rating.{{$tyre_assignment->id}}"wire:key="{{ $tyre_assignment->id }}"  value="5" class="line-style" required/>
                                                <label for="three" class="radio-label">5</label>
                                            </div> 
                                        </td>
                                        <td>
                                             <div class="form-group">
                                                <select wire:model.debounce.300ms="action_required.{{$tyre_assignment->id}}" wire:key="{{$tyre_assignment->id}}" class="form-control">
                                                    <option value="" disabled>{{ __('Select Action') }}</option>
                                                    <option value="None">{{ __('None') }}</option>
                                                    <option value="Rotate">{{ __('Rotate') }}</option>
                                                    <option value="Repair">{{ __('Repair') }}</option>
                                                    <option value="Replace">{{ __('Replace') }}</option>
                                                </select>
                                            </div>
                                        </td>
                                       
                 
                                      </tr>
                
                                      @endforeach
                                       @endif
                                    </tbody>
                
                                  </table>
                                    @endif
                                </div>
                                 
                                  @endif
            
                                  <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">{{ __('Overal Inspection Remarks') }}</label>
                                            <textarea class="form-control" wire:model.debounce.300ms="description" cols="30" rows="4" placeholder="Enter Remarks"></textarea>
                                            @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">{{ __('Next Inspection Date') }}</label>
                                            <input type="datetime-local" class="form-control" wire:model.debounce.300ms="next_inspection_at" placeholder="{{ __('Date') }}">
                                            @error('next_inspection_at') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                               
                               
                            <div class="modal-footer">
                                <div class="btn-group" role="group">
                                    <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                                    <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
                                </div>
                                <!-- /.btn-group -->
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
                <!-- /.col-md-6 -->


            </div>

        </div>
        <!-- /.container-fluid -->
    </section>


</div>
