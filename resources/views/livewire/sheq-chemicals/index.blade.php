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
                                <a href="" data-toggle="modal" data-target="#sheq_chemicalModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Chemical') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                            <div class="row" style="margin-bottom:10px">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" placeholder="{{ __('Search chemicals...') }}" wire:model.debounce.500ms="search">
                                </div>
                                <div class="col-md-4">
                                    <select class="form-control" wire:model="hazard_filter">
                                        <option value="">{{ __('All Hazard Classes') }}</option>
                                        <option value="flammable">{{ __('Flammable') }}</option>
                                        <option value="corrosive">{{ __('Corrosive') }}</option>
                                        <option value="toxic">{{ __('Toxic') }}</option>
                                        <option value="oxidising">{{ __('Oxidising') }}</option>
                                        <option value="explosive">{{ __('Explosive') }}</option>
                                        <option value="compressed_gas">{{ __('Compressed Gas') }}</option>
                                        <option value="health_hazard">{{ __('Health Hazard') }}</option>
                                        <option value="environmental_hazard">{{ __('Environmental Hazard') }}</option>
                                        <option value="irritant">{{ __('Irritant') }}</option>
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
                            </div>

                            <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Name') }}</th>
                                    <th class="th-sm">{{ __('Hazard Class') }}</th>
                                    <th class="th-sm">{{ __('Supplier') }}</th>
                                    <th class="th-sm">{{ __('Department') }}</th>
                                    <th class="th-sm">{{ __('Storage') }}</th>
                                    <th class="th-sm">{{ __('SDS') }}</th>
                                    <th class="th-sm">{{ __('Bunded') }}</th>
                                    <th class="th-sm">{{ __('Spill Kit') }}</th>
                                    <th class="th-sm">{{ __('Status') }}</th>
                                    <th class="th-sm">{{ __('Action') }}</th>
                                  </tr>
                                </thead>
                                @if (isset($sheq_chemicals))
                                <tbody>
                                    @forelse ($sheq_chemicals as $chemical)
                                  <tr wire:key="{{ '6cb874-62-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($chemical->id ?? '') }}">
                                    <td>{{$chemical->name}} @if($chemical->trade_name)<br><small>{{$chemical->trade_name}}</small>@endif</td>
                                    <td>{{ucwords(str_replace('_',' ',$chemical->hazard_class))}}</td>
                                    <td>{{$chemical->supplier}}</td>
                                    <td>{{$chemical->department->name ?? '-'}}</td>
                                    <td>{{$chemical->storage_location}}</td>
                                    <td>
                                        @if ($chemical->sds_available)
                                            <span class="label label-success">{{ __('Available') }}</span>
                                        @else
                                            <span class="label label-danger">{{ __('Missing') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($chemical->storage_bunded)
                                            <span class="label label-success">{{ __('Yes') }}</span>
                                        @else
                                            <span class="label label-default">{{ __('No') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($chemical->spill_kit_available)
                                            <span class="label label-success">{{ __('Yes') }}</span>
                                        @else
                                            <span class="label label-default">{{ __('No') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ucwords(str_replace('_',' ',$chemical->status))}}</td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#" wire:click="edit({{$chemical->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" wire:click.prevent="delete({{$chemical->id}})"><i class="fa fa-trash color-danger"></i> {{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="10">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Chemicals Found ....') }}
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
                                    @if (isset($sheq_chemicals))
                                        {{ $sheq_chemicals->links() }}
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="sheq_chemicalDeleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                <center> <strong>{{ __('Are you sure you want to delete this Chemical?') }}</strong> </center>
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_chemicalModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-plus"></i> {{ __('Add Chemical') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    @include('livewire.sheq-chemicals.form')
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="sheq_chemicalEditModal" tabindex="-1" role="dialog" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-edit"></i> {{ __('Edit Chemical') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <input type="hidden" wire:model="sheq_chemical_id">
                <div class="modal-body">
                    @include('livewire.sheq-chemicals.form')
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
