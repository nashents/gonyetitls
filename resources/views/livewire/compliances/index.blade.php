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
                                <a href="#" data-toggle="modal" data-target="#complianceModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Compliance') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('CreatedBy') }}
                                    </th>
                                    <th class="th-sm">{{ __('Customer') }}
                                    </th>
                                    <th class="th-sm">{{ __('Driver') }}
                                    </th>
                                    <th class="th-sm">{{ __('Route') }}
                                    </th>
                                    <th class="th-sm">{{ __('Driver - Route Compliance') }} 
                                    </th>
                                    <th class="th-sm">{{ __('Comments') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($compliances))
                                <tbody>
                                    @forelse ($compliances as $compliance)
                                  <tr wire:key="{{ '34cca8-40-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($compliance->id ?? '') }}">
                                    <td>{{$compliance->user ? $compliance->user->name : ""}} {{$compliance->user ? $compliance->user->surname : ""}}</td>
                                    <td>{{$compliance->customer ? $compliance->customer->name : ""}}</td>
                                    <td>{{$compliance->driver->employee ? $compliance->driver->employee->name : ""}} {{$compliance->driver->employee ? $compliance->driver->employee->surname : ""}}</td>
                                    <td>{{$compliance->route ? $compliance->route->name : ""}}</td>
                                    <td>{{$compliance->compliant}}</td>
                                    <td>{{$compliance->comments}}</td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#"  wire:click="edit({{$compliance->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#complianceDeleteModal{{ $compliance->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('compliances.delete')
                                </td>
                                  </tr>
                                  @empty
                                        <tr>
                                            <td colspan="7">
                                                <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                    {{ __('No Compliance Records Found ....') }}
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
                                    @if (isset($compliances) && $compliances->count()>0)
                                        {{ $compliances->links() }} 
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

  
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="complianceModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Compliance') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Customers') }}</label>
                               <select wire:model.debounce.300ms="customer_id" class="form-control"  >
                                   <option value="">{{ __('Select Customer') }}</option>
                                   @foreach ($customers as $customer)
                                        <option value="{{$customer->id}}">{{$customer->name}}</option>
                                   @endforeach  
                               </select>
                               <small><a href="{{ route('customers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Customer') }}</a></small> <a href="#" wire:click.prevent="refresh('customers')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('customer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Drivers') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="driver_id" class="form-control" required >
                                   <option value="">{{ __('Select Driver') }}</option>
                                   @foreach ($drivers as $driver)
                                        <option value="{{$driver->id}}">{{$driver->employee ? $driver->employee->name : ""}} {{$driver->employee ? $driver->employee->surname : ""}}</option>
                                   @endforeach  
                               </select>
                               <small><a href="{{ route('drivers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Driver') }}</a></small> <a href="#" wire:click.prevent="refresh('drivers')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('driver_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                   
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="country">{{ __('Routes') }}<span class="required" style="color: red">*</span></label>
                           <select wire:model.debounce.300ms="route_id" class="form-control" required >
                               <option value="">{{ __('Select Roure') }}</option>
                               @foreach ($routes as $route)
                                    <option value="{{$route->id}}">{{$route->name}}</option>
                               @endforeach  
                           </select>
                           <small><a href="{{ route('routes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Route') }}</a></small> <a href="#" wire:click.prevent="refresh('routes')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                            @error('route_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="country">{{ __('Is Driver Route Compliant?') }}<span class="required" style="color: red">*</span></label>
                           <select wire:model.debounce.300ms="compliant" class="form-control" required>
                               <option value="">{{ __('Select Option') }}</option>
                               <option value="Compliant">{{ __('Compliant') }}</option>
                               <option value="Non Compliant">{{ __('Non Compliant') }}</option>
                           </select>
                            @error('compliant') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                  

                <div class="form-group">
                    <label for="country">{{ __('Comment') }}</label>
                  <textarea wire:model.debounce.300ms="comments" class="form-control" cols="30" rows="5"></textarea>
                    @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="complianceEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Compliance') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                 
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Customers') }}</label>
                               <select wire:model.debounce.300ms="customer_id" class="form-control" >
                                   <option value="">{{ __('Select Customer') }}</option>
                                   @foreach ($customers as $customer)
                                        <option value="{{$customer->id}}">{{$customer->name}}</option>
                                   @endforeach  
                               </select>
                               <small><a href="{{ route('customers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Customer') }}</a></small> <a href="#" wire:click.prevent="refresh('customers')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('customer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Drivers') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="driver_id" class="form-control" required >
                                   <option value="">{{ __('Select Driver') }}</option>
                                   @foreach ($drivers as $driver)
                                        <option value="{{$driver->id}}">{{$driver->employee ? $driver->employee->name : ""}} {{$driver->employee ? $driver->employee->surname : ""}}</option>
                                   @endforeach  
                               </select>
                               <small><a href="{{ route('drivers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Driver') }}</a></small> <a href="#" wire:click.prevent="refresh('drivers')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('driver_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                   
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="country">{{ __('Routes') }}<span class="required" style="color: red">*</span></label>
                           <select wire:model.debounce.300ms="route_id" class="form-control" required >
                               <option value="">{{ __('Select Roure') }}</option>
                               @foreach ($routes as $route)
                                    <option value="{{$route->id}}">{{$route->name}}</option>
                               @endforeach  
                           </select>
                           <small><a href="{{ route('routes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Route') }}</a></small> <a href="#" wire:click.prevent="refresh('routes')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                            @error('route_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="country">{{ __('Is Driver Route Compliant?') }}<span class="required" style="color: red">*</span></label>
                           <select wire:model.debounce.300ms="compliant" class="form-control" required>
                               <option value="">{{ __('Select Option') }}</option>
                               <option value="Compliant">{{ __('Compliant') }}</option>
                               <option value="Non Compliant">{{ __('Non Compliant') }}</option>
                           </select>
                            @error('compliant') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                  

                <div class="form-group">
                    <label for="country">{{ __('Comment') }}</label>
                  <textarea wire:model.debounce.300ms="comments" class="form-control" cols="30" rows="5"></textarea>
                    @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

