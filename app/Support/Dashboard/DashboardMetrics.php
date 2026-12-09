<?php

namespace App\Support\Dashboard;

use App\Models\Bill;
use App\Models\Booking;
use App\Models\Breakdown;
use App\Models\Container;
use App\Models\Customer;
use App\Models\Dispatch;
use App\Models\Document;
use App\Models\Driver;
use App\Models\Employee;
use App\Models\Fitness;
use App\Models\Fuel;
use App\Models\Horse;
use App\Models\InspectionSchedule;
use App\Models\Inventory;
use App\Models\Invoice;
use App\Models\Leave;
use App\Models\Loan;
use App\Models\Payment;
use App\Models\PayrollRun;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Requisition;
use App\Models\Shift;
use App\Models\Ticket;
use App\Models\Trailer;
use App\Models\TransportOrder;
use App\Models\Trip;
use App\Models\Tyre;
use App\Services\Maintenance\MaintenanceReminderService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * One definition per dashboard number: the exact rows behind it.
 *
 * The dashboard counts (or sums) these rows, and every dashboard link opens
 * the list with ?dashboard=<key> so the list shows the same rows. A key may
 * carry a currency id ("revenue_mtd:2") for the money figures.
 *
 * Keep the dashboard and the lists on these definitions: never count a
 * dashboard figure with its own query again.
 */
