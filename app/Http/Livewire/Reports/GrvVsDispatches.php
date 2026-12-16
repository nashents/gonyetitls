<?php

namespace App\Http\Livewire\Reports;

use App\Exports\GrvVsDispatchesExport;
use App\Models\Store;
use App\Services\Inventory\GrvVsDispatchReport;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Maatwebsite\Excel\Excel;

class GrvVsDispatches extends Component
{
    public $from;
    public $to;
    // all, inventory, tyre, asset
    public $item_type = 'all';
    public $store_id;
    // Free text (name, brand, number); also drives the product picker's suggestions.
    public $search;
    // One exact product picked from the suggestions (or a summary row).
    public $product_id;
    // summary (per product) or detail (every GRV and dispatch line)
    public $view = 'summary';

    protected $queryString = [
        'from', 'to',
        'item_type' => ['except' => 'all'],
        'store_id' => ['except' => ''],
        'product_id' => ['except' => ''],
        'view' => ['except' => 'summary'],
    ];

    /** Pick one product: the report then shows only its GRVs and dispatches. */
    public function selectProduct($id, $detail = false)
    {
        $this->product_id = (int) $id ?: null;
        $this->search = null;
        if ($detail) {
            $this->view = 'detail';
        }
    }

    public function clearProduct()
    {
        $this->product_id = null;
    }

    /** "Brand Name (number)" for the picked product. */
    public function getSelectedProductLabelProperty(): ?string
    {
        if (!filled($this->product_id)) {
            return null;
        }
        $product = \App\Models\Product::with('brand:id,name')->find($this->product_id, ['id', 'name', 'product_number', 'brand_id']);

        return $product ? $this->productLabel($product) : null;
    }

    /** Up to 15 products matching the typed text that exist as inventory / tyres / assets. */
    public function getProductSuggestionsProperty()
    {
        if (filled($this->product_id) || mb_strlen(trim((string) $this->search)) < 2) {
            return collect();
        }

        $term = '%'.trim($this->search).'%';
        $tables = $this->item_type === 'all'
            ? ['inventories', 'tyres', 'assets']
            : [GrvVsDispatchReport::TYPES[$this->item_type][0]];

        return \App\Models\Product::query()
            ->with('brand:id,name')
            ->where(function ($q) use ($term) {
                $q->where('products.name', 'like', $term)
                  ->orWhere('products.product_number', 'like', $term)
                  ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', $term));
            })
            ->where(function ($q) use ($tables) {
                foreach ($tables as $table) {
                    $q->orWhereExists(fn ($e) => $e->selectRaw(1)->from($table)->whereColumn("{$table}.product_id", 'products.id'));
                }
            })
            ->orderBy('products.name')
            ->limit(15)
            ->get(['products.id', 'products.name', 'products.product_number', 'products.brand_id'])
            ->map(fn ($p) => ['id' => $p->id, 'label' => $this->productLabel($p)]);
    }

    protected function productLabel($product): string
    {
        $name = trim($product->name ?? '');
        $brand = trim(optional($product->brand)->name ?? '');
        if ($brand !== '' && stripos($name, $brand) !== 0) {
            $name = trim($brand.' '.$name);
        }

        return $name.($product->product_number ? ' ('.$product->product_number.')' : '');
    }

    public function mount()
    {
        $this->from = $this->validDate($this->from) ?? now()->startOfMonth()->format('Y-m-d');
        $this->to = $this->validDate($this->to) ?? now()->format('Y-m-d');
        $this->sanitize();
    }

    public function updated()
    {
        $this->sanitize();
    }

    public function clearFilters()
    {
        $this->from = now()->startOfMonth()->format('Y-m-d');
        $this->to = now()->format('Y-m-d');
        $this->item_type = 'all';
        $this->store_id = null;
        $this->search = null;
        $this->product_id = null;
    }

    protected function sanitize(): void
    {
        if (!in_array($this->item_type, ['all', 'inventory', 'tyre', 'asset'], true)) {
            $this->item_type = 'all';
        }
        if (!in_array($this->view, ['summary', 'detail'], true)) {
            $this->view = 'summary';
        }
        $this->from = $this->validDate($this->from);
        $this->to = $this->validDate($this->to);
        $this->product_id = is_numeric($this->product_id) && (int) $this->product_id > 0 ? (int) $this->product_id : null;
    }

    protected function validDate($value): ?string
    {
        if (!filled($value)) {
            return null;
        }
        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function report(): GrvVsDispatchReport
    {
        // A picked product replaces the free text.
        return new GrvVsDispatchReport($this->from, $this->to, $this->item_type, $this->store_id,
            filled($this->product_id) ? null : $this->search, $this->product_id);
    }

    protected function fileName(string $ext): string
    {
        return 'grvs_vs_dispatches_'.$this->view.'_'.($this->from ?: 'all').'_'.($this->to ?: 'all').'.'.$ext;
    }

    protected function rows()
    {
        return $this->view === 'detail' ? $this->report()->detail() : $this->report()->summary();
    }

    protected function currencyName(): ?string
    {
        $user = Auth::user();
        $company = optional($user->employee)->company ?? $user->company;

        return optional(optional($company)->currency)->name;
    }

    protected function export(bool $forPdf = false): GrvVsDispatchesExport
    {
        return new GrvVsDispatchesExport($this->report(), $this->view, [
            'from' => $this->from,
            'to' => $this->to,
            'item_type' => $this->item_type,
            'store' => filled($this->store_id) ? optional(Store::find($this->store_id))->name : null,
            'search' => filled($this->product_id) ? null : $this->search,
            'product' => $this->selectedProductLabel,
        ], $this->currencyName(), $forPdf);
    }

    public function exportExcel(Excel $excel)
    {
        return $excel->download($this->export(), $this->fileName('xlsx'));
    }

    public function exportPDF(Excel $excel)
    {
        return $excel->download($this->export(true), $this->fileName('pdf'), Excel::DOMPDF);
    }

    public function render()
    {
        return view('livewire.reports.grv-vs-dispatches', [
            'rows' => $this->rows(),
            'stores' => Store::orderBy('name')->get(['id', 'name']),
            'currency' => $this->currencyName(),
        ]);
    }
}
