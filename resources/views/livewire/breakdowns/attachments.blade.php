<div>
    <div wire:ignore.self class="modal fade" id="reportAttachmentsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fa fa-camera"></i> {{ __('Photos / Attachments') }}
                        @if ($report)
                            <small>{{ $report->breakdown_number }} ({{ $report->category }}, {{ $report->equipment_label }})</small>
                        @endif
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </h4>
                </div>
                <div class="modal-body">
                    @if ($report)
                        @if ($files->isEmpty())
                            <p class="text-muted">{{ __('No photos or files attached yet.') }}</p>
                        @else
                            <div class="row">
                                @foreach ($files as $file)
                                    @php
                                        $url = $file->filename ? asset('myfiles/documents/' . $file->filename) : null;
                                        $ext = strtolower(pathinfo((string) $file->filename, PATHINFO_EXTENSION));
                                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']);
                                        $isVideo = in_array($ext, ['mp4', 'mov', '3gp']);
                                        $label = preg_replace('/^' . preg_quote($report->breakdown_number, '/') . ' - /', '', (string) $file->title);
                                    @endphp
                                    <div class="col-md-3 col-sm-4 col-xs-6" wire:key="report-attachment-{{ $file->id }}" style="margin-bottom: 15px;">
                                        <div style="border: 1px solid #ddd; border-radius: 4px; padding: 5px; text-align: center;">
                                            <a href="{{ $url }}" target="_blank">
                                                @if ($isImage)
                                                    <img src="{{ $url }}" alt="{{ $label }}" style="width: 100%; height: 120px; object-fit: cover; border-radius: 3px;">
                                                @else
                                                    <div style="height: 120px; line-height: 120px;">
                                                        <i class="fa {{ $isVideo ? 'fa-file-video-o' : ($ext === 'pdf' ? 'fa-file-pdf-o' : 'fa-file-o') }} fa-4x text-muted"></i>
                                                    </div>
                                                @endif
                                            </a>
                                            <small class="d-block" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $label }}">{{ $label }}</small>
                                            <small class="d-block text-muted">{{ $file->user ? $file->user->name . ' ' . $file->user->surname : '' }}, {{ $file->created_at?->format('d M Y H:i') }}</small>
                                            <a href="{{ $url }}" target="_blank" style="color: blue; text-decoration: underline;"><small>{{ __('Open') }}</small></a>
                                            @if ($this->canDelete($file))
                                                @if ($delete_id == $file->id)
                                                    <small class="d-block">{{ __('Delete?') }}
                                                        <a href="#" wire:click.prevent="delete" class="text-danger"><strong>{{ __('Yes') }}</strong></a> /
                                                        <a href="#" wire:click.prevent="$set('delete_id', null)">{{ __('No') }}</a>
                                                    </small>
                                                @else
                                                    | <a href="#" wire:click.prevent="confirmDelete({{ $file->id }})" class="text-danger"><small><i class="fa fa-trash"></i> {{ __('Delete') }}</small></a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <hr>
                        <form wire:submit.prevent="upload">
                            @include('livewire.breakdowns.partials.attachment-input', ['inputId' => 'report-attachments-popup-' . $report->id, 'label' => 'Add Photos / Files'])
                            <button type="submit" class="btn btn-primary btn-rounded" wire:loading.attr="disabled" wire:target="attachments,upload" @if (empty($attachments)) disabled @endif>
                                <i class="fa fa-upload"></i> {{ __('Attach') }}
                            </button>
                        </form>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i> {{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