class DashboardMetrics
{
    /** key => [label, model, route] ; the query lives in build(). */
    public const METRICS = [
        // Finance (currency-specific)
        'revenue_today'      => ['Revenue today (approved invoices dated today)', Invoice::class, 'invoices.index'],
        'revenue_mtd'        => ['Revenue month to date (approved invoices)', Invoice::class, 'invoices.index'],
        'revenue_ytd'        => ['Revenue year to date (approved invoices)', Invoice::class, 'invoices.index'],
        'receivables'        => ['Receivables (approved invoices not fully paid)', Invoice::class, 'invoices.index'],
        'invoices_overdue'   => ['Overdue invoices (not fully paid, past due date)', Invoice::class, 'invoices.index'],
        'payables'           => ['Payables (approved bills to be paid, not fully paid)', Bill::class, 'bills.index'],
        'workshop_spend_mtd' => ['Workshop spend month to date (job card bills + stores issued to horses, trailers and vehicles)', Bill::class, 'bills.index'],
        'invoices_ytd'       => ['Invoices dated this year', Invoice::class, 'invoices.index'],
        'bills_ytd'          => ['Bills to be paid dated this year', Bill::class, 'bills.index'],
        'invoices_missing_rate' => ['Approved invoices in a foreign currency with no exchange rate (counted as 0)', Invoice::class, 'invoices.index'],
        'bills_missing_rate' => ['Approved bills in a foreign currency with no exchange rate (counted as 0)', Bill::class, 'bills.index'],
        'fuel_missing_rate'  => ['Approved fuel orders in a foreign currency with no exchange rate (counted as 0)', Fuel::class, 'fuels.index'],
        'net_cash_mtd'       => ['Payments behind Net Cash this month (invoice receipts in, bill payments out)', Payment::class, 'payments.index'],

        // Trips
        'trips_planned_today'   => ['Trips planned for today (scheduled, starting today)', Trip::class, 'trips.index'],
        'trips_in_progress'     => ['Trips in progress (started, not yet offloaded)', Trip::class, 'trips.index'],
        'trips_completed_today' => ['Trips offloaded today', Trip::class, 'trips.index'],
        'trips_overdue'         => ['Overdue trips (in progress, past end date)', Trip::class, 'trips.index'],
        'trips_today'           => ['Trips starting today', Trip::class, 'trips.index'],
        'trips_mtd'             => ['Trips starting this month', Trip::class, 'trips.index'],
        'trips_km_mtd'          => ['Trips this month with opening and closing mileage', Trip::class, 'trips.index'],
        'trips_ytd'             => ['Trips starting this year', Trip::class, 'trips.index'],
        'transport_orders_pending' => ['Transport orders pending approval', TransportOrder::class, 'transport_orders.index'],
        'transport_orders_ytd'  => ['Transport orders created this year', TransportOrder::class, 'transport_orders.index'],
        'shifts_ytd'            => ['Shifts created this year', Shift::class, 'shifts.index'],

        // Fleet
        'fleet_active'       => ['Horses on a trip in progress', Horse::class, 'horses.index'],
        'fleet_idle'         => ['Horses idle (not on a trip in progress, not in the workshop)', Horse::class, 'horses.index'],
        'fleet_in_workshop'  => ['Equipment in the workshop (open approved job cards, one per unit)', Booking::class, 'bookings.index'],
        'fleet_on_breakdown' => ['Open breakdown reports', Breakdown::class, 'breakdowns.index'],
        'trailers_active'    => ['Trailers on a trip in progress', Trailer::class, 'trailers.index'],
        'horses_all'         => ['Active horses (not archived)', Horse::class, 'horses.index'],
        'trailers_all'       => ['Active trailers (not archived)', Trailer::class, 'trailers.index'],
        'reminders_expired'  => ['Expired reminders (still open)', Fitness::class, 'fitnesses.index'],
        'reminders_expiring_7d'  => ['Reminders expiring in the next 7 days', Fitness::class, 'fitnesses.index'],
        'reminders_expiring_30d' => ['Reminders expiring in the next 30 days', Fitness::class, 'fitnesses.index'],
        'documents_expired'  => ['Expired documents', Document::class, 'documents.index'],
        'fleet_documents_expiring_30d' => ['Fleet documents (horses, vehicles, trailers) expiring in the next 30 days', Document::class, 'documents.index'],
        'maintenance_overdue' => ['Maintenance overdue (planner)', InspectionSchedule::class, 'maintenance_schedules.index'],

        // Fuel
        'fuel_today'      => ['Approved fuel orders dated today', Fuel::class, 'fuels.index'],
        'fuel_mtd'        => ['Approved fuel orders this month', Fuel::class, 'fuels.index'],
        'fuel_exceptions' => ['Horse fuel orders not on a trip 3+ days after the order date (last 30 days; shift fuel excluded)', Fuel::class, 'fuels.index'],
        'fuel_orders_ytd' => ['Fuel orders dated this year', Fuel::class, 'fuels.index'],
        'diesel_stock'    => ['Diesel stations with litres and/or account balance above zero', Container::class, 'containers.index'],
        'petrol_stock'    => ['Petrol stations with litres and/or account balance above zero', Container::class, 'containers.index'],

        // Workshop
        'open_job_cards'    => ['Open approved job cards', Booking::class, 'bookings.index'],
        'overdue_repairs'   => ['Open job cards past their estimated out date', Booking::class, 'bookings.index'],
        'completed_job_cards_mtd' => ['Job cards closed this month', Booking::class, 'bookings.index'],
        'bookings_ytd'      => ['Approved bookings created this year', Booking::class, 'bookings.index'],
        'breakdowns_mtd'    => ['Breakdown reports dated this month', Breakdown::class, 'breakdowns.index'],
        'tickets_ytd'       => ['Job cards (tickets) created this year', Ticket::class, 'tickets.index'],

        // Inventory
        'inventory_stock'   => ['Stock items (in use, not disposed)', Inventory::class, 'inventories.index'],
        'low_stock'         => ['Inventory products at or below minimum stock', Product::class, 'inventory_products.index'],
        'tyres_in_store'    => ['Tyres in store (stock on hand, not retreads)', Tyre::class, 'tyres.index'],
        'tyres_fitted'      => ['Tyres fitted (currently assigned to a horse, trailer or vehicle)', Tyre::class, 'tyres.index'],
        'pending_pos'       => ['Inventory purchase orders pending approval', Purchase::class, 'inventory_purchases.index'],
        'purchases_ytd'     => ['Inventory purchase orders dated this year', Purchase::class, 'inventory_purchases.index'],
        'dispatches_ytd'    => ['Inventory dispatches dated this year', Dispatch::class, 'inventory_dispatches.index'],
        'pending_requisitions' => ['Requisitions pending approval', Requisition::class, 'requisitions.index'],

        // HR
        'admin_employees'   => ['Active staff (not archived, not drivers)', Employee::class, 'employees.index'],
        'active_drivers'    => ['Active drivers', Driver::class, 'drivers.index'],
        'drivers_all'       => ['Drivers (not archived)', Driver::class, 'drivers.index'],
        'on_leave_today'    => ['Staff on approved leave today (one row per person)', Leave::class, 'leaves.manage'],
        'pending_leave'     => ['Leave applications pending', Leave::class, 'leaves.manage'],
        'leaves_ytd'        => ['Leave applications created this year', Leave::class, 'leaves.manage'],
        'payroll_cost_mtd'  => ['Payroll runs for this month (approved, locked or posted)', PayrollRun::class, 'payroll-runs.index'],
        'outstanding_loans' => ['Outstanding loans (approved, unpaid)', Loan::class, 'loans.index'],

        // Customers
        'customers_active'  => ['Active customers', Customer::class, 'customers.index'],

        // Pending approvals
        'pending_trips'        => ['Trips pending approval', Trip::class, 'trips.index'],
        'pending_invoices'     => ['Invoices pending approval', Invoice::class, 'invoices.index'],
        'pending_bills'        => ['Bills pending approval', Bill::class, 'bills.index'],
        'pending_fuel'         => ['Fuel orders pending approval', Fuel::class, 'fuels.index'],
        'pending_requisitions_auth' => ['Requisitions pending approval', Requisition::class, 'requisitions.index'],
        'pending_purchases_tyre'  => ['Tyre purchase orders pending approval', Purchase::class, 'tyre_purchases.index'],
        'pending_purchases_asset' => ['Asset purchase orders pending approval', Purchase::class, 'purchases.index'],
        'pending_bookings'     => ['Bookings pending approval', Booking::class, 'bookings.index'],
        'pending_leave_auth'   => ['Leave applications pending', Leave::class, 'leaves.manage'],
    ];

