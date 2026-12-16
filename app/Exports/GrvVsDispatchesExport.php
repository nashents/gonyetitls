<?php

namespace App\Exports;

use App\Services\Inventory\GrvVsDispatchReport;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

/**
 * GRVs vs Dispatches, laid out like the other system exports (see DispatchesExport):
 * row 1 "generated on / by + applied filters", company logo at A2, summary metrics
 * block from C7, then the table (summary by product, or every GRV / dispatch line).
 */
class GrvVsDispatchesExport implements FromArray, WithHeadings, ShouldAutoSize, WithEvents, WithDrawings, WithColumnWidths, WithCustomStartCell
{
    protected const SUMMARY_TOP = 7;

    protected Collection $rows;
    protected Collection $receipts;
    protected Collection $dispatches;
    protected array $metrics = [];

    /**
     * @param array $filters from, to, item_type, store (name), search
     */
    public function __construct(
        GrvVsDispatchReport $report,
        protected string $view = 'summary',
        protected array $filters = [],
        protected ?string $currency = null,
        // PDF (dompdf) ignores fit-to-width: fixed narrow columns, summary merged across.
        protected bool $forPdf = false,
    ) {
        $this->receipts = $report->receipts();
        $this->dispatches = $report->dispatches();
        $summary = $report->summary();
        $this->rows = $this->view === 'detail' ? $report->detail() : $summary;
        $this->metrics = $this->buildMetrics($summary);
    }

    protected function buildMetrics(Collection $summary): array
    {
        $ccy = $this->currency ? $this->currency.' ' : '';
        $received = $this->receipts->where('status', 'approved');
        $approved = $this->dispatches->where('status', 'approved');
        $pending = $this->dispatches->where('status', 'pending');
        $qty = fn ($n) => $this->formatQty($n);

        $byType = $summary->groupBy('type_label')->map(fn ($rows, $label) =>
            $label.': in '.$qty($rows->sum('received_qty')).', out '.$qty($rows->sum('dispatched_qty')))->implode(' | ');

        $top = fn (Collection $lines) => $lines->groupBy('product')
            ->map(fn ($g, $name) => ['name' => $name, 'total' => (float) $g->sum('qty')])
            ->sortByDesc('total')->take(5)
            ->map(fn ($r) => $r['name'].' ('.$qty($r['total']).')')
            ->implode(', ') ?: 'None';

        $stores = $received->concat($approved)->pluck('store')->filter()->countBy()->sortDesc()->take(5)
            ->map(fn ($c, $name) => "{$name} ({$c})")->implode(', ') ?: 'None';

        return [
            'Total GRVs' => $received->pluck('doc_id')->unique()->count(),
            'Total Received (Qty)' => $qty($received->sum('qty')),
            'Total Received (Value)' => $ccy.number_format($received->sum('value'), 2),
            'Total Dispatches' => $approved->pluck('doc_id')->unique()->count(),
            'Total Dispatched (Qty)' => $qty($approved->sum('qty')),
            'Total Dispatched (Value)' => $ccy.number_format($approved->sum('value'), 2),
            'Pending Dispatches' => $pending->pluck('doc_id')->unique()->count().' ('.$qty($pending->sum('qty')).' qty)',
            'Net (Received - Dispatched)' => $qty($received->sum('qty') - $approved->sum('qty')).' qty, '
                .$ccy.number_format($received->sum('value') - $approved->sum('value'), 2),
            'Products' => $summary->count(),
            'By Item Type' => $byType ?: 'None',
            'Top Received Products (Qty)' => $top($received),
            'Top Dispatched Products (Qty)' => $top($approved),
            'Busiest Stores (Lines)' => $stores,
        ];
    }

    protected function formatQty($qty): string
    {
        return rtrim(rtrim(number_format((float) $qty, 2, '.', ''), '0'), '.');
    }

