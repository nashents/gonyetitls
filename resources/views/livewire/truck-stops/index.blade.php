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
                                <a href="" data-toggle="modal" data-target="#truck_stopModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Truck Stop') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                            {{-- Grouped by route: every route is listed, so routes with no stops stand out. --}}
                            <div class="row" style="margin-bottom:10px">
                                <div class="col-md-6">
                                    @if ($missingCount)
                                        <span class="badge bg-danger" style="font-size:13px"><i class="fa fa-exclamation-triangle"></i> {{ $missingCount }} route(s) with no truck stops</span>
                                    @else
                                        <span class="badge bg-success" style="font-size:13px"><i class="fa fa-check"></i> {{ __('Every route has truck stops') }}</span>
                                    @endif
                                    <label style="margin-left:15px; font-weight:normal">
                                        <input type="checkbox" wire:model="onlyMissing"> {{ __('Only routes missing stops') }}
                                    </label>
                                </div>
                                <div class="col-md-3 col-md-offset-3" style="float:right">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search route or stop...') }}">
                                </div>
                            </div>
                            <table id="truck_stopsTable" class="table table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Name') }}</th>
                                    <th class="th-sm">{{ __('Contacts') }}</th>
                                    <th class="th-sm">{{ __('Rating') }}</th>
                                    <th class="th-sm">{{ __('Assessment Expires') }}</th>
                                    <th class="th-sm">{{ __('Status') }}</th>
                                    <th class="th-sm">{{ __('Action') }}</th>
                                  </tr>
                                </thead>
                                <tbody>
                                    @forelse ($routeGroups as $group)
                                        <tr wire:key="route-{{ $group->id }}" style="background:{{ $group->truck_stops->isEmpty() ? '#fdecea' : '#eef3f8' }}">
                                            <td colspan="6">
                                                <strong><i class="fa fa-road"></i> {{ ucfirst($group->name) }}</strong>
                                                @if ($group->truck_stops->isEmpty())
                                                    <span class="badge bg-danger">{{ __('No truck stops') }}</span>
                                                @else
                                                    <span class="badge bg-info">{{ $group->truck_stops->count() }} {{ \Illuminate\Support\Str::plural('stop', $group->truck_stops->count()) }}</span>
                                                @endif
                                                <a href="#" wire:click.prevent="addStopFor({{ $group->id }})" class="btn btn-xs btn-success" style="float:right" title="{{ __('Add a truck stop to this route') }}"><i class="fa fa-plus"></i> {{ __('Stop') }}</a>
                                            </td>
                                        </tr>
                                        @foreach ($group->truck_stops as $truck_stop)
                                            @include('livewire.truck-stops.partials.stop-row')
                                        @endforeach
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted" style="padding:10px">{{ __('No routes found ....') }}</td>
                                        </tr>
                                    @endforelse

                                    @if ($unassignedStops->count())
                                        <tr style="background:#fff4e5">
                                            <td colspan="6"><strong><i class="fa fa-question-circle"></i> {{ __('No route / route deleted') }}</strong> <span class="badge bg-warning">{{ $unassignedStops->count() }}</span></td>
                                        </tr>
                                        @foreach ($unassignedStops as $truck_stop)
                                            @include('livewire.truck-stops.partials.stop-row')
                                        @endforeach
                                    @endif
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="truck_stopModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-plus"></i> {{ __('Add Truck Stop') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Routes') }}<span class="required" style="color: red">*</span></label>
                       <select class="form-control" wire:model.debounce.300ms="route_id" required>
                        <option value="">{{ __('Select Route') }}</option>
                        @foreach ($routes as $route)
                            <option value="{{ $route->id }}">{{ $route->name }}</option>
                        @endforeach
                       </select>
                        @error('route_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="name.0" placeholder="{{ __('Enter Truck Stop') }}" required />
                                @error('name.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Rating') }}<span class="required" style="color: red">*</span></label>
                               <select class="form-control" wire:model.debounce.300ms="rating.0">
                                <option value="">{{ __('Select Rating') }}</option>
                                <option value="Quick Stop">{{ __('Quick Stop') }}</option>
                                <option value="Short Park">{{ __('Short Park') }}</option>
                                <option value="Overnight Stop">{{ __('Overnight Stop') }}</option>
                               </select>
                                @error('rating.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                      
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Assessment Expires') }}</label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="expiry_date.0"  />
                                @error('expiry_date.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Description') }}</label>
                               <textarea class="form-control" wire:model.debounce.300ms="description.0" cols="30" rows="3"></textarea>
                                @error('description.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                   
                        @foreach ($inputs as $key => $value)
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" class="form-control" wire:model.debounce.300ms="name.{{ $value }}" placeholder="{{ __('Enter Truck Stop') }}" required />
                                    @error('name.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Rating') }}<span class="required" style="color: red">*</span></label>
                                   <select class="form-control" wire:model.debounce.300ms="rating.{{ $value }}">
                                    <option value="">{{ __('Select Rating') }}</option>
                                    <option value="Quick Stop">{{ __('Quick Stop') }}</option>
                                    <option value="Short Park">{{ __('Short Park') }}</option>
                                    <option value="Overnight Stop">{{ __('Overnight Stop') }}</option>
                                   </select>
                                    @error('rating.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                          
                        </div>
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="name">{{ __('Assessment Expires') }}</label>
                                    <input type="date" class="form-control" wire:model.debounce.300ms="expiry_date.{{ $value }}"  />
                                    @error('expiry_date.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="name">{{ __('Description') }}</label>
                                   <textarea class="form-control" wire:model.debounce.300ms="description.{{ $value }}" cols="30" rows="3"></textarea>
                                    @error('description.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <button class="btn btn-danger btn-rounded xs"   wire:click.prevent="remove({{$key}})" style="margin-top: 24px;"> <i class="fa fa-times"></i></button>
                                </div>
                            </div>
                        </div>
                           
                           
                        @endforeach
                    
                   
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})" > <i class="fa fa-plus"></i>{{ __('Truck Stop') }}</button>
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="truck_stopEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-edit"></i> {{ __('Edit Truck Stop') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Routes') }}<span class="required" style="color: red">*</span></label>
                       <select class="form-control" wire:model.debounce.300ms="route_id" required>
                        <option value="">{{ __('Select Route') }}</option>
                        @foreach ($routes as $route)
                            <option value="{{ $route->id }}">{{ $route->name }}</option>
                        @endforeach
                       </select>
                        @error('route_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Truck Stop') }}" required />
                                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Rating') }}<span class="required" style="color: red">*</span></label>
                               <select class="form-control" wire:model.debounce.300ms="rating">
                                <option value="">{{ __('Select Rating') }}</option>
                                <option value="Quick Stop">{{ __('Quick Stop') }}</option>
                                <option value="Short Park">{{ __('Short Park') }}</option>
                                <option value="Overnight Stop">{{ __('Overnight Stop') }}</option>
                               </select>
                                @error('rating') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                      
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Assessment Expires') }}</label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="expiry_date"  />
                                @error('expiry_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Statuses') }}<span class="required" style="color: red">*</span></label>
                                <select class="form-control" wire:model.debounce.300ms="status" required>
                                    <option value="">{{ __('Select Status') }}</option>
                                    <option value="1">{{ __('Active') }}</option>
                                    <option value="0">{{ __('Inactive') }}</option>
                                </select>
                                @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="name">{{ __('Description') }}</label>
                       <textarea class="form-control" wire:model.debounce.300ms="description" cols="30" rows="3"></textarea>
                        @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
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



    {{-- Quick add contact (Contacts column "+") --}}
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="stopContactModal" tabindex="-1" role="dialog" aria-labelledby="stopContactLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="stopContactLabel"><i class="fa fa-user-plus"></i> {{ __('Add Contact') }} @if ($contact_truck_stop_name) to {{ $contact_truck_stop_name }} @endif <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="storeContact()">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                    <input type="text" class="form-control" wire:model.defer="contact_name" placeholder="{{ __('Name') }}" required>
                                    @error('contact_name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('Surname') }}</label>
                                    <input type="text" class="form-control" wire:model.defer="contact_surname" placeholder="{{ __('Surname') }}">
                                    @error('contact_surname') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('Phone Number') }}</label>
                                    <input type="text" class="form-control" wire:model.defer="contact_phonenumber" placeholder="{{ __('Phone number') }}">
                                    @error('contact_phonenumber') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control" wire:model.defer="contact_email" placeholder="Email">
                                    @error('contact_email') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>{{ __('Department / Role') }}</label>
                            <input type="text" class="form-control" wire:model.defer="contact_department" placeholder="{{ __('e.g. Manager, Security') }}">
                            @error('contact_department') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                        <small class="text-muted">{{ __('Phone number or email is required.') }}</small>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="storeContact"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