    /** Metrics whose rows depend on a currency (the key carries ":<currency id>"). */
    public const CURRENCY_METRICS = [
        'revenue_today', 'revenue_mtd', 'revenue_ytd', 'receivables', 'invoices_overdue',
        'payables', 'workshop_spend_mtd', 'net_cash_mtd', 'payroll_cost_mtd', 'outstanding_loans',
    ];

    /** Trip statuses that mean the trip is under way (started, not yet offloaded). */
    public static function movingStatuses(): array
    {
        return Trip::CURRENTLY_MOVING_STATUSES;
    }

    /** ["revenue_mtd", 2] from "revenue_mtd:2"; [null, null] when the key is unknown. */
    public static function parse(?string $key): array
    {
        if (blank($key)) {
            return [null, null];
        }

        [$name, $param] = array_pad(explode(':', (string) $key, 2), 2, null);

        if (!isset(self::METRICS[$name])) {
            return [null, null];
        }

        $currency = in_array($name, self::CURRENCY_METRICS, true) && is_numeric($param) ? (int) $param : null;

        return [$name, $currency];
    }

    public static function has(?string $key): bool
    {
        return self::parse($key)[0] !== null;
    }

    public static function model(?string $key): ?string
    {
        [$name] = self::parse($key);

        return $name ? self::METRICS[$name][1] : null;
    }

    public static function label(?string $key): string
    {
        [$name] = self::parse($key);

        return $name ? self::METRICS[$name][0] : '';
    }

    /** List URL that opens the rows behind the metric. */
    public static function url(string $name, ?int $currencyId = null, array $extra = []): string
    {
        $key = in_array($name, self::CURRENCY_METRICS, true) && $currencyId ? "{$name}:{$currencyId}" : $name;

        return route(self::METRICS[$name][2], array_merge($extra, ['dashboard' => $key]));
    }

