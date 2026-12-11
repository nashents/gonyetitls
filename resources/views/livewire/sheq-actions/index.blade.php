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
                                <a href="" data-toggle="modal" data-target="#sheq_actionModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Action') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                            <div class="row" style="margin-bottom:10px">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" placeholder="{{ __('Search actions...') }}" wire:model.debounce.500ms="search">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="status_filter">
                                        <option value="">{{ __('All Statuses') }}</option>
                                        <option value="open">{{ __('Open') }}</option>
                                        <option value="in_progress">{{ __('In Progress') }}</option>
                                        <option value="completed">{{ __('Completed') }}</option>
                                        <option value="verified">{{ __('Verified') }}</option>
                                        <option value="overdue">{{ __('Overdue') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="source_filter">
                                        <option value="">{{ __('All Sources') }}</option>
                                        <option value="audit">{{ __('Audit') }}</option>
                                        <option value="incident">{{ __('Incident') }}</option>
                                        <option value="inspection">{{ __('Inspection') }}</option>
                                        <option value="drill">{{ __('Emergency Drill') }}</option>
                                        <option value="meeting">{{ __('Meeting') }}</option>
                                        <option value="risk_assessment">{{ __('Risk Assessment') }}</option>
                                        <option value="non_conformity">{{ __('Non-Conformity') }}</option>
                                        <option value="hygiene_survey">{{ __('Hygiene Survey') }}</option>
                                        <option value="change">{{ __('Change Management') }}</option>
                                        <option value="engagement">{{ __('Leadership Engagement') }}</option>
                                        <option value="management_review">{{ __('Management Review') }}</option>
                                        <option value="evaluation">{{ __('Compliance Evaluation') }}</option>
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
                                    <th class="th-sm">{{ __('Title') }}</th>
                                    <th class="th-sm">{{ __('Source') }}</th>
                                    <th class="th-sm">{{ __('Department') }}</th>
                                    <th class="th-sm">{{ __('Responsible') }}</th>
                                    <th class="th-sm">{{ __('Priority') }}</th>
                                    <th class="th-sm">{{ __('Due Date') }}</th>
                                    <th class="th-sm">{{ __('Status') }}</th>
                                    <th class="th-sm">{{ __('Action') }}</th>
                                  </tr>
                                </thead>
                                @if (isset($sheq_actions))
                                <tbody>
                                    @forelse ($sheq_actions as $sheq_action)
                                  <tr wire:key="{{ 'c18678-75-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($sheq_action->id ?? '') }}">
                                    <td>{{$sheq_action->action_number}}</td>
                                    <td>{{$sheq_action->title}}</td>
                                    <td>{{ucwords(str_replace('_',' ',$sheq_action->source))}}</td>
                                    <td>{{$sheq_action->department->name ?? '-'}}</td>
                                    <td>{{$sheq_action->employee ? $sheq_action->employee->name.' '.$sheq_action->employee->surname : '-'}}</td>
                                    <td>
                                        @if ($sheq_action->priority == 'high')
                                            <span class="label label-danger">{{ __('High') }}</span>
                                        @elseif ($sheq_action->priority == 'medium')
                                            <span class="label label-warning">{{ __('Medium') }}</span>
                                        @else
                                            <span class="label label-default">{{ __('Low') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{$sheq_action->due_date ? \Carbon\Carbon::parse($sheq_action->due_date)->format('d M Y') : '-'}}
                                        @if ($sheq_action->isOverdue())
                                            <span class="label label-danger">{{ __('Overdue') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($sheq_action->status == 'open')
                                            <span class="label label-default">{{ __('Open') }}</span>
                                        @elseif ($sheq_action->status == 'in_progress')
                                            <span class="label label-info">{{ __('In Progress') }}</span>
                                        @elseif ($sheq_action->status == 'completed')
                                            <span class="label label-primary">{{ __('Completed') }}</span>
                                        @elseif ($sheq_action->status == 'verified')
                                            <span class="label label-success">{{ __('Verified') }}
                                                @if($sheq_action->effectiveness)
                                                 - {{ucwords(str_replace('_',' ',$sheq_action->effectiveness))}}
                                                @endif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                @if (!in_array($sheq_action->status,['completed','verified']))
                                                    @if ($sheq_action->status == 'open')
                                                    <li><a href="#" wire:click.prevent="start({{$sheq_action->id}})"><i class="fa fa-play color-info"></i> {{ __('Start') }}</a></li>
                                                    @endif
                                                    <li><a href="#" wire:click.prevent="complete({{$sheq_action->id}})"><i class="fa fa-check color-success"></i> {{ __('Complete') }}</a></li>
                                                    <li><a href="#" wire:click.prevent="edit({{$sheq_action->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                @endif
                                                @if ($sheq_action->status == 'completed')
                                                    <li><a href="#" wire:click.prevent="verify({{$sheq_action->id}})"><i class="fa fa-check-square color-primary"></i> {{ __('Verify Effectiveness') }}</a></li>
                                                @endif
                                                <li><a href="#" wire:click.prevent="delete({{$sheq_action->id}})"><i class="fa fa-trash color-danger"></i> {{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="9">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Actions Found ....') }}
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
                                    @if (isset($sheq_actions))
                                        {{ $sheq_actions->links() }}
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="sheq_actionDeleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                <center> <strong>{{ __('Are you sure you want to delete this Action?') }}</strong> </center>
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_actionModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Action') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    @include('livewire.sheq-actions.form')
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_actionEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Action') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <input type="hidden" wire:model="sheq_action_id">
                <div class="modal-body">
                    @include('livewire.sheq-actions.form')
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_actionCompleteModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-check"></i> {{ __('Complete Action') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="saveComplete()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Completion Date') }}<span class="required" style="color: red">*</span></label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="completed_date" required>
                                @error('completed_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Completion Notes / Evidence') }}</label>
                                <textarea class="form-control" wire:model.debounce.300ms="completion_notes" cols="30" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-check"></i>{{ __('Complete') }}</button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_actionVerifyModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-check-square"></i> {{ __('Verify Action Effectiveness') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="saveVerify()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Effectiveness') }}<span class="required" style="color: red">*</span></label>
                                <select class="form-control" wire:model.debounce.300ms="effectiveness" required>
                                    <option value="">{{ __('Select Option') }}</option>
                                    <option value="effective">{{ __('Effective') }}</option>
                                    <option value="partially_effective">{{ __('Partially Effective') }}</option>
                                    <option value="not_effective">{{ __('Not Effective (Re-open)') }}</option>
                                </select>
                                @error('effectiveness') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Review Notes') }}</label>
                                <textarea class="form-control" wire:model.debounce.300ms="effectiveness_notes" cols="30" rows="3"></textarea>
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
