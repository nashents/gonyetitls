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
                                <a href="" data-toggle="modal" data-target="#loss_groupModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Loss Group') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                             <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search loss cause groups...') }}">
                                </div>
                            </div>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Category') }}
                                    </th>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('Description') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($loss_groups))
                                <tbody>
                                    @forelse ($loss_groups as $loss_group)
                                  <tr wire:key="{{ '5bc1f3-36-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($loss_group->id ?? '') }}">
                                    <td>{{$loss_group->loss_category ? $loss_group->loss_category->name : ""}}</td>
                                    <td>{{$loss_group->name}}</td>
                                    <td style="white-space:normal; min-width:300px">{{$loss_group->description}}</td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                @if ($loss_group->user_id != Null)
                                                    <li><a href="#"  wire:click="edit({{$loss_group->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                    <li><a href="#" data-toggle="modal" data-target="#loss_groupDeleteModal{{ $loss_group->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                @endif
                                            </ul>
                                        </div>
                                          @include('loss_groups.delete')
                                    </td>
                                  </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">
                                            <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                {{ __('No Loss Groups Found ....') }}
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
                                        @if (isset($loss_groups))
                                            {{ $loss_groups->links() }} 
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="loss_groupModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog  mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Loss Cause Group') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                <select class="form-control" wire:model.debounce.300ms="loss_category_id" required>
                                    <option value="">{{ __('Select Loss Cause Category') }}</option>
                                    @foreach ($loss_categories as $loss_category)
                                        <option value="{{$loss_category->id}}">{{$loss_category->name}}</option> 
                                    @endforeach
                                </select>
                               <small>  <a href="{{ route('loss_categories.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Category') }}</a></small> <a href="#" wire:click.prevent="refresh('loss_categories')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('loss_category_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required />
                                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description">{{ __('Description') }}</label>
                        <textarea class="form-control" wire:model.debounce.300ms="description" rows="3" placeholder="What does this mean and when is it used?"></textarea>
                        @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="loss_groupEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Loss Cause Group') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                      <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                <select class="form-control" wire:model.debounce.300ms="loss_category_id" required>
                                    <option value="">{{ __('Select Loss Cause Category') }}</option>
                                    @foreach ($loss_categories as $loss_category)
                                        <option value="{{$loss_category->id}}">{{$loss_category->name}}</option> 
                                    @endforeach
                                </select>
                                <small>  <a href="{{ route('loss_categories.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Category') }}</a></small> <a href="#" wire:click.prevent="refresh('loss_categories')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('loss_category_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required />
                                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description">{{ __('Description') }}</label>
                        <textarea class="form-control" wire:model.debounce.300ms="description" rows="3" placeholder="What does this mean and when is it used?"></textarea>
                        @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

