<?php

use App\Models\Document;
use App\Services\DocumentReminderService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Document renewals + automatic expiry reminders.
 *
 * - documents.renewal_of_id: the version this document renewed (the trail).
 * - documents.renewed_by_id / renewed_at: set on the old version when a
 *   renewal is uploaded; the old document keeps its own expiry (stays expired).
 * - fitnesses.document_id: the reminder raised from a document's expiry date.
 *
 * Backfill: every live document with an expiry date still ahead gets its
 * reminder, so the existing documents also notify.
 */
class AddDocumentRenewalsAndReminders extends Migration
{
    public function up()
    {
        Schema::table('documents', function (Blueprint $table) {
            if (!Schema::hasColumn('documents', 'renewal_of_id')) {
                $table->unsignedBigInteger('renewal_of_id')->nullable()->index();
            }
            if (!Schema::hasColumn('documents', 'renewed_by_id')) {
                $table->unsignedBigInteger('renewed_by_id')->nullable()->index();
            }
            if (!Schema::hasColumn('documents', 'renewed_at')) {
                $table->timestamp('renewed_at')->nullable();
            }
        });

        Schema::table('fitnesses', function (Blueprint $table) {
            if (!Schema::hasColumn('fitnesses', 'document_id')) {
                $table->unsignedBigInteger('document_id')->nullable()->index();
            }
        });

        $service = app(DocumentReminderService::class);

        Document::withoutGlobalScopes()
            ->whereNull('deleted_at')
            ->whereNotNull('expires_at')
            ->where('expires_at', '!=', '')
            ->where('expires_at', '>=', now()->toDateString())
            ->orderBy('id')
            ->chunkById(200, function ($documents) use ($service) {
                foreach ($documents as $document) {
                    try {
                        $service->sync($document);
                    } catch (\Throwable $e) {
                        Log::warning('Document reminder backfill failed', ['document_id' => $document->id, 'error' => $e->getMessage()]);
                    }
                }
            });
    }

    public function down()
    {
        // Reminders raised by documents go with the link.
        if (Schema::hasColumn('fitnesses', 'document_id')) {
            \Illuminate\Support\Facades\DB::table('fitnesses')->whereNotNull('document_id')->delete();
            Schema::table('fitnesses', function (Blueprint $table) {
                $table->dropColumn('document_id');
            });
        }

        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['renewal_of_id', 'renewed_by_id', 'renewed_at']);
        });
    }
}