    public static function count(string $name, ?int $currencyId = null): int
    {
        return self::query($name, $currencyId)->count();
    }

    /** The metric's rows as an Eloquent query (null when the key is unknown). */
    public static function query(string $key, ?int $currencyId = null): ?Builder
    {
        [$name, $keyCurrency] = self::parse($key);

        if (!$name) {
            return null;
        }

        return self::build($name, $currencyId ?? $keyCurrency);
    }

    /** Sub-select of the metric's primary keys, for whereIn() on a list query. */
    public static function idQuery(string $key): ?Builder
    {
        $query = self::query($key);

        return $query?->select($query->getModel()->getQualifiedKeyName());
    }

    protected static function build(string $name, ?int $cur): Builder
    {
        $now = Carbon::now();
        $today = $now->toDateString();
        $monthStart = $now->copy()->startOfMonth()->toDateString();
        $monthEnd = $now->copy()->endOfMonth()->toDateString();
        $yearStart = $now->copy()->startOfYear()->toDateString();
        $year = $now->year;
        $moving = self::movingStatuses();

        $pending = fn (Builder $q, string $column = 'authorization') => $q->where(fn ($w) => $w
            ->where($column, 'pending')->orWhereNull($column)->orWhere($column, ''));

        return match ($name) {
            // ── Finance ─────────────────────────────────────────────────
            'revenue_today' => Invoice::query()->where('authorization', 'approved')
                ->when($cur, fn ($q) => $q->where('currency_id', $cur))->whereDate('date', $today),
            'revenue_mtd' => Invoice::query()->where('authorization', 'approved')
                ->when($cur, fn ($q) => $q->where('currency_id', $cur))->whereBetween('date', [$monthStart, $today]),
            'revenue_ytd' => Invoice::query()->where('authorization', 'approved')
                ->when($cur, fn ($q) => $q->where('currency_id', $cur))->whereBetween('date', [$yearStart, $today]),
            'receivables' => Invoice::query()->where('authorization', 'approved')
                ->when($cur, fn ($q) => $q->where('currency_id', $cur))->where('status', '!=', 'Paid'),
            'invoices_overdue' => Invoice::query()->where('authorization', 'approved')
                ->when($cur, fn ($q) => $q->where('currency_id', $cur))->where('status', '!=', 'Paid')
                ->whereNotNull('expiry')->where('expiry', '<', $today),
            'payables' => Bill::query()->where('authorization', 'approved')->where('to_be_paid', true)
                ->when($cur, fn ($q) => $q->where('currency_id', $cur))->where('status', '!=', 'Paid'),
            'invoices_ytd' => Invoice::query()->whereYear('date', $year),
            'bills_ytd' => Bill::query()->where('to_be_paid', true)->whereYear('bill_date', $year),
            // Job card bills + stores issued straight to a horse/trailer/vehicle without a job card (dispatch bills)
            'workshop_spend_mtd' => Bill::query()->where(fn ($q) => $q->whereNotNull('ticket_id')
                    ->orWhere(fn ($d) => $d->whereNotNull('dispatch_id')->where(fn ($u) => $u->whereNotNull('horse_id')->orWhereNotNull('trailer_id')->orWhereNotNull('vehicle_id'))))
                ->when($cur, fn ($q) => $q->where('currency_id', $cur))->whereBetween('bill_date', [$monthStart, $monthEnd]),
            'invoices_missing_rate' => self::missingRate(Invoice::query()),
            'bills_missing_rate' => self::missingRate(Bill::query()),
            'fuel_missing_rate' => self::missingRate(Fuel::query()),
            'net_cash_mtd' => Payment::query()->where(fn ($q) => $q
                ->whereIn('payments.id', self::cashInMtd($cur)->whereNotNull('invoice_payments.payment_id')->select('invoice_payments.payment_id'))
                ->orWhereIn('payments.id', self::cashOutMtd($cur)->whereNotNull('bill_payments.payment_id')->select('bill_payments.payment_id'))),

            // ── Trips ───────────────────────────────────────────────────
            'trips_planned_today' => Trip::query()->whereDate('start_date', $today)
                ->where(fn ($q) => $q->where('trip_status', 'Scheduled')->orWhereNull('trip_status')->orWhere('trip_status', '')),
            'trips_in_progress' => Trip::query()->whereIn('trip_status', $moving),
            'trips_completed_today' => Trip::query()->where('trip_status', 'Offloaded')->whereDate('end_date', $today),
            'trips_overdue' => Trip::query()->whereIn('trip_status', $moving)
                ->whereNotNull('end_date')->whereDate('end_date', '<', $today),
            'trips_today' => Trip::query()->whereDate('start_date', $today),
            'trips_mtd' => Trip::query()->whereBetween(DB::raw('DATE(start_date)'), [$monthStart, $monthEnd]),
            'trips_km_mtd' => Trip::query()->whereBetween(DB::raw('DATE(start_date)'), [$monthStart, $monthEnd])
                ->whereNotNull('starting_mileage')->where('starting_mileage', '!=', '')
                ->whereNotNull('ending_mileage')->where('ending_mileage', '!=', ''),
            'trips_ytd' => Trip::query()->whereYear('start_date', $year),
            'transport_orders_pending' => $pending(TransportOrder::query()),
            'transport_orders_ytd' => TransportOrder::query()->whereYear('created_at', $year),
            'shifts_ytd' => Shift::query()->whereYear('created_at', $year),

            // ── Fleet ───────────────────────────────────────────────────
            'fleet_active' => Horse::query()->where('archive', false)
                ->whereIn('id', Trip::query()->select('horse_id')->whereIn('trip_status', $moving)->whereNotNull('horse_id')),
            'fleet_idle' => Horse::query()->where('archive', false)
                ->whereNotIn('id', Trip::query()->select('horse_id')->whereIn('trip_status', $moving)->whereNotNull('horse_id'))
                ->whereNotIn('id', self::openBookings()->select('horse_id')->whereNotNull('horse_id')),
            'fleet_in_workshop' => Booking::query()->whereIn('id', self::latestOpenBookingPerUnit()),
            'fleet_on_breakdown' => Breakdown::query()->where('category', 'Breakdown')->outstanding(),
            'trailers_active' => Trailer::query()->where('archive', false)
                ->whereIn('id', DB::table('trailer_trip')->join('trips', 'trips.id', '=', 'trailer_trip.trip_id')
                    ->whereNull('trips.deleted_at')->whereNull('trailer_trip.deleted_at')
                    ->whereIn('trips.trip_status', $moving)->select('trailer_trip.trailer_id')),
            'horses_all' => Horse::query()->where('archive', false),
            'trailers_all' => Trailer::query()->where('archive', false),
            'reminders_expired' => Fitness::query()->visibleTo()->where('closed', 0)->where('status', true)->whereDate('expires_at', '<', $today),
            'reminders_expiring_7d' => Fitness::query()->visibleTo()->where('closed', 0)->where('status', true)
                ->whereBetween(DB::raw('DATE(expires_at)'), [$today, $now->copy()->addDays(7)->toDateString()]),
            'reminders_expiring_30d' => Fitness::query()->visibleTo()->where('closed', 0)->where('status', true)
                ->whereBetween(DB::raw('DATE(expires_at)'), [$today, $now->copy()->addDays(30)->toDateString()]),
            // Same rows as Documents > All > expired (renewed versions excluded, list visibility)
            'documents_expired' => Document::query()->listVisibleTo()->whereNull('renewed_by_id')
                ->whereNotNull('expires_at')->where('expires_at', '<', $now),
            // Docs Expiring 30d tile: fleet documents still valid but expiring within 30 days
            // (renewed versions excluded, same list visibility as the expired figure).
            'fleet_documents_expiring_30d' => Document::query()->listVisibleTo()->whereNull('renewed_by_id')
                ->where(fn ($q) => self::whereAnyFleetUnit($q))
                ->whereNotNull('expires_at')
                ->whereBetween('expires_at', [$now, $now->copy()->addDays(30)->endOfDay()]),
            'maintenance_overdue' => InspectionSchedule::query()->whereIn('id', self::overdueMaintenanceIds()),

            // ── Fuel ────────────────────────────────────────────────────
            'fuel_today' => Fuel::query()->where('authorization', 'approved')->whereDate('date', $today),
            'fuel_mtd' => Fuel::query()->where('authorization', 'approved')->whereBetween(DB::raw('DATE(date)'), [$monthStart, $monthEnd]),
            // Horse fuel still not on a trip 3+ days after the order (rolling 30 days). Vehicle/Asset/Other
            // and shift fuel never have trips; the grace leaves time to capture the trip after fueling.
            'fuel_exceptions' => Fuel::query()->where('authorization', 'approved')->whereNull('trip_id')
                ->where('type', 'Horse')->whereNull('shift_id')
                ->whereBetween(DB::raw('DATE(date)'), [$now->copy()->subDays(33)->toDateString(), $now->copy()->subDays(3)->toDateString()]),
            'fuel_orders_ytd' => Fuel::query()->whereYear('date', $year),
            // Stations still holding something: litres and/or money on account (both stored as text)
            'diesel_stock' => Container::query()->where('fuel_type', 'Diesel')
                ->where(fn ($q) => $q->whereRaw('COALESCE(balance + 0, 0) > 0')->orWhereRaw('COALESCE(account_balance + 0, 0) > 0')),
            'petrol_stock' => Container::query()->where('fuel_type', 'Petrol')
                ->where(fn ($q) => $q->whereRaw('COALESCE(balance + 0, 0) > 0')->orWhereRaw('COALESCE(account_balance + 0, 0) > 0')),

            // ── Workshop ────────────────────────────────────────────────
            'open_job_cards' => self::openBookings(),
            'overdue_repairs' => self::openBookings()->whereNotNull('estimated_out_date')->where('estimated_out_date', '!=', '')
                ->whereDate('estimated_out_date', '<', $today),
            'completed_job_cards_mtd' => Booking::query()->where('authorization', 'approved')->where('status', 0)
                ->whereBetween(DB::raw('DATE(out_date)'), [$monthStart, $monthEnd]),
            'bookings_ytd' => Booking::query()->where('authorization', 'approved')->whereYear('created_at', $year),
            'breakdowns_mtd' => Breakdown::query()->where('category', 'Breakdown')->whereBetween(DB::raw('DATE(date)'), [$monthStart, $monthEnd]),
            'tickets_ytd' => Ticket::query()->whereYear('created_at', $year),

            // ── Inventory ───────────────────────────────────────────────
            'inventory_stock' => Inventory::query()->where('disposed', 0)->where('status', 1),
            // Same rules as the Tyres list location filter
            'tyres_in_store' => Tyre::query()->listFilter(['location' => 'in_store']),
            'tyres_fitted' => Tyre::query()->listFilter(['location' => 'fitted']),
            'low_stock' => Product::query()->where('department', 'inventory')->where('archive', 0)->where('status', 1)->whereIn('id', DB::table('products')
                ->leftJoin('inventories', fn ($j) => $j->on('products.id', '=', 'inventories.product_id')
                    ->whereNull('inventories.deleted_at')->where('inventories.disposed', 0)->where('inventories.status', 1))
                ->whereNull('products.deleted_at')
                ->groupBy('products.id', 'products.min')
                ->havingRaw('COALESCE(SUM(COALESCE(inventories.qty + 0, 0)), 0) > 0')
                ->havingRaw('COALESCE(SUM(COALESCE(inventories.qty + 0, 0)), 0) <= COALESCE(products.min + 0, 0)')
                ->select('products.id')),
            'pending_pos' => $pending(Purchase::query()->where('department', 'inventory')),
            'purchases_ytd' => Purchase::query()->where('department', 'inventory')->whereYear('date', $year),
            'dispatches_ytd' => Dispatch::query()->where('department', 'inventory')->whereYear('date', $year),
            'pending_requisitions', 'pending_requisitions_auth' => $pending(Requisition::query()->visibleTo()),

            // ── HR ──────────────────────────────────────────────────────

            'admin_employees' => Employee::query()->where('archive', false)->doesntHave('driver'),
            'active_drivers' => Driver::query()->where('archive', false)->where('status', 1),
            'drivers_all' => Driver::query()->where('archive', false),
            'on_leave_today' => Leave::query()->visibleTo()->whereIn('id', Leave::query()
                ->where('status', 'approved')->whereDate('from', '<=', $today)->whereDate('to', '>=', $today)
                ->groupBy('employee_id')->selectRaw('MAX(id)')),
            'pending_leave', 'pending_leave_auth' => Leave::query()->visibleTo()->where('status', 'pending'),
            'leaves_ytd' => Leave::query()->visibleTo()->whereYear('created_at', $year),
            // Runs whose pay period falls in this month; the run's own status is what
            // approval sets (the old payrolls.authorization flag is never updated).
            'payroll_cost_mtd' => PayrollRun::query()
                ->where('company_id', Auth::user()?->employee?->company?->id)
                ->whereIn('status', ['approved', 'locked', 'posted'])
                ->when($cur, fn ($q) => $q->where('currency_id', $cur))
                ->whereDate('period_start', '<=', $monthEnd)->whereDate('period_end', '>=', $monthStart),
            'outstanding_loans' => Loan::query()->visibleTo()->where('authorization', 'approved')->where('status', 'Unpaid')
                ->when($cur, fn ($q) => $q->where('currency_id', $cur)),

            'customers_active' => Customer::query()->where('archive', 0)->where('status', true),

            // ── Pending approvals ───────────────────────────────────────
            'pending_trips' => $pending(Trip::query()),
            'pending_invoices' => Invoice::query()->where('authorization', 'pending'),
            'pending_bills' => Bill::query()->where('authorization', 'pending'),
            'pending_fuel' => Fuel::query()->where('authorization', 'pending'),
            'pending_purchases_tyre' => $pending(Purchase::query()->where('department', 'tyre')),
            'pending_purchases_asset' => $pending(Purchase::query()->where('department', 'asset')),
            'pending_bookings' => Booking::query()->where('authorization', 'pending'),
        };
    }

