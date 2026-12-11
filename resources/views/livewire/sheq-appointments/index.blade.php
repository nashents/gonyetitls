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
                                <a href="" data-toggle="modal" data-target="#sheq_appointmentModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Appointment') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                            <div class="row" style="margin-bottom:10px">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" placeholder="{{ __('Search...') }}" wire:model.debounce.500ms="search">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="type_filter">
                                        <option value="">{{ __('All Types') }}</option>
                                        <option value="statutory">{{ __('Statutory / Legal') }}</option>
                                        <option value="functional">{{ __('Functional') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="department_filter">
                                        <option value="">{{ __('All Departments') }}</option>
                                        @foreach ($departments as $department)
                                            <option value="{{$department->id}}">{{$department->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="status_filter">
                                        <option value="">{{ __('All Statuses') }}</option>
                                        <option value="active">{{ __('Active') }}</option>
                                        <option value="expired">{{ __('Expired') }}</option>
                                        <option value="revoked">{{ __('Revoked') }}</option>
                                    </select>
                                </div>
                            </div>

                            <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Appointee') }}</th>
                                    <th class="th-sm">{{ __('Appointment Title') }}</th>
                                    <th class="th-sm">{{ __('Type') }}</th>
                                    <th class="th-sm">{{ __('Department') }}</th>
                                    <th class="th-sm">{{ __('Appointed By') }}</th>
                                    <th class="th-sm">{{ __('Start') }}</th>
                                    <th class="th-sm">{{ __('Expiry') }}</th>
                                    <th class="th-sm">{{ __('Status') }}</th>
                                    <th class="th-sm">{{ __('Action') }}</th>
                                  </tr>
                                </thead>
                                @if (isset($sheq_appointments))
                                <tbody>
                                    @forelse ($sheq_appointments as $appointment)
                                  <tr wire:key="{{ '94828e-62-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($appointment->id ?? '') }}">
                                    <td>{{$appointment->employee ? $appointment->employee->name.' '.$appointment->employee->surname : '-'}}</td>
                                    <td>{{$appointment->title}}</td>
                                    <td>
                                        @if ($appointment->type == 'statutory')
                                            <span class="label label-primary">{{ __('Statutory') }}</span>
                                        @else
                                            <span class="label label-default">{{ __('Functional') }}</span>
                                        @endif
                                    </td>
                                    <td>{{$appointment->department->name ?? '-'}}</td>
                                    <td>{{$appointment->appointed_by ? $appointment->appointed_by->name.' '.$appointment->appointed_by->surname : '-'}}</td>
                                    <td>{{$appointment->start_date ? \Carbon\Carbon::parse($appointment->start_date)->format('d M Y') : '-'}}</td>
                                    <td>
                                        {{$appointment->expiry_date ? \Carbon\Carbon::parse($appointment->expiry_date)->format('d M Y') : '-'}}
                                        @if ($appointment->isExpired() && $appointment->status == 'active')
                                            <span class="label label-danger">{{ __('Expired') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($appointment->status == 'active')
                                            <span class="label label-success">{{ __('Active') }}</span>
                                        @elseif ($appointment->status == 'revoked')
                                            <span class="label label-danger">{{ __('Revoked') }}</span>
                                        @else
                                            <span class="label label-default">{{ucwords($appointment->status)}}</span>
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#" wire:click="edit({{$appointment->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" wire:click.prevent="delete({{$appointment->id}})"><i class="fa fa-trash color-danger"></i> {{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="9">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Appointments Found ....') }}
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
                                    @if (isset($sheq_appointments))
                                        {{ $sheq_appointments->links() }}
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="sheq_appointmentDeleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                <center> <strong>{{ __('Are you sure you want to delete this Appointment?') }}</strong> </center>
                </div>
                <form wire:submit.prevent="destroy()" >
                <div class="modal-footer no-border">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-black btn-wide btn-rounded" ><i class="fa fa-trash"></i>{{ __('Delete') }}</button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_appointmentModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-plus"></i> {{ __('Add Appointment') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    @include('livewire.sheq-appointments.form')
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_appointmentEditModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-edit"></i> {{ __('Edit Appointment') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <input type="hidden" wire:model="sheq_appointment_id">
                <div class="modal-body">
                    @include('livewire.sheq-appointments.form')
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

</div>
