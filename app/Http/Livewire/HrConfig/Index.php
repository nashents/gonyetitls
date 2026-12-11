<?php

namespace App\Http\Livewire\HrConfig;

use App\Models\Company;
use App\Support\MenuContext;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * HR > Master > Human Resources Config: company-wide HR settings.
 * Same audience as the HR Master menu: Admin in Human Resources, or Super Admin.
 */
class Index extends Component
{
    public $company_id;
    public $recruitment_pass_score = 75;

    protected $rules = [
        'recruitment_pass_score' => 'required|numeric|min:0|max:100',
    ];

    protected $messages = [
        'recruitment_pass_score.required' => 'Enter the pass score average.',
        'recruitment_pass_score.min' => 'The pass score cannot be below 0%.',
        'recruitment_pass_score.max' => 'The pass score cannot be above 100%.',
    ];

    public function mount()
    {
        $this->authorizeAccess();

        $company = $this->company();
        $this->company_id = $company?->id;
        $this->recruitment_pass_score = $company
            ? (float) ($company->recruitment_pass_score ?? 75)
            : 75;
    }

    private function authorizeAccess(): void
    {
        $user = Auth::user();
        $ctx = $user ? MenuContext::build($user) : [];
        $allowed = ($ctx['isSuperAdmin'] ?? false) || (($ctx['isAdmin'] ?? false) && ($ctx['inHR'] ?? false));
        abort_unless($allowed, 403, 'Only Human Resources admins can change the Human Resources Config.');
    }

    private function company(): ?Company
    {
        $user = Auth::user();
        return $user?->employee?->company ?? $user?->company;
    }

    public function save()
    {
        $this->authorizeAccess();
        $this->validate();

        $company = $this->company();
        if (!$company) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('No company found for your account.')]);
            return;
        }

        $company->recruitment_pass_score = round((float) $this->recruitment_pass_score, 2);
        $company->save();

        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Human Resources Config saved.')]);
    }

    public function render()
    {
        return view('livewire.hr-config.index');
    }
}