    /**
     * Invoice receipts this month that count as cash in (customer-supplied fuel
     * and debtors journal credits settle invoices but are not cash).
     */
    public static function cashInMtd(?int $cur): \Illuminate\Database\Query\Builder
    {
        $now = Carbon::now();

        return DB::table('invoice_payments')
            ->join('invoices', 'invoice_payments.invoice_id', '=', 'invoices.id')
            ->when($cur, fn ($q) => $q->where('invoices.currency_id', $cur))
            ->whereBetween('invoice_payments.created_at', [$now->copy()->startOfMonth()->startOfDay(), $now->copy()->endOfMonth()->endOfDay()])
            ->whereNull('invoice_payments.deleted_at')
            ->where(fn ($q) => $q->whereNull('invoice_payments.source')->orWhereNotIn('invoice_payments.source', ['customer_fuel', 'debtor_journal']));
    }

    /**
     * Bill payments this month that count as cash out (suppliers journal debits
     * and customer-funded bills are not cash paid).
     */
    public static function cashOutMtd(?int $cur): \Illuminate\Database\Query\Builder
    {
        $now = Carbon::now();

        return DB::table('bill_payments')
            ->join('bills', 'bill_payments.bill_id', '=', 'bills.id')
            ->when($cur, fn ($q) => $q->where('bills.currency_id', $cur))
            ->whereBetween('bill_payments.created_at', [$now->copy()->startOfMonth()->startOfDay(), $now->copy()->endOfMonth()->endOfDay()])
            ->whereNull('bill_payments.deleted_at')
            ->where(fn ($q) => $q->whereNull('bill_payments.source')->orWhereNotIn('bill_payments.source', ['supplier_journal', 'customer_fuel']));
    }

