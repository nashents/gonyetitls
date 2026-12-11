{{-- Reversal filter for GRV / dispatch lists; see App\Http\Livewire\Concerns\FiltersReversal --}}
<div class="{{ $class ?? 'col-lg-2' }}" @isset($style) style="{{ $style }}" @endisset>
    <div class="input-group">
        <span class="input-group-addon">
            {{ __('Reversal') }}
        </span>
        <select wire:model="reversal_status" class="form-control" aria-label="Reversal">
            <option value="">{{ __('All') }}</option>
            @foreach ($this->reversalStatusOptions() as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
