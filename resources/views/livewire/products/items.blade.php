<div>
  @if (Auth::user()->is_admin())
      <a href="#" wire:click.prevent="deleteShow()" class="btn btn-danger"><i class="fa fa-trash"></i>{{ __('Delete All Inventory Items') }}</a>
      <br>
      <br>
  @endif
   
    <div style="overflow-x:auto; max-width:100%;">
    <table id="itemsTable" class="table  table-striped table-bordered table-sm" cellspacing="0" width="100%">
        <thead >
        <th class="th-sm">{{ __('Item#') }}
        </th>
        <th class="th-sm">{{ __('Product') }}
        </th>
        <th class="th-sm">{{ __('Part/Serial#') }}
        </th>
        <th class="th-sm">{{ __('Location') }}
        </th>
        <th class="th-sm">{{ __('Qty / Bal') }}
        </th>
        <th class="th-sm">{{ __('Purchase Date') }}
        </th>
        <th class="th-sm">{{ __('Currency') }}
        </th>
        <th class="th-sm">{{ __('Amt') }}
        </th>
        <th class="th-sm">{{ __('Tax Amt') }}
        </th>
        <th class="th-sm">{{ __('Total') }}
        </th>
        <th class="th-sm">{{ __('Status') }}
        </th>
        <th class="th-sm">{{ __('Dispatch(es)') }}
        </th>
          </tr>
        </thead>

        <tbody>
            @foreach ($items as $item)

          <tr>
            <td>
                {{$item->inventory_number ?? $item->tyre_number ?? $item->asset_number}}
                <br>
                <small class="text-muted">
                    <strong>{{ __('GRV#:') }}</strong>
                    @if ($item->goods_received)
                        <a href="{{route('goods_receiveds.show',$item->goods_received->id)}}">{{$item->goods_received->goods_received_number}}</a>
                    @else
                        &mdash;
                    @endif
                </small>
            </td>
            <td>{{$item->product->brand ? $item->product->brand->name : ""}} {{$item->product ? $item->product->name : ""}}</td>
            <td>{{$item->serial_number ? "SN#: ".$item->serial_number : ""}} {{$item->product->identification_number ? "PN#: ".$item->product->identification_number : ""}}</td>
            <td>
                @if ($item->store)
                        store: {{$item->store ? $item->store->name : ""}}
                        <br>
                @endif
                @if ($item->product->category)
                Category: {{$item->product->category ? $item->product->category->name : ""}}  {{$item->product->category_value ? $item->product->category_value->name : ""}} 
                @endif
                @if ($item->rack)
                        Rack: {{$item->rack ? $item->rack->name : ""}} {{$item->rack ? $item->rack->rack_number : ""}} 
                        <br>
                @endif
                @if ($item->bin)
                        Bin: {{$item->bin ? $item->bin->name : ""}} {{$item->bin ? $item->bin->bin_number : ""}} 
                        <br>
                @endif
                
            </td>
            <td style="white-space:nowrap;">
                @php
                    $unitSize = is_numeric($item->weight) && (float) $item->weight > 0 ? (float) $item->weight : 1;
                    $received = (is_numeric($item->qty ?? null) ? (float) $item->qty : 1) * $unitSize;
                    $uom = $item->measurement ?: optional($item->product)->unit_of_measure;
                    $num = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
                @endphp
                <strong>{{ __('Qty:') }}</strong> {{ $num($received) }} {{ $uom }}
                <br><strong>{{ __('Bal:') }}</strong> {{ $num($item->balance ?? 0) }} {{ $uom }}
                @if ($unitSize != 1)
                    <br><small class="text-muted">{{ $num($unitSize) }} {{ $uom }} per unit</small>
                @endif
            </td>
            <td>{{$item->purchase_date}}</td>
            <td>{{$item->currency ? $item->currency->name : ""}}</td>
            <td>
                @if ($item->amount)
                    {{$item->currency ? $item->currency->symbol : ""}}{{number_format($item->amount,2)}}  
                @endif
            </td>
            <td>
                
                    {{$item->currency ? $item->currency->symbol : ""}}{{number_format($item->tax_amount ? $item->tax_amount : 0,2)}}  
                
            </td>
            <td>
                @if ($item->total)
                    {{$item->currency ? $item->currency->symbol : ""}}{{number_format($item->total,2)}}  
                @endif
            </td>
            <td>
                <span class="badge bg-{{$item->status == 1 ? "success" : "danger"}}">{{$item->status == 1 ? "Instore" : "Out Of stock"}}</span>
                @if ($item->disposed)
                    <br><span class="badge bg-dark">{{ __('Disposed') }}</span>
                @endif
            </td>
            <td style="min-width:10rem;">
                @if ($item->dispatch_items->isNotEmpty())
                    <div style="max-height:9rem; overflow-y:auto;">
                        @foreach ($item->dispatch_items as $dispatch_item)
                            @if ($dispatch_item->dispatch)
                                <div>
                                    <small>
                                        <a href="{{route('dispatches.show',$dispatch_item->dispatch->id)}}">{{$dispatch_item->dispatch->dispatch_number}}</a>
                                        &middot; <span class="text-nowrap">{{$dispatch_item->dispatch->date}}</span>
                                        &middot; <span class="text-nowrap">{{ __('Qty:') }} {{$dispatch_item->qty}}</span>
                                        @if ($dispatch_item->dispatch->authorization !== 'approved')
                                            <span class="badge bg-warning">{{ ucfirst($dispatch_item->dispatch->authorization ?: 'pending') }}</span>
                                        @endif
                                    </small>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <span class="text-muted">&mdash;</span>
                @endif
            </td>

          </tr>
         
          @endforeach

        </tbody>


      </table>
    </div>

      @if (Auth::user()->is_admin())
      <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="removeModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                   <center> <strong>{{ __('Are you sure you want to delete every') }} {{$product?->name}} in inventory</strong> </center>
                </div>
                <form wire:submit.prevent="deleteItems()" >
                <div class="modal-footer no-border">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-black btn-wide btn-rounded" ><i class="fa fa-trash"></i>{{ __('Delete') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>
      @endif

    
</div>
