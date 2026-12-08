<?php

namespace App\Observers;

use App\Models\Document;
use App\Models\TripDocument;
use App\Services\DocumentReminderService;
use Illuminate\Support\Facades\Log;

/**
 * Keeps each document's expiry reminder in step with the document, whichever
 * screen saved it. A reminder failure never blocks saving the document.
 */
class DocumentObserver
{
    public function saved(Document $document): void
    {
        // A scan captured on hand-over / receipt becomes the trip document's
        // current file too (the trip document is what invoices and trip lists read).
        if (!$document->wasRecentlyCreated && $document->category === 'trip' && $document->wasChanged('filename') && $document->filename) {
            TripDocument::where('document_id', $document->id)
                ->where(fn ($q) => $q->whereNull('filename')->orWhere('filename', '!=', $document->filename))
                ->update(['filename' => $document->filename]);
        }

        if (!$document->wasRecentlyCreated
            && !$document->wasChanged(['expires_at', 'title', 'renewed_by_id', 'deleted_at'])) {
            return;
        }

        $this->sync($document);
    }

    public function deleted(Document $document): void
    {
        $this->sync($document);
    }

    public function restored(Document $document): void
    {
        $this->sync($document);
    }

    private function sync(Document $document): void
    {
        try {
            app(DocumentReminderService::class)->sync($document);
        } catch (\Throwable $e) {
            Log::warning('Document reminder sync failed', ['document_id' => $document->id, 'error' => $e->getMessage()]);
        }
    }
}
