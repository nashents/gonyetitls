<div>
    <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
        <thead>
          <tr>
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
          <tr>
            @php
                                $assignment = App\Models\TyreAssignment::with(['horse','tyre'])->where('tyre_id',$tyre->id)->where('status',1)->latest()->first();
                            @endphp
                        <td>
                            @if ($tyre->product)
                                {{$tyre->product->brand ? $tyre->product->brand->name : ""}} {{$tyre->product ? $tyre->product->name : ""}}
                                <br>
                            @endif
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
                            @else
                                @if ($tyre->retread == 0)
                                    <span class="badge bg-success">{{ __('Instore') }}</span>
                                    <br>
                                    {{$tyre->store ? $tyre->store->name : ""}}
                                @else
                                    <span class="badge bg-warning">{{ __('Retread') }}</span>
                                @endif  
                            @endif
                        </td>
                            <td>
                                <small><strong>{{ __('Acquisition:') }} </strong> {{Carbon\Carbon::parse($tyre->purchase_date)->format('d M Y')}}</small><br>
                                <small><strong>{{ __('Age:') }} </strong> {{ $tyre->age ?? '-' }}</small>
                            @if ($assignment)
                                <br>
                                <small><strong>{{ __('Fitted:') }} </strong> {{ number_format($assignment->starting_odometer) }}</small> <br>
                                <small><strong>{{ __('Current:') }} </strong> {{ $assignment->ending_odometer ? number_format($assignment->ending_odometer) : number_format($assignment->horse->mileage ?? 0) }}</small> <br>
                                <small><strong>{{ __('Travelled:') }} </strong> {{ number_format($assignment->travelled_km ?? 0) }} km</small> <br>
                                <small><strong>{{ __('Life(Standard):') }} </strong> {{ is_numeric($tyre->life_span) ? number_format((float)$tyre->life_span) : 0 }} km</small> <br>
                                <small><strong>{{ __('Remaining:') }} </strong>
                                    @php $rem = $assignment->remaining_km; $pct = $assignment->remaining_pct; @endphp
                                        {{ is_null($rem) ? '-' : number_format($rem) . ' km' }}
                                    @if(!is_null($pct))
                                        ({{ $pct }}%)
                                    @endif</small> <br>
                            @endif
                        </td>
                        <td>
                            @php
                                    $checklist_result = App\Models\ChecklistResult::where('tyre_id',$tyre->id)->first();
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
                      </ul>
                </div>
        </td>
          </tr>
          @empty
          <tr>
            <td colspan="10">
                <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                    {{ __('No tyres from store found ....') }}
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
</div>
