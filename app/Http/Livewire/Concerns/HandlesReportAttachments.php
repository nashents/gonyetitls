<?php

namespace App\Http\Livewire\Concerns;

use App\Models\Breakdown;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;

/**
 * Photos / files picked on an Incident/Defect Report form ($attachments),
 * saved as Documents (category 'breakdown') once the report is saved. Used by
 * the fleet list, the driver page, the trip tab and the attachments pop-up.
 */
trait HandlesReportAttachments
{
    use WithFileUploads;

    public $attachments = [];

    // Livewire temporary uploads are capped at 12 MB (config/livewire.php default)
    protected static $attachmentMimes = 'jpg,jpeg,png,gif,webp,heic,heif,bmp,pdf,doc,docx,xls,xlsx,mp4,mov,3gp';
    protected static $attachmentMaxKb = 12288;
    protected static $attachmentMaxFiles = 10;

    protected function attachmentRules(): array
    {
        return [
            'attachments' => 'nullable|array|max:' . self::$attachmentMaxFiles,
            'attachments.*' => 'file|max:' . self::$attachmentMaxKb . '|mimes:' . self::$attachmentMimes,
        ];
    }

    protected function attachmentMessages(): array
    {
        return [
            'attachments.max' => 'Attach at most ' . self::$attachmentMaxFiles . ' files at a time.',
            'attachments.*.max' => 'Each file must be 12 MB or smaller.',
            'attachments.*.mimes' => 'Attach photos, videos, PDF, Word or Excel files only.',
        ];
    }

    protected function validateAttachments(): void
    {
        $this->validate($this->attachmentRules(), $this->attachmentMessages());
    }

    public function removeAttachmentUpload($index): void
    {
        $files = $this->attachments ?: [];
        unset($files[$index]);
        $this->attachments = array_values($files);
    }

    /** Stores the picked files against the report; returns how many were saved. */
    protected function storeReportAttachments(Breakdown $report): int
    {
        $saved = 0;
        foreach ($this->attachments ?: [] as $i => $file) {
            if (! $file) {
                continue;
            }
            $original = $file->getClientOriginalName();
            $base = Str::limit(Str::slug(pathinfo($original, PATHINFO_FILENAME)) ?: 'file', 80, '');
            $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
            $stored = $base . '_' . time() . '_' . $i . '_' . Str::random(4) . '.' . $extension;
            $file->storeAs('/documents', $stored, 'my_files');

            $document = new Document;
            $document->breakdown_id = $report->id;
            $document->category = 'breakdown';
            $document->title = Str::limit($report->breakdown_number . ' - ' . $original, 250, '');
            $document->filename = $stored;
            $document->status = 1;
            $document->user_id = Auth::id();
            $document->save();
            $saved++;
        }
        $this->attachments = [];

        return $saved;
    }
}
