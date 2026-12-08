<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use OwenIt\Auditing\Contracts\Auditable;

class Fitness extends Model  implements Auditable
{
    use \App\Models\Concerns\BelongsToCompany; // multi-tenancy (docs/multi-tenancy-plan.md)

    use Concerns\GuardsOperationalAssets;
    use HasFactory, SoftDeletes;

    use \OwenIt\Auditing\Auditable;

    public function vehicle(){
        return $this->belongsTo('App\Models\Vehicle');
    }
    public function driver(){
        return $this->belongsTo('App\Models\Driver');
    }
    public function employee(){
        return $this->belongsTo('App\Models\Employee');
    }
    public function fitnesses(){
        return $this->belongsToMany('App\Models\Fitness');
    }
    public function recipients(){
        return $this->belongsToMany('App\Models\Recipient');
    }
    public function reminder_item(){
        return $this->belongsTo('App\Models\ReminderItem');
    }
    public function user(){
        return $this->belongsTo('App\Models\User');
    }
    
    public function company(){
        return $this->belongsTo('App\Models\Company');
    }
    public function horse(){
        return $this->belongsTo('App\Models\Horse');
    }
    public function trailer(){
        return $this->belongsTo('App\Models\Trailer');
    }
    public function customer(){
        return $this->belongsTo('App\Models\Customer');
    }
    public function vendor(){
        return $this->belongsTo('App\Models\Vendor');
    }
    /** Set when the reminder was raised from a document's expiry date. */
    public function document(){
        return $this->belongsTo('App\Models\Document')->withTrashed();
    }

    /** Raised from a document: its dates follow the document, so it is not edited here. */
    public function isFromDocument(): bool
    {
        return !is_null($this->document_id);
    }

    public function documentLockMessage(): string
    {
        $document = $this->document;
        $where = $document && $document->category ? ' (' . ucwords(str_replace('_', ' ', $document->category)) . ' documents)' : '';

        return 'This reminder comes from the document "' . ($document->title ?? $this->name) . '"' . $where
            . '. Update the expiry date, title or copy list on the document itself and the reminder follows.';
    }

    /**
     * What a reminder can be "for": type label => column. A reminder has at
     * most one of these set; none = "Other" (a personal reminder).
     */
    public const SUBJECTS = [
        'Horse'    => 'horse_id',
        'Vehicle'  => 'vehicle_id',
        'Trailer'  => 'trailer_id',
        'Employee' => 'employee_id',
        'Customer' => 'customer_id',
        'Vendor'   => 'vendor_id',
    ];

    /** Every subject column null except the one for $type. */
    public static function subjectColumns(?string $type, $id): array
    {
        $cols = array_fill_keys(array_values(self::SUBJECTS), null);
        if ($type && isset(self::SUBJECTS[$type]) && filled($id)) {
            $cols[self::SUBJECTS[$type]] = $id;
        }
        return $cols;
    }

    /** "Horse", "Customer", ... or "Other". */
    public function subjectType(): string
    {
        foreach (self::SUBJECTS as $type => $col) {
            if (!is_null($this->{$col})) {
                return $type;
            }
        }
        return 'Other';
    }

    /** Human label of what the reminder is for, e.g. "customer Acme Ltd". */
    public function subjectLabel(): string
    {
        switch ($this->subjectType()) {
            case 'Horse':
                return trim(optional(optional($this->horse)->horse_make)->name . ' ' . optional(optional($this->horse)->horse_model)->name . ' ' . optional($this->horse)->registration_number);
            case 'Vehicle':
                return trim(optional(optional($this->vehicle)->vehicle_make)->name . ' ' . optional(optional($this->vehicle)->vehicle_model)->name . ' ' . optional($this->vehicle)->registration_number);
            case 'Trailer':
                return 'trailer ' . optional($this->trailer)->registration_number;
            case 'Employee':
                return trim(optional($this->employee)->name . ' ' . optional($this->employee)->surname);
            case 'Customer':
                return 'customer ' . optional($this->customer)->name;
            case 'Vendor':
                return 'vendor ' . optional($this->vendor)->name;
        }
        return '';
    }

