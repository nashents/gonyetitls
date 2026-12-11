<?php

namespace App\Http\Livewire\Audits;

use App\Models\Trip;
use Livewire\Component;

class All extends Component
{

    public $audits;
    public $modified_audits;
    public $latest_audit;
    public $trip;

    public function mount(){
        // No trip is passed on the audits page, so guard every step
        // (previously "Attempt to read property audits on null").
        $this->audits = $this->trip ? $this->trip->audits : collect();
        $this->latest_audit = $this->trip ? $this->trip->audits()->latest()->first() : null;
        $this->modified_audits = $this->latest_audit ? $this->latest_audit->getModified() : [];
    }

    public function render()
    {
        return view('livewire.audits.index');
    }
}
