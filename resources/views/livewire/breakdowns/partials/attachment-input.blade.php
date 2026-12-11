{{-- Photos / files for an Incident/Defect Report form (HandlesReportAttachments). Pass $inputId (unique per page). --}}
<div class="form-group">
    <label><i class="fa fa-camera"></i> {{ $label ?? 'Photos / Attachments' }} <small class="text-muted">{{ __('(optional, up to 10 files, 12 MB each)') }}</small></label>
    <input type="file" id="{{ $inputId }}" wire:model="attachments" multiple
           accept="image/*,video/*,.pdf,.doc,.docx,.xls,.xlsx" class="form-control">
    <div wire:loading wire:target="attachments" class="text-muted"><i class="fa fa-spinner fa-spin"></i> {{ __('Uploading...') }}</div>
    @error('attachments') <span class="text-danger error">{{ $message }}</span>@enderror
    @foreach ($errors->get('attachments.*') as $messages)
        <span class="text-danger error d-block">{{ $messages[0] }}</span>
    @endforeach
    @if (! empty($attachments))
        <div style="margin-top: 8px;">
            @foreach ($attachments as $i => $file)
                @php
                    $isImage = false;
                    try { $isImage = $file && str_starts_with((string) $file->getMimeType(), 'image/') && $file->isPreviewable(); } catch (\Throwable $e) { $isImage = false; }
                @endphp
                <div wire:key="{{ $inputId }}-pick-{{ $i }}" style="display: inline-block; margin: 0 8px 8px 0; text-align: center; vertical-align: top; width: 90px;">
                    @if ($isImage)
                        <img src="{{ $file->temporaryUrl() }}" alt="" style="width: 90px; height: 70px; object-fit: cover; border: 1px solid #ddd; border-radius: 3px;">
                    @else
                        <div style="width: 90px; height: 70px; border: 1px solid #ddd; border-radius: 3px; line-height: 70px;"><i class="fa fa-file-o fa-2x text-muted"></i></div>
                    @endif
                    <small class="d-block text-muted" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $file?->getClientOriginalName() }}">{{ $file?->getClientOriginalName() }}</small>
                    <a href="#" wire:click.prevent="removeAttachmentUpload({{ $i }})" class="text-danger"><small><i class="fa fa-times"></i> {{ __('Remove') }}</small></a>
                </div>
            @endforeach
        </div>
    @endif
</div>
