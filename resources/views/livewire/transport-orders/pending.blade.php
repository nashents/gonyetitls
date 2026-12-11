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
                        </div>
                    
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                             <div class="panel-title">
                                    <h5>{{ __('Date range') }}</h5>
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    {{ __('Filter By') }}
                                                </span>
                                                <select wire:model.debounce.300ms="transport_order_filter" class="form-control" aria-label="..." >
                                                    <option value="created_at">{{ __('Created At') }}</option>
                                                    <option value="start_date">{{ __('Start Date') }}</option>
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
                                        <!-- /input-group -->
                                    </div>
                        
                                </div>
                                <br>
                                @if ($selectedRows)
                                    <div class="row">
                                        <div class="col-lg-2" >
                                            <div class="dropdown">
                                                <button class="btn btn-default border-primary btn-rounded btn-wide dropdown-toggle" type="button" id="menu12" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="fa fa-bars"></i> {{ __('Bulk Actions') }}
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu bg-gray" aria-labelledby="menu12">
                                                    <li><a href="#"  wire:click="showBulkyAuthorize()"><i class="fa fa-gavel"></i>{{ __('Authorize Transport Orders') }}</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-lg-3" style="margin-top: 5px; margin-left: -30px;">
                                        <span >{{ __('selected') }} {{ count($selectedRows) }} bill(s) to authorize.</span>
                                        </div>
                                    </div>
                                    <br>
                                @endif
                                <div class="col-md-5" style="float: right; padding-right:0px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search transport orders') }}">
                                    </div>
                                </div>
                            @php
                                    $showFreight = !$company->rates_managed_by_finance
                                        || in_array('Finance', $department_names)
                                        || in_array('Super Admin', $role_names);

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
                                        'Completed'        => ['row' => '#E8F5E9', 'border' => '#2E7D32', 'cell' => 'table-success', 'badge' => 'success'],
                                        'Active'           => ['row' => '#E3F2FD', 'border' => '#1565C0', 'cell' => 'table-primary', 'badge' => 'primary'],
                                        'Scheduled'        => ['row' => '#FFF3E0', 'border' => '#E65100', 'cell' => 'table-warning', 'badge' => 'warning'],
                                        'Started'    => ['row' => '#F5F5F5', 'border' => '#616161', 'cell' => 'table-secondary', 'badge' => 'info'],
                                        'Cancelled'           => ['row' => '#FFEBEE', 'border' => '#C62828', 'cell' => 'table-danger', 'badge' => 'danger'],
                                    ];
                                @endphp
                              
                                {{-- <div class="table-responsive"> --}}
                                    <table class="table  table-striped table-bordered table-sm table-responsive sortable" cellspacing="0" width="100%" style=" width:100%; height:100%;  font-size: 13px;">
                                        <thead>
                                            <tr>
                                                <th class="th-sm">
                                                    <input type="checkbox" wire:model.debounce.300ms="selectPageRows" >
                                                </th>
                                                <th>{{ __('Order#') }}<hr style="margin-top:2px; margin-bottom:2px">{{ __('Type') }}</th>
                                                <th>{{ __('Date') }}</th>
                                                <th>{{ __('Cargo') }}</th>
                                                <th>{{ __('Customer') }}<hr style="margin-top:2px; margin-bottom:2px">{{ __('Consignee') }}</th>
                                                <th>{{ __('From') }}</th>
                                                <th>{{ __('To') }}</th>
                                                <th>{{ __('Status') }}</th>
                                                @if($showFreight)
                                                    <th>
                                                        {{ __('Rate') }}
                                                        <hr style="margin-top:2px; margin-bottom:2px">
                                                        {{ __('Freight') }}
                                                    </th>
                                                @endif
                                                <th>{{ __('Invoice') }}</th>
                                                <th>Auth</th>
                                                <th>{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($transport_orders as $transport_order)
                                            @php
                                                $s = $statusMap[$transport_order->status] ?? ['row' => null, 'border' => null, 'cell' => '', 'badge' => 'secondary'];
                                            @endphp

                                            <tr wire:key="{{ 'ec6b32-135-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($transport_order->id ?? '') }}" @if($s['row']) style="background-color: {{ $s['row'] }}; border-left: 6px solid {{ $s['border'] }};" @endif>
                                                <td><input type="checkbox" wire:model.debounce.300ms="selectedRows" id="{{ $transport_order->id }}" value="{{ $transport_order->id }}"></td>
                                                <td>
                                                    <strong>{{ $transport_order->transport_order_number }}@if($transport_order->transport_order_ref)/{{ $transport_order->transport_order_ref }}@endif</strong>
                                                    <br>
                                                    <small>
                                                        <strong>{{ __('CreatedBy:') }}</strong>  {{ $transport_order->user?->name }} {{ $transport_order->user?->surname }} <br>
                                                        <strong>{{ __('CreatedOn:') }}</strong> {{ $transport_order->created_at }}
                                                    </small>
                                                    <hr class="my-1">
                                                    {{ $transport_order->trip_type?->name }}
                                                 
                                                </td>
                                                <td>
                                                    {{ $formatDate($transport_order->start_date) }}
                                                </td>
                                                <td>
                                                     {{ ucfirst($transport_order->cargo?->name ?? '') }} <br>
                                                    <small class="text-muted">
                                                        <strong>{{ __('Weight:') }} </strong>{{$transport_order->weight}} <br>
                                                        <strong>{{ __('Qty:') }} </strong>{{$transport_order->quantity}} {{$transport_order->units_of_measure?->name}} <br>
                                                        <strong>{{ __('AddInfo:') }}</strong> {{$transport_order->cargo_details}} <br>
                                                    </small>
                                                </td>
                                                <td>
                                                    {{ ucfirst($transport_order->customer?->name ?? '') }}
                                                   <hr class="my-1">
                                                        {{ ucfirst($transport_order->consignee?->name ?? '') }}
                                                </td>
                                                 <td>
                                                    @php
                                                        $fromRoutes = collect();

                                                        if ($transport_order->trip_origins && $transport_order->trip_origins->count()) {
                                                            $fromRoutes = $transport_order->trip_origins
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
                                                            $from = $transport_order->fromDestination
                                                                ? trim(($transport_order->fromDestination->country?->name ?? '') . ' ' . ($transport_order->fromDestination->city ?? ''))
                                                                : null;

                                                            $loadingPoint = $transport_order->loading_point?->name;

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

                                                        if ($transport_order->trip_destinations && $transport_order->trip_destinations->count()) {
                                                            $toRoutes = $transport_order->trip_destinations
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
                                                            $to = $transport_order->toDestination
                                                                ? trim(($transport_order->toDestination->country?->name ?? '') . ' ' . ($transport_order->toDestination->city ?? ''))
                                                                : null;

                                                            $offloadingPoint = $transport_order->offloading_point?->name;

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
                                                        {{ $transport_order->status }}
                                                    </span>
                                                </td>

                                                @if($showFreight)
                                                    <td>
                                                        {{ $transport_order->currency?->symbol }}
                                                        {{ number_format(
                                                            (float) (is_numeric($transport_order->rate)
                                                                ? $transport_order->rate
                                                                : preg_replace('/[^\d\.\-]/', '', (string) ($transport_order->rate ?? 0))
                                                            ),
                                                            2
                                                        ) }}
                                                        <hr class="my-1">
                                                        {{ $transport_order->currency?->symbol }}
                                                        {{ number_format(
                                                            (float) (is_numeric($transport_order->freight)
                                                                ? $transport_order->freight
                                                                : preg_replace('/[^\d\.\-]/', '', (string) ($transport_order->freight ?? 0))
                                                            ),
                                                            2
                                                        ) }}
                                                    </td>
                                                @endif

                                                <td>
                                                    @if($transport_order->invoices?->count())
                                                        <span class="label label-success">{{ __('issued') }}</span>
                                                        <small>
                                                            <strong>{{ __('Invoice#(s):') }}</strong>
                                                            @foreach($transport_order->invoices as $invoice)
                                                                {{ $invoice->invoice_number }}@if(!$loop->last),@endif
                                                            @endforeach
                                                        </small>
                                                    @else
                                                        <span class="label label-warning">{{ __('pending') }}</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    @php
                                                        $authClass = $transport_order->authorization === 'approved' ? 'success' : ($transport_order->authorization === 'rejected' ? 'danger' : 'warning');
                                                        $authText  = $transport_order->authorization === 'approved' ? 'approved' : ($transport_order->authorization === 'rejected' ? 'rejected' : 'pending');
                                                    @endphp
                                                    <span class="label label-{{ $authClass }}">{{ $authText }}</span>

                                                    @if($transport_order->authorization_date)
                                                        <br><small><strong style="background-color: orange">{{ __('AuthorizedOn:') }} {{ $transport_order->authorization_date }}</strong></small>
                                                    @endif
                                                    @if($transport_order->authorized_by_id)
                                                        <br><small><strong style="background-color: orange">{{ __('AuthorizedBy:') }} {{ $this->getAuthorizer($transport_order->authorized_by_id) }}</strong></small>
                                                    @endif
                                                    @if($transport_order->reason)
                                                        <br><small><strong style="background-color: orange">{{ __('Comments:') }} {{ $transport_order->reason }}</strong></small>
                                                    @endif
                                                </td>
                                                <td class="w-10 line-height-35 table-dropdown">
                                                   <div class="dropdown">
                                                        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-bars"></i>
                                                            <span class="caret"></span>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a href="{{ route('transport_orders.show',$transport_order->id)}}">
                                                                    <i class="fas fa-eye color-default"></i> {{ __('View') }}
                                                                </a>
                                                            </li>
                                                             <li><a href="#" wire:click="authorize({{$transport_order->id}})"><i class="fas fa-gavel color-success"></i> {{ __('Authorization') }}</a></li>
                                                          
                                                        </ul>
                                                    </div> 
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="15" class="text-center text-muted" style="padding: 12px; font-size: 17px;">
                                                    {{ __('No Pending Transport Orders Found ....') }}
                                                </td>
                                            </tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                {{-- </div> --}}
                                  
                                    <nav class="text-center" style="float: right">
                                        <ul class="pagination rounded-corners">
                                            @if (isset($transport_orders))
                                                {{ $transport_orders->links() }} 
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

       <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="bulkyAuthorizationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-gavel"></i> {{ __('Bulk Authorize Transport Order(s)') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="authorizeSelectedRows()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Authorize') }}</label>
                    <select class="form-control" wire:model.debounce.300ms="authorize" required>
                        <option value="">{{ __('Select Decision') }}</option>
                        <option value="approved">{{ __('Approve') }}</option>
                        <option value="rejected">{{ __('Reject') }}</option>
                    </select>
                        @error('authorize') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="reason">{{ __('Comments') }}</label>
                       <textarea wire:model.debounce.300="comments" class="form-control" cols="30" rows="5"></textarea>
                        @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <input type="checkbox" wire:model.debounce.300ms="stay_on_page" class="line-style" id="stay_on_page_bulk" />
                        <label for="stay_on_page_bulk" class="radio-label">Stay on this page after authorizing (don't redirect to Approved/Rejected)</label>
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


        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="authorizationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-gavel"></i> {{ __('Authorize Transport Order') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="update()" >
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">{{ __('Authorize') }}<span class="required" style="color: red">*</span></label>
                        <select class="form-control" wire:model.debounce.300ms="authorize" required>
                            <option value="">{{ __('Select Decision') }}</option>
                            <option value="approved">{{ __('Approve') }}</option>
                            <option value="rejected">{{ __('Reject') }}</option>
                        </select>
                            @error('authorize') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="reason">{{ __('Comments') }}</label>
                           <textarea wire:model.debounce.300="comments" class="form-control" cols="30" rows="5"></textarea>
                            @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <input type="checkbox" wire:model.debounce.300ms="stay_on_page" class="line-style" id="stay_on_page" />
                            <label for="stay_on_page" class="radio-label">Stay on this page after authorizing (don't redirect to Approved/Rejected)</label>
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

