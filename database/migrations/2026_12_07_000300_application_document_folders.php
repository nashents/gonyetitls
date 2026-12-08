<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Application attachments use the shared Documents module (category
 * "application", the View page's Documents tab), so the short-lived
 * recruitment_attachments table goes. Adds ready-made, locked folders for
 * application documents (locked = can't be renamed or deleted; users can
 * still add their own folders).
 */
class ApplicationDocumentFolders extends Migration
{
    public const FOLDERS = ['CV', 'ID / Passport', 'Certificates', 'Licence', 'References', 'Medical', 'Police Clearance', 'Offer Letter', 'Contract'];

    public function up()
    {
        Schema::dropIfExists('recruitment_attachments');

        foreach (self::FOLDERS as $title) {
            $exists = DB::table('folders')->where('category', 'application')->where('title', $title)->whereNull('deleted_at')->exists();
            if (!$exists) {
                DB::table('folders')->insert([
                    'category' => 'application',
                    'title' => $title,
                    'is_locked' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down()
    {
        DB::table('folders')->where('category', 'application')->whereIn('title', self::FOLDERS)->where('is_locked', 1)
            ->whereNotExists(fn ($q) => $q->from('documents')->whereColumn('documents.folder_id', 'folders.id'))
            ->delete();
    }
}
