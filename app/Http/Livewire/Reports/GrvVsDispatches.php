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
    public $search;
    // summary (per product) or detail (every GRV and dispatch line)
    public $view = 'summary';

    protected $queryString = [
        'from', 'to',
        'item_type' => ['except' => 'all'],
        'store_id' => ['except' => ''],
        'view' => ['except' => 'summary'],
    ];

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
        return new GrvVsDispatchReport($this->from, $this->to, $this->item_type, $this->store_id, $this->search);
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
            'search' => $this->search,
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
