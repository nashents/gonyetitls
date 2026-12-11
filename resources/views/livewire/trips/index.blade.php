<div>
    <style>
        .modal-lg {
        max-width: 80%;
    }

        /* Freeze the first 3 data columns (Trip#/Type, Transporter/Driver,
           Horse-Vehicle/Trailer) so they stay visible while scrolling right
           through the rest of the table. */
        .trips-index-table th:nth-child(-n+3),
        .trips-index-table td:nth-child(-n+3) {
            position: sticky;
            background: #fff;
            z-index: 2;
            white-space: normal;
            word-break: break-word;
            overflow-wrap: break-word;
        }
        /* The table scrolls inside its own box (both axes) - sticky header
           and frozen columns stick to this box, not the page. */
        /* Search sits on its own row above the table at any zoom level
           (it used to float and slide over the table when zoomed in). */
        .trips-search-bar {
            clear: both;
            display: flex;
            justify-content: flex-end;
            margin-bottom: 10px;
        }
        .trips-search-bar .form-control { width: 100%; max-width: 520px; }
        .trips-table-scroll {
            clear: both;
            position: relative;
            z-index: 0;
            max-height: 70vh;
            overflow: auto;
            border-bottom: 1px solid #ddd;
        }
        .trips-table-scroll .trips-index-table { margin-bottom: 0; }
        /* Freeze the header row so column headings stay visible while
           scrolling down through the trip rows. */
        .trips-index-table thead th {
            position: sticky;
            top: 0;
            z-index: 3;
            background: #f8f9fa;
            box-shadow: 0 2px 2px -1px rgba(0,0,0,.15);
        }
        /* Header cells that are also frozen columns sit at the intersection
           of both sticky axes, so they need to stack above the other
           sticky headers/columns. */
        .trips-index-table thead th:nth-child(-n+3) { z-index: 4; }
        .trips-index-table tbody tr:nth-child(even) td:nth-child(-n+3) { background: #f8f9fa; }
        .trips-index-table tbody tr:hover td:nth-child(-n+3) { background: #f5f5f5; }
        .trips-index-table th:nth-child(1), .trips-index-table td:nth-child(1) { left: 0; min-width: 230px; max-width: 230px; }
        .trips-index-table th:nth-child(2), .trips-index-table td:nth-child(2) { left: 230px; min-width: 150px; max-width: 150px; }
        .trips-index-table th:nth-child(3), .trips-index-table td:nth-child(3) {
            left: 380px;
            min-width: 170px;
            max-width: 170px;
            box-shadow: 2px 0 4px rgba(0,0,0,.08);
        }

        /* Phones/tablets: 550px of frozen columns leaves no room to scroll the
           rest, so only Trip# stays frozen (narrower); columns 2-3 scroll. */
        @media (max-width: 991px) {
            .trips-index-table th:nth-child(2), .trips-index-table td:nth-child(2),
            .trips-index-table th:nth-child(3), .trips-index-table td:nth-child(3) {
                position: static;
                left: auto;
                box-shadow: none;
                min-width: 140px;
                max-width: none;
            }
            .trips-index-table thead th:nth-child(2),
            .trips-index-table thead th:nth-child(3) { position: sticky; top: 0; z-index: 3; }
            .trips-index-table th:nth-child(1), .trips-index-table td:nth-child(1) {
                min-width: 160px;
                max-width: 160px;
                box-shadow: 2px 0 4px rgba(0,0,0,.08);
            }
            .trips-table-scroll { max-height: 75vh; }
        }
        @media (max-width: 575px) {
            .trips-index-table th:nth-child(1), .trips-index-table td:nth-child(1) {
                min-width: 120px;
                max-width: 120px;
            }
            .trips-index-table { font-size: 12px !important; }
            .trips-search-bar .form-control { max-width: none; }
        }

        .trips-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .trips-toolbar-group { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .trips-toolbar .btn { margin: 0 !important; white-space: nowrap; }
        .trips-toolbar .btn i { margin-right: 5px; }

        .trips-index-legend { background: #fff; padding: 10px 14px; margin: 10px; border-radius: 4px; box-shadow: 0 1px 4px rgba(0,0,0,.3); font-size: 13px; max-height: 320px; overflow-y: auto; }
        .trips-index-legend strong { display: block; margin-bottom: 6px; font-size: 13px; }
        .trips-index-legend .legend-row { display: flex; align-items: center; margin-bottom: 4px; white-space: nowrap; }
        .trips-index-legend .legend-swatch { width: 12px; height: 12px; border-radius: 2px; margin-right: 6px; flex: 0 0 auto; }
        .trips-index-legend .legend-toggle { display: block; margin-top: 6px; cursor: pointer; color: #337ab7; }
    </style>
        <section class="section">
            <x-loading/>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            @php
                                $notDriver = !$driver;
                                $showFreight = !$driver && (
                                    !$company->rates_managed_by_finance
                                    || in_array('Finance', $department_names)
                                    || in_array('Super Admin', $role_names)
                                );
                                $dtPattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                $formatDate = function ($value) use ($dtPattern) {
                                    if (!$value) return null;

                                    // datetime-local like 2026-01-09T06:30
                                    if (is_string($value) && preg_match($dtPattern, $value)) {
                                        return \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $value)->format('d M Y g:i A');
                                    }

                                    // already a Carbon/date string
                                    try {
                                        return \Carbon\Carbon::parse($value)->format('d M Y g:i A');
                                    } catch (\Throwable $e) {
                                        return $value; // fallback
                                    }
                                };

                                $statusMap = [
                                    'Offloaded'        => ['row' => '#E8F5E9', 'border' => '#2E7D32', 'cell' => 'table-success', 'badge' => 'success'],
                                    'Scheduled'        => ['row' => '#FFF3E0', 'border' => '#E65100', 'cell' => 'table-warning', 'badge' => 'warning'],
                                    'Loading Point'    => ['row' => '#F5F5F5', 'border' => '#616161', 'cell' => 'table-secondary', 'badge' => 'secondary'],
                                    'Loaded'           => ['row' => '#E1F5FE', 'border' => '#0277BD', 'cell' => 'table-info', 'badge' => 'info'],
                                    'Started'          => ['row' => '#E3F2FD', 'border' => '#1565C0', 'cell' => 'table-primary', 'badge' => 'primary'],
                                    'InTransit'        => ['row' => '#E3F2FD', 'border' => '#1565C0', 'cell' => 'table-primary', 'badge' => 'primary'],
                                    'Offloading Point' => ['row' => '#E8F0FE', 'border' => '#1E88E5', 'cell' => 'table-info', 'badge' => 'info'],
                                    'OnHold'           => ['row' => '#FFEBEE', 'border' => '#C62828', 'cell' => 'table-danger', 'badge' => 'danger'],
                                    'Cancelled'        => ['row' => '#EFEBE9', 'border' => '#8D6E63', 'cell' => 'table-light', 'badge' => 'light'],
                                ];
                            @endphp
                            @if (isset($trips))
                                <div class="row mt-30">
                                    <div class="col-md-4 col-md-offset-4">
                                        <div class="alert-info" role="alert" style="border-radius: 5px;">
                                            <center><strong>{{ __('Total Trips:') }} </strong> {{ $trips->total() }}</center>
                                            @if ($showFreight)
                                                    @foreach ($trips_currencies as $currency)
                                                        @php
                                                            $total_revenue = $totalsByCurrency[$currency->id] ?? 0;
                                                        @endphp

                                                        <center>
                                                            <strong>{{ __('Total Revenue') }} {{ $currency->name }}: </strong>
                                                            {{ $currency->symbol }}{{ number_format($total_revenue, 2) }}
                                                        </center>
                                                    @endforeach
                                            @endif
                                            @foreach ($expense_currencies as $currency)
                                                @php
                                                    $total_expenses = $expenseTotalsByCurrency[$currency->id] ?? 0;
                                                @endphp

                                                <center>
                                                    <strong>{{ __('Total Expenses') }} {{ $currency->name }}: </strong>
                                                    {{ $currency->symbol }}{{ number_format($total_expenses, 2) }}
                                                </center>
                                            @endforeach 
                                        </div>
                                        <!-- /.alert alert-info -->
                                    </div>
                                <!-- /.col-md-12 -->
                                </div>
                            @endif
                            <div class="panel-heading">
                                <div>
                                    @include('includes.messages')
                                </div>
                            </div>
                            <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                                @if (! $this->trackingEnabled && $this->isAdmin)
                                    <div class="alert alert-warning">
                                        {{ __('No tracking provider is active for your company yet. Set up Cartrack, EzyTrack, FanTracker and/or Pinpoint under') }}
                                        <a href="{{ route('company_integrations.index') }}">{{ __('Integrations') }}</a> {{ __('first - until then the active-trackers map stays blank.') }}
                                    </div>
                                @endif
                                <div wire:ignore id="trips-index-map" style="width:100%; height:400px;" class="mb-15"></div>

                                <div class="panel-title">
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    {{ __('Filter By') }}
                                                </span>
                                                <select wire:model.debounce.300ms="trip_filter" class="form-control" aria-label="..." >
                                                    <option value="created_at">{{ __('Trip Created At') }}</option>
                                                    <option value="offloaded_date">{{ __('Trip Offloading Date') }}</option>
                                                    <option value="start_date">{{ __('Trip Start Date') }}</option>
                                                </select>
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                        <div class="col-lg-3" >
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    {{ __('From') }}
                                                </span>
                                                <input type="date" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                        <div class="col-lg-3" >
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    {{ __('To') }}
                                                </span>
                                                <input type="date" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                        @include('partials.auth-status-filter')
                                        <div class="col-lg-3" >
                                            <div class="input-group">
                                               <a href="#" wire:click.prevent="clearFilters()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-refresh"></i>{{ __('CLEAR FILTERS') }}</a>
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    @if ($notDriver)
                                        <div class="mb-15 mt-15">
                                            <input type="checkbox" wire:model.debounce.300ms="use_filters"   class="line-style" />
                                            <label for="one" class="radio-label">{{ __('Use Additional Filters') }}</label>
                                            @error('use_filters') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                        @if ($use_filters == True)
                                            <h5>{{ __('Filter reports by') }}</h5>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                            {{ __('Transporters') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_transporter_id" class="form-control" aria-label="..." >
                                                                <option value="">{{ __('Select Transporter') }}</option>
                                                                @foreach ($transporters as $transporter)
                                                                    <option value="{{ $transporter->id }}"  >{{ ucfirst($transporter->name) }}</option>
                                                                @endforeach
                                                        </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                            {{ __('Horses') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_horse_id" class="form-control" aria-label="..." >
                                                                <option value="">{{ __('Select Horse') }}</option>
                                                                @foreach ($horses as $horse)
                                                                    <option value="{{ $horse->id }}"  > {{ $horse->identifier_label }} </option>
                                                                @endforeach
                                                        </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                            {{ __('Drivers') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_driver_id" class="form-control" aria-label="..." >
                                                                <option value="">{{ __('Select Driver') }}</option>
                                                                @foreach ($drivers as $driver)
                                                                    <option value="{{ $driver->id }}"  >{{ ucfirst($driver->employee ? $driver->employee->name : " employee") }} {{ ucfirst($driver->employee ? $driver->employee->surname : "") }}</option>
                                                                @endforeach
                                                        </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="input-group ">
                                                        <span class="input-group-addon">
                                                            {{ __('Currency') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_currency_id" class="form-control  " aria-label="..." >
                                                                <option value="">{{ __('Select Currency') }}</option>
                                                                @foreach ($currencies as $currency)
                                                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                                                @endforeach
                                                        </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                
                                            </div>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="input-group ">
                                                        <span class="input-group-addon">
                                                            {{ __('Cargos') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_cargo_id" class="form-control  " aria-label="..." >
                                                                <option value="">{{ __('Select Cargo') }}</option>
                                                                @foreach ($cargos as $cargo)
                                                                <option value="{{ $cargo->id }}"  >{{ ucfirst($cargo->name) }}</option>
                                                                @endforeach
                                                        </select>	
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="input-group ">
                                                        <span class="input-group-addon">
                                                            {{ __('Origins') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_from" class="form-control  " aria-label="..." >
                                                                <option value="">{{ __('Select Origin') }}</option>
                                                                @foreach ($destinations as $destination)
                                                                    <option value="{{ $destination->id }}"  >{{ ucfirst($destination->country ? $destination->country->name : "") }} {{ ucfirst($destination->city) }}</option>
                                                                @endforeach
                                                        </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="input-group ">
                                                        <span class="input-group-addon">
                                                            {{ __('Destinations') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_to" class="form-control  " aria-label="..." >
                                                                <option value="">{{ __('Select Destination') }}</option>
                                                                @foreach ($destinations as $destination)
                                                                    <option value="{{ $destination->id }}"  >{{ ucfirst($destination->country ? $destination->country->name : "") }} {{ ucfirst($destination->city) }}</option>
                                                                @endforeach
                                                        </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="input-group ">
                                                        <span class="input-group-addon">
                                                            {{ __('Routes') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_route_id" class="form-control  " aria-label="..." >
                                                            <option value="">{{ __('Select Route') }}</option>
                                                            @foreach ($customers as $customer)
                                                                <option value="{{ $customer->id }}" >{{ ucfirst($customer->name) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="input-group ">
                                                        <span class="input-group-addon">
                                                            {{ __('Trip Statuses') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_trip_status" class="form-control  " aria-label="..." >
                                                                <option value="">{{ __('Select Status') }}</option>
                                                                <option value="Scheduled">{{ __('Scheduled') }}</option>
                                                                <option value="Loading Point">{{ __('Loading Point') }}</option>
                                                                <option value="Loaded">{{ __('Loaded') }}</option>
                                                                <option value="InTransit">{{ __('InTransit') }}</option>
                                                                <option value="Offloading Point">{{ __('Offloading Point') }}</option>
                                                                <option value="Offloaded">{{ __('Offloaded') }}</option>
                                                                <option value="Onhold">{{ __('Onhold') }}</option>
                                                        </select>	
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="input-group ">
                                                        <span class="input-group-addon">
                                                            {{ __('Trip Type') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_trip_type_id" class="form-control  " aria-label="..." >
                                                                <option value="">{{ __('Select Trip Type') }}</option>
                                                                @foreach ($trip_types as $trip_type)
                                                                    <option value="{{ $trip_type->id }}">{{ $trip_type->name }}</option> 
                                                                @endforeach
                                                        </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                            {{ __('Customers') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_customer_id" class="form-control" aria-label="..." >
                                                                <option value="">{{ __('Select Customer') }}</option>
                                                                @foreach ($customers as $customer)
                                                                    <option value="{{ $customer->id }}" >{{ ucfirst($customer->name) }}</option>
                                                                @endforeach
                                                        </select>	
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="input-group ">
                                                        <span class="input-group-addon">
                                                            {{ __('Consignees') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_consignee_id" class="form-control  " aria-label="..." >
                                                                <option value="">{{ __('Select Consignee') }}</option>
                                                                @foreach ($consignees as $consignee)
                                                                    <option value="{{ $consignee->id }}"  >{{ $consignee->name }} </option>
                                                                @endforeach
                                                        </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                            </div>
                                            <div class="row">
                                                @if ($notDriver)
                                                    <div class="col-md-3">
                                                        <div class="input-group ">
                                                            <span class="input-group-addon">
                                                                {{ __('Invoice Status') }}
                                                            </span>
                                                            <select wire:model.debounce.300ms="filter_invoice_status" class="form-control  " aria-label="..." >
                                                                    <option value="">{{ __('All Trips') }}</option>
                                                                    <option value="invoiced">{{ __('Invoiced') }}</option>
                                                                    <option value="not_invoiced">{{ __('Not Invoiced') }}</option>
                                                            </select>
                                                        </div>
                                                        <!-- /input-group -->
                                                    </div>
                                                @endif
                                                <div class="col-md-3">
                                                    <div class="input-group ">
                                                        <span class="input-group-addon">
                                                            {{ __('POD Status') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter_pod_status" class="form-control  " aria-label="..." >
                                                                <option value="">{{ __('All Trips') }}</option>
                                                                <option value="uploaded">{{ __('POD Uploaded') }}</option>
                                                                <option value="pending">{{ __('Pending POD Upload') }}</option>
                                                        </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                            </div>
                                        @endif

                                        <div class="mt-15 trips-toolbar">
                                            <div class="trips-toolbar-group">
                                                @if (\App\Support\DriverRestrictions::isRestrictedDriver(Auth::user()))
                                                {{-- Drivers capture trips with driver-safe data only; an admin creates the trip. --}}
                                                <a href="{{ route('trip_captures.index') }}"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-plus-square-o"></i>{{ __('Capture Trip') }}</a>
                                                @else
                                                <a href="{{ route('trips.create') }}"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-plus-square-o"></i>{{ __('Trip') }}</a>
                                                <a href="#" wire:click.prevent="$emitTo('trips.bulk-create', 'openBulkTrips')" class="btn btn-default border-primary btn-rounded btn-wide" title="{{ __('Schedule several trucks on the same job at once') }}"><i class="fa fa-truck"></i>{{ __('Bulk Schedule') }}</a>
                                                <a href="" data-toggle="modal" data-target="#tripsImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                                @endif
                                                <a href="#" wire:click.prevent="exportTripsExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                                <a href="#" wire:click.prevent="exportTripsCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                                <a href="#" wire:click.prevent="exportTripsPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                            </div>
                                            <div class="trips-toolbar-more">
                                            <div class="dropdown">
                                                    <button class="btn btn-default border-primary btn-rounded btn-wide dropdown-toggle" type="button" id="menu12" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="fa fa-bars"></i> {{ __('More Actions') }}
                                                        <span class="caret"></span>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-right bg-gray" aria-labelledby="menu12">
                                                        <li><a href="#"  wire:click="editLocations()"><i class="fa fa-refresh"></i>{{ __('Bulk Status Update') }}</a></li>
                                                        <li><a href="{{ route('trip_groups.index') }}"><i class="fa fa-map-marker"></i>{{ __('Trip Tracking') }}</a></li>
                                                        @if (isset($from) && isset($to))
                                                            <li><a href="{{ route('trips.summary.range',['from' => $from, 'to' => $to,'trip_filter'=>$trip_filter]) }}" ><i class="fa fa-download"></i>{{ __('Trips Summary') }}</a></li>
                                                        @elseif (isset($from) && isset($to) && isset($search))
                                                            <li><a href="{{ route('trips.summary.all',['from' => $from, 'to' => $to, 'search' => $search,'trip_filter'=> $trip_filter]) }}" ><i class="fa fa-download"></i>{{ __('Trips Summary') }}</a></li>
                                                        @elseif (isset($search))
                                                        <li><a href="{{ route('trips.summary.search',['search' => $search,'trip_filter'=>$trip_filter]) }}" ><i class="fa fa-download"></i>{{ __('Trips Summary') }}</a></li>
                                                        @else
                                                        <li><a href="{{ route('trips.summary',['trip_filter'=>$trip_filter]) }}" ><i class="fa fa-download"></i>{{ __('Trips Summary') }}</a></li>
                                                        @endif
                                                        <li><a href="#" wire:click="exportPodTrackerExcel()"><i class="fa fa-download"></i>{{ __('POD Tracker') }}</a></li>
                                                        <li><a href="#" wire:click.prevent="exportManifestExcel()"><i class="fa fa-download"></i>{{ __('Manifest Report') }}</a></li>
                                                        @if ($showFreight)
                                                            <li><a href="#" wire:click.prevent="fixForexAmounts()" wire:loading.attr="disabled" onclick="return confirm('Recalculate the FX freight amounts for every foreign-currency trip whose exchange rate/freight are set but the converted amount is missing or out of date? This updates historical trips.')"><i class="fa fa-money"></i>{{ __('Fix Forex Amounts') }}</a></li>
                                                        @endif
                                                        @if ($this->sageEnabled)
                                                        <li><a href="#" wire:click="bulkSyncToSage" wire:loading.attr="disabled"><i class="fa fa-cloud-upload"></i>{{ __('Sync selected to Sage') }}</a></li>
                                                        @endif
                                                        <li><a href="#" wire:click.prevent="showBulkMarkCompleted"><i class="fa fa-check-circle"></i>{{ __('Bulk Mark as Completed') }}</a></li>
                                                        @if (Auth::user()->canOverrideTripLocks())
                                                        <li><a href="#" wire:click.prevent="showBulkUnlockCompleted"><i class="fa fa-unlock"></i>{{ __('Bulk Unlock Completed Trips') }}</a></li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    </div>
                                <br>
                                <div class="trips-search-bar">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search: trip#, date(yyyy-mm-dd), transporter,customer,VRN/HRN,CreatedBy,POD#...') }}">
                                </div>

                               
                              
                                <div class="trips-table-scroll">
                            @include('partials.dashboard-drilldown')
                                    <table class="table  table-striped table-bordered table-sm sortable trips-index-table" cellspacing="0" width="100%" style=" width:100%; height:100%;  font-size: 13px;">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Trip#') }}<hr style="margin-top:2px; margin-bottom:2px">{{ __('Type') }}</th>
                                                <th>{{ __('Transporter') }}<hr style="margin-top:2px; margin-bottom:2px">{{ __('Driver') }}</th>
                                                <th>{{ __('Horse/Vehicle') }}<hr style="margin-top:2px; margin-bottom:2px">{{ __('Trailer') }}</th>
                                                <th>{{ __('Customer (Cargo)') }}</th>
                                                <th>{{ __('Departure') }} <hr style="margin-top:2px; margin-bottom:2px">{{ __('Est/Offloaded') }}</th>
                                                <th>{{ __('From') }}</th>
                                                <th>{{ __('To') }}</th>
                                                <th>{{ __('Status') }}</th>
                                                <th>{{ __('Position') }}</th>
                                                <th>{{ __('Notes') }}</th>
                                                @if($showFreight)
                                                    <th>{{ __('Freight') }}</th>
                                                @endif
                                                <th>
                                                    @if ($notDriver)
                                                         Invoice<hr style="margin-top:2px; margin-bottom:2px">
                                                    @endif
                                                    POD
                                                </th>
                                                <th>Auth</th>
                                                <th>{{ __('Completion') }}</th>
                                                <th>{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($trips as $trip)

                                            @php
                                                $s = $statusMap[$trip->trip_status] ?? ['row' => null, 'border' => null, 'cell' => '', 'badge' => 'secondary'];
                                                // $offloadedDate = ($trip->trip_status === 'Offloaded' && !empty($trip->trip_status_date))
                                                //                     ? $trip->trip_status_date
                                                //                     : $trip->end_date;

                                            $newformatDate = function (?string $date): string {
                                                if (!$date) {
                                                    return '';
                                                }

                                                return preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $date)
                                                    ? Carbon\Carbon::parse($date)->format('d M Y g:i A')
                                                    : Carbon\Carbon::parse($date)->format('d M Y g:i A');
                                            };

                                            /*
                                            |--------------------------------------------------------------------------
                                            | First try:
                                            | Delivery note offloaded dates from trip transport orders
                                            |--------------------------------------------------------------------------
                                            */
                                            $offloadedDate = $newformatDate($trip->delivery_note?->offloaded_date);

                                            // Actual only when it comes from a real delivery note (offloaded);
                                            // the final fallback below is an estimate, not a confirmed offload.
                                            $offloadedDateIsActual = (bool) $offloadedDate;

                                            /*
                                            |--------------------------------------------------------------------------
                                            | Fallback:
                                            | Trip delivery note offloaded date
                                            |--------------------------------------------------------------------------
                                            */
                                            if (!$offloadedDate) {
                                                $offloadedDate = $trip->trip_transport_orders
                                                ->map(fn($tto) => $newformatDate($tto->delivery_note?->offloaded_date))
                                                ->filter()
                                                ->unique()
                                                ->join(', ');

                                                $offloadedDateIsActual = (bool) $offloadedDate;
                                            }

                                            /*
                                            |--------------------------------------------------------------------------
                                            | Final fallback:
                                            | Trip status date or end date
                                            |--------------------------------------------------------------------------
                                            */
                                            if (!$offloadedDate) {
                                                $offloadedDate = ($trip->trip_status === 'Offloaded' && !empty($trip->trip_status_date))
                                                                   ? $newformatDate($trip->trip_status_date)
                                                                     : $newformatDate($trip->end_date);

                                                $offloadedDateIsActual = false;
                                            }

                                          
                                                $pod = $trip->pod;
                                                $proofOfDelivery = App\Models\TripDocument::where('trip_id', $trip->id)->where('title', 'POD')->first();
                                            @endphp

                                            <tr wire:key="{{ 'fc0087-477-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($trip->id ?? '') }}" @if($s['row']) style="background-color: {{ $s['row'] }}; border-left: 6px solid {{ $s['border'] }};" @endif>
                                                <td>
                                                    @php $syncable = $trip->is_sage_syncable; @endphp
                                                    @if ($this->sageEnabled && $syncable)
                                                    <input type="checkbox" wire:model="sageSelected" value="{{ $trip->id }}" title="{{ __('Select for Sage bulk sync') }}">
                                                    @endif
                                                    @if (!$trip->status && $trip->trip_status === 'Offloaded')
                                                    <input type="checkbox" wire:model="bulkCompleteSelected" value="{{ $trip->id }}" title="{{ __('Select for bulk Mark as Completed') }}">
                                                    @endif
                                                    <strong>{{ $trip->trip_number }}@if($trip->trip_ref)/{{ $trip->trip_ref }}@endif</strong> <br>
                                                    <small><strong>{{ __('Manifest#:') }} {{$trip->manifest_number}}</strong></small>
                                                    @if ($this->sageEnabled)
                                                    @php $sm = $trip->sageMapping; $ss = optional($sm)->sync_status; @endphp
                                                    <span class="badge bg-{{ $sm ? ($ss === 'synced' ? 'success' : ($ss === 'failed' ? 'danger' : ($ss === 'requires_attention' ? 'warning' : 'secondary'))) : 'secondary' }}"
                                                          title="{{ $sm->last_error ?? '' }}">{{ __('Sage:') }} {{ $sm ? ucwords(str_replace('_',' ', $ss)) : 'Not synced' }}</span>
                                                    @if ($ss === 'synced')
                                                        <a href="#" wire:click.prevent="syncToSage({{ $trip->id }})" wire:loading.attr="disabled" title="{{ __('Re-sync to Sage') }}"><i class="fa fa-refresh"></i></a>
                                                    @elseif (! $syncable)
                                                        <span class="text-muted" style="cursor:not-allowed; opacity:.5" title="{{ __('Sync is available only once the trip is authorized, offloaded and marked as Completed') }}"><i class="fa fa-cloud-upload"></i> {{ __('Sync') }}</span>
                                                    @elseif (in_array($ss, ['failed','requires_attention']))
                                                        <a href="#" wire:click.prevent="retrySync({{ $trip->id }})" wire:loading.attr="disabled" style="color:#d9534f" title="{{ __('Retry Sage sync') }}"><i class="fa fa-refresh"></i> {{ __('Retry') }}</a>
                                                    @else
                                                        <a href="#" wire:click.prevent="syncToSage({{ $trip->id }})" wire:loading.attr="disabled" title="{{ __('Sync to Sage') }}"><i class="fa fa-cloud-upload"></i> {{ __('Sync') }}</a>
                                                    @endif
                                                    @endif
                                                    <br>
                                                    <small class="text-muted">
                                                        @if ($trip->trip_transport_orders)
                                                            @foreach ($trip->trip_transport_orders as $tto)
                                                                @if ($tto->tto_number)
                                                                    TTO#: {{$tto->tto_number}} @if (!$loop->last) , @endif
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                        <strong>{{ __('CreatedBy:') }}</strong>  {{ $trip->user?->name }} {{ $trip->user?->surname }} <br>
                                                        <strong>{{ __('CreatedOn:') }}</strong> {{ $trip->created_at }}
                                                    </small>
                                                    <hr class="my-1">
                                                    {{ $trip->trip_type?->name }}
                                                    @if($trip->haulage_type)
                                                        <small><strong>{{ $trip->haulage_type == "short_haul" ? "(Short Haul)" : "(Long Haul)"}}</strong></small>
                                                    @endif
                                                    @if ($trip->trip_transport_orders)
                                                        @foreach ($trip->trip_transport_orders as $tto)
                                                            @if ($tto->deal)
                                                                <br>
                                                                <small><strong>{{ __('Deal#') }}</strong> <a href="{{ route('deals.show',$tto->deal_id) }}" target="_blank" style="color: blue">{{$tto->deal?->deal_number}}{{$tto->deal?->reference ? "/".$tto->deal?->reference : ""}}</a></small>
                                                            @endif
                                                        @endforeach 
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ ucfirst($trip->transporter?->name ?? '') }}
                                                    @if($trip->driver)
                                                        <hr class="my-1">
                                                        {{ $trip->driver?->employee?->name }} {{ $trip->driver?->employee?->surname }}
                                                    @endif
                                                </td>

                                                <td>
                                                    @if($trip->horse)
                                                        Horse | <a href="{{ route('trips.positions', $trip->id) }}" target="_blank" rel="noopener" title="{{ __('View truck positions') }}">{{ $trip->horse->identifier_label }}</a>
                                                    @elseif($trip->vehicle)
                                                        Vehicle | <a href="{{ route('trips.positions', $trip->id) }}" target="_blank" rel="noopener" title="{{ __('View truck positions') }}">{{ $trip->vehicle->identifier_label }}</a>
                                                    @endif

                                                    @if($trip->trailers?->count())
                                                        <hr class="my-1">
                                                        @foreach($trip->trailers as $trailer)
                                                            {{ $trailer->identifier_label }}@if(!$loop->last), @endif
                                                        @endforeach
                                                    @endif
                                                </td>

                                                <td>
                                                    @php
                                                        $items = collect();

                                                        if ($trip->trip_transport_orders && $trip->trip_transport_orders->count()) {

                                                            $items = $trip->trip_transport_orders
                                                                ->map(function ($trip_transport_order) {
                                                                    $to = $trip_transport_order->transport_order;

                                                                    $customer = ucfirst($to->customer?->name ?? '');
                                                                    $cargo    = ucfirst($to->cargo?->name ?? '');

                                                                    return [
                                                                        'label' => trim($customer . ' ' . $cargo),
                                                                        'key'   => md5(($to->customer_id ?? '') . '|' . ($to->cargo_id ?? '')),
                                                                    ];
                                                                })
                                                                ->filter(fn ($item) => !empty($item['label']))
                                                                ->unique('key')
                                                                ->values();

                                                        } else {

                                                            // fallback (old structure)
                                                            $customer = ucfirst($trip->customer?->name ?? '');
                                                            $cargo    = ucfirst($trip->cargo?->name ?? '');

                                                            $label = trim($customer . ' ' . $cargo);

                                                            if (!empty($label)) {
                                                                $items = collect([
                                                                    [
                                                                        'label' => $label,
                                                                        'key'   => md5(($trip->customer_id ?? '') . '|' . ($trip->cargo_id ?? '')),
                                                                    ]
                                                                ]);
                                                            }
                                                        }
                                                    @endphp

                                                    @forelse($items as $item)
                                                        {{ $item['label'] }}

                                                        @if(!$loop->last && $items->count() > 1)
                                                            <hr class="my-1">
                                                        @endif
                                                    @empty
                                                        -
                                                    @endforelse
                                                </td>

                                                <td>
                                                    {{ $formatDate($trip->start_date) }}
                                                    <hr class="my-1">
                                                    @if ($offloadedDate)
                                                        {{ $offloadedDate }}
                                                        @if ($offloadedDateIsActual)
                                                            <span class="badge badge-success" title="{{ __('Actual offloading date, from the delivery note') }}">{{ __('Ofld') }}</span>
                                                        @else
                                                            <span class="badge badge-secondary" title="{{ __('Estimated - no delivery note offload recorded yet') }}">{{ __('Est') }}</span>
                                                        @endif
                                                    @endif
                                                </td>

                                               <td>
                                                    @php
                                                        $fromRoutes = collect();

                                                        if ($trip->trip_origins && $trip->trip_origins->count()) {
                                                            $fromRoutes = $trip->trip_origins
                                                                ->map(function ($trip_origin) {
                                                                    $from = $trip_origin->destination
                                                                        ? trim(($trip_origin->destination->country?->name ?? '') . ' ' . ($trip_origin->destination->city ?? ''))
                                                                        : null;

                                                                    $loadingPoint = $trip_origin->loading_point?->name;

                                                                    return [
                                                                        'label' => trim(($from ?? '') . ' - ' . ($loadingPoint ?? ''), ' -'),
                                                                        'key'   => md5(($from ?? '') . '|' . ($loadingPoint ?? '')),
                                                                    ];
                                                                })
                                                                ->filter(fn ($item) => !empty($item['label']))
                                                                ->unique('key')
                                                                ->values();
                                                        } else {
                                                            $from = $trip->fromDestination
                                                                ? trim(($trip->fromDestination->country?->name ?? '') . ' ' . ($trip->fromDestination->city ?? ''))
                                                                : null;

                                                            $loadingPoint = $trip->loading_point?->name;

                                                            $label = trim(($from ?? '') . ' - ' . ($loadingPoint ?? ''), ' -');

                                                            if (!empty($label)) {
                                                                $fromRoutes = collect([
                                                                    [
                                                                        'label' => $label,
                                                                        'key'   => md5(($from ?? '') . '|' . ($loadingPoint ?? '')),
                                                                    ]
                                                                ]);
                                                            }
                                                        }
                                                    @endphp

                                                    @forelse($fromRoutes as $route)
                                                        {{ $route['label'] }}

                                                        @if(!$loop->last && $fromRoutes->count() > 1)
                                                            <hr class="my-1">
                                                        @endif
                                                    @empty
                                                        -
                                                    @endforelse
                                                </td>

                                                <td>
                                                    @php
                                                        $toRoutes = collect();
                                                        if ($trip->trip_destinations && $trip->trip_destinations->count()) {
                                                            $toRoutes = $trip->trip_destinations
                                                                ->map(function ($trip_destination) {
                                                                    $to = $trip_destination->destination
                                                                        ? trim(($trip_destination->destination->country?->name ?? '') . ' ' . ($trip_destination->destination->city ?? ''))
                                                                        : null;

                                                                    $offloadingPoint = $trip_destination->offloading_point?->name;

                                                                    return [
                                                                        'label' => trim(($to ?? '') . ' - ' . ($offloadingPoint ?? ''), ' -'),
                                                                        'key'   => md5(($to ?? '') . '|' . ($offloadingPoint ?? '')),
                                                                    ];
                                                                })
                                                                ->filter(fn ($item) => !empty($item['label']))
                                                                ->unique('key')
                                                                ->values();
                                                        } else {
                                                            $to = $trip->toDestination
                                                                ? trim(($trip->toDestination->country?->name ?? '') . ' ' . ($trip->toDestination->city ?? ''))
                                                                : null;

                                                            $offloadingPoint = $trip->offloading_point?->name;

                                                            $label = trim(($to ?? '') . ' - ' . ($offloadingPoint ?? ''), ' -');

                                                            if (!empty($label)) {
                                                                $toRoutes = collect([
                                                                    [
                                                                        'label' => $label,
                                                                        'key'   => md5(($to ?? '') . '|' . ($offloadingPoint ?? '')),
                                                                    ]
                                                                ]);
                                                            }
                                                        }
                                                    @endphp

                                                    @forelse($toRoutes as $route)
                                                        {{ $route['label'] }}

                                                        @if(!$loop->last && $toRoutes->count() > 1)
                                                            <hr class="my-1">
                                                        @endif
                                                    @empty
                                                        -
                                                    @endforelse
                                                </td>
                                                <td class="{{ $s['cell'] }}" style="padding: 5px;">
                                                    <span class="label label-{{ $s['badge'] }} label-wide">
                                                        {{ $trip->trip_status }}
                                                        @if($trip->authorization === "approved")
                                                            @if ($trip->status == 0 || $trip->isTemporarilyUnlocked() || in_array($trip->id, $editGrantTripIds))
                                                                <a href="#" wire:click.prevent="$emit('openTripStatusModal', {{ $trip->id }})" class="ms-1">
                                                                    <i class="fa fa-edit" style="color:black"></i>
                                                                </a>
                                                            @endif
                                                        @endif
                                                    </span>
                                                </td>
                                                <td style="white-space: normal; min-width: 160px;">
                                                    @if ($trip->latestPosition)
                                                        <i class="fas fa-satellite-dish text-success" title="{{ $trip->latestPosition->source }}"></i>
                                                        <a href="https://www.google.com/maps?q={{ $trip->latestPosition->latitude }},{{ $trip->latestPosition->longitude }}" target="_blank" rel="noopener">
                                                            {{ number_format($trip->latestPosition->latitude, 4) }}, {{ number_format($trip->latestPosition->longitude, 4) }}
                                                        </a>
                                                        <br><small class="text-muted">
                                                            @if ($trip->latestPosition->speed !== null){{ round($trip->latestPosition->speed) }} km/h &middot; @endif
                                                            {{ $trip->latestPosition->recorded_at->diffForHumans() }}
                                                        </small>
                                                    @else
                                                        <span class="text-muted">&mdash;</span>
                                                    @endif
                                                </td>
                                                <td style="white-space: normal; min-width: 180px;">
                                                    <a href="#" wire:click.prevent="$emit('openTripNotes', {{ $trip->id }})" title="{{ __('View/add trip notes') }}">
                                                        <i class="far fa-comment-dots"></i>
                                                        @if ($trip->latestNote)
                                                            {{ $trip->latestNote->created_at->format('M jS y H:i') }} - <strong>{{ trim(optional($trip->latestNote->user)->name . ' ' . optional($trip->latestNote->user)->surname) }}</strong>
                                                        @else
                                                            Add note
                                                        @endif
                                                        @if ($trip->trip_notes_count)
                                                            <span class="badge badge-success badge-pill">{{ $trip->trip_notes_count }}</span>
                                                        @endif
                                                    </a>
                                                    @if ($trip->latestNote)
                                                        <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($trip->latestNote->body, 80) }}</small>
                                                    @endif
                                                </td>

                                                @if($showFreight)
                                                    <td>
                                                        {{ $trip->currency?->name }} {{ $trip->currency?->symbol }}
                                                        {{ number_format(
                                                                (float) (is_numeric($trip->freight)
                                                                    ? $trip->freight
                                                                    : preg_replace('/[^\d\.\-]/', '', (string) ($trip->freight ?? 0))
                                                                ),
                                                                2
                                                            ) }}

                                                        @if($trip->currency_id && (int) $trip->currency_id !== (int) $company->currency_id)
                                                            <hr class="my-1">
                                                            <small>
                                                                {{ $company->currency?->name }} {{ $company->currency?->symbol }}
                                                                {{ number_format(
                                                                        (float) (is_numeric($trip->exchange_customer_freight)
                                                                            ? $trip->exchange_customer_freight
                                                                            : preg_replace('/[^\d\.\-]/', '', (string) ($trip->exchange_customer_freight ?? 0))
                                                                        ),
                                                                        2
                                                                    ) }}
                                                                <br>
                                                                <strong>{{ __('Rate:') }}</strong>
                                                                {{ is_numeric($trip->exchange_rate)
                                                                    ? number_format((float) $trip->exchange_rate, 4)
                                                                    : ($trip->exchange_rate ?: '-') }}
                                                            </small>
                                                        @endif

                                                        <hr class="my-1">
                                                        <small><strong>{{ __('Payment:') }}</strong></small><br>
                                                        @if ($trip->payment_status == "Paid")
                                                            <span class="label label-success label-wide">
                                                                {{ __('Paid') }} {{ $trip->currency?->symbol }}{{ number_format((float) $trip->amount_paid, 2) }}
                                                            </span>
                                                        @elseif ($trip->payment_status == "Partial")
                                                            <span class="label label-warning label-wide">
                                                                {{ __('Partial') }} {{ $trip->currency?->symbol }}{{ number_format((float) $trip->amount_paid, 2) }}
                                                            </span>
                                                        @else
                                                            <span class="label label-default label-wide">{{ __('Unpaid') }}</span>
                                                        @endif
                                                    </td>
                                                @endif

                                                <td>
                                                     @if ($notDriver)
                                                        @if($trip->invoices?->count())
                                                            <span class="label label-success">{{ __('issued') }}</span>
                                                            <small>
                                                                <strong>{{ __('Invoice#(s):') }}</strong>
                                                                @foreach($trip->invoices as $invoice)
                                                                    {{ $invoice->invoice_number }}@if(!$loop->last),@endif
                                                                @endforeach
                                                            </small>
                                                        @else
                                                            <span class="label label-warning">{{ __('pending') }}</span>
                                                        @endif
                                                        <hr class="my-1">
                                                    @endif
                                                
                                                    @if (isset($pod))
                                                        <span class="label label-{{ $pod ? 'success' : 'warning' }}">
                                                            {{ $pod ? "Submitted On: {$pod->date}" : "pending" }}
                                                        </span>
                                                       <div class="text-center"> {{ $pod->document_number ? "POD#: ".$pod->document_number : "" }}</div>
                                                    @elseif (isset($proofOfDelivery))
                                                        <span class="label label-{{ $proofOfDelivery ? 'success' : 'warning' }}">
                                                            {{ $proofOfDelivery ? "Submitted On: {$proofOfDelivery->date}" : "pending" }}
                                                        </span>
                                                        <div class="text-center"> {{ $proofOfDelivery->document_number ? "POD#: ".$proofOfDelivery->document_number : "" }}</div>
                                                    @else
                                                        <span class="label label-warning">
                                                            {{ __('pending') }}
                                                        </span>
                                                    @endif
                                                   
                                                </td>

                                                <td>
                                                    @php
                                                        $authClass = $trip->authorization === 'approved' ? 'success' : ($trip->authorization === 'rejected' ? 'danger' : 'warning');
                                                        $authText  = $trip->authorization === 'approved' ? 'approved' : ($trip->authorization === 'rejected' ? 'rejected' : 'pending');
                                                    @endphp
                                                    <span class="label label-{{ $authClass }}">{{ $authText }}</span>

                                                    @if($trip->authorization_date)
                                                        <br><small><strong style="background-color: orange">{{ __('AuthorizedOn:') }} {{ $trip->authorization_date }}</strong></small>
                                                    @endif
                                                    @if($trip->authorized_by_id)
                                                        <br><small><strong style="background-color: orange">{{ __('AuthorizedBy:') }} {{ $this->getAuthorizer($trip->authorized_by_id) }}</strong></small>
                                                    @endif
                                                    @if($trip->reason)
                                                        <br><small><strong style="background-color: orange">{{ __('Comments:') }} {{ $trip->reason }}</strong></small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($trip->status == 1)
                                                        <span class="badge badge-success">
                                                            <i class="fa fa-check-circle"></i> {{ __('Completed') }}
                                                        </span>
                                                    @else
                                                        <span class="badge badge-warning">
                                                            <i class="fa fa-clock"></i> {{ __('Open') }}
                                                        </span>
                                                    @endif
                                                    @if($trip->closed_by && $trip->status == 1)
                                                        <br><small><strong style="background-color: orange">{{ __('ClosedBy:') }} {{ $this->getAuthorizer($trip->closed_by) }}</strong></small>
                                                    @endif
                                                </td>
                                                <td class="w-10 line-height-35 table-dropdown">
                                                    @include('trips.partials.actions', ['trip' => $trip, 'user' => $user, 'employee' => $employee])
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="17" class="text-center text-muted" style="padding: 12px; font-size: 17px;">
                                                    {{ __('No Trips Found ....') }}
                                                </td>
                                            </tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                    {{ $trips->links() }}

                                <!-- /.col-md-12 -->
                            </div>
                        </div>
                    </div>


                </div>
                <!-- /.row -->

            </div>
            <!-- /.container-fluid -->
        </section>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false"
            class="modal"
            id="completedModal"
            tabindex="-1"
            role="dialog"
            aria-labelledby="modal4Label"
            data-backdrop-color="blue">

            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label">
                            <i class="fas fa-check-circle"></i>
                            {{ __('Update Trip Status -') }} {{ $trip ? $trip->trip_number : "" }}

                            <button type="button"
                                    class="close"
                                    data-dismiss="modal"
                                    aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </h4>
                    </div>

                    <form wire:submit.prevent="markCompleted()">

                        <div class="modal-body">

                            <div class="form-group">
                                <label>{{ __('Trip Status') }}</label>

                                <select class="form-control"
                                        wire:model.debounce.300ms="mark_completed"
                                        required>

                                    <option value="">{{ __('Select Status') }}</option>
                                    <option value="0">{{ __('Open') }}</option>
                                    <option value="1">{{ __('Completed') }}</option>

                                </select>

                                @error('mark_completed')
                                    <span class="error" style="color:red">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                        </div>

                        <div class="modal-footer">
                            <div class="btn-group" role="group">

                                <button type="button"
                                        class="btn btn-gray btn-wide btn-rounded"
                                        data-dismiss="modal">
                                    <i class="fa fa-times"></i>
                                    {{ __('Close') }}
                                </button>

                                <button type="submit"
                                        class="btn bg-success btn-wide btn-rounded">
                                    <i class="fa fa-save"></i>
                                    {{ __('Save Changes') }}
                                </button>

                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false"
            class="modal"
            id="paidModal"
            tabindex="-1"
            role="dialog"
            aria-labelledby="paidModalLabel"
            data-backdrop-color="blue">

            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="paidModalLabel">
                            <i class="fa fa-money"></i>
                            {{ __('Mark As Paid -') }} {{ $trip ? $trip->trip_number : "" }}

                            <button type="button"
                                    class="close"
                                    data-dismiss="modal"
                                    aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </h4>
                    </div>

                    <form wire:submit.prevent="markPaid()">

                        <div class="modal-body">

                            @php
                                $tripCurrencyLabel = $trip && $trip->currency ? $trip->currency->name.' '.$trip->currency->symbol : '';
                                $tripPaidTotal = $trip ? (float) $trip->trip_payments->sum('trip_amount') : 0;
                                $payCurrency = $payment_currency_id ? $currencies?->firstWhere('id', $payment_currency_id) : null;
                                $crossCurrency = $trip && $trip->currency_id && $payment_currency_id && (int) $payment_currency_id !== (int) $trip->currency_id;
                            @endphp

                            <div class="form-group">
                                <label>
                                    {{ __('Freight Amount:') }} {{ $tripCurrencyLabel }} {{ $trip ? number_format((float) $trip->freight, 2) : '' }}
                                    <br>
                                    {{ __('Paid To Date:') }} {{ $tripCurrencyLabel }} {{ number_format($tripPaidTotal, 2) }}
                                    &nbsp;|&nbsp;
                                    Outstanding: {{ $tripCurrencyLabel }} {{ $trip ? number_format(max(0, (float) $trip->freight - $tripPaidTotal), 2) : '' }}
                                </label>
                            </div>

                            @if ($trip && $trip->trip_payments->count())
                                <div class="table-responsive mb-10">
                                    <table class="table table-sm table-bordered" style="font-size: 12px">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Date') }}</th>
                                                <th>{{ __('Paid') }}</th>
                                                <th>{{ __('Rate') }}</th>
                                                <th>{{ __('In Trip Ccy') }}</th>
                                                <th>{{ __('Source') }}</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($trip->trip_payments as $tp)
                                                <tr wire:key="trip-payment-{{ $tp->id }}">
                                                    <td>{{ $tp->payment_date?->format('d M Y') }}</td>
                                                    <td>{{ $tp->currency?->name }} {{ $tp->currency?->symbol }}{{ number_format($tp->amount, 2) }}</td>
                                                    <td>{{ (int) $tp->currency_id !== (int) $trip->currency_id ? number_format($tp->exchange_rate, 4) : '-' }}</td>
                                                    <td>{{ $trip->currency?->symbol }}{{ number_format($tp->trip_amount, 2) }}</td>
                                                    <td>{{ $tp->source == 'invoice' ? ($tp->notes ?: 'Invoice') : 'Manual' }}</td>
                                                    <td>
                                                        @if ($tp->source == 'manual')
                                                            <a href="" wire:click.prevent="deleteTripPayment({{ $tp->id }})"
                                                               onclick="confirm('Delete this payment?') || event.stopImmediatePropagation()"
                                                               title="{{ __('Delete') }}"><i class="fa fa-trash color-danger"></i></a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            <h5><strong>{{ __('Record A Payment') }}</strong></h5>

                            <div class="mb-10">
                                <input type="radio" wire:model="payment_amount_type" value="full" class="line-style" id="paidTypeFull" />
                                <label for="paidTypeFull" class="radio-label">{{ __('Full Outstanding Amount') }}</label>
                                <input type="radio" wire:model="payment_amount_type" value="custom" class="line-style" id="paidTypeCustom" />
                                <label for="paidTypeCustom" class="radio-label">{{ __('Custom Amount') }}</label>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Payment Date') }}<span class="required" style="color: red">*</span></label>
                                        <input type="date" class="form-control" wire:model.defer="payment_date" required>
                                        @error('payment_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Payment Currency') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model="payment_currency_id" {{ $payment_amount_type == 'full' ? 'disabled' : '' }}>
                                            @foreach ($currencies ?? [] as $currency)
                                                <option value="{{ $currency->id }}">{{ $currency->name }} {{ $currency->symbol }}</option>
                                            @endforeach
                                        </select>
                                        @error('payment_currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Amount Paid') }} {{ $payCurrency ? '('.$payCurrency->name.')' : '' }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0.01"
                                               class="form-control"
                                               wire:model.debounce.300ms="paid_amount"
                                               {{ $payment_amount_type == 'full' ? 'disabled' : '' }}
                                               required>
                                        @error('paid_amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                @if ($crossCurrency)
                                    <div class="col-md-6" wire:key="trip-payment-rate">
                                        <div class="form-group">
                                            <label>{{ __('Exchange Rate') }}<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" min="0" class="form-control"
                                                   wire:model.debounce.300ms="payment_exchange_rate"
                                                   placeholder="1 {{ $payCurrency?->name }} = ? {{ $trip->currency?->name }}" required>
                                            @error('payment_exchange_rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            <small>1 {{ $payCurrency?->name }} = ? {{ $trip->currency?->name }}</small>
                                            @if (is_numeric($paid_amount) && is_numeric($payment_exchange_rate))
                                                <br><small>{{ __('Counts as') }} {{ $trip->currency?->symbol }}{{ number_format($paid_amount * $payment_exchange_rate, 2) }} against the trip</small>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="form-group">
                                <label>{{ __('Notes') }}</label>
                                <input type="text" class="form-control" wire:model.defer="payment_notes" maxlength="255" placeholder="{{ __('e.g. POP / reference') }}">
                            </div>

                        </div>

                        <div class="modal-footer">
                            <div class="btn-group" role="group">

                                <button type="button"
                                        class="btn btn-gray btn-wide btn-rounded"
                                        data-dismiss="modal">
                                    <i class="fa fa-times"></i>
                                    {{ __('Close') }}
                                </button>

                                <button type="submit"
                                        class="btn bg-success btn-wide btn-rounded">
                                    <i class="fa fa-save"></i>
                                    {{ __('Save Payment') }}
                                </button>

                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false"
            class="modal"
            id="bulkCompletedModal"
            tabindex="-1"
            role="dialog"
            aria-labelledby="bulkCompletedModalLabel"
            data-backdrop-color="blue">

            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="bulkCompletedModalLabel">
                            <i class="fas fa-check-circle"></i>
                            {{ __('Bulk Update Trip Status -') }} {{ count(array_filter($bulkCompleteSelected)) }} trip(s) selected

                            <button type="button"
                                    class="close"
                                    data-dismiss="modal"
                                    aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </h4>
                    </div>

                    <form wire:submit.prevent="bulkMarkCompleted()">

                        <div class="modal-body">

                            <div class="form-group">
                                <label>{{ __('Trip Status') }}</label>

                                <select class="form-control"
                                        wire:model.debounce.300ms="bulk_mark_completed"
                                        required>

                                    <option value="">{{ __('Select Status') }}</option>
                                    <option value="0">{{ __('Open') }}</option>
                                    <option value="1">{{ __('Completed') }}</option>

                                </select>
                                <small style="color: green">Only trips with trip status "Offloaded" can be set to Completed - others in the selection are skipped.</small>

                                @error('bulk_mark_completed')
                                    <span class="error" style="color:red">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                        </div>

                        <div class="modal-footer">
                            <div class="btn-group" role="group">

                                <button type="button"
                                        class="btn btn-gray btn-wide btn-rounded"
                                        data-dismiss="modal">
                                    <i class="fa fa-times"></i>
                                    {{ __('Close') }}
                                </button>

                                <button type="submit"
                                        class="btn bg-success btn-wide btn-rounded">
                                    <i class="fa fa-save"></i>
                                    {{ __('Save Changes') }}
                                </button>

                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="bulkUnlockModal" tabindex="-1" role="dialog" aria-labelledby="bulkUnlockModalLabel" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="bulkUnlockModalLabel"><i class="fa fa-unlock"></i> {{ __('Bulk Unlock Completed Trips -') }} {{ $bulkUnlockCompletedCount }} trip(s) <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></h4>
                    </div>
                    <form wire:submit.prevent="bulkUnlockCompleted()">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="bulkUnlockHours">{{ __('Unlock for how many hours?') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" min="1" max="168" class="form-control" wire:model.defer="bulkUnlockHours">
                                <small style="color: green">{{ __('Defaults to 24 hours. Every trip marked Completed is opened for editing and re-locks automatically once this expires.') }}</small>
                                @error('bulkUnlockHours') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                            @if ($bulkUnlockActiveCount)
                                <small class="text-muted">{{ $bulkUnlockActiveCount }} completed trip(s) are currently unlocked - unlocking again resets their window.</small>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                                @if ($bulkUnlockActiveCount)
                                <button type="button" class="btn btn-danger btn-wide btn-rounded" wire:click="bulkRelockCompleted" wire:loading.attr="disabled"><i class="fa fa-lock"></i>{{ __('Re-lock Now') }}</button>
                                @endif
                                <button type="submit" class="btn bg-success btn-wide btn-rounded" wire:loading.attr="disabled"><i class="fa fa-unlock"></i>{{ __('Unlock') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="locationsEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog  mw-100 w-90" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i>{{ __('Update Trip Status') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="updateTripStatus()" >
                    <div class="modal-body">
                        <h5 class="underline mt-30" style="color: red">{{ __('Only authorized intransit trips appear on this list') }}</h5>
                        <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                            <thead>
                              <tr>
                                <th class="th-sm">{{ __('Trip') }}
                                </th>
                                <th class="th-sm">{{ __('Date') }}
                                </th>
                                <th class="th-sm">{{ __('Status') }}
                                </th>
                                <th class="th-sm">{{ __('Country') }}
                                </th>
                                <th class="th-sm">{{ __('Description') }}
                                </th>
                              </tr>
                            </thead>
                          
                            <tbody>
                                @if (isset($intransit_trips))
                                @forelse ($intransit_trips as $trip)
                              <tr>
                                @php
                                    $from = App\Models\Destination::find($trip->from);
                                    $to = App\Models\Destination::find($trip->to);
                                @endphp
                                <td>
                                    {{ $trip->trip_number }}/{{ $trip->trip_ref }}<br>
                                    @if (isset($from))
                                    {{$from->country ? $from->country->name : ""}} {{$from->city ? $from->city : ""}} : {{$trip->loading_point ? $trip->loading_point->name : ""}} - 
                                    @endif
                                    @if (isset($to))
                                    {{$to->country ? $to->country->name : ""}} {{$to->city ? $to->city : ""}} : {{$trip->offloading_point ? $trip->offloading_point->name : ""}}
                                    @endif
                                      <br>
                                    @if ($trip->horse)
                                    Horse | {{ $trip->horse->horse_make ? $trip->horse->horse_make->name : "" }} {{ $trip->horse->horse_model ? $trip->horse->horse_model->name : "" }} {{ $trip->horse ? $trip->horse->registration_number : "" }}
                                    @elseif ($trip->vehicle)
                                    Vehicle | {{ $trip->vehicle->vehicle_make ? $trip->vehicle->vehicle_make->name : "" }} {{ $trip->vehicle->vehicle_model ? $trip->vehicle->vehicle_model->name : "" }} {{ $trip->vehicle ? $trip->vehicle->registration_number : "" }}
                                    @endif
                                    <br>
                                    @if ($trip->driver)
                                    Driver | {{ $trip->driver->employee ? $trip->driver->employee->name : "" }} {{ $trip->driver->employee ? $trip->driver->employee->surname : "" }} <br>
                                    @endif
                                   
                                    Current Status :   
                                    @if ($trip->trip_status == "Offloaded")
                                    <span class="label label-success label-wide">{{$trip->trip_status}}</span>
                                    @elseif($trip->trip_status == "Scheduled")
                                    <span class="label label-warning label-wide">{{$trip->trip_status}}</span>
                                    @elseif($trip->trip_status == "Loading Point")
                                    <span class="label label-default label-wide">{{$trip->trip_status}}</span>
                                    @elseif($trip->trip_status == "Loaded")
                                    <span class="label label-info label-wide">{{$trip->trip_status}}</span>
                                    @elseif($trip->trip_status == "InTransit")
                                    <span class="label label-primary label-wide">{{$trip->trip_status}}</span>
                                    @elseif($trip->trip_status == "Started")
                                    <span class="label label-primary label-wide">{{$trip->trip_status}}</span>
                                    @elseif($trip->trip_status == "OnHold")
                                    <span class="label label-danger label-wide">{{$trip->trip_status}}</span>
                                    @elseif($trip->trip_status == "Cancelled")
                                    <span class="label label-light label-wide">{{$trip->trip_status}}</span>
                                    @elseif($trip->trip_status == "Offloading Point")
                                    <span class="label label-default label-wide">{{$trip->trip_status}}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="datetime-local" class="form-control" wire:model.debounce.300ms="date.{{$trip->id}}" wire:key="{{ $trip->id }}">
                                        @error('date.'.$trip->id) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <select class="form-control" wire:model.debounce.300ms="status.{{$trip->id}}"  wire:key="{{ $trip->id}}" >
                                            <option value="">{{ __('Select Status') }}</option>
                                            <option value="Scheduled">{{ __('Scheduled') }}</option>
                                            <option value="Started">{{ __('Started') }}</option>
                                            <option value="Loading Point">{{ __('Loading Point') }}</option>
                                            <option value="Loaded">{{ __('Loaded') }}</option>
                                            <option value="InTransit">{{ __('InTransit') }}</option>
                                            <option value="Offloading Point">{{ __('Offloading Point') }}</option>
                                            <option value="Offloaded">{{ __('Offloaded') }}</option>
                                            <option value="OnHold">{{ __('OnHold') }}</option>
                                            <option value="Cancelled">{{ __('Cancelled') }}</option>
                                        </select>
                                        @error('status.'.$trip->id) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </td>
                         
                                <td>
                                    <div class="form-group">
                                        <select class="form-control" wire:model.debounce.300ms="country_id.{{$trip->id}}"  wire:key="{{ $trip->id }}" >
                                            <option value="">{{ __('Select Country') }}</option>
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('category.'.$trip->id) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <textarea class="form-control" wire:model.debounce.300ms="description.{{$trip->id}}"  wire:key="{{ $trip->id }}" placeholder="Enter Location Description" cols="30" rows="5"></textarea>
                                        @error('description.'.$trip->id) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </td>     
                              </tr>
                              @empty
                              <tr>
                                <td colspan="5">
                                    <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                        {{ __('No Active Trips Found ....') }}
                                    </div>
                                   
                                </td>
                              </tr>
                             @endforelse
                           
                             
                              @endif
                            </tbody>
                            
                          </table>
                      
                     
               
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

     


<div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="tripsImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Trips') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
            </div>
            <form wire:submit.prevent="importTrips"  enctype="multipart/form-data">
            <div class="modal-body">
                <small style="color: green">
                    1) Transporters, horses, trailers, drivers, customers, cargos, loading/offloading points and fuel stations are matched ignoring spaces and capitals (eg "GMB Eastlea" = "gmbeastlea") and created when not found - check the spelling, as a typo creates a new record.
                    <br>
                    {{ __('2) Check and remove duplications in the system in horse, trailers, drivers, locations, cargos etc, to avoid confusing the system.') }}
                    <br>
                    {{ __('3) Make sure all the trips in your excel import file are not already captured in the system to avoid trip duplications.') }}
                    <br>
                    {{ __('4) Make sure to all dates in your excel file esp the start_date.') }}
                    <br>
                    {{ __('5) Lets limit to 2500 Trips per upload.') }}
                    <br>
                    6) order_ref / deal_ref / fuel_order_number create the order, deal or fuel order on the first row and attach later rows with the same ref. Fuel and expenses are "Self" for the default transporter, "Transporter" for any other; transporter_rate / transporter_freight apply to non-default transporters only.
                </small>
                <br>
                <div class="form-group">
                    <label for="name">{{ __('Upload Trip(s) Excel File') }}<span class="required" style="color: red">*</span></label>
                    @include('includes.import-template-link', ['template' => 'Trips Import File.xlsx'])
                    <input type="file" class="form-control" wire:model.debounce.300ms="importFile" placeholder="{{ __('Upload Trips File') }}" required>
                    @error('importFile') <span class="error" style="color:red">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="modal-footer">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                    <button type="submit"  class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                </div>
                <!-- /.btn-group -->
            </div>
        </form>
        </div>
    </div>
</div><!-- Modal -->

        @livewire('trips.trip-status-manager')
        @livewire('trips.trip-notes-modal')

    <script>
        window.tripsIndexMarkers = @json($mapMarkers);

        window.assetPositionsColourFor = window.assetPositionsColourFor || function (group) {
            const palette = ['#d9534f', '#5b2c6f', '#f0ad4e', '#337ab7', '#5bc0de', '#5cb85c', '#8e44ad', '#e67e22', '#2c3e50', '#c0392b'];
            let hash = 0;
            for (let i = 0; i < group.length; i++) { hash = (hash * 31 + group.charCodeAt(i)) >>> 0; }
            return palette[hash % palette.length];
        };

        function initTripsIndexMap() {
            const el = document.getElementById('trips-index-map');
            if (!el || el.dataset.initialized) { return; }

            const defaultCenter = { lat: -17.8216, lng: 31.0492 }; // Harare
            const markers = window.tripsIndexMarkers || [];

            const map = new google.maps.Map(el, {
                center: markers.length ? { lat: markers[0].latitude, lng: markers[0].longitude } : defaultCenter,
                zoom: 6,
                mapTypeControl: true,
                mapTypeControlOptions: { style: google.maps.MapTypeControlStyle.HORIZONTAL_BAR },
            });

            el.dataset.initialized = '1';
            el._tiMap = map;
            renderTripsIndexMarkers(map, markers);
        }

        function renderTripsIndexMarkers(map, markers) {
            const el = document.getElementById('trips-index-map');

            if (el._tiClusterer) {
                el._tiClusterer.clearMarkers();
            }

            const bounds = new google.maps.LatLngBounds();
            const groups = [];

            const gMarkers = markers.map(function (marker) {
                const position = { lat: marker.latitude, lng: marker.longitude };
                const colour = window.assetPositionsColourFor(marker.group || 'Other');

                if (groups.indexOf(marker.group) === -1) { groups.push(marker.group); }

                const gMarker = new google.maps.Marker({
                    position: position,
                    label: marker.label ? String(marker.label).slice(0, 2) : undefined,
                    title: marker.label + (marker.group ? ' (' + marker.group + ')' : ''),
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        fillColor: colour,
                        fillOpacity: 1,
                        strokeColor: '#fff',
                        strokeWeight: 1,
                        scale: 9,
                    },
                });

                const info = new google.maps.InfoWindow({
                    content: '<strong>' + marker.label + '</strong>'
                        + (marker.group ? '<br>' + marker.group : '')
                        + (marker.source ? '<br><small>' + marker.source + '</small>' : '')
                        + (marker.last_update ? '<br><small>' + marker.last_update + '</small>' : ''),
                });

                gMarker.addListener('click', function () { info.open(map, gMarker); });
                bounds.extend(position);

                return gMarker;
            });

            if (window.markerClusterer && gMarkers.length) {
                el._tiClusterer = new markerClusterer.MarkerClusterer({ map: map, markers: gMarkers });
            } else {
                gMarkers.forEach(function (m) { m.setMap(map); });
            }

            if (gMarkers.length > 1) {
                map.fitBounds(bounds);
            }

            if (groups.length) {
                renderTripsIndexLegend(map, groups);
            }
        }

        function renderTripsIndexLegend(map, groups) {
            if (map._tiLegendControl) { return; }

            const legend = document.createElement('div');
            legend.className = 'trips-index-legend';

            const title = document.createElement('strong');
            title.textContent = 'Active Trackers';
            legend.appendChild(title);

            const list = document.createElement('div');
            groups.sort().forEach(function (group) {
                const row = document.createElement('div');
                row.className = 'legend-row';

                const swatch = document.createElement('span');
                swatch.className = 'legend-swatch';
                swatch.style.background = window.assetPositionsColourFor(group);
                row.appendChild(swatch);

                const label = document.createElement('span');
                label.textContent = group;
                row.appendChild(label);

                list.appendChild(row);
            });
            legend.appendChild(list);

            const toggle = document.createElement('a');
            toggle.className = 'legend-toggle';
            toggle.textContent = 'Hide legend';
            toggle.href = '#';
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                const hidden = list.style.display === 'none';
                list.style.display = hidden ? '' : 'none';
                toggle.textContent = hidden ? 'Hide legend' : 'Show legend';
            });
            legend.appendChild(toggle);

            map._tiLegendControl = legend;
            map.controls[google.maps.ControlPosition.LEFT_TOP].push(legend);
        }

        function initTripsIndexMapWhenReady() {
            if (typeof google === 'undefined' || !google.maps) {
                return setTimeout(initTripsIndexMapWhenReady, 200);
            }
            initTripsIndexMap();
        }

        function refreshTripsIndexMap() {
            const el = document.getElementById('trips-index-map');
            if (el && el._tiMap) {
                renderTripsIndexMarkers(el._tiMap, window.tripsIndexMarkers || []);
            } else {
                initTripsIndexMapWhenReady();
            }
        }

        document.addEventListener('livewire:load', initTripsIndexMapWhenReady);
        document.addEventListener('livewire:update', refreshTripsIndexMap);
    </script>

    <script>
        // Row modals (e.g. Delete trip) live inside .trips-table-scroll, whose
        // position/z-index makes it a stacking context - the modal gets trapped
        // under the body-level backdrop and nothing in it can be clicked.
        // Move the modal to <body> while open, then put it back in its row.
        // This inline script renders before the layout loads jQuery, so wait
        // for DOMContentLoaded - otherwise window.jQuery is undefined here and
        // the fix silently never installs.
        function installTripsRowModalFix($) {
            if (!$ || window.__tripsRowModalFix) return;
            window.__tripsRowModalFix = true;

            $(document).on('show.bs.modal', '.trips-table-scroll .modal', function (e) {
                if (e.target !== this) return;
                var $modal = $(this);
                var $placeholder = $('<span class="trips-modal-placeholder" style="display:none"></span>');
                $modal.before($placeholder).data('tripsPlaceholder', $placeholder).appendTo(document.body);
            });

            $(document).on('hidden.bs.modal', '.modal', function (e) {
                if (e.target !== this) return;
                var $modal = $(this);
                var $placeholder = $modal.data('tripsPlaceholder');
                if (!$placeholder) return;
                $modal.removeData('tripsPlaceholder');

                // If Livewire re-rendered the row meanwhile, it already has its
                // own copy of this modal - drop ours instead of duplicating ids.
                var stillThere = $placeholder.closest('body').length;
                var id = this.id;
                var rowHasCopy = stillThere && $placeholder.parent().find('.modal').filter(function () {
                    return this.id === id;
                }).length;
                if (stillThere && !rowHasCopy) {
                    $placeholder.replaceWith($modal);
                } else {
                    $placeholder.remove();
                    $modal.remove();
                }
            });
        }

        if (window.jQuery) {
            installTripsRowModalFix(window.jQuery);
        } else {
            document.addEventListener('DOMContentLoaded', function () {
                installTripsRowModalFix(window.jQuery);
            });
        }
    </script>

</div>
