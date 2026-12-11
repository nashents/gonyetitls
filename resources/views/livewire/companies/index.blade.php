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
                                <a href="" data-toggle="modal" data-target="#companyModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Company') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">


                            <table id="companiesTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Types') }}
                                    </th>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('Phonenumber') }}
                                    </th>
                                    <th class="th-sm">Email
                                    </th>
                                    <th class="th-sm">{{ __('Pin') }}
                                    </th>
                                    <th class="th-sm">{{ __('Address') }}
                                    </th>
                                    <th class="th-sm">{{ __('Fleet') }}
                                    </th>
                                    <th class="th-sm">{{ __('Expiry') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if ($companies->count()>0)
                                <tbody>
                                    @foreach ($companies as $company)
                                  <tr wire:key="{{ '565f5d-46-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($company->id ?? '') }}">
                                    <td>{{ $company->company_types->pluck('name')->implode(', ') ?: $company->type }}</td>
                                    <td>{{$company->name}}</td>
                                    <td>{{$company->phonenumber}}</td>
                                    <td>{{$company->email}}</td>
                                    <td>{{$company->pin}}</td>
                                    <td>{{$company->street_address}} {{$company->suburb}} {{$company->city ? ", ".$company->city : ""}} {{$company->country ? $company->country : ""}}</td>
                                    <td>
                                        @if ($company->fleet_transporters->isNotEmpty())
                                            @php
                                                $fleet = $company->fleet_transporters;
                                                $fleetTotal = fn ($t) => $t->horses_count + $t->vehicles_count + ($company->countsTrailersInFleet() ? $t->trailers_count : 0);
                                                $ownTotal = $fleet->where('fleet_type', \App\Models\Transporter::FLEET_OWN)->sum($fleetTotal);
                                                $managedFleet = $fleet->where('fleet_type', \App\Models\Transporter::FLEET_MANAGED);
                                            @endphp
                                            <span title="Own fleet + managed transporters{{ $managedFleet->isNotEmpty() ? ': '.$managedFleet->pluck('name')->implode(', ') : '' }}">
                                                <span class="badge bg-primary">{{ $fleet->sum('horses_count') }} Horses</span>
                                                <span class="badge bg-info">{{ $fleet->sum('vehicles_count') }} Vehicles</span>
                                                <span class="badge bg-secondary">{{ $fleet->sum('trailers_count') }} Trailers</span>
                                            </span>
                                            <small class="d-block text-muted">{{ __('Own') }} {{ $ownTotal }} · Managed {{ $managedFleet->sum($fleetTotal) }} · Total {{ $fleet->sum($fleetTotal) }}</small>
                                        @else
                                            <span class="text-muted">{{ __('No default transporter') }}</span>
                                        @endif
                                    </td>
                                    <td>{{$company->expiry_date}}</td>
                                    <td><span class="badge bg-{{$company->status == 1 ? "success" : "danger"}}">{{$company->status == 1 ? "Active" : "Suspended"}}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{ route('companies.show',$company->id) }}"  ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                <li><a href="#"  wire:click="edit({{$company->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                @if (Auth::user()->is_admin())
                                                    @if ($company->status == 1)
                                                        <li><a href="#" onclick="confirm('Suspend {{ addslashes($company->name) }}? Its users will be logged out and unable to sign in.') || event.stopImmediatePropagation()" wire:click.prevent="toggleStatus({{$company->id}})" ><i class="fa fa-ban color-danger"></i> {{ __('Suspend') }}</a></li>
                                                    @else
                                                        <li><a href="#" wire:click.prevent="toggleStatus({{$company->id}})" ><i class="fa fa-check-circle color-success"></i> {{ __('Activate') }}</a></li>
                                                    @endif
                                                @endif
                                                <li><a href="#" data-toggle="modal" data-target="#companyDeleteModal{{ $company->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('companies.delete')
                                </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                              </table>
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.row -->

        </div>
        <!-- /.container-fluid -->
    </section>
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="companyModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-plus"></i> {{ __('Create Company') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >

               <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                           <input type="text" wire:model.debounce.300ms="name" class="form-control" placeholder="{{ __('Enter Company Name') }}" required>
                            @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="exampleInputEmail1">{{ __('Types') }}<span class="required" style="color: red">*</span></label>
                            <div>
                                @foreach ($companyTypes as $companyType)
                                    @if ($companyType->name != 'Admin' || Auth::user()->is_admin())
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" wire:model="selected_company_type_ids" value="{{ $companyType->id }}">
                                                {{ $companyType->name == 'Rental' ? 'Car Rental' : $companyType->name }}
                                            </label>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            @error('selected_company_type_ids') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                @php
                    $isTransporterSelected = $companyTypes->firstWhere('name', 'Transporter') && in_array($companyTypes->firstWhere('name', 'Transporter')->id, $selected_company_type_ids);
                @endphp
                @if (Auth::user()->is_admin())
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="exampleInputEmail1">{{ __('Currencies') }}<span class="required" style="color: red">*</span></label>
                            <select wire:model.debounce.300ms="license_currency_id" class="form-control" required>
                                <option value="">{{ __('Select Currency') }}</option>
                                @foreach ($currencies as $currency)
                                <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                @endforeach

                            </select>
                            @error('license_currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="exampleInputEmail1">{{ __('Plan') }}<span class="required" style="color: red">*</span></label>
                            @if (Auth::user()->is_admin() && $isTransporterSelected)
                            <select wire:model.debounce.300ms="selectedPlan" class="form-control" required>
                                <option value="">{{ __('Select Plan') }}</option>
                                <option value="10">0 - 10</option> 
                                <option value="25">11 - 25</option>
                                <option value="50">26 - 50</option>
                                <option value="75">51 - 75</option>
                                <option value="100">76 - 100</option>
                                <option value="125">101 - 125</option>
                                <option value="150">126 - 150</option>
                                <option value="175">151 - 175</option>
                                <option value="200">176 - 200</option>
                                <option value="201">200></option>
                            </select>
                            @else   
                            <select wire:model.debounce.300ms="selectedPlan" class="form-control"  disabled>
                                <option value="">{{ __('Select Plan') }}</option>
                                <option value="10">0 - 10</option> 
                                <option value="25">11 - 25</option>
                                <option value="50">26 - 50</option>
                                <option value="75">51 - 75</option>
                                <option value="100">76 - 100</option>
                                <option value="125">101 - 125</option>
                                <option value="150">126 - 150</option>
                                <option value="175">151 - 175</option>
                                <option value="200">176 - 200</option>
                                <option value="201">200></option>
                            </select>
                            @endif
                            @error('selectedPlan') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="email">{{ __('License Fee') }}<span class="required" style="color: red">*</span></label>
                           <input type="number" step="any" wire:model.debounce.300ms="fee" class="form-control" placeholder="{{ __('Enter License Fee') }}" required>
                            @error('fee') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="fleetComposition">{{ __('Fleet Tracking') }}</label>
                            @if (Auth::user()->is_admin() && $isTransporterSelected)
                            <select wire:model.debounce.300ms="fleetComposition" class="form-control" required>
                                <option value="horse_vehicle">{{ __('Horses + Vehicles') }}</option>
                                <option value="horse_vehicle_trailer">{{ __('Horses + Vehicles + Trailers') }}</option>
                            </select>
                            @else
                            <select wire:model.debounce.300ms="fleetComposition" class="form-control" disabled>
                                <option value="horse_vehicle">{{ __('Horses + Vehicles') }}</option>
                                <option value="horse_vehicle_trailer">{{ __('Horses + Vehicles + Trailers') }}</option>
                            </select>
                            @endif
                            <small class="form-text text-muted">Which fleet asset types count toward this company's plan band.</small>
                            @error('fleetComposition') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                @endif
               <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email<span class="required" style="color: red">*</span></label>
                       <input type="email" wire:model.debounce.300ms="email" class="form-control" placeholder="{{ __('Enter Company Email') }}" required>
                        @error('email') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phonenumber">{{ __('Phonenumber') }}<span class="required" style="color: red">*</span></label>
                       <input type="text" wire:model.debounce.300ms="phonenumber" class="form-control" placeholder="{{ __('Enter Company Phonenumber') }}" required>
                        @error('phonenumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
               </div>
               
               
                @if (Auth::user()->is_admin())
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">{{ __('No Reply Email') }}<span class="required" style="color: red">*</span></label>
                           <input type="email" wire:model.debounce.300ms="noreply" class="form-control" placeholder="{{ __('Enter No Reply Email') }}" required>
                            @error('noreply') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">{{ __('ERP URL') }}<span class="required" style="color: red">*</span></label>
                            <input type="text" class="form-control"  wire:model.debounce.300ms="website" placeholder="ERP URL eg http://www.erp.gonyetilts.co.zw" >
                            @error('website') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                
                @endif
              <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">{{ __('Country') }}<span class="required" style="color: red">*</span></label>
                           <input type="text" wire:model.debounce.300ms="country" class="form-control" placeholder="{{ __('Enter Company Country') }}" required>
                            @error('country') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="city">{{ __('City') }}<span class="required" style="color: red">*</span></label>
                           <input type="text" wire:model.debounce.300ms="city" class="form-control" placeholder="{{ __('Enter Company City') }}" required>
                            @error('city') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
              </div>
              <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="suburb">{{ __('Suburb') }}<span class="required" style="color: red">*</span></label>
                           <input type="text" wire:model.debounce.300ms="suburb" class="form-control" placeholder="{{ __('Enter Company Suburb') }}" required>
                            @error('suburb') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="street_address">{{ __('Street Address') }}<span class="required" style="color: red">*</span></label>
                           <input type="text" wire:model.debounce.300ms="street_address" class="form-control" placeholder="{{ __('Enter Company Street Address') }}" required>
                            @error('street_address') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
              </div>
             
                @if (Auth::user()->is_admin())
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="exampleInputEmail1">{{ __('Roles') }}<span class="required" style="color: red">*</span></label>
                            <select wire:model.debounce.300ms="role_id" class="form-control" required>
                                <option value="" selected>{{ __('Select Role') }}</option>
                                @foreach ($roles as $role)
                                    <option value="{{$role->id}}">{{$role->name}}</option>
                                @endforeach
                            </select>
                            @error('role_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="suburb">{{ __('Expiry Date') }}</label>
                           <input type="date" wire:model.debounce.300ms="expiry_date" class="form-control" placeholder="{{ __('Enter Expiry Date') }}">
                            @error('expiry_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="exampleInputEmail1">{{ __('Status') }}<span class="required" style="color: red">*</span></label>
                            <select wire:model.debounce.300ms="status" class="form-control" required>
                                <option value="" selected>{{ __('Select Status') }}</option>
                                <option value="1" selected>{{ __('Active') }}</option>
                                <option value="0" selected>{{ __('Suspended') }}</option>
                            </select>
                            @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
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

<div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="companyEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
    <div class="modal-dialog mw-100 w-50" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modal4Label"><i class="fa fa-edit"></i> {{ __('Edit Company') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
            </div>
            <form wire:submit.prevent="update()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                               <input type="text" wire:model.debounce.300ms="name" class="form-control" placeholder="{{ __('Enter Company Name') }}" required>
                                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ __('Types') }}<span class="required" style="color: red">*</span></label>
                                <div>
                                    @foreach ($companyTypes as $companyType)
                                        @if ($companyType->name != 'Admin' || Auth::user()->is_admin())
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" wire:model="selected_company_type_ids" value="{{ $companyType->id }}">
                                                    {{ $companyType->name == 'Rental' ? 'Car Rental' : $companyType->name }}
                                                </label>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                                @error('selected_company_type_ids') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                   @php
                       $isTransporterSelectedEdit = $companyTypes->firstWhere('name', 'Transporter') && in_array($companyTypes->firstWhere('name', 'Transporter')->id, $selected_company_type_ids);
                   @endphp
                   @if (Auth::user()->is_admin())
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ __('Currencies') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="license_currency_id" class="form-control" required>
                                    <option value="">{{ __('Select Currency') }}</option>
                                    @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                    @endforeach

                                </select>
                                @error('license_currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ __('Plan') }}<span class="required" style="color: red">*</span></label>
                                @if (Auth::user()->is_admin() && $isTransporterSelectedEdit)
                                <select wire:model.debounce.300ms="selectedPlan" class="form-control" required>
                                    <option value="">{{ __('Select Plan') }}</option>
                                    <option value="10">0 - 10</option> 
                                    <option value="25">11 - 25</option>
                                    <option value="50">26 - 50</option>
                                    <option value="75">51 - 75</option>
                                    <option value="100">76 - 100</option>
                                    <option value="125">101 - 125</option>
                                    <option value="150">126 - 150</option>
                                    <option value="175">151 - 175</option>
                                    <option value="200">176 - 200</option>
                                    <option value="201">200></option>
                                </select>
                                @else   
                                <select wire:model.debounce.300ms="selectedPlan" class="form-control" required disabled>
                                    <option value="">{{ __('Select Plan') }}</option>
                                    <option value="10">0 - 10</option> 
                                    <option value="25">11 - 25</option>
                                    <option value="50">26 - 50</option>
                                    <option value="75">51 - 75</option>
                                    <option value="100">76 - 100</option>
                                    <option value="125">101 - 125</option>
                                    <option value="150">126 - 150</option>
                                    <option value="175">151 - 175</option>
                                    <option value="200">176 - 200</option>
                                    <option value="201">200></option>
                                </select>
                                @endif
                                @error('selectedPlan') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email">{{ __('License Fee') }}<span class="required" style="color: red">*</span></label>
                               <input type="number" step="any" wire:model.debounce.300ms="fee" class="form-control" placeholder="{{ __('Enter License Fee') }}" required>
                                @error('fee') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fleetComposition">{{ __('Fleet Tracking') }}</label>
                                @if (Auth::user()->is_admin() && $isTransporterSelectedEdit)
                                <select wire:model.debounce.300ms="fleetComposition" class="form-control" required>
                                    <option value="horse_vehicle">{{ __('Horses + Vehicles') }}</option>
                                    <option value="horse_vehicle_trailer">{{ __('Horses + Vehicles + Trailers') }}</option>
                                </select>
                                @else
                                <select wire:model.debounce.300ms="fleetComposition" class="form-control" disabled>
                                    <option value="horse_vehicle">{{ __('Horses + Vehicles') }}</option>
                                    <option value="horse_vehicle_trailer">{{ __('Horses + Vehicles + Trailers') }}</option>
                                </select>
                                @endif
                                <small class="form-text text-muted">Which fleet asset types count toward this company's plan band.</small>
                                @error('fleetComposition') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @endif
                   <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Email<span class="required" style="color: red">*</span></label>
                           <input type="email" wire:model.debounce.300ms="email" class="form-control" placeholder="{{ __('Enter Company Email') }}" required>
                            @error('email') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phonenumber">{{ __('Phonenumber') }}<span class="required" style="color: red">*</span></label>
                           <input type="text" wire:model.debounce.300ms="phonenumber" class="form-control" placeholder="{{ __('Enter Company Phonenumber') }}" required>
                            @error('phonenumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                   </div>
                   
                   
                    @if (Auth::user()->is_admin())
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">{{ __('No Reply Email') }}<span class="required" style="color: red">*</span></label>
                               <input type="email" wire:model.debounce.300ms="noreply" class="form-control" placeholder="{{ __('Enter No Reply Email') }}" required>
                                @error('noreply') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">{{ __('ERP URL') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control"  wire:model.debounce.300ms="website" placeholder="ERP URL eg http://www.erp.gonyetilts.co.zw" >
                                @error('website') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    @endif
                  <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Country') }}<span class="required" style="color: red">*</span></label>
                               <input type="text" wire:model.debounce.300ms="country" class="form-control" placeholder="{{ __('Enter Company Country') }}" required>
                                @error('country') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="city">{{ __('City') }}<span class="required" style="color: red">*</span></label>
                               <input type="text" wire:model.debounce.300ms="city" class="form-control" placeholder="{{ __('Enter Company City') }}" required>
                                @error('city') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                  </div>
                  <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="suburb">{{ __('Suburb') }}<span class="required" style="color: red">*</span></label>
                               <input type="text" wire:model.debounce.300ms="suburb" class="form-control" placeholder="{{ __('Enter Company Suburb') }}" required>
                                @error('suburb') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="street_address">{{ __('Street Address') }}<span class="required" style="color: red">*</span></label>
                               <input type="text" wire:model.debounce.300ms="street_address" class="form-control" placeholder="{{ __('Enter Company Street Address') }}" required>
                                @error('street_address') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                  </div>
                 
                    @if (Auth::user()->is_admin())
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ __('Roles') }}</label>
                                <select wire:model.debounce.300ms="role_id" class="form-control" >
                                    <option value="" selected>{{ __('Select Role') }}</option>
                                    @foreach ($roles as $role)
                                        <option value="{{$role->id}}">{{$role->name}}</option>
                                    @endforeach
                                </select>
                                @error('role_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="suburb">{{ __('Expiry Date') }}</label>
                               <input type="date" wire:model.debounce.300ms="expiry_date" class="form-control" placeholder="{{ __('Enter Expiry Date') }}">
                                @error('expiry_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ __('Status') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="status" class="form-control" required>
                                    <option value="" selected>{{ __('Select Status') }}</option>
                                    <option value="1" selected>{{ __('Active') }}</option>
                                    <option value="0" selected>{{ __('Suspended') }}</option>
                                </select>
                                @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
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
