<?php

namespace App\Http\Livewire\Portal;

use App\Support\CustomerPortal;
use Livewire\Component;

class Overview extends Component
{
    public function render()
    {
        $sections = CustomerPortal::sections();
        $stats = [];
        $recentJobs = collect();
        $recentTrips = collect();

        if ($sections['jobs']) {
            $jobs = CustomerPortal::jobs();
            $stats['jobs_active'] = (clone $jobs)->whereNotIn('status', ['delivered', 'invoiced', 'closed', 'cancelled'])->count();
            $stats['jobs_customs'] = (clone $jobs)->whereIn('status', ['customs_clearance', 'port_storage'])->count();
            $stats['jobs_delivered'] = (clone $jobs)->whereIn('status', ['delivered', 'invoiced', 'closed'])->count();

            $recentJobs = (clone $jobs)
                ->orderByDesc('opened_at')->orderByDesc('id')
                ->limit(5)
                ->get(['id', 'job_number', 'customer_reference', 'primary_transport_mode', 'origin', 'destination', 'status', 'opened_at']);
        }

        if ($sections['trips']) {
            $trips = CustomerPortal::trips();
            $stats['trips_active'] = (clone $trips)->whereIn('trip_status', ['Loading Point', 'Loaded', 'InTransit', 'Offloading Point', 'OnHold'])->count();
            $stats['trips_scheduled'] = (clone $trips)->where(fn ($q) => $q->where('trip_status', 'Scheduled')->orWhereNull('trip_status'))->count();
            $stats['trips_delivered_month'] = (clone $trips)->where('trip_status', 'Offloaded')
                ->where(fn ($q) => $q->where('trip_status_date', '>=', now()->startOfMonth()->format('Y-m-d'))
                    ->orWhere('end_date', '>=', now()->startOfMonth()->format('Y-m-d')))
                ->count();

            $recentTrips = (clone $trips)
                ->with(['fromDestination.country', 'toDestination.country', 'horse:id,registration_number', 'cargo:id,name'])
                ->orderByRaw("CASE WHEN trip_status IN ('Loading Point','Loaded','InTransit','Offloading Point','OnHold') THEN 0 ELSE 1 END")
                ->orderByDesc('start_date')->orderByDesc('id')
                ->limit(6)
                ->get();
        }

        // Account summary (amount due / overdue per currency + latest unpaid invoice)
        $account = collect();
        $latestUnpaid = null;
        if ($sections['billing'] ?? false) {
            $today = now()->format('Y-m-d');
            $currencies = CustomerPortal::currencies();
            $account = CustomerPortal::openInvoices()
                ->selectRaw('currency_id, COUNT(*) as open_count, SUM(balance) as due,
                    SUM(CASE WHEN expiry IS NOT NULL AND expiry < ? THEN balance ELSE 0 END) as overdue', [$today])
                ->groupBy('currency_id')->orderByDesc('due')->get()
                ->each(fn ($row) => $row->setRelation('currency', $currencies->firstWhere('id', $row->currency_id)));

            $latestUnpaid = CustomerPortal::openInvoices()->with('currency:id,name,symbol')
                ->orderByDesc('date')->orderByDesc('id')->first();
        }

        $hour = (int) now()->format('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

        return view('livewire.portal.overview', [
            'account' => $account,
            'latestUnpaid' => $latestUnpaid,
            'sections' => $sections,
            'stats' => $stats,
            'recentJobs' => $recentJobs,
            'recentTrips' => $recentTrips,
            'greeting' => $greeting,
            'customer' => CustomerPortal::customer(),
        ]);
    }
}
