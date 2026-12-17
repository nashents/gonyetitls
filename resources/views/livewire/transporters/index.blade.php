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
                                {{-- Master data is pull-only when Sage is active — hide create/import. --}}
                                @unless ($this->sageEnabled)
                                <a href="" data-toggle="modal" data-target="#transporterModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Transporter') }}</a>
                                <a href="" data-toggle="modal" data-target="#transportersImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                @endunless
                                <a href="#" wire:click="exportTransportersExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click="exportTransportersCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click="exportTransportersPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                @if ($this->sageEnabled)
                                <button wire:click="pullFromSage" wire:loading.attr="disabled" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-cloud-download"></i>{{ __('Pull from Sage') }}</button>
                                @endif
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                             <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search transporters...') }}">
                                </div>

                            </div>
                            <div class="col-md-2" style="float: right">
                                <div class="form-group">
                                    <select wire:model="fleetTypeFilter" class="form-control">
                                        <option value="">{{ __('All Fleet Types') }}</option>
                                        @foreach (\App\Models\Transporter::FLEET_TYPES as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @include('partials.auth-status-filter', ['class' => 'col-md-3', 'style' => 'float: right; margin-bottom: 15px'])
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Transporter#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('Contacts') }}
                                    </th>
                                    <th class="th-sm">{{ __('Address') }}
                                    </th>
                                    <th class="th-sm">{{ __('Fleet') }}
                                    </th>
                                    <th class="th-sm">Auth
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($transporters))
                                <tbody>
                                    @forelse ($transporters as $transporter)
                                  <tr wire:key="{{ 'f792c2-59-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($transporter->id ?? '') }}">
                                    <td>
                                        {{$transporter->transporter_number}}
                                          @if ($transporter->custom_ref)
                                          <br>
                                            <small><strong>{{ __('Custom Ref:') }}</strong> {{$transporter->custom_ref}}</small>
                                        @endif
                                    </td>
                                    <td>{{ucfirst($transporter->name)}}
                                        @if ($transporter->default)
                                        <span class="badge bg-primary">{{ __('Default') }}</span>
                                        @elseif ($transporter->fleet_type === \App\Models\Transporter::FLEET_MANAGED)
                                        <span class="badge bg-info" title="{{ __('Managed: assets appear in bookings, inspections, workshop and stores, and count toward the fleet plan') }}">{{ __('Managed') }}</span>
                                        @else
                                        <span class="badge bg-secondary" title="{{ __('Once-off: assets are used on trips only') }}">{{ __('Once-off') }}</span>
                                        @endif
                                        @if ($this->sageEnabled)
                                            @php $sm = $transporter->sageMapping; $ss = optional($sm)->sync_status; @endphp
                                            <br>
                                            <small class="badge bg-{{ $sm ? ($ss === 'synced' ? 'success' : ($ss === 'failed' ? 'danger' : ($ss === 'requires_attention' ? 'warning' : 'secondary'))) : 'secondary' }}"
                                                   title="{{ optional($sm)->last_error ?? '' }}">{{ __('Sage:') }} {{ $sm ? ucwords(str_replace('_',' ', $ss)) : 'Not synced' }}</small>
                                        @endif
                                        <br>
                                        @if ($transporter->customer_id)
                                            <a href="{{route('customers.show',$transporter->customer_id)}}"><small>{{ $transporter->customer ? $transporter->customer->name : 'Customer #'.$transporter->customer_id }}</small></a>
                                            <span class="badge bg-success"><i class="fa fa-check"></i> {{ __('Linked') }}</span>
                                        @else
                                            <a href="#" wire:click.prevent="syncToCustomer({{$transporter->id}})" class="badge bg-warning" title="{{ __('Click to link this transporter to a customer of the same name') }}"><i class="fa fa-refresh"></i> {{ __('Not Linked') }}</a>
                                        @endif
                                        <br>
                                        @if ($transporter->vendor_id)
                                            <small>{{ __('Vendor:') }} {{ $transporter->vendor ? $transporter->vendor->name : 'Vendor #'.$transporter->vendor_id }}</small>
                                            <span class="badge bg-success"><i class="fa fa-check"></i> {{ __('Linked') }}</span>
                                        @else
                                            <a href="#" wire:click.prevent="syncToVendor({{$transporter->id}})" class="badge bg-warning" title="{{ __('Click to link this transporter to a vendor of the same name (one is created if none exists)') }}"><i class="fa fa-refresh"></i> {{ __('Vendor Not Linked') }}</a>
                                        @endif
                                    </td>
                                    <td style="white-space:nowrap;line-height:1.7;">
                                        @if ($transporter->email)
                                            <div title="Email"><i class="fa fa-envelope fa-fw" style="color:#5bc0de;"></i> {{$transporter->email}}</div>
                                        @endif
                                        @if ($transporter->phonenumber)
                                            <div title="{{ __('Mobile Number') }}"><i class="fa fa-mobile-alt fa-fw" style="color:#5cb85c;"></i> {{$transporter->phonenumber}}</div>
                                        @endif
                                        @if ($transporter->worknumber)
                                            <div title="{{ __('Landline') }}"><i class="fa fa-phone fa-fw" style="color:#f0ad4e;"></i> {{$transporter->worknumber}}</div>
                                        @endif
                                    </td>
                                    <td>
                                      
                                        @if ($transporter->street_address)
                                        {{$transporter->street_address}}
                                        @endif
                                        @if ($transporter->suburb)
                                        {{$transporter->suburb}}, 
                                        @endif
                                        @if ($transporter->city)
                                        {{$transporter->city}},
                                        @endif
                                        @if ($transporter->country)
                                        {{$transporter->country}},
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-default" title="{{ __('Drivers') }}"><i class="fa fa-user"></i> {{ __('Drivers:') }} {{$transporter->drivers_count}}</span>
                                        <span class="badge bg-default" title="{{ __('Horses') }}"><i class="fa fa-truck"></i> {{ __('Horses:') }} {{$transporter->horses_count}}</span>
                                        <span class="badge bg-default" title="{{ __('Trailers') }}"><i class="fa fa-cube"></i> {{ __('Trailers:') }} {{$transporter->trailers_count}}</span>
                                        <span class="badge bg-default" title="{{ __('Vehicles') }}"><i class="fa fa-car"></i> {{ __('Vehicles:') }} {{$transporter->vehicles_count}}</span>
                                    </td>
                                    <td><span class="badge bg-{{($transporter->authorization == 'approved') ? 'success' : (($transporter->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($transporter->authorization == 'approved') ? 'approved' : (($transporter->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                    <td><span class="badge bg-{{$transporter->status == 1 ? "success" : "danger"}}">{{$transporter->status == 1 ? "Active" : "Inactive"}}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{ route('transporters.show', $transporter->id) }}"  ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                @unless ($this->sageEnabled)
                                                <li><a href="#" wire:click="edit({{$transporter->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" wire:click="archive({{$transporter->id}})" ><i class="fa fa-archive color-primary"></i> {{ __('Archive') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#transporterDeleteModal{{ $transporter->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                @endunless
                                                @if (! $transporter->customer_id)
                                                <li><a href="#" wire:click="syncToCustomer({{$transporter->id}})" ><i class="fa fa-refresh color-warning"></i> {{ __('Link to Customer') }}</a></li>
                                                @endif
                                                @if (! $transporter->vendor_id)
                                                <li><a href="#" wire:click="syncToVendor({{$transporter->id}})" ><i class="fa fa-refresh color-warning"></i> {{ __('Link to Vendor') }}</a></li>
                                                @endif
                                                @if (Auth::user()->is_admin() && ! $transporter->default)
                                                <li><a href="#" wire:click.prevent="setDefault({{$transporter->id}})"
                                                    onclick="confirm('Make {{ addslashes($transporter->name) }} the default transporter (own fleet)? The current default loses the badge.') || event.stopImmediatePropagation()"><i class="fa fa-star color-primary"></i> {{ __('Set as Default') }}</a></li>
                                                @endif
                                            </ul>
                                        </div>
                                        @include('transporters.delete')
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="8">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Transporters Found ....') }}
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
                                        @if (isset($transporters))
                                            {{ $transporters->links() }} 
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="transportersImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Transporters') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form action="{{route('transporters.import')}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Upload Transporter(s) Excel File') }}</label>
                        @include('includes.import-template-link', ['template' => 'Transporters Import File.xlsx'])
                        <input type="file" class="form-control" name="file" placeholder="{{ __('Upload Transporter File') }}" >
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="transporterModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog  mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-plus"></i> {{ __('Add Transporter') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required />
                                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Custom Ref') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="custom_ref" placeholder="{{ __('Enter Custom Reference #') }}"/>
                                @error('custom_ref') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="customer_id">{{ __('Link Transporter to a Customer') }}
                                    <a href="#" wire:click.prevent="refreshCustomers" title="{{ __('Refresh customer list') }}"><i class="fa fa-refresh"></i></a>
                                </label>
                                <select wire:model.debounce.300ms="customer_id" class="form-control">
                                    <option value="">{{ __('Select Customer') }}</option>
                                    @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">The Sage customer this transporter's job cards/invoices post to.</small>
                                @error('customer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="vendor_id">{{ __('Link Transporter to a Vendor') }}
                                    <a href="#" wire:click.prevent="refreshVendors" title="{{ __('Refresh vendor list') }}"><i class="fa fa-refresh"></i></a>
                                </label>
                                <select wire:model.defer="vendor_id" class="form-control">
                                    <option value="">{{ __('Select Vendor') }}</option>
                                    @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">{{ __('The vendor this transporter is paid as. Its bills and payments also carry this vendor, so they show on the vendor statement and in aged payables.') }}</small>
                                @error('vendor_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" wire:model.debounce.300ms="email" placeholder="{{ __('Enter Email') }}" />
                                @error('email') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="phonenumber">{{ __('Mobile Number') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="phonenumber" placeholder="{{ __('Enter Phonenumber') }}" />
                                @error('phonenumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="worknumber">{{ __('Landline') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="worknumber" placeholder="{{ __('Enter Landline') }}" />
                                @error('worknumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <h5 class="underline mt-30">{{ __('Contacts Details') }}</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="contact_name.0" placeholder="{{ __('Enter Name') }}"  />
                                @error('contact_name.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Surname') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="contact_surname.0" placeholder="{{ __('Enter Surname') }}"  />
                                @error('contact_surname.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" wire:model.debounce.300ms="contact_email.0" placeholder="{{ __('Enter Email') }}" />
                                @error('contact_email.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="phonenumber">{{ __('Phonenumber') }}</label>
                                <input type="number" class="form-control" wire:model.debounce.300ms="contact_phonenumber.0" placeholder="{{ __('Enter Mobile Number') }}"  />
                                @error('contact_phonenumber.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="department">{{ __('Department') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="department.0" placeholder="{{ __('Enter Department') }}"  />
                                @error('department.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @foreach ($contacts_inputs as $key => $value)
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="contact_name.{{ $value }}" placeholder="{{ __('Enter Name') }}" />
                                @error('contact_name.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Surname') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="contact_surname.{{ $value }}" placeholder="{{ __('Enter Surname') }}" />
                                @error('contact_surname.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" wire:model.debounce.300ms="contact_email.{{ $value }}" placeholder="{{ __('Enter Email') }}" />
                                @error('contact_email.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="phonenumber">{{ __('Phonenumber') }}</label>
                                <input type="number" class="form-control" wire:model.debounce.300ms="contact_phonenumber.{{ $value }}" placeholder="{{ __('Enter Mobile#') }}"  />
                                @error('contact_phonenumber.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="department">{{ __('Department') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="department.{{ $value }}" placeholder="{{ __('Enter Dpt') }}"  />
                                @error('department.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <label for=""></label>
                                <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="contactsRemove({{$key}})"> <i class="fa fa-times"></i></button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="contactsAdd({{$o}})"> <i class="fa fa-plus"></i> {{ __('Contact') }}</button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Country') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="country" placeholder="{{ __('Enter Country') }}"  />
                                @error('country') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="city">{{ __('City') }}</label>
                                <input type="text" class="form-control"  wire:model.debounce.300ms="city" placeholder="{{ __('Enter City') }}"  />
                                @error('city') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Suburb') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="suburb" placeholder="{{ __('Enter Suburb') }}"  />
                                @error('suburb') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="street_address">{{ __('Street Address') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="street_address" placeholder="{{ __('Enter Street Address') }}" />
                                @error('street_address') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-10">
                        <input type="checkbox" wire:model.debounce.300ms="default" class="line-style" />
                        <label for="default" class="radio-label">{{ __('Default Transporter') }}</label>
                        <small class="d-block text-muted">{{ __('Cannot be changed back once saved as default.') }}</small>
                        @error('default') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                    @include('livewire.transporters._fleet_type')

                    <br>

                    <div style="height: 400px; overflow: auto">
                        <div class="form-group">
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%"  style="height: 400px">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Specify Transporter Cargos') }}<span class="required" style="color: red">*</span></th>
                                  </tr>
                                </thead>
                                @if ($cargos->count()>0)
                                <tbody>
                                    @foreach ($cargos as $cargo)
                                  <tr>
                                    <td>
                                        <div class="mb-10">
                                            <input type="checkbox" wire:model.debounce.300ms="cargo_id.{{$cargo->id}}" wire:key="{{ $cargo->id }}" value="{{ $cargo->id }}" class="line-style"  />
                                            <label for="one" class="radio-label">{{$cargo->name}} </label>
                                            @error('cargo_id.'.$cargo->id) <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                                @endif
                              </table>  
                        </div>
               
                    </div>

                 
                    <h5 class="underline mt-n">{{ __('Specify Transporter Corridors') }}</h5>
                    <div class="form-group">
                        <label for="title">{{ __('Corridor') }}</label>
                        <select class="form-control" wire:model.debounce.300ms="corridor_id.0">
                            <option value="">{{ __('Select Corridor') }}</option>
                            @foreach ($corridors as $corridor)
                                <option value="{{ $corridor->id }}">{{ $corridor->name }}</option>
                            @endforeach
                        </select>
                        @error('corridor_id.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                        @foreach ($corridors_inputs as $key => $value)
                        <div class="row">
                            <div class="col-md-10">
                                <div class="form-group">
                                    <select class="form-control" wire:model.debounce.300ms="corridor_id.{{ $value }}">
                                        <option value="">{{ __('Select Corridor') }}</option>
                                        @foreach ($corridors as $corridor)
                                            <option value="{{ $corridor->id }}">{{ $corridor->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('corridor_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group" style="margin-top: -23px;">
                                    <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="corridorsRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="corridorsAdd({{$l}})"> <i class="fa fa-plus"></i> {{ __('Corridor') }}</button>
                                </div>
                            </div>
                        </div>
                    <h5 class="underline mt-n">{{ __('Upload Files(') }}<i>{{ __('Company Profile, Tax Clearance') }}</i>)</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="title">{{ __('Title') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="title.0" placeholder="{{ __('Enter File Title eg Tax Clearance') }}" />
                                @error('title.0') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="file">{{ __('File') }}</label>
                                <input type="file" class="form-control" wire:model.debounce.300ms="file.0"  placeholder="{{ __('Upload File') }}" />
                                @error('file.0') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="expires_at">{{ __('Expiry Date') }}</label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="expires_at.0" placeholder="{{ __('dd/mm/yy') }}" />
                                @error('expires_at.0') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <!-- /.col-md-6 -->
                    </div>
                    @foreach ($inputs as $key => $value)
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="title">{{ __('Title') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="title.{{$value}}" placeholder="{{ __('Enter File Title eg tax Clearance') }}"/>
                                @error('title.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="file">{{ __('File') }}</label>
                                <input type="file" class="form-control" wire:model.debounce.300ms="file.{{$value}}"  placeholder="{{ __('Upload File') }}"/>
                                @error('file.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="file">{{ __('Expiry Date') }}</label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="expires_at.{{$value}}"  placeholder="{{ __('dd/mm/yy') }}"/>
                                @error('expires_at.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <label for=""></label>
                                <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                            </div>
                        </div>
                        <!-- /.col-md-6 -->
                    </div>
                    @endforeach
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i> {{ __('File') }}</button>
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="transporterEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog  mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-edit"></i> {{ __('Edit Transporter') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required />
                                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Custom Ref') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="custom_ref" placeholder="{{ __('Enter Custom Reference #') }}"/>
                                @error('custom_ref') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="customer_id">{{ __('Link Transporter to a Customer') }}
                                    <a href="#" wire:click.prevent="refreshCustomers" title="{{ __('Refresh customer list') }}"><i class="fa fa-refresh"></i></a>
                                </label>
                                <select wire:model.debounce.300ms="customer_id" class="form-control">
                                    <option value="">{{ __('Select Customer') }}</option>
                                    @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">The Sage customer this transporter's job cards/invoices post to.</small>
                                @error('customer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="vendor_id">{{ __('Link Transporter to a Vendor') }}
                                    <a href="#" wire:click.prevent="refreshVendors" title="{{ __('Refresh vendor list') }}"><i class="fa fa-refresh"></i></a>
                                </label>
                                <select wire:model.defer="vendor_id" class="form-control">
                                    <option value="">{{ __('Select Vendor') }}</option>
                                    @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">{{ __('The vendor this transporter is paid as. Its bills and payments also carry this vendor, so they show on the vendor statement and in aged payables.') }}</small>
                                @error('vendor_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" wire:model.debounce.300ms="email" placeholder="{{ __('Enter Email') }}"  />
                                @error('email') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="phonenumber">{{ __('Phonenumber') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="phonenumber" placeholder="{{ __('Enter Phonenumber') }}"  />
                                @error('phonenumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="worknumber">{{ __('Landline') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="worknumber" placeholder="{{ __('Enter Landline') }}" />
                                @error('worknumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Country') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="country" placeholder="{{ __('Enter Country') }}"  />
                                @error('country') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="city">{{ __('City') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="city" placeholder="{{ __('Enter City') }}"  />
                                @error('city') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Suburb') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="suburb" placeholder="{{ __('Enter Suburb') }}"  />
                                @error('suburb') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="street_address">{{ __('Street Address') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="street_address" placeholder="{{ __('Enter Street Address') }}" />
                                @error('street_address') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-10">
                        <input type="checkbox" wire:model.debounce.300ms="default" class="line-style" @if($default_locked) disabled @endif />
                        <label for="default" class="radio-label">{{ __('Default Transporter') }}</label>
                        <small class="d-block text-muted">{{ __('Cannot be changed back once saved as default.') }}</small>
                        @error('default') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                    @include('livewire.transporters._fleet_type')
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

