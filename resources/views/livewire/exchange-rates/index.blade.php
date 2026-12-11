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
                                <a href="#" wire:click.prevent="openAdd" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Exchange Rate') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                            <table id="exchange_ratesTable" class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead >
                                      <th class="th-sm">{{ __('UpdatedBy') }}
                                    </th>
                                    <th class="th-sm">{{ __('Frequency') }}
                                    </th>
                                    <th class="th-sm">{{ __('Expires') }}
                                    </th>
                                    <th class="th-sm">{{ __('Currency') }}
                                    </th>
                                    <th class="th-sm">{{ __('Exchange Rate') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Actions') }}
                                    </th>
                                  </tr>
                                </thead>
                                <tbody>
                                    @foreach ($exchange_rates as $exchange_rate)
                                  <tr wire:key="{{ '493fb3-38-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($exchange_rate->id ?? '') }}">
                                    <td>{{$exchange_rate->user ? $exchange_rate->user->name : ""}} {{$exchange_rate->user ? $exchange_rate->user->surname : ""}}</td>
                                    <td>{{ \App\Models\ExchangeRate::FREQUENCIES[$exchange_rate->frequency] ?? ucfirst($exchange_rate->frequency) }}</td>
                                    <td>
                                        @if ($exchange_rate->hasNoExpiry())
                                            <span class="label label-success">{{ __('No expiry') }}</span>
                                        @else
                                            @php
                                                $expiry_date = Carbon\Carbon::parse($exchange_rate->expiry);
                                                $now = Carbon\Carbon::now();
                                            @endphp
                                            <span class="label label-{{ $now->lt($expiry_date) ? 'success' : 'danger' }}">
                                                {{ $expiry_date->format('Y-m-d') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{$exchange_rate->currency ? $exchange_rate->currency->name : ""}} ({{$exchange_rate->currency ? $exchange_rate->currency->symbol : ""}})</td>
                                    <td>{{$exchange_rate->exchange_rate}}</td>
                                    <td><span class="badge bg-{{$exchange_rate->status == 1 ? "success" : "danger"}}">{{$exchange_rate->status == 1 ? "Active" : "Inactive"}}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#" wire:click="edit({{$exchange_rate->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#exchange_rateDeleteModal{{$exchange_rate->id}}"><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('exchange_rates.delete')
                    
                                </td>
                                </tr>
                                  @endforeach
                                </tbody>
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="exchange_rateModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="exchange_rate">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-plus"></i> {{ __('Add Exchange Rate(s)') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="title">{{ __('Trading Currencies') }}<span class="required" style="color: red">*</span></label>
                                <select class="form-control" wire:model.debounce.300ms="selectedCurrency" required>
                                    <option value="">{{ __('Select Currency') }}</option>
                                @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                @endforeach
                                </select>

                                @error('selectedCurrency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                @if ($existing_rate_id)
                                    <small class="help-block" style="color:#a94442">
                                        <i class="fa fa-info-circle"></i> {{ $selected_currency?->name ?? 'This currency' }} already has an exchange rate.
                                        <a href="#" wire:click.prevent="editExisting">{{ __('Update the existing record') }}</a> {{ __('instead.') }}
                                    </small>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="file">{{ __('Exchange Rate') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control"  wire:model.debounce.300ms="rate" placeholder="{{ __('Enter Current Exchange Rate') }}" required/>
                                <small style="color: green">{{$selected_currency ? " 1 ".$selected_currency->name." is how much in" : ""}} {{Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->name." ?" : ""}}</small>
                                @error('rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <small style="display:block; margin-top:6px; color:#1f4e79; font-weight:600;"><i class="fa fa-clock-o"></i> {{ __('Frequency:') }} {{ \App\Models\ExchangeRate::FREQUENCIES[$frequency] ?? ucfirst($frequency) }} (from Business Settings); the expiry date is set from it.</small>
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="exchange_rateEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="exchange_rate">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-edit"></i> {{ __('Edit Exchange Rate') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">{{ __('Trading Currencies') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="selectedCurrency" required>
                                        <option value="">{{ __('Select Currency') }}</option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                    @endforeach
                                    </select>
                                
                                    @error('selectedCurrency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="file">{{ __('Exchange Rate') }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" class="form-control"  wire:model.debounce.300ms="rate" placeholder="{{ __('Enter Current Exchange Rate') }}" required/>
                                    <small style="color: green">{{$selected_currency ? " 1 ".$selected_currency->name." is how much in" : ""}} {{Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->name." ?" : ""}}</small>
                                    @error('rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>   
                        <div class="form-group">
                            <label for="title">{{ __('Status') }}<span class="required" style="color: red">*</span></label>
                            <select class="form-control" wire:model.debounce.300ms="status" required>
                                <option value="">{{ __('Select Status') }}</option>
                                <option value="1">{{ __('Active') }}</option>
                                <option value="0">{{ __('Inactive') }}</option>
                            </select>
                            @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                        <small style="display:block; margin-top:6px; color:#1f4e79; font-weight:600;"><i class="fa fa-clock-o"></i> {{ __('Saving applies the current Business Settings frequency (') }}{{ \App\Models\ExchangeRate::FREQUENCIES[$frequency] ?? ucfirst($frequency) }}){{ $frequency === 'standing' ? '; the rate will not expire.' : ' and restarts the expiry date from today.' }}</small>
                    </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Update') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>



</div>

