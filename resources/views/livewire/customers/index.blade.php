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
                                {{-- Sage is the sole creator/maintainer of customers when the integration is active — hide create/import. --}}
                                @unless ($this->sageEnabled)
                                <a href="" data-toggle="modal" data-target="#customerModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Customer') }}</a>
                                <a href="" data-toggle="modal" data-target="#customersImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                @endunless
                                <a href="#" wire:click="exportCustomersExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click="exportCustomersCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click="exportCustomersPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                @if ($this->sageEnabled)
                                <button wire:click="pullFromSage" wire:loading.attr="disabled" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-cloud-download"></i>{{ __('Pull from Sage') }}</button>
                                @endif
                            </div>
                        </div>
                        <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search customers...') }}">
                                </div>
                              
                            </div>
                            @include('partials.dashboard-drilldown')
                            <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Customer#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('Contacts') }}
                                    </th>
                                    <th class="th-sm">{{ __('VAT/TIN#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Address') }}
                                    </th>
                                    <th class="th-sm">{{ __('Invoice(s) Bal') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($customers))
                                <tbody>
                                    @forelse ($customers as $customer)
                                  <tr wire:key="{{ 'fad0bc-58-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($customer->id ?? '') }}">
                                    <td>
                                        {{$customer->customer_number}}
                                        @if ($customer->custom_ref)
                                        <br>
                                            <small>{{ __('Custom Ref:') }}{{$customer->custom_ref}}</small>
                                        @endif 
                                    </td>
                                    <td>
                                        {{$customer->name}}
                                    </td>
                                    <td style="white-space:nowrap;line-height:1.7;">
                                        @if ($customer->email)
                                            <div title="Email"><i class="fa fa-envelope fa-fw" style="color:#5bc0de;"></i> {{$customer->email}}</div>
                                        @endif
                                        @if ($customer->phonenumber)
                                            <div title="{{ __('Mobile Number') }}"><i class="fa fa-mobile-alt fa-fw" style="color:#5cb85c;"></i> {{$customer->phonenumber}}</div>
                                        @endif
                                        @if ($customer->worknumber)
                                            <div title="{{ __('Landline') }}"><i class="fa fa-phone fa-fw" style="color:#f0ad4e;"></i> {{$customer->worknumber}}</div>
                                        @endif
                                    </td>
                                    <td>{{$customer->vat_tin}}</td>
                                    <td>{{$customer->street_address}} {{$customer->suburb}} {{$customer->city}} {{$customer->country}}</td>
                                    <td>
                                        @foreach ($currencies as $currency)
                                            @php
                                                $balance = App\Models\Invoice::where('customer_id',$customer->id)
                                                                             ->where('currency_id',$currency->id)->sum('balance');
                                            @endphp
                                            @if (isset($balance) && $balance > 0)
                                            {{ $currency->name }} {{ $currency->symbol }}{{number_format($balance,2)}} <br>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>
                                        <span class="badge bg-{{$customer->status == 1 ? "success" : "danger"}}">{{$customer->status == 1 ? "Active" : "Inactive"}}</span>
                                        @if ($this->sageEnabled && $customer->sage_sync_status)
                                            <br>
                                            <small class="badge bg-{{ $customer->sage_sync_status === 'synced' ? 'success' : ($customer->sage_sync_status === 'failed' ? 'danger' : 'warning') }}"
                                                   title="{{ $customer->sage_sync_error }}">{{ __('Sage:') }} {{ ucfirst($customer->sage_sync_status) }}</small>
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{ route('customers.show', $customer->id) }}"  ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                {{-- Sage owns customer master data when active — hide edit/delete. --}}
                                                @unless ($this->sageEnabled)
                                                <li><a href="#"  wire:click="edit({{$customer->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                @endunless
                                                @if ($this->sageEnabled && config('sageintacct.master_data.push') && $customer->sage_sync_status === 'failed')
                                                <li><a href="#" wire:click="retrySync({{$customer->id}})" ><i class="fa fa-refresh color-warning"></i> {{ __('Retry Sage Sync') }}</a></li>
                                                @endif
                                                @unless ($this->sageEnabled)
                                                <li><a href="#" wire:click="archive({{$customer->id}})" ><i class="fa fa-archive color-primary"></i> {{ __('Archive') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#customerDeleteModal{{ $customer->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                @endunless
                                            </ul>
                                        </div>
                                        @include('customers.delete')
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="8">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Customers Found ....') }}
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
                                    @if (isset($customers))
                                        {{ $customers->links() }} 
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="customersImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Customers') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form action="{{route('customers.import')}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Upload Customer(s) Excel File') }}</label>
                        @include('includes.import-template-link', ['template' => 'Customers Import File.xlsx'])
                        <input type="file" class="form-control" name="file" placeholder="{{ __('Upload Customer File') }}" >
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="customerModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-plus"></i> {{ __('Add Customer') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required />
                                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Initials') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="initials" placeholder="{{ __('Enter Quotation/Invoice Initials') }}"/>
                                @error('initials') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" wire:model.debounce.300ms="email" placeholder="{{ __('Enter Email') }}"  />
                                @error('email') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="phonenumber">{{ __('Mobile Number') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="phonenumber" placeholder="{{ __('Enter Mobile Number') }}"  />
                                @error('phonenumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="worknumber">{{ __('Landline') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="worknumber" placeholder="{{ __('Enter Landline') }}" >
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
                                <input type="number" class="form-control" wire:model.debounce.300ms="contact_phonenumber.0" placeholder="{{ __('Enter Mobile Number') }}" />
                                @error('contact_phonenumber.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="department">{{ __('Department') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="department.0" placeholder="{{ __('Enter Department') }}" />
                                @error('department.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @foreach ($contacts_inputs as $key => $value)
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="contact_name.{{ $value }}" placeholder="{{ __('Enter Name') }}"  />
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
                                <input type="email" class="form-control" wire:model.debounce.300ms="contact_email.{{ $value }}" placeholder="{{ __('Enter Email') }}"/>
                                @error('contact_email.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="phonenumber">{{ __('Phonenumber') }}</label>
                                <input type="number" class="form-control" wire:model.debounce.300ms="contact_phonenumber.{{ $value }}" placeholder="{{ __('Enter Mobile Number') }}"  />
                                @error('contact_phonenumber.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="department">{{ __('Department') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="department.{{ $value }}" placeholder="{{ __('Enter Department') }}" required />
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
                    <h5 class="underline mt-30">{{ __('Billing Details') }}</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Currency') }}</label>
                               <select class="form-control" wire:model.debounce.300ms="currency_id">
                                    <option value="">{{ __('Select Currency') }}</option>
                                    @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>                                      
                                    @endforeach
                               </select>
                                @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="allowable_loss_percentage">{{ __('Allowable Loss % (all cargos)') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allowable_loss_percentage" placeholder="e.g. 0.125 = 0.00125. Blank = cargo / Business default" >
                                @error('allowable_loss_percentage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                       
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vat_number">{{ __('VAT Number') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="vat_number" placeholder="{{ __('Enter Vat Number') }}" >
                                @error('vat_number') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tin_number">{{ __('TIN Number') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="tin_number" placeholder="{{ __('Enter Tin Number') }}" >
                                @error('tin_number') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
                                <input type="text" class="form-control" wire:model.debounce.300ms="city" placeholder="{{ __('Enter City') }}" />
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
                    <h5 class="underline mt-n">{{ __('Upload Files(') }}<i>{{ __('Company Profile, Tax Clearance') }}</i>)</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="title">{{ __('Title') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="title.0" placeholder="{{ __('Enter File Title eg Identity Card') }}" />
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
                                <input type="text" class="form-control" wire:model.debounce.300ms="title.{{$value}}" placeholder="{{ __('Enter File Title eg Identity Card') }}"/>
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="customerEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-edit"></i> {{ __('Edit Customer') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required />
                                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Initials') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="initials" placeholder="{{ __('Enter Quotation/Invoice Initials') }}"/>
                                @error('initials') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
                                <input type="text" class="form-control" wire:model.debounce.300ms="phonenumber" placeholder="{{ __('Enter Mobile Number') }}" />
                                @error('phonenumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="worknumber">{{ __('Landline') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="worknumber" placeholder="{{ __('Enter Landline') }}" >
                                @error('worknumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <h5 class="underline mt-30">{{ __('Billing Details') }}</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Currency') }}</label>
                               <select class="form-control" wire:model.debounce.300ms="currency_id">
                                    <option value="">{{ __('Select Currency') }}</option>
                                    @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>                                      
                                    @endforeach
                               </select>
                                @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="allowable_loss_percentage">{{ __('Allowable Loss % (all cargos)') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allowable_loss_percentage" placeholder="e.g. 0.125 = 0.00125. Blank = cargo / Business default" >
                                @error('allowable_loss_percentage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                       
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vat_number">{{ __('VAT Number') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="vat_number" placeholder="{{ __('Enter Vat Number') }}" >
                                @error('vat_number') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tin_number">{{ __('TIN Number') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="tin_number" placeholder="{{ __('Enter Tin Number') }}" >
                                @error('tin_number') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Country') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="country" placeholder="{{ __('Enter Country') }}" />
                                @error('country') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="city">{{ __('City') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="city" placeholder="{{ __('Enter City') }}" />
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
                                <input type="text" class="form-control" wire:model.debounce.300ms="street_address" placeholder="{{ __('Enter Street Address') }}"/>
                                @error('street_address') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

