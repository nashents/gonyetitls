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
                                    <div class="row">
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('From') }}
                                            </span>
                                            <input type="date" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('To') }}
                                            </span>
                                            <input type="date" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                        </div>
                                    </div>
                                    </div>
                                    {{-- Master data is pull-only when Sage is active — hide create/import. --}}
                                    @unless ($this->sageEnabled)
                                    <a href="{{route('horses.create')}}"  class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Horse') }}</a>
                                    <a href="" data-toggle="modal" data-target="#horsesImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                    @endunless
                                    <a href="#" wire:click="exportHorsesExcel()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                    <a href="#" wire:click="exportHorsesCSV()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                    <a href="#" wire:click="exportHorsesPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                    @if (Auth::user()->is_admin())
                                    <a href="#" wire:click.prevent="resetAllFuelTanks()" wire:loading.attr="disabled" onclick="return confirm('Initialize the fuel tanks of ALL horses to 0? This overwrites every horse\'s current fuel balance.')" class="btn btn-default border-danger btn-rounded btn-wide" title="Set every horse's fuel balance to 0"><i class="fa fa-tint"></i>{{ __('Reset Fuel Tanks') }}</a>
                                    @endif
                                    @if ($this->sageEnabled)
                                    <button wire:click="bulkSyncToSage" wire:loading.attr="disabled" class="btn btn-default border-success btn-rounded btn-wide"><i class="fa fa-cloud-upload"></i>{{ __('Sync selected to Sage') }}</button>
                                    <button wire:click="pullFromSage" wire:loading.attr="disabled" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-cloud-download"></i>{{ __('Pull from Sage') }}</button>
                                    @endif

                                </div>
                            </div>
                            {{-- KPI Strip --}}
                                <div class="panel-body" style="border-bottom: 1px solid #eee; padding: 15px 20px;">
                                    <style>
                                        .horse-kpi-strip { display: flex; flex-wrap: wrap; }
                                        .horse-kpi-strip > div { flex: 1 1 0; min-width: 140px; width: auto; }
                                    </style>
                                    <div class="row horse-kpi-strip">
                                        <div class="col-xs-6 col-sm-4 col-md-2">
                                            <div class="text-center">
                                                <small class="text-muted">{{ __('Inspection Compliance') }}</small>
                                                <h4 class="text-warning m-t-5">{{ $kpis['compliance_rate'] }}%</h4>
                                                <span class="badge bg-{{ $kpis['compliance_rate'] >= 90 ? 'success' : ($kpis['compliance_rate'] >= 75 ? 'warning' : 'danger') }}">
                                                    {{ $kpis['compliance_rate'] >= 90 ? 'On Track' : ($kpis['compliance_rate'] >= 75 ? 'Monitor' : 'Critical') }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-sm-4 col-md-2">
                                            <div class="text-center">
                                                <small class="text-muted">{{ __('Failure Rate / 100k km') }}</small>
                                                <h4 class="text-danger m-t-5">{{ $kpis['failure_rate'] }}</h4>
                                                <span class="badge bg-{{ $kpis['failure_rate'] <= 3 ? 'success' : ($kpis['failure_rate'] <= 6 ? 'warning' : 'danger') }}">
                                                    {{ $kpis['failure_rate'] <= 3 ? 'Low' : ($kpis['failure_rate'] <= 6 ? 'Moderate' : 'High') }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-sm-4 col-md-2">
                                            <div class="text-center">
                                                <small class="text-muted">{{ __('Avg Downtime / Vehicle') }}</small>
                                                <h4 class="text-primary m-t-5">{{ $kpis['avg_downtime'] }}h</h4>
                                                <span class="badge bg-info">{{ __('Annualized') }}</span>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-sm-4 col-md-2">
                                            <div class="text-center">
                                                <small class="text-muted">{{ __('Cost per KM') }}</small>
                                                <h4 class="text-success m-t-5">${{ $kpis['cost_per_km'] }}</h4>
                                                <span class="badge bg-{{ $kpis['cost_per_km'] <= 0.05 ? 'success' : 'warning' }}">
                                                    {{ $kpis['cost_per_km'] <= 0.05 ? 'Efficient' : 'Review' }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-sm-4 col-md-2">
                                            <div class="text-center">
                                                <small class="text-muted">{{ __('Safety Incidents') }}</small>
                                                <h4 class="text-danger m-t-5">{{ $kpis['safety_incidents'] }}</h4>
                                                <span class="badge bg-{{ $kpis['safety_incidents'] == 0 ? 'success' : 'danger' }}">
                                                    {{ $kpis['safety_incidents'] == 0 ? 'Clear' : 'Action Required' }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-sm-4 col-md-2">
                                            <div class="text-center">
                                                <small class="text-muted">{{ __('In Service Now') }}</small>
                                                <h4 class="text-warning m-t-5">{{ $kpis['in_service_count'] }}</h4>
                                                <span class="badge bg-warning">{{ __('Horses') }}</span>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-sm-4 col-md-2">
                                            <div class="text-center">
                                                <small class="text-muted">{{ __('Horse Incidents/Defects Outstanding') }}</small>
                                                <h4 class="text-danger m-t-5">
                                                    <a href="{{ route('breakdowns.index', ['unitFilter' => 'Horse']) }}" style="color: inherit;" title="{{ __('Open Incident/Defect Reports') }}">{{ $kpis['defects_outstanding'] }}</a>
                                                </h4>
                                                <span class="badge bg-{{ $kpis['defects_unbooked'] ? 'danger' : ($kpis['defects_outstanding'] ? 'warning' : 'success') }}">
                                                    {{ $kpis['defects_unbooked'] ? $kpis['defects_unbooked'] . ' not booked in' : ($kpis['defects_outstanding'] ? 'All booked in' : 'Clear') }}
                                                </span>
                                                <br><small class="text-muted">{{ $kpis['defects_reported'] }} reported in period</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                                <div class="col-md-3" style="float: right; padding-right:0px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search horses...') }}">
                                    </div>
                                </div>
                            @include('partials.dashboard-drilldown')
                                <table class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <thead >
                                        <tr>
                                        <th class="th-sm">{{ __('Horse#') }}
                                        </th>
                                        <th class="th-sm">{{ __('Transporter') }}
                                        </th>
                                        <th class="th-sm">{{ __('Make') }}
                                        </th>
                                        <th class="th-sm">
                                            {{ __('(Fleet#) HRN') }}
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
                                    @if (isset($horses))
                                    <tbody>
                                        @forelse ($horses as $horse)
                                     <tr wire:key="{{ 'b10ad8-154-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($horse->id ?? '') }}">
                                        <td>
                                            @if ($this->sageEnabled)
                                            <input type="checkbox" wire:model="sageSelected" value="{{ $horse->id }}" title="{{ __('Select for Sage bulk sync') }}">
                                            @endif
                                            {{$horse->horse_number}}
                                            @if ($horse->custom_ref)
                                            <br>
                                                <small>{{ __('Custom Ref:') }}{{$horse->custom_ref}}</small>
                                            @endif
                                            @if ($this->sageEnabled)
                                            <br>
                                            @php $sm = $horse->sageMapping; @endphp
                                            <small class="badge bg-{{ $sm ? ($sm->sync_status === 'synced' ? 'success' : ($sm->sync_status === 'failed' ? 'danger' : ($sm->sync_status === 'requires_attention' ? 'warning' : 'secondary'))) : 'secondary' }}"
                                                   title="{{ $sm->last_error ?? '' }}">{{ __('Sage:') }} {{ $sm ? ucwords(str_replace('_',' ', $sm->sync_status)) : 'Not synced' }}</small>
                                            @endif
                                            @if ($this->trackingEnabled)
                                            <br>
                                            @php $tm = $horse->tracker_mapping; @endphp
                                            <small class="badge bg-{{ $tm ? ($tm->mapping->sync_status === 'synced' ? 'success' : ($tm->mapping->sync_status === 'failed' ? 'danger' : ($tm->mapping->sync_status === 'requires_attention' ? 'warning' : 'secondary'))) : 'secondary' }}"
                                                   title="{{ $tm->mapping->last_error ?? '' }}">{{ __('Tracker:') }} {{ $tm ? $tm->provider . ' - ' . ucwords(str_replace('_',' ', $tm->mapping->sync_status)) : 'Not synced' }}</small>
                                            @endif
                                        </td>
                                        <td>{{$horse->transporter ? $horse->transporter->name : ""}}</td>
                                        <td>{{ucfirst($horse->horse_make ? $horse->horse_make->name : "")}} {{ucfirst($horse->horse_model ? $horse->horse_model->name : "")}}</td>
                                        <td width="150">
                                            {{$horse->identifier_label}}
                                        </td>
                                        <td> 
                                            @foreach ($currencies as $currency)
                                                @php
                                                    $revenue = App\Models\Trip::where('horse_id',$horse->id)->whereYear('created_at', date('Y'))->where('authorization', 'approved')->where('trip_status','!=', 'Cancelled')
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
                                                    $expenses = App\Models\Bill::where('horse_id',$horse->id)->whereYear('created_at', date('Y'))->where('authorization', 'approved')
                                                                                ->where('currency_id',$currency->id)->where('total','!=','')->where('total','!=', Null)->sum('total');
                                                @endphp
                                                @if (isset($expenses) && $expenses > 0)
                                                    {{ $currency->name }} {{ $currency->symbol }}{{number_format($expenses,2)}} <br>
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>{{$this->calculateCPK($horse->id)}}</td>
                                        <td>
                                            {{$horse->mileage ? $horse->mileage."Kms" : ""}}
                                            <hr style="margin-top:2px; margin-bottom:2px">
                                            {{$horse->next_service ? $horse->next_service."Kms" : ""}}
                                        </td>
                                        <td>
                                            {{$horse->hours ? $horse->hours."Hours" : ""}}
                                            <hr style="margin-top:2px; margin-bottom:2px">
                                            {{$horse->next_service_hours ? $horse->next_service_hours."Hours" : ""}}
                                        </td>
                                      
                                          <td><span class="badge bg-{{$horse->service == 0 ? "success" : "danger"}}">{{$horse->service == 0 ? "Fit for use" : "In Service"}}</span></td>
                                        <td><span class="badge bg-{{$horse->status == 1 ? "success" : "danger"}}">{{$horse->status == 1 ? "Available" : "Intransit"}}</span>@if($horse->deactivated_at) <span class="badge bg-secondary">{{ __('Deactivated') }}</span>@endif</td>
                                      
                                      
                                        <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a href="{{route('horses.show', $horse->id)}}"><i class="fa fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                    @unless ($this->sageEnabled)
                                                    <li><a href="{{route('horses.edit', $horse->id)}}"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                    @endunless
                                                    @if ($this->sageEnabled)
                                                    @php $ss = optional($horse->sageMapping)->sync_status; @endphp
                                                    @if ($ss === 'synced')
                                                    <li><a href="#" wire:click.prevent="syncToSage({{$horse->id}})" wire:loading.attr="disabled"><i class="fa fa-refresh color-success"></i> {{ __('Re-sync to Sage') }}</a></li>
                                                    @elseif (in_array($ss, ['failed','requires_attention']))
                                                    <li><a href="#" wire:click.prevent="retrySync({{$horse->id}})" wire:loading.attr="disabled"><i class="fa fa-refresh color-warning"></i> {{ __('Retry Sage Sync') }}</a></li>
                                                    @else
                                                    <li><a href="#" wire:click.prevent="syncToSage({{$horse->id}})" wire:loading.attr="disabled"><i class="fa fa-cloud-upload color-primary"></i> {{ __('Sync to Sage') }}</a></li>
                                                    @endif
                                                    @endif
                                                    @unless ($this->sageEnabled)
                                                    <li><a href="#" data-toggle="modal" data-target="#horseDeleteModal{{$horse->id}}"><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                    @endunless
                                                    @if (is_null($horse->deactivated_at))
                                                        <li><a href="{{route('horses.deactivate', $horse->id)}}"  ><i class="fa fa-toggle-on color-danger"></i>{{ __('Deactivate') }}</a></li>
                                                    @else
                                                        <li><a href="{{route('horses.activate', $horse->id)}}"  ><i class="fa fa-toggle-off color-success"></i>{{ __('Activate') }}</a></li>
                                                    @endif
                                                    @if ($horse->service == 1)
                                                        <li><a href="{{route('horses.service', $horse->id)}}"  ><i class="fa fa-remove color-success"></i>{{ __('Close Ticket(s)') }}</a></li>
                                                    @endif
                                                    @if ($horse->archive == 0 && $horse->status == 0)
                                                        <li><a href="{{route('horses.archive', $horse->id)}}"  ><i class="fa fa-archive color-primary"></i>{{ __('Archive') }}</a></li>
                                                    @endif

                                                </ul>
                                            </div>
                                            @include('horses.delete')

                                    </td>
                                      </tr>
                                      @empty
                                  <tr>
                                    <td colspan="12">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Horses Found ....') }}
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
                                        @if (isset($horses))
                                            {{ $horses->links() }} 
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

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="horsesImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Horses') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form action="{{route('horses.import')}}" method="POST" enctype="multipart/form-data">
                        {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">{{ __('Upload Horse(s) Excel File') }}</label>
                            @include('includes.import-template-link', ['template' => 'Horses Import File.xlsx'])
                            <input type="file" class="form-control" name="file" placeholder="{{ __('Upload horse File') }}" >
                            @error('file') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button onClick="this.form.submit(); this.disabled=true; this.value='Sending…'; "  class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                        </div>
                        <!-- /.btn-group -->
                    </div>
                </form>
                </div>
            </div>
        </div><!-- Modal -->


    </div>
