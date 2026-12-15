<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Account extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    use HasFactory, SoftDeletes;

    /**
     * Control accounts the trip-expense recovery postings depend on. Stricter
     * than is_locked (which only blocks rename/delete): no edit of name, type,
     * currency or status, and no delete. System balance updates still pass.
     */
    public const PROTECTED_CONTROL_ACCOUNTS = ['Transporter Recoverable', 'Customer Recoverable', 'Fuel Margin'];

    protected const PROTECTED_FIELDS = ['name', 'account_type_id', 'account_type_group_id', 'currency_id', 'status', 'is_locked'];

    protected static function booted()
    {
        static::updating(function (Account $account) {
            if (in_array($account->getOriginal('name'), self::PROTECTED_CONTROL_ACCOUNTS, true) && $account->changesProtectedField()) {
                throw new \RuntimeException("\"{$account->getOriginal('name')}\" is a protected control account and can't be edited or deactivated.");
            }
        });
        static::deleting(function (Account $account) {
            if (in_array($account->name, self::PROTECTED_CONTROL_ACCOUNTS, true)) {
                throw new \RuntimeException("\"{$account->name}\" is a protected control account and can't be deleted.");
            }
        });
    }

    /**
     * A real change to a protected field. is_locked has no cast, so re-saving a
     * stored 1 as true (seeders/migrations re-locking) counts as dirty but isn't
     * a change; locking is always allowed, only unlocking is blocked.
     */
    protected function changesProtectedField(): bool
    {
        foreach (self::PROTECTED_FIELDS as $field) {
            if (!$this->isDirty($field)) {
                continue;
            }
            $new = $this->getAttributes()[$field] ?? null;
            if ($field === 'is_locked' && $new) {
                continue;
            }
            if ((string) $this->getOriginal($field) !== (string) $new) {
                return true;
            }
        }
        return false;
    }

    public function isProtectedControl(): bool
    {
        return in_array($this->name, self::PROTECTED_CONTROL_ACCOUNTS, true);
    }

    public function account_type(){
        return $this->belongsTo('App\Models\AccountType');
    }
    public function account_type_group(){
        return $this->belongsTo('App\Models\AccountTypeGroup');
    }
    public function taxes(){
        return $this->hasMany('App\Models\Tax');
    }
    public function retreads(){
        return $this->hasMany('App\Models\Retread');
    }
    public function fuels(){
        return $this->hasMany('App\Models\Fuel');
    }
    public function loans(){
        return $this->hasMany('App\Models\Loan');
    }
    public function sale_items(){
        return $this->hasMany('App\Models\SaleItem');
    }
    public function payments(){
        return $this->hasMany('App\Models\Payment');
    }
    public function bill_expenses(){
        return $this->hasMany('App\Models\BillExpense');
    }
    public function workshop_services(){
        return $this->hasMany('App\Models\WorkshopService');
    }
    public function purchases(){
        return $this->hasMany('App\Models\Purchase');
    }
    public function expenses(){
        return $this->hasMany('App\Models\Expense');
    }
    public function invoice_items(){
        return $this->hasMany('App\Models\InvoiceItem');
    }
    public function currency(){
        return $this->belongsTo('App\Models\Currency');
    }
    public function user(){
        return $this->belongsTo('App\Models\User');
    }
    public function bank_account(){
        return $this->belongsTo('App\Models\BankAccount');
    }
    public function customer(){
        return $this->belongsTo('App\Models\Customer');
    }
    public function cash_flows(){
        return $this->hasMany('App\Models\CashFlow');
    }
    public function ticket_expenses(){
        return $this->hasMany('App\Models\TicketExpense');
    }
    public function requisitions(){
        return $this->hasMany('App\Models\Requisition');
    }
    public function requisition_items(){
        return $this->hasMany('App\Models\RequisitionItem');
    }

    /**
     * Account reference for pickers: account_reference, falling back to
     * account_number. Empty when neither is set or it just repeats the name.
     */
    public function getPickerReferenceAttribute(): string
    {
        $ref = trim((string) ($this->account_reference ?: $this->account_number));

        return ($ref === '' || strcasecmp($ref, trim((string) $this->name)) === 0) ? '' : $ref;
    }

    /** Dropdown label for receiving/paying account pickers: "Name (ref) CCY". */
    public function getPickerLabelAttribute(): string
    {
        $label = trim((string) $this->name);
        if ($this->picker_reference !== '') {
            $label .= ' (' . $this->picker_reference . ')';
        }

        return trim($label . ' ' . ($this->currency ? $this->currency->name : ''));
    }

    protected $fillable=[
        'bank_account_id',
        'account_type_id',
        'currency_id',
        'account_number',
        'name',
        'code',
        'description',
        'hs_code',
        'is_locked',
        'status',
    ];

    /** Active accounts only — for pickers where nothing is already selected (e.g. Create forms). */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Active accounts, plus specific inactive one(s) kept visible — for Edit forms, so a bill/
     * invoice/etc already pointing at a since-deactivated account doesn't silently lose it
     * from the dropdown (and doesn't get its account_id blanked out on next save). Accepts a
     * single id or an array (e.g. one id per line item on a multi-line Edit form).
     */
    public function scopeSelectable($query, $keepIds = null)
    {
        $keepIds = array_values(array_filter(is_array($keepIds) ? $keepIds : [$keepIds]));

        return $query->where(function ($q) use ($keepIds) {
            $q->where('status', 1);
            if (!empty($keepIds)) {
                $q->orWhereIn('id', $keepIds);
            }
        });
    }
}
