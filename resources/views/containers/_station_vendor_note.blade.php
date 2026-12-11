{{-- Shown under a station picker when some stations are disabled for having no vendor. --}}
@if (collect($containers ?? [])->contains(fn ($c) => ! $c->vendor_id))
    <div style="display:block; margin:6px 0; padding:7px 10px; background:#fcf8e3; border:1px solid #f0d78c; border-left:4px solid #e6a700; border-radius:3px; color:#6b5200; font-size:12.5px; line-height:1.45; white-space:normal; overflow-wrap:anywhere; word-break:normal; font-style:normal;">
        <i class="fa fa-exclamation-triangle" style="color:#e6a700;"></i>
        {{ __('Stations marked') }} <strong>{{ __('not linked to a vendor') }}</strong> can't be used yet.
        To link one, open <a href="{{ route('containers.index') }}" target="_blank" style="text-decoration:underline;">{{ __('Fueling Stations') }}</a>{{ __(', click') }} <strong>{{ __('Edit') }}</strong> {{ __('on the station and pick its vendor, or use') }} <strong>{{ __('Sync to Vendor') }}</strong>.
    </div>
@endif
