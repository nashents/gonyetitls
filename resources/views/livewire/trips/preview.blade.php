<div>
@section('extra-css')
    <style>
      :root{
        --accent: {{$company->color}};
      }
      .tag { display:inline-block; padding:2px 8px; border-radius:999px; border:1px solid var(--line); font-size:12px; }
      .tag.planned    { background:#eff6ff; border-color:#bfdbfe; }
      .tag.in-transit { background:#fffbeb; border-color:#fde68a; }
      .tag.completed  { background:#ecfdf5; border-color:#a7f3d0; }
      .tag.cancelled  { background:#fef2f2; border-color:#fecaca; }
      .tag.paid       { background:#ecfdf5; border-color:#a7f3d0; }
      .tag.unpaid     { background:#fef2f2; border-color:#fecaca; }
      .tag.partial    { background:#fffbeb; border-color:#fde68a; }
      .loss           { color:#dc2626; font-weight:600; }
    </style>
@endsection

@php
  $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';

  $statusClass = match(strtolower($trip->trip_status ?? '')) {
    'in transit', 'in-transit' => 'in-transit',
    'completed'                => 'completed',
    'cancelled'                => 'cancelled',
    default                    => 'planned',
  };

  $payClass = match(strtolower($trip->payment_status ?? '')) {
    'paid'    => 'paid',
    'partial' => 'partial',
    default   => 'unpaid',
  };

  // This document is handed to the driver, so no rate/freight is shown on it.

  // trip -> trip_transport_orders -> transport_order -> customer
  $tripTransportOrders = $trip->trip_transport_orders ?? collect();

  $authorizer     = App\Models\User::find($trip->authorized_by_id);
  $dn             = $trip->delivery_note;
  $visibleExpenses = $trip->trip_expenses->filter(fn ($e) => $e->showsOnTripSheet());
  $cmrDetail       = $trip->cmr_detail;
  $consignorContact = $trip->customer?->contacts?->first();
  $consigneeContact = $trip->consignee?->contacts?->first();
@endphp

  <!-- Action bar -->
  <div class="action-bar">
    <button class="btn" type="button" onclick="window.history.back()">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
      Back
    </button>
    <button class="btn" type="button" onclick="window.print()">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18h12v4H6v-4zM6 14h12v2H6v-2z" /></svg>
      Print
    </button>
  </div>

  <section class="doc" data-entity="tripsheet">

    <!-- ===== Header ===== -->
    <header class="header">
      <div class="brand">
        <img class="brand__logo" src="{{asset('images/uploads/'.$company->logo)}}" alt="Company Logo" onerror="this.style.display='none'" />
        <div>
          <div class="brand__name">{{$company->name}}</div>
          <div class="brand__meta">
            <span>{{$company->street_address}} {{$company->suburb}} {{$company->city}} {{$company->country}}</span><br />
            {{ __('Tel:') }} <span>{{$company->phonenumber}}</span>
            @if($company->second_phonenumber) · {{$company->second_phonenumber}} @endif
            @if($company->third_phonenumber)  · {{$company->third_phonenumber}}  @endif
            · Email: <span>{{$company->email}}</span>
            @if($company->second_email) · {{$company->second_email}} @endif
          </div>
        </div>
      </div>

      <aside class="meta">
        <h1>{{ __('Trip Sheet') }}</h1>
        <dl class="meta-grid">
          <dt>{{ __('Trip #') }}</dt>
          <dd class="mono">{{$trip->trip_number}}{{$trip->trip_ref ? '/'.$trip->trip_ref : ''}}</dd>

          <dt>{{ __('Start Date') }}</dt>
          <dd>{{preg_match($pattern, $trip->start_date) ? \Carbon\Carbon::parse($trip->start_date)->format('d M Y H:i') : $trip->start_date}}</dd>

          <dt>{{ __('Trip Status') }}</dt>
          <dd><span class="tag {{$statusClass}}">{{ucfirst($trip->trip_status ?? 'Planned')}}</span></dd>

          @if($trip->payment_status)
          <dt>{{ __('Payment Status') }}</dt>
          <dd><span class="tag {{$payClass}}">{{ucfirst($trip->payment_status)}}</span></dd>
          @endif
        </dl>
      </aside>
    </header>

    <div class="hr"></div>

    <!-- ===== Trip Details ===== -->
    <section class="card">
      <h3>{{ __('Trip Details') }}</h3>
      <div class="kv" style="grid-template-columns: 180px 1fr 180px 1fr;">
        <div class="k">{{ __('Trip #') }}</div>
        <div class="v mono">{{$trip->trip_number}}{{$trip->trip_ref ? '/'.$trip->trip_ref : ''}}</div>

        <div class="k">{{ __('Trip Type') }}</div>
        <div class="v">{{$trip->trip_type?->name ?? '-'}}</div>

        @if($trip->manifest_number)
        <div class="k">{{ __('Manifest #') }}</div><div class="v mono">{{$trip->manifest_number}}</div>
        @endif

        @if($trip->cd3_number)
        <div class="k">{{ __('CD3 #') }}</div><div class="v mono">{{$trip->cd3_number}}</div>
        @endif

        @if($trip->cd1_number)
        <div class="k">{{ __('CD1 #') }}</div><div class="v mono">{{$trip->cd1_number}}</div>
        @endif

        @if($trip->trip_group)
        <div class="k">{{ __('Trip Tracking') }}</div><div class="v">{{$trip->trip_group->name}}</div>
        @endif

        <div class="k">{{ __('Transporter') }}</div>
        <div class="v">{{$trip->transporter?->name ?? '-'}}</div>

        @if(isset($trip->broker))
        <div class="k">{{ __('Broker') }}</div><div class="v">{{$trip->broker->name}}</div>
        @endif
      </div>
    </section>

    <!-- ===== Parties (Consignor / Consignee) ===== -->
    @if($trip->customer || $trip->consignee)
    <section class="grid-2" style="margin-top:12px;">
      @if($trip->customer)
      <div class="card">
        <h3>{{ __('Consignor') }}</h3>
        <div class="kv">
          <div class="k">{{ __('Name') }}</div><div class="v">{{$trip->customer->name}}</div>
          @if($trip->customer->street_address || $trip->customer->city)
          <div class="k">{{ __('Address') }}</div>
          <div class="v">{{$trip->customer->street_address}} {{$trip->customer->suburb}} {{$trip->customer->city}} {{$trip->customer->country}}</div>
          @endif
          @if($trip->customer->phonenumber)
          <div class="k">{{ __('Phone') }}</div><div class="v">{{$trip->customer->phonenumber}}</div>
          @endif
          @if($trip->customer->email)
          <div class="k">Email</div><div class="v">{{$trip->customer->email}}</div>
          @endif
          @if($consignorContact)
          <div class="k">{{ __('Contact Person') }}</div>
          <div class="v">{{$consignorContact->name}} {{$consignorContact->surname}} @if($consignorContact->phonenumber) · {{$consignorContact->phonenumber}} @endif</div>
          @endif
        </div>
      </div>
      @endif
      @if($trip->consignee)
      <div class="card">
        <h3>{{ __('Consignee') }}</h3>
        <div class="kv">
          <div class="k">{{ __('Name') }}</div><div class="v">{{$trip->consignee->name}}</div>
          @if($trip->consignee->street_address || $trip->consignee->city)
          <div class="k">{{ __('Address') }}</div>
          <div class="v">{{$trip->consignee->street_address}} {{$trip->consignee->suburb}} {{$trip->consignee->city}} {{$trip->consignee->country}}</div>
          @endif
          @if($trip->consignee->phonenumber)
          <div class="k">{{ __('Phone') }}</div><div class="v">{{$trip->consignee->phonenumber}}</div>
          @endif
          @if($trip->consignee->email)
          <div class="k">Email</div><div class="v">{{$trip->consignee->email}}</div>
          @endif
          @if($consigneeContact)
          <div class="k">{{ __('Contact Person') }}</div>
          <div class="v">{{$consigneeContact->name}} {{$consigneeContact->surname}} @if($consigneeContact->phonenumber) · {{$consigneeContact->phonenumber}} @endif</div>
          @endif
        </div>
      </div>
      @endif
    </section>
    @endif

    <!-- ===== Transport Orders ===== -->
    @if($tripTransportOrders->count() > 0)
    <section class="card" style="margin-top:12px;">
      <h3>{{ __('Transport Orders') }}</h3>
      <table class="tbl" role="table" aria-label="Transport Orders">
        <thead>
          <tr>
            <th class="center" style="width:4%">#</th>
            <th style="width:14%">{{ __('Order #') }}</th>
            <th style="width:18%">{{ __('Customer') }}</th>
            <th style="width:12%">{{ __('Cargo') }}</th>
            <th class="right" style="width:9%">{{ __('Weight') }}</th>
            <th class="right" style="width:9%">{{ __('Quantity') }}</th>
            <th style="width:10%">{{ __('From') }}</th>
            <th style="width:10%">{{ __('To') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach($tripTransportOrders as $tto)
          @php $to = $tto->transport_order; @endphp
          <tr>
            <td class="center">{{$loop->iteration}}</td>
            <td class="mono">{{$to?->order_number ?? '-'}}</td>
            <td>{{$to?->customer?->name ?? '-'}}</td>
            <td>{{$to?->cargo?->name ?? $to?->cargo_description ?? '-'}}</td>
            <td class="right">{{$to?->weight ? $to->weight.' T' : '-'}}</td>
            <td class="right">{{$to?->quantity ? $to->quantity.' '.($to->measurement ?? '') : '-'}}</td>
            <td>
              @php $fD = $to?->fromDestination; @endphp
              {{$fD ? optional($fD->country)->name.' '.$fD->city : '-'}}
            </td>
            <td>
              @php $tD = $to?->toDestination; @endphp
              {{$tD ? optional($tD->country)->name.' '.$tD->city : '-'}}
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </section>
    @endif

    <!-- ===== Equipment & Driver ===== -->
    <section class="grid-2" style="margin-top:12px;">

      <div class="card">
        <h3>{{ __('Equipment') }}</h3>
        <div class="kv">
          @if($trip->horse)
            <div class="k">{{ __('Horse') }}</div>
            <div class="v">
              {{optional($trip->horse->horse_make)->name}} {{optional($trip->horse->horse_model)->name}}
              {{$trip->horse->registration_number}}
            </div>
            <div class="k">{{ __('Fleet #') }}</div>
            <div class="v">{{$trip->horse->fleet_number ?? '-'}}</div>
          @elseif($trip->vehicle)
            <div class="k">{{ __('Vehicle') }}</div>
            <div class="v">
              {{optional($trip->vehicle->vehicle_make)->name}} {{optional($trip->vehicle->vehicle_model)->name}}
              {{$trip->vehicle->registration_number}}
            </div>
          @endif

          @if($trip->trailers->count() > 0)
          <div class="k">{{ __('Trailer(s)') }}</div>
          <div class="v">
            @foreach($trip->trailers as $trailer)
              {{$trailer->make}} {{$trailer->model}} {{$trailer->identifier_label}}<br>
            @endforeach
          </div>
          @endif
        </div>
      </div>

      <div class="card">
        <h3>{{ __('Driver') }}</h3>
        <div class="kv">
          <div class="k">{{ __('Driver Name') }}</div>
          <div class="v">
            {{$trip->driver?->employee?->name ?? '-'}} {{$trip->driver?->employee?->surname ?? ''}}
          </div>

          <div class="k">{{ __('ID Number') }}</div>
          <div class="v">{{$trip->driver?->employee?->idnumber ?? '-'}}</div>

          @if($trip->driver?->license_number)
          <div class="k">{{ __('License #') }}</div>
          <div class="v">{{$trip->driver->license_number}} @if($trip->driver->class) (Class {{$trip->driver->class}}) @endif</div>
          @endif

          @if($trip->driver?->license_expiry_date)
          <div class="k">{{ __('License Expiry') }}</div>
          <div class="v">{{\Carbon\Carbon::parse($trip->driver->license_expiry_date)->format('d M Y')}}</div>
          @endif

          @if($trip->driver?->passport_number)
          <div class="k">{{ __('Passport #') }}</div>
          <div class="v">{{$trip->driver->passport_number}}</div>
          @endif

          @if($trip->notes)
          <div class="k">{{ __('Instructions') }}</div>
          <div class="v">{{$trip->notes}}</div>
          @endif
        </div>
      </div>

    </section>

    <!-- ===== Route & Schedule ===== -->
    <section class="card" style="margin-top:12px;">
      <h3>Route &amp; Schedule</h3>
      <div class="kv" style="grid-template-columns: 180px 1fr 180px 1fr;">

        @php
          $fromDest = App\Models\Destination::find($trip->from);
          $toDest   = App\Models\Destination::find($trip->to);
        @endphp

        <div class="k">{{ __('Origin') }}</div>
        <div class="v">{{$fromDest ? optional($fromDest->country)->name.' '.$fromDest->city : '-'}}</div>

        <div class="k">{{ __('Destination') }}</div>
        <div class="v">{{$toDest ? optional($toDest->country)->name.' '.$toDest->city : '-'}}</div>

        @if($trip->loading_point)
        <div class="k">{{ __('Loading Point') }}</div><div class="v">{{$trip->loading_point->name}}</div>
        @endif

        @if($trip->offloading_point)
        <div class="k">{{ __('Offloading Point') }}</div><div class="v">{{$trip->offloading_point->name}}</div>
        @endif

        @if($trip->arrive_loading_point)
        <div class="k">{{ __('Arrive Loading Point') }}</div>
        <div class="v">{{preg_match($pattern, $trip->arrive_loading_point) ? \Carbon\Carbon::parse($trip->arrive_loading_point)->format('d M Y H:i') : $trip->arrive_loading_point}}</div>
        @endif

        @if($trip->depart_loading_point)
        <div class="k">{{ __('Depart Loading Point') }}</div>
        <div class="v">{{preg_match($pattern, $trip->depart_loading_point) ? \Carbon\Carbon::parse($trip->depart_loading_point)->format('d M Y H:i') : $trip->depart_loading_point}}</div>
        @endif

        @if($trip->arrive_offloading_point)
        <div class="k">{{ __('Arrive Offloading Point') }}</div>
        <div class="v">{{preg_match($pattern, $trip->arrive_offloading_point) ? \Carbon\Carbon::parse($trip->arrive_offloading_point)->format('d M Y H:i') : $trip->arrive_offloading_point}}</div>
        @endif

        @if($trip->depart_offloading_point)
        <div class="k">{{ __('Depart Offloading Point') }}</div>
        <div class="v">{{preg_match($pattern, $trip->depart_offloading_point) ? \Carbon\Carbon::parse($trip->depart_offloading_point)->format('d M Y H:i') : $trip->depart_offloading_point}}</div>
        @endif



        @if($trip->route)
        <div class="k">{{ __('Route') }}</div><div class="v">{{$trip->route->name}}</div>
        @endif

        @if($trip->distance)
        <div class="k">{{ __('Distance') }}</div><div class="v">{{$trip->distance}} km</div>
        @endif

        <div class="k">{{ __('Start Date') }}</div>
        <div class="v">{{preg_match($pattern, $trip->start_date) ? \Carbon\Carbon::parse($trip->start_date)->format('d M Y H:i') : $trip->start_date}}</div>

        @if($trip->end_date)
        <div class="k">{{ __('Est. End Date') }}</div>
        <div class="v">{{preg_match($pattern, $trip->end_date) ? \Carbon\Carbon::parse($trip->end_date)->format('d M Y H:i') : $trip->end_date}}</div>
        @endif

        @if(preg_match($pattern, $trip->start_date) && $trip->end_date && preg_match($pattern, $trip->end_date))
        <div class="k">{{ __('Standard Duration') }}</div>
        <div class="v">{{\Carbon\Carbon::parse($trip->start_date)->diffInDays($trip->end_date)}} Day(s)</div>
        @endif

        @if($trip->borders->count() > 0)
        <div class="k">{{ __('Borders') }}</div>
        <div class="v">@foreach($trip->borders as $b) {{$b->name}}<br> @endforeach</div>
        @endif

        @if($trip->truck_stops->count() > 0)
        <div class="k">{{ __('Truck Stops') }}</div>
        <div class="v">@foreach($trip->truck_stops as $s) {{$s->name}} {{$s->rating}}<br> @endforeach</div>
        @endif

        @if($trip->clearing_agents->count() > 0)
        <div class="k">{{ __('Clearing Agents') }}</div>
        <div class="v">
          @foreach($trip->clearing_agents as $a)
            {{$a->name}} · {{$a->email}} · {{$a->phonenumber}}<br>
          @endforeach
        </div>
        @endif

      </div>
    </section>

    <!-- ===== Fuel Orders ===== -->
    @if($trip->fuels->where('authorization','approved')->count() > 0)
    <section class="card" style="margin-top:12px;">
      <h3>{{ __('Fuel Orders') }}</h3>
      <table class="tbl" role="table" aria-label="Fuel Orders">
        <thead>
          <tr>
            <th class="center" style="width:4%">#</th>
            <th>{{ __('Order #') }}</th>
            <th>{{ __('Type') }}</th>
            <th>{{ __('Container') }}</th>
            <th>{{ __('Fuel Type') }}</th>
            <th class="right">{{ __('Quantity') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach($trip->fuels->where('authorization','approved') as $fuel)
          <tr>
            <td class="center">{{$loop->iteration}}</td>
            <td class="mono">{{$fuel->order_number}}</td>
            <td>{{$fuel->fillup == 1 ? 'Initial' : 'Top-up'}}</td>
            <td>{{$fuel->container?->name ?? '-'}}</td>
            <td>{{$fuel->container?->fuel_type ?? '-'}}</td>
            <td class="right">{{$fuel->quantity ? $fuel->quantity.'L' : '-'}}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </section>
    @endif

    <!-- ===== Loading / Offloading & Losses ===== -->
    @if($dn && ($dn->loaded_weight || $dn->loaded_quantity || $dn->loaded_litreage || $dn->loaded_litreage_at_20 || $dn->loaded_freight))
    <section class="card" style="margin-top:12px;">
      <h3>Loading / Offloading &amp; Losses</h3>
      <table class="tbl" role="table" aria-label="Loading Offloading">
        <thead>
          <tr>
            <th style="width:28%">{{ __('Measure') }}</th>
            <th class="right">{{ __('Scheduled') }}</th>
            <th class="right">{{ __('Loaded') }}</th>
            <th class="right">{{ __('Offloaded') }}</th>
            <th class="right">{{ __('Loss') }}</th>
          </tr>
        </thead>
        <tbody>

          @if($trip->weight || $dn->loaded_weight || $dn->offloaded_weight)
          @php $wLoss = ($dn->loaded_weight > 0 && $dn->offloaded_weight > 0) ? $dn->loaded_weight - $dn->offloaded_weight : null; @endphp
          <tr>
            <td>{{ __('Weight (Tons)') }}</td>
            <td class="right">{{$trip->weight ?? '-'}}</td>
            <td class="right">{{$dn->loaded_weight ?? '-'}}</td>
            <td class="right">{{$dn->offloaded_weight ?? '-'}}</td>
            <td class="right">@isset($wLoss)<span class="{{$wLoss > 0 ? 'loss' : ''}}">{{$wLoss}}</span>@else -@endisset</td>
          </tr>
          @endif

          @if($trip->quantity || $dn->loaded_quantity || $dn->offloaded_quantity)
          @php $qLoss = ($dn->loaded_quantity > 0 && $dn->offloaded_quantity > 0) ? $dn->loaded_quantity - $dn->offloaded_quantity : null; @endphp
          <tr>
            <td>{{ __('Quantity (') }}{{$trip->measurement}})</td>
            <td class="right">{{$trip->quantity ?? '-'}}</td>
            <td class="right">{{$dn->loaded_quantity ?? '-'}}</td>
            <td class="right">{{$dn->offloaded_quantity ?? '-'}}</td>
            <td class="right">@isset($qLoss)<span class="{{$qLoss > 0 ? 'loss' : ''}}">{{$qLoss}}</span>@else -@endisset</td>
          </tr>
          @endif

          @if($trip->litreage || $dn->loaded_litreage || $dn->offloaded_litreage)
          @php $lLoss = ($dn->loaded_litreage > 0 && $dn->offloaded_litreage > 0) ? $dn->loaded_litreage - $dn->offloaded_litreage : null; @endphp
          <tr>
            <td>{{ __('Litreage Ambient (') }}{{$trip->measurement}})</td>
            <td class="right">{{$trip->litreage ?? '-'}}</td>
            <td class="right">{{$dn->loaded_litreage ?? '-'}}</td>
            <td class="right">{{$dn->offloaded_litreage ?? '-'}}</td>
            <td class="right">@isset($lLoss)<span class="{{$lLoss > 0 ? 'loss' : ''}}">{{$lLoss}}</span>@else -@endisset</td>
          </tr>
          @endif

          @if($trip->litreage_at_20 || $dn->loaded_litreage_at_20 || $dn->offloaded_litreage_at_20)
          @php $l20Loss = ($dn->loaded_litreage_at_20 > 0 && $dn->offloaded_litreage_at_20 > 0) ? $dn->loaded_litreage_at_20 - $dn->offloaded_litreage_at_20 : null; @endphp
          <tr>
            <td>Litreage @ 20°C ({{$trip->measurement}})</td>
            <td class="right">{{$trip->litreage_at_20 ?? '-'}}</td>
            <td class="right">{{$dn->loaded_litreage_at_20 ?? '-'}}</td>
            <td class="right">{{$dn->offloaded_litreage_at_20 ?? '-'}}</td>
            <td class="right">@isset($l20Loss)<span class="{{$l20Loss > 0 ? 'loss' : ''}}">{{$l20Loss}}</span>@else -@endisset</td>
          </tr>
          @endif

          @if($dn->loaded_freight || $dn->offloaded_freight)
          @php
            $fLoss = ($dn->loaded_freight > 0 && $dn->offloaded_freight > 0) ? $dn->loaded_freight - $dn->offloaded_freight : null;
            $sym   = $trip->currency?->symbol;
          @endphp
          <tr>
            <td>{{ __('Freight (') }}{{$trip->currency?->name}})</td>
            <td class="right">-</td>
            <td class="right">{{$sym}}{{number_format($dn->loaded_freight, 2)}}</td>
            <td class="right">{{$sym}}{{number_format($dn->offloaded_freight, 2)}}</td>
            <td class="right">@isset($fLoss)<span class="{{$fLoss > 0 ? 'loss' : ''}}">{{$sym}}{{number_format($fLoss, 2)}}</span>@else -@endisset</td>
          </tr>
          @endif

        </tbody>
      </table>
    </section>
    @endif

    <!-- ===== Trip Expenses ===== -->
    @if($visibleExpenses->count() > 0)
    <section class="card" style="margin-top:12px;">
      <h3>Trip Expenses &amp; Allowances</h3>
      <table class="tbl" role="table" aria-label="Trip Expenses">
        <thead>
          <tr>
            <th class="center" style="width:4%">#</th>
            <th style="width:10%">{{ __('Type') }}</th>
            <th>{{ __('Description') }}</th>
            <th style="width:16%">{{ __('Currency') }}</th>
            <th style="width:16%">{{ __('Payment Method') }}</th>
            <th class="right" style="width:14%">{{ __('Amount') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach($visibleExpenses as $tripExpense)
          @php
            $isAllowance = $tripExpense->allowance_id && $tripExpense->allowance;
            $typeLabel   = $isAllowance ? 'Allowance' : 'Expense';
            $typeClass   = $isAllowance ? 'planned' : '';
            $description = $isAllowance ? ($tripExpense->allowance->name ?? '-') : ($tripExpense->expense?->name ?? '-');
          @endphp
          <tr>
            <td class="center">{{$loop->iteration}}</td>
            <td><span class="tag {{$typeClass}}">{{$typeLabel}}</span></td>
            <td>{{$description}}</td>
            <td>{{$tripExpense->currency?->name ?? '-'}}</td>
            <td>{{$tripExpense->payment_method?->name ?? '-'}}</td>
            <td class="right">{{$tripExpense->currency?->symbol}}{{number_format($tripExpense->amount, 2)}}</td>
          </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <td colspan="5" class="right"><strong>{{ __('Total') }}</strong></td>
            <td class="right"><strong>{{number_format($visibleExpenses->sum('amount'), 2)}}</strong></td>
          </tr>
        </tfoot>
      </table>
    </section>
    @endif

    <!-- ===== Insurance ===== -->
    @if($cmrDetail && ($cmrDetail->insurer_name || $cmrDetail->insurance_policy_number || $cmrDetail->insurance_cover_amount))
    <section class="card" style="margin-top:12px;">
      <h3>{{ __('Insurance') }}</h3>
      <div class="kv">
        @if($cmrDetail->insurer_name)
        <div class="k">{{ __('Insurer') }}</div><div class="v">{{$cmrDetail->insurer_name}}</div>
        @endif
        @if($cmrDetail->insurance_policy_number)
        <div class="k">{{ __('Policy #') }}</div><div class="v">{{$cmrDetail->insurance_policy_number}}</div>
        @endif
        @if($cmrDetail->insurance_cover_amount)
        <div class="k">{{ __('Cover Amount') }}</div><div class="v">{{$trip->currency?->symbol}}{{number_format($cmrDetail->insurance_cover_amount, 2)}}</div>
        @endif
      </div>
    </section>
    @endif


    <!-- ===== Comments ===== -->
    @if($trip->comments)
    <section class="card" style="margin-top:12px;">
      <h3>{{ __('Comments / Instructions') }}</h3>
      <div class="notes">{{$trip->comments}}</div>
    </section>
    @endif

    <!-- ===== Authorization ===== -->
    <section class="card" style="margin-top:12px;">
      <h3>{{ __('Authorization') }}</h3>
      <div class="kv" style="grid-template-columns: 140px 1fr 140px 1fr 140px 1fr;">
        <div class="k">{{ __('Checked By') }}</div>
        <div class="v">{{$trip->user?->employee?->name ?? '-'}} {{$trip->user?->employee?->surname ?? ''}}</div>

        <div class="k">{{ __('Authorized By') }}</div>
        <div class="v">
          {{$authorizer?->employee?->name ?? ($authorizer?->name ?? '-')}}
          {{$authorizer?->employee?->surname ?? ''}}
        </div>

        <div class="k">{{ __('Trip Status') }}</div>
        <div class="v">
          <span class="tag {{$statusClass}}">{{ucfirst($trip->trip_status ?? 'Planned')}}</span>
          @if($trip->payment_status)
            &nbsp;<span class="tag {{$payClass}}">{{ucfirst($trip->payment_status)}}</span>
          @endif
        </div>
      </div>
    </section>

    <!-- ===== Sign-off ===== -->
    <section class="signatures">
      <div class="sig"><div class="label">Driver (Name &amp; Sign)</div><div class="line"></div></div>
      <div class="sig"><div class="label">Dispatcher (Name &amp; Sign)</div><div class="line"></div></div>
      <div class="sig"><div class="label">Authorizing Officer (Name &amp; Sign)</div><div class="line"></div></div>
      <div class="sig label-only"><div class="label">{{ __('Customer / Consignee (Stamp)') }}</div></div>
    </section>

    <!-- ===== Footer ===== -->
    <footer class="footer" style="display:flex; justify-content:space-between; align-items:center; margin-top:14px; font-size:12px; color:var(--muted);">
      <div>{{ucfirst($company->name)}} - Trip Sheet for {{$trip->trip_number}}</div>
      <div>{{ __('Generated:') }} <span id="printTimestamp" data-field="generated.at"></span></div>
    </footer>

  </section>
</div>
