<?php

namespace App\Http\Livewire\Dashboard;
use App\Models\Agent;
use App\Models\Allocation;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Bill;
use App\Models\BillExpense;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\Breakdown;
use App\Models\Checklist;
use App\Models\Container;
use App\Models\ContainerChargeExposure;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\DeliveryNote;
use App\Models\Department;
use App\Models\DepartmentHead;
use App\Models\Destination;
use App\Models\Dispatch;
use App\Models\Document;
use App\Models\Driver;
use App\Models\Employee;
use App\Models\Fitness;
use App\Models\Fuel;
use App\Models\Horse;
use App\Models\Inspection;
use App\Models\Inventory;
use App\Models\Invoice;
use App\Models\Leave;
use App\Models\Loan;
use App\Models\PayrollSalary;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Recovery;
use App\Models\Requisition;
use App\Models\Service;
use App\Models\Shift;
use App\Models\Shipment;
use App\Models\Ticket;
use App\Models\Trailer;
use App\Models\Transporter;
use App\Models\TransportOrder;
use App\Models\Trip;
use App\Models\Tyre;
use App\Models\Vehicle;
use App\Models\Vendor;
use App\Support\Dashboard\DashboardMetrics;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{

   
    private const MONTH_ABBR = [
        1 => 'jan', 2 => 'feb', 3 => 'mar', 4 => 'apr', 5 => 'may', 6 => 'jun',
        7 => 'jul', 8 => 'aug', 9 => 'sep', 10 => 'oct', 11 => 'nov', 12 => 'dec',
    ];

    private const REVENUE_YEARS = [2021, 2022, 2023, 2024, 2025, 2026];

    // ── Context ─────────────────────────────────────────────────────────────
    public $user, $employee, $driver, $company, $company_currency;
    public $selectedCurrency, $currency_name, $currencies;
    public $last_refreshed_at;
    public $year;
    public $chartData;
    public $chartVolumeData;

    // ── Freight Forwarding ─────────────────────────────────────────────────
    public $freight_total_shipments, $freight_arriving, $freight_at_port, $freight_out_of_port;

    // ── Legacy monthly series (kept for existing Highcharts) ─────────────
    public $jan_litreage_loss, $feb_litreage_loss, $mar_litreage_loss, $apr_litreage_loss, $may_litreage_loss, $jun_litreage_loss, $jul_litreage_loss, $aug_litreage_loss, $sep_litreage_loss, $oct_litreage_loss, $nov_litreage_loss, $dec_litreage_loss;
    public $jan_weight_loss, $feb_weight_loss, $mar_weight_loss, $apr_weight_loss, $may_weight_loss, $jun_weight_loss, $jul_weight_loss, $aug_weight_loss, $sep_weight_loss, $oct_weight_loss, $nov_weight_loss, $dec_weight_loss;
    public $jan_distance, $feb_distance, $mar_distance, $apr_distance, $may_distance, $jun_distance, $jul_distance, $aug_distance, $sep_distance, $oct_distance, $nov_distance, $dec_distance;
    public $jan_trips, $feb_trips, $mar_trips, $apr_trips, $may_trips, $jun_trips, $jul_trips, $aug_trips, $sep_trips, $oct_trips, $nov_trips, $dec_trips;
    public $jan_sales, $feb_sales, $mar_sales, $apr_sales, $may_sales, $jun_sales, $jul_sales, $aug_sales, $sep_sales, $oct_sales, $nov_sales, $dec_sales;
    public $jan_litreage, $feb_litreage, $mar_litreage, $apr_litreage, $may_litreage, $jun_litreage, $jul_litreage, $aug_litreage, $sep_litreage, $oct_litreage, $nov_litreage, $dec_litreage;
    public $jan_weight, $feb_weight, $mar_weight, $apr_weight, $may_weight, $jun_weight, $jul_weight, $aug_weight, $sep_weight, $oct_weight, $nov_weight, $dec_weight;
    public $jan_open_bookings, $feb_open_bookings, $mar_open_bookings, $apr_open_bookings, $may_open_bookings, $jun_open_bookings, $jul_open_bookings, $aug_open_bookings, $sep_open_bookings, $oct_open_bookings, $nov_open_bookings, $dec_open_bookings;
    public $jan_closed_bookings, $feb_closed_bookings, $mar_closed_bookings, $apr_closed_bookings, $may_closed_bookings, $jun_closed_bookings, $jul_closed_bookings, $aug_closed_bookings, $sep_closed_bookings, $oct_closed_bookings, $nov_closed_bookings, $dec_closed_bookings;
    public $jan_initial_fuel, $feb_initial_fuel, $mar_initial_fuel, $apr_initial_fuel, $may_initial_fuel, $jun_initial_fuel, $jul_initial_fuel, $aug_initial_fuel, $sep_initial_fuel, $oct_initial_fuel, $nov_initial_fuel, $dec_initial_fuel;
    public $jan_topup_fuel, $feb_topup_fuel, $mar_topup_fuel, $apr_topup_fuel, $may_topup_fuel, $jun_topup_fuel, $jul_topup_fuel, $aug_topup_fuel, $sep_topup_fuel, $oct_topup_fuel, $nov_topup_fuel, $dec_topup_fuel;
    public $jan, $feb, $mar, $apr, $may, $jun, $jul, $aug, $sep, $oct, $nov, $dec;
    public $jan_expense, $feb_expense, $mar_expense, $apr_expense, $may_expense, $jun_expense, $jul_expense, $aug_expense, $sep_expense, $oct_expense, $nov_expense, $dec_expense;
    public $income_2021, $income_2022, $income_2023, $income_2024, $income_2025, $income_2026;
    public $expenses_2021, $expenses_2022, $expenses_2023, $expenses_2024, $expenses_2025, $expenses_2026;

    // ── Legacy counts (kept for existing sections) ───────────────────────
    public $shift_count, $transporter_count, $agent_count, $department_count;
    public $trip_count, $horse_count, $destinations_count, $trailer_count;
    public $vendor_count, $vehicle_count, $assignment_count, $branch_count;
    public $customer_count, $bill_count, $invoice_count, $employee_count;
    public $attendance_count, $driver_count, $leave_count, $tyre_count, $tyre_fitted_count;
    public $service_count, $inventory_count, $booking_count, $ticket_count;
    public $fuel_supplier_count, $fuel_order_count, $transport_order_count;
    public $inventory_purchases_count, $inventory_dispatches_count;
    public $workshop_inspection_count, $my_inspections_count, $my_tickets_count;
    public $inspection_count, $product_count;
    public $driver_inspections, $driver_recoveries, $driver_trips, $driver_breakdowns;
    public $transporters, $agents, $hods, $recent_employees;
    public $containers, $allocations, $myallocations, $trips, $bookings, $fuel_orders;
    public $top_drivers, $top_horses;
    public $petrol_quantity, $diesel_quantity;
    public $males, $females;
    public $resignation_2022, $resignation_2023, $resignation_2024, $resignation_2025;

    // ═══════════════════════════════════════════════════════════════════════
    // NEW KPI PROPERTIES
    // ═══════════════════════════════════════════════════════════════════════

    // ROW 1 · Alert Flags
    public $overdue_invoices_count        = 0;
    public $overdue_invoices_value        = 0;
    public $expiring_documents_count      = 0;
    public $expired_documents_count       = 0;
    public $documents_awaiting_receipt    = 0;
    public $expired_reminders_count       = 0;
    public $trips_overdue_count           = 0;
    public $pending_authorizations_count  = 0;
    public $overdue_services_count        = 0;
    public $vehicles_on_breakdown_count   = 0;

    // ROW 2 · Executive Financial KPIs
    public $revenue_today          = 0;
    public $revenue_mtd            = 0;
    public $revenue_ytd            = 0;
    public $revenue_prev_month     = 0;
    public $revenue_mtd_change_pct = 0;
    public $gross_profit_mtd       = 0;
    public $gross_margin_pct       = 0;
    public $cost_of_sales_mtd      = 0;
    public $outstanding_invoices_count = 0;
    public $outstanding_invoices_value = 0;
    public $collections_mtd            = 0;
    public $outstanding_bills_value    = 0;
    public $bills_due_this_week        = 0;
    public $overdue_bills_value        = 0;
    public $cash_position              = 0;
    public $diesel_balance_litres      = 0;
    public $petrol_balance_litres      = 0;

    // ROW 3 · Transport Operations
    public $trips_planned_today      = 0;
    public $trips_in_progress        = 0;
    public $trips_completed_today    = 0;
    public $trips_cancelled_mtd      = 0;
    public $trips_mtd                = 0;
    public $tonnes_today             = 0;
    public $tonnes_mtd               = 0;
    public $avg_load_factor          = 0;
    public $loads_today              = 0;
    public $loads_mtd                = 0;
    public $km_today                 = 0;
    public $km_mtd                   = 0;
    public $avg_km_per_horse         = 0;
    public $transport_orders_pending = 0;
    public $transport_orders_mtd     = 0;

    // ROW 4 · Fleet
    public $fleet_active             = 0;
    public $fleet_in_workshop        = 0;
    public $fleet_on_breakdown       = 0;
    public $fleet_idle               = 0;
    public $fleet_total              = 0;
    public $fleet_utilization_pct    = 0;
    public $trailers_active          = 0;
    public $trailers_in_workshop     = 0;
    public $trailers_total           = 0;
    public $trailer_utilization_pct  = 0;
    public $docs_expiring_30d        = 0;
    public $docs_expired             = 0;
    public $reminders_expiring_7d         = 0;
    public $vehicles_due_service     = 0;
    public $vehicles_overdue_service = 0;

    // ROW 5 · Fuel
    public $fuel_issued_today        = 0;
    public $fuel_issued_mtd          = 0;
    public $fuel_cost_mtd            = 0;
    public $avg_litres_per_km        = 0;
    public $fuel_exceptions_count    = 0;

    // ROW 6 · Workshop
    public $open_job_cards           = 0;
    public $completed_job_cards_mtd  = 0;
    public $overdue_repairs_count    = 0;
    public $workshop_spend_mtd       = 0;
    public $breakdowns_mtd           = 0;

    // ROW 7 · Inventory
    public $inventory_total_value    = 0;
    public $low_stock_count          = 0;
    public $pending_pos_count        = 0;
    public $pending_requisitions     = 0;
    public $tyres_in_store           = 0;
    public $tyres_fitted             = 0;

    // ROW 8 · HR
    public $active_employees         = 0;
    public $employees_on_leave       = 0;
    public $active_drivers           = 0;
    public $drivers_docs_expiring    = 0;
    public $pending_leave_requests   = 0;
    public $payroll_cost_mtd         = 0;
    public $outstanding_loans        = 0;

    // ROW 9 · Pending Authorizations breakdown
    public $pending_trips_auth        = 0;
    public $pending_invoices_auth     = 0;
    public $pending_bills_auth        = 0;
    public $pending_fuel_auth         = 0;
    public $pending_requisitions_auth = 0;
    public $pending_leave_auth        = 0;
    public $pending_purchase_auth     = 0;
    public $pending_bookings_auth     = 0;
    public $pending_approvals_breakdown = [];

    // Sparkline data (last 7 days)
    public $sparkline_revenue = [];
    public $sparkline_trips   = [];
    public $sparkline_fuel    = [];

    // ═══════════════════════════════════════════════════════════════════════

    public function mount(): void
    {
        $this->user     = Auth::user();
        $this->employee = $this->user->employee;
        $this->driver   = $this->employee->driver ?? null;
        $this->company  = $this->employee->company;
        $this->company_currency = $this->company->currency ?? null;

        $this->selectedCurrency = $this->company_currency->id ?? 1;
        $this->currency_name    = $this->company_currency->name ?? 'USD';
        $this->year             = now()->year;
        $this->last_refreshed_at = now()->format('d M Y H:i');

        $this->loadAllKpis();
        $this->loadChart();
       
    }

    public function updatedYear(): void
    {
        $this->loadChart();
        $this->emit('drivers-weight-updated', $this->chartData, $this->year);
        $this->emit('drivers-volume-updated', $this->chartVolumeData, $this->year);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // MASTER LOADER
    // ═══════════════════════════════════════════════════════════════════════

    private function loadAllKpis(): void
    {
        $companyId = $this->company->id ?? null;
        // Per user: reminders, documents, leave and requisitions follow the user's visibility,
        // like the lists the figures open (App\Support\Dashboard\DashboardMetrics)
        $cacheKey  = "dashboard_kpis_v2_{$companyId}_" . Auth::id() . "_{$this->selectedCurrency}_" . now()->format('YmdH') . floor(now()->minute / 10);

        $kpis = Cache::remember($cacheKey, 600, function () use ($companyId) {
            return $this->computeAllKpis($companyId);
        });

        foreach ($kpis as $key => $value) {
            if (property_exists($this, $key)) {
                $this->{$key} = $value;
            }
        }

        $this->loadAggregates();
        $this->loadCounts();
        $this->loadLists();
        $this->loadFreightKpis();
    }

    // ═══════════════════════════════════════════════════════════════════════
    // COMPUTED KPIs
    // ═══════════════════════════════════════════════════════════════════════

    private function computeAllKpis(int|null $companyId): array
    {
        $now            = Carbon::now();
        $today          = $now->toDateString();
        $monthStart     = $now->copy()->startOfMonth()->toDateString();
        $monthEnd       = $now->copy()->endOfMonth()->toDateString();
        $yearStart      = $now->copy()->startOfYear()->toDateString();
        $prevMonthStart = $now->copy()->subMonth()->startOfMonth()->toDateString();
        $prevMonthEnd   = $now->copy()->subMonth()->endOfMonth()->toDateString();
        $in30d          = $now->copy()->addDays(30)->toDateString();
        $in7d           = $now->copy()->addDays(7)->toDateString();
        $weekEnd        = $now->copy()->endOfWeek()->toDateString();
        $cur            = $this->selectedCurrency;

        $kpis = [];

        // Every figure that opens a list is counted / summed from the same rows
        // the list shows (App\Support\Dashboard\DashboardMetrics).
        $count = fn (string $metric) => DashboardMetrics::count($metric, $cur);
        $sum = fn (string $metric, string $expression) => (float) DashboardMetrics::query($metric, $cur)->sum(DB::raw($expression));

        // ── FINANCIAL ───────────────────────────────────────────────────

        $kpis['revenue_today'] = $sum('revenue_today', 'COALESCE(total+0,0)');
        $kpis['revenue_mtd'] = $sum('revenue_mtd', 'COALESCE(total+0,0)');
        $kpis['revenue_ytd'] = $sum('revenue_ytd', 'COALESCE(total+0,0)');

        $kpis['revenue_prev_month'] = (float) Invoice::where('authorization', 'approved')
            ->where('currency_id', $cur)->whereBetween('date', [$prevMonthStart, $prevMonthEnd])
            ->sum(DB::raw('COALESCE(total+0,0)'));

        $kpis['revenue_mtd_change_pct'] = $kpis['revenue_prev_month'] > 0
            ? round((($kpis['revenue_mtd'] - $kpis['revenue_prev_month']) / $kpis['revenue_prev_month']) * 100, 1)
            : 0;

            
        $kpis['cost_of_sales_mtd'] = (float) BillExpense::whereHas('account.account_type', function ($query) {
            $query->where('name', 'Costs Of Goods Sold');
        })
        ->whereHas('bill', function ($query) use ($monthStart, $today, $cur) {
            $query->whereBetween('bill_date', [$monthStart, $today])->where('currency_id', $cur);
        })
        ->sum(DB::raw('COALESCE(subtotal_incl+0,0)'));

       $kpis['gross_profit_mtd'] = $kpis['revenue_mtd'] - $kpis['cost_of_sales_mtd'];


        $kpis['gross_margin_pct'] = $kpis['revenue_mtd'] > 0
            ? round(($kpis['gross_profit_mtd'] / $kpis['revenue_mtd']) * 100, 1)
            : 0;

        $kpis['collections_mtd'] = (float) DB::table('invoice_payments')
            ->join('invoices', 'invoice_payments.invoice_id', '=', 'invoices.id')
            ->where('invoices.currency_id', $cur)
            ->whereBetween('invoice_payments.created_at', [$monthStart.' 00:00:00', $monthEnd.' 23:59:59'])
            ->whereNull('invoice_payments.deleted_at')
            // customer-supplied fuel and debtors journal credits settle
            // invoices but aren't cash collected
            ->where(fn ($q) => $q->whereNull('invoice_payments.source')->orWhereNotIn('invoice_payments.source', ['customer_fuel', 'debtor_journal']))
            ->sum(DB::raw('COALESCE(invoice_payments.amount+0,0)'));

        $kpis['outstanding_invoices_count'] = $count('receivables');
        $kpis['outstanding_invoices_value'] = $sum('receivables', 'COALESCE(balance+0,0)');

        $kpis['overdue_invoices_count'] = $count('invoices_overdue');
        $kpis['overdue_invoices_value'] = $sum('invoices_overdue', 'COALESCE(balance+0,0)');

        $kpis['outstanding_bills_value'] = $sum('payables', 'COALESCE(balance+0,0)');

        $kpis['bills_due_this_week'] = (float) Bill::where('authorization', 'approved')
            ->where('currency_id', $cur)->where('status', '!=', 'Paid')
            ->whereBetween('due_date', [$today, $weekEnd])->whereNull('deleted_at')
            ->sum(DB::raw('COALESCE(balance+0,0)'));

        $kpis['overdue_bills_value'] = (float) Bill::where('authorization', 'approved')
            ->where('currency_id', $cur)->where('status', '!=', 'Paid')
            ->where('due_date', '<', $today)->whereNotNull('due_date')
            ->whereNull('deleted_at')
            ->sum(DB::raw('COALESCE(balance+0,0)'));

        $billsPaidMtd = (float) DB::table('bill_payments')
            ->join('bills', 'bill_payments.bill_id', '=', 'bills.id')
            ->where('bills.currency_id', $cur)
            ->whereBetween('bill_payments.created_at', [$monthStart.' 00:00:00', $monthEnd.' 23:59:59'])
            ->whereNull('bill_payments.deleted_at')
            // suppliers journal debits settle bills but aren't cash paid
            // nor are bills the customer settled (customer funded expenses)
            ->where(fn ($q) => $q->whereNull('bill_payments.source')->orWhereNotIn('bill_payments.source', ['supplier_journal', 'customer_fuel']))
            ->sum(DB::raw('COALESCE(bill_payments.amount+0,0)'));
        $kpis['cash_position'] = $kpis['collections_mtd'] - $billsPaidMtd;

        $kpis['diesel_balance_litres'] = $sum('diesel_stock', 'COALESCE(balance+0,0)');
        $kpis['petrol_balance_litres'] = $sum('petrol_stock', 'COALESCE(balance+0,0)');

        // ── TRANSPORT OPERATIONS ─────────────────────────────────────────

        $kpis['trips_planned_today'] = $count('trips_planned_today');
        $kpis['trips_in_progress'] = $count('trips_in_progress');
        $kpis['trips_completed_today'] = $count('trips_completed_today');

        $kpis['trips_cancelled_mtd'] = Trip::whereNull('deleted_at')
            ->where('trip_status', 'Cancelled')
            ->whereBetween('start_date', [$monthStart, $monthEnd])
            ->count();

        $kpis['trips_mtd'] = Trip::whereNull('deleted_at')
            ->whereBetween('start_date', [$monthStart, $monthEnd])->count();

        $kpis['trips_overdue_count'] = $count('trips_overdue');

        $kpis['tonnes_today'] = $sum('trips_today', 'COALESCE(weight+0,0)');
        $kpis['tonnes_mtd'] = $sum('trips_mtd', 'COALESCE(weight+0,0)');

        $kpis['loads_today'] = Trip::whereNull('deleted_at')
            ->whereDate('start_date', $today)->where('trip_status', '!=', 'Cancelled')->count();

        $kpis['loads_mtd'] = Trip::whereNull('deleted_at')
            ->whereBetween('start_date', [$monthStart, $monthEnd])
            ->where('trip_status', '!=', 'Cancelled')->count();

        $kmT = Trip::whereNull('deleted_at')->whereDate('start_date', $today)
            ->whereNotNull('starting_mileage')->where('starting_mileage','!=','')
            ->whereNotNull('ending_mileage')->where('ending_mileage','!=','')
            ->selectRaw('SUM((ending_mileage+0)-(starting_mileage+0)) as km')->first();
        $kpis['km_today'] = (float) ($kmT->km ?? 0);

        $kpis['km_mtd'] = $sum('trips_km_mtd', '(ending_mileage+0)-(starting_mileage+0)');

        $ah = Horse::where('archive', false)->count();
        $kpis['avg_km_per_horse'] = $ah > 0 ? round($kpis['km_mtd'] / $ah, 0) : 0;

        $kpis['transport_orders_pending'] = $count('transport_orders_pending');
        $kpis['transport_orders_mtd'] = TransportOrder::whereNull('deleted_at')
            ->whereBetween('created_at', [$monthStart.' 00:00:00', $monthEnd.' 23:59:59'])->count();

        // ── FLEET ────────────────────────────────────────────────────────

        $totalHorses = $count('horses_all');
        $kpis['fleet_total'] = $totalHorses;

        // Units with an open approved job card (each unit once)
        $kpis['fleet_in_workshop'] = $count('fleet_in_workshop');

        // Open breakdown reports (resolved / cancelled ones no longer count)
        $kpis['fleet_on_breakdown'] = $count('fleet_on_breakdown');
        $kpis['vehicles_on_breakdown_count'] = $kpis['fleet_on_breakdown'];

        // Horses on a trip that is under way right now
        $kpis['fleet_active'] = $count('fleet_active');

        // Horses neither on a trip under way nor in the workshop
        $kpis['fleet_idle'] = $count('fleet_idle');

        $kpis['fleet_utilization_pct'] = $totalHorses > 0
            ? round(($kpis['fleet_active'] / $totalHorses) * 100, 1) : 0;

        $totalTrailers = $count('trailers_all');
        $kpis['trailers_total'] = $totalTrailers;
        $kpis['trailers_in_workshop'] = Trailer::where('archive', false)
            ->whereIn('id', DashboardMetrics::openBookings()->select('trailer_id')->whereNotNull('trailer_id'))
            ->count();
        $kpis['trailers_active'] = $count('trailers_active');
        $kpis['trailer_utilization_pct'] = $totalTrailers > 0
            ? round(($kpis['trailers_active'] / $totalTrailers) * 100, 1) : 0;

        $kpis['reminders_expiring_7d'] = $count('reminders_expiring_7d');
        $kpis['docs_expiring_30d'] = $count('reminders_expiring_30d');
        $kpis['reminders_expired'] = $count('reminders_expired');
        $kpis['docs_expired'] = $count('documents_expired');

        $kpis['expiring_documents_count'] = $kpis['docs_expiring_30d'];
        $kpis['expired_documents_count']  = $kpis['docs_expired'];
        $kpis['expired_reminders_count']  = $kpis['reminders_expired'];

        $kpis['vehicles_due_service'] = Service::whereNull('deleted_at')
            ->whereBetween('start_date', [$today, $in7d])->count();
        // Overdue maintenance planner items (the Services table is unused)
        $kpis['vehicles_overdue_service'] = $count('maintenance_overdue');

        // ── FUEL ─────────────────────────────────────────────────────────

        $kpis['fuel_issued_today'] = $sum('fuel_today', 'COALESCE(quantity+0,0)');
        $kpis['fuel_issued_mtd'] = $sum('fuel_mtd', 'COALESCE(quantity+0,0)');
        $kpis['fuel_cost_mtd'] = $sum('fuel_mtd', 'COALESCE(amount+0,0)');

        $kpis['avg_litres_per_km'] = $kpis['km_mtd'] > 0
            ? round($kpis['fuel_issued_mtd'] / $kpis['km_mtd'], 2) : 0;

        $kpis['fuel_exceptions_count'] = $count('fuel_exceptions');

        // ── WORKSHOP ─────────────────────────────────────────────────────

        $kpis['open_job_cards'] = $count('open_job_cards');
        $kpis['overdue_repairs_count'] = $count('overdue_repairs');
        $kpis['completed_job_cards_mtd'] = $count('completed_job_cards_mtd');
        $kpis['workshop_spend_mtd'] = $sum('workshop_spend_mtd', 'COALESCE(total+0,0)');
        $kpis['breakdowns_mtd'] = $count('breakdowns_mtd');

        $kpis['overdue_services_count'] = $kpis['overdue_repairs_count'];

        // ── INVENTORY ────────────────────────────────────────────────────

        $kpis['inventory_total_value'] = $sum('inventory_stock', 'COALESCE(balance+0,0) * COALESCE(total+0,0)');
        $kpis['low_stock_count'] = $count('low_stock');
        $kpis['pending_pos_count'] = $count('pending_pos');
        $kpis['pending_requisitions'] = $count('pending_requisitions');
        // Same rules as the Tyres list location filter, so the linked list shows the same count.
        $kpis['tyres_in_store'] = Tyre::listFilter(['location' => 'in_store'])->count();
        $kpis['tyres_fitted'] = Tyre::listFilter(['location' => 'fitted'])->count();

        // ── HR ───────────────────────────────────────────────────────────

        // Staff = not drivers (drivers have their own figure), as on the Employees list
        $kpis['active_employees'] = $count('admin_employees');
        $kpis['employees_on_leave'] = $count('on_leave_today');
        $kpis['active_drivers'] = $count('active_drivers');

        $kpis['drivers_docs_expiring'] = Fitness::whereNull('deleted_at')
            ->whereNotNull('employee_id')->whereBetween('expires_at',[$today,$in30d])
            ->where('closed',0)->count();

        $kpis['pending_leave_requests'] = $count('pending_leave');

        $kpis['payroll_cost_mtd'] = (float) PayrollSalary::whereNull('deleted_at')
            ->whereHas('payroll', fn ($q) => $q->where('authorization','approved')
                ->where('month', Carbon::now()->format('F'))
                ->where('year', (string) Carbon::now()->year))
            ->sum(DB::raw('COALESCE(net+0,0)'));

        $kpis['outstanding_loans'] = (float) Loan::visibleTo()->whereNull('deleted_at')
        ->where('currency_id',$cur)
            ->where('authorization','approved')->where('status','Unpaid')
            ->sum(DB::raw('COALESCE(balance+0,0)'));

        // ── PENDING AUTHORIZATIONS ────────────────────────────────────────

        $kpis['pending_trips_auth']        = $count('pending_trips');
        $kpis['pending_invoices_auth']     = $count('pending_invoices');
        $kpis['pending_bills_auth']        = $count('pending_bills');
        $kpis['pending_fuel_auth']         = $count('pending_fuel');
        $kpis['pending_requisitions_auth'] = $count('pending_requisitions_auth');
        $kpis['pending_leave_auth']        = $count('pending_leave_auth');
        $kpis['pending_purchase_auth']     = $count('pending_pos') + $count('pending_purchases_tyre') + $count('pending_purchases_asset');
        $kpis['pending_bookings_auth']     = $count('pending_bookings');
        // Per-list breakdown for the "Pending approvals" alert
        $kpis['pending_approvals_breakdown'] = [
            'pending_trips' => $kpis['pending_trips_auth'],
            'pending_invoices' => $kpis['pending_invoices_auth'],
            'pending_bills' => $kpis['pending_bills_auth'],
            'pending_fuel' => $kpis['pending_fuel_auth'],
            'pending_requisitions_auth' => $kpis['pending_requisitions_auth'],
            'pending_leave_auth' => $kpis['pending_leave_auth'],
            'pending_pos' => $count('pending_pos'),
            'pending_purchases_tyre' => $count('pending_purchases_tyre'),
            'pending_purchases_asset' => $count('pending_purchases_asset'),
            'pending_bookings' => $kpis['pending_bookings_auth'],
        ];

        $kpis['pending_authorizations_count'] =
            $kpis['pending_trips_auth'] + $kpis['pending_invoices_auth'] +
            $kpis['pending_bills_auth'] + $kpis['pending_fuel_auth'] +
            $kpis['pending_requisitions_auth'] + $kpis['pending_leave_auth'] +
            $kpis['pending_purchase_auth'] + $kpis['pending_bookings_auth'];

        // ── SPARKLINES (last 7 days) ──────────────────────────────────────

        $sparkRevenue = $sparkTrips = $sparkFuel = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::now()->subDays($i)->toDateString();
            $sparkRevenue[] = (float) Invoice::where('authorization','approved')
                ->where('currency_id',$cur)->whereDate('date',$d)
                ->sum(DB::raw('COALESCE(total+0,0)'));
            $sparkTrips[] = (int) Trip::whereNull('deleted_at')->whereDate('start_date',$d)->count();
            $sparkFuel[]  = (float) Fuel::whereNull('deleted_at')->whereDate('date',$d)
                ->where('authorization','approved')->sum(DB::raw('COALESCE(quantity+0,0)'));
        }
        $kpis['sparkline_revenue'] = $sparkRevenue;
        $kpis['sparkline_trips']   = $sparkTrips;
        $kpis['sparkline_fuel']    = $sparkFuel;

        return $kpis;
    }

    // ═══════════════════════════════════════════════════════════════════════
    // LEGACY METHODS — preserved for existing Highcharts
    // ═══════════════════════════════════════════════════════════════════════

    private function pick($keyed, string $col): array
    {
        $out = array_fill(1, 12, 0);
        foreach ($keyed as $m => $row) {
            $out[(int) $m] = (float) ($row->{$col} ?? 0);
        }
        return $out;
    }

    private function spread(string $pattern, array $buckets): void
    {
        foreach (self::MONTH_ABBR as $m => $abbr) {
            $this->{sprintf($pattern, $abbr)} = $buckets[$m] ?? 0;
        }
    }

    private function loadAggregates(): void
    {
        $year = (int) date('Y');

        $dn = DeliveryNote::whereYear('offloaded_date', $year)
            ->selectRaw('MONTH(offloaded_date) m, SUM(loaded_litreage_at_20+0) litreage, SUM(loaded_weight+0) weight')
            ->groupBy('m')->get()->keyBy('m');
        $this->spread('%s_litreage', $this->pick($dn, 'litreage'));
        $this->spread('%s_weight',   $this->pick($dn, 'weight'));

        $litLoss = DeliveryNote::whereYear('offloaded_date', $year)
            ->whereNotNull('loaded_litreage_at_20')->where('loaded_litreage_at_20','!=','')
            ->whereNotNull('offloaded_litreage_at_20')->where('offloaded_litreage_at_20','!=','')
            ->selectRaw('MONTH(offloaded_date) m, SUM((loaded_litreage_at_20+0)-(offloaded_litreage_at_20+0)) v')
            ->groupBy('m')->get()->keyBy('m');
        $this->spread('%s_litreage_loss', $this->pick($litLoss, 'v'));

        $wLoss = DeliveryNote::whereYear('offloaded_date', $year)
            ->whereNotNull('loaded_weight')->where('loaded_weight','!=','')
            ->whereNotNull('offloaded_weight')->where('offloaded_weight','!=','')
            ->selectRaw('MONTH(offloaded_date) m, SUM((loaded_weight+0)-(offloaded_weight+0)) v')
            ->groupBy('m')->get()->keyBy('m');
        $this->spread('%s_weight_loss', $this->pick($wLoss, 'v'));

        $trips = Trip::whereYear('start_date', $year)
            ->selectRaw('MONTH(start_date) m, COUNT(*) cnt, SUM(freight+0) sales')
            ->groupBy('m')->get()->keyBy('m');
        $this->spread('%s_trips', $this->pick($trips, 'cnt'));
        $this->spread('%s_sales', $this->pick($trips, 'sales'));

        $dist = Trip::whereYear('start_date', $year)
            ->whereNotNull('starting_mileage')->where('starting_mileage','!=','')
            ->whereNotNull('ending_mileage')->where('ending_mileage','!=','')
            ->selectRaw('MONTH(start_date) m, SUM((ending_mileage+0)-(starting_mileage+0)) v')
            ->groupBy('m')->get()->keyBy('m');
        $this->spread('%s_distance', $this->pick($dist, 'v'));

        $fuel = Fuel::whereYear('created_at', $year)->whereIn('fillup', [0,1])
            ->selectRaw('MONTH(created_at) m, fillup, SUM(quantity+0) q')
            ->groupBy('m','fillup')->get();
        $initial = $topup = array_fill(1, 12, 0);
        foreach ($fuel as $r) {
            $m = (int) $r->m;
            $r->fillup == 1 ? $initial[$m] = (float)$r->q : $topup[$m] = (float)$r->q;
        }
        $this->spread('%s_initial_fuel', $initial);
        $this->spread('%s_topup_fuel',   $topup);

        $bk = Booking::whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) m, status, COUNT(*) c')
            ->groupBy('m','status')->get();
        $open = $closed = array_fill(1, 12, 0);
        foreach ($bk as $r) {
            $m = (int) $r->m;
            if ($r->status == 1) $open[$m] = (int)$r->c;
            elseif ($r->status == 0) $closed[$m] = (int)$r->c;
        }
        $this->spread('%s_open_bookings',   $open);
        $this->spread('%s_closed_bookings', $closed);

        $res = Employee::whereNotNull('end_date')
            ->selectRaw('YEAR(end_date) y, COUNT(*) c')->groupBy('y')->pluck('c','y');
        foreach ([2022,2023,2024,2025] as $y) {
            $this->{'resignation_'.$y} = (int)($res[$y] ?? 0);
        }

        $g = Employee::where('status',1)
            ->selectRaw("SUM(gender LIKE '%Male%') males, SUM(gender LIKE '%Female%') females")
            ->first();
        $this->males   = (int)($g->males   ?? 0);
        $this->females = (int)($g->females ?? 0);

        $this->petrol_quantity = Container::where('fuel_type','Petrol')->sum('balance');
        $this->diesel_quantity = Container::where('fuel_type','Diesel')->sum('balance');
    }

    private function loadCounts(): void
    {
        $year = date('Y');

        // Per-user, so never part of the cached company KPIs.
        $this->documents_awaiting_receipt = auth()->check()
            ? app(\App\Services\Documents\DocumentCustodyService::class)->awaitingCount(auth()->user())
            : 0;

        // Module cards that open a list are counted from the list's rows (DashboardMetrics)
        $this->shift_count              = DashboardMetrics::count('shifts_ytd');
        $this->transporter_count        = Transporter::count();
        $this->agent_count              = Agent::count();
        $this->department_count         = Department::count();
        $this->trip_count               = DashboardMetrics::count('trips_ytd');
        $this->horse_count              = DashboardMetrics::count('horses_all');
        $this->destinations_count       = Destination::count();
        $this->trailer_count            = DashboardMetrics::count('trailers_all');
        $this->vendor_count             = Vendor::where('status',true)->count();
        $this->vehicle_count            = Vehicle::where('archive',false)->count();
        $this->assignment_count         = Assignment::count();
        $this->inspection_count         = Checklist::whereYear('date',$year)->count();
        $this->branch_count             = Branch::count();
        $this->customer_count           = DashboardMetrics::count('customers_active');
        $this->bill_count               = DashboardMetrics::count('bills_ytd');
        $this->invoice_count            = DashboardMetrics::count('invoices_ytd');
        $this->employee_count           = DashboardMetrics::count('admin_employees');
        $this->driver_count             = DashboardMetrics::count('drivers_all');
        $this->tyre_count               = Tyre::listFilter(['location' => 'in_store'])->count();
        $this->tyre_fitted_count        = Tyre::listFilter(['location' => 'fitted'])->count();
        $this->service_count            = Service::count();
        $this->inventory_count          = DashboardMetrics::count('inventory_stock');
        $this->product_count            = Product::where('buy',true)->where('department','inventory')->where('status',1)->count();
        $this->inventory_dispatches_count = DashboardMetrics::count('dispatches_ytd');
        $this->inventory_purchases_count  = DashboardMetrics::count('purchases_ytd');
        $this->booking_count            = DashboardMetrics::count('bookings_ytd');
        $this->ticket_count             = DashboardMetrics::count('tickets_ytd');
        $this->workshop_inspection_count  = Inspection::whereYear('created_at',$year)->count();
        $this->fuel_supplier_count      = Container::count();
        $this->fuel_order_count         = DashboardMetrics::count('fuel_orders_ytd');
        $this->transport_order_count    = DashboardMetrics::count('transport_orders_ytd');
        $this->leave_count              = DashboardMetrics::count('leaves_ytd');
        $this->attendance_count         = Attendance::whereMonth('created_at',date('m'))->count();

        $this->my_tickets_count = Ticket::whereHas('booking.employees', fn($q) => $q->where('employees.id',$this->employee->id))
            ->whereYear('created_at',$year)->count();
        $this->my_inspections_count = Inspection::whereHas('booking.employees', fn($q) => $q->where('employees.id',$this->employee->id))
            ->whereYear('created_at',$year)->count();

        if ($this->driver) {
            $did = $this->driver->id;
            $this->driver_inspections = Checklist::whereYear('date',$year)->whereNull('deleted_at')->where('driver_id',$did)->count();
            $this->driver_breakdowns  = Breakdown::whereYear('date',$year)->whereNull('deleted_at')->where('driver_id',$did)->count();
            $this->driver_trips       = Trip::whereYear('start_date',$year)->whereNull('deleted_at')->where('driver_id',$did)->count();
            $this->driver_recoveries  = Recovery::whereYear('date',$year)->whereNull('deleted_at')->where('driver_id',$did)->count();
        }
    }

    private function loadFreightKpis(): void
    {
        $companyId = $this->company->id ?? null;

        if (!$companyId || !$this->company->hasCompanyType('Freight Forwarding & Clearing')) {
            return;
        }

        $this->freight_total_shipments = Shipment::whereHas('freight_job', fn ($q) => $q->where('company_id', $companyId))->count();

        $atPortIds = ContainerChargeExposure::where('charge_type', 'port_storage')
            ->whereNull('stop_date')
            ->whereHas('shipment.freight_job', fn ($q) => $q->where('company_id', $companyId))
            ->distinct()->pluck('shipment_id');
        $this->freight_at_port = $atPortIds->count();

        $this->freight_out_of_port = ContainerChargeExposure::where('charge_type', 'port_storage')
            ->whereNotNull('stop_date')
            ->whereHas('shipment.freight_job', fn ($q) => $q->where('company_id', $companyId))
            ->whereNotIn('shipment_id', $atPortIds)
            ->distinct('shipment_id')->count('shipment_id');

        $this->freight_arriving = max(0, $this->freight_total_shipments - $this->freight_at_port - $this->freight_out_of_port);
    }

    private function loadLists(): void
    {
        $this->transporters     = Transporter::latest()->take(5)->get();
        $this->agents           = Agent::latest()->take(5)->get();
        $this->bookings         = Booking::with(['horse.horse_make','horse.horse_model','vehicle.vehicle_make','vehicle.vehicle_model','trailer','service_type'])->latest()->take(5)->get();
        $this->fuel_orders      = Fuel::with(['horse.horse_make','horse.horse_model','trip','asset.product.brand','vehicle.vehicle_make','vehicle.vehicle_model','container'])->latest()->take(5)->get();
        $this->recent_employees = Employee::with('departments')->latest()->take(5)->get();
        $this->containers       = Container::latest()->get();
        $this->allocations      = Allocation::latest()->take(5)->get();
        $this->myallocations    = Allocation::where('employee_id',$this->employee->id)->latest()->take(5)->get();
        $this->hods             = DepartmentHead::with(['employee','department'])->get();

        $currencyId = $this->company_currency?->id ?? 2;

        $this->top_drivers = Driver::query()
            ->select(['drivers.id','drivers.employee_id',
                DB::raw('COUNT(trips.id) as trips_count'),
                DB::raw("COALESCE(SUM(CASE WHEN trips.currency_id={$currencyId} THEN NULLIF(trips.freight,'')+0 ELSE NULLIF(trips.exchange_customer_freight,'')+0 END),0) as total_revenue"),
            ])
            ->join('trips','drivers.id','=','trips.driver_id')
            ->whereYear('trips.start_date', now()->year)->whereMonth('trips.start_date', now()->month)
            ->where('trips.trip_status','Offloaded')->where('trips.authorization','approved')
            ->whereNull('trips.deleted_at')
            ->with(['employee:id,employee_number,name,surname'])
            ->groupBy('drivers.id','drivers.employee_id')->orderByDesc('trips_count')->limit(5)->get();

        $this->top_horses = Horse::query()
            ->select(['horses.id','horses.horse_number','horses.registration_number',
                'horses.fleet_number','horses.horse_make_id','horses.horse_model_id',
                DB::raw('COUNT(DISTINCT trips.id) as trips_count'),
                DB::raw("COALESCE(SUM(DISTINCT CASE WHEN fuels.id IS NOT NULL AND fuels.trip_id IS NOT NULL AND fuels.trip_id!='' AND fuels.quantity IS NOT NULL AND fuels.quantity!='' THEN fuels.quantity+0 ELSE 0 END),0) as fuel_usage"),
                DB::raw("COALESCE(SUM(CASE WHEN trips.currency_id={$currencyId} THEN NULLIF(trips.freight,'')+0 ELSE NULLIF(trips.exchange_customer_freight,'')+0 END),0) as total_revenue"),
            ])
            ->join('trips','horses.id','=','trips.horse_id')
            ->leftJoin('fuels', fn($j) => $j->on('fuels.horse_id','=','horses.id')
                ->whereMonth('fuels.date',now()->month)->whereYear('fuels.date',now()->year))
            ->whereYear('trips.start_date',now()->year)->whereMonth('trips.start_date',now()->month)
            ->where('trips.trip_status','Offloaded')->where('trips.authorization','approved')
            ->whereNull('trips.deleted_at')
            ->with(['horse_make:id,name','horse_model:id,name'])
            ->groupBy('horses.id','horses.horse_number','horses.registration_number','horses.fleet_number','horses.horse_make_id','horses.horse_model_id')
            ->orderByDesc('trips_count')->limit(5)->get();
    }

    private function loadChart(): void
    {
        $drivers = Driver::query()
            ->with(['employee:id,name,surname'])
            ->withSum(['trips as year_total_weight' => fn($q) => $q->whereYear('start_date',$this->year)], 'weight')
            ->orderByRaw('COALESCE(year_total_weight,0) DESC')
            ->get();
        $drivers_volume = Driver::query()
            ->with(['employee:id,name,surname'])
            ->withSum(['trips as year_total_volume' => fn($q) => $q->whereYear('start_date',$this->year)], 'litreage')
            ->orderByRaw('COALESCE(year_total_volume,0) DESC')
            ->get();

        $this->chartData = $drivers->map(function ($d) {
            $name = trim(($d->employee->name ?? '').' '.($d->employee->surname ?? ''));
            return [$name !== '' ? $name : 'Driver #'.$d->id, (float)($d->year_total_weight ?? 0)];
        })->values()->all();
       
        $this->chartVolumeData = $drivers_volume->map(function ($d) {
            $name = trim(($d->employee->name ?? '').' '.($d->employee->surname ?? ''));
            return [$name !== '' ? $name : 'Driver #'.$d->id, (float)($d->year_total_volume ?? 0)];
        })->values()->all();
    }

    private function loadFinancials(): void
    {
        $year = (int) date('Y');
        $cur  = $this->selectedCurrency;

        $inc = Invoice::whereYear('date',$year)->where('currency_id',$cur)->where('authorization','approved')
            ->selectRaw('MONTH(date) m, SUM(total+0) t')->groupBy('m')->get()->keyBy('m');
        $this->spread('%s', $this->pick($inc,'t'));

        $exp = Bill::whereYear('bill_date',$year)->where('currency_id',$cur)->where('to_be_paid',true)->where('authorization','approved')
            ->selectRaw('MONTH(bill_date) m, SUM(total+0) t')->groupBy('m')->get()->keyBy('m');
        $this->spread('%s_expense', $this->pick($exp,'t'));

        $yi = Invoice::where('currency_id',$cur)->where('authorization','approved')
            ->whereIn(DB::raw('YEAR(date)'),self::REVENUE_YEARS)
            ->selectRaw('YEAR(date) y, SUM(total+0) t')->groupBy('y')->pluck('t','y');
        $ye = Bill::where('currency_id',$cur)->where('to_be_paid',true)->where('authorization','approved')
            ->whereIn(DB::raw('YEAR(bill_date)'),self::REVENUE_YEARS)
            ->selectRaw('YEAR(bill_date) y, SUM(total+0) t')->groupBy('y')->pluck('t','y');

        foreach (self::REVENUE_YEARS as $y) {
            $this->{'income_'.$y}   = (float)($yi[$y] ?? 0);
            $this->{'expenses_'.$y} = (float)($ye[$y] ?? 0);
        }
    }

    public function formatCurrency(float $value, int $decimals = 0): string
    {
        if ($value >= 1_000_000) return number_format($value/1_000_000,1).'M';
        if ($value >= 1_000)     return number_format($value/1_000,1).'K';
        return number_format($value,$decimals);
    }

    public function render()
    {
        $this->currencies = Currency::orderBy('name','asc')->get();
        $this->loadFinancials();
        return view('livewire.dashboard.index');
    }
}
