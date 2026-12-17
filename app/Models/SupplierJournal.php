<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

/**
 * Manual adjustment to a supplier's (vendor's) account - see the
 * create_supplier_journals_table migration and SupplierJournalService for
 * the accounting.
 */
class SupplierJournal extends Model implements Auditable
{
    use \App\Models\Concerns\BelongsToCompany; // multi-tenancy (docs/multi-tenancy-plan.md)

    use HasFactory, SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    public const DEBIT = 'debit';
    public const CREDIT = 'credit';

    protected $fillable = [
        'company_id',
        'user_id',
        'journal_number',
        'vendor_id',
        'transporter_id',
        'currency_id',
        'exchange_rate',
        'type',
        'account_id',
        'date',
        'amount',
        'reference',
        'description',
        'status',
        'voided_by_id',
        'voided_at',
        'void_reason',
    ];

    protected $casts = [
        'date'          => 'date',
        'voided_at'     => 'datetime',
        'amount'        => 'decimal:2',
        'exchange_rate' => 'decimal:6',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    /** Set when the journal is posted to a subcontracted transporter. */
    public function transporter()
    {
        return $this->belongsTo(Transporter::class);
    }

    /** Name of the party the journal is posted to: transporter first, else vendor. */
    public function partyName(): ?string
    {
        return $this->transporter_id
            ? optional($this->transporter)->name
            : optional($this->vendor)->name;
    }

    /**
     * The open approved bills this journal may settle (same party, same
     * currency). A transporter journal settles the transporter's own bills:
     * those with no vendor or with the transporter's linked vendor, never a
     * third party's bill raised "for" the transporter.
     */
    public static function openBillsFor(?int $vendorId, ?int $transporterId, $currencyId)
    {
        return Bill::query()
            ->when($transporterId, function ($q) use ($transporterId, $vendorId) {
                $q->where('transporter_id', $transporterId)
                    ->where(function ($q) use ($vendorId) {
                        $q->whereNull('vendor_id');
                        if ($vendorId) {
                            $q->orWhere('vendor_id', $vendorId);
                        }
                    });
            }, fn ($q) => $q->where('vendor_id', $vendorId))
            ->where('currency_id', $currencyId)
            ->where('authorization', 'approved')
            ->whereRaw('CAST(balance AS DECIMAL(20,2)) > 0');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function voided_by()
    {
        return $this->belongsTo(User::class, 'voided_by_id');
    }

    public function bill_payments()
    {
        return $this->hasMany(BillPayment::class);
    }

    public function journal_entries()
    {
        return $this->hasMany(JournalEntry::class);
    }

    public function journal_entry()
    {
        return $this->hasOne(JournalEntry::class)
            ->where('status', '!=', 'reversed')
            ->where(fn ($q) => $q->whereNull('reference')->orWhere('reference', 'not like', 'REV-%'))
            ->latestOfMany('id');
    }

    public function scopePosted($query)
    {
        return $query->where('status', 'posted');
    }

    /** A debit reduces what we owe - it's the side that settles bills. */
    public function isDebit(): bool
    {
        return $this->type === self::DEBIT;
    }

    public function isVoided(): bool
    {
        return $this->status === 'voided';
    }

    public function allocatedAmount(): float
    {
        return round((float) $this->bill_payments()->sum(\DB::raw('COALESCE(amount+0,0)')), 2);
    }

    /** Vendor prepayment allocations settling this CREDIT journal (see VendorPrepaymentService). */
    public function settlements()
    {
        return $this->hasMany(BillPayment::class, 'settled_supplier_journal_id');
    }

    public function settledAmount(): float
    {
        return round((float) $this->settlements()->sum(\Illuminate\Support\Facades\DB::raw('COALESCE(amount+0,0)')), 2);
    }

    /** What is still owed on a credit journal after prepayments matched to it. */
    public function outstandingAmount(): float
    {
        if ($this->isDebit() || $this->isVoided()) {
            return 0.0;
        }

        return round(max(0, (float) $this->amount - $this->settledAmount()), 2);
    }

    public function unallocatedAmount(): float
    {
        if (!$this->isDebit() || $this->isVoided()) {
            return 0.0;
        }

        return round(max(0, (float) $this->amount - $this->allocatedAmount()), 2);
    }
}
