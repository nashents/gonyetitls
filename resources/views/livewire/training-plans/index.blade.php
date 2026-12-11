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
                                <a href="#" data-toggle="modal" data-target="#training_planModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Training Plan') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Item') }}
                                    </th>
                                    <th class="th-sm">{{ __('Period') }}
                                    </th>
                                    <th class="th-sm">{{ __('Participants') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($training_plans))
                                <tbody>
                                    @forelse ($training_plans as $training_plan)
                                  <tr wire:key="{{ 'b3a957-34-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($training_plan->id ?? '') }}">
                                    <td>{{$training_plan->training_item ? $training_plan->training_item->name : ""}}</td>
                                    <td>{{$training_plan->period}}</td>
                                    <td>{{$training_plan->participants}}</td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#"  wire:click="edit({{$training_plan->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edits') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#training_planDeleteModal{{ $training_plan->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('training_plans.delete')
                                </td>
                                  </tr>
                                   @empty
                                        <tr>
                                            <td colspan="6">
                                                <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                    {{ __('No Training Plans Found ....') }}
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
                                    @if (isset($training_plans) && $training_plans->count()>0)
                                        {{ $training_plans->links() }} 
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

  
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="training_planModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Plan') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">

                    <div class="form-group">
                        <label for="name">{{ __('Training Item') }}<span class="required" style="color: red">*</span></label>
                      <select wire:model.debounce.300ms="training_item_id" class="form-control">
                        <option value="">{{ __('Select Training Item') }}</option>
                        @foreach ($training_items as $item)
                            <option value="{{$item->id}}">{{$item->name}}</option>
                        @endforeach
                      </select>
                      <small><a href="{{ route('training_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Training Item') }}</a></small> <a href="#" wire:click.prevent="refresh('training_items')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                        @error('training_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Period') }}<span class="required" style="color: red">*</span></label>
                              <input type="month" wire:model.debounce.300ms="period" class="form-control"  placeholder="{{ __('Period') }}" required>
                                @error('period') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Expected Participants') }}<span class="required" style="color: red">*</span></label>
                              <input type="number" min="1" wire:model.debounce.300ms="participants" class="form-control"  placeholder="{{ __('Expected Training Participants') }}" required>
                                @error('participants') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="training_planEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Training Plan') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                 
                 <div class="form-group">
                        <label for="name">{{ __('Training Item') }}<span class="required" style="color: red">*</span></label>
                      <select wire:model.debounce.300ms="training_item_id" class="form-control">
                        <option value="">{{ __('Select Training Item') }}</option>
                        @foreach ($training_items as $item)
                            <option value="{{$item->id}}">{{$item->name}}</option>
                        @endforeach
                      </select>
                       <small><a href="{{ route('training_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Training Item') }}</a></small> <a href="#" wire:click.prevent="refresh('training_items')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                        @error('training_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Period') }}<span class="required" style="color: red">*</span></label>
                              <input type="month" wire:model.debounce.300ms="period" class="form-control"  placeholder="{{ __('Period') }}" required>
                                @error('period') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Expected Participants') }}<span class="required" style="color: red">*</span></label>
                              <input type="number" min="1" wire:model.debounce.300ms="participants" class="form-control"  placeholder="{{ __('Expected Training Participants') }}" required>
                                @error('participants') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