    /**
     * SQL for $amount in the reporting (base) currency. The dashboard is in the
     * base currency and counts every document whatever its currency:
     * base-currency rows as they are, foreign rows x their own exchange rate
     * (rates are base per 1 foreign unit, e.g. ZAR 18,744 x 0.058 = USD 1,087).
     *
     * $rateSql defaults to "<table>.exchange_rate". A foreign row without a
     * rate counts as 0 and is reported by missingRateCount(). Tables with no
     * rate column of their own (loans, payroll runs) pass predefinedRateSql().
     */
    public static function base(string $amount, string $table, ?string $rateSql = null): string
    {
        $base = (int) \App\Support\BaseCurrencyRate::baseId();
        $rateSql ??= "{$table}.exchange_rate";

        return "CASE WHEN {$table}.currency_id IS NULL OR {$table}.currency_id = {$base} THEN COALESCE({$amount}+0,0)"
            . " ELSE COALESCE({$amount}+0,0) * COALESCE(NULLIF({$rateSql}+0,0),0) END";
    }

    /** The latest active rate from Settings > Exchange Rates for $table's currency (for tables without a rate column). */
    public static function predefinedRateSql(string $table): string
    {
        return "(SELECT er.exchange_rate FROM exchange_rates er WHERE er.currency_id = {$table}.currency_id"
            . " AND er.deleted_at IS NULL AND er.status = 1 ORDER BY er.id DESC LIMIT 1)";
    }

