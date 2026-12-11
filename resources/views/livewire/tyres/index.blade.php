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
                                <a href="{{route('tyres.create')}}"  class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Tyre') }}</a>
                                <a href="" data-toggle="modal" data-target="#tyresImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                <a href="#" wire:click="exportTyresExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click="exportTyresCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click="exportTyresPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a> 
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            @include('partials.dashboard-drilldown')
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <select wire:model="location" class="form-control">
                                            <option value="">{{ __('All Tyres') }}</option>
                                            @foreach (\App\Models\Tyre::LIST_LOCATIONS as $locationValue => $locationLabel)
                                                <option value="{{ $locationValue }}">{{ $locationLabel }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <select wire:model="equipment_type" class="form-control">
                                            <option value="">{{ __('Any Equipment') }}</option>
                                            <option value="Horse">{{ __('Horse') }}</option>
                                            <option value="Trailer">{{ __('Trailer') }}</option>
                                            <option value="Vehicle">{{ __('Vehicle') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    @if ($equipment_type)
                                        <div class="form-group">
                                            <select wire:model="equipment_id" class="form-control" wire:key="equipment-{{ $equipment_type }}">
                                                <option value="">{{ __('All') }} {{ $equipment_type }}s</option>
                                                @foreach ($equipments as $equipment)
                                                    <option value="{{ $equipment->id }}">{{ $equipment->identifier_label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search tyres...') }}">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    @if ($search || $location || $equipment_type)
                                        <a href="#" wire:click.prevent="clearFilters()" class="btn btn-default btn-sm" title="{{ __('Clear filters') }}"><i class="fa fa-times"></i> {{ __('Clear') }}</a>
                                    @endif
                                </div>
                            </div>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Tyre#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Tyre') }}
                                    </th>
                                    <th class="th-sm">{{ __('Dimensions') }}
                                    </th>
                                    <th class="th-sm">{{ __('Location') }}
                                    </th>
                                     <th class="th-sm">{{ __('Usage') }}
                                    </th>
                                    <th class="th-sm">{{ __('Health Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Qty') }}
                                    </th>
                                    <th class="th-sm">{{ __('Ccy') }}
                                    </th>
                                    <th class="th-sm">{{ __('Rate') }}
                                    </th>
                                    <th class="th-sm">{{ __('Tax') }}
                                    </th>
                                    <th class="th-sm">{{ __('Cost') }}
                                    </th>
                                    <th class="th-sm">{{ __('Total') }}
                                    </th>
                                   
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($tyres))
                                <tbody>
                                    @forelse ($tyres as $tyre)
                                  <tr wire:key="{{ '23107b-60-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($tyre->id ?? '') }}">
                                     @php
                                           $assignment = App\Models\TyreAssignment::with(['horse','tyre'])->where('tyre_id',$tyre->id)->where('status',1)->latest()->first();
                                        @endphp
                                    <td>
                                        {{$tyre->tyre_number}}
                                        <br>
                                        <small class="text-muted">
                                            <strong>{{ __('CreatedBy:') }}</strong> {{$tyre->user ? $tyre->user->name : ""}} {{$tyre->user ? $tyre->user->surname : ""}}<br>
                                            <strong>{{ __('CreatedOn:') }}</strong> {{$tyre->created_at ? \Carbon\Carbon::parse($tyre->created_at)->format('Y-m-d') : ""}}<br>
                                            <strong>{{ __('GRV#:') }}</strong>
                                            @if ($tyre->goods_received)
                                                <a href="{{route('goods_receiveds.show',$tyre->goods_received->id)}}">{{$tyre->goods_received->goods_received_number}}</a>
                                            @else
                                                &mdash;
                                            @endif
                                        </small>
                                    </td>
                                    <td>
                                         {{$tyre->product ? $tyre->product->name : ""}} <strong>{{$tyre->product && $tyre->product->brand ? "(".$tyre->product->brand->name.")" : ""}}</strong>
                                         <br>
                                        <small><strong>{{ __('Type:') }} </strong>
                                            @if ($tyre->type == "Diff")
                                                 <span class="badge bg-primary">{{$tyre->type}}</span>
                                            @elseif($tyre->type == "Supersingle")
                                                <span class="badge bg-info">{{$tyre->type}}</span>
                                            @elseif($tyre->type == "Multipurpose")
                                                <span class="badge bg-success">{{$tyre->type}}</span>
                                            @elseif($tyre->type == "Steer")
                                                <span class="badge bg-active">{{$tyre->type}}</span>
                                            @endif
                                           </small> <br>
                                           <small><strong>{{ __('SN#:') }}</strong> {{$tyre->serial_label}}</small>
                                    </td>
                                    <td>
                                        {{$tyre->width}} / {{$tyre->aspect_ratio}} R {{$tyre->diameter}}
                                        <br>
                                        <small><strong>{{ __('Tread Depth(') }}<i>{{ __('mm') }}</i>): </strong> {{ is_numeric($tyre->thread_depth) ? number_format((float)$tyre->thread_depth, 2) : ($tyre->thread_depth ?: "-") }}</small>
                                        <br>
                                        <small><strong>{{ __('Pressure(') }}<i>{{ __('psi') }}</i>): </strong> {{ is_numeric($tyre->pressure_psi) ? number_format((float)$tyre->pressure_psi, 2) : ($tyre->pressure_psi ?: "-") }}</small>
                                        <br>
                                        <small><strong>{{ __('Life Span(') }}<i>{{ __('kms') }}</i>): </strong> {{ is_numeric($tyre->life_span) ? number_format((float)$tyre->life_span, 2) : ($tyre->life_span ?: "-") }}</small>

                                    
                                    </td>
                                    <td>
                                        @if ($tyre->disposed)
                                            <span class="badge bg-dark">{{ __('Disposed') }}</span>
                                            <br>
                                        @endif
                                        @if ($assignment)
                                            <a href="{{route('tyre_assignments.show',$assignment->id)}}" style="color: blue">
                                            @if ($assignment->horse)
                                                Horse: {{$assignment->horse->identifier_label}}
                                            @elseif($assignment->trailer)
                                                Trailer: {{$assignment->trailer->identifier_label}}
                                            @elseif($assignment->vehicle)
                                                Vehicle: {{$assignment->vehicle->identifier_label}}
                                            @endif
                                            </a>
                                            <br>
                                            <small><strong>{{$assignment->axle}} {{$assignment->position}}</strong></small>
                                        @elseif ($tyre->disposed)
                                        @elseif ($tyre->retread != 0)
                                            <span class="badge bg-warning">{{ __('Retread') }}</span>
                                        @elseif ($tyre->goods_received && $tyre->goods_received->authorization === 'pending')
                                            <span class="badge bg-warning">{{ __('Awaiting GRV approval') }}</span>
                                            <br><small>{{ $tyre->goods_received->goods_received_number }} &middot; not dispatchable until approved</small>
                                        @elseif ((float) $tyre->balance <= 0)
                                            <span class="badge bg-info">Out of store &middot; not fitted</span>
                                            @if ($awaiting = $tyre->awaitingFitmentLabel())
                                                <br><small>{{ $awaiting }}</small>
                                            @endif
                                        @else
                                            <span class="badge bg-success">{{ __('Instore') }}</span>
                                            <br>
                                            {{$tyre->store ? $tyre->store->name : ""}}
                                        @endif
                                    </td>
                                    <td>
                                        <small>
                                            <strong>{{ __('Acquisition:') }} </strong>
                                            {{
                                                !empty($tyre->purchase_date)
                                                    ? \Carbon\Carbon::parse($tyre->purchase_date)->format('d M Y')
                                                    : '-'
                                            }}
                                        </small>
                                        <br>

                                        <small>
                                            <strong>{{ __('Age:') }} </strong>
                                            {{ $tyre->age ?? '-' }}
                                        </small>

                                        @if($assignment)
                                            <br>

                                            <small>
                                                <strong>{{ __('Fitted:') }} </strong>
                                                {{ is_numeric($assignment->starting_odometer) ? number_format((float)$assignment->starting_odometer) : '-' }}
                                            </small>
                                            <br>

                                            <small>
                                                <strong>{{ __('Current:') }} </strong>
                                                {{
                                                    is_numeric($assignment->ending_odometer)
                                                        ? number_format((float)$assignment->ending_odometer)
                                                        : (
                                                            is_numeric($assignment->horse?->mileage)
                                                                ? number_format((float)$assignment->horse->mileage)
                                                                : '-'
                                                        )
                                                }}
                                            </small>
                                            <br>

                                            <small>
                                                <strong>{{ __('Travelled:') }} </strong>
                                                {{ is_numeric($assignment->travelled_km) ? number_format((float)$assignment->travelled_km) : '0' }} km
                                            </small>
                                            <br>

                                            <small>
                                                <strong>{{ __('Life(Standard):') }} </strong>
                                                {{ is_numeric($tyre->life_span) ? number_format((float)$tyre->life_span) : '0' }} km
                                            </small>
                                            <br>

                                            <small>
                                                <strong>{{ __('Remaining:') }} </strong>
                                                @php
                                                    $rem = $assignment->remaining_km;
                                                    $pct = $assignment->remaining_pct;
                                                @endphp

                                                {{ is_numeric($rem) ? number_format((float)$rem).' km' : '-' }}

                                                @if(is_numeric($pct))
                                                    ({{ number_format((float)$pct, 2) }}%)
                                                @endif
                                            </small>
                                            <br>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                                $checklist_result = App\Models\ChecklistResult::where('tyre_id',$tyre->id)->latest()->first();
                                                if ($checklist_result) {
                                                    $tread_depth_mm = $checklist_result->tread_depth_mm;
                                                    $pressure_psi = $checklist_result->pressure_psi;
                                                    $valve_ok = $checklist_result->valve_ok;
                                                    $sidewall_damage = $checklist_result->sidewall_damage;
                                                    $rim_condition = $checklist_result->rim_condition;
                                                    $wheel_nuts_torqued = $checklist_result->wheel_nuts_torqued;
                                                    $axle_match = $checklist_result->axle_match;
                                                    $notes = $checklist_result->notes;
                                                    $action_required = $checklist_result->action_required;
                                                    $rating = $checklist_result->rating;
                                                }
                                        @endphp 
                                        
                                        @if ($checklist_result)
                                           <small><strong>{{ __('Tread Depth(') }}<i>{{ __('mm') }}</i>):</strong>  <span class="badge bg-{{$this->badge($tyre->id,'depth')}}">{{$tread_depth_mm}}</span> </small> <br>
                                           <small><strong>{{ __('Tyre Pressure(') }}<i>{{ __('psi') }}</i>):</strong> <span class="badge bg-{{$this->badge($tyre->id,'pressure')}}">{{$pressure_psi}}</span> </small> <br>
                                           <small><strong>{{ __('Valve:') }} </strong> {{$valve_ok == 1 ? "Air Tight" : "Leaking"}}</small> <br>
                                           <small><strong>{{ __('Sidewall Damage:') }} </strong> {{$sidewall_damage}}</small> <br>
                                           <small><strong>{{ __('Rim Condition:') }} </strong> {{$rim_condition}}</small> <br>
                                           <small><strong>{{ __('Wheelnuts Torqued:') }}</strong> {{$wheel_nuts_torqued == 1 ? "Yes" : "No"}}</small> <br>
                                           <small><strong>{{ __('Axle Match:') }}</strong> {{$axle_match == 1 ? "Match" : "Not Matching"}}</small> <br>
                                           <small><strong>{{ __('Overal Rating:') }}</strong>  @for ($i = 1; $i <= 5; $i++)
                                        <span style="color: {{ $i <= $rating ? '#FFD700' : '#ccc' }};">★</span>
                                    @endfor</small> <br>
                                           <small><strong>{{ __('Notes:') }}</strong> {{Str::limit($notes,30,'...')}}</small> <br>
                                           <small><strong>{{ __('Action:') }}</strong> {{$action_required}}</small> <br>
                                        @endif
                                        {{-- <span class="badge bg-{{$tyre->retread == 0 ? "success" : "warning"}}">{{$tyre->retread == 0 ? "Fit for use" : "Retread"}}</span> --}}
                                    </td>
                                    <td>{{$tyre->qty}}</td>
                                    <td>{{$tyre->currency ? $tyre->currency->name : ""}}</td>
                                    <td>
                                        {{$tyre->currency ? $tyre->currency->symbol : ""}}{{number_format(is_numeric($tyre->amount) ? (float)$tyre->amount : 0, 2)}}  
                                    </td>
                                    <td>
                                        {{$tyre->currency ? $tyre->currency->symbol : ""}}{{number_format(is_numeric($tyre->tax_amount) ? (float)$tyre->tax_amount : 0, 2)}}  
                                    </td>
                                    <td>
                                        {{$tyre->currency ? $tyre->currency->symbol : ""}}{{number_format(is_numeric($tyre->cost) ? (float)$tyre->cost : 0, 2)}}  
                                    </td>
                                    <td>
                                         {{$tyre->currency ? $tyre->currency->symbol : ""}}{{number_format(is_numeric($tyre->total) ? (float)$tyre->total : 0, 2)}}  
                                        @if (Auth::user()->employee->company->currency_id != $tyre->currency_id)
                                            <br>
                                            <small>
                                                <strong>{{ __('Exc Rate:') }}</strong> {{number_format(is_numeric($tyre->exchange_rate) ? (float)$tyre->exchange_rate : 0, 2)}} <br>
                                                <strong>{{ __('Exc Total:') }}</strong> {{Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->name : ""}} {{Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->symbol : ""}}{{number_format(is_numeric($tyre->exchange_amount) ? (float)$tyre->exchange_amount : 0, 2)}}
                                            </small>
                                        @endif
                                    </td>
                                 
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{ route('tyres.show',$tyre->id) }}" ><i class="fa fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                <li><a href="{{ route('tyres.edit',$tyre->id) }}" ><i class="fa fa-edit color-success"></i>{{ __('Edit') }}</a></li>
                                                <li><a href="#" wire:click="showDispose({{$tyre->id}})"  ><i class="fa fa-times color-warning"></i> {{ __('Dispose') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#tyreDeleteModal{{ $tyre->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('tyres.delete')
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="13">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Tyres Found ....') }}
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
                                    @if (isset($tyres))
                                        {{ $tyres->links() }} 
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


    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="disposeModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Dispose Tyre') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="dispose()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Dispose Item') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="dispose" class="form-control" required >
                                   <option value="">{{ __('Select Option') }}</option>
                                   <option value="1">{{ __('Yes') }}</option>
                                   <option value="0">{{ __('No') }}</option>
                               </select>
                                @error('dispose') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter Date') }}" required />
                                @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="name">{{ __('Reason') }}<span class="required" style="color: red">*</span></label>
                      <textarea class="form-control" wire:model.debounce.300ms="comments" cols="30" rows="3" required></textarea>
                        @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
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


    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="tyresImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Tyres') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form action="{{route('tyres.import')}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Upload Tyres Excel File') }}</label>
                        @include('includes.import-template-link', ['template' => 'Tyres Import File.xlsx'])
                        <input type="file" class="form-control" name="file" placeholder="{{ __('Upload Loading Points File') }}" >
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


    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="tyreEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Tyre') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                    <div class="form-group">
                        <label for="width">{{ __('Tyre Number') }}</label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="tyre_number"  placeholder="{{ __('Tyre Number') }}" required />
                        @error('tyre_number') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="country">{{ __('Product(s)') }}<span class="required" style="color: red">*</span></label>
                       <select wire:model.debounce.300ms="product_id" class="form-control" required>
                           <option value="">{{ __('Select Product') }}</option>
                         @foreach ($products as $product)
                            <option value="{{$product->id}}"> {{$product->brand ? $product->brand->name : ""}} {{$product->name}}</option>
                         @endforeach
                       </select>
                        @error('product_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="width">{{ __('Serial Number') }}</label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="serial_number"  placeholder="{{ __('Serial Number') }}" required />
                        @error('serial_number') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="width">{{ __('Width') }}<i>{{ __('(mL)') }}</i> /</label>
                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="width"  placeholder="{{ __('Width') }}" required>
                        @error('width') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="aspect_ratio">{{ __('A/Ratio (R)') }}</label>
                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="aspect_ratio" placeholder="{{ __('Aspect Ratio') }}" required />
                        @error('aspect_ratio') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="diameter">{{ __('Diameter') }}<i>{{ __('(in)') }}</i></label>
                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="diameter"  placeholder="{{ __('Diameter') }}" required />
                        @error('diameter') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="width">{{ __('Rate') }}</label>
                        <input type="number" class="form-control" step="any" wire:model.debounce.300ms="amount"   required />
                        @error('amount') <span class="text-danger error">{{ $message }}</span>@enderror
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

