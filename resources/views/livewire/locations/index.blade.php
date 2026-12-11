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
                                <a href="" data-toggle="modal" data-target="#locationModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Location') }}</a>
                                <a href="" data-toggle="modal" data-target="#locationsImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                <a href="#" wire:click="exportLocationsExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click="exportLocationsCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click="exportLocationsPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-5" style="float: right; padding-right:2px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search Locations...') }}">
                                </div>
                            </div>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('Description') }}
                                    </th>
                                    <th class="th-sm">{{ __('Latitude') }}
                                    </th>
                                    <th class="th-sm">{{ __('Longitude') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($locations))
                                <tbody>
                                    @forelse($locations as $location)
                                  <tr wire:key="{{ '4ac809-43-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($location->id ?? '') }}">
                                    <td>
                                        @if ($location->location)
                                        <a href="{{$location->location}}" target="_blank"><i class="fa fa-map-marker"></i> {{ucfirst($location->name)}}</a>
                                        @else
                                        {{ucfirst($location->name)}}
                                        @endif
                                    </td>
                                    <td>  {{$location->description}}</td>
                                    <td>  {{$location->lat}}</td>
                                    <td>  {{$location->long}}</td>
                                    <td><span class="badge bg-{{$location->status == 1 ? "success" : "danger"}}">{{$location->status == 1 ? "Active" : "Inactive"}}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#"  wire:click="edit({{$location->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#locationDeleteModal{{ $location->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            
                                            </ul>
                                        </div>
                                        @include('locations.delete')
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="8">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Locations Found ....') }}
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
                                    @if (isset($locations))
                                        {{ $locations->links() }} 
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="locationsImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Worksite(s)') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form action="{{route('locations.import')}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Upload Worksite(s) Excel File') }}</label>
                        @include('includes.import-template-link', ['template' => 'Worksites Import File.xlsx'])
                        <input type="file" class="form-control" name="file" placeholder="{{ __('Upload Worksites File') }}" >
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="locationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Loading Point') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="name" id="autocomplete" placeholder="{{ __('Enter Name') }}" required />
                        @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                     <div class="form-group">
                        <label for="name">{{ __('Description') }}</label>
                        <textarea class="form-control" wire:model.debounce.300ms="description" cols="30" rows="3"></textarea>
                        @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <center> <small style="color: red"><a href="https://www.google.com/maps" target="_blank">{{ __('Click me to go on Google Maps') }}</a></small></center>
                    </div>
                    <div class="form-group">
                        <label for="description">{{ __('Google Maps Location Pin') }}</label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="location" placeholder="{{ __('Paste Google Maps pin link (or type lat/long below)') }}">
                        @error('location') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="description">{{ __('Latitude') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="lat" placeholder="{{ __('Enter Latitude') }}">
                                @error('lat') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="description">{{ __('Longitude') }}</label>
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="locationEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Loading Point') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                  <div class="form-group">
                        <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="name" id="autocomplete-edit" placeholder="{{ __('Enter Name') }}" required />
                        @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                     <div class="form-group">
                        <label for="name">{{ __('Description') }}</label>
                        <textarea class="form-control" wire:model.debounce.300ms="description" cols="30" rows="3"></textarea>
                        @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <center> <small style="color: red"><a href="https://www.google.com/maps" target="_blank">{{ __('Click me to go on Google Maps') }}</a></small></center>
                    </div>
                    <div class="form-group">
                        <label for="description">{{ __('Google Maps Location Pin') }}</label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="location" placeholder="{{ __('Paste Google Maps pin link (or type lat/long below)') }}" >
                        @error('location') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="description">{{ __('Latitude') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="lat" placeholder="{{ __('Enter Latitude') }}">
                                @error('lat') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="description">{{ __('Longitude') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="long" placeholder="{{ __('Enter Longitude') }}">
                                @error('long') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

