<?php

namespace App\Http\Livewire\Shifts;

use App\Models\Shift;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Preview extends Component
{
    public $filters = [];
    public $from;
    public $to;
    public $shifts;
    public $shift_id;
    public $loading_points;
    public $selectedLoadingPoint;
    public $offloading_points;
    public $selectedOffloadingPoint;
    public $transporters;
    public $selectedTransporter;
    public $horses;
    public $selectedHorse;
    public $vehicles;
    public $selectedVehicle;
    public $drivers;
    public $selectedDriver;
    public $employees;
    public $selectedEmployee;
    public $cargos;
    public $selectedCargo;
    public $selectedCustomer;
    public $type;
    public $company;
  
       public function mount($filters = [])
    {
        // The report header shows the company; it was declared but never set.
        $this->company = \App\Support\Localization::companyForUser(\Illuminate\Support\Facades\Auth::user())
            ?? new \App\Models\Company();

        // 2. Unpack them into named properties for easier use:
        // Only the date columns the report forms offer; anything else (missing or
        // typed into the URL) falls back to created_at instead of breaking the SQL.
        $this->shift_filter = in_array($filters['shift_filter'] ?? null, ['created_at', 'date', 'shift_start_time'], true)
            ? $filters['shift_filter']
            : 'created_at';
        $this->selectedTransporter = $filters['selectedTransporter'] ?? null;
        $this->selectedCustomer = $filters['selectedCustomer'] ?? null;
        $this->selectedDriver = $filters['driver'] ?? null;
        $this->selectedEmployee = $filters['selectedEmployee'] ?? null;
        $this->selectedHorse = $filters['selectedHorse'] ?? null;
        $this->from = $filters['from'] ?? null;
        $this->to = $filters['to'] ?? null;
        $this->selectedCargo = $filters['selectedCargo'] ?? null;
        $this->selectedVehicle = $filters['selectedVehicle'] ?? null;
        $this->type = $filters['type'] ?? null;
        $this->selectedLoadingPoint = $filters['selectedLoadingPoint'] ?? null;
        $this->selectedOffloadingPoint = $filters['selectedOffloadingPoint'] ?? null;
    }

    public function render()
    {
          $query = Shift::query();

        // Filter by Loading Point
       
        // Filter by Driver
        if (!empty($this->selectedDriver)) {
            $query->where('driver_id', $this->selectedDriver);
        }

        // Filter by Horse
        if (!empty($this->selectedHorse)) {
            $query->where('horse_id', $this->selectedHorse);
        }

        // Filter by Customer
        if (!empty($this->selectedCustomer)) {
            $query->where('customer_id', $this->selectedCustomer);
        }

        // Filter by Date Range
        if (!empty($this->from) && !empty($this->to)) {
            $query->whereBetween($this->shift_filter, [$this->from, $this->to]);
        }else {
           $query->whereMonth($this->shift_filter, date('m'))
           ->whereYear($this->shift_filter, date('Y'));
        }

        // Filter by Shift Time
        if (!empty($this->type)) {
            $query->where('type', $this->type);
        }

        // Final Query Execution
        // Set the public property: Livewire passes public properties to the view
        // after render() data, so the null $shifts property used to hide the result.
        $this->shifts = $query
            ->orderBy($this->shift_filter, 'desc')
            ->get();

        return view('livewire.shifts.preview', [
            'shifts' => $this->shifts,
        ]);
        
    }
}
