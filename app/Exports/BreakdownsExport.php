<?php

namespace App\Exports;

use App\Models\Breakdown;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

/**
 * Incident/Defect Reports Excel. Same filters as the screen
 * (Breakdown::scopeListFilter); 'all' exports every report (data backup).
 */
class BreakdownsExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithEvents, WithTitle
{
    use Exportable;

    public function __construct(
        protected $status = 'all',
        protected $category = null,
        protected $unitType = null,
        protected $search = null
    ) {
    }

    public function query()
    {
        return Breakdown::query()
            ->with(['horse', 'trailer', 'vehicle', 'user', 'driver.employee', 'problem_category', 'booking', 'transporter', 'trip'])
            ->listFilter($this->status, $this->category, $this->unitType, $this->search);
    }

    public function title(): string
    {
        return 'Incident-Defect Reports';
    }

    public function headings(): array
    {
        return [
            'Report #', 'Date', 'Category', 'Unit Type', 'Unit', 'Transporter', 'Driver', 'Trip', 'Problem Category',
            'Description', 'Location', 'Mileage', 'Reported By', 'Status', 'Booking #', 'Booked In On',
            'Closed On', 'Days Open', 'Closing Comment',
        ];
    }

    public function map($report): array
    {
        $date = $this->parse($report->date);
        $closed = $this->parse($report->closed_on);
        $outstanding = in_array($report->report_status, [Breakdown::OPEN, Breakdown::BOOKED], true);
        $end = $outstanding ? now() : $closed;

        return [
            $report->breakdown_number,
            $date?->format('Y-m-d H:i'),
            $report->category,
            $report->unit_type,
            $report->equipment_label,
            $report->transporter?->name,
            trim(($report->driver?->employee?->name ?? '') . ' ' . ($report->driver?->employee?->surname ?? '')),
            $report->trip?->trip_number,
            $report->problem_category?->name,
            $report->description,
            $report->location,
            $report->mileage !== null ? (float) $report->mileage : null,
            $report->reporter_label,
            $report->status_label,
            $report->booking?->booking_number,
            $report->booked_at?->format('Y-m-d H:i'),
            $closed?->format('Y-m-d H:i'),
            ($date && $end) ? $date->diffInDays($end) : null,
            $report->closed_comment,
        ];
    }

    private function parse($value): ?Carbon
    {
        try {
            return filled($value) ? Carbon::parse($value) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->getStyle('A1:S1')->getFont()->setBold(true);
                $sheet->getStyle('A1:S1')->getFill()->setFillType('solid')->getStartColor()->setARGB('FFD9E1F2');
                $sheet->freezePane('A2');
                $sheet->setAutoFilter('A1:S1');
            },
        ];
    }
}
