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
                                            <span class="input-group-addon">
                                                {{ __('Filter By') }}
                                            </span>
                                            <select wire:model.debounce.300ms="goods_received_filter" class="form-control" aria-label="..." >
                                                <option value="created_at">{{ __('Created At') }}</option>
                                                <option value="date">{{ __('Received At') }}</option>
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-lg-2" >
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('From') }}
                                            </span>
                                            <input type="date" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-lg-2" >
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('To') }}
                                            </span>
                                            <input type="date" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            @include('partials.reversal-filter', ['class' => 'col-md-3', 'style' => 'padding-left:0px'])
                             <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search GRVs...') }}">
                                </div>
                            </div>
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('GRV#') }}</th>
                                    <th class="th-sm">{{ __('Department') }}</th>
                                    <th class="th-sm">{{ __('Vendor') }}</th>
                                    <th class="th-sm">{{ __('Item(s)') }}</th>
                                    <th class="th-sm">Auth</th>
                                    <th class="th-sm">{{ __('Action') }}</th>
                                  </tr>
                                </thead>
                                @if (isset($goods_receiveds))
                                <tbody>
                                    @forelse ($goods_receiveds as $goods_received)
                                  <tr>
                                    <td>
                                        {{ucfirst($goods_received->goods_received_number)}}
                                        <br>
                                        <small class="text-muted">
                                            <strong>{{ __('CreatedBy:') }}</strong> {{$goods_received->user ? $goods_received->user->name : ""}} {{$goods_received->user ? $goods_received->user->surname : ""}}<br>
                                            <strong>{{ __('CreatedOn:') }}</strong> {{$goods_received->created_at ? \Carbon\Carbon::parse($goods_received->created_at)->format('Y-m-d') : ""}}
                                        </small>
                                    </td>
                                    <td>{{ucfirst($goods_received->department)}}</td>
                                    <td>
                                        {{$goods_received->vendor ? $goods_received->vendor->name : ""}}
                                        <br>
                                        <small class="text-muted">
                                            <strong>{{ __('Received By:') }}</strong> {{$goods_received->employee ? $goods_received->employee->name : ""}} {{$goods_received->employee ? $goods_received->employee->surname : ""}}<br>
                                            <strong>{{ __('Received On:') }}</strong> {{$goods_received->date}}
                                        </small>
                                    </td>
                                    <td>
                                        @include('livewire.goods-receiveds.partials.items-summary', ['goods_received' => $goods_received])
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ __('approved') }}</span>
                                        <small>
                                        @if ($goods_received->authorized_by)
                                            <br><strong>{{ __('ApprovedBy:') }}</strong> {{$goods_received->authorized_by->name}} {{$goods_received->authorized_by->surname}}
                                        @endif
                                        @if ($goods_received->authorization_date)
                                            <br><strong>{{ __('On:') }}</strong> {{ \Carbon\Carbon::parse($goods_received->authorization_date)->format('Y-m-d') }}
                                        @endif
                                        @if ($goods_received->authorization_comments)
                                            <br><strong>{{ __('Comments:') }}</strong> {{$goods_received->authorization_comments}}
                                        @endif
                                        @include('livewire.goods-receiveds.partials.reversal-badge', ['goods_received' => $goods_received])
                                        </small>
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{route('goods_receiveds.show',$goods_received->id)}}"><i class="fas fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                @if (!$goods_received->reversed_at)
                                                    <li><a href="#" wire:click.prevent="$emitTo('goods-receiveds.item-reversal', 'openGrvItemReversal', {{$goods_received->id}})" ><i class="fa fa-list color-danger"></i> {{ __('Reverse items') }}</a></li>
                                                @endif
                                            </ul>
                                        </div>
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="6">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Approved GRVs Found ....') }}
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
                                    @if (isset($goods_receiveds))
                                        {{ $goods_receiveds->links() }}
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
    @livewire('goods-receiveds.dispatch-status')
    @livewire('goods-receiveds.item-reversal')
</div>
