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
                                <a href="#" data-toggle="modal" data-target="#routeModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Route') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search routes by name or rank...') }}">
                                </div>
                            </div>

                            <table id="routesTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">
                                        {{ __('From') }}
                                        <hr style="margin-top:2px; margin-bottom:2px">
                                        {{ __('To') }}
                                    </th>
                                    <th class="th-sm" title="{{ __('Loading/offloading points and milestones - trucks on active trips raise a Trip Location Alert when they reach them (borders too, see Borders)') }}">{{ __('Route Points') }}
                                    </th>
                                    <th class="th-sm" title="{{ __('Borders crossed on this route') }}">{{ __('Borders') }}
                                    </th>
                                    <th class="th-sm">{{ __('Expenses') }}
                                    </th>
                                    <th class="th-sm">{{ __('Truck Stops') }}
                                    </th>
                                    <th class="th-sm">{{ __('Clearing Agents') }}
                                    </th>
                                    <th class="th-sm">{{ __('Narration') }}
                                    </th>
                                    <th class="th-sm" title="{{ __('In base currency: fuel breakdown, other preset expenses, total and Cost per Km (Total / Distance). Foreign costs are converted at their own rate.') }}">{{ __('Est. Cost') }}
                                    </th>
                                    <th class="th-sm">{{ __('Assessment Expires') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if ($routes->count()>0)
                                <tbody>
                                    @foreach ($routes as $route)
                                    @php
                                        $from = $destinationsById->get($route->from);
                                        $to = $destinationsById->get($route->to);
                                        $expiry = $route->expiry_date ? \Carbon\Carbon::parse($route->expiry_date) : null;
                                    @endphp
                                  <tr wire:key="{{ '7b4bba-54-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($route->id ?? '') }}">
                                    <td>{{ucfirst($route->name)}}</td>
                                    <td>
                                        @if (isset($from))
                                            {{$from->country ? $from->country->name : ""}} {{$from->city}}
                                        @endif
                                        <hr style="margin-top:5px; margin-bottom:5px">
                                        @if (isset($to))
                                            {{$to->country ? $to->country->name : ""}} {{$to->city}}
                                        @endif
                                    </td>
                                    {{-- Route Points: loading/offloading points + milestones (borders: own column) --}}
                                    <td>
                                        <button class="btn btn-success btn-rounded btn-xs mb-1" wire:click.prevent="manageRoutePoints({{ $route->id }})">
                                            <i class="fa fa-plus"></i> {{ __('Add') }}
                                        </button><br>
                                        @php
                                            $routeAlertPoints = $route->points->map(fn ($p) => [
                                                'icon' => ['loading' => 'fa-arrow-circle-up', 'offloading' => 'fa-arrow-circle-down', 'milestone' => 'fa-map-marker'][$p->type] ?? 'fa-map-marker',
                                                'label' => $p->display_name,
                                                'type' => $pointTypes[$p->type] ?? $p->type,
                                                'coords' => (bool) $p->coordinates(),
                                                'notify' => $p->notify,
                                            ]); // borders have their own column
                                        @endphp
                                        <small>
                                            @forelse ($routeAlertPoints as $alertPoint)
                                                {{ $loop->iteration }}) <i class="fa {{ $alertPoint['icon'] }}" title="{{ $alertPoint['type'] }}"></i> {{ $alertPoint['label'] }}
                                                @if (!$alertPoint['coords'])
                                                    <span class="badge bg-warning" title="{{ __('No coordinates - no location alert') }}">{{ __('No coords') }}</span>
                                                @elseif (!$alertPoint['notify'])
                                                    <span class="badge bg-secondary">{{ __('No alert') }}</span>
                                                @endif
                                                @if ($loop->last)
                                                    &nbsp;<a href="#" wire:click.prevent="manageRoutePoints({{ $route->id }})" title="Edit this route's points"><i class="fa fa-edit"></i></a>
                                                @else
                                                    <br>
                                                @endif
                                            @empty
                                                <span class="text-muted">{{ __('None added') }}</span>
                                            @endforelse
                                        </small>
                                    </td>
                                    {{-- Borders crossed on the route (border_route - same list as the route form) --}}
                                    <td>
                                        <button class="btn btn-success btn-rounded btn-xs mb-1" wire:click.prevent="manageRouteBorders({{ $route->id }})">
                                            <i class="fa fa-plus"></i> {{ __('Add') }}
                                        </button><br>
                                        <small>
                                            @forelse ($route->borders as $border)
                                                {{ $loop->iteration }}) {{ $border->name }}
                                                @if (!$border->hasCoordinates())
                                                    <span class="badge bg-warning" title="{{ __('No coordinates - no location alert') }}">{{ __('No coords') }}</span>
                                                @endif
                                                @if ($loop->last)
                                                    &nbsp;<a href="#" wire:click.prevent="manageRouteBorders({{ $route->id }})" title="Add or remove this route's borders"><i class="fa fa-edit"></i></a>
                                                @else
                                                    <br>
                                                @endif
                                            @empty
                                                <span class="text-muted">{{ __('None added') }}</span>
                                            @endforelse
                                        </small>
                                    </td>
                                    {{-- Expenses / Truck Stops follow the "+ Add" column design on Manage Applications --}}
                                    <td>
                                        <button class="btn btn-success btn-rounded btn-xs mb-1" wire:click.prevent="addRouteExpense({{ $route->id }})">
                                            <i class="fa fa-plus"></i> {{ __('Add') }}
                                        </button><br>
                                        @php $removableExpenses = $route->route_expenses->where('source', '!=', 'fuel')->count(); @endphp
                                        <small>
                                            @forelse ($route->route_expenses as $route_expense)
                                                {{ $loop->iteration }}) {{ $route_expense->expense?->name }}
                                                @if ($route_expense->source == 'fuel')
                                                    <span class="badge bg-info">{{ __('Auto') }}</span>
                                                @endif
                                                @if ($loop->last)
                                                    @if ($removableExpenses)
                                                        &nbsp;<a href="#" wire:click.prevent="removeRouteExpense({{ $route->id }})" title="{{ __('Remove expense(s) from this route') }}"><i class="fa fa-edit"></i></a>
                                                    @endif
                                                @else
                                                    <br>
                                                @endif
                                            @empty
                                                <span class="text-muted">{{ __('None added') }}</span>
                                            @endforelse
                                        </small>
                                    </td>
                                    <td>
                                        <button class="btn btn-success btn-rounded btn-xs mb-1" wire:click.prevent="manageTruckStops({{ $route->id }})">
                                            <i class="fa fa-plus"></i> {{ __('Add') }}
                                        </button><br>
                                        <small>
                                            @forelse ($route->truck_stops as $truck_stop)
                                                {{ $loop->iteration }}) {{ $truck_stop->name }}
                                                @if ($truck_stop->rating)
                                                    <span class="badge bg-{{ match($truck_stop->rating) {
                                                        'Quick Stop'     => 'info',
                                                        'Short Park'     => 'warning',
                                                        'Overnight Stop' => 'primary',
                                                        default          => 'secondary'
                                                    } }}">{{ $truck_stop->rating }}</span>
                                                @endif
                                                @if ($truck_stop->status != 1)
                                                    <span class="badge bg-danger">{{ __('Inactive') }}</span>
                                                @endif
                                                @if ($loop->last)
                                                    &nbsp;<a href="#" wire:click.prevent="manageTruckStops({{ $route->id }})" title="Edit or delete this route's truck stops"><i class="fa fa-edit"></i></a>
                                                @else
                                                    <br>
                                                @endif
                                            @empty
                                                <span class="text-muted">{{ __('None added') }}</span>
                                            @endforelse
                                        </small>
                                    </td>
                                    <td>
                                        <button class="btn btn-success btn-rounded btn-xs mb-1" wire:click.prevent="manageClearingAgents({{ $route->id }})">
                                            <i class="fa fa-plus"></i> {{ __('Add') }}
                                        </button><br>
                                        <small>
                                            @forelse ($route->clearing_agents as $clearing_agent)
                                                {{ $loop->iteration }}) {{ $clearing_agent->name }}
                                                @if ($loop->last)
                                                    &nbsp;<a href="#" wire:click.prevent="manageClearingAgents({{ $route->id }})" title="Change this route's clearing agents"><i class="fa fa-edit"></i></a>
                                                @else
                                                    <br>
                                                @endif
                                            @empty
                                                <span class="text-muted">{{ __('None added') }}</span>
                                            @endforelse
                                        </small>
                                    </td>
                                    <td>
                                        <strong>{{ __('Distance:') }}</strong> {{$route->distance ? $route->distance."Kms" : ""}} <br>
                                        <strong>{{ __('Tollgates:') }}</strong> {{$route->tollgates}} <br>
                                        <strong>{{ __('Rank:') }}</strong> {{$route->rank}} <br>
                                        <strong>{{ __('Borders:') }}</strong>

                                                @foreach ($route->borders as $border)
                                                    {{$border->name}} @if (!$loop->last), @endif
                                                @endforeach

                                    </td>
                                    <td style="white-space:nowrap">
                                        {{-- All figures in base currency; foreign fuel also shown in its own currency. --}}
                                        <strong>{{ __('Fuel:') }}</strong>
                                        @if (!is_null($route->fuel_cost) || !is_null($route->fuel_quantity))
                                            @if (!is_null($route->fuel_cost_base))
                                                {{ number_format($route->fuel_cost_base, 2) }} {{ $baseCurrencyName }}
                                            @else
                                                <span class="text-danger" title="{{ __('Foreign currency with no conversion rate. Edit the route to add one.') }}">{{ __('No rate') }}</span>
                                            @endif
                                            @if ($route->fuelIsForeign())
                                                <br><small class="text-muted">{{ number_format((float) $route->fuel_cost, 2) }} {{ $route->fuel_currency->name ?? "" }} @if ((float) $route->fuel_exchange_rate > 0) @ {{ rtrim(rtrim(number_format((float) $route->fuel_exchange_rate, 6), '0'), '.') }} @endif</small>
                                            @endif
                                            @if ((float) $route->fuel_quantity > 0)
                                                <br><small class="text-muted">{{ number_format((float) $route->fuel_quantity, 2) }} L @if (!is_null($route->fuel_unit_price)) @ {{ number_format($route->fuel_unit_price, 2) }}/L @endif</small>
                                            @endif
                                        @else
                                            <span class="text-muted">{{ __('Not set') }}</span>
                                        @endif
                                        <br><strong>{{ __('Other:') }}</strong> {{ number_format($route->other_expense_total, 2) }} {{ $baseCurrencyName }}
                                        <hr style="margin-top:2px; margin-bottom:2px">
                                        <strong>{{ __('Total:') }}</strong> {{ number_format($route->estimated_expense_total, 2) }} {{ $baseCurrencyName }} <br>
                                        <strong title="Cost per Km = Total / Distance">{{ __('CPK:') }}</strong> {{ !is_null($route->cost_per_km) ? number_format($route->cost_per_km, 2) : '-' }}
                                        @if ($route->unconverted_cost_count)
                                            <br><small class="text-danger" title="{{ __('These costs are in a foreign currency with no conversion rate and are left out of the total') }}">
                                                <i class="fa fa-exclamation-triangle"></i> {{ $route->unconverted_cost_count }} cost(s) excluded: no rate
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        @if (!$expiry)
                                            <span class="badge bg-secondary">{{ __('Not set') }}</span>
                                        @elseif ($expiry->isPast())
                                            <span class="badge bg-danger">{{$route->expiry_date}}</span>
                                        @elseif ($expiry->lessThanOrEqualTo(now()->addDays(30)))
                                            <span class="badge bg-warning">{{$route->expiry_date}} (Expiring Soon)</span>
                                        @else
                                            <span class="badge bg-success">{{$route->expiry_date}}</span>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-{{$route->status == 1 ? "success" : "danger"}}">{{$route->status == 1 ? "Active" : "Inactive"}}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{ route('routes.show',$route->id) }}"  ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                <li><a href="#"  wire:click="edit({{$route->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#routeDeleteModal{{ $route->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('routes.delete')
                                </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                              </table>
                                {{ $routes->links() }}

                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.row -->

        </div>
        <!-- /.container-fluid -->
    </section>
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="routeModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Route') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Route Name') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Route Descriptive Name') }}" required />
                        @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="from">{{ __('From') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="from" class="form-control" required >
                                   <option value="">{{ __('Select From Location') }}</option>
                                   @foreach ($destinations as $destination)
                                        <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : "" }} {{ $destination->city }}</option>
                                   @endforeach
                               </select>
                                <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Location') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('from') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                                <div class="form-group">
                                    <label for="from">{{ __('To') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="to" class="form-control" required >
                                    <option value="">{{ __('Select To Location') }}</option>
                                    @foreach ($destinations as $destination)
                                            <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : "" }} {{ $destination->city }}</option>
                                    @endforeach
                                </select>
                                <small><a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Location') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('to') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                        </div>
                    </div>
                   
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Distance') }}</label>
                                <input type="number" step="any" min="1" class="form-control" wire:model.debounce.300ms="distance" placeholder="{{ __('Enter route distance') }}"/>
                                @error('distance') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Number of Tollgates') }}</label>
                                <input type="number" min="1" class="form-control" wire:model.debounce.300ms="tollgates" placeholder="{{ __('Enter number of tollgates') }}"/>
                                @error('tollgates') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __('Fuel Qty (Litres)') }}</label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="fuel_quantity" placeholder="{{ __('Litres for the route') }}"/>
                                @error('fuel_quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __('Fuel Cost') }}</label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="fuel_cost" placeholder="{{ __('Total fuel cost for the route') }}"/>
                                @error('fuel_cost') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Fuel Currency') }}</label>
                                <select wire:model.debounce.300ms="fuel_currency_id" class="form-control" >
                                    <option value="">{{ __('Select Currency') }}</option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                    @endforeach
                                </select>
                                @error('fuel_currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        @if ($this->isForeign($fuel_currency_id))
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __('Conversion Rate to') }} {{ $baseCurrencyName }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="fuel_exchange_rate" placeholder="1 {{ optional($currencies->firstWhere('id', $fuel_currency_id))->name }} = ? {{ $baseCurrencyName }}"/>
                                @error('fuel_exchange_rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        @endif
                        @if ((float) $fuel_cost > 0)
                        <div class="col-md-12">
                            <small class="text-muted">
                                {{ __('Fuel Cost') }} {{ number_format((float) $fuel_cost, 2) }}
                                @if ((float) $fuel_quantity > 0) ({{ number_format((float) $fuel_cost / (float) $fuel_quantity, 2) }}/L) @endif
                                @if ($this->isForeign($fuel_currency_id) && (float) $fuel_exchange_rate > 0)
                                    = {{ number_format((float) $fuel_cost * (float) $fuel_exchange_rate, 2) }} {{ $baseCurrencyName }}
                                @endif
                                is auto-saved as a preset "Fuel" expense on the route.
                            </small>
                        </div>
                        @endif
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stops"><a href="{{ route('borders.index') }}" target="_blank" style="color: blue">{{ __('Border(s)') }}</a></label>
                                <select class="form-control" wire:model.debounce.300ms="border_id.0" >
                                    <option value="">{{ __('Select Border') }} </option>
                                      @foreach ($borders as $border)
                                          <option value="{{$border->id}}">{{$border->name}}</option>
                                      @endforeach
                                  </select>
                                  <small><a href="{{ route('borders.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Border') }}</a></small> <a href="#" wire:click.prevent="refresh('borders')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                  @error('border_id.0') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>

                                @foreach ($inputs as $key => $value)
                                <div class="row">
                                    <div class="col-md-9">
                                        <select class="form-control" wire:model.debounce.300ms="border_id.{{ $value }}" >
                                            <option value="">{{ __('Select Border') }}</option>
                                            
                                              @foreach ($borders as $border)
                                                  <option value="{{$border->id}}">{{$border->name}}</option>
                                              @endforeach
                                         
                                          </select>
                                         
                                        @error('border_id.'. $value) <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                    
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for=""></label>
                                            <button class="btn btn-danger btn-rounded xs"   wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                        </div>
                                    </div>

                                </div>
                              
                                @endforeach
                           
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i>{{ __('Border') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Route Rank') }}</label>
                               <select wire:model.debounce.300ms="rank" class="form-control" >
                                   <option value="">{{ __('Select Route Rank') }}</option>
                                   <option value="Very Good">{{ __('Very Good') }}</option>
                                   <option value="Good">{{ __('Good') }}</option>
                                   <option value="Ok">Ok</option>
                                   <option value="Bad">{{ __('Bad') }}</option>
                                   <option value="Very Bad">{{ __('Very Bad') }}</option>
                               </select>
                                @error('rank') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">{{ __('Risk Assessment Expiry Date') }}</label>
                            <input type="date" min="1" class="form-control" wire:model.debounce.300ms="expiry_date" placeholder="{{ __('Risk Assessment Expiry Date') }}"/>
                            @error('expiry_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="country">{{ __('Description') }}</label>
                         <textarea wire:model.debounce.300ms="description" placeholder="Enter comments on route" cols="30" rows="5" class="form-control"></textarea>
                            @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="routeEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Route') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Route Name') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Route Descriptive Name') }}" required />
                        @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="from">{{ __('From') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="from" class="form-control" required >
                                   <option value="">{{ __('Select From Location') }}</option>
                                   @foreach ($destinations as $destination)
                                        <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : "" }} {{ $destination->city }}</option>
                                   @endforeach
                               </select>
                                @error('from') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                <small><a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Location') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                                <div class="form-group">
                                    <label for="from">{{ __('To') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="to" class="form-control" required >
                                    <option value="">{{ __('Select To Location') }}</option>
                                    @foreach ($destinations as $destination)
                                            <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : "" }} {{ $destination->city }}</option>
                                    @endforeach
                                </select>
                                    @error('to') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                        </div>
                    </div>
                   
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Distance') }}</label>
                                <input type="number" step="any" min="1" class="form-control" wire:model.debounce.300ms="distance" placeholder="{{ __('Enter route distance') }}"/>
                                @error('distance') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Number of Tollgates') }}</label>
                                <input type="number" min="1" class="form-control" wire:model.debounce.300ms="tollgates" placeholder="{{ __('Enter number of tollgates') }}"/>
                                @error('tollgates') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __('Fuel Qty (Litres)') }}</label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="fuel_quantity" placeholder="{{ __('Litres for the route') }}"/>
                                @error('fuel_quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __('Fuel Cost') }}</label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="fuel_cost" placeholder="{{ __('Total fuel cost for the route') }}"/>
                                @error('fuel_cost') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Fuel Currency') }}</label>
                                <select wire:model.debounce.300ms="fuel_currency_id" class="form-control" >
                                    <option value="">{{ __('Select Currency') }}</option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                    @endforeach
                                </select>
                                @error('fuel_currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        @if ($this->isForeign($fuel_currency_id))
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __('Conversion Rate to') }} {{ $baseCurrencyName }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="fuel_exchange_rate" placeholder="1 {{ optional($currencies->firstWhere('id', $fuel_currency_id))->name }} = ? {{ $baseCurrencyName }}"/>
                                @error('fuel_exchange_rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        @endif
                        @if ((float) $fuel_cost > 0)
                        <div class="col-md-12">
                            <small class="text-muted">
                                {{ __('Fuel Cost') }} {{ number_format((float) $fuel_cost, 2) }}
                                @if ((float) $fuel_quantity > 0) ({{ number_format((float) $fuel_cost / (float) $fuel_quantity, 2) }}/L) @endif
                                @if ($this->isForeign($fuel_currency_id) && (float) $fuel_exchange_rate > 0)
                                    = {{ number_format((float) $fuel_cost * (float) $fuel_exchange_rate, 2) }} {{ $baseCurrencyName }}
                                @endif
                                is auto-saved as a preset "Fuel" expense on the route.
                            </small>
                        </div>
                        @endif
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stops"><a href="{{ route('borders.index') }}" target="_blank" style="color: blue">{{ __('Border(s)') }}</a></label>
                                <select class="form-control" wire:model.debounce.300ms="border_id" multiple >
                                    <option value="">{{ __('Select Border') }} </option>
                                      @foreach ($borders as $border)
                                          <option value="{{$border->id}}">{{$border->name}}</option>
                                      @endforeach
                                  </select>
                                  <small><a href="{{ route('borders.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Border') }}</a></small> 
                                  @error('border_id') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Route Rank') }}</label>
                               <select wire:model.debounce.300ms="rank" class="form-control" >
                                   <option value="">{{ __('Select Route Rank') }}</option>
                                   <option value="Very Good">{{ __('Very Good') }}</option>
                                   <option value="Good">{{ __('Good') }}</option>
                                   <option value="Ok">Ok</option>
                                   <option value="Bad">{{ __('Bad') }}</option>
                                   <option value="Very Bad">{{ __('Very Bad') }}</option>
                               </select>
                                @error('rank') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">{{ __('Risk Assessment Expiry Date') }}</label>
                            <input type="date" min="1" class="form-control" wire:model.debounce.300ms="expiry_date" placeholder="{{ __('Risk Assessment Expiry Date') }}"/>
                            @error('expiry_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="country">{{ __('Status') }}</label>
                           <select wire:model.debounce.300ms="status" class="form-control" >
                               <option value="">{{ __('Select Status') }}</option>
                               <option value="1">{{ __('Active') }}</option>
                               <option value="0">{{ __('Inactive') }}</option>
                           </select>
                            @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="country">{{ __('Description') }}</label>
                 <textarea wire:model.debounce.300ms="description" placeholder="Enter comments on route" cols="30" rows="5" class="form-control"></textarea>
                    @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

    {{-- Quick add expense to a route (Expenses column "+") --}}
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="routeExpenseAddModal" tabindex="-1" role="dialog" aria-labelledby="routeExpenseAddLabel" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="routeExpenseAddLabel"><i class="fas fa-plus"></i> {{ __('Add Expense') }} @if ($expense_route_name) to {{ $expense_route_name }} @endif <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="storeRouteExpense()">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('Expense') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.defer="route_expense_expense_id" class="form-control" required>
                                        <option value="">{{ __('Select Expense') }}</option>
                                        @foreach ($expenses as $expense)
                                            <option value="{{ $expense->id }}">{{ $expense->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('route_expense_expense_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('Category') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.defer="route_expense_category" class="form-control" required>
                                        <option value="">{{ __('Select Category') }}</option>
                                        <option value="Customer">{{ __('Customer') }}</option>
                                        <option value="Self">{{ __('Self') }}</option>
                                        <option value="Transporter">{{ __('Transporter') }}</option>
                                    </select>
                                    @error('route_expense_category') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>{{ __('Vendor') }}</label>
                                    <select wire:model.defer="route_expense_vendor_id" class="form-control">
                                        <option value="">{{ __('Select Vendor') }}</option>
                                        @foreach ($vendors as $vendor)
                                            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('route_expense_vendor_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Payment Method') }}</label>
                                    <select wire:model.defer="route_expense_payment_method_id" class="form-control">
                                        <option value="">{{ __('Select Payment Method') }}</option>
                                        @foreach ($payment_methods as $payment_method)
                                            <option value="{{ $payment_method->id }}">{{ $payment_method->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('route_expense_payment_method_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Currency') }}</label>
                                    <select wire:model="route_expense_currency_id" class="form-control">
                                        <option value="">{{ __('Select Currency') }}</option>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('route_expense_currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Amount') }}</label>
                                    <input type="number" step="any" min="0" wire:model.defer="route_expense_amount" class="form-control" placeholder="{{ __('Amount') }}">
                                    @error('route_expense_amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        @if ($this->isForeign($route_expense_currency_id))
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Conversion Rate to') }} {{ $baseCurrencyName }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" min="0" wire:model.defer="route_expense_exchange_rate" class="form-control" placeholder="1 {{ optional($currencies->firstWhere('id', $route_expense_currency_id))->name }} = ? {{ $baseCurrencyName }}">
                                    @error('route_expense_exchange_rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="storeRouteExpense"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Quick remove expense(s) from a route (Expenses column "-") --}}
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="routeExpenseRemoveModal" tabindex="-1" role="dialog" aria-labelledby="routeExpenseRemoveLabel" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="routeExpenseRemoveLabel"><i class="fas fa-minus"></i> {{ __('Remove Expense(s)') }} @if ($expense_route_name) from {{ $expense_route_name }} @endif <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="destroyRouteExpenses()">
                    <div class="modal-body">
                        @if ($expenseRoute)
                            <p class="text-muted">{{ __('Tick the expense(s) to remove from this route.') }}</p>
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width:30px"></th>
                                        <th>{{ __('Expense') }}</th>
                                        <th>{{ __('Category') }}</th>
                                        <th>{{ __('Amount') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($expenseRoute->route_expenses as $route_expense)
                                        <tr wire:key="route-expense-remove-{{ $route_expense->id }}">
                                            <td>
                                                @if ($route_expense->source == 'fuel')
                                                    <i class="fa fa-lock text-muted" title="Auto-generated fuel estimate. Clear the route's fuel fields to remove it."></i>
                                                @else
                                                    <input type="checkbox" wire:model.defer="remove_route_expense_ids" value="{{ $route_expense->id }}">
                                                @endif
                                            </td>
                                            <td>{{ $route_expense->expense->name ?? '' }} @if ($route_expense->source == 'fuel') <span class="badge bg-info">{{ __('Auto') }}</span> @endif</td>
                                            <td>{{ $route_expense->category }}</td>
                                            <td>{{ number_format((float) $route_expense->amount, 2) }} {{ $route_expense->currency->name ?? '' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @error('remove_route_expense_ids') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        @endif
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button type="submit" class="btn bg-danger btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="destroyRouteExpenses"><i class="fa fa-trash"></i>{{ __('Remove') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Route points (Route Points column): add / edit / reorder / remove --}}
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="routePointsModal" tabindex="-1" role="dialog" aria-labelledby="routePointsLabel" data-backdrop-color="blue">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="routePointsLabel"><i class="fas fa-map-signs"></i> {{ __('Route Points') }} @if ($point_route_name) - {{ $point_route_name }} @endif <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <div class="modal-body">
                    <p class="text-muted" style="margin-bottom:10px">
                        {{ __('Trucks on active trips using this route raise a') }} <strong>{{ __('Trip Location Alert') }}</strong> (navbar + email to the trip creator) when they get within the alert radius of a point.
                        The trip's own loading and offloading points alert as well.
                    </p>

                    @if ($pointRoute && ($pointRoute->points->count() || $pointRoute->borders->count()))
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th style="width:60px">{{ __('Order') }}</th>
                                    <th>{{ __('Type') }}</th>
                                    <th>{{ __('Point') }}</th>
                                    <th>{{ __('Coordinates') }}</th>
                                    <th>{{ __('Radius') }}</th>
                                    <th style="width:90px"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pointRoute->points as $point)
                                    @php $coords = $point->coordinates(); @endphp
                                    <tr wire:key="route-point-{{ $point->id }}" @if ((int) $point_id === $point->id) style="background:#fff8e1" @endif>
                                        <td style="white-space:nowrap">
                                            @if (!$loop->first)
                                                <a href="#" wire:click.prevent="moveRoutePoint({{ $point->id }}, 'up')" title="{{ __('Move up') }}"><i class="fa fa-arrow-up"></i></a>
                                            @endif
                                            @if (!$loop->last)
                                                <a href="#" wire:click.prevent="moveRoutePoint({{ $point->id }}, 'down')" title="{{ __('Move down') }}"><i class="fa fa-arrow-down"></i></a>
                                            @endif
                                        </td>
                                        <td>{{ $pointTypes[$point->type] ?? $point->type }}</td>
                                        <td>
                                            {{ $point->display_name }}
                                            @if (!$point->notify) <span class="badge bg-secondary">{{ __('No alert') }}</span> @endif
                                        </td>
                                        <td>
                                            @if ($coords)
                                                <a href="https://www.google.com/maps?q={{ $coords[0] }},{{ $coords[1] }}" target="_blank"><i class="fa fa-map-marker"></i> {{ $coords[0] }}, {{ $coords[1] }}</a>
                                            @else
                                                <span class="badge bg-warning">{{ __('No coordinates') }}</span>
                                                @if ($point->type === 'loading')
                                                    <br><small><a href="{{ route('loading_points.index') }}" target="_blank">{{ __('Add them on Loading Points') }}</a></small>
                                                @elseif ($point->type === 'offloading')
                                                    <br><small><a href="{{ route('offloading_points.index') }}" target="_blank">{{ __('Add them on Offloading Points') }}</a></small>
                                                @endif
                                            @endif
                                        </td>
                                        <td>{{ number_format($point->radius_m ?: $defaultRadius[$point->type]) }} m</td>
                                        <td style="white-space:nowrap">
                                            <a href="#" wire:click.prevent="editRoutePoint({{ $point->id }})" class="btn btn-xs btn-primary" title="{{ __('Edit') }}"><i class="fa fa-pencil"></i></a>
                                            <a href="#" wire:click.prevent="deleteRoutePoint({{ $point->id }})"
                                               onclick="confirm('Remove {{ addslashes($point->display_name) }} from this route?') || event.stopImmediatePropagation()"
                                               class="btn btn-xs btn-danger" title="{{ __('Remove') }}"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                                @foreach ($pointRoute->borders as $border)
                                    <tr wire:key="route-point-border-{{ $border->id }}">
                                        <td></td>
                                        <td>{{ __('Border') }}</td>
                                        <td>{{ $border->name }}</td>
                                        <td>
                                            @if ($border->hasCoordinates())
                                                <a href="https://www.google.com/maps?q={{ $border->lat }},{{ $border->long }}" target="_blank"><i class="fa fa-map-marker"></i> {{ $border->lat }}, {{ $border->long }}</a>
                                            @else
                                                <span class="badge bg-warning">{{ __('No coordinates') }}</span>
                                                <br><small><a href="{{ route('borders.index') }}" target="_blank">{{ __('Add them on Borders') }}</a></small>
                                            @endif
                                        </td>
                                        <td>{{ number_format($border->radius_m ?: $defaultRadius['border']) }} m</td>
                                        <td style="white-space:nowrap">
                                            <a href="{{ route('borders.index') }}" target="_blank" class="btn btn-xs btn-primary" title="Edit the border's location / radius"><i class="fa fa-pencil"></i></a>
                                            <a href="#" wire:click.prevent="removeRouteBorder({{ $border->id }})"
                                               onclick="confirm('Remove border {{ addslashes($border->name) }} from this route?') || event.stopImmediatePropagation()"
                                               class="btn btn-xs btn-danger" title="{{ __('Remove from route') }}"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">{{ __('No points on this route yet.') }}</p>
                    @endif

                    <form wire:submit.prevent="saveRoutePoint()">
                        <h5 style="margin-top:15px"><strong>{{ $point_id ? 'Edit Route Point' : 'Add Route Point' }}</strong></h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Type') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model="point_type">
                                        @foreach ($pointTypes as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-8">
                                @if ($point_type === 'loading')
                                    <div class="form-group">
                                        <label>{{ __('Loading Point') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.defer="point_loading_point_id">
                                            <option value="">{{ __('Select Loading Point') }}</option>
                                            @foreach ($pointLoadingPoints as $lp)
                                                <option value="{{ $lp->id }}">{{ $lp->name }}{{ is_numeric($lp->lat) && is_numeric($lp->long) ? '' : ' (no coordinates)' }}</option>
                                            @endforeach
                                        </select>
                                        @error('point_loading_point_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @elseif ($point_type === 'offloading')
                                    <div class="form-group">
                                        <label>{{ __('Offloading Point') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.defer="point_offloading_point_id">
                                            <option value="">{{ __('Select Offloading Point') }}</option>
                                            @foreach ($pointOffloadingPoints as $op)
                                                <option value="{{ $op->id }}">{{ $op->name }}{{ is_numeric($op->lat) && is_numeric($op->long) ? '' : ' (no coordinates)' }}</option>
                                            @endforeach
                                        </select>
                                        @error('point_offloading_point_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @elseif ($point_type === 'border')
                                    <div class="form-group">
                                        <label>{{ __('Border') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.defer="point_border_id">
                                            <option value="">{{ __('Select Border') }}</option>
                                            @foreach ($pointBorders as $pb)
                                                <option value="{{ $pb->id }}">{{ $pb->name }}{{ is_numeric($pb->lat) && is_numeric($pb->long) ? '' : ' (no coordinates)' }}</option>
                                            @endforeach
                                        </select>
                                        @error('point_border_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        <small><a href="{{ route('borders.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Border') }}</a></small>
                                    </div>
                                @elseif ($point_new_location)
                                    {{-- New milestone: saved to Locations so it can be picked on any route --}}
                                    <div class="form-group">
                                        <label>{{ __('New Milestone Location Name') }}<span class="required" style="color: red">*</span></label>
                                        <input type="text" class="form-control" wire:model.defer="point_name" placeholder="{{ __('e.g. Masvingo tollgate, Fuel stop, Weighbridge') }}">
                                        @error('point_name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        <small><a href="#" wire:click.prevent="toggleNewMilestoneLocation"><i class="fa fa-list"></i> {{ __('Pick a saved location instead') }}</a></small>
                                    </div>
                                @else
                                    <div class="form-group">
                                        <label>{{ __('Milestone') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.defer="point_location_id">
                                            <option value="">{{ __('Select Location') }}</option>
                                            @foreach ($pointLocations as $loc)
                                                <option value="{{ $loc->id }}">{{ $loc->name }}{{ is_numeric($loc->lat) && is_numeric($loc->long) ? '' : ' (no coordinates)' }}</option>
                                            @endforeach
                                        </select>
                                        @error('point_location_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        <small>
                                            <a href="#" wire:click.prevent="toggleNewMilestoneLocation"><i class="fa fa-plus-square-o"></i> {{ __('Add a new location') }}</a>
                                            &middot; <a href="{{ route('locations.index') }}" target="_blank">{{ __('Manage Locations') }}</a>
                                        </small>
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if ($point_type === 'border')
                            <small class="text-muted" style="display:block; margin-bottom:8px">
                                Saved on the route's borders (the same list as the Add/Edit Route form). Location and alert radius are set once per border on the
                                <a href="{{ route('borders.index') }}" target="_blank">{{ __('Borders') }}</a> {{ __('page.') }}
                            </small>
                        @elseif ($point_type === 'milestone' && $point_new_location)
                            @include('partials.map-location-fields', ['searchId' => 'autocomplete', 'defaultRadius' => $defaultRadius['milestone']])
                        @else
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Alert radius (m)') }}</label>
                                        <input type="number" min="100" max="50000" step="50" class="form-control" wire:model.defer="radius_m" placeholder="{{ $defaultRadius[$point_type] ?? 1000 }}">
                                        @error('radius_m') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <small class="text-muted" style="display:block; margin-top:28px">{{ __('Coordinates come from the') }} {{ $point_type === 'milestone' ? 'location (edit them on Locations)' : strtolower($pointTypes[$point_type] ?? '') . ' itself' }}. Blank radius = {{ number_format($defaultRadius[$point_type] ?? 1000) }} m.</small>
                                </div>
                            </div>
                        @endif

                        @if ($point_type !== 'border')
                        <div class="form-group" style="margin-top:8px">
                            <label style="font-weight:normal"><input type="checkbox" wire:model.defer="point_notify"> {{ __('Send alerts when a truck reaches this point') }}</label>
                        </div>
                        @endif
                        <div class="btn-group" role="group">
                            @if ($point_id)
                                <button type="button" class="btn btn-gray btn-wide btn-rounded" wire:click="cancelRoutePointEdit"><i class="fa fa-undo"></i>{{ __('Cancel Edit') }}</button>
                            @endif
                            <button type="submit" class="btn bg-success btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="saveRoutePoint"><i class="fa fa-save"></i>{{ $point_id ? 'Update' : 'Add' }}</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Route clearing agents (Clearing Agents column) - pre-filled on trips that pick the route --}}
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="routeClearingAgentsModal" tabindex="-1" role="dialog" aria-labelledby="routeClearingAgentsLabel" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="routeClearingAgentsLabel"><i class="fas fa-building"></i> {{ __('Clearing Agents') }} @if ($agent_route_name) - {{ $agent_route_name }} @endif <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="saveRouteClearingAgents()">
                    <div class="modal-body">
                        <p class="text-muted">Tick the clearing agents used on this route. Agents at this route's borders are listed first.</p>
                        <input type="text" class="form-control mb-10" wire:model.debounce.300ms="agent_search" placeholder="{{ __('Search agents...') }}">
                        <div style="max-height:320px; overflow-y:auto">
                            <table class="table table-sm table-bordered">
                                <tbody>
                                    @forelse ($agentOptions as $agent)
                                        @php $atRouteBorder = $agent->borders->pluck('id')->intersect($agentBorderIds)->isNotEmpty(); @endphp
                                        <tr wire:key="route-agent-option-{{ $agent->id }}">
                                            <td style="width:30px"><input type="checkbox" id="route-agent-{{ $agent->id }}" wire:model.defer="route_clearing_agent_ids" value="{{ $agent->id }}"></td>
                                            <td>
                                                <label for="route-agent-{{ $agent->id }}" style="font-weight:normal; margin:0">{{ $agent->name }}</label>
                                                @if ($atRouteBorder)
                                                    <span class="badge bg-success">{{ __('At route border') }}</span>
                                                @endif
                                                @if ($agent->borders->count())
                                                    <br><small class="text-muted">{{ $agent->borders->pluck('name')->implode(', ') }}</small>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td class="text-muted">{{ __('No clearing agents found.') }} <a href="{{ route('clearing_agents.index') }}" target="_blank">{{ __('Add one') }}</a></td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="saveRouteClearingAgents"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Route truck stops: add / edit / delete (Truck Stops column) --}}
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="routeTruckStopsModal" tabindex="-1" role="dialog" aria-labelledby="routeTruckStopsLabel" data-backdrop-color="blue">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="routeTruckStopsLabel"><i class="fas fa-stop"></i> {{ __('Truck Stops') }} @if ($stop_route_name) - {{ $stop_route_name }} @endif <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <div class="modal-body">
                    @if ($stopRouteStops->count())
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Rating') }}</th>
                                    <th>{{ __('Expires') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th style="width:90px"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($stopRouteStops as $stop)
                                    <tr wire:key="route-truck-stop-{{ $stop->id }}" @if ((int) $stop_id === $stop->id) style="background:#fff8e1" @endif>
                                        <td>{{ $stop->name }}@if ($stop->description)<br><small class="text-muted">{{ $stop->description }}</small>@endif</td>
                                        <td>{{ $stop->rating }}</td>
                                        <td>
                                            @if ($stop->expiry_date)
                                                <span class="badge bg-{{ \Carbon\Carbon::parse($stop->expiry_date)->isPast() ? 'danger' : 'success' }}">{{ $stop->expiry_date }}</span>
                                            @endif
                                        </td>
                                        <td><span class="badge bg-{{ $stop->status == 1 ? 'success' : 'danger' }}">{{ $stop->status == 1 ? 'Active' : 'Inactive' }}</span></td>
                                        <td style="white-space:nowrap">
                                            <a href="#" wire:click.prevent="editTruckStop({{ $stop->id }})" class="btn btn-xs btn-primary" title="{{ __('Edit') }}"><i class="fa fa-pencil"></i></a>
                                            <a href="#" wire:click.prevent="deleteTruckStop({{ $stop->id }})"
                                               onclick="confirm('Delete truck stop {{ addslashes($stop->name) }}?') || event.stopImmediatePropagation()"
                                               class="btn btn-xs btn-danger" title="{{ __('Delete') }}"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">{{ __('No truck stops on this route yet.') }}</p>
                    @endif

                    <form wire:submit.prevent="saveTruckStop()">
                        <h5 style="margin-top:15px"><strong>{{ $stop_id ? 'Edit Truck Stop' : 'Add Truck Stop' }}</strong></h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" class="form-control" wire:model.defer="stop_name" placeholder="{{ __('Truck stop name') }}">
                                    @error('stop_name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __('Rating') }}</label>
                                    <select class="form-control" wire:model.defer="stop_rating">
                                        <option value="">{{ __('Select Rating') }}</option>
                                        @foreach ($stopRatings as $rating)
                                            <option value="{{ $rating }}">{{ $rating }}</option>
                                        @endforeach
                                    </select>
                                    @error('stop_rating') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __('Expiry Date') }}</label>
                                    <input type="date" class="form-control" wire:model.defer="stop_expiry_date">
                                    @error('stop_expiry_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Status') }}</label>
                                    <select class="form-control" wire:model.defer="stop_status">
                                        <option value="1">{{ __('Active') }}</option>
                                        <option value="0">{{ __('Inactive') }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>{{ __('Description') }}</label>
                            <textarea class="form-control" wire:model.defer="stop_description" rows="2"></textarea>
                            @error('stop_description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                        <div class="btn-group" role="group">
                            @if ($stop_id)
                                <button type="button" class="btn btn-gray btn-wide btn-rounded" wire:click="cancelTruckStopEdit"><i class="fa fa-undo"></i>{{ __('Cancel Edit') }}</button>
                            @endif
                            <button type="submit" class="btn bg-success btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="saveTruckStop"><i class="fa fa-save"></i>{{ $stop_id ? 'Update' : 'Add' }}</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>

    @push('custom-scripts')
        <script type="text/javascript">
            window.addEventListener('show-routeTruckStopsModal', () => $('#routeTruckStopsModal').modal('show'));
            window.addEventListener('show-routeClearingAgentsModal', () => $('#routeClearingAgentsModal').modal('show'));
            window.addEventListener('hide-routeClearingAgentsModal', () => $('#routeClearingAgentsModal').modal('hide'));
            window.addEventListener('show-routeExpenseAddModal', () => $('#routeExpenseAddModal').modal('show'));
            window.addEventListener('hide-routeExpenseAddModal', () => $('#routeExpenseAddModal').modal('hide'));
            window.addEventListener('show-routeExpenseRemoveModal', () => $('#routeExpenseRemoveModal').modal('show'));
            window.addEventListener('hide-routeExpenseRemoveModal', () => $('#routeExpenseRemoveModal').modal('hide'));
            window.addEventListener('show-routePointsModal', () => $('#routePointsModal').modal('show'));
        </script>
        {{-- Milestone location search in the Route Points window --}}
        @include('partials.google-places-autocomplete')
    @endpush

</div>

