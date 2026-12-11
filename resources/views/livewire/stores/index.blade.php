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
                                {{-- Stores are pull-only when Sage is active — hide create. --}}
                                @unless ($this->sageEnabled)
                                <a href="" data-toggle="modal" data-target="#storeModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Store') }}</a>
                                @endunless
                                @if ($this->sageEnabled)
                                <button wire:click="pullFromSage" wire:loading.attr="disabled" class="btn btn-default border-primary btn-rounded"><i class="fa fa-cloud-download"></i>{{ __('Pull from Sage') }}</button>
                                @endif
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search stores...') }}">
                                </div>
                            </div>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('Country') }}
                                    </th>
                                    <th class="th-sm">{{ __('City') }}
                                    </th>
                                    <th class="th-sm">{{ __('Suburb') }}
                                    </th>
                                    <th class="th-sm">{{ __('Street Address') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($stores))
                                <tbody>
                                    @forelse ($stores as $store)
                                  <tr wire:key="{{ 'd73abb-50-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($store->id ?? '') }}">
                                    <td>{{$store->name}}
                                        @if ($this->sageEnabled)
                                            @php $sm = $store->sageMapping; $ss = optional($sm)->sync_status; @endphp
                                            <br>
                                            <small class="badge bg-{{ $sm ? ($ss === 'synced' ? 'success' : ($ss === 'failed' ? 'danger' : ($ss === 'requires_attention' ? 'warning' : 'secondary'))) : 'secondary' }}"
                                                   title="{{ optional($sm)->last_error ?? '' }}">{{ __('Sage:') }} {{ $sm ? ucwords(str_replace('_',' ', $ss)) : 'Not synced' }}</small>
                                            @if ($ss === 'synced')
                                                <a href="#" wire:click.prevent="syncStoreToSage({{ $store->id }})" wire:loading.attr="disabled" title="{{ __('Re-sync to Sage') }}"><i class="fa fa-refresh"></i></a>
                                            @elseif (in_array($ss, ['failed','requires_attention']))
                                                <a href="#" wire:click.prevent="syncStoreToSage({{ $store->id }})" wire:loading.attr="disabled" style="color:#d9534f" title="{{ __('Retry Sage sync') }}"><i class="fa fa-refresh"></i> {{ __('Retry') }}</a>
                                            @else
                                                <a href="#" wire:click.prevent="syncStoreToSage({{ $store->id }})" wire:loading.attr="disabled" title="{{ __('Sync to Sage') }}"><i class="fa fa-cloud-upload"></i> {{ __('Sync') }}</a>
                                            @endif
                                        @endif
                                    </td>
                                    <td>{{$store->country}}</td>
                                    <td>{{$store->city}}</td>
                                    <td>{{$store->suburb}}</td>
                                    <td>{{$store->street_address}}</td>
                                    <td><span class="badge bg-{{$store->status == 1 ? "success" : "danger"}}">{{$store->status == 1 ? "Active" : "Inactive"}}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{route('stores.show',$store->id)}}"  ><i class="fas fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                {{-- Edit/Delete hidden while Sage is active (stores are pull-only). --}}
                                                @unless ($this->sageEnabled)
                                                <li><a href="#"  wire:click="edit({{$store->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#storeDeleteModal{{ $store->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                @endunless
                                            </ul>
                                        </div>
                                        @include('stores.delete')
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="7">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Stores Found ....') }}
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
                                    @if (isset($stores))
                                        {{ $stores->links() }} 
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="storeModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Store') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required>
                        @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Country') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="country" placeholder="{{ __('Enter Country') }}" >
                                @error('country') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('City') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="city" placeholder="{{ __('Enter City') }}" >
                                @error('city') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Suburb') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="suburb" placeholder="{{ __('Enter Suburb') }}" >
                                @error('suburb') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>     
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Street Address') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="street_address" placeholder="{{ __('Enter Street Address') }}">
                                @error('street_address') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="storeEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Store') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required>
                        @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Country') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="country" placeholder="{{ __('Enter Country') }}" >
                                @error('country') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('City') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="city" placeholder="{{ __('Enter City') }}" >
                                @error('city') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Suburb') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="suburb" placeholder="{{ __('Enter Suburb') }}" >
                                @error('suburb') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>     
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Street Address') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="street_address" placeholder="{{ __('Enter Street Address') }}">
                                @error('street_address') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Status') }}</label>
                                <select class="form-control" wire:model.debounce.300ms="status">
                                    <option value="">{{ __('Select Option') }}</option>
                                    <option value="1">{{ __('Active') }}</option>
                                    <option value="0">{{ __('Inactive') }}</option>
                                </select>
                                @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

