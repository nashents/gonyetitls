{{-- Trip Create/Edit: no active route for the chosen From/To (HandlesMissingTripRoute) --}}
@php $missingRoute = $this->missingRoute; @endphp
@if ($missingRoute)
    <div class="alert alert-warning mt-10 mb-0" style="padding:8px 10px;">
        <i class="fa fa-exclamation-triangle"></i>
        {{ __('No route set up from') }} <strong>{{ $missingRoute['from'] }}</strong> {{ __('to') }} <strong>{{ $missingRoute['to'] }}</strong>.
        <button type="button" class="btn btn-xs btn-warning ml-5"
            wire:click="createMissingRoute" wire:loading.attr="disabled" wire:target="createMissingRoute">
            <i class="fa fa-plus"></i> Create &amp; add route "{{ $missingRoute['name'] }}"
        </button>
    </div>
@endif
