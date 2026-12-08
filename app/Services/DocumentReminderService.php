<?php

namespace App\Services;

use App\Models\Document;
use App\Models\Fitness;
use App\Models\ReminderItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Documents with an expiry date get a reminder (fitnesses row, document_id
 * set) so they notify like any other reminder: reminder:send emails the owner
 * 30, 14, 7 and 1 day(s) before expiry, and the navbar bell lists it.
 *
 * Runs from DocumentObserver, so every screen that saves a document is
 * covered. Renewing a document closes the old version's reminder; the new
 * version gets its own.
 */
class DocumentReminderService
{
    /** Days before expiry for the 1st..4th reminder (same as the Reminders screen). */
    public const INTERVALS = [30, 14, 7, 1];

    /** Document category / column => Fitness subject type. */
    private const SUBJECT_COLUMNS = ['horse_id', 'vehicle_id', 'trailer_id', 'employee_id', 'customer_id', 'vendor_id'];

    public function sync(Document $document): void
    {
        $reminder = $this->reminderFor($document);

        // Gone, or no expiry any more: the reminder goes too.
        if ($document->trashed() || !$this->expiry($document)) {
            if ($reminder) {
                $reminder->delete();
            }
            return;
        }

        // Replaced by a renewal: keep the old reminder for the record, closed.
        if ($document->renewed_by_id) {
            if ($reminder && !$reminder->closed) {
                $reminder->forceFill(['closed' => true])->save();
            }
            return;
        }

        $expiry = $this->expiry($document)->copy()->endOfDay();
        $dates = $this->reminderDates($expiry);

        $data = [
            'name'             => $document->title,
            'reminder_item_id' => $this->reminderItemId($document->title),
            'expires_at'       => $expiry->toDateTimeString(),
            'status'           => now()->lte($expiry) ? 1 : 0,
        ];

        $expiryChanged = !$reminder
            || !$reminder->expires_at
            || $reminder->expires_at->toDateString() !== $expiry->toDateString();

        if ($expiryChanged) {
            // New date: every reminder is due again.
            $data += $dates + [
                'first_reminder_at_status'  => 0,
                'second_reminder_at_status' => 0,
                'third_reminder_at_status'  => 0,
                'fourth_reminder_at_status' => 0,
                'closed'                    => 0,
            ];
        }

        if ($reminder) {
            $reminder->fill($data)->save();
            return;
        }

        $data += [
            'document_id'     => $document->id,
            'user_id'         => $document->user_id ?: Auth::id(),
            'company_id'      => $document->company_id ?: optional(optional(Auth::user())->employee)->company_id,
            'issued_at'       => optional($document->created_at)->toDateTimeString() ?: now()->toDateTimeString(),
            'cc'              => false,
            'notify_contacts' => false,
        ];

        $fitness = new Fitness();
        $fitness->forceFill($data + $this->subjectColumns($document));

        try {
            $fitness->save();
        } catch (ValidationException $e) {
            // A once-off transporter's horse/trailer can't carry an
            // operational reminder: keep the reminder, without the link.
            $fitness->forceFill(Fitness::subjectColumns(null, null))->save();
        }
    }

    public function reminderFor(Document $document): ?Fitness
    {
        return Fitness::withoutCompanyScope()
            ->where('document_id', $document->id)
            ->latest('id')
            ->first();
    }

    /** First..fourth reminder dates for an expiry. */
    public function reminderDates(Carbon $expiry): array
    {
        $day = $expiry->copy()->startOfDay();
        $keys = ['first_reminder_at', 'second_reminder_at', 'third_reminder_at', 'fourth_reminder_at'];
        $dates = [];
        foreach (self::INTERVALS as $i => $days) {
            $dates[$keys[$i]] = $day->copy()->subDays($days)->setTime(8, 0)->toDateTimeString();
        }
        return $dates;
    }

    private function expiry(Document $document): ?Carbon
    {
        if (blank($document->expires_at)) {
            return null;
        }
        try {
            return Carbon::parse($document->expires_at);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Reminders are named by their Reminder Item (emails, lists, navbar), so
     * reuse the item with the document's title, else add one.
     */
    private function reminderItemId(?string $title): ?int
    {
        $name = trim((string) $title);
        if ($name === '') {
            return null;
        }

        $item = ReminderItem::whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower($name)])->first();

        if (!$item) {
            $item = new ReminderItem();
            $item->user_id = Auth::id();
            $item->name = $name;
            $item->save();
        }

        return $item->id;
    }

    /** The reminder's subject: the horse / vehicle / employee ... the document belongs to. */
    private function subjectColumns(Document $document): array
    {
        $category = (string) $document->category;
        $preferred = $category . '_id';

        foreach (array_unique(array_merge([$preferred], self::SUBJECT_COLUMNS)) as $column) {
            if (!in_array($column, self::SUBJECT_COLUMNS, true) || blank($document->{$column})) {
                continue;
            }
            $type = array_search($column, Fitness::SUBJECTS, true);
            return Fitness::subjectColumns($type, $document->{$column});
        }

        return Fitness::subjectColumns(null, null);
    }

    /**
     * Every version of a document, oldest first: follows renewal_of_id back
     * to the original and renewed_by_id forward to the current one.
     */
    public function trail(Document $document)
    {
        $ids = [$document->id];

        $cursor = $document;
        for ($i = 0; $i < 200 && $cursor && $cursor->renewal_of_id; $i++) {
            if (in_array($cursor->renewal_of_id, $ids)) {
                break;
            }
            $ids[] = $cursor->renewal_of_id;
            $cursor = Document::withTrashed()->find($cursor->renewal_of_id);
        }

        $cursor = $document;
        for ($i = 0; $i < 200 && $cursor && $cursor->renewed_by_id; $i++) {
            if (in_array($cursor->renewed_by_id, $ids)) {
                break;
            }
            $ids[] = $cursor->renewed_by_id;
            $cursor = Document::withTrashed()->find($cursor->renewed_by_id);
        }

        return Document::withTrashed()->with('user')->whereIn('id', $ids)->orderBy('id')->get();
    }

    /**
     * Upload a renewed version of $old. The new document takes over the
     * module/folder links; the old one keeps its file and expiry (so an
     * expired one stays expired) and is marked as replaced.
     */
    public function renew(Document $old, string $title, string $filename, string $expiresAt): Document
    {
        return DB::transaction(function () use ($old, $title, $filename, $expiresAt) {
            $old = Document::whereKey($old->id)->lockForUpdate()->firstOrFail();

            if ($old->renewed_by_id) {
                throw ValidationException::withMessages([
                    'renew' => 'This document has already been renewed. Renew the latest version instead.',
                ]);
            }

            $expiry = Carbon::parse($expiresAt);

            $new = $old->replicate(['renewal_of_id', 'renewed_by_id', 'renewed_at']);
            $new->forceFill([
                'title'         => $title,
                'filename'      => $filename,
                'expires_at'    => $expiry->startOfDay()->toDateTimeString(),
                'status'        => $expiry->copy()->endOfDay()->isPast() ? 0 : 1,
                'user_id'       => Auth::id() ?: $old->user_id,
                'renewal_of_id' => $old->id,
            ]);
            $new->save();

            $old->forceFill([
                'renewed_by_id' => $new->id,
                'renewed_at'    => now(),
            ])->save();

            return $new;
        });
    }
}
