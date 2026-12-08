<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TripDocument extends Model implements Auditable
{
    use HasFactory, SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    /** Display names for the coded titles. */
    public const TITLE_LABELS = ['CDOS' => 'Container Drop-Off Slip'];

    protected static function booted()
    {
        // Keep the linked custody record (documents row) in step.
        static::updated(function (TripDocument $tripDocument) {
            if (!$tripDocument->document_id || !$tripDocument->wasChanged(['title', 'filename'])) {
                return;
            }
            $document = Document::find($tripDocument->document_id);
            if ($document) {
                $document->title = $tripDocument->titleLabel();
                if ($tripDocument->filename && $document->filename !== $tripDocument->filename) {
                    $document->filename = $tripDocument->filename;
                }
                $document->save();
            }
        });

        static::deleted(function (TripDocument $tripDocument) {
            if ($tripDocument->document_id) {
                optional(Document::find($tripDocument->document_id))->delete();
            }
        });

        static::restored(function (TripDocument $tripDocument) {
            if ($tripDocument->document_id) {
                optional(Document::withTrashed()->find($tripDocument->document_id))->restore();
            }
        });
    }

    public function trip(){
        return $this->belongsTo('App\Models\Trip');
    }
     public function user(){
        return $this->belongsTo('App\Models\User');
    }

    /** Custody record (hand-overs) - created on first use, see custodyDocument(). */
    public function document(){
        return $this->belongsTo('App\Models\Document');
    }

    public function titleLabel(): string
    {
        return self::TITLE_LABELS[$this->title] ?? (string) $this->title;
    }

    /**
     * The documents row that carries this trip document's chain of custody,
     * created the first time it is needed.
     */
    public function custodyDocument(): Document
    {
        if ($this->document_id && ($document = Document::find($this->document_id))) {
            return $document;
        }

        $document = new Document();
        $document->forceFill([
            'title'    => $this->titleLabel(),
            'filename' => $this->filename,
            'category' => 'trip',
            'trip_id'  => $this->trip_id,
            'user_id'  => $this->user_id,
            'status'   => 1,
        ]);
        $document->save();

        // Quietly: nothing else on the trip document changed.
        $this->forceFill(['document_id' => $document->id])->saveQuietly();

        return $document;
    }
}
