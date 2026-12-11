<div>
    <x-loading/>

    @include('livewire.documents.partials.styles')

    @php
        $canUpload = Auth::user()->employee && $trip->authorization == "approved";
        $canAct = Auth::user()->category == "employee" || Auth::user()->category == "admin";
    @endphp

    <div class="documents-toolbar">
        <div class="documents-title">
            <h4><i class="fa fa-file"></i> {{ __('Trip Documents') }}</h4>
            <small>{{ __('PODs, CD3s and drop-off slips for trip') }} {{ $trip->trip_number }}.</small>
        </div>

        @if($canUpload)
            <div class="documents-actions">
                <a href="#" data-toggle="modal" data-target="#documentModal" class="btn btn-default">
                    <i class="fa fa-plus-square-o"></i> {{ __('Document') }}
                </a>
            </div>
        @endif
    </div>

    <div class="documents-list">
        @forelse ($documents as $document)
            @php
                $extension = strtolower(pathinfo((string) $document->filename, PATHINFO_EXTENSION));
                if ($extension === 'pdf') {
                    $icon = 'fa-file-pdf-o';
                } elseif (in_array($extension, ['xls', 'xlsx', 'csv'])) {
                    $icon = 'fa-file-excel-o';
                } elseif (in_array($extension, ['doc', 'docx'])) {
                    $icon = 'fa-file-word-o';
                } elseif (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $icon = 'fa-file-image-o';
                } else {
                    $icon = 'fa-file-o';
                }
                $submittedOn = $document->date ? \Carbon\Carbon::parse($document->date) : null;
                $mine = is_null($document->user_id) || $document->user_id == Auth::id() || Auth::user()->is_admin();
            @endphp

            <div class="doc-card" wire:key="trip-doc-{{ $document->id }}">
                <div class="doc-main">
                    <div class="doc-icon">
                        <i class="fa {{ $icon }}"></i>
                    </div>

                    <div class="doc-name">
                        <a href="{{ asset('myfiles/documents/'.$document->filename) }}" target="_blank">
                            {{ $document->titleLabel() }}
                        </a>
                        <small class="doc-file-name">{{ $document->filename }}</small>
                        @if($document->document_number)
                            <span class="badge bg-info">#{{ $document->document_number }}</span>
                        @endif
                    </div>
                </div>

                <div class="doc-meta">
                    @if($submittedOn)
                        <span class="badge bg-success">{{ __('Submitted') }} {{ $submittedOn->format('d M Y') }}</span>
                    @else
                        <span class="badge bg-secondary">{{ __('Submission date not set') }}</span>
                    @endif
                    <small class="text-muted d-block">
                        {{ __('Uploaded by:') }} {{ $document->user ? $document->user->name.' '.$document->user->surname : 'N/A' }}
                    </small>
                    <small class="text-muted d-block">{{ __('Uploaded on:') }} {{ optional($document->created_at)->format('d M Y') }}</small>

                    @if($lastMove = optional($document->document)->latestMovement)
                        <small class="d-block">
                            @if($lastMove->status === 'pending')
                                <span class="badge bg-warning">{{ __('In transit to') }} {{ $lastMove->toLabel() }}</span>
                            @elseif($lastMove->status === 'received')
                                <i class="fa fa-user"></i> {{ __('With') }} {{ $lastMove->toLabel() }}@if($lastMove->location) · {{ $lastMove->location }}@endif
                            @else
                                <i class="fa fa-user"></i> {{ __('With') }} {{ $lastMove->fromLabel() }}
                            @endif
                        </small>
                    @endif
                </div>

                <div class="doc-actions">
                    <a href="{{ route('trip_documents.custody', $document->id) }}" title="{{ __('Chain of custody / hand over') }}"><i class="fa fa-exchange color-primary"></i></a>
                    @if($canAct && $mine)
                        <a href="#" wire:click.prevent="edit({{ $document->id }})" title="{{ __('Edit') }}"><i class="fa fa-edit color-success"></i></a>
                        <a href="#" wire:click.prevent="showDelete({{ $document->id }})" title="{{ __('Delete') }}"><i class="fa fa-trash color-danger"></i></a>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-docs">
                <i class="fa fa-folder-open"></i><br>
                {{ __('No trip documents uploaded.') }}
            </div>
        @endforelse
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="tripDocumentDeleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                    <center><strong>{{ __('Are you sure you want to delete this Document?') }}</strong></center>
                </div>
                <div class="modal-footer no-border">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal">
                            <i class="fa fa-times"></i> {{ __('Close') }}
                        </button>
                        <button wire:click.prevent="delete()" class="btn bg-black btn-wide btn-rounded">
                            <i class="fa fa-trash"></i> {{ __('Delete') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="documentModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog  mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-plus"></i> {{ __('Add Trip Document(s)') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expiry_date">{{ __('Document #') }}</label>
                                <input type="text" class="form-control"  wire:model.debounce.300ms="document_number.0" placeholder="{{ __('Document#') }}" >
                                @error('document_number.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="title">{{ __('Title') }}<span class="required" style="color: red">*</span></label>
                                <select  class="form-control"  wire:model.debounce.300ms="title.0" required>
                                    <option value="">{{ __('Select Title') }}</option>
                                    <option value="POD">{{ __('POD') }}</option>
                                    <option value="CD3">{{ __('CD3') }}</option>
                                    <option value="CDOS">{{ __('Container Drop-Off Slip') }}</option>
                                </select>
                                @error('title.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="file">{{ __('Upload File') }}<span class="required" style="color: red">*</span></label>
                                <input type="file" class="form-control"  wire:model.debounce.300ms="file.0" placeholder="{{ __('Upload File') }}" id="{{ $rand }}" required>
                                @error('file.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="file">{{ __('Submitted On') }}</label>
                                <input type="date" class="form-control"  wire:model.debounce.300ms="date.0" placeholder="{{ __('Document Submitted On') }}">
                                @error('date.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                   
                        @foreach ($inputs as $key => $value)
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="expiry_date">{{ __('Document#') }}</label>
                                    <input type="text" class="form-control"  wire:model.debounce.300ms="document_number.{{ $value }}" placeholder="{{ __('Document#') }}" >
                                    @error('document_number.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">{{ __('Title') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control"  wire:model.debounce.300ms="title.{{ $value }}" required>
                                        <option value="">{{ __('Select Title') }}</option>
                                        <option value="POD">{{ __('POD') }}</option>
                                        <option value="CD3">{{ __('CD3') }}</option>
                                        <option value="CDOS">{{ __('Container Drop-Off Slip') }}</option>
                                    </select>
                                    @error('title.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="file">{{ __('Upload File') }}<span class="required" style="color: red">*</span></label>
                                    <input type="file" class="form-control"  wire:model.debounce.300ms="file.{{$value}}" id="{{ $rand }}" placeholder="{{ __('File Upload') }}" required>
                                    @error('file.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="file">{{ __('Submitted On') }}</label>
                                    <input type="date" class="form-control"  wire:model.debounce.300ms="date.{{$value}}" placeholder="{{ __('Document Submitted On') }}">
                                    @error('date.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                </div>
                            </div>
                                </div>
                        @endforeach
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i> {{ __('Document') }}</button>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="documentEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog  mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-edit"></i> {{ __('Edit Trip Document') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expiry_date">{{ __('Document#') }}</label>
                                <input type="text" class="form-control"  wire:model.debounce.300ms="document_number" placeholder="{{ __('Document#') }}" >
                                @error('document_number') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="title">{{ __('Title') }}<span class="required" style="color: red">*</span></label>
                            <select  class="form-control"  wire:model.debounce.300ms="title" required>
                            <option value="">{{ __('Select Title') }}</option>
                            <option value="POD">{{ __('POD') }}</option>
                            <option value="CD3">{{ __('CD3') }}</option>
                            <option value="CDOS">{{ __('Container Drop-Off Slip') }}</option>
                            </select>
                            @error('title') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="file">{{ __('Upload File') }}</label>
                                <small style="color: red">{{ __('Selected File:') }} <a href="{{asset('myfiles/documents/'.$filename)}}"><i class="fa fa-file"></i> {{$filename}}</a></small>
                                <input type="file" class="form-control"  wire:model.debounce.300ms="file" placeholder="{{ __('Upload File') }}" />
                                @error('file') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="file">{{ __('Submitted On') }}</label>
                                <input type="date" class="form-control"  wire:model.debounce.300ms="date" placeholder="{{ __('Document Submitted On') }}">
                                @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                   

                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>
</div>

