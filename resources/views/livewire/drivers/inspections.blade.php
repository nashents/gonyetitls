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
                    </div>
                    <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                        {{-- <div class="col-md-3" style="float: right; padding-right:0px">
                            <div class="form-group">
                                <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="Search drivers...">
                            </div>
                        </div> --}}
                        <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Inspection#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Date') }}
                                    </th>
                                    <th class="th-sm">{{ __('CheckedBy') }}
                                    </th>
                                    <th class="th-sm">{{ __('DrivenBy') }}
                                    </th>
                                    <th class="th-sm">{{ __('Inpection For') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if ($checklists->count()>0)
                                <tbody>
                                    @foreach ($checklists as $checklist)
                                  <tr wire:key="{{ 'cbceb2-39-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($checklist->id ?? '') }}">
                                    <td>{{$checklist->checklist_number}}</td>
                                    <td>{{$checklist->date}}</td>
                                    <td>{{$checklist->user ? $checklist->user->name : ""}} {{$checklist->user ? $checklist->user->surname : ""}}</td>
                                    <td>
                                        @if ($checklist->employee)
                                        {{$checklist->employee ? $checklist->employee->name : ""}} {{$checklist->employee ? $checklist->employee->surname : ""}}        
                                        @elseif($checklist->driver)
                                        {{$checklist->driver->employee ? $checklist->driver->employee->name : ""}} {{$checklist->driver->employee ? $checklist->driver->employee->surname : ""}}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($checklist->horse)
                                        {{$checklist->horse->registration_number}} | {{$checklist->horse->horse_make ? $checklist->horse->horse_make->name : ""}} {{$checklist->horse->horse_model ? $checklist->horse->horse_model->name : ""}} 
                                        @elseif($checklist->vehicle)
                                        {{$checklist->vehicle->registration_number}} | {{$checklist->vehicle->vehicle_make ? $checklist->vehicle->vehicle_make->name : ""}} {{$checklist->vehicle->vehicle_model ? $checklist->vehicle->vehicle_model->name : ""}} 
                                        @elseif ($checklist->trailer)
                                        {{$checklist->trailer ? $checklist->trailer->registration_number : ""}} | {{$checklist->trailer ? $checklist->trailer->make : ""}} {{$checklist->trailer ? $checklist->trailer->model : ""}} 
                                        @endif
                                        
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{ route('checklists.show', $checklist->id) }}" ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                <li><a href="#"  wire:click="edit({{$checklist->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#checklistDeleteModal{{ $checklist->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('checklists.delete')
                                </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                              </table>

                               <nav class="text-center" style="float: right">
                                <ul class="pagination rounded-corners">
                                    @if (isset($recoveries))
                                        {{ $recoveries->links() }} 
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
</div>
