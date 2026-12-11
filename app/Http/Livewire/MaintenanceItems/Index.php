<?php

namespace App\Http\Livewire\MaintenanceItems;

use App\Models\MaintenanceItem;
use Database\Seeders\MaintenanceItemSeeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

/**
 * Maintenance Planning trackers, rendered twice on the page:
 *  - kind "item": Component Tracker (THERMOSTATS @ 15000 HRS...)
 *  - kind "job":  Job Tracker (SMALL SERVICE @ 250 HRS...), each job tied to
 *    its job card job type, so closing such a job card marks it done.
 * Both are maintenance_items rows; schedules use them the same way.
 */
class Index extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    public $kind = 'item';
    public $search;
    public $item_id;
    /** Job Tracker: the job's own job type. */
    public $job_service_type_id;
    public $name;
    public $category;
    public $units = ['hours'];
    public $intervals = ['hours' => null, 'km' => null, 'days' => null];
    public $warnings = ['hours' => null, 'km' => null, 'days' => null];
    public $applies_to = ['horse', 'vehicle', 'trailer'];
    public $is_monitoring = false;
    public $description;
    public $status = 1;
    public $delete_id;
    /** Job types (service_types) that cover this item: closing such a job card pre-ticks it. */
    public $service_type_ids = [];

    // Job Tracker import
    public $importFile;
    public $importResult;   // [created, updated, skipped[], notes[]] after an import

    public function mount($kind = 'item')
    {
        $this->kind = $kind === 'job' ? 'job' : 'item';
    }

    public function isJob(): bool
    {
        return $this->kind === 'job';
    }

    /** Picking a job type names a new job after it. */
    public function updatedJobServiceTypeId($id)
    {
        if ($id && blank($this->name)) {
            $this->name = strtoupper((string) \App\Models\ServiceType::whereKey($id)->value('name'));
        }
    }

    protected function rules()
    {
        return [
            'job_service_type_id' => ($this->isJob() ? 'required' : 'nullable') . '|exists:service_types,id',
            'name' => ['required', 'string', 'max:191', Rule::unique('maintenance_items', 'name')->ignore($this->item_id)->whereNull('deleted_at')],
            'category' => 'nullable|string|max:191',
            'units' => 'required|array|min:1',
            'units.*' => [Rule::in(array_keys(MaintenanceItem::UNITS))],
            'intervals.hours' => (in_array('hours', (array) $this->units) ? 'required' : 'nullable') . '|numeric|gt:0',
            'intervals.km' => (in_array('km', (array) $this->units) ? 'required' : 'nullable') . '|numeric|gt:0',
            'intervals.days' => (in_array('days', (array) $this->units) ? 'required' : 'nullable') . '|numeric|gt:0',
            'warnings.*' => 'nullable|numeric|min:0',
            'applies_to' => 'required|array|min:1',
            'applies_to.*' => [Rule::in(array_keys(MaintenanceItem::APPLIES_TO))],
            'is_monitoring' => 'boolean',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1',
            'service_type_ids' => 'array',
            'service_type_ids.*' => 'exists:service_types,id',
        ];
    }

    /** Assets have no hour meter or odometer: untick them once Hours or Km is ticked. */
    public function updatedUnits()
    {
        if (array_diff((array) $this->units, ['days'])) {
            $this->applies_to = array_values(array_diff((array) $this->applies_to, ['asset']));
        }
    }

    public function updatingSearch()
    {
        $this->resetPage($this->kind . 'sPage');
    }

    public function resetInputFields()
    {
        $this->reset(['item_id', 'name', 'category', 'description', 'delete_id', 'intervals', 'warnings', 'service_type_ids', 'job_service_type_id']);
        $this->units = ['hours'];
        $this->applies_to = ['horse', 'vehicle', 'trailer'];
        $this->is_monitoring = false;
        $this->status = 1;
        $this->resetErrorBag();
    }

    /** Modal ids differ per tracker: both trackers sit on the same page. */
    public function modalId(string $name = 'Modal'): string
    {
        return $this->kind . 'MaintenanceItem' . $name;
    }

    public function create()
    {
        $this->resetInputFields();
        $this->dispatchBrowserEvent('show-' . $this->modalId());
    }

    public function edit($id)
    {
        $this->resetInputFields();
        $item = MaintenanceItem::findOrFail($id);

        $this->item_id = $item->id;
        $this->name = $item->name;
        $this->category = $item->category;
        $this->units = $item->units();
        foreach (array_keys(MaintenanceItem::UNITS) as $unit) {
            $interval = $item->{"interval_{$unit}"};
            $warning = $item->{"warning_{$unit}"};
            $this->intervals[$unit] = $interval !== null ? MaintenanceItem::formatNumber($interval) : null;
            $this->warnings[$unit] = $warning !== null ? MaintenanceItem::formatNumber($warning) : null;
        }
        $this->applies_to = $item->appliesToList();
        $this->is_monitoring = (bool) $item->is_monitoring;
        $this->description = $item->description;
        $this->status = $item->status ? 1 : 0;
        $this->service_type_ids = $item->service_types()->pluck('service_types.id')->map(fn ($id) => (string) $id)->all();
        $this->job_service_type_id = $item->service_type_id;

        $this->dispatchBrowserEvent('show-' . $this->modalId());
    }

    public function save()
    {
        $this->validate(null, [
            'units.required' => 'Tick at least one of Hours, Km or Days.',
            'intervals.*.required' => 'Enter the interval for each unit ticked.',
        ]);

        // Assets have no hour meter or odometer.
        if (in_array('asset', (array) $this->applies_to) && array_diff((array) $this->units, ['days'])) {
            $this->addError('applies_to', 'Assets can only be tracked by Days. Untick Assets or track by Days only.');

            return;
        }

        $units = MaintenanceItem::parseUnits($this->units);
        $data = [
            'name' => strtoupper(trim($this->name)),
            'kind' => $this->kind,
            'service_type_id' => $this->isJob() ? $this->job_service_type_id : null,
            'category' => $this->category,
            'interval_unit' => implode(',', $units),
            'applies_to' => MaintenanceItem::encodeAppliesTo((array) $this->applies_to),
            // "Inspect / monitor only" is a component label; jobs never carry it.
            'is_monitoring' => ! $this->isJob() && (bool) $this->is_monitoring,
            'description' => $this->description,
            'status' => (bool) $this->status,
        ];
        foreach (array_keys(MaintenanceItem::UNITS) as $unit) {
            $on = in_array($unit, $units, true);
            $data["interval_{$unit}"] = $on ? $this->intervals[$unit] : null;
            $data["warning_{$unit}"] = $on && filled($this->warnings[$unit] ?? null) ? $this->warnings[$unit] : null;
        }

        if ($this->item_id) {
            // Unticking a type that already tracks the item would leave orphan schedules.
            $removed = array_diff(array_keys(MaintenanceItem::APPLIES_TO), $this->applies_to);
            $inUse = collect($removed)->filter(fn ($type) => \App\Models\InspectionSchedule::where('maintenance_item_id', $this->item_id)
                ->whereNotNull($type . '_id')->exists());
            if ($inUse->isNotEmpty()) {
                $this->addError('applies_to', 'Some ' . $inUse->map(fn ($t) => MaintenanceItem::APPLIES_TO[$t])->implode(', ')
                    . ' already track this item. Delete those schedules first, then untick them.');

                return;
            }

            $item = MaintenanceItem::findOrFail($this->item_id);
            $item->update($data);
            $message = ($this->isJob() ? 'Job' : 'Tracked Item') . ' Updated Successfully!!';
        } else {
            $item = MaintenanceItem::create($data + ['created_by' => Auth::id()]);
            $message = ($this->isJob() ? 'Job' : 'Tracked Item') . ' Created Successfully!!';
        }

        // A job is always covered by its own job type (closing that job card marks it done).
        $covering = array_filter((array) $this->service_type_ids);
        if ($this->isJob()) {
            $covering[] = $this->job_service_type_id;
        }
        $item->service_types()->sync(array_values(array_unique(array_map('intval', $covering))));

        $this->dispatchBrowserEvent('hide-' . $this->modalId());
        $this->resetInputFields();
        $this->emit('maintenanceItemsChanged');
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => $message]);
    }

    public function confirmDelete($id)
    {
        $this->delete_id = $id;
        $this->dispatchBrowserEvent('show-' . $this->modalId('DeleteModal'));
    }

    public function destroy()
    {
        $item = MaintenanceItem::withCount(['schedules' => fn ($q) => $q->whereNull('deleted_at')])->find($this->delete_id);
        $this->dispatchBrowserEvent('hide-' . $this->modalId('DeleteModal'));

        if (!$item) {
            return;
        }

        if ($item->schedules_count > 0) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg(':p1 is tracked on :p2 schedule(s). Remove those schedules or set the item Inactive instead.', ['p1' => $item->name, 'p2' => $item->schedules_count]),
            ]);

            return;
        }

        $item->delete();
        $this->delete_id = null;
        $this->emit('maintenanceItemsChanged');
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => ($this->isJob() ? 'Job' : 'Tracked Item') . ' Deleted Successfully!!']);
    }

    // ---------------------------------------------------------------
    // Job Tracker import (template: MaintenanceJobsImportTemplate)
    // ---------------------------------------------------------------

    public function openImport()
    {
        abort_unless($this->isJob(), 404);
        $this->reset(['importFile', 'importResult']);
        $this->resetErrorBag();
        $this->dispatchBrowserEvent('show-' . $this->modalId('ImportModal'));
    }

    public function importJobs()
    {
        abort_unless($this->isJob(), 404);
        $this->validate(['importFile' => 'required|file|mimes:xlsx,xls'], ['importFile.required' => 'Choose the filled-in template.']);

        $import = new \App\Imports\MaintenanceJobsImport();
        try {
            $import->import($this->importFile->getRealPath(), null, \Maatwebsite\Excel\Excel::XLSX);
        } catch (\Throwable $e) {
            $this->addError('importFile', 'The file could not be read: ' . $e->getMessage());
            return;
        }

        $this->importResult = [
            'created' => $import->created,
            'updated' => $import->updated,
            'skipped' => $import->skipped,
            'notes' => $import->notes,
        ];
        $this->reset('importFile');
        $this->emit('maintenanceItemsChanged');
        $this->dispatchBrowserEvent('alert', [
            'type' => $import->skipped ? 'warning' : 'success',
            'message' => "{$import->created} job(s) added, {$import->updated} updated" . ($import->skipped ? ', ' . count($import->skipped) . ' row(s) skipped' : '') . '.',
        ]);
    }

    public function loadStandardItems()
    {
        $created = (new MaintenanceItemSeeder())->run();
        $this->emit('maintenanceItemsChanged');
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => $created ? "{$created} standard item(s) added." : 'All standard items are already loaded.',
        ]);
    }

    public function render()
    {
        $search = trim((string) $this->search);

        $items = MaintenanceItem::query()
            ->ofKind($this->kind)
            ->with(['service_types:id,name', 'service_type:id,name'])
            ->withCount(['schedules' => fn ($q) => $q->whereNull('deleted_at')])
            ->when($search !== '', fn ($q) => $q->where(function ($w) use ($search) {
                $w->where('name', 'like', "%{$search}%")->orWhere('category', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->orderBy('id')
            // Own page parameter: both trackers paginate on the same page.
            ->paginate(15, ['*'], $this->kind . 'sPage');

        return view('livewire.maintenance-items.index', [
            'items' => $items,
            'isJob' => $this->isJob(),
            'noun' => $this->isJob() ? 'Job' : 'Tracked Item',
            'serviceTypes' => \App\Models\ServiceType::where('status', 1)->orderBy('name')->get(['id', 'name']),
        ]);
    }
}
