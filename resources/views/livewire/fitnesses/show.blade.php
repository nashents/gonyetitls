<div>
    <div class="row mt-30">
    
        <!-- /.col-md-3 -->

        <div class="col-md-10 col-md-offset-1" >

            <ul class="nav nav-tabs nav-justified" role="tablist">
                <li role="presentation" class="active"><a href="#basic" aria-controls="basic" role="tab" data-toggle="tab">{{ __('Reminder Details') }}</a></li>
            </ul>
            <div class="tab-content bg-white p-15">
                <div role="tabpanel" class="tab-pane active" id="basic">
                    <table class="table table-striped">

                        <tbody class="text-center line-height-35 ">

                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('CreatedBy') }}</th>
                                <td class="w-20 line-height-35">{{$fitness->user ? $fitness->user->name : ""}} {{$fitness->user ? $fitness->user->surname : ""}} </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('CreatedOn') }}</th>
                                <td class="w-20 line-height-35">{{$fitness->created_at }}</td>
                            </tr>
                            @if ($fitness->type)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Type') }}</th>
                                <td class="w-20 line-height-35">{{$fitness->type}}</td>
                            </tr>
                            @endif
                          
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Reminder') }}</th>
                                <td class="w-20 line-height-35">{{$fitness->reminder_item ? $fitness->reminder_item->name : ""}}</td>
                            </tr>
                                @if ($fitness->horse)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Reminder For') }}</th>
                                    <td class="w-20 line-height-35"> {{$fitness->horse->horse_make ? $fitness->horse->horse_make->name : ""}} {{$fitness->horse->horse_model ? $fitness->horse->horse_model->name : ""}} {{$fitness->horse ? $fitness->horse->registration_number : ""}}</td>
                                </tr>
                                @elseif ($fitness->vehicle)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Reminder For') }}</th>
                                    <td class="w-20 line-height-35"> {{$fitness->vehicle->vehicle_make ? $fitness->vehicle->vehicle_make->name : ""}} {{$fitness->vehicle->vehicle_model ? $fitness->vehicle->vehicle_model->name : ""}} {{$fitness->vehicle ? $fitness->vehicle->registration_number : ""}}</td>
                                </tr>
                                @elseif($fitness->trailer)  
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Reminder For') }}</th>
                                    <td class="w-20 line-height-35"> {{$fitness->trailer ? $fitness->trailer->registration_number : ""}}</td>
                                </tr>  
                                @elseif($fitness->employee)    
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Reminder For') }}</th>
                                    <td class="w-20 line-height-35"> {{$fitness->employee ? $fitness->employee->name : ""}} {{$fitness->employee ? $fitness->employee->surname : ""}}</td>
                                </tr>
                                @elseif($fitness->customer)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Reminder For') }}</th>
                                    <td class="w-20 line-height-35">{{ __('Customer:') }} <a href="{{ route('customers.show', $fitness->customer_id) }}">{{ $fitness->customer->name }}</a></td>
                                </tr>
                                @elseif($fitness->vendor)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Reminder For') }}</th>
                                    <td class="w-20 line-height-35">{{ __('Vendor:') }} <a href="{{ route('vendors.show', $fitness->vendor_id) }}">{{ $fitness->vendor->name }}</a></td>
                                </tr>
                                @endif
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Copied to') }}</th>
                                    <td class="w-20 line-height-35">
                                        @if ($copyRecipients->isEmpty())
                                            Nobody
                                        @else
                                            {{ $copyRecipients->map(fn ($c) => trim($c->name.' '.$c->surname).' <'.$c->email.'>')->implode(', ') }}
                                            @unless (\Illuminate\Support\Facades\DB::table('fitness_reminder_copy')->where('fitness_id', $fitness->id)->exists())
                                                <small class="text-muted">{{ __('(whole copy list)') }}</small>
                                            @endunless
                                        @endif
                                    </td>
                                </tr>
                                @if ($fitness->canNotifyContacts())
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Contacts emailed') }}</th>
                                    <td class="w-20 line-height-35">
                                        @if ($fitness->notify_contacts)
                                            @if (count($contactRecipients))
                                                Yes - {{ implode(', ', array_keys($contactRecipients)) }}
                                            @else
                                                <span class="text-warning">{{ __('Yes, but no contact email is on file') }}</span>
                                            @endif
                                        @else
                                            No
                                        @endif
                                    </td>
                                </tr>
                                @endif
                                
                                <tr>
                                    <th class="w-10 text-center line-height-35">Issued @</th>
                                    <td class="w-20 line-height-35">
                                            @if ((preg_match($pattern, $fitness->issued_at)) )
                                                On {{ \Carbon\Carbon::parse($fitness->issued_at)->format('d M Y g:i A')}}
                                            @else
                                                On {{$fitness->issued_at}}
                                            @endif  
                                    </td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('First Reminder') }}</th>
                                    <td class="w-20 line-height-35">
                                        @if ((preg_match($pattern, $fitness->first_reminder_at)) )
                                                On {{ \Carbon\Carbon::parse($fitness->first_reminder_at)->format('d M Y g:i A')}}
                                        @else
                                            On {{$fitness->first_reminder_at}}
                                        @endif  
                                     
                                        <span class="badge bg-{{$fitness->first_reminder_at_status == 1 ? "success" : "warning"}}">{{$fitness->first_reminder_at_status == 1 ? "Sent" : "Not Sent"}}</span></td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('2nd Reminder') }}</th>
                                    <td class="w-20 line-height-35">
                                        @if ((preg_match($pattern, $fitness->second_reminder_at)) )
                                            On {{ \Carbon\Carbon::parse($fitness->second_reminder_at)->format('d M Y g:i A')}}
                                        @else
                                            On {{$fitness->second_reminder_at}}
                                        @endif   
                                        <span class="badge bg-{{$fitness->second_reminder_at_status == 1 ? "success" : "warning"}}">{{$fitness->second_reminder_at_status == 1 ? "Sent" : "Not Sent"}}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('3rd Reminder') }}</th>
                                    <td class="w-20 line-height-35">
                                        @if ((preg_match($pattern, $fitness->third_reminder_at)) )
                                            On {{ \Carbon\Carbon::parse($fitness->third_reminder_at)->format('d M Y g:i A')}}
                                        @else
                                            On {{$fitness->third_reminder_at}}
                                        @endif  
                                        <span class="badge bg-{{$fitness->third_reminder_at_status == 1 ? "success" : "warning"}}">{{$fitness->third_reminder_at_status == 1 ? "Sent" : "Not Sent"}}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('4th Reminder') }}</th>
                                    <td class="w-20 line-height-35">
                                        @if ((preg_match($pattern, $fitness->fourth_reminder_at)) )
                                            On {{ \Carbon\Carbon::parse($fitness->fourth_reminder_at)->format('d M Y g:i A')}}
                                        @else
                                            On {{$fitness->fourth_reminder_at}}
                                        @endif  
                                        <span class="badge bg-{{$fitness->fourth_reminder_at_status == 1 ? "success" : "warning"}}">{{$fitness->fourth_reminder_at_status == 1 ? "Sent" : "Not Sent"}}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Expiry Date') }}</th>
                                    <td class="w-20 line-height-35">
                                        @if ((preg_match($pattern, $fitness->expires_at)) )
                                            On {{ \Carbon\Carbon::parse($fitness->expires_at)->format('d M Y g:i A')}}
                                        @else
                                            On {{$fitness->expires_at}}
                                        @endif  
                                    </td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Status') }}</th>
                                    <td class="w-20 line-height-35">
                                        @if ($fitness->expires_at >= now()->toDateTimeString())
                                        <span class="badge bg-success">{{ __('Valid') }}</span>
                                        @else
                                        <span class="badge bg-danger">{{ __('Expired') }}</span>        
                                        @endif
                                    </td>
                                   
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Closed') }}</th>
                                    <td class="w-20 line-height-35">
                                        @if ($fitness->closed == 0)
                                        <span class="badge bg-success">{{ __('Open') }}</span>
                                        @else
                                        <span class="badge bg-danger">{{ __('Closed') }}</span>        
                                        @endif
                                    </td>
                                   
                                </tr>
                                <tr>
                                    <th colspan="2">
                                        <div class="row">
                                            <center>
                                                @if ($fitness->closed == 0)
                                                    @if($fitness->document_id)<a href="#" wire:click="edit({{ $fitness->id }})" class="btn btn-default btn-rounded btn-wide" title="{{ __('Set from a document: update it on the document') }}"><i class="fa fa-lock"></i> {{ __('Edit on document') }}</a>@else<a href="#" wire:click="edit({{ $fitness->id }})"  class="btn btn-success border-primary btn-rounded btn-wide"><i class="fa fa-edit"></i>{{ __('Edit') }}</a>@endif
                                                    <a href="#" wire:click="close({{ $fitness->id }})"  class="btn btn-danger border-primary btn-rounded btn-wide"><i class="fa fa-remove"></i>{{ __('Close') }}</a>
                                                    @php
                                                        $expired = Carbon\Carbon::parse($fitness->expires_at)->lessThanOrEqualTo(now());
                                                    @endphp

                                                    <a href="#" @if($expired) disabled style="pointer-events:none; opacity:0.5;" @endif
                                                        wire:click="{{ $expired ? '' : 'snooze('.$fitness->id.')' }}"
                                                        class="btn btn-default border-primary btn-rounded btn-wide">
                                                        <i class="fa fa-bell"></i> {{ __('Snooze') }}
                                                    </a>
                                                @endif
                                               
                                            </center>
                                            
                                        </div>
                                    </th>
                                   
                                    
                                </tr>
                             
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="btn-group pull-right mt-10" >
                           <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                        </div>
                    </div>
                    </div>

            </div>
        </div>
        <!-- /.col-md-9 -->
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="fitnessEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-edit"></i> {{ __('Edit Reminder') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                    <div class="row">
                                @if ($fitness->horse)
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Horses') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchHorse" placeholder="{{ __('Search horse...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="horse_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Horse') }} </option>
                                                @foreach ($horses as $horse)
                                                    <option value="{{$horse->id}}">{{$horse->registration_number}} {{$horse->horse_make ? $horse->horse_make->name : ""}} {{$horse->horse_model ? $horse->horse_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('horse_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">{{ __('Reminder Item(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="reminder_item_id" class="form-control" required>
                                                <option value="">{{ __('Select Reminder') }}</option>
                                               @foreach ($reminder_items as $reminder_item)
                                                   <option value="{{ $reminder_item->id }}">{{ $reminder_item->name }}</option>
                                               @endforeach
                                            </select>
                                            <small>  <a href="{{ route('reminder_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Reminder Item') }}</a></small> 
                                            @error('reminder_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @elseif ($fitness->vehicle)
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchVehicle" placeholder="{{ __('Search vehicle...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="vehicle_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Vehicle') }} </option>
                                                @foreach ($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}">{{$vehicle->registration_number}} {{$vehicle->vehicle_make ? $vehicle->vehicle_make->name : ""}} {{$vehicle->vehicle_model ? $vehicle->vehicle_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('vehicle_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">{{ __('Reminder Item(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="reminder_item_id" class="form-control" required>
                                                <option value="">{{ __('Select Reminder') }}</option>
                                               @foreach ($reminder_items as $reminder_item)
                                                   <option value="{{ $reminder_item->id }}">{{ $reminder_item->name }}</option>
                                               @endforeach
                                            </select>
                                            <small>  <a href="{{ route('reminder_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Reminder Item') }}</a></small> 
                                            @error('reminder_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @elseif ($fitness->trailer)
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Trailers') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchTrailer" placeholder="{{ __('Search trailer...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="trailer_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Trailer') }}</option>
                                                @foreach ($trailers as $trailer)
                                                    <option value="{{$trailer->id}}">{{$trailer->registration_number}} {{$trailer->make}} {{$trailer->model}}</option>
                                                @endforeach
                                            </select>
                                            @error('trailer_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">{{ __('Reminder Item(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="reminder_item_id" class="form-control" required>
                                                <option value="">{{ __('Select Reminder') }}</option>
                                               @foreach ($reminder_items as $reminder_item)
                                                   <option value="{{ $reminder_item->id }}">{{ $reminder_item->name }}</option>
                                               @endforeach
                                            </select>
                                            <small>  <a href="{{ route('reminder_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Reminder Item') }}</a></small> 
                                            @error('reminder_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @elseif ($fitness->employee)
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Employees') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchEmployee" placeholder="{{ __('Search employee...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="employee_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Trailer') }}</option>
                                                @foreach ($employees as $employee)
                                                    <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                                                @endforeach
                                            </select>
                                            @error('employee_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">{{ __('Reminder Item(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="reminder_item_id" class="form-control" required>
                                                <option value="">{{ __('Select Reminder') }}</option>
                                               @foreach ($reminder_items as $reminder_item)
                                                   <option value="{{ $reminder_item->id }}">{{ $reminder_item->name }}</option>
                                               @endforeach
                                            </select>
                                            <small>  <a href="{{ route('reminder_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Reminder Item') }}</a></small> 
                                            @error('reminder_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @else 
                                <div class="form-group">
                                    <label for="name">{{ __('Reminder Item(s)') }}<span class="required" style="color: red">*</span></label>
                                    <select wire:model.debounce.300ms="reminder_item_id" class="form-control" required>
                                        <option value="">{{ __('Select Reminder') }}</option>
                                       @foreach ($reminder_items as $reminder_item)
                                           <option value="{{ $reminder_item->id }}">{{ $reminder_item->name }}</option>
                                       @endforeach
                                    </select>
                                    <small>  <a href="{{ route('reminder_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Reminder Item') }}</a></small> 
                                    @error('reminder_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                                @endif
                          
                      
                       
                    </div>
                    <div class="row">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="number">Issued@<span class="required" style="color: red">*</span></label>
                            <input type="datetime-local" class="form-control"  wire:model.debounce.300ms="issued_at" placeholder="{{ __('Issue Date') }}" required>
                            @error('issued_at') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="number">Expires@<span class="required" style="color: red">*</span></label>
                            <input type="datetime-local" class="form-control"  wire:model.debounce.300ms="expires_at" placeholder="{{ __('Expiry Date') }}" required>
                            @error('expires_at') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                        </div>
                @include('livewire.fitnesses.partials.copy-list')
                @if ($fitness->canNotifyContacts())
                    @include('livewire.fitnesses.partials.notify-contacts', ['recipients' => $contactRecipients, 'partyLabel' => $fitness->customer_id ? 'customer' : 'vendor'])
                @endif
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
