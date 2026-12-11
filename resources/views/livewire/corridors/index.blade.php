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
                                <a href="#" data-toggle="modal" data-target="#corridorModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Corridor') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                            <table id="corridorsTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('From') }}
                                    </th>
                                    <th class="th-sm">{{ __('To') }}
                                    </th>
                                  
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if ($corridors->count()>0)
                                <tbody>
                                    @foreach ($corridors as $corridor)
                                  <tr wire:key="{{ '6b09e8-35-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($corridor->id ?? '') }}">
                                    <td>{{ucfirst($corridor->name)}}</td>
                                    <td>{{ucfirst(App\Models\Country::find($corridor->from)->name)}} </td>
                                    <td>{{ucfirst(App\Models\Country::find($corridor->to)->name)}} </td>
                                  
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{ route('corridors.show',$corridor->id) }}"  ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                <li><a href="#"  wire:click="edit({{$corridor->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#corridorDeleteModal{{ $corridor->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('corridors.delete')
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="corridorModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Corridor') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="from">{{ __('From') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="from" class="form-control" required >
                                   <option value="">{{ __('Select From Location') }}</option>
                                   @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"> {{ $country->name }}</option>
                                   @endforeach
                               </select>
                                @error('from') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                                <div class="form-group">
                                    <label for="from">{{ __('To') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="to" class="form-control" required >
                                    <option value="">{{ __('Select To Location') }}</option>
                                    @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"> {{ $country->name }}</option>
                                    @endforeach
                                </select>
                                    @error('to') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required />
                        @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="corridorEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Corridor') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="from">{{ __('From') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="from" class="form-control" required >
                                   <option value="">{{ __('Select From Location') }}</option>
                                   @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"> {{ $country->name }}</option>
                                   @endforeach
                               </select>
                                @error('from') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                                <div class="form-group">
                                    <label for="from">{{ __('To') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="to" class="form-control" required >
                                    <option value="">{{ __('Select To Location') }}</option>
                                    @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"> {{ $country->name }}</option>
                                    @endforeach
                                </select>
                                    @error('to') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required />
                        @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

