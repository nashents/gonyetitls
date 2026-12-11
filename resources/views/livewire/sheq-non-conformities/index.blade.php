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
                                <a href="" data-toggle="modal" data-target="#sheq_non_conformityModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Non-Conformity') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                            <div class="row" style="margin-bottom:10px">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" placeholder="{{ __('Search...') }}" wire:model.debounce.500ms="search">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="status_filter">
                                        <option value="">{{ __('All Statuses') }}</option>
                                        <option value="open">{{ __('Open') }}</option>
                                        <option value="investigation">{{ __('Under Investigation') }}</option>
                                        <option value="actions">{{ __('Actions In Progress') }}</option>
                                        <option value="closed">{{ __('Closed') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="source_filter">
                                        <option value="">{{ __('All Sources') }}</option>
                                        <option value="audit">{{ __('Audit') }}</option>
                                        <option value="inspection">{{ __('Inspection') }}</option>
                                        <option value="incident">{{ __('Incident') }}</option>
                                        <option value="customer_complaint">{{ __('Customer Complaint') }}</option>
                                        <option value="contractor">{{ __('Contractor') }}</option>
                                        <option value="process">{{ __('Process / Product') }}</option>
                                        <option value="stop_and_fix">{{ __('Stop & Fix / Stop Note') }}</option>
                                        <option value="other">{{ __('Other') }}</option>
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
                            </div>

                            <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Number') }}</th>
                                    <th class="th-sm">{{ __('Source') }}</th>
                                    <th class="th-sm">{{ __('Department') }}</th>
                                    <th class="th-sm">{{ __('Raised') }}</th>
                                    <th class="th-sm">{{ __('Description') }}</th>
                                    <th class="th-sm">{{ __('Class') }}</th>
                                    <th class="th-sm">{{ __('Actions') }}</th>
                                    <th class="th-sm">{{ __('Status') }}</th>
                                    <th class="th-sm">{{ __('Action') }}</th>
                                  </tr>
                                </thead>
                                @if (isset($sheq_non_conformities))
                                <tbody>
                                    @forelse ($sheq_non_conformities as $nc)
                                  <tr wire:key="{{ '45cfcf-69-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($nc->id ?? '') }}">
                                    <td>{{$nc->nc_number}}</td>
                                    <td>{{ucwords(str_replace('_',' ',$nc->source))}}</td>
                                    <td>{{$nc->department->name ?? '-'}}</td>
                                    <td>{{$nc->date_raised ? \Carbon\Carbon::parse($nc->date_raised)->format('d M Y') : '-'}}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($nc->description, 80) }}</td>
                                    <td>
                                        @if ($nc->classification == 'major')
                                            <span class="label label-danger">{{ __('Major') }}</span>
                                        @elseif ($nc->classification == 'minor')
                                            <span class="label label-warning">{{ __('Minor') }}</span>
                                        @else
                                            <span class="label label-default">{{ __('Observation') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{$nc->actions->count()}}
                                        @if ($nc->actions->whereNotIn('status',['completed','verified'])->count())
                                            <span class="label label-warning">{{$nc->actions->whereNotIn('status',['completed','verified'])->count()}} Open</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($nc->status == 'closed')
                                            <span class="label label-success">{{ __('Closed') }}</span>
                                        @elseif ($nc->status == 'actions')
                                            <span class="label label-info">{{ __('Actions In Progress') }}</span>
                                        @elseif ($nc->status == 'investigation')
                                            <span class="label label-primary">{{ __('Under Investigation') }}</span>
                                        @else
                                            <span class="label label-default">{{ __('Open') }}</span>
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#" wire:click.prevent="raiseAction({{$nc->id}})"><i class="fa fa-tasks color-primary"></i> {{ __('Raise Corrective Action') }}</a></li>
                                                <li><a href="#" wire:click="edit({{$nc->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit / Investigate') }}</a></li>
                                                <li><a href="#" wire:click.prevent="delete({{$nc->id}})"><i class="fa fa-trash color-danger"></i> {{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="9">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Non-Conformities Found ....') }}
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
                                    @if (isset($sheq_non_conformities))
                                        {{ $sheq_non_conformities->links() }}
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="sheq_non_conformityDeleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                <center> <strong>{{ __('Are you sure you want to delete this Non-Conformity?') }}</strong> </center>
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_non_conformityModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-plus"></i> {{ __('Raise Non-Conformity') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    @include('livewire.sheq-non-conformities.form')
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_non_conformityEditModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-edit"></i> {{ __('Edit / Investigate Non-Conformity') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <input type="hidden" wire:model="sheq_non_conformity_id">
                <div class="modal-body">
                    @include('livewire.sheq-non-conformities.form')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>{{ __('Effectiveness Review (on closure)') }}</label>
                                <textarea class="form-control" wire:model.debounce.300ms="effectiveness_review" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="ncActionModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-tasks"></i> {{ __('Raise Corrective Action') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="storeAction()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Title') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="action_title" required>
                                @error('action_title') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Responsible Person') }}<span class="required" style="color: red">*</span></label>
                                <select class="form-control" wire:model.debounce.300ms="action_employee_id" required>
                                    <option value="">{{ __('Select Option') }}</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                                    @endforeach
                                </select>
                                @error('action_employee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Priority') }}</label>
                                <select class="form-control" wire:model.debounce.300ms="action_priority">
                                    <option value="low">{{ __('Low') }}</option>
                                    <option value="medium">{{ __('Medium') }}</option>
                                    <option value="high">{{ __('High') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Due Date') }}<span class="required" style="color: red">*</span></label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="action_due_date" required>
                                @error('action_due_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>{{ __('Description') }}</label>
                                <textarea class="form-control" wire:model.debounce.300ms="action_description" cols="30" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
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

</div>
