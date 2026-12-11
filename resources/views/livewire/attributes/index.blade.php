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
                                <a href="" data-toggle="modal" data-target="#attributeModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Attribute') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search attributes...') }}">
                                </div>
                            </div>
                            <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Attribute') }}
                                    </th>
                                    <th class="th-sm">{{ __('Att Value') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($attributes))
                                <tbody>
                                    @forelse ($attributes as $attribute)
                                            @forelse ($attribute->attribute_values as $value)
                                                <tr wire:key="{{ '2778fa-38-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($attribute->id ?? '') }}">
                                                    <td>{{ucfirst($attribute->name)}}</td>
                                                    <td>{{ucfirst($value->name)}}</td>
                                                    <td><span class="badge bg-{{$attribute->status == 1 ? "success" : "danger"}}">{{$attribute->status == 1 ? "Active" : "Inactive"}}</span></td>
                                                    <td class="w-10 line-height-35 table-dropdown">
                                                        <div class="dropdown">
                                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="fa fa-bars"></i>
                                                                <span class="caret"></span>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li><a href="#"  wire:click="showValue({{$attribute->id}})" ><i class="fa fa-plus color-default"></i>{{ __('Add Value') }}</a></li>
                                                                <li><a href="#"  wire:click="editValue({{$value->id}})" ><i class="fa fa-edit color-success"></i>{{ __('Edit Value') }}</a></li>
                                                                <li><a href="#"  wire:click="edit({{$attribute->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit Attribute') }}</a></li>
                                                                <li><a href="#" data-toggle="modal" data-target="#attributeDeleteModal{{ $attribute->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete Attribute') }}</a></li>
                                                                <li><a href="#" data-toggle="modal" data-target="#attribute_valueDeleteModal{{ $value->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete Value') }}</a></li>
                                                            </ul>
                                                        </div>
                                                        @include('attributes.delete')
                                                        @include('attributes.delete_value')
                                                </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                  <td colspan="4">
                                                      <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                          {{ __('No Attribute Values Found ....') }}
                                                      </div>
                                                     
                                                  </td>
                                                </tr>  
                                                  @endforelse
                                        @empty
                                        <tr>
                                          <td colspan="4">
                                              <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                  {{ __('No Attributes Found ....') }}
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
                                    @if (isset($attributes))
                                        {{ $attributes->links() }} 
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="attributeModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Attribute') }}  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                             <select wire:model.debounce.300ms="selectedCategory" class="form-control" required>
                                <option value="">{{ __('Select Category') }}</option>
                                @foreach ($categories as $category)
                                <option value="{{$category->id}}">{{$category->name}}</option>
                                @endforeach
                             </select>
                                @error('selectedCategory') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Sub Categories') }}</label>
                             <select wire:model.debounce.300ms="category_value_id" class="form-control">
                                <option value="">{{ __('Select Sub Category') }}</option>
                                @if (!is_null($selectedCategory))
                                @foreach ($category_values as $value)
                                <option value="{{$value->id}}">{{$value->name}}</option>
                                @endforeach
                                @endif
                             </select>
                                @error('category_value_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                   
                    <div class="form-group">
                        <label for="name">{{ __('Attribute') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="attribute" placeholder="{{ __('Enter attribute name') }}" required>
                        @error('attribute') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">{{ __('Value(s)') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="value.0" placeholder="{{ __('Enter attribute value') }}" required >
                                @error('value.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @foreach ($inputs as $key => $value)
                    <div class="row">
                        <div class="col-md-10">
                            <div class="form-group">
                                <label for="name">{{ __('Value') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="value.{{$value}}" placeholder="{{ __('Enter attribute value') }}" required>
                                @error('value.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i> {{ __('Value') }}</button>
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="attributeValueModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Value') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="storeValue()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Attributes') }}<span class="required" style="color: red">*</span></label>
                     <select wire:model.debounce.300ms="attribute_id" class="form-control" aria-placeholder="{{ __('Enter attribute name') }}" required>
                        <option value="">{{ __('Select Attribute') }}</option>
                        @foreach ($attributes as $attribute)
                        <option value="{{$attribute->id}}">{{$attribute->name}}</option>
                        @endforeach
                     </select>
                        @error('attribute_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="name">{{ __('Value') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="value" placeholder="{{ __('Enter attribute value') }}" required>
                        @error('value') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="attributeValueEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Value') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="updateValue()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Attributes') }}<span class="required" style="color: red">*</span></label>
                     <select wire:model.debounce.300ms="attribute_id" class="form-control" required >
                        <option value="">{{ __('Select Attribute') }}</option>
                        @foreach ($attributes as $attribute)
                        <option value="{{$attribute->id}}">{{$attribute->name}}</option>
                        @endforeach
                     </select>
                        @error('attribute_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="name">{{ __('Value') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="value"  required>
                        @error('value') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="attributeEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Attribute') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                             <select wire:model.debounce.300ms="selectedCategory" class="form-control" required >
                                <option value="">{{ __('Select Category') }}</option>
                                @foreach ($categories as $category)
                                <option value="{{$category->id}}">{{$category->name}}</option>
                                @endforeach
                             </select>
                                @error('selectedCategory') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Sub Categories') }}</label>
                             <select wire:model.debounce.300ms="category_value_id" class="form-control" >
                                <option value="">{{ __('Select Sub Category') }}</option>
                                @if (!is_null($selectedCategory))
                                @foreach ($category_values as $value)
                                <option value="{{$value->id}}">{{$value->name}}</option>
                                @endforeach
                                @endif
                             </select>
                                @error('category_value_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                   
                   
                    <div class="form-group">
                        <label for="name">{{ __('Attribute') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="attribute" placeholder="{{ __('Enter Name') }}" required>
                        @error('attribute') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="name">{{ __('Status') }}<span class="required" style="color: red">*</span></label>
                       <select wire:model.debounce.300ms="status" class="form-control" required>
                        <option value="">{{ __('Select Status') }}</option>
                        <option value="1">{{ __('Active') }}</option>
                        <option value="0">{{ __('InActive') }}</option>
                       </select>
                        @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

