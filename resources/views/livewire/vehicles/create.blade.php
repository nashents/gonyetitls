<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('Add New Vehicle') }}</h5>
                            </div>
                        </div>
                        <div class="panel-body">

                            <form wire:submit.prevent="store()" class="p-20" enctype="multipart/form-data">
                                <h5 class="underline mt-n">{{ __('Vehicle Info') }}</h5>
                               <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Transporters') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="transporter_id" class="form-control" required>
                                                <option value="">{{ __('Select Transporter') }}</option>
                                                @foreach ($transporters as $transporter)
                                                    <option value="{{$transporter->id}}">{{$transporter->name}}</option>
                                                @endforeach
                                            </select>
                                            <small>  <a href="{{ route('transporters.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Transporter') }}</a></small>
                                            @error('transporter_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                            @if ($fleetLimitReached)
                                                <div class="alert alert-danger" style="margin-top:10px">{{ $fleetLimitMessage }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="name">{{ __('Custom Ref') }}</label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="custom_ref" placeholder="{{ __('Enter Custom Reference #') }}"/>
                                            @error('custom_ref') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Vehicle Type') }}<span class="required" style="color: red">*</span></label>
                                       <select wire:model.debounce.300ms="vehicle_type_id" class="form-control" required >
                                           <option value="">{{ __('Select Vehicle Type') }}</option>
                                           @foreach ($vehicle_types as $vehicle_type)
                                               <option value="{{$vehicle_type->id}}">{{$vehicle_type->name}}</option>
                                           @endforeach
                                       </select>
                                       <small>  <a href="{{ route('vehicle_types.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vehicle Type') }}</a></small> 
                                            @error('vehicle_type_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Vehicle Group') }}</label>
                                       <select wire:model.debounce.300ms="vehicle_group_id" class="form-control" >
                                           <option value="">{{ __('Select Vehicle Group') }}</option>
                                           @foreach ($vehicle_groups as $vehicle_group)
                                               <option value="{{$vehicle_group->id}}">{{$vehicle_group->name}}</option>
                                           @endforeach
                                       </select>
                                       <small>  <a href="{{ route('vehicle_groups.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vehicle Group') }}</a></small> 
                                            @error('vehicle_group_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>


                                    <!-- /.col-md-6 -->
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="number">{{ __('Fleet Number') }}</label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="fleet_number" placeholder="{{ __('Enter Fleet Number') }}" >
                                            @error('fleet_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <!-- /.col-md-6 -->

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Vehicle Make') }}<span class="required" style="color: red">*</span></label>
                                       <select wire:model.debounce.300ms="selectedMake" class="form-control" required>
                                           <option value="">{{ __('Select Vehicle Make') }}</option>
                                           @foreach ($vehicle_makes as $vehicle_make)
                                               <option value="{{$vehicle_make->id}}">{{$vehicle_make->name}}</option>
                                           @endforeach
                                       </select>
                                       <small>  <a href="{{ route('vehicle_makes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vehicle Make') }}</a></small> 
                                            @error('selectedMake') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Vehicle Model') }}<span class="required" style="color: red">*</span></label>
                                       <select wire:model.debounce.300ms="vehicle_model_id" class="form-control" required>
                                           <option value="">{{ __('Select Vehicle Model') }}</option>
                                           @if (!is_null($selectedMake))
                                           @foreach ($vehicle_models as $vehicle_model)
                                               <option value="{{$vehicle_model->id}}">{{$vehicle_model->name}}</option>
                                           @endforeach
                                           @endif
                                       </select>
                                       <small>  <a href="{{ route('vehicle_models.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vehicle Model') }}</a></small> 
                                            @error('vehicle_model_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <!-- /.col-md-6 -->
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="number">{{ __('Registration Number') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="registration_number" placeholder="{{ __('Enter Vehicle Registration Number') }}" required >
                                            @error('registration_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <!-- /.col-md-6 -->

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="make">{{ __('Chasis Number') }}</label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="chasis_number" placeholder="{{ __('Enter Vehicle Chasis Number') }}" >
                                            @error('chasis_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="model">{{ __('Engine Number') }}</label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="engine_number" placeholder="{{ __('Enter Vehicle Engine Number') }}" >
                                            @error('engine_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <!-- /.col-md-6 -->
                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                         <div class="form-group">
                                            <label for="year">{{ __('Year') }}</label>
                                            <input type="number" min="1900" max="2099" step="1" class="form-control" wire:model.debounce.300ms="year" placeholder="{{ __('Enter Year') }}">
                                                @error('year') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                    </div>
                                    <!-- /.col-md-6 -->

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="color">{{ __('Color') }}</label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="color"  placeholder="{{ __('Enter Color') }}" >
                                            @error('color') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="color">{{ __('GVM') }}</label>
                                            <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="gvm"  placeholder="{{ __('Enter GVM in Kgs') }}" />
                                            @error('gvm') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="color">{{ __('NVM') }}</label>
                                            <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="nvm"  placeholder="{{ __('Enter NVM in Kgs') }}" />
                                            @error('nvm') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <!-- /.col-md-6 -->
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                         <div class="form-group">
                                            <label for="year">{{ __('Acquisition Date') }}</label>
                                            <input type="date" class="form-control" wire:model.debounce.300ms="start_date" placeholder="{{ __('Enter Purchase Date') }}">
                                                @error('start_date') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                    </div>
                                    <div class="col-md-6">
                                         <div class="form-group">
                                            <label for="year">{{ __('Dispose Date') }}</label>
                                            <input type="date" class="form-control" wire:model.debounce.300ms="end_date" placeholder="{{ __('Enter Dispose Date') }}">
                                                @error('end_date') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="color">{{ __('Number of wheels') }}</label>
                                            <input type="number" class="form-control" wire:model.debounce.300ms="no_of_wheels"  placeholder="{{ __('Enter No of Wheels') }}" />
                                            @error('no_of_wheels') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Manufacturer') }}</label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="manufacturer" placeholder="{{ __('Enter Manufacturer') }}" >
                                            @error('manufacturer') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="contact13">{{ __('Country of Origin') }}</label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="origin" placeholder="{{ __('Enter Country of origin') }}" >
                                            @error('origin') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <!-- /.col-md-6 -->
                                </div>
                                  <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="color">{{ __('Condition') }}</label>
                                           <select wire:model.debounce.300ms="condition" class="form-control" >
                                               <option value="">{{ __('Select Vehicle Condition') }}</option>
                                               <option value="new">{{ __('New') }}</option>
                                               <option value="second hand">{{ __('Second Hand') }}</option>
                                               <option value="accident damaged">{{ __('Accident Damaged') }}</option>
                                           </select>
                                            @error('condition') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="contact13">{{ __('Mileage') }}</label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="mileage" placeholder="{{ __('Enter vehicle mileage') }}" />
                                            @error('mileage') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="contact13">{{ __('Engine Hours') }}</label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="hours" placeholder="{{ __('Enter vehicle engine hours') }}" />
                                            @error('hours') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="number">{{ __('Fuel Type') }}</label>
                                           <select name="" class="form-control" wire:model.debounce.300ms="fuel_type" >
                                               <option value="">{{ __('Select Fuel Type') }}</option>
                                               <option value="petrol">{{ __('Petrol') }}</option>
                                               <option value="diesel">{{ __('Diesel') }}</option>
                                               <option value="unleaded">{{ __('Unleaded') }}</option>
                                               <option value="gas">{{ __('Gas') }}</option>
                                               <option value="electric">{{ __('Electric') }}</option>
                                           </select>
                                            @error('fuel_type') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="make">{{ __('Fuel Measurement') }}</label>
                                            <select name="" class="form-control" wire:model.debounce.300ms="fuel_measurement" >
                                                <option value="">{{ __('Select Measurement Type') }}</option>
                                                <option value="galon(us)">{{ __('Galon(US)') }}</option>
                                                <option value="galon(uk)">{{ __('Galon(UK)') }}</option>
                                                <option value="litres">{{ __('Litres') }}</option>
                                            </select>
                                            @error('fuel_measurement') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    
                                      <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="model">{{ __('Standard Fuel Consumption Empty (') }}<i>{{ __('Km/L') }}</i>) </label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="fuel_consumption_empty_standard" placeholder="{{ __('Fuel consumption of horse when empty Kilo per Litre') }}" >
                                            @error('fuel_consumption_empty_standard') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="model">{{ __('Standard Fuel Consumption Loaded (') }}<i>{{ __('Km/L') }}</i>) </label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="fuel_consumption_loaded_standard" placeholder="{{ __('Fuel consumption of horse when loaded Kilo per Litre') }}" >
                                            @error('fuel_consumption_loaded_standard') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="model">{{ __('Vehicle Image(s)') }}</label>
                                            <small style="color:red;">{{ __('Accepted image types: jpg , jpeg , png') }}</small>
                                            <input type="file" accept="image" wire:model.debounce.300ms="images" class="form-control" multiple>
                                            @error('images') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                                <h5 class="underline mt-n">{{ __('Upload Vehicle Documents (') }}<i>{{ __('Registration Books, Permits etc') }}</i>)</h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="title">{{ __('Title') }}</label>
                                            <input type="text" class="form-control"  wire:model.debounce.300ms="title.0" placeholder="{{ __('Enter Document Title') }}" >
                                            @error('title.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="file">{{ __('Upload File') }}</label>
                                            <input type="file" class="form-control"  wire:model.debounce.300ms="file.0" placeholder="{{ __('Upload File') }}" >
                                            @error('file.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="expiry_date">{{ __('Expiry Date') }}</label>
                                            <input type="date" class="form-control"  wire:model.debounce.300ms="expires_at.0" placeholder="{{ __('Expiry Date') }}" >
                                            @error('expires_at.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                        </div>
                                        @foreach ($inputs as $key => $value)
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="title">{{ __('Title') }}</label>
                                                    <input type="text" class="form-control"  wire:model.debounce.300ms="title.{{$value}}" placeholder="{{ __('Enter Document Title') }}" >
                                                    @error('title.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="file">{{ __('Upload File') }}</label>
                                                    <input type="file" class="form-control"  wire:model.debounce.300ms="file.{{$value}}" placeholder="{{ __('File Upload') }}" >
                                                    @error('file.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Expiry Date') }}</label>
                                                    <input type="date" class="form-control"  wire:model.debounce.300ms="expires_at.{{$value}}" placeholder="{{ __('Expiry Date') }}" >
                                                    @error('expires_at.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                                </div>
                                        @endforeach
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i> {{ __('Document') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="btn-group pull-right mt-10" >
                                           <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                                            <button type="submit" class="btn bg-success btn-wide btn-rounded" @if ($fleetLimitReached) disabled @endif> <i class="fa fa-save"></i>{{ __('Save') }}</button>
                                        </div>
                                    </div>
                                    </div>
                            </form>





                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>
                <!-- /.col-md-6 -->


            </div>

        </div>
        <!-- /.container-fluid -->
    </section>


</div>
