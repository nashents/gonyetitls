<?php

namespace App\Imports;

use App\Imports\Concerns\SkipsTemplateExampleRows;
use App\Models\InspectionSchedule;
use App\Models\MaintenanceItem;
use App\Models\ServiceType;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Row;

/**
 * Maintenance Planning > Job Tracker import (template:
 * App\Exports\Templates\MaintenanceJobsImportTemplate). One row per job;
 * job_name identifies it, so re-imports update. A blank cell keeps what is
 * saved (never clears), as in every importer that updates rows.
 */
class MaintenanceJobsImport implements OnEachRow, WithHeadingRow, SkipsEmptyRows, WithMultipleSheets
{
    use Importable, SkipsTemplateExampleRows;

    public int $created = 0;
    public int $updated = 0;
    /** @var array<int, array{row:int, job:string, reason:string}> */
    public array $skipped = [];
    /** @var array<int, string> non-fatal notes, e.g. unknown "also covered by" job types */
    public array $notes = [];

    private ?Collection $serviceTypes = null;

    /** Only the first sheet (Jobs); Instructions and Lists are ignored. */
    public function sheets(): array
    {
        return [0 => $this];
    }

    /** One row at a time, so skipped rows report their real Excel row number (the "#" example row is dropped first). */
    public function onRow(Row $excelRow)
    {
        $rowNumber = $excelRow->getIndex();
        $row = collect($excelRow->toArray())->map(fn ($v) => is_string($v) ? trim($v) : $v);
        if ($row->filter(fn ($v) => $v !== null && $v !== '')->isEmpty()) {
            return;
        }

        try {
            DB::transaction(fn () => $this->importRow($row, $rowNumber));
        } catch (\Throwable $e) {
            $this->skip($rowNumber, (string) $row->get('job_name'), 'Could not be saved: ' . $e->getMessage());
        }
    }

