@php
    $hasTracker = $this->cartrackEnabled || $this->ezyTrackEnabled || $this->fanTrackerEnabled || $this->pinpointEnabled;
    $canSetUp = auth()->user()?->is_admin || auth()->user()?->roles?->pluck('name')->contains('Super Admin');
@endphp
<div @if ($hasTracker) wire:poll.{{ $pollSeconds }}s="$refresh" @endif>
    <div class="gd-panel-head">
        <h5 class="gd-panel-title"><i class="fa fa-map-marker"></i> {{ __('Live Fleet Map') }}</h5>
        <span class="gd-panel-note">
            @if ($hasTracker)
                <span class="badge badge-info">{{ count($markers) }} tracker(s) reporting</span>
                <a href="{{ route('fleet.live-map') }}" style="margin-left:8px;">Full map &rarr;</a>
            @else
                <span class="badge badge-default">{{ __('No trackers linked') }}</span>
            @endif
        </span>
    </div>
    <div style="padding:12px 14px 16px 14px;">
        @if ($hasTracker && $apiError)
            <p class="text-danger" style="margin:0 0 8px 0;">{{ __('Tracking request failed:') }} {{ $apiError }}</p>
        @endif
        <div style="position:relative;">
            <div id="dashboard-fleet-map" style="width:100%; height:420px; border-radius:8px; overflow:hidden; background:#e9eef2;"></div>
            @if (! $hasTracker)
                {{-- No active tracker: an empty map with an invitation to link the fleet --}}
                <div style="position:absolute; top:0; right:0; bottom:0; left:0; display:flex; align-items:center; justify-content:center; background:rgba(255,255,255,0.55); border-radius:8px;">
                    <div style="background:#fff; border-radius:8px; box-shadow:0 2px 12px rgba(0,0,0,0.15); padding:18px 22px; max-width:440px; text-align:center;">
                        <i class="fa fa-map-marker fa-2x" style="color:#2a7ae2;"></i>
                        <h5 style="margin:8px 0 6px 0;">{{ __('See your whole fleet live, right here') }}</h5>
                        <p class="text-muted" style="margin:0 0 10px 0;">
                            Link your trackers (Cartrack, EzyTrack, FanTracker or Pinpoint) and every truck shows on this map with its latest position,
                            refreshed every {{ $pollSeconds }} seconds. Mileage then updates from the trackers automatically too.
                        </p>
                        @if ($canSetUp)
                            <a href="{{ route('company_integrations.index') }}" class="btn btn-primary btn-sm"><i class="fa fa-link"></i> {{ __('Link my fleet') }}</a>
                        @else
                            <small class="text-muted">{{ __('Ask your administrator to link your fleet trackers under Integrations.') }}</small>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        window.dashboardFleetMapMarkers = @json($markers);

        function initDashboardFleetMap() {
            const el = document.getElementById('dashboard-fleet-map');
            if (!el) { return; }

            const defaultCenter = { lat: -17.8216, lng: 31.0492 }; // Harare
            const markers = window.dashboardFleetMapMarkers || [];

            const map = new google.maps.Map(el, {
                center: markers.length ? { lat: markers[0].latitude, lng: markers[0].longitude } : defaultCenter,
                zoom: markers.length ? 10 : 6,
            });

            const bounds = new google.maps.LatLngBounds();

            markers.forEach(function (marker) {
                const position = { lat: marker.latitude, lng: marker.longitude };
                const mapMarker = new google.maps.Marker({
                    map: map,
                    position: position,
                    label: marker.label ? String(marker.label).slice(0, 2) : undefined,
                    title: marker.label + (marker.type ? ' (' + marker.type + ')' : ''),
                });

                const info = new google.maps.InfoWindow({
                    content: '<strong>' + marker.label + '</strong>'
                        + (marker.type ? '<br>' + marker.type : '')
                        + (marker.source ? '<br><small>' + marker.source + '</small>' : '')
                        + (marker.last_update ? '<br><small>' + marker.last_update + '</small>' : ''),
                });

                mapMarker.addListener('click', function () { info.open(map, mapMarker); });
                bounds.extend(position);
            });

            if (markers.length > 1) {
                map.fitBounds(bounds);
            } else if (markers.length === 1) {
                map.setZoom(12);
            }
        }

        function initDashboardFleetMapWhenReady() {
            if (typeof google === 'undefined' || !google.maps) {
                return setTimeout(initDashboardFleetMapWhenReady, 200);
            }
            initDashboardFleetMap();
        }

        document.addEventListener('livewire:load', initDashboardFleetMapWhenReady);
        document.addEventListener('livewire:update', initDashboardFleetMapWhenReady);
    </script>
</div>
