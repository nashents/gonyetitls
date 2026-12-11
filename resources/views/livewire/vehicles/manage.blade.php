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
                                {{-- <div class="panel-title">
                                    <a href="{{route('vehicles.create')}}"  class="btn btn-default"><i class="fa fa-plus-square-o"></i>Vehicle</a>
                                </div> --}}
                                <div class="panel-title" style="float: right">
                                    <a href="{{route('vehicles.export.excel')}}"  class="btn btn-default"><i class="fa fa-download"></i>Excel</a>
                                    <a href="{{route('vehicles.export.csv')}}"  class="btn btn-default"><i class="fa fa-download"></i>CSV</a>
                                    <a href="{{route('vehicles.export.pdf')}}"  class="btn btn-default"><i class="fa fa-download"></i>PDF</a>
                                    <a href="" data-toggle="modal" data-target="#vehiclesImportModal" class="btn btn-default"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                </div>

                            </div>
                            <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">

                                <table id="vehiclesTable" class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <thead >
                                        <tr>
                                            <th class="th-sm">{{ __('Vehicle#') }}
                                            </th>
                                            <th class="th-sm">{{ __('Transporter') }}
                                            </th>
                                            <th class="th-sm">{{ __('Make') }}
                                            </th>
                                            <th class="th-sm">{{ __('Model') }}
                                            </th>
                                            <th class="th-sm">{{ __('VRN') }}
                                            </th>
                                            <th class="th-sm">{{ __('Chasis#') }}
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
                                    @if ($vehicles->count()>0)
                                    <tbody>
                                        @foreach ($vehicles as $vehicle)
                                        <tr>
                                            <td>{{ucfirst($vehicle->vehicle_number)}}</td>
                                            <td>{{$vehicle->transporter ? $vehicle->transporter->name : ""}}</td>
                                            <td>{{ucfirst($vehicle->vehicle_make ? $vehicle->vehicle_make->name : "")}}</td>
                                            <td>{{ucfirst($vehicle->vehicle_model ? $vehicle->vehicle_model->name : "")}}</td>
                                            <td>{{ucfirst($vehicle->registration_number)}}</td>
                                            <td>{{$vehicle->chasis_number}}</td>
                                            <td>{{$vehicle->year}}</td>
                                            <td><span class="badge bg-{{$vehicle->status == 1 ? "success" : "danger"}}">{{$vehicle->status == 1 ? "Available" : "Unavailable"}}</span>@if($vehicle->deactivated_at) <span class="badge bg-secondary">{{ __('Deactivated') }}</span>@endif</td>
                                            <td><span class="badge bg-{{$vehicle->service == 0 ? "success" : "danger"}}">{{$vehicle->service == 0 ? "Fit for use" : "In Service"}}</span></td>
                                            <td class="w-10 line-height-35 table-dropdown">
                                                <div class="dropdown">
                                                    <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-bars"></i>
                                                        <span class="caret"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="{{route('vehicles.show', $vehicle->id)}}"><i class="fa fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                        <li><a href="{{route('vehicles.edit', $vehicle->id)}}"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                        <li><a href="#" data-toggle="modal" data-target="#vehicleDeleteModal{{$vehicle->id}}"><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                        @if (is_null($vehicle->deactivated_at))
                                                        <li><a href="{{route('vehicles.deactivate', $vehicle->id)}}"  ><i class="fa fa-toggle-off color-danger"></i>{{ __('Deactivate') }}</a></li>
                                                        @else
                                                        <li><a href="{{route('vehicles.activate', $vehicle->id)}}"  ><i class="fa fa-toggle-on color-success"></i>{{ __('Activate') }}</a></li>
                                                        @endif
    
                                                    </ul>
                                                </div>
                                                @include('vehicles.delete')
    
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

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="vehiclesImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Vehicles') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form action="{{route('vehicles.import')}}" method="POST" enctype="multipart/form-data">
                        {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">{{ __('Upload Vehicle(s) Excel File') }}</label>
                            @include('includes.import-template-link', ['template' => 'Vehicles Import File.xlsx'])
                            <input type="file" class="form-control" name="file" placeholder="{{ __('Upload Vehicle File') }}" >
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
        </div><!-- Modal -->


    </div>