    private function importRow(Collection $row, int $rowNumber): void
    {
        $name = strtoupper(trim((string) $row->get('job_name')));
        if ($name === '') {
            $this->skip($rowNumber, '', 'job_name is empty.');
            return;
        }

        $existing = MaintenanceItem::where('name', $name)->first();
        if ($existing && !$existing->isJob()) {
            $this->skip($rowNumber, $name, 'A component in the Component Tracker already has this name. Use a different job name.');
            return;
        }

        // Job type
        $jobTypeId = null;
        if (filled($row->get('job_type'))) {
            $jobTypeId = $this->serviceTypeId($row->get('job_type'));
            if (!$jobTypeId) {
                $this->skip($rowNumber, $name, "Job type \"{$row->get('job_type')}\" is not in the system. Add it under job types first.");
                return;
            }
        } elseif (!$existing) {
            $this->skip($rowNumber, $name, 'job_type is required for a new job.');
            return;
        }

        // Intervals and warnings: numbers only; blank keeps the saved value.
        $numbers = [];
        foreach (['interval', 'warning'] as $prefix) {
            foreach (array_keys(MaintenanceItem::UNITS) as $unit) {
                $key = "{$prefix}_{$unit}";
                $value = $row->get($key);
                if ($value === null || $value === '') {
                    continue;
                }
                if (!is_numeric($value) || (float) $value < 0 || ($prefix === 'interval' && (float) $value <= 0)) {
                    $this->skip($rowNumber, $name, "{$key} must be a number" . ($prefix === 'interval' ? ' above 0' : ' of 0 or more') . " (got \"{$value}\").");
                    return;
                }
                $numbers[$key] = (float) $value;
            }
        }

        // Units counted = intervals filled in now, plus ones already saved (blank keeps).
        $units = [];
        foreach (array_keys(MaintenanceItem::UNITS) as $unit) {
            if (isset($numbers["interval_{$unit}"]) || ($existing && $existing->intervalFor($unit))) {
                $units[] = $unit;
            }
        }
        if (!$units) {
            $this->skip($rowNumber, $name, 'Fill at least one of interval_hours, interval_km, interval_days.');
            return;
        }

        // Applies to
        $appliesTo = $existing ? $existing->appliesToList() : ['horse', 'vehicle'];
        if (filled($row->get('applies_to'))) {
            $parsed = $this->parseAppliesTo((string) $row->get('applies_to'));
            if ($parsed === null) {
                $this->skip($rowNumber, $name, "applies_to \"{$row->get('applies_to')}\" not understood. Use Horses, Vehicles, Trailers, Assets (comma separated) or All.");
                return;
            }
            $appliesTo = $parsed;
        }
        if (in_array('asset', $appliesTo, true) && array_diff($units, ['days'])) {
            $this->skip($rowNumber, $name, 'Assets can only be tracked by days. Remove Assets from applies_to or use interval_days only.');
            return;
        }
        if ($existing) {
            $removed = array_diff(array_keys(MaintenanceItem::APPLIES_TO), $appliesTo);
            $inUse = collect($removed)->filter(fn ($type) => InspectionSchedule::where('maintenance_item_id', $existing->id)->whereNotNull($type . '_id')->exists());
            if ($inUse->isNotEmpty()) {
                $this->skip($rowNumber, $name, 'Some ' . $inUse->map(fn ($t) => MaintenanceItem::APPLIES_TO[$t])->implode(', ')
                    . ' are already scheduled for this job, so applies_to cannot drop them.');
                return;
            }
        }

        // Status
        $status = $existing ? (bool) $existing->status : true;
        if (filled($row->get('status'))) {
            $s = strtolower((string) $row->get('status'));
            if (!in_array($s, ['active', 'inactive', '1', '0', 'yes', 'no'], true)) {
                $this->skip($rowNumber, $name, "status must be Active or Inactive (got \"{$row->get('status')}\").");
                return;
            }
            $status = in_array($s, ['active', '1', 'yes'], true);
        }

        $data = [
            'name' => $name,
            'kind' => 'job',
            'interval_unit' => implode(',', MaintenanceItem::parseUnits($units)),
            'applies_to' => MaintenanceItem::encodeAppliesTo($appliesTo),
            'status' => $status,
        ];
        if ($jobTypeId) {
            $data['service_type_id'] = $jobTypeId;
        }
        if (filled($row->get('category'))) {
            $data['category'] = (string) $row->get('category');
        }
        if (filled($row->get('details'))) {
            $data['description'] = (string) $row->get('details');
        }
        foreach (array_keys($numbers) as $key) {
            $data[$key] = $numbers[$key];
        }

        if ($existing) {
            $existing->update($data);
            $job = $existing;
            $this->updated++;
        } else {
            $job = MaintenanceItem::create($data + ['created_by' => Auth::id(), 'is_monitoring' => false]);
            $this->created++;
        }

        // Job type always covers the job; "also_covered_by" (if filled) sets the others, blank keeps them.
        $covering = $job->service_types()->pluck('service_types.id')->map(fn ($id) => (int) $id)->all();
        if (filled($row->get('also_covered_by'))) {
            $covering = [];
            foreach (array_filter(array_map('trim', explode(',', (string) $row->get('also_covered_by')))) as $typeName) {
                $id = $this->serviceTypeId($typeName);
                if ($id) {
                    $covering[] = $id;
                } else {
                    $this->notes[] = "Row {$rowNumber} ({$name}): job type \"{$typeName}\" in also_covered_by is not in the system and was ignored.";
                }
            }
        }
        $covering[] = (int) $job->service_type_id;
        $job->service_types()->sync(array_values(array_unique(array_filter($covering))));
    }

    private function serviceTypeId($name): ?int
    {
        $this->serviceTypes ??= ServiceType::get(['id', 'name'])->mapWithKeys(fn ($t) => [strtolower(trim($t->name)) => $t->id]);

        return $this->serviceTypes[strtolower(trim((string) $name))] ?? null;
    }

    /** "Horses, Vehicles" / "All" / "horse" => ['horse', 'vehicle']; null when a word is not understood. */
    private function parseAppliesTo(string $value): ?array
    {
        $words = array_filter(array_map(fn ($w) => strtolower(trim($w)), preg_split('/[,;\/]+/', $value)));
        if (in_array('all', $words, true)) {
            return array_keys(MaintenanceItem::APPLIES_TO);
        }

        $types = [];
        foreach ($words as $word) {
            $singular = rtrim($word, 's');
            if (!isset(MaintenanceItem::APPLIES_TO[$singular])) {
                return null;
            }
            $types[] = $singular;
        }

        return $types ? array_values(array_unique($types)) : null;
    }

    private function skip(int $row, string $job, string $reason): void
    {
        $this->skipped[] = ['row' => $row, 'job' => $job, 'reason' => $reason];
    }
}
