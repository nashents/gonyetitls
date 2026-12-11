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
                                    <a href="{{route('vehicles.create')}}"  class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Vehicle') }}</a>
                                    <a href="" data-toggle="modal" data-target="#vehiclesImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                    <a href="#" wire:click="exportVehiclesExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                    <a href="#" wire:click="exportVehiclesCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                    <a href="#" wire:click="exportVehiclesPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                    @if (Auth::user()->is_admin())
                                    <a href="#" wire:click.prevent="resetAllFuelTanks()" wire:loading.attr="disabled" onclick="return confirm('Initialize the fuel tanks of ALL vehicles to 0? This overwrites every vehicle\'s current fuel balance.')" class="btn btn-default border-danger btn-rounded btn-wide" title="Set every vehicle's fuel balance to 0"><i class="fa fa-tint"></i>{{ __('Reset Fuel Tanks') }}</a>
                                    @endif
                                </div>
                             

                            </div>
                            <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                                <div class="col-md-3" style="float: right; padding-right:0px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search vehicles...') }}">
                                    </div>
                                </div>
                                <table  class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <thead >
                                        <tr>
                                            <th class="th-sm">{{ __('Vehicle#') }}
                                            </th>
                                            <th class="th-sm">{{ __('Transporter') }}
                                            </th>
                                            <th class="th-sm">{{ __('Make') }}
                                            </th>
                                            <th class="th-sm">
                                                {{ __('(Fleet#)VRN') }}
                                            </th>
                                            <th class="th-sm">{{ __('Revenue') }}
                                            </th>
                                            <th class="th-sm">{{ __('Expenses') }}
                                            </th>
                                            <th class="th-sm">{{ __('CPK') }}
                                            </th>
                                            <th class="th-sm">
                                                {{ __('Mileage') }}
                                                <hr style="margin-top:2px; margin-bottom:2px">
                                                {{ __('Next Service') }}

                                            </th>
                                            <th class="th-sm">
                                                {{ __('Hours') }}
                                                <hr style="margin-top:2px; margin-bottom:2px">
                                                {{ __('Next Service') }}
                                            </th>
                                            <th class="th-sm">{{ __('Fitness') }}
                                            </th>
                                            <th class="th-sm">{{ __('Availability') }}
                                            </th>
                                            <th class="th-sm">{{ __('Actions') }}
                                            </th>
                                          </tr>
                                    </thead>
                                    @if (isset($vehicles))
                                    <tbody>
                                        @forelse ($vehicles as $vehicle)
                                      <tr>
                                         <td>
                                            {{$vehicle->vehicle_number}}
                                            @if ($vehicle->custom_ref)
                                            <br>
                                                <small>{{ __('Custom Ref:') }}{{$vehicle->custom_ref}}</small>
                                            @endif
                                            @if ($this->trackingEnabled)
                                            <br>
                                            @php $tm = $vehicle->tracker_mapping; @endphp
                                            <small class="badge bg-{{ $tm ? ($tm->mapping->sync_status === 'synced' ? 'success' : ($tm->mapping->sync_status === 'failed' ? 'danger' : ($tm->mapping->sync_status === 'requires_attention' ? 'warning' : 'secondary'))) : 'secondary' }}"
                                                   title="{{ $tm->mapping->last_error ?? '' }}">{{ __('Tracker:') }} {{ $tm ? $tm->provider . ' - ' . ucwords(str_replace('_',' ', $tm->mapping->sync_status)) : 'Not synced' }}</small>
                                            @endif
                                        </td>
                                        <td>{{$vehicle->transporter ? $vehicle->transporter->name : ""}}</td>
                                        <td>{{ucfirst($vehicle->vehicle_make ? $vehicle->vehicle_make->name : "")}} {{ucfirst($vehicle->vehicle_model ? $vehicle->vehicle_model->name : "")}}</td>
                                        <td width="150">
                                            {{$vehicle->identifier_label}}
                                        </td>
                                        <td> 
                                            @foreach ($currencies as $currency)
                                                @php
                                                    $revenue = App\Models\Trip::where('vehicle_id',$vehicle->id)->whereYear('created_at', date('Y'))->where('authorization', 'approved')->where('trip_status','!=', 'Cancelled')
                                                                                ->where('currency_id',$currency->id)->sum('freight');
                                                @endphp
                                                @if (isset($revenue) && $revenue > 0)
                                                    {{ $currency->name }} {{ $currency->symbol }}{{number_format($revenue,2)}} <br>
                                                @endif
                                            @endforeach
                                        </td>
                                        <td> 
                                            @foreach ($currencies as $currency)
                                                @php
                                                    $expenses = App\Models\Bill::where('vehicle_id',$vehicle->id)->whereYear('created_at', date('Y'))->where('authorization', 'approved')
                                                                                ->where('currency_id',$currency->id)->where('total','!=','')->where('total','!=', Null)->sum('total');
                                                @endphp
                                                @if (isset($expenses) && $expenses > 0)
                                                    {{ $currency->name }} {{ $currency->symbol }}{{number_format($expenses,2)}} <br>
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>{{$this->calculateCPK($vehicle->id)}}</td>
                                        <td>
                                            {{$vehicle->mileage ? $vehicle->mileage."Kms" : ""}}
                                            <hr style="margin-top:2px; margin-bottom:2px">
                                            {{$vehicle->next_service ? $vehicle->next_service."Kms" : ""}}
                                        </td>
                                        <td>
                                            {{$vehicle->hours ? $vehicle->hours."Hours" : ""}}
                                            <hr style="margin-top:2px; margin-bottom:2px">
                                            {{$vehicle->next_service_hours ? $vehicle->next_service_hours."Hours" : ""}}
                                        </td>
                                        <td><span class="badge bg-{{$vehicle->service == 0 ? "success" : "danger"}}">{{$vehicle->service == 0 ? "Fit for use" : "In Service"}}</span></td>
                                        <td><span class="badge bg-{{$vehicle->status == 1 ? "success" : "danger"}}">{{$vehicle->status == 1 ? "Available" : "Intransit"}}</span>@if($vehicle->deactivated_at) <span class="badge bg-secondary">{{ __('Deactivated') }}</span>@endif</td>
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
                                                        <li><a href="{{route('vehicles.deactivate', $vehicle->id)}}"  ><i class="fa fa-toggle-on color-danger"></i>{{ __('Deactivate') }}</a></li>
                                                    @else
                                                        <li><a href="{{route('vehicles.activate', $vehicle->id)}}"  ><i class="fa fa-toggle-off color-success"></i>{{ __('Activate') }}</a></li>
                                                    @endif
                                                    @if ($vehicle->service == 1)
                                                        <li><a href="{{route('vehicles.service', $vehicle->id)}}"  ><i class="fa fa-remove color-success"></i>{{ __('Close Ticket(s)') }}</a></li>
                                                    @endif
                                                    @if ($vehicle->archive == 0 && $vehicle->status == 0)
                                                        <li><a href="{{route('vehicles.archive', $vehicle->id)}}"  ><i class="fa fa-archive color-primary"></i>{{ __('Archive') }}</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            @include('vehicles.delete')

                                    </td>
                                      </tr>
                                      @empty
                                        <tr>
                                            <td colspan="10">
                                                <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                    {{ __('No Vehicles Found ....') }}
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
                                        @if (isset($vehicles))
                                            {{ $vehicles->links() }} 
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
