<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Dispose;
use Livewire\Component;
use App\Models\Inventory;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Imports\InventoriesImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Services\Accounting\OpeningStockJournalService;
use App\Services\Sage\SageIntegration;
use App\Services\Sage\SagePullService;
use App\Http\Livewire\Concerns\PullsFromSage;
use App\Services\Sage\Concerns\ResolvesSageIntegration;

class Index extends Component
{
    use WithFileUploads;
    use WithPagination;
    use \App\Http\Livewire\Concerns\DashboardDrillDown;
    use PullsFromSage;
    use ResolvesSageIntegration;

    /** Sage integration gate — controls the "Pull stock from Sage" button. */
    public function getSageEnabledProperty()
    {
        return SageIntegration::enabledForUser();
    }

    /** Import current Sage on-hand (ITEMWAREHOUSEINFO) as opening-balance inventory. */
    public function pullFromSage()
    {
        if (! $this->sageEnabled) {
            return;
        }

        $user      = Auth::user();
        $companyId = optional(optional($user)->employee)->company_id
            ?? optional($user)->company_id
            ?? optional(optional($user)->company)->id;

        // Refuse up-front (before queueing) when Sage's stock can't be valued yet —
        // e.g. Sage base is ZAR, the company is USD, and no exchange rate is set.
        if ($companyId && ($integration = $this->activeSageIntegration((int) $companyId))) {
            $service = new SagePullService($this->sageDriverFor($integration), $integration, (int) $companyId, (int) $user->id);
            if ($reason = $service->inventoryPullBlockReason()) {
                $this->dispatchBrowserEvent('alert', ['type' => 'warning', 'message' => $reason]);
                return;
            }
        }

        $this->dispatchSagePull('inventory', 'inventory stock');
    }

    protected $paginationTheme = 'bootstrap';
    public $search;
    protected $queryString = ['search'];

    private $inventories;
    public $inventory;
    public $inventory_id;
    public $dispose;
    public $comments;
    public $date;
    public $importFile;
    public $opening_date;

    public function mount(){
        $this->resetPage();
    }

    public function updated($value){
        $this->validateOnly($value);
    }
    protected $rules = [
        'date' => 'required',
        'comments' => 'required',
        'dispose' => 'required',
    ];

    private function resetInputFields(){
        $this->dispose = '';
        $this->comments = '';
        $this->date = '';

    }

    public function showDispose($id){
        $this->inventory_id = $id;
        $this->inventory = Inventory::find($id);
        $this->dispatchBrowserEvent('show-disposeModal');

    }

    public function dispose(){
        $dispose = new Dispose;
        $dispose->user_id = Auth::user()->id;
        $dispose->inventory_id = $this->inventory_id;
        $dispose->comments = $this->comments;
        $dispose->date = $this->date;
        $dispose->save();

        $inventory = Inventory::find($this->inventory_id);
        $inventory->disposed = $this->dispose;
        $inventory->status = 0;
        $inventory->update();

        $this->dispatchBrowserEvent('hide-disposeModal');

        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Inventory Item Disposed Successfully!!")
        ]);
        return redirect()->route('disposes.index');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Opening stock import: rows + their DR Spares Inventory / CR Opening
     * Balance Equity journal go in together or not at all.
     */
    public function importInventory(){

        $this->validate([
            'importFile' => 'required|file|mimes:xlsx,xls,csv',
            'opening_date' => 'nullable|date',
        ]);

        $date = $this->opening_date ?: now()->toDateString();
        $reference = 'OB-STOCK-' . now()->format('YmdHis');

        try {
            [$count, $entry] = DB::transaction(function () use ($date, $reference) {
                $lastId = Inventory::withTrashed()->max('id') ?? 0;

                (new InventoriesImport($date))->import($this->importFile);

                $imported = Inventory::where('id', '>', $lastId)
                    ->where('user_id', Auth::id())
                    ->where('purchase_type', InventoriesImport::PURCHASE_TYPE)
                    ->get();

                return [$imported->count(), app(OpeningStockJournalService::class)->post($imported, $date, $reference)];
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            $this->addError('importFile', 'Import failed, nothing was imported: ' . $e->getMessage());
            return;
        }

        $this->dispatchBrowserEvent('hide-inventoryImportModal');
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>"{$count} opening stock item(s) imported" . ($entry ? " - posted to Spares Inventory / Opening Balance Equity ({$entry->journal_number})" : ' (no value to post)')
        ]);

        return redirect(request()->header('Referer'));
      
    }

    public function render()
    {

        $query = Inventory::query()
        ->withReservedQty()
        ->with([
            'product',
            'product.brand',
            'product.category',
            'product.category_value',
            'bin',
            'rack',
            'store',
            'vendor',
            'currency',
            'user',
            'goods_received',
        ]);

        // Dashboard drill-down: exactly the metric's stock rows (search still narrows)
        $this->applyDashboardMetric($query);

        if (filled($this->search)) {
            $search = $this->search;

            // Searching: don't restrict to in-stock/non-disposed — the point of a
            // search is to find the record (e.g. by inventory#/serial#) even if it's
            // out of stock or disposed.

            $query->where(function ($q) use ($search) {
                $q->where('inventory_number', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%")
                    ->orWhere('part_number', 'like', "%{$search}%")
                    ->orWhere('purchase_date', 'like', "%{$search}%")
                    ->orWhere('amount', 'like', "%{$search}%")
                    ->orWhere('total', 'like', "%{$search}%")
                    ->orWhere('subtotal', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%")->orWhere('identification_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('product.brand', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('product.category', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('product.category_value', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('bin', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%")
                            ->orWhere('bin_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('rack', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%")
                            ->orWhere('rack_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('store', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('vendor', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('currency', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('goods_received', function ($q2) use ($search) {
                        $q2->where('goods_received_number', 'like', "%{$search}%");
                    });
            });
        } else {
            // No search: default listing stays scoped to in-stock, non-disposed items.
            $query->where('disposed', 0)->where('status', 1)->orderByDesc('created_at');
        }

        return view('livewire.inventories.index', [
            'inventories' => $query->paginate(10),
        ]);
       
    }
}