    protected function reportMetaText(): string
    {
        $from = $this->filters['from'] ?? null;
        $to = $this->filters['to'] ?? null;
        $types = ['all' => 'All (Inventory, Tyres, Assets)', 'inventory' => 'Inventory', 'tyre' => 'Tyres', 'asset' => 'Assets'];

        $filters = [
            'Date: '.($from ? Carbon::parse($from)->format('d M Y') : 'Start').' to '.($to ? Carbon::parse($to)->format('d M Y') : 'Today'),
            'Item Type: '.($types[$this->filters['item_type'] ?? 'all'] ?? 'All'),
            'Store: '.(filled($this->filters['store'] ?? null) ? $this->filters['store'] : 'All'),
        ];
        if (filled($this->filters['product'] ?? null)) {
            $filters[] = 'Product: '.$this->filters['product'];
        } elseif (filled($this->filters['search'] ?? null)) {
            $filters[] = 'Product search: '.$this->filters['search'];
        }
        $filters[] = 'View: '.($this->view === 'detail' ? 'Detail (every GRV and dispatch)' : 'Summary by product');

        $user = Auth::user();

        return 'This report was generated on '.now()->format('d M Y H:i')
            .' by '.trim(($user->name ?? '').' '.($user->surname ?? ''))
            .'. Applied filters: '.implode(' | ', $filters).'.';
    }

    public function headings(): array
    {
        return $this->view === 'detail'
            ? ['Date', 'Document', 'Number', 'Type', 'Product', 'Stock #', 'Store', 'Vendor / Issued To', 'Status', 'Qty In', 'Qty Out', 'Value']
            : ['Type', 'Product', 'UOM', 'GRVs', 'Received Qty', 'Received Value', 'Dispatches', 'Dispatched Qty', 'Dispatched Value', 'Pending Dispatch Qty', 'Net (Received - Dispatched)', 'In Stock Now'];
    }

    public function array(): array
    {
        if ($this->view === 'detail') {
            return $this->rows->map(fn ($r) => [
                $r['date'],
                $r['kind'] === 'grv' ? 'GRV' : 'Dispatch',
                $r['doc_number'],
                $r['type_label'],
                $r['product'],
                $r['stock_number'],
                $r['store'],
                $r['party'],
                ucfirst($r['status']),
                $r['kind'] === 'grv' ? $r['qty'] : null,
                $r['kind'] === 'dispatch' ? $r['qty'] : null,
                round($r['value'], 2),
            ])->all();
        }

        $rows = $this->rows->map(fn ($r) => [
            $r['type_label'],
            $r['product'],
            $r['uom'],
            $r['grv_count'],
            $r['received_qty'],
            round($r['received_value'], 2),
            $r['dispatch_count'],
            $r['dispatched_qty'],
            round($r['dispatched_value'], 2),
            $r['pending_qty'],
            $r['net_qty'],
            $r['in_stock'],
        ])->all();

        $rows[] = [
            'Total', null, null, null,
            $this->rows->sum('received_qty'),
            round($this->rows->sum('received_value'), 2),
            null,
            $this->rows->sum('dispatched_qty'),
            round($this->rows->sum('dispatched_value'), 2),
            $this->rows->sum('pending_qty'),
            $this->rows->sum('net_qty'),
            $this->rows->sum('in_stock'),
        ];

        return $rows;
    }

    /** Title + one row per metric + one blank row, then the headings. */
    protected function headingRow(): int
    {
        return self::SUMMARY_TOP + 1 + count($this->metrics) + 1;
    }

    public function startCell(): string
    {
        return 'A'.$this->headingRow();
    }

    public function columnWidths(): array
    {
        if ($this->forPdf) {
            $widths = $this->view === 'detail'
                ? [10, 8, 11, 8, 28, 11, 14, 20, 8, 7, 7, 10]
                : [9, 30, 7, 6, 9, 11, 8, 9, 11, 8, 9, 9];
            return array_combine(range('A', 'L'), $widths);
        }

        // D holds the summary values, so it is capped and wraps downwards.
        return $this->view === 'detail'
            ? ['D' => 50, 'E' => 40, 'H' => 35]
            : ['B' => 40, 'D' => 50];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:L1');
                $sheet->setCellValue('A1', $this->reportMetaText());
                $sheet->getStyle('A1:L1')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 10],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(30);

