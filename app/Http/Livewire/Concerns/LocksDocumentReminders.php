<?php

namespace App\Http\Livewire\Concerns;

use App\Models\Fitness;

/**
 * Reminders raised from a document (fitnesses.document_id) are kept in step
 * by DocumentReminderService, so the reminder screens refuse to edit them and
 * point the user to the document instead.
 */
trait LocksDocumentReminders
{
    /** True (and an alert shown) when $fitness must be changed from its document. */
    protected function documentReminderLocked($fitness): bool
    {
        if (!$fitness instanceof Fitness) {
            $fitness = $fitness ? Fitness::find($fitness) : null;
        }

        if (!$fitness || !$fitness->isFromDocument()) {
            return false;
        }

        $this->dispatchBrowserEvent('alert', [
            'type' => 'warning',
            'message' => $fitness->documentLockMessage(),
        ]);

        return true;
    }
}
