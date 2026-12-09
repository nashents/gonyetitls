<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Requisition extends Model implements Auditable
{
    use Concerns\GuardsOperationalAssets;
    use \OwenIt\Auditing\Auditable;
    use HasFactory, SoftDeletes;

    public function purchase(){
        return $this->belongsTo('App\Models\Purchase');
    }
    // POs raised from this requisition (Purchases form sets purchases.requisition_id)
    public function purchase_orders(){
        return $this->hasMany('App\Models\Purchase');
    }

    /**
     * A PO is "attached" either way round: picked on the requisition
     * (requisitions.purchase_id) or the PO created against it (purchases.requisition_id).
     */
    public function scopeWithPurchaseOrder($query)
    {
        return $query->where(fn ($q) => $q->whereHas('purchase')->orWhereHas('purchase_orders'));
    }

    public function scopeWithoutPurchaseOrder($query)
    {
        return $query->whereDoesntHave('purchase')->whereDoesntHave('purchase_orders');
    }

    public function hasPurchaseOrder(): bool
    {
        return $this->purchase !== null || $this->purchase_orders->isNotEmpty();
    }

    /**
     * Requisitions > Index list — shared by the screen and RequisitionExport so
     * downloads always match what's on screen.
     *
     * $filters: date_column, from, to, search, type (po_requisition|payment_requisition),
     * po_status (attached|awaiting).
     */
    /**
     * Deleted Requisitions visibility: Super Admin and Finance users see all; department heads
     * see their headed departments' requisitions; everyone sees their own
     * (created by them, or raised for them as the requesting employee).
     */
    public function scopeDeletedVisibleTo($query, User $user)
    {
        if ($user->isSuperAdmin()) {
            return $query;
        }

        // Finance users (any role) see every deleted requisition, like Manage Requisitions
        $user->loadMissing('employee.departments');
        if (($user->employee?->departments ?? collect())->contains('name', 'Finance')) {
            return $query;
        }

        $employeeId = $user->employee?->id;
        $headedDepartmentIds = $employeeId
            ? DepartmentHead::where('employee_id', $employeeId)->pluck('department_id')->all()
            : [];

        return $query->where(function ($q) use ($user, $employeeId, $headedDepartmentIds) {
            $q->where('user_id', $user->id);
            if ($employeeId) {
                $q->orWhere('employee_id', $employeeId);
            }
            if ($headedDepartmentIds) {
                // Dept heads: their departments' purchase requisitions only
                $q->orWhere(fn ($d) => $d->whereIn('department_id', $headedDepartmentIds)
                    ->where('type', 'po_requisition'));
            }
        });
    }

    /**
     * Who may open Manage Requisitions (everyone else gets My Requisitions).
     * Same rule as the menu's $reqManageVis in MenuRegistrySeeder: department
     * head, any Finance department user (whatever their role), or Super Admin.
     */
    public static function canManageList(?User $user): bool
    {
        if (! $user) {
            return false;
        }
        $ctx = \App\Support\MenuContext::build($user);

        return ! empty($ctx['hasDeptHead'])
            || ! empty($ctx['inFinance'])
            || ! empty($ctx['isSuperAdmin']);
    }

    /**
     * Who may open Pending / Approved / Rejected Requisitions: department
     * heads (rows limited to their departments), Admins in Finance and Super
     * Admins. Same rule as $reqAuthVis in MenuRegistrySeeder.
     */
    public static function canViewAuthorizationLists(?User $user): bool
    {
        if (! $user) {
            return false;
        }
        $ctx = \App\Support\MenuContext::build($user);

        return ! empty($ctx['hasDeptHead'])
            || (! empty($ctx['isAdmin']) && ! empty($ctx['inFinance']))
            || ! empty($ctx['isSuperAdmin']);
    }

    /**
     * Who may approve / reject this requisition. Payment requisitions are
     * Finance (any role) and Super Admin only; heads of department authorize
     * purchase (PO) requisitions. Untyped legacy rows count as payment.
     */
    public function canBeAuthorizedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        $user->loadMissing(['employee.departments', 'roles']);
        $isFinanceOrSuper = ($user->employee?->departments ?? collect())->contains('name', 'Finance')
            || $user->roles->contains('name', 'Super Admin');

        if ($this->type !== 'po_requisition') {
            return $isFinanceOrSuper;
        }

        return $isFinanceOrSuper || self::canViewAuthorizationLists($user);
    }

    /** Finance and Super Admin see every requisition; others only their departments' purchase requisitions. */
    public function scopeVisibleTo($query, ?User $user = null)
    {
        $user = $user ?? auth()->user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        $user->loadMissing(['employee.departments', 'roles']);
        $departments = $user->employee?->departments ?? collect();

        if ($departments->contains('name', 'Finance') || $user->roles->contains('name', 'Super Admin')) {
            return $query;
        }

        // Everyone else (heads of department included): purchase (PO)
        // requisitions in their departments only; payment requisitions are Finance's.
        return $query->whereIn('department_id', $departments->pluck('id')->all())
            ->where('type', 'po_requisition');
    }

    public function scopeListFilter($query, User $user, array $filters)
    {
        // created_at (Created At) or date (the requisition's own Y-m-d date)
        $dateColumn = in_array($filters['date_column'] ?? null, ['created_at', 'date'], true)
            ? $filters['date_column'] : 'created_at';
        $from       = $filters['from'] ?? null;
        $to         = $filters['to'] ?? null;
        $search     = trim((string) ($filters['search'] ?? ''));
        $type       = $filters['type'] ?? '';
        $poStatus   = $filters['po_status'] ?? '';

        $user->loadMissing(['employee.departments', 'roles']);
        $departments = $user->employee?->departments ?? collect();

        if (! empty($filters['mine'])) {
            // My Requisitions: only the ones this user raised or is the requesting employee on
            $employeeId = $user->employee?->id;
            $query->where(function ($q) use ($user, $employeeId) {
                $q->where('user_id', $user->id);
                if ($employeeId) {
                    $q->orWhere('employee_id', $employeeId);
                }
            });
        } else {
            $query->visibleTo($user);
        }

        if ($type === 'po_requisition') {
            $query->where('type', 'po_requisition');
        } elseif ($type === 'payment_requisition') {
            // Untyped (legacy) rows display as payment requisitions
            $query->where(fn ($q) => $q->where('type', 'payment_requisition')->orWhereNull('type'));
        }

        // PO progress only applies to PO requisitions
        if ($poStatus === 'attached') {
            $query->where('type', 'po_requisition')->withPurchaseOrder();
        } elseif ($poStatus === 'awaiting') {
            $query->where('type', 'po_requisition')->withoutPurchaseOrder();
        }

        // Auth Status filter (pending / approved / rejected)
        \App\Http\Livewire\Concerns\FiltersAuthStatus::filterByAuthStatus($query, $filters['auth_status'] ?? null, 'requisitions.authorization');

        // Date range OR default current month/year — skipped while searching or
        // checking PO progress so older matches / outstanding POs aren't hidden.
        // whereDate so the To day is included in full for created_at
        if (filled($from) && filled($to)) {
            $query->whereDate($dateColumn, '>=', $from)->whereDate($dateColumn, '<=', $to);
        } elseif (filled($from)) {
            $query->whereDate($dateColumn, '>=', $from);
        } elseif (filled($to)) {
            $query->whereDate($dateColumn, '<=', $to);
        } elseif ($search === '' && ! filled($poStatus) && empty($filters['all_dates'])) {
            $query->whereMonth($dateColumn, now()->month)
                ->whereYear($dateColumn, now()->year);
        }

        if ($search !== '') {
            $like = "%{$search}%";

            $query->where(function ($q) use ($like) {
                $q->where('requisition_number', 'like', $like)
                    ->orWhere('subject', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('status', 'like', $like)
                    ->orWhere('date', 'like', $like)
                    ->orWhere('total', 'like', $like)
                    ->orWhereHas('requisition_items.expense', fn ($qq) => $qq->where('name', 'like', $like))
                    ->orWhereHas('trip', function ($qq) use ($like) {
                        $qq->where('trip_number', 'like', $like)
                            ->orWhereHas('horse', fn ($hhh) => $hhh->where('registration_number', 'like', $like));
                    })
                    ->orWhereHas('employee', fn ($qq) => $qq->where(DB::raw("concat(name, ' ', surname)"), 'like', $like))
                    ->orWhereHas('currency', fn ($qq) => $qq->where('name', 'like', $like));
            });
        }

        return $query->orderBy($dateColumn, 'desc')->orderBy('id', 'desc');
    }
    public function user(){
        return $this->belongsTo('App\Models\User');
    }
    public function trip(){
        return $this->belongsTo('App\Models\Trip');
    }
    public function booking(){
        return $this->belongsTo('App\Models\Booking');
    }
    public function currency(){
        return $this->belongsTo('App\Models\Currency');
    }
    public function bill(){
        return $this->hasOne('App\Models\Bill');
    }
    public function requisition_items(){
        return $this->hasMany('App\Models\RequisitionItem');
    }
    public function payments(){
        return $this->hasMany('App\Models\Payment');
    }
    public function department(){
        return $this->belongsTo('App\Models\Department');
    }
    public function employee(){
        return $this->belongsTo('App\Models\Employee');
    }
    public function expense(){
        return $this->belongsTo('App\Models\Expense');
    }
    public function account(){
        return $this->belongsTo('App\Models\Account');
    }
    public function asset(){
        return $this->belongsTo('App\Models\Asset');
    }
    public function driver(){
        return $this->belongsTo('App\Models\Driver');
    }
    public function horse(){
        return $this->belongsTo('App\Models\Horse');
    }
    public function trailer(){
        return $this->belongsTo('App\Models\Trailer');
    }
    public function transporter(){
        return $this->belongsTo('App\Models\Transporter');
    }
    public function vehicle(){
        return $this->belongsTo('App\Models\Vehicle');
    }
    public function attached_employee(){
        return $this->belongsTo('App\Models\Employee', 'attached_employee_id');
    }
}
