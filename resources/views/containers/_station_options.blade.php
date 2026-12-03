{{-- Fueling station <option>s for a fuel order / top-up form. A station not
     linked to a vendor is disabled: its bills and statement run through that
     vendor (RequiresVendorLinkedStation blocks it on save too). --}}
@foreach ($containers as $container)
    @if ($container->vendor_id)
        <option value="{{ $container->id }}">{{ $container->name }}</option>
    @else
        <option value="{{ $container->id }}" disabled>{{ $container->name }} (not linked to a vendor)</option>
    @endif
@endforeach
