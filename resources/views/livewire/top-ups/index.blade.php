<div>
    <section class="section">
        <x-loading/>
        <div class="top_up-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div>
                                @include('includes.messages')
                            </div>
                       
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                            @include('partials.auth-status-filter', ['class' => 'col-md-3', 'style' => 'float: right; margin-bottom: 15px'])
                            <table id="ordersTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('TopUp#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Station') }}
                                    </th>
                                    <th class="th-sm">{{ __('Date') }}
                                    </th>
                                    <th class="th-sm">{{ __('Fuel Type') }}
                                    </th>
                                     <th class="th-sm">{{ __('Ccy') }}
                                    </th>
                                    <th class="th-sm">{{ __('Acc Amt') }}
                                    </th>
                                    <th class="th-sm">{{ __('Qty') }}
                                    </th>
                                    <th class="th-sm">{{ __('Rate') }}
                                    </th>
                                    <th class="th-sm">{{ __('Amount') }}
                                    </th>
                                    <th class="th-sm">Auth
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if ($top_ups->count()>0)
                                <tbody>
                                    @foreach ($top_ups as $top_up)
                                  <tr wire:key="{{ '9dc832-45-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($top_up->id ?? '') }}">
                                    <td>
                                        {{$top_up->order_number}} 
                                        <br>
                                        <small>
                                            <strong>{{ __('CreatedBy:') }} {{$top_up->user?->name}} {{$top_up->user?->surname}}</strong> <br>
                                            <strong>{{ __('CreatedOn:') }} {{$top_up->created_at}}</strong>
                                        </small>
                                    </td>
                                    <td><a href="{{ route('containers.show',$top_up->container?->id) }}" target="_blank" rel="noopener noreferrer" style="color: blue">{{$top_up->container ? $top_up->container->name : ""}}</a></td>
                                    <td>{{$top_up->date}}</td>
                                    <td>{{$top_up->fuel_type}}</td>
                                    <td>{{$top_up->currency ? $top_up->currency->name : ""}}</td>
                                    <td>
                                        @if ($top_up->account_amount)
                                             {{$top_up->currency ? $top_up->currency->symbol : ""}}{{number_format($top_up->account_amount,2)}}
                                        @endif
                                    </td>
                                    <td>{{$top_up->quantity ? $top_up->quantity."l" : ""}}</td>
                                    <td>
                                        @if ($top_up->rate)
                                             {{$top_up->currency ? $top_up->currency->symbol : ""}}{{number_format($top_up->rate,2)}}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($top_up->amount)
                                            {{$top_up->currency ? $top_up->currency->symbol : ""}}{{number_format($top_up->amount,2)}}        
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{($top_up->authorization == 'approved') ? 'success' : (($top_up->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($top_up->authorization == 'approved') ? 'approved' : (($top_up->authorization == 'rejected') ? 'rejected' : 'pending') }}</span>
                                        @if($top_up->authorized_by_id)
                                            <br>
                                            @php $authorizer = App\Models\User::find($top_up->authorized_by_id); @endphp
                                            <small class="auth-meta"><strong>{{ __('Auth By:') }}</strong> {{ optional($authorizer)->name }} {{ optional($authorizer)->surname }}</small>
                                        @endif
                                        @if($top_up->authorization_date)
                                            <br>
                                            <small class="auth-meta"><strong>{{ __('Date:') }}</strong> {{ $top_up->authorization_date }}</small>
                                        @endif
                                        @if($top_up->reason)
                                            <br>
                                            <small class="auth-meta"><strong>{{ __('Comments:') }}</strong> {{ $top_up->reason }}</small>
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{route('top_ups.show',$top_up->id)}}"  ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                @if (!in_array($top_up->authorization, ['approved', 'rejected']))
                                                    <li>
                                                        <a href="#" wire:click.prevent="delete({{$top_up->id}})">
                                                            <i class="fa fa-trash color-danger"></i>{{ __('Delete') }}
                                                        </a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                      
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
        <!-- /.top_up-fluid -->
    </section>

    <div  wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                <center> <strong>{{ __('Are you sure you want to delete this TopUp') }} {{$selected_top_up?->order_number}} Record?</strong> </center> 
                </div>
                <form wire:submit.prevent="destroy()" >
                <div class="modal-footer no-border">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-black btn-wide btn-rounded" ><i class="fa fa-trash"></i>{{ __('Delete') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="top_upEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-gas-pump"></i> {{ __('Edit Fuel Supplier') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                    <div class="form-group">
                        <label for="container_id">{{ __('Fuel Supplier') }}</label>
                       <select wire:model.debounce.300ms="container_id" class="form-control" required disabled>
                           <option value="">{{ __('Select Supplier') }}</option>
                           @include('containers._station_options')
                       </select>
@include('containers._station_vendor_note')
                        @error('container_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="name"> {{ __('Date') }}</label>
                        <input type="date"  class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter TopUp date') }}" required >
                        @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="fuel_type">{{ __('Fuel Type') }}</label>
                       <select wire:model.debounce.300ms="fuel_type" class="form-control" required>
                           <option value="">{{ __('Select Fuel Type') }}</option>
                            <option value="Petrol">{{ __('Petrol') }}</option>
                            <option value="Diesel">{{ __('Diesel') }}</option>
                       </select>
                        @error('fuel_type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="quantity">{{ __('Quantity') }}</label>
                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Quantity') }}" required>
                        @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="rate">{{ __('Rate') }}</label>
                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="rate" placeholder="{{ __('Enter Rate') }}" required>
                        @error('rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="currency_id">{{ __('Currency') }}</label>
                       <select wire:model.debounce.300ms="currency_id" class="form-control" required>
                           <option value="">{{ __('Select Currency') }}</option>
                           @foreach ($currencies as $currency)
                            <option value="{{$currency->id}}">{{$currency->name}}</option>
                           @endforeach
                       </select>
                        @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="amount">{{ __('Amount') }}</label>
                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="amount" disabled required>
                        @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="balance">{{ __('Balance') }}</label>
                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="balance" disabled required>
                        @error('balance') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

