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
                                <a href="" data-toggle="modal" data-target="#tax_bracketModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Tax Bracket') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search tax_brackets...') }}">
                                </div>
                            </div>
                            <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Frequency') }}
                                    </th>
                                    <th class="th-sm">{{ __('Currency') }}
                                    </th>
                                    <th class="th-sm">{{ __('Lower Band') }}
                                    </th>
                                    <th class="th-sm">{{ __('Upper Band') }}
                                    </th>
                                    <th class="th-sm">{{ __('Percentage') }}
                                    </th>
                                    <th class="th-sm">{{ __('Rate') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($tax_brackets))
                                <tbody>
                                    @forelse ($tax_brackets as $tax_bracket)
                                  <tr wire:key="{{ '67db2e-44-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($tax_bracket->id ?? '') }}">
                                    <td>{{ucfirst($tax_bracket->frequency)}}</td>
                                    <td>{{ucfirst($tax_bracket->currency ? $tax_bracket->currency->name : "")}}</td>
                                    <td>
                                        @if ($tax_bracket->lower_band)
                                        {{number_format($tax_bracket->lower_band,2)}}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($tax_bracket->upper_band)
                                        {{number_format($tax_bracket->upper_band,2)}}
                                        @endif
                                    </td>
                                    <td>{{$tax_bracket->percentage ? $tax_bracket->percentage."%" : ""}}</td>
                                    <td>
                                        @if ($tax_bracket->rate)
                                            {{number_format($tax_bracket->rate,2)}}        
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                @if (Auth::user()->is_admin())
                                                <li><a href="#"  wire:click="edit({{$tax_bracket->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#tax_bracketDeleteModal{{ $tax_bracket->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                @endif
                                               
                                            </ul>
                                        </div>
                                        @include('tax_brackets.delete')
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="6">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Tax Table Found ....') }}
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
                                    @if (isset($tax_brackets))
                                        {{ $tax_brackets->links() }} 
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="tax_bracketModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Tax Bracket') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Frequency') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="frequency" class="form-control" required>
                                        <option value="">{{ __('Select Option') }}</option>
                                        <option value="daily">{{ __('Daily') }}</option>
                                        <option value="weekly">{{ __('Weekly') }}</option>
                                        <option value="fortnightly">{{ __('Fortnightly') }}</option>
                                        <option value="yearly">{{ __('Yearly') }}</option>
                                </select>
                                @error('frequency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Currencies') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="currency_id" class="form-control" required>
                                        <option value="">{{ __('Select Currency') }}</option>
                                        @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>                                      
                                        @endforeach
                                </select>
                                @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Lower Band') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="lower_band" placeholder="{{ __('Enter Salary Lower Band') }}"/>
                                @error('lower_band') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Upper Band') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="upper_band" placeholder="{{ __('Enter Salary Upper Band') }}"/>
                                @error('upper_band') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Percentage') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="percentage" placeholder="{{ __('Enter Percentage') }}"/>
                                @error('percentage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Rate') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="rate" placeholder="{{ __('Enter Rate') }}"/>
                                @error('rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="tax_bracketEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Tax Bracket') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Frequency') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="frequency" class="form-control" required>
                                        <option value="">{{ __('Select Option') }}</option>
                                        <option value="daily">{{ __('Daily') }}</option>
                                        <option value="weekly">{{ __('Weekly') }}</option>
                                        <option value="fortnightly">{{ __('Fortnightly') }}</option>
                                        <option value="yearly">{{ __('Yearly') }}</option>
                                </select>
                                @error('frequency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Currencies') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="currency_id" class="form-control" required>
                                        <option value="">{{ __('Select Currency') }}</option>
                                        @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>                                      
                                        @endforeach
                                </select>
                                @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Lower Band') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="lower_band" placeholder="{{ __('Enter Salary Lower Band') }}"/>
                                @error('lower_band') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Upper Band') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="upper_band" placeholder="{{ __('Enter Salary Upper Band') }}"/>
                                @error('upper_band') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Percentage') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="percentage" placeholder="{{ __('Enter Percentage') }}"/>
                                @error('percentage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Rate') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="rate" placeholder="{{ __('Enter Rate') }}"/>
                                @error('rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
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