    /** Approved rows in a foreign currency with no exchange rate: the dashboard counts them as 0. */
    protected static function missingRate(Builder $query): Builder
    {
        $base = (int) \App\Support\BaseCurrencyRate::baseId();

        return $query->where('authorization', 'approved')
            ->whereNotNull('currency_id')->where('currency_id', '!=', $base)
            ->where(fn ($w) => $w->whereNull('exchange_rate')->orWhere('exchange_rate', '')->orWhereRaw('exchange_rate+0 <= 0'));
    }

    /** Approved job cards still open (status 1 = Open on the Bookings list). */
    public static function openBookings(): Builder
    {
        return Booking::query()->where('authorization', 'approved')->where('status', 1);
    }

    /**
     * Documents linked to a horse, vehicle or trailer. Only columns this
     * database actually has are used: some client instances have drifted
     * from the migrations (e.g. documents.vehicle_id missing).
     */
    protected static function whereAnyFleetUnit($query)
    {
        static $columns = null;
        $columns ??= array_values(array_filter(
            ['horse_id', 'vehicle_id', 'trailer_id'],
            fn ($c) => \Illuminate\Support\Facades\Schema::hasColumn('documents', $c)
        ));

        if (! $columns) {
            return $query->whereRaw('1 = 0');
        }
        foreach ($columns as $c) {
            $query->orWhereNotNull($c);
        }

        return $query;
    }

    /**
     * Latest open job card per unit, so "Equipment in workshop" lists each
     * horse / vehicle / trailer / asset once.
     */
    protected static function latestOpenBookingPerUnit()
    {
        return self::openBookings()
            ->where(fn ($q) => $q->whereNotNull('horse_id')->orWhereNotNull('vehicle_id')
                ->orWhereNotNull('trailer_id')->orWhereNotNull('asset_id'))
            ->groupBy(DB::raw("CASE WHEN horse_id IS NOT NULL THEN CONCAT('h', horse_id) WHEN vehicle_id IS NOT NULL THEN CONCAT('v', vehicle_id) WHEN trailer_id IS NOT NULL THEN CONCAT('t', trailer_id) ELSE CONCAT('a', asset_id) END"))
            ->selectRaw('MAX(bookings.id)');
    }

    /** Overdue planner schedules (worked out live, as the Maintenance Due bell does). */
    protected static function overdueMaintenanceIds(): array
    {
        return app(MaintenanceReminderService::class)->collectCached()
            ->where('status', 'overdue')->pluck('id')->all() ?: [0];
    }
}
