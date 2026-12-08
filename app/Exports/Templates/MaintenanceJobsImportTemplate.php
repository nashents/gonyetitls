<?php

namespace App\Exports\Templates;

use App\Models\ServiceType;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Maintenance Planning > Job Tracker import template, generated live so the
 * Job Type dropdown lists this system's job types. Sheet 1 = data (row 2 is a
 * "#" example, skipped on import), "Instructions" = per-column help, hidden
 * "Lists" = dropdown source. MaintenanceJobsImport reads sheet 1 only.
 */
class MaintenanceJobsImportTemplate
{
    private const VALIDATED_ROWS = 500;

    public const FILE_NAME = 'Maintenance Jobs Import File.xlsx';

    public function download(): StreamedResponse
    {
        $spreadsheet = $this->build();

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, self::FILE_NAME, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    public static function columns(): array
    {
        $rows = [
            'job_name'        => [true,  'Name of the job. Identifies the job: re-importing the same name updates it instead of creating a duplicate.', '#SMALL SERVICE'],
            'job_type'        => [true,  'Job card job type (dropdown). Closing a job card of this type marks the job done on that unit. Must already exist.', 'Small Service'],
            'category'        => [false, 'Optional grouping, e.g. Service, Engine.', 'Service'],
            'interval_hours'  => [false, 'Do the job every this many hour-meter hours. Fill at least one of interval_hours, interval_km, interval_days; with more than one the job is due when the first runs out.', '250'],
            'interval_km'     => [false, 'Do the job every this many km.', '15000'],
            'interval_days'   => [false, 'Do the job every this many days.', ''],
            'warning_hours'   => [false, '"Due soon" when this many hours or fewer are left. Blank = 10% of the interval.', '25'],
            'warning_km'      => [false, '"Due soon" when this many km or fewer are left. Blank = 10% of the interval.', ''],
            'warning_days'    => [false, '"Due soon" when this many days or fewer are left. Blank = 10% of the interval.', ''],
            'applies_to'      => [false, 'Which equipment the job is for: Horses, Vehicles, Trailers, Assets (comma separated), or All. Blank = Horses, Vehicles for new jobs. Assets can only be tracked by days.', 'Horses, Vehicles'],
            'also_covered_by' => [false, 'Other job types (comma separated) whose job cards also mark this job done.', 'Medium Service, Large Service'],
            'details'         => [false, 'Job details / checklist, copied into schedules created from the job.', 'Engine oil + filter, fuel filters, greasing'],
            'status'          => [false, 'Active or Inactive (dropdown). Blank = Active for new jobs.', 'Active'],
        ];

        return array_map(fn ($c) => ['required' => $c[0], 'description' => $c[1], 'example' => $c[2]], $rows);
    }

    public function build(): Spreadsheet
    {
        $columns = self::columns();
        $lists = [
            'job_type' => ServiceType::where('status', 1)->orderBy('name')->pluck('name')->map(fn ($n) => trim($n))->filter()->values()->all(),
            'applies_to' => ['All', 'Horses', 'Vehicles', 'Trailers', 'Assets', 'Horses, Vehicles', 'Horses, Vehicles, Trailers'],
            'status' => ['Active', 'Inactive'],
        ];

        $spreadsheet = new Spreadsheet();
        $data = $spreadsheet->getActiveSheet();
        $data->setTitle('Jobs');

        $this->fillDataSheet($data, $columns);
        $this->fillInstructionsSheet($spreadsheet->createSheet(), $columns, $lists);
        $ranges = $this->fillListsSheet($spreadsheet->createSheet(), $lists);
        $this->addDropdowns($data, $columns, $ranges);

        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    private function fillDataSheet(Worksheet $sheet, array $columns): void
    {
        $i = 1;
        foreach ($columns as $key => $col) {
            $letter = Coordinate::stringFromColumnIndex($i++);
            $sheet->setCellValue("{$letter}1", $key);
            $sheet->getCell("{$letter}2")->setValueExplicit((string) $col['example'], DataType::TYPE_STRING);
            $sheet->getStyle("{$letter}2:{$letter}" . self::VALIDATED_ROWS)->getNumberFormat()->setFormatCode('@');
            $sheet->getColumnDimension($letter)->setWidth(max(14, min(36, strlen((string) $col['example']) + 4)));
            if ($col['required']) {
                $sheet->getStyle("{$letter}1")->getFont()->getColor()->setRGB('C00000');
            }
        }

        $last = Coordinate::stringFromColumnIndex(count($columns));
        $sheet->getStyle("A1:{$last}1")->getFont()->setBold(true);
        $sheet->getStyle("A1:{$last}1")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('DDEBF7');
        $sheet->getStyle("A2:{$last}2")->getFont()->setItalic(true)->getColor()->setRGB('808080');
        $sheet->freezePane('A2');
    }

    private function fillInstructionsSheet(Worksheet $sheet, array $columns, array $lists): void
    {
        $sheet->setTitle('Instructions');
        $sheet->setCellValue('A1', 'Maintenance jobs import - how to fill in the "Jobs" sheet');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $notes = [
            'One row per job, e.g. SMALL SERVICE every 250 hours or 15000 km. Only the first sheet is imported.',
            'Row 2 is an example: its first cell starts with # so it is skipped on upload. Overwrite it or leave it in.',
            'Job name identifies a job: re-importing the same name updates it. A blank cell keeps what is already saved.',
            'Columns with a red heading are required. Numbers only in the interval and warning columns.',
            'Job types come from the job card job types in the system. Add new ones there first, then download a fresh template.',
            'Importing sets up the jobs only. Put them on horses, vehicles or trailers with Add Schedule or the Bulk Scheduler.',
        ];
        $row = 2;
        foreach ($notes as $note) {
            $sheet->setCellValue("A{$row}", '• ' . $note);
            $sheet->mergeCells("A{$row}:D{$row}");
            $row++;
        }

        $row++;
        $sheet->fromArray(['Column', 'Required?', 'What goes in it', 'Example'], null, "A{$row}");
        $sheet->getStyle("A{$row}:D{$row}")->getFont()->setBold(true);
        $sheet->getStyle("A{$row}:D{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('DDEBF7');
        $first = ++$row;

        foreach ($columns as $key => $col) {
            $description = $col['description'];
            if ($key === 'job_type') {
                $description .= ' Options: ' . (empty($lists['job_type']) ? '(none set up yet)' : implode(', ', $lists['job_type'])) . '.';
            }
            $sheet->fromArray([$key, $col['required'] ? 'Yes' : 'No', $description, ltrim((string) $col['example'], '#')], null, "A{$row}");
            $row++;
        }

        $sheet->getColumnDimension('A')->setWidth(20);
        $sheet->getColumnDimension('B')->setWidth(11);
        $sheet->getColumnDimension('C')->setWidth(90);
        $sheet->getColumnDimension('D')->setWidth(32);
        $sheet->getStyle("A{$first}:D{$row}")->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_TOP);
        $sheet->getStyle("A{$first}:A{$row}")->getFont()->setBold(true);
    }

    /** @return array<string,string> column key => absolute range on the Lists sheet */
    private function fillListsSheet(Worksheet $sheet, array $lists): array
    {
        $sheet->setTitle('Lists');
        $ranges = [];
        $i = 1;
        foreach ($lists as $key => $values) {
            $letter = Coordinate::stringFromColumnIndex($i++);
            $sheet->setCellValue("{$letter}1", $key);
            foreach (array_values($values) as $n => $value) {
                $sheet->setCellValue($letter . ($n + 2), $value);
            }
            if ($values) {
                $ranges[$key] = "'Lists'!\${$letter}\$2:\${$letter}\$" . (count($values) + 1);
            }
        }
        $sheet->setSheetState(Worksheet::SHEETSTATE_HIDDEN);

        return $ranges;
    }

    private function addDropdowns(Worksheet $sheet, array $columns, array $ranges): void
    {
        $i = 1;
        foreach (array_keys($columns) as $key) {
            $letter = Coordinate::stringFromColumnIndex($i++);
            if (!isset($ranges[$key])) {
                continue;
            }

            $validation = new DataValidation();
            $validation->setType(DataValidation::TYPE_LIST)
                ->setShowDropDown(true)
                ->setFormula1($ranges[$key])
                ->setAllowBlank(true)
                ->setShowErrorMessage(true)
                // Warn but allow typed values (e.g. "Horses, Trailers" for applies_to).
                ->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setErrorTitle('Not in the list')
                ->setError('This value is not in the list. It is only accepted if it matches an existing name or option.');

            $sheet->setDataValidation("{$letter}2:{$letter}" . self::VALIDATED_ROWS, $validation);
        }
    }
}
