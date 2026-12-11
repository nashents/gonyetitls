<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <a href="" data-toggle="modal" data-target="#destinationModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Destination') }}</a>
                                <a href="" data-toggle="modal" data-target="#destinationsImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                <a href="#" wire:click="exportDestinationsExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click="exportDestinationsCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click="exportDestinationsPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                @if($this->sageEnabled)
                                <a href="#" wire:click="pullFromSage()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>{{ __('Pull Sage Locations') }}</a>
                                @endif
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-5" style="float: right; padding-right:2px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search destinations...') }}">
                                </div>
                            </div>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>

                                    <th class="th-sm">{{ __('Country') }}
                                    </th>
                                    <th class="th-sm">{{ __('City/Town') }}
                                    </th>
                                    <th class="th-sm">{{ __('Description') }}
                                    </th>
                                    <th class="th-sm">{{ __('Latitude') }}
                                    </th>
                                    <th class="th-sm">{{ __('Longitude') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Sage Location') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($destinations))
                                <tbody>
                                    @forelse ($destinations as $destination)
                                  <tr wire:key="{{ '7f388e-45-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($destination->id ?? '') }}">
                                    <td>{{$destination->country ? $destination->country->name : ""}}</td>
                                    <td>
                                        @if ($destination->location)
                                        <a href="{{$destination->location}}" target="_blank"><i class="fa fa-map-marker"></i> {{ucfirst($destination->city)}}</a>
                                        @else
                                        {{ucfirst($destination->city)}}
                                        @endif
                                    </td>
                                    <td>{{$destination->description}}</td>
                                    <td>{{$destination->lat}}</td>
                                    <td>{{$destination->long}}</td>
                                     <td><span class="badge bg-{{$destination->status == 1 ? "success" : "danger"}}">{{$destination->status == 1 ? "Active" : "Inactive"}}</span></td>
                                    <td>{{ $destination->sage_location ?: '-' }}</td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#"  wire:click="edit({{$destination->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#destinationDeleteModal{{ $destination->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('destinations.delete')
                                    </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="6">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Destinations Found ....') }}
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
                                    @if (isset($destinations))
                                        {{ $destinations->links() }} 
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="destinationsImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Destinations') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form action="{{route('destinations.import')}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Upload Destination(s) Excel File') }}</label>
                        @include('includes.import-template-link', ['template' => 'Destinations Import File.xlsx'])
                        <input type="file" class="form-control" name="file" placeholder="{{ __('Upload Destination File') }}" >
                        @error('file') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button  onClick="this.form.submit(); this.disabled=true; this.value='Sending…'; "  class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="destinationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Destination') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="country">{{ __('Country') }}<span class="required" style="color: red">*</span></label>
                        <select class="form-control" wire:model.debounce.300ms="country_id" required>
                            <option value="">{{ __('Select Country') }}</option>
                            @foreach ($countries as $country)
                            <option value="{{$country->id}}">{{$country->name}}</option>
                            @endforeach
                        </select>
                        @error('country_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        <small><a href="{{ route('countries.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Country') }}</a></small> <a href="#" wire:click.prevent="refreshCountries" title="{{ __('Refresh countries list') }}" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                    </div>
                    <div class="form-group">
                        <label for="title">{{ __('City') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="city" id="autocomplete" placeholder="{{ __('Enter City') }}" required/>
                        @error('city') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="description">{{ __('Description') }}</label>
                       <textarea class="form-control" wire:model.debounce.300ms="description"  cols="30" rows="2" placeholder="Specific destination description"></textarea>
                        @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="sage_location">{{ __('Sage Location') }} <small class="text-muted">{{ __('(Depature/Destination picklist)') }}</small></label>
                        <select class="form-control" wire:model="sage_location">
                            <option value="">{{ __('- auto-match by name -') }}</option>
                            @foreach ($sageLocations as $loc)
                                <option value="{{ $loc->name }}">{{ $loc->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ __('Overrides the auto-match used when pushing this destination to a Sage trip project.') }}</small>
                    </div>
                        <div class="form-group">
                            <center> <small style="color: red"><a href="https://www.google.com/maps" target="_blank">{{ __('Click me to go on Google Maps') }}</a></small></center>
                        </div>
                        <div class="form-group">
                            <label for="description">{{ __('Google Maps Location Pin') }}<span class="required" style="color: red">*</span></label>
                            <input type="text" class="form-control" wire:model.debounce.300ms="location" placeholder="{{ __('Paste Google Maps pin link (or type lat/long below)') }}">
                            @error('location') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="description">{{ __('Latitude') }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="lat" placeholder="{{ __('Enter Latitude') }}">
                                    @error('lat') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="description">{{ __('Longitude') }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="long" placeholder="{{ __('Enter Longitude') }}">
                                    @error('long') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="destinationEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Destination') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                    <div class="form-group">
                        <label for="country">{{ __('Country') }}<span class="required" style="color: red">*</span></label>
                        <select class="form-control" wire:model.debounce.300ms="country_id" required>
                            <option value="">{{ __('Select Country') }}</option>
                            @foreach ($countries as $country)
                            <option value="{{$country->id}}"{{$country_id == $country->id ? "selected" : ""}}>{{$country->name}}</option>
                            @endforeach
                        </select>
                        @error('country_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        <small><a href="{{ route('countries.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Country') }}</a></small> <a href="#" wire:click.prevent="refreshCountries" title="{{ __('Refresh countries list') }}" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                    </div>
                    <div class="form-group">
                        <label for="title">{{ __('City') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="city" id="autocomplete-edit" placeholder="{{ __('Enter City') }}" required/>
                        @error('city') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="description">{{ __('Description') }}</label>
                       <textarea class="form-control" wire:model.debounce.300ms="description" placeholder="Enter Description"  cols="30" rows="2"></textarea>
                        @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="sage_location">{{ __('Sage Location') }} <small class="text-muted">{{ __('(Depature/Destination picklist)') }}</small></label>
                        <select class="form-control" wire:model="sage_location">
                            <option value="">{{ __('- auto-match by name -') }}</option>
                            @foreach ($sageLocations as $loc)
                                <option value="{{ $loc->name }}">{{ $loc->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ __('Overrides the auto-match used when pushing this destination to a Sage trip project.') }}</small>
                    </div>
                    <div class="form-group">
                        <center> <small style="color: red"><a href="https://www.google.com/maps" target="_blank">{{ __('Click me to go on Google Maps') }}</a></small></center>
                    </div>
                    <div class="form-group">
                        <label for="description">{{ __('Google Maps Location Pin') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="location" placeholder="{{ __('Paste Google Maps pin link (or type lat/long below)') }}">
                        @error('location') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="description">{{ __('Latitude') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="lat" placeholder="{{ __('Enter Latitude') }}">
                                @error('lat') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="description">{{ __('Longitude') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="long" placeholder="{{ __('Enter Longitude') }}">
                                @error('long') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                       <div class="col-md-4">
                         <div class="form-group">
                            <label for="country">{{ __('Status') }}<span class="required" style="color: red">*</span></label>
                            <select class="form-control" wire:model.debounce.300ms="status" required>
                                <option value="">{{ __('Select Option') }}</option>
                                <option value="1">{{ __('Active') }}</option>
                                <option value="0">{{ __('Inactive') }}</option>
                            </select>
                            @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

    @push('custom-scripts')
    @include('partials.google-places-autocomplete')
    @endpush

</div>

