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
                                <a href="" data-toggle="modal" data-target="#sheq_riskModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Risk') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                            <div class="row" style="margin-bottom:10px">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" placeholder="{{ __('Search hazards/risks...') }}" wire:model.debounce.500ms="search">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" wire:model="category_filter">
                                        <option value="">{{ __('All Categories') }}</option>
                                        <option value="safety">{{ __('Safety') }}</option>
                                        <option value="health">{{ __('Health') }}</option>
                                        <option value="environment">{{ __('Environment') }}</option>
                                        <option value="quality">{{ __('Quality') }}</option>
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
                                    <select class="form-control" wire:model="top_filter">
                                        <option value="">{{ __('All Risks') }}</option>
                                        <option value="1">{{ __('Top Risks Only') }}</option>
                                        <option value="0">{{ __('Non-Top Risks') }}</option>
                                    </select>
                                </div>
                            </div>

                            <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Category') }}</th>
                                    <th class="th-sm">{{ __('Hazard / Aspect') }}</th>
                                    <th class="th-sm">{{ __('Risk / Impact') }}</th>
                                    <th class="th-sm">{{ __('Department') }}</th>
                                    <th class="th-sm">{{ __('Rating') }}</th>
                                    <th class="th-sm">{{ __('Residual') }}</th>
                                    <th class="th-sm">{{ __('Controls') }}</th>
                                    <th class="th-sm">{{ __('Top Risk') }}</th>
                                    <th class="th-sm">{{ __('Action') }}</th>
                                  </tr>
                                </thead>
                                @if (isset($sheq_risks))
                                <tbody>
                                    @forelse ($sheq_risks as $sheq_risk)
                                  <tr wire:key="{{ '60f5cd-63-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($sheq_risk->id ?? '') }}">
                                    <td>{{ucwords($sheq_risk->category)}}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($sheq_risk->hazard, 60) }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($sheq_risk->risk, 60) }}</td>
                                    <td>{{$sheq_risk->department->name ?? '-'}}</td>
                                    <td>
                                        @php $band = $sheq_risk->ratingBand(); @endphp
                                        @if ($band == 'Critical')
                                            <span class="label label-danger">{{$sheq_risk->rating}} - Critical</span>
                                        @elseif ($band == 'High')
                                            <span class="label label-warning">{{$sheq_risk->rating}} - High</span>
                                        @elseif ($band == 'Medium')
                                            <span class="label label-info">{{$sheq_risk->rating}} - Medium</span>
                                        @elseif ($band == 'Low')
                                            <span class="label label-success">{{$sheq_risk->rating}} - Low</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @php $rband = $sheq_risk->residualRatingBand(); @endphp
                                        @if ($rband == 'Critical')
                                            <span class="label label-danger">{{$sheq_risk->residual_rating}}</span>
                                        @elseif ($rband == 'High')
                                            <span class="label label-warning">{{$sheq_risk->residual_rating}}</span>
                                        @elseif ($rband == 'Medium')
                                            <span class="label label-info">{{$sheq_risk->residual_rating}}</span>
                                        @elseif ($rband == 'Low')
                                            <span class="label label-success">{{$sheq_risk->residual_rating}}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        {{$sheq_risk->controls->count()}}
                                        @if ($sheq_risk->controls->where('is_critical',1)->count())
                                            <span class="label label-primary">{{$sheq_risk->controls->where('is_critical',1)->count()}} Critical</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($sheq_risk->is_top_risk)
                                            <span class="label label-danger">{{ __('Top Risk') }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#" wire:click.prevent="controls({{$sheq_risk->id}})"><i class="fa fa-shield color-primary"></i> {{ __('Controls') }}</a></li>
                                                <li><a href="#" wire:click="edit({{$sheq_risk->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" wire:click.prevent="delete({{$sheq_risk->id}})"><i class="fa fa-trash color-danger"></i> {{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="9">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Risks Found ....') }}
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
                                    @if (isset($sheq_risks))
                                        {{ $sheq_risks->links() }}
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="sheq_riskDeleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                <center> <strong>{{ __('Are you sure you want to delete this Risk and its controls?') }}</strong> </center>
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_riskModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-plus"></i> {{ __('Add Risk') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    @include('livewire.sheq-risks.form')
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_riskEditModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-edit"></i> {{ __('Edit Risk') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <input type="hidden" wire:model="sheq_risk_id">
                <div class="modal-body">
                    @include('livewire.sheq-risks.form')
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_riskControlsModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-75" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-shield-alt"></i> {{ __('Risk Controls') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <div class="modal-body">
                    <table class="table table-striped table-bordered table-sm" width="100%">
                        <thead>
                            <tr>
                                <th>{{ __('Control') }}</th>
                                <th>{{ __('Hierarchy') }}</th>
                                <th>{{ __('Critical') }}</th>
                                <th>{{ __('Effectiveness') }}</th>
                                <th>{{ __('Last Evaluated') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($current_controls as $control)
                                <tr wire:key="{{ '60f5cd-232-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($control->id ?? '') }}">
                                    <td>{{$control->description}}</td>
                                    <td>{{ucwords($control->hierarchy)}}</td>
                                    <td>
                                        @if ($control->is_critical)
                                            <span class="label label-primary">{{ __('Critical Control') }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($control->effectiveness == 'effective')
                                            <span class="label label-success">{{ __('Effective') }}</span>
                                        @elseif ($control->effectiveness == 'partially_effective')
                                            <span class="label label-warning">{{ __('Partially Effective') }}</span>
                                        @elseif ($control->effectiveness == 'not_effective')
                                            <span class="label label-danger">{{ __('Not Effective') }}</span>
                                        @else
                                            <span class="label label-default">{{ __('Not Evaluated') }}</span>
                                        @endif
                                    </td>
                                    <td>{{$control->last_evaluated ? \Carbon\Carbon::parse($control->last_evaluated)->format('d M Y') : '-'}}</td>
                                    <td>
                                        <div class="btn-group btn-group-xs">
                                            <button type="button" class="btn btn-success btn-xs" wire:click="evaluateControl({{$control->id}},'effective')" title="{{ __('Mark Effective') }}"><i class="fa fa-check"></i></button>
                                            <button type="button" class="btn btn-warning btn-xs" wire:click="evaluateControl({{$control->id}},'partially_effective')" title="{{ __('Mark Partially Effective') }}"><i class="fa fa-adjust"></i></button>
                                            <button type="button" class="btn btn-danger btn-xs" wire:click="evaluateControl({{$control->id}},'not_effective')" title="{{ __('Mark Not Effective') }}"><i class="fa fa-times"></i></button>
                                            <button type="button" class="btn btn-default btn-xs" wire:click="deleteControl({{$control->id}})" title="{{ __('Delete') }}"><i class="fa fa-trash color-danger"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6"><center>{{ __('No controls recorded for this risk yet.') }}</center></td></tr>
                            @endforelse
                        </tbody>
                    </table>

                    <hr>
                    <h5><strong>{{ __('Add Control') }}</strong></h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Control Description') }}<span class="required" style="color: red">*</span></label>
                                <textarea class="form-control" wire:model.debounce.300ms="control_description" rows="2"></textarea>
                                @error('control_description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>{{ __('Hierarchy of Control') }}</label>
                                <select class="form-control" wire:model.debounce.300ms="control_hierarchy">
                                    <option value="elimination">{{ __('Elimination') }}</option>
                                    <option value="substitution">{{ __('Substitution') }}</option>
                                    <option value="engineering">{{ __('Engineering') }}</option>
                                    <option value="administrative">{{ __('Administrative') }}</option>
                                    <option value="ppe">{{ __('PPE') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>{{ __('Critical Control?') }}</label>
                                <select class="form-control" wire:model.debounce.300ms="control_is_critical">
                                    <option value="0">{{ __('No') }}</option>
                                    <option value="1">{{ __('Yes') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn bg-success btn-rounded" wire:click="storeControl()"><i class="fa fa-plus"></i> {{ __('Add Control') }}</button>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
