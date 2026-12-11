{{--
    "Does this document expire?" + expiry date + reminder copy list, for the
    document add / edit modals (Documents\Index). Needs $has_expiry, $expires_at
    and the ManagesReminderCopies state ($copyList, $copyEmployees ...).
--}}
<div class="row">
    <div class="col-md-12">
        <div class="form-group" style="margin-bottom: 8px;">
            <label style="font-weight: 600; cursor: pointer;">
                <input type="checkbox" wire:model="has_expiry"> {{ __('Does this document expire?') }}
            </label>
        </div>
    </div>
</div>

@if($has_expiry)
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="expires_at_{{ $rand }}">{{ __('Expiry Date') }}<span class="required" style="color: red">*</span></label>
                <input type="date" id="expires_at_{{ $rand }}" class="form-control" wire:model.defer="expires_at" required>
                @error('expires_at') <span class="error" style="color:red">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="col-md-6">
            <small class="text-muted d-block" style="margin-top: 26px;">
                <i class="fa fa-bell-o"></i> {{ __('A reminder is set automatically: emails 30, 14, 7 and 1 day before expiry.') }}
            </small>
        </div>
    </div>

    @include('livewire.fitnesses.partials.copy-list')
@endif
