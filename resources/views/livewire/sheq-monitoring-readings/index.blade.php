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
                                <a href="" data-toggle="modal" data-target="#sheq_monitoring_readingModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Reading') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                            <div class="row" style="margin-bottom:10px">
                                <div class="col-md-4">
                                    <select class="form-control" wire:model="parameter_filter">
                                        <option value="">{{ __('All Parameters') }}</option>
                                        @foreach ($parameters as $parameter)
                                            <option value="{{$parameter->id}}">{{$parameter->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-control" wire:model="department_filter">
                                        <option value="">{{ __('All Departments') }}</option>
                                        @foreach ($departments as $department)
                                            <option value="{{$department->id}}">{{$department->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-control" wire:model="breach_filter">
                                        <option value="">{{ __('All Readings') }}</option>
                                        <option value="1">{{ __('Limit Breaches Only') }}</option>
                                        <option value="0">{{ __('Within Limits Only') }}</option>
                                    </select>
                                </div>
                            </div>

                            <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Date') }}</th>
                                    <th class="th-sm">{{ __('Parameter') }}</th>
                                    <th class="th-sm">{{ __('Department') }}</th>
                                    <th class="th-sm">{{ __('Value') }}</th>
                                    <th class="th-sm">{{ __('Limit') }}</th>
                                    <th class="th-sm">{{ __('Compliance') }}</th>
                                    <th class="th-sm">{{ __('Comments') }}</th>
                                    <th class="th-sm">{{ __('Action') }}</th>
                                  </tr>
                                </thead>
                                @if (isset($sheq_monitoring_readings))
                                <tbody>
                                    @forelse ($sheq_monitoring_readings as $reading)
                                  <tr wire:key="{{ 'edea71-58-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($reading->id ?? '') }}">
                                    <td>{{$reading->reading_date ? \Carbon\Carbon::parse($reading->reading_date)->format('d M Y') : '-'}}</td>
                                    <td>{{$reading->parameter->name ?? '-'}}</td>
                                    <td>{{$reading->department->name ?? '-'}}</td>
                                    <td>{{$reading->value + 0}} {{$reading->parameter->unit ?? ''}}</td>
                                    <td>
                                        @if ($reading->parameter && $reading->parameter->limit_value)
                                            {{$reading->parameter->limit_type == 'min' ? 'Min' : 'Max'}} {{$reading->parameter->limit_value}}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($reading->breach)
                                            <span class="label label-danger">{{ __('Limit Breached') }}</span>
                                        @else
                                            <span class="label label-success">{{ __('Within Limit') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ \Illuminate\Support\Str::limit($reading->comments, 60) }}</td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#" wire:click="edit({{$reading->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" wire:click.prevent="delete({{$reading->id}})"><i class="fa fa-trash color-danger"></i> {{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="8">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Readings Found ....') }}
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
                                    @if (isset($sheq_monitoring_readings))
                                        {{ $sheq_monitoring_readings->links() }}
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="sheq_monitoring_readingDeleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                <center> <strong>{{ __('Are you sure you want to delete this Reading?') }}</strong> </center>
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_monitoring_readingModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-plus"></i> {{ __('Record Reading') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    @include('livewire.sheq-monitoring-readings.form')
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_monitoring_readingEditModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-edit"></i> {{ __('Edit Reading') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <input type="hidden" wire:model="sheq_monitoring_reading_id">
                <div class="modal-body">
                    @include('livewire.sheq-monitoring-readings.form')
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
