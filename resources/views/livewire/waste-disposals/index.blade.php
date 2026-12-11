<div>
    <style>
        .modal-lg {
        max-width: 80%;
    }
    </style>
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
                            <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                              
                                <div class="panel-title">
                                    <a href="#" data-toggle="modal" data-target="#waste_disposalModal"  class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Waste Disposal') }}</a>
                                </div>
                                <div class="col-md-5" style="float: right; padding-right:2px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search waste disposals register...') }}">
                                    </div>
                                </div>
                                @include('partials.auth-status-filter', ['class' => 'col-md-3', 'style' => 'float: right; margin-bottom: 15px'])
                                <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <thead >
                                        <tr>
                                        <th class="th-sm">{{ __('Disposal#') }}
                                        </th>
                                        <th class="th-sm">{{ __('Disposal') }}
                                        </th>
                                        <th class="th-sm">{{ __('Type') }}
                                        </th>
                                        <th class="th-sm">{{ __('Ccy') }}
                                        </th>
                                        <th class="th-sm">{{ __('Items') }}
                                        </th>
                                        <th class="th-sm">Auth
                                        </th>
                                        <th class="th-sm">{{ __('Actions') }}
                                        </th>
                                      </tr>
                                    </thead>
                                    @if (isset($waste_disposals))
                                    <tbody>
                                        @forelse  ($waste_disposals as $waste_disposal)
                                       
                                      <tr wire:key="{{ '4c4999-50-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($waste_disposal->id ?? '') }}">
                                        <td>
                                            {{$waste_disposal->waste_disposal_number}}
                                            <br>
                                            <small>
                                                <strong>{{ __('CreatedBy:') }}</strong> {{ucfirst($waste_disposal->user ? $waste_disposal->user->name : "")}} {{ucfirst($waste_disposal->user ? $waste_disposal->user->surname : "")}} <br>
                                                <strong>{{ __('CreatedOn:') }}</strong> {{$waste_disposal->created_at}}
                                            </small>
                                        </td>  
                                        <td>
                                            <small><strong>{{ __('DisposedBy:') }} </strong>{{ucfirst($waste_disposal->employee ? $waste_disposal->employee->name : "")}} {{ucfirst($waste_disposal->employee ? $waste_disposal->employee->surname : "")}}</small>
                                            <br>
                                            <small><strong>{{ __('DisposedOn:') }} </strong>{{$waste_disposal->date}}</small>
                                        </td>
                                        <td>
                                            {{$waste_disposal->movement}}
                                            @if ($waste_disposal->customer)
                                                <br>
                                                <small><strong>{{ __('TransferTo:') }} </strong>{{$waste_disposal->customer ? $waste_disposal->customer->name : ""}}</small>
                                            @endif
                                        </td>
                                        <td>{{$waste_disposal->currency ? $waste_disposal->currency->name : ""}}</td>
                                        <td>
                                            @if ($waste_disposal->waste_disposal_items)
                                                @foreach ($waste_disposal->waste_disposal_items as $item)
                                                    {{$item->waste_type ? $item->waste_type->name : ""}} X ({{$item->qty}} {{$item->unit_of_measure}}) {{$item->currency ? $item->currency->symbol : ""}}{{number_format($item->amount ? $item->amount : 0,2)}} @if (!$loop->last), @endif
                                                @endforeach
                                            @endif
                                        </td>
                                        <td><span class="badge bg-{{($waste_disposal->authorization == 'approved') ? 'success' : (($waste_disposal->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($waste_disposal->authorization == 'approved') ? 'approved' : (($waste_disposal->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                        <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a href="{{route('waste_disposals.show', $waste_disposal->id)}}"><i class="fa fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                    @if ($waste_disposal->user_id == Auth::user()->id)
                                                        <li><a href="#" wire:click.prevent="edit({{$waste_disposal->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                    @endif
                                                     <li><a href="#" wire:click.prevent="delete({{$waste_disposal->id}})" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                      </tr>
                                      @empty
                                      <tr>
                                        <td colspan="11">
                                            <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                {{ __('No Waste Disposals Found ....') }}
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
                                        @if (isset($waste_disposals))
                                            @if ($waste_disposals->count()>0)
                                                {{ $waste_disposals->links() }} 
                                            @endif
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

    <div data-backdrop="static" data-keyboard="false" class="modal fade" id="waste_disposalDeleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                <center> <strong>{{ __('Are you sure you want to delete this Waste Disposal Record?') }}</strong> </center> 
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

 <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="waste_disposalModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-70" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Waste Disposal') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('DisposedBy') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="selectedEmployee" >
                                        <option value="">{{ __('Select Option') }}</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedEmployee') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bin_number">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter Date') }}" required>
                                    @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>  
                            </div>
                        </div>
                        <div class="row">
                             <div class="col-md-4">
                                <div class="form-group">
                                    <label for="bin_number">{{ __('Type') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control" wire:model.debounce.300ms="movement">
                                        <option value="">{{ __('Select Option') }}</option>
                                        <option value="Disposal">{{ __('Disposal') }}</option>
                                        <option value="Transfer">{{ __('Transfer') }}</option>
                                    </select>
                                    @error('movement') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>  
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="bin_number">{{ __('Transfered To') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control" wire:model.debounce.300ms="customer_id" {{$movement == "Transfer" ? "" : "disabled"}}>
                                        <option value="">{{ __('Select Customer') }}</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('trip_groups.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Trips Tracking Group') }}</a></small><a href="#" wire:click.prevent="refresh('tracking_groups')" class="float-end"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    @error('customer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>  
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="bin_number">{{ __('Currency') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control" wire:model.debounce.300ms="currency_id">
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
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="bin_number">{{ __('Waste Type') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control" wire:model.debounce.300ms="waste_type_id.0">
                                        <option value="">{{ __('Select Option') }}</option>
                                        @foreach ($waste_types as $waste_type)
                                            <option value="{{$waste_type->id}}">{{$waste_type->name ? "Type: ".$waste_type->name : ""}} {{$waste_type->category ? "Category: ".$waste_type->category : ""}} {{$waste_type->general_composition ? "Composition: ".$waste_type->general_composition : ""}} {{$waste_type->generation_area ? "Area: ".$waste_type->generation_area: ""}}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('waste_types.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Waste Type') }}</a></small> <a href="#" wire:click.prevent="refresh('waste_types')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    @error('waste_type_id.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>  
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Additional Information') }}</label>
                                    <textarea class="form-control" wire:model.debounce.300ms="description.0" cols="30" rows="2"></textarea>
                                    @error('description.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                          
                        </div>
                        <div class="row">
                             <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Use') }}</label>
                                    <textarea class="form-control" wire:model.debounce.300ms="use.0" cols="30" rows="2"></textarea>
                                    @error('use.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                              <div class="col-md-2">
                                <div class="form-group">
                                    <label for="name">{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="qty.0" placeholder="{{ __('Enter Qty') }}" required>
                                    @error('qty.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="name">{{ __('Unit of measure') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="unit_of_measure.0" >
                                        <option value="">{{ __('Select Option') }}</option>
                                        <option value="Cubic">{{ __('Cubic') }}</option>
                                        <option value="Litres">{{ __('Litres') }}</option>
                                        <option value="Kgs">{{ __('Kgs') }}</option>
                                        <option value="Meters">{{ __('Meters') }}</option>
                                        <option value="Tons">{{ __('Tons') }}</option>
                                    </select>
                                    @error('unit_of_measure.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="name">{{ __('Total Amount') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="amount.0" placeholder="{{ __('Enter Amount') }}" required>
                                    @error('amount.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    @foreach ($inputs as $key => $value)
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="bin_number">{{ __('Waste Type') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control" wire:model.debounce.300ms="waste_type_id.{{$value}}" required>
                                        <option value="">{{ __('Select Option') }}</option>
                                        @foreach ($waste_types as $waste_type)
                                            <option value="{{$waste_type->id}}">{{$waste_type->name ? "Type: ".$waste_type->name : ""}} {{$waste_type->category ? "Category: ".$waste_type->category : ""}} {{$waste_type->general_composition ? "Composition: ".$waste_type->general_composition : ""}} {{$waste_type->generation_area ? "Area: ".$waste_type->generation_area: ""}}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('waste_types.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Waste Type') }}</a></small> <a href="#" wire:click.prevent="refresh('waste_types')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    @error('waste_type_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Additional Information') }}</label>
                                    <textarea class="form-control" wire:model.debounce.300ms="description.{{$value}}" cols="30" rows="2"></textarea>
                                    @error('description.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            
                        </div>
                        <div class="row">
                             <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Use') }}</label>
                                    <textarea class="form-control" wire:model.debounce.300ms="use.{{$value}}" cols="30" rows="2"></textarea>
                                    @error('use.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                             <div class="col-md-2">
                                <div class="form-group">
                                    <label for="name">{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="qty.{{$value}}" placeholder="{{ __('Enter Qty') }}" required>
                                    @error('qty.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="name">{{ __('Unit of measure') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="unit_of_measure.{{$value}}" required>
                                        <option value="">{{ __('Select Option') }}</option>
                                        <option value="Cubic">{{ __('Cubic') }}</option>
                                        <option value="Litres">{{ __('Litres') }}</option>
                                        <option value="Kgs">{{ __('Kgs') }}</option>
                                        <option value="Meters">{{ __('Meters') }}</option>
                                        <option value="Tons">{{ __('Tons') }}</option>
                                    </select>
                                    @error('unit_of_measure.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="name">{{ __('Total Amount') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="amount.{{$value}}" placeholder="{{ __('Enter Amount') }}" required>
                                    @error('amount.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                           
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for=""></label>
                                    <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                </div>
                            </div>
                        </div>     
                    @endforeach
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i> {{ __('disposal Item') }}</button>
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
 
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="waste_disposalEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-70" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Waste Disposal') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('DisposedBy') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="selectedEmployee" >
                                        <option value="">{{ __('Select Option') }}</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedEmployee') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bin_number">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter Date') }}" required>
                                    @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>  
                            </div>
                        </div>
                        <div class="row">
                             <div class="col-md-4">
                                <div class="form-group">
                                    <label for="bin_number">{{ __('Type') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control" wire:model.debounce.300ms="movement">
                                        <option value="">{{ __('Select Option') }}</option>
                                        <option value="Disposal">{{ __('Disposal') }}</option>
                                        <option value="Transfer">{{ __('Transfer') }}</option>
                                    </select>
                                    @error('movement') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>  
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="bin_number">{{ __('Transfered To') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control" wire:model.debounce.300ms="customer_id" {{$movement == "Transfer" ? "" : "disabled"}}>
                                        <option value="">{{ __('Select Customer') }}</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('trip_groups.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Trips Tracking Group') }}</a></small><a href="#" wire:click.prevent="refresh('tracking_groups')" class="float-end"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    @error('customer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>  
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="bin_number">{{ __('Currency') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control" wire:model.debounce.300ms="currency_id">
                                        <option value="">{{ __('Select Currency') }}</option>
                                        @foreach ($currencies as $currency)
                                           <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>                                      
                                        @endforeach
                                    </select>
                                    @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>  
                            </div>
                        </div>
                        @if ($waste_disposal_items)
                            @foreach ($waste_disposal_items as $key => $value)
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="bin_number">{{ __('Waste Type') }}<span class="required" style="color: red">*</span></label>
                                            <select  class="form-control" wire:model.debounce.300ms="current_waste_type_id.{{$key}}">
                                                <option value="">{{ __('Select Option') }}</option>
                                                @foreach ($waste_types as $waste_type)
                                                    <option value="{{$waste_type->id}}">{{$waste_type->name ? "Type: ".$waste_type->name : ""}} {{$waste_type->category ? "Category: ".$waste_type->category : ""}} {{$waste_type->general_composition ? "Composition: ".$waste_type->general_composition : ""}} {{$waste_type->generation_area ? "Area: ".$waste_type->generation_area: ""}}</option>
                                                @endforeach
                                            </select>
                                            <small><a href="{{ route('waste_types.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Waste Type') }}</a></small> <a href="#" wire:click.prevent="refresh('waste_types')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            @error('current_waste_type_id.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>  
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="name">{{ __('Additional Information') }}</label>
                                            <textarea class="form-control" wire:model.debounce.300ms="current_description.{{$key}}" cols="30" rows="2"></textarea>
                                            @error('current_description.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="name">{{ __('Use') }}</label>
                                            <textarea class="form-control" wire:model.debounce.300ms="current_use.{{$key}}" cols="30" rows="2"></textarea>
                                            @error('current_use.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="name">{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="current_qty.{{$key}}" placeholder="{{ __('Enter Qty') }}" required>
                                            @error('current_qty.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="name">{{ __('Unit of measure') }}<span class="required" style="color: red">*</span></label>
                                            <select class="form-control" wire:model.debounce.300ms="current_unit_of_measure.{{$key}}" >
                                                <option value="">{{ __('Select Option') }}</option>
                                                <option value="Cubic">{{ __('Cubic') }}</option>
                                                <option value="Litres">{{ __('Litres') }}</option>
                                                <option value="Kgs">{{ __('Kgs') }}</option>
                                                <option value="Meters">{{ __('Meters') }}</option>
                                                <option value="Tons">{{ __('Tons') }}</option>
                                            </select>
                                            @error('current_unit_of_measure.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="name">{{ __('Total Amount') }}<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="current_amount.{{$key}}" placeholder="{{ __('Enter Amount') }}" required>
                                            @error('current_amount.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                     
                    @foreach ($inputs as $key => $value)
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="bin_number">{{ __('Waste Type') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control" wire:model.debounce.300ms="waste_type_id.{{$value}}" required>
                                        <option value="">{{ __('Select Option') }}</option>
                                        @foreach ($waste_types as $waste_type)
                                            <option value="{{$waste_type->id}}">{{$waste_type->name ? "Type: ".$waste_type->name : ""}} {{$waste_type->category ? "Category: ".$waste_type->category : ""}} {{$waste_type->general_composition ? "Composition: ".$waste_type->general_composition : ""}} {{$waste_type->generation_area ? "Area: ".$waste_type->generation_area: ""}}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('waste_types.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Waste Type') }}</a></small> <a href="#" wire:click.prevent="refresh('waste_types')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    @error('waste_type_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Additional Information') }}</label>
                                    <textarea class="form-control" wire:model.debounce.300ms="description.{{$value}}" cols="30" rows="2"></textarea>
                                    @error('description.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            
                        </div>
                        <div class="row">
                             <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Use') }}</label>
                                    <textarea class="form-control" wire:model.debounce.300ms="use.{{$value}}" cols="30" rows="2"></textarea>
                                    @error('use.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                             <div class="col-md-2">
                                <div class="form-group">
                                    <label for="name">{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="qty.{{$value}}" placeholder="{{ __('Enter Qty') }}" required>
                                    @error('qty.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="name">{{ __('Unit of measure') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="unit_of_measure.{{$value}}" required>
                                        <option value="">{{ __('Select Option') }}</option>
                                        <option value="Cubic">{{ __('Cubic') }}</option>
                                        <option value="Litres">{{ __('Litres') }}</option>
                                        <option value="Kgs">{{ __('Kgs') }}</option>
                                        <option value="Meters">{{ __('Meters') }}</option>
                                        <option value="Tons">{{ __('Tons') }}</option>
                                    </select>
                                    @error('unit_of_measure.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="name">{{ __('Total Amount') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="amount.{{$value}}" placeholder="{{ __('Enter Amount') }}" required>
                                    @error('amount.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                           
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for=""></label>
                                    <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                </div>
                            </div>
                        </div>     
                    @endforeach
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i> {{ __('disposal Item') }}</button>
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
