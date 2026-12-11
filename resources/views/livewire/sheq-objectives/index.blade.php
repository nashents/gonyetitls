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
                                <a href="" data-toggle="modal" data-target="#sheq_objectiveModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Objective') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                            <div class="row" style="margin-bottom:10px">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" placeholder="{{ __('Search objectives...') }}" wire:model.debounce.500ms="search">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="year_filter">
                                        <option value="">{{ __('All Years') }}</option>
                                        @foreach ($years as $y)
                                            <option value="{{$y}}">{{$y}}</option>
                                        @endforeach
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
                                        <option value="open">{{ __('Open') }}</option>
                                        <option value="on_track">{{ __('On Track') }}</option>
                                        <option value="at_risk">{{ __('At Risk') }}</option>
                                        <option value="achieved">{{ __('Achieved') }}</option>
                                        <option value="not_achieved">{{ __('Not Achieved') }}</option>
                                    </select>
                                </div>
                            </div>

                            <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Year') }}</th>
                                    <th class="th-sm">{{ __('Category') }}</th>
                                    <th class="th-sm">{{ __('Objective') }}</th>
                                    <th class="th-sm">{{ __('KPI') }}</th>
                                    <th class="th-sm">{{ __('Baseline') }}</th>
                                    <th class="th-sm">{{ __('Target') }}</th>
                                    <th class="th-sm">{{ __('Department') }}</th>
                                    <th class="th-sm">{{ __('Due') }}</th>
                                    <th class="th-sm">{{ __('Progress') }}</th>
                                    <th class="th-sm">{{ __('Status') }}</th>
                                    <th class="th-sm">{{ __('Action') }}</th>
                                  </tr>
                                </thead>
                                @if (isset($sheq_objectives))
                                <tbody>
                                    @forelse ($sheq_objectives as $objective)
                                  <tr wire:key="{{ '7f9da3-67-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($objective->id ?? '') }}">
                                    <td>{{$objective->year}}</td>
                                    <td>{{ucwords($objective->category)}}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($objective->objective, 70) }}</td>
                                    <td>{{$objective->kpi}}</td>
                                    <td>{{$objective->baseline}}</td>
                                    <td>{{$objective->target}}</td>
                                    <td>{{$objective->department->name ?? '-'}}</td>
                                    <td>{{$objective->due_date ? \Carbon\Carbon::parse($objective->due_date)->format('d M Y') : '-'}}</td>
                                    <td>
                                        <div class="progress" style="margin-bottom:0; min-width:80px">
                                            <div class="progress-bar {{$objective->progress >= 100 ? 'progress-bar-success' : ($objective->progress >= 50 ? 'progress-bar-info' : 'progress-bar-warning')}}" role="progressbar" style="width: {{$objective->progress}}%; min-width:30px">
                                                {{$objective->progress}}%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($objective->status == 'achieved')
                                            <span class="label label-success">{{ __('Achieved') }}</span>
                                        @elseif ($objective->status == 'at_risk')
                                            <span class="label label-danger">{{ __('At Risk') }}</span>
                                        @elseif ($objective->status == 'on_track')
                                            <span class="label label-info">{{ __('On Track') }}</span>
                                        @elseif ($objective->status == 'not_achieved')
                                            <span class="label label-danger">{{ __('Not Achieved') }}</span>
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
                                                <li><a href="#" wire:click.prevent="progress({{$objective->id}})"><i class="fa fa-line-chart color-primary"></i> {{ __('Update Progress') }}</a></li>
                                                <li><a href="#" wire:click="edit({{$objective->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" wire:click.prevent="delete({{$objective->id}})"><i class="fa fa-trash color-danger"></i> {{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="11">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Objectives Found ....') }}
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
                                    @if (isset($sheq_objectives))
                                        {{ $sheq_objectives->links() }}
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="sheq_objectiveDeleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                <center> <strong>{{ __('Are you sure you want to delete this Objective?') }}</strong> </center>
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_objectiveModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-plus"></i> {{ __('Add Objective') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    @include('livewire.sheq-objectives.form')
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_objectiveEditModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-edit"></i> {{ __('Edit Objective') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <input type="hidden" wire:model="sheq_objective_id">
                <div class="modal-body">
                    @include('livewire.sheq-objectives.form')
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_objectiveProgressModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-chart-line"></i> {{ __('Update Progress') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="storeProgress()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="update_date" required>
                                @error('update_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Progress (%)') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" min="0" max="100" class="form-control" wire:model.debounce.300ms="update_progress" required>
                                @error('update_progress') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>{{ __('Comment / Evidence') }}</label>
                                <textarea class="form-control" wire:model.debounce.300ms="update_comment" cols="30" rows="3"></textarea>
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
