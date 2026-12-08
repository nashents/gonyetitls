<?php

namespace App\Http\Livewire\Breakdowns;

use App\Http\Livewire\Concerns\HandlesReportAttachments;
use App\Models\Breakdown;
use App\Models\Document;
use App\Support\DriverRestrictions;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * Pop-up listing an Incident/Defect Report's photos and files, with add and
 * delete. One per page: open it with $emit('openReportAttachments', id).
 * Drivers only reach their own reports; delete = uploader or admin.
 */
class Attachments extends Component
{
    use HandlesReportAttachments;

    public $report_id;
    public $delete_id;

    protected $listeners = ['openReportAttachments' => 'open'];

    public function open($id)
    {
        $report = $this->findReport($id);
        if (! $report) {
            return $this->alert('error', 'Report not found.');
        }
        $this->report_id = $report->id;
        $this->attachments = [];
        $this->delete_id = null;
        $this->resetErrorBag();
        $this->dispatchBrowserEvent('show-reportAttachmentsModal');
    }

    public function upload()
    {
        $report = $this->findReport($this->report_id);
        if (! $report) {
            return;
        }
        if (empty($this->attachments)) {
            return $this->addError('attachments', 'Pick at least one file.');
        }
        $this->validateAttachments();
        $count = $this->storeReportAttachments($report);
        $this->emit('reportAttachmentsChanged', $report->id);
        $this->alert('success', $count . ' file(s) attached to ' . $report->breakdown_number . '.');
    }

    public function confirmDelete($id)
    {
        $this->delete_id = $id;
    }

    public function delete()
    {
        $report = $this->findReport($this->report_id);
        $document = $report ? $report->attachments()->find($this->delete_id) : null;
        $this->delete_id = null;
        if (! $document) {
            return;
        }
        if (! $this->canDelete($document)) {
            return $this->alert('error', 'Only the person who attached the file or an admin can delete it.');
        }
        $document->delete();
        $this->emit('reportAttachmentsChanged', $report->id);
        $this->alert('success', 'Attachment deleted.');
    }

    public function canDelete(Document $document): bool
    {
        $user = Auth::user();

        return $document->user_id == $user->id
            || $user->is_admin
            || $user->roles->pluck('name')->contains('Super Admin');
    }

    /** Drivers see only reports about themselves or that they reported. */
    protected function findReport($id): ?Breakdown
    {
        if (! $id) {
            return null;
        }
        $user = Auth::user();
        $query = Breakdown::query();
        if (DriverRestrictions::isRestrictedDriver($user)) {
            $driverId = DriverRestrictions::ownDriverId($user);
            $query->where(fn ($q) => $q->where('user_id', $user->id)
                ->when($driverId, fn ($k) => $k->orWhere('driver_id', $driverId)));
        }

        return $query->find($id);
    }

    protected function alert(string $type, string $message)
    {
        $this->dispatchBrowserEvent('alert', ['type' => $type, 'message' => $message]);
    }

    public function render()
    {
        $report = $this->findReport($this->report_id);

        return view('livewire.breakdowns.attachments', [
            'report' => $report,
            'files' => $report ? $report->attachments()->with('user')->get() : collect(),
        ]);
    }
}