    /**
     * Reminders a user may see on the Reminders screen. Admins also see every
     * asset/customer/vendor reminder (below). Everyone sees:
     *  - ones they set (user_id),
     *  - ones about their own employee record (a driver's reminders live on
     *    the driver's employee, there is no driver_id column),
     *  - ones they are copied on: cc on and they are an active copy, either
     *    picked on the reminder or, when none were picked, on the setter's
     *    copy list (same rule as copyRecipients()).
     */
    public function scopeVisibleTo($query, $user = null, bool $includeAdminShared = true)
    {
        $user = $user ?? Auth::user();
        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        $employeeIds = collect([
            optional($user->employee)->id,
            optional($user->driver)->employee_id,
        ])->filter()->unique()->values()->all();
        $email = filled($user->email) ? strtolower(trim($user->email)) : null;

        // An active copy-list entry that points at this user.
        $isMe = function ($c) use ($employeeIds, $email) {
            $c->where('reminder_copies.status', true)
                ->whereNull('reminder_copies.deleted_at')
                ->where(function ($m) use ($employeeIds, $email) {
                    $m->whereRaw('1 = 0');
                    if ($employeeIds) {
                        $m->orWhereIn('reminder_copies.employee_id', $employeeIds);
                    }
                    if ($email) {
                        $m->orWhereRaw('LOWER(TRIM(reminder_copies.email)) = ?', [$email]);
                    }
                });
        };

        // Admins (is_admin, Super Admin, or a departmental admin with the Admin
        // role) keep the old shared view of asset and business reminders: horse,
        // vehicle, trailer, customer, vendor. Other people's Employee and
        // personal ("Other") reminders stay hidden.
        // $includeAdminShared = false (navbar bell): admins get only their own
        // reminders there, otherwise every expired asset reminder floods the bell.
        $isAdmin = $includeAdminShared && (
            $user->is_admin()
            || $user->roles()->whereIn('name', ['Super Admin', 'Admin'])->exists()
        );

        return $query->where(function ($q) use ($user, $employeeIds, $isMe, $isAdmin) {
            $q->where('fitnesses.user_id', $user->id);

            if ($isAdmin) {
                $q->orWhereNotNull('fitnesses.horse_id')
                    ->orWhereNotNull('fitnesses.vehicle_id')
                    ->orWhereNotNull('fitnesses.trailer_id')
                    ->orWhereNotNull('fitnesses.customer_id')
                    ->orWhereNotNull('fitnesses.vendor_id');
            }

            if ($employeeIds) {
                $q->orWhereIn('fitnesses.employee_id', $employeeIds);
            }

            $q->orWhere(function ($cc) use ($isMe) {
                $cc->where('fitnesses.cc', true)->where(function ($w) use ($isMe) {
                    // Picked on this reminder.
                    $w->whereExists(function ($e) use ($isMe) {
                        $e->selectRaw('1')->from('fitness_reminder_copy')
                            ->join('reminder_copies', 'reminder_copies.id', '=', 'fitness_reminder_copy.reminder_copy_id')
                            ->whereColumn('fitness_reminder_copy.fitness_id', 'fitnesses.id')
                            ->where($isMe);
                    })
                    // Nobody picked: everyone on the setter's copy list.
                    ->orWhere(function ($w2) use ($isMe) {
                        $w2->whereNotExists(function ($e) {
                            $e->selectRaw('1')->from('fitness_reminder_copy')
                                ->whereColumn('fitness_reminder_copy.fitness_id', 'fitnesses.id');
                        })->whereExists(function ($e) use ($isMe) {
                            $e->selectRaw('1')->from('reminder_copies')
                                ->whereColumn('reminder_copies.user_id', 'fitnesses.user_id')
                                ->where($isMe);
                        });
                    });
                });
            });
        });
    }

    protected $casts = [
        'expires_at'               => 'datetime',
        'first_reminder_at'        => 'datetime',
        'second_reminder_at'       => 'datetime',
        'third_reminder_at'        => 'datetime',
        'fourth_reminder_at'        => 'datetime',
        // 'issued_at'          => 'datetime',

        'first_reminder_at_status' => 'boolean',
        'second_reminder_at_status'=> 'boolean',
        'third_reminder_at_status' => 'boolean',
        'fourth_reminder_at_status' => 'boolean',
        'closed'                   => 'boolean',
        'cc'                       => 'boolean',
        'notify_contacts'          => 'boolean',
    ];

    protected $fillable = [
        'user_id',
        'company_id',
        'vehicle_id',
        'horse_id',
        'trailer_id',
        'employee_id',
        'customer_id',
        'vendor_id',
        'reminder_item_id',
        'document_id',
        'name',
        'issued_at',
        'expires_at',
        'reminder_at',
        'status',
        'first_reminder_at',
        'second_reminder_at',
        'third_reminder_at',
        'fourth_reminder_at',
        'first_reminder_at_status',
        'second_reminder_at_status',
        'third_reminder_at_status',
        'fourth_reminder_at_status',
        'closed',
        'cc',
        'notify_contacts',
    ];

    /** Copy-list people picked for this reminder (empty = whole list). */
    public function selectedCopies()
    {
        return $this->belongsToMany(ReminderCopy::class, 'fitness_reminder_copy')->withTimestamps();
    }

    /**
     * Copy-list people who get this reminder: none unless cc is on; then the
     * picked people, or (none picked) everyone active on the owner's list.
     * Inactive or deleted copies never receive.
     */
    public function copyRecipients()
    {
        if (!$this->cc) {
            return collect();
        }

        // Check the raw pivot: if every picked person was since removed from
        // the list (soft-deleted), this must mean "nobody", not "everyone".
        if (\Illuminate\Support\Facades\DB::table('fitness_reminder_copy')->where('fitness_id', $this->id)->exists()) {
            return $this->selectedCopies()->where('status', true)->get();
        }

        return ReminderCopy::where('user_id', $this->user_id)->where('status', true)->get();
    }

    /** Only customer / vendor reminders can email outside contacts. */
    public function canNotifyContacts(): bool
    {
        return !is_null($this->customer_id) || !is_null($this->vendor_id);
    }

    /**
     * Customer-facing recipients: the customer's / vendor's contacts with a
     * valid email, else the customer's / vendor's own email. Unique, lowercase.
     *
     * @return array<string, string> email => display name
     */
    public static function contactEmailsFor(?string $type, $id): array
    {
        if (!in_array($type, ['Customer', 'Vendor'], true) || !$id) {
            return [];
        }

        $party = $type === 'Customer' ? Customer::with('contacts')->find($id) : Vendor::with('contacts')->find($id);
        if (!$party) {
            return [];
        }

        $emails = [];
        foreach ($party->contacts as $contact) {
            $email = strtolower(trim((string) $contact->email));
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emails[$email] = trim($contact->name . ' ' . $contact->surname) ?: $party->name;
            }
        }

        if (!$emails) {
            $email = strtolower(trim((string) $party->email));
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emails[$email] = $party->name;
            }
        }

        return $emails;
    }

    public function contactEmails(): array
    {
        $type = $this->subjectType();
        return self::contactEmailsFor($type, $type === 'Customer' ? $this->customer_id : $this->vendor_id);
    }

    

}
