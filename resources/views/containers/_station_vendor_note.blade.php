{{-- Shown under a station picker when some stations are disabled for having no vendor. --}}
@if (collect($containers ?? [])->contains(fn ($c) => ! $c->vendor_id))
    <small class="text-warning" style="display:block;">
        <i class="fa fa-exclamation-triangle"></i>
        Stations marked "not linked to a vendor" can't be used until they are linked.
        Go to <a href="{{ route('containers.index') }}" target="_blank">Fueling Stations</a>, then Edit the station and pick its vendor (or use Sync to Vendor).
    </small>
@endif