                // Excel: labels in C, values in D (as DispatchesExport). PDF: labels A:C, values D:L.
                [$labelCol, $valueCol, $valueEnd] = $this->forPdf ? ['A', 'D', 'L'] : ['C', 'D', 'D'];

                $row = self::SUMMARY_TOP;
                $sheet->setCellValue("{$labelCol}{$row}", 'GRVs vs Dispatches Summary');
                $sheet->mergeCells("{$labelCol}{$row}:{$valueEnd}{$row}");
                $sheet->getStyle("{$labelCol}{$row}")->applyFromArray(['font' => ['bold' => true, 'size' => 14]]);
                $row++;

                $summaryStart = $row;
                foreach ($this->metrics as $label => $value) {
                    $sheet->setCellValue("{$labelCol}{$row}", $label);
                    $sheet->setCellValueExplicit("{$valueCol}{$row}", (string) $value, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                    if ($this->forPdf) {
                        $sheet->mergeCells("A{$row}:C{$row}");
                        $sheet->mergeCells("D{$row}:L{$row}");
                    }
                    $row++;
                }
                $summaryEnd = $row - 1;

                $sheet->getStyle("{$labelCol}{$summaryStart}:{$valueEnd}{$summaryEnd}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FCE4D6']],
                    'alignment' => ['vertical' => Alignment::VERTICAL_TOP],
                ]);
                $sheet->getStyle("{$valueCol}{$summaryStart}:{$valueEnd}{$summaryEnd}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                    ->setWrapText(true);

                $headingRow = $this->headingRow();
                $sheet->getStyle("A{$headingRow}:L{$headingRow}")->applyFromArray([
                    'font' => ['bold' => true],
                    'borders' => ['outline' => ['borderStyle' => Border::BORDER_THICK, 'color' => ['argb' => 'FFFF0000']]],
                    'alignment' => ['wrapText' => true, 'vertical' => Alignment::VERTICAL_TOP],
                ]);

                if ($this->view !== 'detail') {
                    $last = $sheet->getHighestRow();
                    $sheet->getStyle("A{$last}:L{$last}")->applyFromArray([
                        'font' => ['bold' => true],
                        'borders' => ['top' => ['borderStyle' => Border::BORDER_THIN]],
                    ]);
                }

                if ($this->forPdf) {
                    $sheet->getStyle("A{$headingRow}:L".$sheet->getHighestRow())->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_TOP);
                    $sheet->getParent()->getDefaultStyle()->getFont()->setSize(8);
                } else {
                    $sheet->getStyle('D:D')->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_TOP);
                }

                // 12 columns: print / PDF on landscape A4, one page wide.
                $sheet->getPageSetup()
                    ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE)
                    ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
                    ->setFitToWidth(1)
                    ->setFitToHeight(0);
                $sheet->getPageMargins()->setLeft(0.3)->setRight(0.3)->setTop(0.4)->setBottom(0.4);
            },
        ];
    }

    public function drawings()
    {
        $user = Auth::user();
        $company = optional(optional($user)->employee)->company ?? optional($user)->company;

        $path = public_path('/images/uploads/logo.png');
        if ($company && $company->logo && file_exists(public_path('/images/uploads/'.$company->logo))) {
            $path = public_path('/images/uploads/'.$company->logo);
        }
        if (!file_exists($path)) {
            return [];
        }

        $drawing = new Drawing();
        $drawing->setName($company->name ?? 'Logo');
        $drawing->setDescription(($company->name ?? '').' Logo');
        $drawing->setPath($path);
        $drawing->setHeight(90);
        $drawing->setCoordinates('A2');

        return $drawing;
    }
}
