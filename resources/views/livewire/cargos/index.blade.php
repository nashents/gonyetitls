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
                                <a href="#" data-toggle="modal" data-target="#cargoModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Cargo') }}</a>
                                <a href="" data-toggle="modal" data-target="#cargosImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                <a href="#" wire:click="exportCargosExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click="exportCargosCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click="exportCargosPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                             <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search cargos...') }}">
                                </div>
                            </div>
                            <div class="col-md-2" style="float: right;">
                                <div class="form-group">
                                    <select wire:model="statusFilter" class="form-control">
                                        <option value="">{{ __('All cargos') }}</option>
                                        <option value="active">{{ __('Active only') }}</option>
                                        <option value="inactive">{{ __('Inactive only') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div style="clear: both;"></div>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Type') }}
                                    </th>
                                    <th class="th-sm">{{ __('Group') }}
                                    </th>
                                    <th class="th-sm">{{ __('Name') }}
                                    </th>
                                    <th class="th-sm">{{ __('SKU/Ref') }}
                                    </th>
                                    <th class="th-sm">{{ __('UOM') }}
                                    </th>
                                    <th class="th-sm">{{ __('Risk') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($cargos))
                                <tbody>
                                    @forelse ($cargos as $cargo)
                                  <tr wire:key="{{ 'db213c-48-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($cargo->id ?? '') }}">
                                    <td>{{$cargo->type}}</td>
                                    <td>{{$cargo->group}}</td>
                                    <td>{{$cargo->name}}</td>
                                    <td>{{$cargo->sku}}</td>
                                    <td>{{$cargo->measurement}}</td>
                                    <td>{{$cargo->risk}}</td>
                                    <td>
                                        @if ($cargo->status ?? true)
                                            <span class="label label-success">{{ __('Active') }}</span>
                                        @else
                                            <span class="label label-default">{{ __('Inactive') }}</span>
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{ route('cargos.show', $cargo->id) }}" ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                <li><a href="#"  wire:click="edit({{$cargo->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                <li><a href="#" wire:click.prevent="toggleStatus({{ $cargo->id }})"><i class="fa {{ ($cargo->status ?? true) ? 'fa-toggle-off color-danger' : 'fa-toggle-on color-success' }}"></i> {{ ($cargo->status ?? true) ? 'Deactivate' : 'Activate' }}</a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#cargoDeleteModal{{ $cargo->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('cargos.delete')
                                </td>
                                  </tr>
                                @empty
                                  <tr>
                                    <td colspan="8">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Cargos Found ....') }}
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
                                    @if (isset($cargos))
                                        {{ $cargos->links() }} 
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="cargosImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Cargos') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form action="{{route('cargos.import')}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Upload Cargos(s) Excel File') }}</label>
                        @include('includes.import-template-link', ['template' => 'Cargos Import File.xlsx'])
                        <input type="file" class="form-control" name="file" placeholder="{{ __('Upload Cargo File') }}" >
                        @error('file') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button  onClick="this.form.submit(); this.disabled=true; this.value='Sending…'; "  class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="cargoModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Cargo') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required />
                                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('SKU / Ref') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="sku" placeholder="{{ __('Enter SKU/Ref') }}"/>
                                @error('sku') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Cargo Types') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="type" class="form-control" required >
                                    <option value="">{{ __('Select Cargo Type') }}</option>
                                    <option value="Liquid">{{ __('Liquid') }}</option>
                                    <option value="Solid">{{ __('Solid') }}</option>
                                </select>
                                @error('type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                             <div class="form-group">
                                <label for="country">{{ __('Cargo Groups') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="group" class="form-control" required >
                                    <option value="">{{ __('Select Cargo Group') }}</option>
                                    <option value="Crop">{{ __('Crop') }}</option>
                                    <option value="Fertilizer">{{ __('Fertilizer') }}</option>
                                    <option value="Food & Drinks">{{ __('Food & Drinks') }}</option>
                                    <option value="Fuel">{{ __('Fuel') }}</option>
                                    <option value="Furniture">{{ __('Furniture') }}</option>
                                    <option value="Mineral">{{ __('Mineral') }}</option>
                                    <option value="Seed">{{ __('Seed') }}</option>
                                    <option value="Other">{{ __('Other') }}</option>
                                </select>
                                @error('group') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Unit Of Measure') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="measurement" class="form-control" required>
                                    <option value="">{{ __('Select UOM') }}</option>
                                    @foreach ($measurements as $measurement)
                                        <option value="{{$measurement->name}}">{{$measurement->name}}</option>
                                    @endforeach
                                </select>
                                @error('measurement') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Risk Level(s)') }}</label>
                                <select wire:model.debounce.300ms="risk" class="form-control" >
                                    <option value="">{{ __('Select Risk Level') }}</option>
                                    <option value="High">{{ __('High') }}</option>
                                    <option value="Medium">{{ __('Medium') }}</option>
                                    <option value="Low">{{ __('Low') }}</option>
                                </select>
                                @error('risk') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @include('livewire.cargos._loss_rates')
                   
                   
                    <div style="height: 400px; overflow: auto">
                        <div class="form-group">
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%"  style="height: 400px">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Add Transporters') }}<span class="required" style="color: red">*</span></th>
                                  </tr>
                                </thead>
                                @if ($transporters->count()>0)
                                <tbody>
                                   @foreach ($transporters as $transporter)
                                        <tr>
                                            <td>
                                            <div class="mb-10">
                                                <input
                                                type="checkbox"
                                                id="transporter_{{ $transporter->id }}"
                                                wire:model.defer="transporter_id"
                                                value="{{ $transporter->id }}"
                                                class="line-style"
                                                />
                                                <label for="transporter_{{ $transporter->id }}" class="radio-label">
                                                {{ $transporter->name }}
                                                </label>
                                            </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                @endif
                              </table>  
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="cargoEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Cargo') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >

                <div class="modal-body">
                 
                      <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="name" placeholder="{{ __('Enter Name') }}" required />
                                @error('name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('SKU / Ref') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="sku" placeholder="{{ __('Enter SKU/Ref') }}"/>
                                @error('sku') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Cargo Types') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="type" class="form-control" required >
                                    <option value="">{{ __('Select Cargo Type') }}</option>
                                    <option value="Liquid">{{ __('Liquid') }}</option>
                                    <option value="Solid">{{ __('Solid') }}</option>
                                </select>
                                @error('type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                             <div class="form-group">
                                <label for="country">{{ __('Cargo Groups') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="group" class="form-control" required >
                                    <option value="">{{ __('Select Cargo Group') }}</option>
                                    <option value="Crop">{{ __('Crop') }}</option>
                                    <option value="Fertilizer">{{ __('Fertilizer') }}</option>
                                    <option value="Food & Drinks">{{ __('Food & Drinks') }}</option>
                                    <option value="Fuel">{{ __('Fuel') }}</option>
                                    <option value="Furniture">{{ __('Furniture') }}</option>
                                    <option value="Mineral">{{ __('Mineral') }}</option>
                                    <option value="Seed">{{ __('Seed') }}</option>
                                    <option value="Other">{{ __('Other') }}</option>
                                </select>
                                @error('group') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Unit Of Measure') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="measurement" class="form-control" required>
                                    <option value="">{{ __('Select UOM') }}</option>
                                    @foreach ($measurements as $measurement)
                                        <option value="{{$measurement->name}}">{{$measurement->name}}</option>
                                    @endforeach
                                </select>
                                @error('measurement') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Risk Level(s)') }}</label>
                                <select wire:model.debounce.300ms="risk" class="form-control" >
                                    <option value="">{{ __('Select Risk Level') }}</option>
                                    <option value="High">{{ __('High') }}</option>
                                    <option value="Medium">{{ __('Medium') }}</option>
                                    <option value="Low">{{ __('Low') }}</option>
                                </select>
                                @error('risk') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @include('livewire.cargos._loss_rates')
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

