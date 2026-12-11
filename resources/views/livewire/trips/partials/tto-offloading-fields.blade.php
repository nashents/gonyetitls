{{-- resources/views/livewire/trips/partials/tto-offloading-fields.blade.php --}}
{{-- Expected: $ttoId, $cargo_type, $units_of_measures, $canEditRates, $hasTransporter --}}

<h6 class="font-weight-bold mt-4 mb-2 border-bottom pb-1">{{ __('Offloading Details') }}</h6>

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Date') }} <span class="text-danger">*</span></label>
            <input type="datetime-local" class="form-control"
                   wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.offloaded_date"
                   required>
            @error("deliveryNotes.$ttoId.offloaded_date")
                <span class="text-danger small">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Distance') }}</label>
            <input type="number" step="any" class="form-control"
                   wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.offloaded_distance"
                   placeholder="{{ __('Trip distance') }}">
            @error("deliveryNotes.$ttoId.offloaded_distance")
                <span class="text-danger small">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Weight') }}</label>
            <input type="number" step="any" class="form-control"
                   wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.offloaded_weight"
                   placeholder="{{ __('Offloaded weight') }}">
            @error("deliveryNotes.$ttoId.offloaded_weight")
                <span class="text-danger small">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

@if ($cargo_type === 'Solid')
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>{{ __('Quantity') }}</label>
                <input type="number" step="any" class="form-control"
                       wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.offloaded_quantity"
                       placeholder="{{ __('Offloaded quantity') }}">
                @error("deliveryNotes.$ttoId.offloaded_quantity")
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>{{ __('Unit of Measure') }}</label>
                <select class="form-control"
                        wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.units_of_measure_id"
                        disabled>
                    <option value="">{{ __('Select UOM') }}</option>
                    @foreach ($units_of_measures as $uom)
                        <option value="{{ $uom->id }}">{{ $uom->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
@elseif ($cargo_type === 'Liquid')
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label>Litreage @ Ambient Meter Readings</label>
                <input type="number" step="any" class="form-control"
                       wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.offloaded_litreage"
                       placeholder="Meter @ ambient">
                @error("deliveryNotes.$ttoId.offloaded_litreage")
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label>Litreage @ 20°C Meter Readings</label>
                <input type="number" step="any" class="form-control"
                       wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.offloaded_litreage_at_20"
                       placeholder="Meter @ 20°C">
                @error("deliveryNotes.$ttoId.offloaded_litreage_at_20")
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label>{{ __('Unit of Measure') }}</label>
                <select class="form-control"
                        wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.units_of_measure_id"
                        disabled>
                    <option value="">{{ __('Select UOM') }}</option>
                    @foreach ($units_of_measures as $uom)
                        <option value="{{ $uom->id }}">{{ $uom->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <label>Litreage @ Ambient Dips</label>
                <input type="number" step="any" class="form-control"
                       wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.offloaded_dip_litreage"
                       placeholder="Dips @ ambient">
                @error("deliveryNotes.$ttoId.offloaded_dip_litreage")
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>Litreage @ 20°C Dips</label>
                <input type="number" step="any" class="form-control"
                       wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.offloaded_dip_litreage_at_20"
                       placeholder="Dips @ 20°C">
                @error("deliveryNotes.$ttoId.offloaded_dip_litreage_at_20")
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>Shoretank Reading @ Ambient</label>
                <input type="number" step="any" class="form-control"
                       wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.shoretank_litreage"
                       placeholder="Shoretank @ ambient">
                @error("deliveryNotes.$ttoId.shoretank_litreage")
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>Shoretank Reading @ 20°C</label>
                <input type="number" step="any" class="form-control"
                       wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.shoretank_litreage_at_20"
                       placeholder="Shoretank @ 20°C">
                @error("deliveryNotes.$ttoId.shoretank_litreage_at_20")
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
@endif
@if ($showFreight)
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Currency') }}</label>
            <select class="form-control" wire:model.debounce.300ms="currency_id" disabled>
                <option value="">{{ __('Select Currency') }}</option>
                @foreach ($currencies ?? [] as $currency)
                    <option value="{{ $currency->id }}">
                        {{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Customer Rate') }}</label>
            <input type="number" step="any" class="form-control"
                   wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.offloaded_rate"
                   placeholder="{{ __('Offloading rate') }}"
                   {{ ! $canEditRates ? 'disabled' : '' }}>
            @error("deliveryNotes.$ttoId.offloaded_rate")
                <span class="text-danger small">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('Customer Freight') }}</label>
            <input type="number" step="any" class="form-control"
                   wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.offloaded_freight"
                   placeholder="{{ __('Offloading freight') }}"
                   {{ ! $canEditRates ? 'disabled' : '' }}>
            @error("deliveryNotes.$ttoId.offloaded_freight")
                <span class="text-danger small">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

@if ($hasTransporter)
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>{{ __('Transporter Rate') }}</label>
                <input type="number" step="any" class="form-control"
                       wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.transporter_offloaded_rate"
                       placeholder="{{ __('Transporter offloading rate') }}"
                       {{ ! $canEditRates ? 'disabled' : '' }}>
                @error("deliveryNotes.$ttoId.transporter_offloaded_rate")
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>{{ __('Transporter Freight') }}</label>
                <input type="number" step="any" class="form-control"
                       wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.transporter_offloaded_freight"
                       placeholder="{{ __('Transporter offloading freight') }}"
                       {{ ! $canEditRates ? 'disabled' : '' }}>
                @error("deliveryNotes.$ttoId.transporter_offloaded_freight")
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
@endif

@endif

<div class="form-group mt-2">
    <label>{{ __('Comments') }}</label>
    <textarea class="form-control"
              wire:model.debounce.300ms="deliveryNotes.{{ $ttoId }}.comments"
              placeholder="Additional offloading notes..."
              rows="3"></textarea>
    @error("deliveryNotes.$ttoId.comments")
        <span class="text-danger small">{{ $message }}</span>
    @enderror
</div>