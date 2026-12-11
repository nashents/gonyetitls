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
                               
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ __('From') }}</span>
                                            <input type="date" wire:model.debounce.300ms="search_from"  class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-3" >
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ __('To') }}</span>
                                            <input type="date" wire:model.debounce.300ms="search_to"  class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-title">
                                <a href="#" data-toggle="modal" data-target="#trainingModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Training') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search trainings...') }}">
                                </div>
                            </div>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Participant') }}
                                    </th>
                                    <th class="th-sm">{{ __('Training Item') }}
                                    </th>
                                    <th class="th-sm">{{ __('When?') }}
                                    </th>
                                    <th class="th-sm">{{ __('Comments') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($trainings))
                                <tbody>
                                    @forelse ($trainings as $training)
                                  <tr wire:key="{{ 'dc3078-56-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($training->id ?? '') }}">
                                    <td>
                                        @if ($training->employee)
                                            {{$training->employee ? $training->employee->name : ""}}   {{$training->employee ? $training->employee->surname : ""}}
                                        @endif
                                        @if ($training->driver)
                                            {{$training->driver->employee ? $training->driver->employee->name : ""}}    {{$training->driver->employee ? $training->driver->employee->surname : ""}}
                                        @endif
                                    </td>
                                    <td>{{$training->training_item ? $training->training_item->name : ""}}</td>
                                    <td>
                                        @if (!$training->day_event)
                                            {{ \Carbon\Carbon::parse($training->from)->format('d M Y, H:i') }} - 
                                            {{ \Carbon\Carbon::parse($training->to)->format('d M Y, H:i') }}
                                        @else
                                            {{ \Carbon\Carbon::parse($training->date)->format('d M Y') }}
                                        @endif
                                    </td>
                                    <td>{{$training->comments}}</td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{ route('trainings.show', $training->id) }}" ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                <li><a href="#"  wire:click="edit({{$training->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#trainingDeleteModal{{ $training->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('trainings.delete')
                                </td>
                                  </tr>
                                 @empty
                                        <tr>
                                            <td colspan="6">
                                                <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                    {{ __('No Training Records Found ....') }}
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
                                        @if (isset($trainings) && $trainings->count()>0)
                                            {{ $trainings->links() }} 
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

  
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="trainingModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Training Record') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Employees') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="employee_id" class="form-control" required>
                                    <option value="">{{ __('Select Employee') }}</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                                    @endforeach
                                </select>
                                @error('employee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Training Item') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="training_item_id" class="form-control" required>
                                    <option value="">{{ __('Select Item') }}</option>
                                    @foreach ($training_items as $item)
                                        <option value="{{$item->id}}">{{$item->name}}</option>
                                    @endforeach
                                </select>
                                 <small><a href="{{ route('training_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Training Item') }}</a></small> <a href="#" wire:click.prevent="refresh('training_items')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('training_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-10">
                        <input type="checkbox" wire:model.debounce.300ms="day_event"   class="line-style" />
                        <label for="one" class="radio-label">{{ __('Day Event?') }}</label>
                        @error('day_event') <span class="text-danger error">{{ $message }}</span>@enderror
                    </div>
                    <div class="row">
                        @if ($day_event == True)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="datetime-local" wire:model.debounce.300ms="date" class="form-control" required>
                                    @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        @else
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="name">{{ __('Start Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="datetime-local" wire:model.debounce.300ms="from" class="form-control" required>
                                    @error('from') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="name">{{ __('End Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="datetime-local" wire:model.debounce.300ms="to" class="form-control" required>
                                    @error('to') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        @endif
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Comments') }}</label>
                                <textarea wire:model.debounce.300ms="comments" class="form-control" cols="30" rows="3"></textarea>
                                @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="trainingEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog  mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Training Record') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                 
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Employees') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="employee_id" class="form-control" required>
                                    <option value="">{{ __('Select Employee') }}</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                                    @endforeach
                                </select>
                                @error('employee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Training Item') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="training_item_id" class="form-control" required>
                                    <option value="">{{ __('Select Employee') }}</option>
                                    @foreach ($training_items as $item)
                                        <option value="{{$item->id}}">{{$item->name}}</option>
                                    @endforeach
                                </select>
                                 <small><a href="{{ route('training_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Training Item') }}</a></small> <a href="#" wire:click.prevent="refresh('training_items')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('training_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                   
                    <div class="row">
                         @if ($day_event == True)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="datetime-local" wire:model.debounce.300ms="date" class="form-control" required>
                                    @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        @else
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="name">{{ __('Start Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="datetime-local" wire:model.debounce.300ms="from" class="form-control" required>
                                    @error('from') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="name">{{ __('End Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="datetime-local" wire:model.debounce.300ms="to" class="form-control" required>
                                    @error('to') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        @endif
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Comments') }}</label>
                                <textarea wire:model.debounce.300ms="comments" class="form-control" cols="30" rows="3"></textarea>
                                @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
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



</div>

