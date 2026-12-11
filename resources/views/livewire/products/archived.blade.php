<div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="panel-title">
                <a href="{{ route('products.index') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> {{ __('Active Products') }}</a>
            </div>
        </div>
        <div class="panel-body p-20" style="overflow-x:auto;">
            <div class="col-md-5" style="float: right; padding-right:2px">
                <div class="form-group">
                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search archived products...') }}">
                </div>
            </div>
            <table class="table table-striped table-bordered table-sm" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th class="th-sm">{{ __('Number') }}</th>
                        <th class="th-sm">{{ __('Name') }}</th>
                        <th class="th-sm">{{ __('Department') }}</th>
                        <th class="th-sm">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr wire:key="arch-product-{{ $product->id }}">
                            <td>{{ $product->product_number }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ ucfirst($product->department) }}</td>
                            <td>
                                <a href="#" wire:click="restore({{ $product->id }})" class="btn btn-sm btn-default border-primary">
                                    <i class="fa fa-undo color-primary"></i> {{ __('Restore') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">{{ __('No archived products.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $products->links() }}
        </div>
    </div>
</div>
