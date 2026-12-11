<div>
    <x-loading/>

    @include('livewire.documents.partials.styles')

    @php
       $canManageDocuments = true;

    if (isset($employee) && Auth::user()->employee && Auth::user()->employee->id == $employee->id) {
        $canManageDocuments = false;
    }

    /*
        Supports both:
        1. Collection: Document::get()
        2. Paginator: Document::paginate()
    */
    $documentsCollection = $documents instanceof \Illuminate\Pagination\AbstractPaginator
        ? collect($documents->items())
        : collect($documents ?? []);

    $uncategorized_documents = $documentsCollection->where('folder_id', null);
    @endphp

    <div class="documents-toolbar">
        <div class="documents-title">
            @php $fromDashboard = $category === 'all' && $this->dashboardMetricActive(\App\Models\Document::class); @endphp
            <h4>
                <i class="fa fa-file"></i>
                {{ $fromDashboard ? $this->dashboardMetricLabel() : ($category === 'all' ? 'Expired Documents' : 'Documents') }}
            </h4>
            <small>
                {{ $fromDashboard ? 'Soonest expiry first.' : ($category === 'all' ? 'Showing expired documents across all modules.' : 'Manage uploaded files, folders, and expiry tracking.') }}
            </small>
        </div>

        @if($category !== 'all')
            <label class="mb-0" style="font-weight: normal; white-space: nowrap;" title="{{ __('Older versions that were replaced by a renewal') }}">
                <input type="checkbox" wire:model="showReplaced"> {{ __('Show replaced versions') }}
            </label>
        @endif

        @if($canManageDocuments)
            <div class="documents-actions">
                <a href="#" data-toggle="modal" data-target="#documentModal" class="btn btn-default">
                    <i class="fa fa-plus-square-o"></i> {{ __('Document') }}
                </a>
                <a href="#" data-toggle="modal" data-target="#folderModal" class="btn btn-default">
                    <i class="fa fa-plus-square-o"></i> {{ __('Folder') }}
                </a>
            </div>
        @endif
    </div>

    @if($category === 'all')
        @include('partials.dashboard-drilldown')
        <div class="documents-list">
            @forelse ($documentsCollection as $document)
                @include('livewire.documents.partials.document-row', [
                    'document' => $document,
                    'canManageDocuments' => $canManageDocuments
                ])
            @empty
                <div class="empty-docs">
                    <i class="fa fa-folder-open"></i><br>
                    {{ ($fromDashboard ?? false) ? 'No documents match.' : 'No expired documents found.' }}
                </div>
            @endforelse
        </div>

        @if($documents instanceof \Illuminate\Pagination\AbstractPaginator)
            <div class="documents-pagination">
                {{ $documents->links() }}
            </div>
        @endif
    @else
        @if ($folders && $folders->count() > 0)
            @foreach ($folders as $folder)
                <div class="document-folder">
                    <div class="document-folder-header">
                        <div>
                            @if ($selectedFolder != $folder->id)
                                <a href="#" wire:click.prevent="setFolder({{ $folder->id }})">
                                    <i class="fa fa-folder"></i> {{ $folder->title }}
                                </a>
                            @else
                                <a href="#" wire:click.prevent="setFolder({{ $folder->id }})">
                                    <i class="fa fa-folder-open"></i> {{ $folder->title }}
                                </a>
                            @endif
                        </div>

                        @if($canManageDocuments)
                            <div>
                                <a href="#" wire:click.prevent="editFolder({{ $folder->id }})">
                                    <i class="fa fa-edit color-success"></i>
                                </a>
                                <a href="#" wire:click.prevent="showFolderDelete({{ $folder->id }})">
                                    <i class="fa fa-trash color-danger"></i>
                                </a>
                            </div>
                        @endif
                    </div>

                    @if ($selectedFolder == $folder->id)
                        @php
                            $folder_documents = $documentsCollection->where('folder_id', $selectedFolder);
                        @endphp

                        <div class="documents-list">
                            @forelse ($folder_documents as $document)
                                @include('livewire.documents.partials.document-row', [
                                    'document' => $document,
                                    'canManageDocuments' => $canManageDocuments
                                ])
                            @empty
                                <div class="empty-docs">{{ __('No documents in this folder.') }}</div>
                            @endforelse
                        </div>
                    @endif
                </div>
            @endforeach
        @endif

        @if ($uncategorized_documents->count() > 0)
            <div class="documents-list">
                @foreach ($uncategorized_documents as $document)
                    @include('livewire.documents.partials.document-row', [
                        'document' => $document,
                        'canManageDocuments' => $canManageDocuments
                    ])
                @endforeach
            </div>
        @elseif(!$folders || $folders->count() == 0)
            <div class="empty-docs">
                <i class="fa fa-folder-open"></i><br>
                {{ __('No documents found.') }}
            </div>
        @endif

        @if($documents instanceof \Illuminate\Pagination\AbstractPaginator)
            <div class="documents-pagination">
                {{ $documents->links() }}
            </div>
        @endif
    @endif

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="documentModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label">
                        <i class="fa fa-plus"></i> {{ __('Add Document(s)') }}
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </h4>
                </div>

                <form wire:submit.prevent="store()">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">{{ __('Folders') }}</label>
                                    <select wire:model.debounce.300ms="folder_id" class="form-control">
                                        <option value="">{{ __('Select Folder') }}</option>
                                        @foreach ($folders as $folder)
                                            <option value="{{ $folder->id }}">{{ $folder->title }}</option>
                                        @endforeach
                                    </select>
                                    <small>
                                        <a href="#" wire:click.prevent="showFolder()">
                                            <i class="fa fa-plus-square-o"></i> {{ __('New Folder') }}
                                        </a>
                                    </small>
                                    @error('folder_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                @if (isset($purchase))
                                    <div class="form-group">
                                        <label for="title">{{ __('Titles') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="title" class="form-control" required>
                                            <option value="">{{ __('Select Title') }}</option>
                                            <option value="Invoice">{{ __('Invoice') }}</option>
                                            <option value="Quotation 1">{{ __('Quotation 1') }}</option>
                                            <option value="Quotation 2">{{ __('Quotation 2') }}</option>
                                            <option value="Quotation 3">{{ __('Quotation 3') }}</option>
                                            <option value="Receipt">{{ __('Receipt') }}</option>
                                        </select>
                                        @error('title') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                @else
                                    <div class="form-group">
                                        <label for="title">{{ __('Title') }}<span class="required" style="color: red">*</span></label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="title" placeholder="{{ __('Enter Document Title') }}" required>
                                        @error('title') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="file">{{ __('Upload File') }}<span class="required" style="color: red">*</span></label>
                                    <input type="file" class="form-control" wire:model.debounce.300ms="file" id="{{ $rand }}" placeholder="{{ __('Upload File') }}" required>
                                    @error('file') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        @include('livewire.documents.partials.expiry-fields')
                    </div>

                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal">
                                <i class="fa fa-times"></i> {{ __('Close') }}
                            </button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded">
                                <i class="fa fa-save"></i> {{ __('Save') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="folderModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label">
                        <i class="fa fa-plus"></i> {{ __('Add Folder') }}
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </h4>
                </div>

                <form wire:submit.prevent="storeFolder()">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="title">{{ __('Title') }}<span class="required" style="color: red">*</span></label>
                            <input type="text" class="form-control" wire:model.debounce.300ms="folder_title" placeholder="{{ __('Enter Folder Title') }}" required>
                            @error('folder_title') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal">
                                <i class="fa fa-times"></i> {{ __('Close') }}
                            </button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded">
                                <i class="fa fa-save"></i> {{ __('Save') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="folderEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label">
                        <i class="fa fa-edit"></i> {{ __('Edit Folder') }}
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </h4>
                </div>

                <form wire:submit.prevent="updateFolder()">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="title">{{ __('Title') }}<span class="required" style="color: red">*</span></label>
                            <input type="text" class="form-control" wire:model.debounce.300ms="folder_title" placeholder="{{ __('Enter Folder Title') }}" required>
                            @error('folder_title') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal">
                                <i class="fa fa-times"></i> {{ __('Close') }}
                            </button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded">
                                <i class="fa fa-refresh"></i> {{ __('Update') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="documentRenewModal" tabindex="-1" role="dialog" aria-labelledby="documentRenewLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="documentRenewLabel">
                        <i class="fa fa-refresh"></i> {{ __('Renew Document') }}
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </h4>
                </div>

                <form wire:submit.prevent="storeRenewal()">
                    <div class="modal-body">
                        <p class="text-muted">
                            Upload the renewed copy. It becomes the current version; the old one keeps its file and expiry date
                            and stays in this document's history. Its reminder is closed and a new one is set for the new expiry date.
                        </p>

                        <div class="form-group">
                            <label for="renew_title">{{ __('Title') }}<span class="required" style="color: red">*</span></label>
                            <input type="text" id="renew_title" class="form-control" wire:model.defer="renew_title" required>
                            @error('renew_title') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="renew_file_{{ $rand }}">{{ __('Renewed Document') }}<span class="required" style="color: red">*</span></label>
                                    <input type="file" class="form-control" wire:model="renew_file" id="renew_file_{{ $rand }}" required>
                                    <div wire:loading wire:target="renew_file"><small class="text-muted">{{ __('Uploading...') }}</small></div>
                                    @error('renew_file') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="renew_expires_at">{{ __('New Expiry Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" id="renew_expires_at" class="form-control" wire:model.defer="renew_expires_at" required>
                                    @error('renew_expires_at') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        @include('livewire.fitnesses.partials.copy-list')
                    </div>

                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal">
                                <i class="fa fa-times"></i> {{ __('Close') }}
                            </button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="renew_file,storeRenewal">
                                <i class="fa fa-refresh"></i> {{ __('Renew') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="documentHistoryModal" tabindex="-1" role="dialog" aria-labelledby="documentHistoryLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="documentHistoryLabel">
                        <i class="fa fa-history"></i> {{ __('Document History:') }} {{ $historyTitle }}
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </h4>
                </div>

                <div class="modal-body">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>{{ __('Version') }}</th>
                                <th>{{ __('Document') }}</th>
                                <th>{{ __('Uploaded') }}</th>
                                <th>{{ __('Expiry') }}</th>
                                <th>{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($historyDocuments as $version)
                                <tr wire:key="doc-history-{{ $version['id'] }}">
                                    <td>v{{ $version['version'] }}</td>
                                    <td>
                                        @if($version['url'])
                                            <a href="{{ $version['url'] }}" target="_blank"><i class="fa fa-file"></i> {{ $version['title'] }}</a>
                                        @else
                                            {{ $version['title'] }}
                                        @endif
                                        <small class="text-muted d-block">{{ $version['filename'] }}</small>
                                    </td>
                                    <td>{{ $version['uploaded_at'] }}<small class="text-muted d-block">{{ $version['uploaded_by'] }}</small></td>
                                    <td class="{{ $version['expired'] ? 'text-danger' : '' }}">{{ $version['expires_at'] }}</td>
                                    <td><span class="badge bg-{{ $version['state_class'] }}">{{ $version['state'] }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">{{ __('No versions found.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal">
                        <i class="fa fa-times"></i> {{ __('Close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div data-backdrop="static" data-keyboard="false" class="modal fade" id="documentDeleteModal" tabindex="-1" role="dialog">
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
                        <button wire:click.prevent="deleteDocument()" class="btn bg-black btn-wide btn-rounded">
                            <i class="fa fa-trash"></i> {{ __('Delete') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div data-backdrop="static" data-keyboard="false" class="modal fade" id="folderDeleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                    <center><strong>{{ __('Are you sure you want to delete this Folder?') }}</strong></center>
                </div>

                <div class="modal-footer no-border">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal">
                            <i class="fa fa-times"></i> {{ __('Close') }}
                        </button>
                        <button wire:click.prevent="deleteFolder()" class="btn bg-black btn-wide btn-rounded">
                            <i class="fa fa-trash"></i> {{ __('Delete') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="documentEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label">
                        <i class="fa fa-edit"></i> {{ __('Edit Document') }}
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </h4>
                </div>

                <form wire:submit.prevent="update()">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">{{ __('Folders') }}</label>
                                    <select wire:model.debounce.300ms="folder_id" class="form-control">
                                        <option value="">{{ __('Select Folder') }}</option>
                                        @foreach ($folders as $folder)
                                            <option value="{{ $folder->id }}">{{ $folder->title }}</option>
                                        @endforeach
                                    </select>
                                    <small>
                                        <a href="#" wire:click.prevent="showFolder()">
                                            <i class="fa fa-plus-square-o"></i> {{ __('New Folder') }}
                                        </a>
                                    </small>
                                    @error('folder_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                @if (isset($purchase))
                                    <div class="form-group">
                                        <label for="title">{{ __('Titles') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="title" class="form-control" required>
                                            <option value="">{{ __('Select Title') }}</option>
                                            <option value="Invoice">{{ __('Invoice') }}</option>
                                            <option value="Quotation 1">{{ __('Quotation 1') }}</option>
                                            <option value="Quotation 2">{{ __('Quotation 2') }}</option>
                                            <option value="Quotation 3">{{ __('Quotation 3') }}</option>
                                            <option value="Receipt">{{ __('Receipt') }}</option>
                                        </select>
                                        @error('title') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                @else
                                    <div class="form-group">
                                        <label for="title">{{ __('Title') }}<span class="required" style="color: red">*</span></label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="title" placeholder="{{ __('Enter Document Title') }}" required>
                                        @error('title') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="file">{{ __('Upload File') }}</label>

                                    @if($filename)
                                        <small style="color: red">
                                            {{ __('Selected File:') }}
                                            <a href="{{ asset('myfiles/documents/'.$filename) }}" target="_blank">
                                                <i class="fa fa-file"></i> {{ $filename }}
                                            </a>
                                        </small>
                                    @endif

                                    <input type="file" class="form-control" wire:model.debounce.300ms="file" id="{{ $rand }}" placeholder="{{ __('Upload File') }}">
                                    @error('file') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        @include('livewire.documents.partials.expiry-fields')
                    </div>

                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal">
                                <i class="fa fa-times"></i> {{ __('Close') }}
                            </button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded">
                                <i class="fa fa-save"></i> {{ __('Update') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> 