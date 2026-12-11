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
                                <form wire:submit.prevent="search()" class="p-20" enctype="multipart/form-data">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="from">{{ __('From') }}</label>
                                                <input type="date" class="form-control" wire:model.debounce.300ms="from" placeholder="{{ __('From Date') }}">
                                                @error('from') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="to">{{ __('To') }}</label>
                                                <input type="date" class="form-control" wire:model.debounce.300ms="to" placeholder="{{ __('To Date') }}">
                                                @error('to') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <!-- /.col-md-6 -->
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="btn-group pull-right mt-10" >
                                               <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                                                @if (isset($search) && $customers->count() > 0)
                                                <a href="#" wire:click.prevent="exportCustomersExcel()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                                <a href="#" wire:click.prevent="exportCustomersCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                                <a href="#" wire:click.prevent="exportCustomersPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                                @endif
                                                <button type="submit" class="btn bg-success btn-wide btn-rounded" > <i class="fa fa-save"></i>{{ __('Generate Report') }}</button>
                                            </div>
                                        </div>
                                        </div>
                                </form>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                            <table id="customersTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>

                                    <th class="th-sm">#
                                    </th>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('C Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('C Surname') }}
                                    </th>
                                    <th class="th-sm">Email
                                    </th>
                                    <th class="th-sm">{{ __('Phonenumber') }}
                                    </th>
                                    <th class="th-sm">{{ __('Country') }}
                                    </th>
                                    <th class="th-sm">{{ __('City') }}
                                    </th>
                                    <th class="th-sm">{{ __('Suburb') }}
                                    </th>
                                    <th class="th-sm">{{ __('Street Address') }}
                                    </th>
                                    @if ($canViewRevenue)
                                    <th class="th-sm">{{ __('Trip Revenue (') }}{{ Auth::user()->employee->company->currency->name ?? "" }})
                                    </th>
                                    <th class="th-sm">{{ __('Invoiced Revenue (') }}{{ Auth::user()->employee->company->currency->name ?? "" }})
                                    </th>
                                    @endif
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($search))
                                @if ($customers->count()>0)
                                <tbody>
                                    @foreach ($customers as $customer)
                                  <tr wire:key="{{ 'f6ec4e-88-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($customer->id ?? '') }}">
                                  <td>{{$customer->id}}</td>
                                    <td>{{ucfirst($customer->name)}}</td>
                                    <td>{{ucfirst($customer->contact_name)}}</td>
                                    <td>{{ucfirst($customer->contact_surname)}}</td>
                                    <td>{{$customer->email}}</td>
                                    <td>{{$customer->phonenumber}}</td>
                                    <td>{{$customer->country}}</td>
                                    <td>{{$customer->city}}</td>
                                    <td>{{$customer->suburb}}</td>
                                    <td>{{$customer->street_address}}</td>
                                    @if ($canViewRevenue)
                                    <td>{{ number_format($customer->trip_revenue ?? 0, 2) }}</td>
                                    <td>{{ number_format($customer->invoiced_revenue ?? 0, 2) }}</td>
                                    @endif
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#"  wire:click="edit({{$customer->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#customerDeleteModal{{ $customer->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('customers.delete')
                                </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                                 @endif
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




</div>

