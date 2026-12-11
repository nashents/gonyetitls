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
                                    {{-- Master data is pull-only when Sage is active — hide create/import. --}}
                                    @unless ($this->sageEnabled)
                                    <a href="#" data-toggle="modal" data-target="#trailerModal"  class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Trailer') }}</a>
                                    <a href="" data-toggle="modal" data-target="#trailersImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                    @endunless
                                    <a href="#" wire:click="exportTrailersExcel()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                    <a href="#" wire:click="exportTrailersCSV()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                    <a href="#" wire:click="exportTrailersPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                    @if ($this->sageEnabled)
                                    <button wire:click="bulkSyncToSage" wire:loading.attr="disabled" class="btn btn-default border-success btn-rounded btn-wide"><i class="fa fa-cloud-upload"></i>{{ __('Sync selected to Sage') }}</button>
                                    <button wire:click="pullFromSage" wire:loading.attr="disabled" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-cloud-download"></i>{{ __('Pull from Sage') }}</button>
                                    @endif
                                </div>
                            </div>
                            <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                                <div class="col-md-3" style="float: right; padding-right:0px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search trailers...') }}">
                                    </div>
                                </div>
                            @include('partials.dashboard-drilldown')
                                <table class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <thead >
                                        <tr>
                                        <th class="th-sm">{{ __('Trailer#') }}
                                        </th>
                                        <th class="th-sm">{{ __('Transporter') }}
                                        </th>
                                        <th class="th-sm">{{ __('Make') }}
                                        </th>
                                        <th class="th-sm">
                                            {{ __('(Fleet#) HRN') }}
                                        </th>
                                        <th class="th-sm">{{ __('Year') }}
                                        </th>
                                        <th class="th-sm">{{ __('Availability') }}
                                        </th>
                                        <th class="th-sm">{{ __('Service') }}
                                        </th>
                                        <th class="th-sm">{{ __('Actions') }}
                                        </th>
                                      </tr>
                                    </thead>
                                    @if (isset($trailers))
                                    <tbody>
                                        @forelse ($trailers as $trailer)
                                      <tr wire:key="{{ '94e432-62-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($trailer->id ?? '') }}">
                                        <td>
                                            @if ($this->sageEnabled)
                                            <input type="checkbox" wire:model="sageSelected" value="{{ $trailer->id }}" title="{{ __('Select for Sage bulk sync') }}">
                                            @endif
                                            {{$trailer->trailer_number}}
                                            @if ($trailer->custom_ref)
                                            <br>
                                                <small>{{ __('Custom Ref:') }}{{$trailer->custom_ref}}</small>
                                            @endif
                                            @if ($this->sageEnabled)
                                            <br>
                                            @php $sm = $trailer->sageMapping; @endphp
                                            <small class="badge bg-{{ $sm ? ($sm->sync_status === 'synced' ? 'success' : ($sm->sync_status === 'failed' ? 'danger' : ($sm->sync_status === 'requires_attention' ? 'warning' : 'secondary'))) : 'secondary' }}"
                                                   title="{{ $sm->last_error ?? '' }}">{{ __('Sage:') }} {{ $sm ? ucwords(str_replace('_',' ', $sm->sync_status)) : 'Not synced' }}</small>
                                            @endif
                                            @if ($this->trackingEnabled)
                                            <br>
                                            @php $tm = $trailer->tracker_mapping; @endphp
                                            <small class="badge bg-{{ $tm ? ($tm->mapping->sync_status === 'synced' ? 'success' : ($tm->mapping->sync_status === 'failed' ? 'danger' : ($tm->mapping->sync_status === 'requires_attention' ? 'warning' : 'secondary'))) : 'secondary' }}"
                                                   title="{{ $tm->mapping->last_error ?? '' }}">{{ __('Tracker:') }} {{ $tm ? $tm->provider . ' - ' . ucwords(str_replace('_',' ', $tm->mapping->sync_status)) : 'Not synced' }}</small>
                                            @endif
                                        </td>
                                        <td>{{$trailer->transporter ? $trailer->transporter->name : ""}}</td>
                                        <td>{{$trailer->make}} {{$trailer->model}}</td>
                                         <td width="150">
                                            {{$trailer->identifier_label}}
                                        </td>
                                        <td>{{$trailer->year}}</td>
                                        <td><span class="badge bg-{{$trailer->status == 1 ? "success" : "danger"}}">{{$trailer->status == 1 ? "Available" : "Unavailable"}}</span>@if($trailer->deactivated_at) <span class="badge bg-secondary">{{ __('Deactivated') }}</span>@endif</td>
                                        <td><span class="badge bg-{{$trailer->service == 0 ? "success" : "danger"}}">{{$trailer->service == 0 ? "Fit for use" : "In Service"}}</span></td>
                                        <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a href="{{route('trailers.show', $trailer->id)}}"><i class="fa fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                    @unless ($this->sageEnabled)
                                                    <li><a href="#" wire:click="edit({{$trailer->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                    @endunless
                                                    @if ($this->sageEnabled)
                                                    @php $ss = optional($trailer->sageMapping)->sync_status; @endphp
                                                    @if ($ss === 'synced')
                                                    <li><a href="#" wire:click.prevent="syncToSage({{$trailer->id}})" wire:loading.attr="disabled"><i class="fa fa-refresh color-success"></i> {{ __('Re-sync to Sage') }}</a></li>
                                                    @elseif (in_array($ss, ['failed','requires_attention']))
                                                    <li><a href="#" wire:click.prevent="retrySync({{$trailer->id}})" wire:loading.attr="disabled"><i class="fa fa-refresh color-warning"></i> {{ __('Retry Sage Sync') }}</a></li>
                                                    @else
                                                    <li><a href="#" wire:click.prevent="syncToSage({{$trailer->id}})" wire:loading.attr="disabled"><i class="fa fa-cloud-upload color-primary"></i> {{ __('Sync to Sage') }}</a></li>
                                                    @endif
                                                    @endif
                                                    @unless ($this->sageEnabled)
                                                    <li><a href="#" data-toggle="modal" data-target="#trailerDeleteModal{{$trailer->id}}"><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                    @endunless
                                                    @if (is_null($trailer->deactivated_at))
                                                    <li><a href="{{route('trailers.deactivate',$trailer->id)}}"  ><i class="fa fa-toggle-on color-danger"></i>{{ __('Deactivate') }}</a></li>
                                                    @else
                                                    <li><a href="{{route('trailers.activate',$trailer->id)}}" ><i class="fa fa-toggle-off color-success"></i>{{ __('Activate') }}</a></li>
                                                    @endif
                                                    @if ($trailer->service == 1)
                                                    <li><a href="{{route('trailers.service', $trailer->id)}}"  ><i class="fa fa-remove color-success"></i>{{ __('Close Ticket(s)') }}</a></li>
                                                    @endif
                                                    @if ($trailer->archive == 0)
                                                    <li><a href="{{route('trailers.archive', $trailer->id)}}"  ><i class="fa fa-archive color-primary"></i>{{ __('Archive') }}</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            @include('trailers.delete')

                                    </td>
                                      </tr>
                                      @empty
                                        <tr>
                                            <td colspan="10">
                                                <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                    {{ __('No Trailers Found ....') }}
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
                                        @if (isset($trailers))
                                            {{ $trailers->links() }} 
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

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="trailersImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Trailers') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form action="{{route('trailers.import')}}" method="POST" enctype="multipart/form-data">
                        {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">{{ __('Upload Trailer(s) Excel File') }}</label>
                            @include('includes.import-template-link', ['template' => 'Trailers Import File.xlsx'])
                            <input type="file" class="form-control" name="file" placeholder="{{ __('Upload Trailer File') }}" >
                            @error('file') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button tonClick="this.form.submit(); this.disabled=true; this.value='Sending…'; " class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                        </div>
                        <!-- /.btn-group -->
                    </div>
                </form>
                </div>
            </div>
        </div>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="trailerModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog mw-100 w-50" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Trailer') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="store()" >
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail13">{{ __('Transporters') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="transporter_id" class="form-control" required>
                                        <option value="">{{ __('Select Transporter') }}</option>
                                        @foreach ($transporters as $transporter)
                                            <option value="{{$transporter->id}}">{{$transporter->name}}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('transporters.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Transporter') }}</a></small>
                                    @error('transporter_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                    @if ($fleetLimitReached)
                                        <div class="alert alert-danger" style="margin-top:10px">{{ $fleetLimitMessage }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="trailer_type">{{ __('Trailer Types') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="trailer_type_id" class="form-control" required >
                                        <option value="">{{ __('Select Trailer Type') }}</option>
                                        @foreach ($trailer_types as $trailer_type)
                                            <option value="{{$trailer_type->id}}">{{$trailer_type->name}}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('trailer_types.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Trailer Type') }}</a></small> 
                                    @error('trailer_type_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
                                    <label for="make">{{ __('Make') }}</label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="make" placeholder="{{ __('Enter Make Name') }}"/>
                                    @error('make') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="model">{{ __('Model') }}</label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="model" placeholder="{{ __('Enter Model Name') }}"/>
                                    @error('model') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="number">{{ __('Registration Number') }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="registration_number" placeholder="{{ __('Enter Trailer Registration Number') }}" required/>
                                    @error('registration_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="number">{{ __('Fleet Number') }}</label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="fleet_number" placeholder="{{ __('Enter Fleet Number') }}" />
                                    @error('fleet_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="year">{{ __('Chasis#') }}</label>
                                    <input type="text"  class="form-control" wire:model.debounce.300ms="chasis_number" placeholder="{{ __('Enter Chasis#') }}" />
                                    @error('chasis_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="year">{{ __('Year') }}</label>
                                    <input type="number" min="1900" max="2099" step="1" class="form-control" wire:model.debounce.300ms="year" placeholder="{{ __('Enter Trailer Year') }}" />
                                    @error('year') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="color">{{ __('Color') }}</label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="color"  placeholder="{{ __('Enter Trailer Color') }}" />
                                    @error('color') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="color">{{ __('GVM') }}</label>
                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="gvm"  placeholder="{{ __('Enter GVM in Kgs') }}" />
                                    @error('gvm') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="color">{{ __('NVM') }}</label>
                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="nvm"  placeholder="{{ __('Enter NVM in Kgs') }}" />
                                    @error('nvm') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                   <label for="year">{{ __('Cargo Type') }}<span class="required" style="color: red">*</span></label>
                                   <select class="form-control" wire:model.debounce.300ms="cargo_type" required>
                                    <option value="">{{ __('Select Cargo Type') }}</option>
                                    <option value="Solid">{{ __('Solid') }}</option>
                                    <option value="Liquid">{{ __('Liquid') }}</option>
                                   </select>
                                       @error('cargo_type') <span class="text-danger error">{{ $message }}</span>@enderror
                                   </div>
                           </div>
                           <div class="col-md-6">
                            <div class="form-group">
                                <label for="color">{{ __('Compartments Information') }}</label>
                                <textarea class="form-control" wire:model.debounce.300ms="compartments" cols="30" rows="4" placeholder="Enter Total Compartments & Compartments Breakdown"></textarea>
                                @error('compartments') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        </div>

                        <h5 class="underline mt-n">{{ __('Capacity Information') }}</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="color">{{ __('Cargos') }}</label>
                                    <select class="form-control" wire:model.debounce.300ms="cargo_id.0">
                                     <option value="">{{ __('Select Cargo') }}</option>
                                     @foreach ($cargos as $cargo)
                                     <option value="{{$cargo->id}}">{{$cargo->name}}</option>
                                     @endforeach
                                    </select>
                                    <small><a href="{{ route('cargos.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Cargo') }}</a></small> 
                                    @error('cargo_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="file">{{ __('Capacity') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="capacity.0"  placeholder="{{ __('Trailer Capacity') }}" required/>
                                    @error('capacity.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="color">{{ __('Measurement') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="measurement_id.0" required>
                                     <option value="">{{ __('Select Measurement') }}</option>
                                     @foreach ($measurements as $measurement)
                                     <option value="{{$measurement->id}}">{{$measurement->name}}</option>
                                     @endforeach
                                    </select>
                                    <small><a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> 
                                    @error('measurement_id.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <!-- /.col-md-6 -->
                        </div>
                        @foreach ($capacity_inputs as $key => $value)
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="color">{{ __('Cargos') }}</label>
                                    <select class="form-control" wire:model.debounce.300ms="cargo_id.{{$value}}">
                                     <option value="">{{ __('Select Cargo') }}</option>
                                     @foreach ($cargos as $cargo)
                                     <option value="{{$cargo->id}}">{{$cargo->name}}</option>
                                     @endforeach
                                    </select>
                                    @error('cargo_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="file">{{ __('Capacity') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="capacity.{{$value}}"  placeholder="{{ __('Trailer Capacity') }}" required />
                                    @error('capacity.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="color">{{ __('Measurement') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="measurement_id.{{$value}}" required>
                                     <option value="">{{ __('Select Measurement') }}</option>
                                     @foreach ($measurements as $measurement)
                                     <option value="{{$measurement->id}}">{{$measurement->name}}</option>
                                     @endforeach
                                    </select>
                                    <small><a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> 
                                    @error('measurement_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for=""></label>
                                    <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="capacityRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.col-md-6 -->
                        </div>
                        @endforeach
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="capacityAdd({{$c}})"> <i class="fa fa-plus"></i> {{ __('Capacity') }}</button>
                                </div>
                            </div>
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
                                    <label for="color">{{ __('No of wheels') }}</label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="no_of_wheels"  placeholder="{{ __('Enter No Of Wheels') }}" />
                                    @error('no_of_wheels') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail13">{{ __('Manufacturer') }}</label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="manufacturer" placeholder="{{ __('Enter Manufacturer') }}" />
                                    @error('manufacturer') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="contact13">{{ __('Country of Origin') }}</label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="origin" placeholder="{{ __('Enter Country of origin') }}" />
                                    @error('origin') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="color">{{ __('Condition') }}</label>
                                    <select wire:model.debounce.300ms="condition" class="form-control" >
                                        <option value="">{{ __('Select Trailer Condition') }}</option>
                                        <option value="new">{{ __('New') }}</option>
                                        <option value="second hand">{{ __('Second Hand') }}</option>
                                        <option value="accident damaged">{{ __('Accident Damaged') }}</option>
                                    </select>
                                    @error('condition') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="color">{{ __('Suspension Type') }}</label>
                                    <select wire:model.debounce.300ms="suspension_type" class="form-control" >
                                        <option value="">{{ __('Select Suspension Type') }}</option>
                                        <option value="Henred">{{ __('Henred') }}</option>
                                        <option value="Load">{{ __('Load') }}</option>
                                        <option value="SPW">{{ __('SPW') }}</option>
                                        <option value="ROR">{{ __('ROR') }}</option>
                                    </select>
                                    @error('suspension_type') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                    
                            <div class="form-group">
                                <label for="model">{{ __('Trailer Image(s)') }}</label>
                                <small style="color:red;">{{ __('Accepted image types: jpg , jpeg , png') }}</small>
                                <input type="file" accept="image" wire:model.debounce.300ms="images" class="form-control" multiple>
                                @error('images') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>

                            <h5 class="underline mt-n">{{ __('Upload Files(') }}<i>{{ __('Registration Book, COF e.t.c') }}</i>)</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="title">{{ __('Title') }}</label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="title.0" placeholder="{{ __('Enter File Title eg Identity Card') }}" />
                                        @error('title.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="file">{{ __('File') }}</label>
                                        <input type="file" class="form-control" wire:model.debounce.300ms="file.0"  placeholder="{{ __('Upload File') }}" />
                                        @error('file.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
    
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="expires_at">{{ __('Expiry Date') }}</label>
                                        <input type="date" class="form-control" wire:model.debounce.300ms="expires_at.0" placeholder="{{ __('dd/mm/yy') }}" />
                                        @error('expires_at.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <!-- /.col-md-6 -->
                            </div>
                            @foreach ($inputs as $key => $value)
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="title">{{ __('Title') }}</label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="title.{{$value}}" placeholder="{{ __('Enter File Title eg Identity Card') }}"/>
                                        @error('title.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="file">{{ __('File') }}</label>
                                        <input type="file" class="form-control" wire:model.debounce.300ms="file.{{$value}}"  placeholder="{{ __('Upload File') }}"/>
                                        @error('file.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="file">{{ __('Expiry Date') }}</label>
                                        <input type="date" class="form-control" wire:model.debounce.300ms="expires_at.{{$value}}"  placeholder="{{ __('dd/mm/yy') }}"/>
                                        @error('expires_at.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for=""></label>
                                        <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                    </div>
                                </div>
                                <!-- /.col-md-6 -->
                            </div>
                            @endforeach
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i> {{ __('File') }}</button>
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded" @if ($fleetLimitReached) disabled @endif><i class="fa fa-save"></i>{{ __('Save') }}</button>
                        </div>
                        <!-- /.btn-group -->
                    </div>
                </form>
                </div>
            </div>
        </div>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="trailersImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Trailers') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form action="{{route('trailers.import')}}" method="POST" enctype="multipart/form-data">
                        {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">{{ __('Upload Trailer(s) Excel File') }}</label>
                            @include('includes.import-template-link', ['template' => 'Trailers Import File.xlsx'])
                            <input type="file" class="form-control" name="file" placeholder="{{ __('Upload Trailer File') }}" >
                            @error('file') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button onClick="this.form.submit(); this.disabled=true; this.value='Sending…'; " class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                        </div>
                        <!-- /.btn-group -->
                    </div>
                </form>
                </div>
            </div>
        </div>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="trailerEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog mw-100 w-50" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Trailers') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="update()" >
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail13">{{ __('Transporters') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="transporter_id" class="form-control" required>
                                        <option value="">{{ __('Select Transporter') }}</option>
                                        @foreach ($transporters as $transporter)
                                            <option value="{{$transporter->id}}">{{$transporter->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('transporter_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="trailer_type">{{ __('Trailer Types') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="trailer_type_id" class="form-control" required >
                                        <option value="">{{ __('Select Trailer Type') }}</option>
                                        @foreach ($trailer_types as $trailer_type)
                                            <option value="{{$trailer_type->id}}">{{$trailer_type->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('trailer_type_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
                                    <label for="make">{{ __('Make') }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="make" placeholder="{{ __('Enter Make Name') }}" required/>
                                    @error('make') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="model">{{ __('Model') }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="model" placeholder="{{ __('Enter Model Name') }}" required/>
                                    @error('model') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="number">{{ __('Registration Number') }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="registration_number" placeholder="{{ __('Enter Trailer Registration Number') }}" required/>
                                    @error('registration_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="number">{{ __('Fleet Number') }}</label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="fleet_number" placeholder="{{ __('Enter Fleet Number') }}" />
                                    @error('fleet_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="year">{{ __('Chasis#') }}</label>
                                    <input type="text"  class="form-control" wire:model.debounce.300ms="chasis_number" placeholder="{{ __('Enter Chasis#') }}" />
                                    @error('chasis_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="year">{{ __('Year') }}</label>
                                    <input type="number" min="1900" max="2099" step="1" class="form-control" wire:model.debounce.300ms="year" placeholder="{{ __('Enter Trailer Year') }}" />
                                    @error('year') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="color">{{ __('Color') }}</label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="color"  placeholder="{{ __('Enter Trailer Color') }}" />
                                    @error('color') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
            

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="color">{{ __('GVM') }}</label>
                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="gvm"  placeholder="{{ __('Enter GVM in Kgs') }}" />
                                    @error('gvm') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="color">{{ __('NVM') }}</label>
                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="nvm"  placeholder="{{ __('Enter NVM in Kgs') }}" />
                                    @error('nvm') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                   <label for="year">{{ __('Cargo Type') }}<span class="required" style="color: red">*</span></label>
                                   <select class="form-control" wire:model.debounce.300ms="cargo_type" required>
                                    <option value="">{{ __('Select Cargo Type') }}</option>
                                    <option value="Solid">{{ __('Solid') }}</option>
                                    <option value="Liquid">{{ __('Liquid') }}</option>
                                   </select>
                                       @error('cargo_type') <span class="text-danger error">{{ $message }}</span>@enderror
                                   </div>
                           </div>
                           <div class="col-md-6">
                            <div class="form-group">
                                <label for="color">{{ __('Compartments Information') }}</label>
                                <textarea class="form-control" wire:model.debounce.300ms="compartments" cols="30" rows="4" placeholder="Enter Total Compartments & Compartments Breakdown"></textarea>
                                @error('compartments') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        </div>

                        <h5 class="underline mt-n">{{ __('Capacity Information') }}</h5>
                        @if (isset($trailer_capacities) && $trailer_capacities->count() > 0)
                        @foreach ($trailer_capacities as $key => $value)
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="color">{{ __('Cargos') }}</label>
                                    <select class="form-control" wire:model.debounce.300ms="cargo_id.{{$key}}">
                                     <option value="">{{ __('Select Cargo') }}</option>
                                     @foreach ($cargos as $cargo)
                                     <option value="{{$cargo->id}}">{{$cargo->name}}</option>
                                     @endforeach
                                    </select>
                                    <small><a href="{{ route('cargos.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Cargo') }}</a></small> 
                                    @error('cargo_id.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="file">{{ __('Capacity') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="capacity.{{$key}}"  placeholder="{{ __('Trailer Capacity') }}" required/>
                                    @error('capacity.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="color">{{ __('Measurement') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="measurement_id.{{$key}}" required>
                                     <option value="">{{ __('Select Measurement') }}</option>
                                     @foreach ($measurements as $measurement)
                                     <option value="{{$measurement->id}}">{{$measurement->name}}</option>
                                     @endforeach
                                    </select>
                                    <small><a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> 
                                    @error('measurement_id.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <!-- /.col-md-6 -->
                        </div>
                        @endforeach
                        @else
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="color">{{ __('Cargos') }}</label>
                                    <select class="form-control" wire:model.debounce.300ms="cargo_id.0">
                                     <option value="">{{ __('Select Cargo') }}</option>
                                     @foreach ($cargos as $cargo)
                                     <option value="{{$cargo->id}}">{{$cargo->name}}</option>
                                     @endforeach
                                    </select>
                                    <small><a href="{{ route('cargos.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Cargo') }}</a></small> 
                                    @error('cargo_id.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="file">{{ __('Capacity') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="capacity.0"  placeholder="{{ __('Trailer Capacity') }}" required/>
                                    @error('capacity.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="color">{{ __('Measurement') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="measurement_id.0" required>
                                     <option value="">{{ __('Select Measurement') }}</option>
                                     @foreach ($measurements as $measurement)
                                     <option value="{{$measurement->id}}">{{$measurement->name}}</option>
                                     @endforeach
                                    </select>
                                    <small><a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> 
                                    @error('measurement_id.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <!-- /.col-md-6 -->
                        </div>
                        @foreach ($capacity_inputs as $key => $value)
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="color">{{ __('Cargos') }}</label>
                                    <select class="form-control" wire:model.debounce.300ms="cargo_id.{{$value}}">
                                     <option value="">{{ __('Select Cargo') }}</option>
                                     @foreach ($cargos as $cargo)
                                     <option value="{{$cargo->id}}">{{$cargo->name}}</option>
                                     @endforeach
                                    </select>
                                    @error('cargo_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="file">{{ __('Capacity') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="capacity.{{$value}}"  placeholder="{{ __('Trailer Capacity') }}" required />
                                    @error('capacity.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="color">{{ __('Measurement') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="measurement_id.{{$value}}" required>
                                     <option value="">{{ __('Select Measurement') }}</option>
                                     @foreach ($measurements as $measurement)
                                     <option value="{{$measurement->id}}">{{$measurement->name}}</option>
                                     @endforeach
                                    </select>
                                    <small><a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> 
                                    @error('measurement_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for=""></label>
                                    <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="capacityRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.col-md-6 -->
                        </div>
                        @endforeach
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="capacityAdd({{$c}})"> <i class="fa fa-plus"></i> {{ __('Capacity') }}</button>
                                </div>
                            </div>
                        </div>
                        @endif
                
            
              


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
                                    <label for="color">{{ __('No of wheels') }}</label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="no_of_wheels"  placeholder="{{ __('Enter No Of Wheels') }}" />
                                    @error('no_of_wheels') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail13">{{ __('Manufacturer') }}</label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="manufacturer" placeholder="{{ __('Enter Manufacturer') }}" />
                                    @error('manufacturer') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="contact13">{{ __('Country of Origin') }}</label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="origin" placeholder="{{ __('Enter Country of origin') }}" />
                                    @error('origin') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="color">{{ __('Condition') }}</label>
                                    <select wire:model.debounce.300ms="condition" class="form-control" >
                                        <option value="">{{ __('Select Trailer Condition') }}</option>
                                        <option value="new">{{ __('New') }}</option>
                                        <option value="second hand">{{ __('Second Hand') }}</option>
                                        <option value="accident damaged">{{ __('Accident Damaged') }}</option>
                                    </select>
                                    @error('condition') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="color">{{ __('Suspension Type') }}</label>
                                    <select wire:model.debounce.300ms="suspension_type" class="form-control" >
                                        <option value="">{{ __('Select Suspension Type') }}</option>
                                        <option value="Henred">{{ __('Henred') }}</option>
                                        <option value="Load">{{ __('Load') }}</option>
                                        <option value="SPW">{{ __('SPW') }}</option>
                                        <option value="ROR">{{ __('ROR') }}</option>
                                    </select>
                                    @error('suspension_type') <span class="text-danger error">{{ $message }}</span>@enderror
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
