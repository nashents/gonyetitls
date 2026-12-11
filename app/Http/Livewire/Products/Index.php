<?php

namespace App\Http\Livewire\Products;

use App\Models\Tyre;
use App\Models\Asset;
use App\Models\Brand;
use App\Models\Store;
use App\Models\Value;
use App\Models\Product;
use Livewire\Component;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\Inventory;
use App\Models\VehicleMake;
use App\Models\VehicleModel;
use Livewire\WithPagination;
use Maatwebsite\Excel\Excel;
use Livewire\WithFileUploads;
use App\Exports\ProductsExport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Exports\StockValuationExport;
use Intervention\Image\Facades\Image;
use App\Imports\PastelInventoryImport;
use Illuminate\Support\Facades\Session;

class Index extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\DashboardDrillDown;

    use WithFileUploads;

    use \App\Http\Livewire\Concerns\PullsFromSage;

    protected $paginationTheme = 'bootstrap';
    public $search;
    public $department;
    public $importFile;
    protected $queryString = [
        'search',
        'perPage'                => ['except' => 10],
        'page'                   => ['except' => 1],
        ];
    private $products;
    public $base_currency;
    public $company;
    public $perPage = 10;
    
    public function paginationView()
    { 
        return 'vendor.pagination.bootstrap-custom';
    }
    


    public function mount($category){
        $this->department = $category;
        $this->base_currency = Auth::user()->employee->company->currency;
        $this->company = Auth::user()->employee->company;
        $this->resetPage();
        $this->reset(['search']);
    }


    
    public function exportProductsCSV(Excel $excel){
        return $excel->download(new ProductsExport($this->department), 'products_' .time().'.csv', Excel::CSV);
    }
    public function exportProductsPDF(Excel $excel){
        return $excel->download(new ProductsExport($this->department), 'products_' .time().'.pdf', Excel::DOMPDF);
    }
    public function exportProductsExcel(Excel $excel){
        return $excel->download(new ProductsExport($this->department), 'products_' .time().'.xlsx');
    }
    public function exportStockValuationExcel(Excel $excel){
        return $excel->download(new StockValuationExport($this->department), 'stock_valuation_' .time().'.xlsx');
    }


    public function updatingSearch()
    {
        $this->resetPage();
    }

      public function importProducts(){
      
        $file = $this->importFile;
        $import = new PastelInventoryImport;
        $import->import($file);

        $this->dispatchBrowserEvent('hide-importModal');
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Product(s) Imported Successfully!!")
        ]);

        return redirect(request()->header('Referer'));
    }

    public function calculateTotalValue($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return null;
        }

        $currency_id = $this->company->currency_id;
        $total_value = 0;

        $relations = [
            'tyre' => 'tyres',
            'inventory' => 'inventories',
            'asset' => 'assets'
        ];

        if (!isset($relations[$this->department])) {
            return null; // invalid department
        }

        $relation = $relations[$this->department];

        $items = $product->$relation;

        $value = $items->where('status', 1)
            ->where('balance', '>', 0)
            ->where('currency_id', $currency_id)
            ->filter(fn($item) => !is_null($item->total) || !is_null($item->subtotal_incl))
            ->map(function ($item) {
                $amount = $item->amount ?? 0;
                $qty    = $item->balance ?? 1;   // fallback qty
                return $amount * $qty;
            })
            ->sum();

        // --- DIFFERENT CURRENCY ---
        $value_exchange = $items->where('status', 1)
            ->where('balance', '>', 0)
            ->where('currency_id', '!=', $currency_id)
            ->filter(fn($item) => !is_null($item->exchange_amount))
            ->map(function ($item) {
                $exchange = $item->exchange_amount ?? 0;
                $qty      = $item->balance ?? 1;
                return $exchange * $qty;
            })
            ->sum();

        if (is_numeric($value) && is_numeric($value_exchange)) {
            $total_value = $value + $value_exchange;
        }

        return $total_value;
    }

    public function calculateAvgLeadTime($id){


        $averageLeadTime = 0;

        if ($this->department == "inventory") {
            $averageLeadTime = Inventory::select(DB::raw('AVG(DATEDIFF(inventories.created_at, purchases.created_at)) as avg_lead_time'))
            ->join('purchases', 'inventories.purchase_id', '=', 'purchases.id')
            ->where('inventories.product_id', $id) // Filter by specific product_id
            ->value('avg_lead_time');
        }elseif($this->department == "tyre") {
            $averageLeadTime = Tyre::select(DB::raw('AVG(DATEDIFF(tyres.created_at, purchases.created_at)) as avg_lead_time'))
            ->join('purchases', 'tyres.purchase_id', '=', 'purchases.id')
            ->where('tyres.product_id', $id) // Filter by specific product_id
            ->value('avg_lead_time');
        }elseif ($this->department == "assset") {
            $averageLeadTime = Asset::select(DB::raw('AVG(DATEDIFF(assets.created_at, purchases.created_at)) as avg_lead_time'))
            ->join('purchases', 'assets.purchase_id', '=', 'purchases.id')
            ->where('assets.product_id', $id) // Filter by specific product_id
            ->value('avg_lead_time');
        }
       
       return $averageLeadTime;

    }

    /** Sage integration gate — controls the "Pull from Sage" button. */
    public function getSageEnabledProperty()
    {
        return \App\Services\Sage\SageIntegration::enabledForUser();
    }

    /**
     * Queue an import of Sage items into this listing (bought stock). These
     * physical-stock screens (inventory / tyre / asset) pull only Sage INVENTORY
     * items and tag them with this screen's department so they list here.
     */
    public function pullFromSage()
    {
        $this->dispatchSagePull('product', 'products', [
            'buy'        => true,
            'item_type'  => 'inventory',
            'department' => $this->department,
        ]);
    }

    /** Archive a product: hide from the list, show under Archived Products. */
    public function archive($id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->archive = 1;
            $product->status  = 0;
            $product->save();
            $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Product archived.')]);
        }
    }

    public function render()
    {
        // Stock rows for the "Item(s) in Inventory" column, with the qty held
        // on pending dispatches (reserved_qty): on hand = balance, on hold =
        // reserved, available = on hand - on hold. Loaded up front instead of
        // a query per product.
        $stockRows = fn ($q) => $q->where('status', 1)->where('qty', '>', 0)->where('balance', '>', 0)->withReservedQty();
        $pendingDispatch = fn ($d) => $d->where('authorization', 'pending');

        $products = Product::query()
            ->with(['brand', 'category', 'category_value', 'sageMapping'])
            ->when($this->department === 'inventory', fn ($q) => $q->with(['inventories' => $stockRows]))
            ->when($this->department === 'asset', fn ($q) => $q->with(['assets' => $stockRows]))
            ->when($this->department === 'tyre', fn ($q) => $q->withCount([
                'tyres as tyres_in_stock' => fn ($t) => $t->where('status', 1),
                'tyres as tyres_on_hold' => fn ($t) => $t->where('status', 1)
                    ->whereHas('dispatch_items.dispatch', $pendingDispatch),
            ]))
            ->where('department', $this->department)
            ->where('archive', 0)
            ->where('status', 1)
            // Dashboard drill-down (e.g. Low Stock): exactly the metric's products
            ->when($this->dashboardMetricActive(Product::class), fn ($q) => $this->applyDashboardMetric($q))
            ->when(filled($this->search), function ($query) {
                $search = '%' . trim($this->search) . '%';

                $query->where(function ($q) use ($search) {
                    $q->where('product_number', 'like', $search)
                        ->orWhere('name', 'like', $search)
                        ->orWhere('identification_number', 'like', $search)
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'like', $search);
                        })
                        ->orWhereHas('category_value', function ($categoryValueQuery) use ($search) {
                            $categoryValueQuery->where('name', 'like', $search);
                        })
                        ->orWhereHas('brand', function ($brandQuery) use ($search) {
                            $brandQuery->where('name', 'like', $search);
                        });
                });
            })
            ->orderBy('name', 'asc')
            ->paginate($this->perPage);

        return view('livewire.products.index', [
            'products' => $products,
        ]);
    }
}
