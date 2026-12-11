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
                                                <button type="submit" class="btn bg-success btn-wide btn-rounded" > <i class="fa fa-save"></i>{{ __('Generate Report') }}</button>
                                            </div>
                                        </div>
                                        </div>
                                </form>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                            <table id="fuel_requestsTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>

                                    <th class="th-sm">{{ __('Request #') }}
                                    </th>
                                    <th class="th-sm">{{ __('Type') }}
                                    </th>
                                    <th class="th-sm">{{ __('Emp #') }}
                                    </th>
                                    <th class="th-sm">{{ __('Employee') }}
                                    </th>
                                    <th class="th-sm">{{ __('Fuel Type') }}
                                    </th>
                                    <th class="th-sm">{{ __('Quantity') }}
                                    </th>
                                    <th class="th-sm">{{ __('Date') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($search))
                                @if ($fuel_requests->count()>0)
                                <tbody>
                                    @foreach ($fuel_requests as $fuel_request)
                                  <tr wire:key="{{ '93be08-73-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($fuel_request->id ?? '') }}">
                                    <td>{{ucfirst($fuel_request->request_number)}}</td>
                                    <td>{{ucfirst($fuel_request->request_type)}}</td>
                                    <td>{{ucfirst($fuel_request->employee->employee_number)}}</td>
                                    <td>{{ucfirst($fuel_request->employee->name)}} {{ucfirst($fuel_request->employee->surname)}}</td>
                                    <td>{{$fuel_request->fuel_type}}</td>
                                    <td>{{$fuel_request->quantity}}</td>
                                    <td>{{$fuel_request->date}}</td>
                                    @if ($fuel_request->status == "pending")
                                    <td><span class="label label-warning label-rounded">{{$fuel_request->status}}</span></td>
                                    @elseif($fuel_request->status == "approved")
                                    <td><span class="label label-success label-rounded">{{$fuel_request->status}}</span></td>
                                    @elseif($fuel_request->status == "rejected")
                                    <td><span class="label label-danger label-rounded">{{$fuel_request->status}}</span></td>
                                    @endif
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                @if ($fuel_request->status == "approved" | $fuel_request->status == "rejected")
                                                @else
                                                <li><a href="#"  wire:click="edit({{$fuel_request->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                @endif

                                                <li><a href="#" data-toggle="modal" data-target="#fuel_requestDeleteModal{{ $fuel_request->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('fuel_requests.delete')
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

