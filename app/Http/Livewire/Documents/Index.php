<?php

namespace App\Http\Livewire\Documents;

use App\Models\Agent;
use App\Models\Application;
use App\Models\Asset;
use App\Models\Bill;
use App\Models\Broker;
use App\Models\CashFlow;
use App\Models\ClearingAgent;
use App\Models\Company;
use App\Models\Consignee;
use App\Models\Consignor;
use App\Models\Customer;
use App\Models\CustomsDeclaration;
use App\Models\Department;
use App\Models\Document;
use App\Models\Employee;
use App\Models\Folder;
use App\Models\FreightCharge;
use App\Models\FreightCost;
use App\Models\FreightJob;
use App\Models\GoodsReceived;
use App\Models\Horse;
use App\Models\Incident;
use App\Models\Inventory;
use App\Models\LoadingPoint;
use App\Models\OffloadingPoint;
use App\Models\Payment;
use App\Models\Purchase;
use App\Models\Recovery;
use App\Models\Requisition;
use App\Models\Retread;
use App\Models\Route;
use App\Models\Shipment;
use App\Models\ShipmentLeg;
use App\Models\ShippingContainer;
use App\Models\Ticket;
use App\Models\Trailer;
use App\Models\Training;
use App\Models\Transporter;
use App\Models\Trip;
use App\Models\TruckStop;
use App\Models\Tyre;
use App\Models\Vehicle;
use App\Models\Vendor;
use App\Models\WasteCollection;
use App\Models\WasteDisposal;
use App\Services\DocumentReminderService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{
    use WithFileUploads, WithPagination, \App\Http\Livewire\Concerns\ManagesReminderCopies;
    // ?dashboard=<metric> (e.g. fleet_documents_expiring_30d) shows exactly the dashboard's rows
    use \App\Http\Livewire\Concerns\DashboardDrillDown;

    protected $paginationTheme = 'bootstrap';

    public $perPage = 25;
    public $category;
    public $item_id;

    public $customer;
    public $employee;
    public $trip;
    public $retread;
    public $application;
    public $bill;
    public $consignee;
    public $consignor;
    public $department;
    public $incident;
    public $truck_stop;
    public $loading_point;
    public $offloading_point;
    public $waste_disposal;
    public $waste_collection;
    public $goods_received;
    public $route;
    public $horse;
    public $ticket;
    public $training;
    public $trailer;
    public $requisition;
    public $vehicle;
    public $company;
    public $cash_flow;
    public $recovery;
    public $payment;
    public $asset;
    public $inventory;
    public $tyre;
    public $clearing_agent;
    public $purchase;
    public $vendor;
    public $broker;
    public $transporter;
    public $agent;
    public $freight_job;
    public $shipment;
    public $shipping_container;
    public $shipment_leg;
    public $customs_declaration;
    public $freight_cost;
    public $freight_charge;

    public $customer_id;
    public $employee_id;
    public $trip_id;
    public $retread_id;
    public $application_id;
    public $bill_id;
    public $consignee_id;
    public $consignor_id;
    public $department_id;
    public $incident_id;
    public $truck_stop_id;
    public $loading_point_id;
    public $offloading_point_id;
    public $waste_disposal_id;
    public $waste_collection_id;
    public $goods_received_id;
    public $route_id;
    public $horse_id;
    public $ticket_id;
    public $training_id;
    public $trailer_id;
    public $requisition_id;
    public $vehicle_id;
    public $company_id;
    public $cash_flow_id;
    public $recovery_id;
    public $payment_id;
    public $asset_id;
    public $inventory_id;
    public $tyre_id;
    public $clearing_agent_id;
    public $purchase_id;
    public $vendor_id;
    public $broker_id;
    public $transporter_id;
    public $agent_id;
    public $freight_job_id;
    public $shipment_id;
    public $shipping_container_id;
    public $shipment_leg_id;
    public $customs_declaration_id;
    public $freight_cost_id;
    public $freight_charge_id;
    public $user_id;

    public $document;
    private $documents;
    public $document_id;
    public $folders;
    public $folder;
    public $folder_id;
    public $selectedFolder;
    public $is_open = false;
    public $folder_title;

    public $title;
    public $expires_at;
    /** "Does this document expire?" - the expiry date (and its reminder) only when ticked. */
    public $has_expiry = false;
    public $file;
    public $filename;
    public $rand;

    public bool $expiredDocumentsOnly = false;

    /** Also list versions that were replaced by a renewal. */
    public bool $showReplaced = false;

    // Renewal of an existing document (the old one stays as it is).
    public $renew_document_id;
    public $renew_title;
    public $renew_expires_at;
    public $renew_file;

    /** Version trail shown in the history modal. */
    public $historyDocuments = [];
    public $historyTitle;

    protected $queryString = [
        'expiredDocumentsOnly' => ['as' => 'expired_documents', 'except' => false],
    ];

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'file' => $this->document_id ? 'nullable|file|max:10240' : 'required|file|max:10240',
            'expires_at' => $this->has_expiry ? 'required|date' : 'nullable',
            'folder_id' => 'nullable|integer',
        ];
    }

    private function categoryMap(): array
    {
        return [
            'customer' => ['model' => Customer::class, 'property' => 'customer', 'column' => 'customer_id'],
            'employee' => ['model' => Employee::class, 'property' => 'employee', 'column' => 'employee_id'],
            'trip' => ['model' => Trip::class, 'property' => 'trip', 'column' => 'trip_id'],
            'retread' => ['model' => Retread::class, 'property' => 'retread', 'column' => 'retread_id'],
            'application' => ['model' => Application::class, 'property' => 'application', 'column' => 'application_id'],
            'bill' => ['model' => Bill::class, 'property' => 'bill', 'column' => 'bill_id'],
            'consignee' => ['model' => Consignee::class, 'property' => 'consignee', 'column' => 'consignee_id'],
            'consignor' => ['model' => Consignor::class, 'property' => 'consignor', 'column' => 'consignor_id'],
            'department' => ['model' => Department::class, 'property' => 'department', 'column' => 'department_id'],
            'incident' => ['model' => Incident::class, 'property' => 'incident', 'column' => 'incident_id'],
            'truck_stop' => ['model' => TruckStop::class, 'property' => 'truck_stop', 'column' => 'truck_stop_id'],
            'loading_point' => ['model' => LoadingPoint::class, 'property' => 'loading_point', 'column' => 'loading_point_id'],
            'offloading_point' => ['model' => OffloadingPoint::class, 'property' => 'offloading_point', 'column' => 'offloading_point_id'],
            'waste_disposal' => ['model' => WasteDisposal::class, 'property' => 'waste_disposal', 'column' => 'waste_disposal_id'],
            'waste_collection' => ['model' => WasteCollection::class, 'property' => 'waste_collection', 'column' => 'waste_collection_id'],
            'goods_received' => ['model' => GoodsReceived::class, 'property' => 'goods_received', 'column' => 'goods_received_id'],
            'route' => ['model' => Route::class, 'property' => 'route', 'column' => 'route_id'],
            'horse' => ['model' => Horse::class, 'property' => 'horse', 'column' => 'horse_id'],
            'ticket' => ['model' => Ticket::class, 'property' => 'ticket', 'column' => 'ticket_id'],
            'training' => ['model' => Training::class, 'property' => 'training', 'column' => 'training_id'],
            'trailer' => ['model' => Trailer::class, 'property' => 'trailer', 'column' => 'trailer_id'],
            'requisition' => ['model' => Requisition::class, 'property' => 'requisition', 'column' => 'requisition_id'],
            'vehicle' => ['model' => Vehicle::class, 'property' => 'vehicle', 'column' => 'vehicle_id'],
            'company' => ['model' => Company::class, 'property' => 'company', 'column' => 'company_id'],
            'cash_flow' => ['model' => CashFlow::class, 'property' => 'cash_flow', 'column' => 'cash_flow_id'],
            'recovery' => ['model' => Recovery::class, 'property' => 'recovery', 'column' => 'recovery_id'],
            'payment' => ['model' => Payment::class, 'property' => 'payment', 'column' => 'payment_id'],
            'asset' => ['model' => Asset::class, 'property' => 'asset', 'column' => 'asset_id'],
            'inventory' => ['model' => Inventory::class, 'property' => 'inventory', 'column' => 'inventory_id'],
            'tyre' => ['model' => Tyre::class, 'property' => 'tyre', 'column' => 'tyre_id'],
            'clearing_agent' => ['model' => ClearingAgent::class, 'property' => 'clearing_agent', 'column' => 'clearing_agent_id'],
            'purchase' => ['model' => Purchase::class, 'property' => 'purchase', 'column' => 'purchase_id'],
            'vendor' => ['model' => Vendor::class, 'property' => 'vendor', 'column' => 'vendor_id'],
            'broker' => ['model' => Broker::class, 'property' => 'broker', 'column' => 'broker_id'],
            'transporter' => ['model' => Transporter::class, 'property' => 'transporter', 'column' => 'transporter_id'],
            'agent' => ['model' => Agent::class, 'property' => 'agent', 'column' => 'agent_id'],
            'freight_job' => ['model' => FreightJob::class, 'property' => 'freight_job', 'column' => 'freight_job_id'],
            'shipment' => ['model' => Shipment::class, 'property' => 'shipment', 'column' => 'shipment_id'],
            'shipping_container' => ['model' => ShippingContainer::class, 'property' => 'shipping_container', 'column' => 'shipping_container_id'],
            'shipment_leg' => ['model' => ShipmentLeg::class, 'property' => 'shipment_leg', 'column' => 'shipment_leg_id'],
            'customs_declaration' => ['model' => CustomsDeclaration::class, 'property' => 'customs_declaration', 'column' => 'customs_declaration_id'],
            'freight_cost' => ['model' => FreightCost::class, 'property' => 'freight_cost', 'column' => 'freight_cost_id'],
            'freight_charge' => ['model' => FreightCharge::class, 'property' => 'freight_charge', 'column' => 'freight_charge_id'],
        ];
    }

    public function mount(?int $id = null, ?string $category = null): void
    {
        $this->category = $category ?? 'all';
        $this->item_id = $id;
        $this->rand = rand();
        $this->folders = collect();
        $this->documents = collect();

        $this->loadCategoryRecord();
    }

    private function loadCategoryRecord(): void
    {
        if ($this->category === 'all') {
            return;
        }

        $map = $this->categoryMap()[$this->category] ?? null;

        if (!$map || !$this->item_id) {
            return;
        }

        $this->{$map['property']} = $map['model']::find($this->item_id);
    }

    private function baseDocumentsQuery(): Builder
    {
        $query = Document::query()->with(['user', 'latestMovement.fromUser', 'latestMovement.toUser', 'renewedBy']);

        // Replaced versions live in the document's history, not the list
        // (the expired list in particular: a renewed document needs no action).
        if (!$this->showReplaced || $this->category === 'all') {
            $query->whereNull('renewed_by_id');
        }

        if ($this->category !== 'all') {
            $map = $this->categoryMap()[$this->category] ?? null;

            if ($map) {
                $query->where('category', $this->category)
                    ->where($map['column'], $this->item_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($this->selectedFolder) {
            $query->where('folder_id', $this->selectedFolder);
        }

        // Dashboard drill-down replaces the default "expired" view of All Documents.
        if ($this->category === 'all' && $this->dashboardMetricActive(Document::class)) {
            return $this->applyDashboardMetric($query)->reorder()->orderBy('expires_at');
        }

        if ($this->expiredDocumentsOnly || $this->category === 'all') {
            $query->whereNotNull('expires_at')
                ->where('expires_at', '<', now());
        }

        return $query;
    }

    private function applyDocumentVisibility($query)
    {
        // Shared with the dashboard's "Expired documents" count
        return $query->listVisibleTo(Auth::user());
    }

    private function refreshDocuments(): void
    {
        $this->folders = $this->category === 'all'
            ? collect()
            : Folder::where('category', $this->category)->latest()->get();
        
        $this->documents = $this->applyDocumentVisibility($this->baseDocumentsQuery())->latest()->paginate($this->perPage);
    }

    private function resetInputFields(): void
    {
        $this->title = '';
        $this->document_id = '';
        $this->folder_title = '';
        $this->folder_id = '';
        $this->selectedFolder = '';
        $this->file = null;
        $this->filename = '';
        $this->expires_at = '';
        $this->has_expiry = false;
        $this->resetCopySelection();
        $this->rand = rand();
    }

    /** Expiry to save: none unless "Does this document expire?" is ticked. */
    private function expiryToSave(): ?string
    {
        return $this->has_expiry && $this->expires_at ? Carbon::parse($this->expires_at)->toDateTimeString() : null;
    }

    /** Copy-list choice goes on the document's reminder (made by DocumentObserver on save). */
    private function applyDocumentCopySelection(Document $document): void
    {
        $reminder = app(DocumentReminderService::class)->reminderFor($document);
        if ($reminder) {
            $this->applyCopySelection($reminder);
        }
    }

    public function updatedHasExpiry($value): void
    {
        if (!$value) {
            $this->expires_at = '';
            $this->resetErrorBag('expires_at');
        }
    }

    /**
     * Applications: picking a folder names the document "<Folder> - <Candidate>"
     * when the title is blank or still an earlier suggestion, and the Contract
     * folder pre-fills the expiry from the onboarded employee's contract end
     * date (the expiry makes the usual document reminder).
     */
    public function updatedFolderId($folderId): void
    {
        if ($this->category !== 'application' || !$folderId || $this->document_id) {
            return;
        }

        $folder = Folder::find($folderId);
        $candidate = $this->application?->recruitment_candidate;
        if (!$folder || !$candidate) {
            return;
        }

        $name = trim($candidate->first_name . ' ' . $candidate->last_name);
        $previousSuggestion = str_ends_with((string) $this->title, ' - ' . $name);
        if (blank($this->title) || $previousSuggestion) {
            $this->title = $folder->title . ' - ' . $name;
        }

        if (strcasecmp(trim($folder->title), 'Contract') === 0 && !$this->has_expiry) {
            $endDate = $candidate->employee?->end_date;
            if ($endDate) {
                $this->has_expiry = true;
                $this->expires_at = Carbon::parse($endDate)->toDateString();
            }
        }
    }

    public function setFolder($id): void
    {
        if ($id == $this->selectedFolder) {
            $this->selectedFolder = $this->is_open ? null : $id;
            $this->is_open = !$this->is_open;
        } else {
            $this->selectedFolder = $id;
            $this->is_open = true;
        }
    }

    public function updatedSelectedFolder($selectedFolderId): void
    {
        $this->selectedFolder = $selectedFolderId;
        $this->refreshDocuments();
    }

    public function showDocumentDelete($id): void
    {
        $this->document_id = $id;
        $this->document = Document::find($id);
        $this->dispatchBrowserEvent('show-documentDeleteModal');
    }

    public function deleteDocument(): void
    {
        if ($this->document) {
            $this->document->delete();
        }

        $this->resetInputFields();
        $this->refreshDocuments();

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Document Deleted Successfully!!'),
        ]);
        $this->dispatchBrowserEvent('hide-documentDeleteModal');
    }

    public function showFolderDelete($id): void
    {
        $this->folder_id = $id;
        $this->folder = Folder::find($id);
        $this->dispatchBrowserEvent('show-folderDeleteModal');
    }

    public function deleteFolder(): void
    {
        if ($this->folder && $this->folder->is_locked) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg('This folder is a core system folder and cannot be deleted.'),
            ]);
            $this->dispatchBrowserEvent('hide-folderDeleteModal');
            return;
        }

        if ($this->folder) {
            // One by one so each document's reminder goes too (DocumentObserver).
            $this->folder->documents()->get()->each->delete();
            $this->folder->delete();
        }

        $this->resetInputFields();
        $this->refreshDocuments();

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Folder Deleted Successfully!!'),
        ]);
        $this->dispatchBrowserEvent('hide-folderDeleteModal');
    }

    public function showFolder(): void
    {
        $this->dispatchBrowserEvent('show-folderModal');
    }

    public function storeFolder(): void
    {
        if ($this->category === 'all') {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg('Folders can only be created from a specific module.'),
            ]);
            return;
        }

        $this->validateOnly('folder_title', [
            'folder_title' => 'required|string|max:255',
        ]);

        $folder = Folder::create([
            'user_id' => Auth::id(),
            'category' => $this->category,
            'title' => $this->folder_title,
        ]);

        $this->folder_id = $folder->id;
        $this->dispatchBrowserEvent('hide-folderModal');
        $this->resetInputFields();
        $this->refreshDocuments();

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Folder Created Successfully!!'),
        ]);
    }

    public function editFolder($id): void
    {
        $folder = Folder::find($id);

        if (!$folder) {
            return;
        }

        $this->category = $folder->category;
        $this->folder_title = $folder->title;
        $this->folder_id = $folder->id;

        $this->dispatchBrowserEvent('show-folderEditModal');
    }

    public function updateFolder(): void
    {
        $this->validateOnly('folder_title', [
            'folder_title' => 'required|string|max:255',
        ]);

        $folder = Folder::find($this->folder_id);

        if (!$folder) {
            return;
        }

        if ($folder->is_locked && $this->folder_title !== $folder->title) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg('This folder is a core system folder - its name cannot be changed.'),
            ]);
            return;
        }

        $folder->update([
            'user_id' => Auth::id(),
            'category' => $this->category,
            'title' => $this->folder_title,
        ]);

        $this->dispatchBrowserEvent('hide-folderEditModal');
        $this->resetInputFields();
        $this->refreshDocuments();

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Folder Updated Successfully!!'),
        ]);
    }

    public function store(): void
    {
        if ($this->category === 'all') {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg('Documents can only be uploaded from a specific module.'),
            ]);
            return;
        }

        $this->validate();

        $fileNameToStore = null;

        if ($this->file) {
            $fileNameToStore = $this->storeUploadedFile();
        }

        $document = new Document;
        $this->assignCurrentCategoryToDocument($document);

        $document->title = $this->title;
        $document->filename = $fileNameToStore;
        $document->expires_at = $this->expiryToSave();
        $document->status = $this->calculateStatus($document->expires_at);
        $document->category = $this->category;
        $document->folder_id = $this->folder_id ?: null;
        $document->user_id = Auth::id();
        $document->save();
        $this->applyDocumentCopySelection($document);

        $this->dispatchBrowserEvent('hide-documentModal');
        $this->resetInputFields();
        $this->refreshDocuments();

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Document(s) Uploaded Successfully!!'),
        ]);
    }

    public function edit($id): void
    {
        $document = Document::find($id);

        if (!$document) {
            return;
        }

        $this->document = $document;
        $this->document_id = $document->id;
        $this->user_id = $document->user_id;
        $this->folder_id = $document->folder_id;
        $this->title = $document->title;
        $this->filename = $document->filename;
        $this->expires_at = $document->expires_at ? Carbon::parse($document->expires_at)->format('Y-m-d') : null;
        $this->has_expiry = filled($this->expires_at);

        $this->resetCopySelection();
        if ($reminder = app(DocumentReminderService::class)->reminderFor($document)) {
            $this->loadCopySelection($reminder);
        }

        foreach ($this->categoryMap() as $map) {
            $column = $map['column'];
            $this->{$column} = $document->{$column};
        }

        $this->dispatchBrowserEvent('show-documentEditModal');
    }

    public function update(): void
    {
        if (!$this->document_id) {
            return;
        }

        $this->validate();

        try {
            $document = Document::find($this->document_id);

            if (!$document) {
                return;
            }

            $document->title = $this->title;
            $document->folder_id = $this->folder_id ?: null;

            if ($this->file) {
                $document->filename = $this->storeUploadedFile();
            }

            foreach ($this->categoryMap() as $map) {
                $column = $map['column'];
                if (!empty($this->{$column})) {
                    $document->{$column} = $this->{$column};
                }
            }

            $document->expires_at = $this->expiryToSave();
            $document->status = $this->calculateStatus($document->expires_at);
            $document->update();
            $this->applyDocumentCopySelection($document);

            $this->dispatchBrowserEvent('hide-documentEditModal');
            $this->resetInputFields();
            $this->refreshDocuments();

            $this->dispatchBrowserEvent('alert', [
                'type' => 'success',
                'message' => \App\Support\Localization::msg('Document Updated Successfully!!'),
            ]);
        } catch (\Throwable $e) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg('Something went wrong while updating document(s)!!'),
            ]);
        }
    }

    public function updatedShowReplaced(): void
    {
        $this->resetPage();
    }

    /** Open the renewal form for a document (upload the renewed copy + new expiry). */
    public function renew($id): void
    {
        $document = Document::find($id);

        if (!$document) {
            return;
        }

        if ($document->renewed_by_id) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg('This document has already been renewed. Open its history to see the current version.'),
            ]);
            return;
        }

        $this->resetValidation();
        $this->renew_document_id = $document->id;
        $this->renew_title = $document->title;
        $this->renew_expires_at = '';
        $this->renew_file = null;
        $this->rand = rand();

        // Start from the old version's copy list; it can be changed here.
        $this->resetCopySelection();
        if ($reminder = app(DocumentReminderService::class)->reminderFor($document)) {
            $this->loadCopySelection($reminder);
        }

        $this->dispatchBrowserEvent('show-documentRenewModal');
    }

    public function storeRenewal(): void
    {
        $this->validate([
            'renew_title' => 'required|string|max:255',
            'renew_file' => 'required|file|max:10240',
            'renew_expires_at' => 'required|date',
        ], [], [
            'renew_title' => 'title',
            'renew_file' => 'renewed document',
            'renew_expires_at' => 'new expiry date',
        ]);

        $old = Document::find($this->renew_document_id);

        if (!$old) {
            return;
        }

        try {
            $new = app(DocumentReminderService::class)->renew(
                $old,
                $this->renew_title,
                $this->storeUploadedFile($this->renew_file),
                $this->renew_expires_at
            );
            $this->applyDocumentCopySelection($new);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => collect($e->errors())->flatten()->first(),
            ]);
            return;
        }

        $this->renew_document_id = null;
        $this->renew_title = '';
        $this->renew_expires_at = '';
        $this->renew_file = null;
        $this->resetCopySelection();
        $this->rand = rand();

        $this->dispatchBrowserEvent('hide-documentRenewModal');
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Document renewed. The previous version is kept in its history and a reminder is set for the new expiry date.'),
        ]);
    }

    /** Every version of the document, oldest first. */
    public function showHistory($id): void
    {
        $document = Document::withTrashed()->find($id);

        if (!$document) {
            return;
        }

        $trail = app(DocumentReminderService::class)->trail($document);
        $this->historyTitle = optional($trail->last())->title ?: $document->title;
        $this->historyDocuments = $trail->values()->map(function (Document $doc, $i) {
            $expiry = $doc->expires_at ? Carbon::parse($doc->expires_at) : null;
            $expired = $expiry && $expiry->copy()->endOfDay()->isPast();

            if ($doc->trashed()) {
                $state = ['Deleted', 'secondary'];
            } elseif ($doc->renewed_by_id) {
                $state = ['Replaced' . ($doc->renewed_at ? ' ' . Carbon::parse($doc->renewed_at)->format('d M Y') : ''), 'default'];
            } elseif ($expired) {
                $state = ['Expired', 'danger'];
            } else {
                $state = ['Current', 'success'];
            }

            return [
                'id' => $doc->id,
                'version' => $i + 1,
                'title' => $doc->title,
                'filename' => $doc->filename,
                'url' => $doc->filename && !$doc->trashed() ? asset('myfiles/documents/' . $doc->filename) : null,
                'uploaded_at' => optional($doc->created_at)->format('d M Y'),
                'uploaded_by' => $doc->user ? trim($doc->user->name . ' ' . $doc->user->surname) : 'N/A',
                'expires_at' => $expiry ? $expiry->format('d M Y') : 'No expiry',
                'expired' => $expired,
                'state' => $state[0],
                'state_class' => $state[1],
            ];
        })->all();

        $this->dispatchBrowserEvent('show-documentHistoryModal');
    }

    private function storeUploadedFile($file = null): string
    {
        $file = $file ?: $this->file;
        $fileNameWithExt = $file->getClientOriginalName();
        $filename = pathinfo($fileNameWithExt, PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $fileNameToStore = $filename . '_' . time() . '.' . $extension;

        $file->storeAs('/documents', $fileNameToStore, 'my_files');

        return $fileNameToStore;
    }

    private function assignCurrentCategoryToDocument(Document $document): void
    {
        $map = $this->categoryMap()[$this->category] ?? null;

        if ($map) {
            $document->{$map['column']} = $this->item_id;
        }
    }

    private function calculateStatus($expiresAt): int
    {
        if (!$expiresAt) {
            return 1;
        }

        return Carbon::parse($expiresAt)->endOfDay()->isPast() ? 0 : 1;
    }

    public function render()
    {
        $this->refreshDocuments();

        return view('livewire.documents.index', [
            'documents' => $this->documents,
            'folders' => $this->folders,
            'copyList' => $this->copyList(),
            'copyEmployees' => $this->copyEmployeeOptions(),
        ]);
    }
}
