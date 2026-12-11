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
                                <a href="{{route('retreads.create')}}"  class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Retread') }}</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                            @include('partials.auth-status-filter', ['class' => 'col-md-3', 'style' => 'float: right; margin-bottom: 15px'])
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Retread#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Vendor') }}
                                    </th>
                                    <th class="th-sm">{{ __('Account') }}
                                    </th>
                                    <th class="th-sm">{{ __('Date') }}
                                    </th>
                                    <th class="th-sm">{{ __('Tyre(s)') }}
                                    </th>
                                    <th class="th-sm">{{ __('Currency') }}
                                    </th>
                                    <th class="th-sm">{{ __('Total') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">Auth
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($retreads))
                                <tbody>
                                    @forelse ($retreads as $retread)
                                  <tr wire:key="{{ '60a1dc-45-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($retread->id ?? '') }}">
                                    <td>{{$retread->retread_number}}</td>
                                    <td>{{$retread->vendor ? $retread->vendor->name : ""}}</td>
                                    <td>{{$retread->account ? $retread->account->name : ""}}</td>
                                    <td>{{$retread->date}}</td>
                                    <td>
                                        @foreach ($retread->retread_tyres as $retread_tyre)
                                            {{$retread_tyre->tyre->product ? $retread_tyre->tyre->product->name : ""}} {{$retread_tyre->tyre ? $retread_tyre->tyre->width : ""}} / {{$retread_tyre->tyre ? $retread_tyre->tyre->aspect_ratio : ""}} R {{$retread_tyre->tyre ? $retread_tyre->tyre->diameter : ""}}
                                            <br>
                                        @endforeach
                                    </td>
                                    <td>{{$retread->currency ? $retread->currency->name : ""}}</td>
                                    <td>{{$retread->currency ? $retread->currency->symbol : ""}}{{$retread->total ? number_format($retread->total,2) : ""}}</td>
                                    <td><span class="badge bg-{{$retread->status == 1 ? "warning" : "success"}}">{{$retread->status == 1 ? "Open" : "Closed"}}</span></td>
                                    <td><span class="badge bg-{{($retread->authorization == 'approved') ? 'success' : (($retread->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($retread->authorization == 'approved') ? 'approved' : (($retread->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{route('retreads.show', $retread->id)}}"><i class="fa fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                @if ($retread->authorization == "pending" || $retread->authorization == "rejected")
                                                    <li><a href="{{route('retreads.edit', $retread->id)}}"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                @endif
                                                @if ($retread->authorization == "approved" && $retread->status == 1)
                                                    <li><a href="#"  wire:click="showRetread({{$retread->id}})"><i class="fa fa-times color-warning"></i> {{ __('Close') }}</a></li>
                                                @endif
                                                @if ($retread->authorization == "pending" || $retread->authorization == "rejected")
                                                    <li><a href="#" data-toggle="modal" data-target="#retreadsDeleteModal{{ $retread->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                @endif
                                            </ul>
                                        </div>
                                        @include('retreads.delete')
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="9">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Retreads Found ....') }}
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
                                    @if (isset($retreads))
                                        {{ $retreads->links() }} 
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="closeRetreadModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-window-close"></i> {{ __('Close Retread') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="closeRetread()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Status') }}</label>
                                <select class="form-control" wire:model.debounce.300ms="status" required>
                                    <option value="">{{ __('Select Status') }}</option>
                                    <option value="0">{{ __('Close') }}</option>
                                    <option value="1">{{ __('Open') }}</option>
                                </select>
                                @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">{{ __('Collection Date') }}</label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="collection_date" placeholder="{{ __('Collection Date') }}" />
                                @error('collection_date') <span class="text-danger error">{{ $message }}</span>@enderror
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

