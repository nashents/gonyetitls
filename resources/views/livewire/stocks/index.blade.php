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
                                <a href="#" data-toggle="modal" data-target="#stockModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Set Stock') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                            <table id="stocksTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Stock#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('Type') }}
                                    </th>
                                    <th class="th-sm">{{ __('Date') }}
                                    </th>
                                    <th class="th-sm">{{ __('Description') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if ($stocks->count()>0)
                                <tbody>
                                    @foreach ($stocks as $stock)
                                  <tr wire:key="{{ 'de4859-38-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($stock->id ?? '') }}">
                                    <td>{{$stock->stock_number}}</td>
                                    <td>{{$stock->name}}</td>
                                    <td>{{$stock->type}}</td>
                                    <td>{{$stock->date}}</td>
                                    <td>{{$stock->description}}</td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="#"  wire:click="edit({{$stock->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#stockDeleteModal{{ $stock->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('stocks.delete')
                                </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                              </table>

                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.row -->

        </div>
        <!-- /.container-fluid -->
    </section>
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="stockModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Create Stock Session') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Stock Type') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="type" class="form-control" required>
                                <option value="">{{ __('Select Category') }}</option>
                                <option value="Opening Stock">{{ __('Opening Stock') }}</option>
                                <option value="Closing Stock">{{ __('Closing Stock') }}</option>
                               </select>
                                @error('type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                            @if ($type == "Closing Stock")
                            <div class="form-group">
                                <label for="name">{{ __('Opening Stock') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="opening_stock_id" class="form-control" required>
                                <option value="">{{ __('Select Opening Stock') }}</option>
                                @foreach ($opening_stocks as $opening_stock)
                                <option value="{{$opening_stock->id}}">{{$opening_stock->stock_number}} {{$opening_stock->name}}</option>
                                @endforeach
                               </select>
                                @error('opening_stock_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter Date') }}" required >
                                @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="name">{{ __('Description') }}</label>
                        <textarea wire:model.debounce.300ms="description" cols="30" class="form-control" rows="5" placeholder="Enter Description"></textarea>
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="stockEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Stock Session') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Stock Type') }}<span class="required" style="color: red">*</span></label>
                                   <select wire:model.debounce.300ms="type" class="form-control" required disabled>
                                    <option value="">{{ __('Select Category') }}</option>
                                    <option value="Opening Stock">{{ __('Opening Stock') }}</option>
                                    <option value="Closing Stock">{{ __('Closing Stock') }}</option>
                                   </select>
                                    @error('type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                                @if ($type == "Closing Stock")
                                <div class="form-group">
                                    <label for="name">{{ __('Opening Stock') }}<span class="required" style="color: red">*</span></label>
                                   <select wire:model.debounce.300ms="opening_stock_id" class="form-control" required>
                                    <option value="">{{ __('Select Opening Stock') }}</option>
                                    @foreach ($opening_stocks as $opening_stock)
                                    <option value="{{$opening_stock->id}}">{{$opening_stock->stock_number}} {{$opening_stock->name}}</option>
                                    @endforeach
                                   </select>
                                    @error('opening_stock_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter Date') }}" required >
                                    @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="name">{{ __('Description') }}</label>
                            <textarea wire:model.debounce.300ms="description" cols="30" class="form-control" rows="5" placeholder="Enter Description"></textarea>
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

