<?php

namespace App\Console\Commands;

use App\Models\CompanyIntegration;
use App\Models\User;
use App\Services\Trips\TripGeofenceService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckTripGeofences extends Command
{
    protected $signature = 'trips:check-geofences
        {--company= : Only this company (default: every company with an active tracking integration)}
        {--user= : Run as this user, so assets without a transporter resolve to their company (the web trigger passes this)}';

    protected $description = 'Alert (navbar + email) when trucks on active trips reach their loading/offloading points, borders or route milestones (normally triggered automatically by web traffic).';

    public function handle(TripGeofenceService $service): int
    {
        if ($userId = $this->option('user')) {
            $user = User::with('employee')->find($userId);
            if ($user) {
                // Tracking providers fall back to the signed-in user's company.
                Auth::setUser($user);
            }
        }

        $companyIds = $this->option('company')
            ? [(int) $this->option('company')]
            : CompanyIntegration::whereHas('integration_provider', fn ($q) => $q->where('type', 'tracking'))
                ->where('status', 'active')->distinct()->pluck('company_id')->filter()->all();

        foreach ($companyIds as $companyId) {
            if (!$service->hasActiveTracking($companyId)) {
                $this->line("Company {$companyId}: no active tracking integration.");
                continue;
            }

            $r = $service->check($companyId);
            $line = "Company {$companyId}: {$r['trips']} active trip(s), {$r['positioned']} with a live position, {$r['events']} new alert(s), {$r['status_changes']} status update(s), {$r['emailed']} emailed.";
            $this->info($line);
            if ($r['events'] > 0) {
                Log::info('TripGeofence: ' . $line);
            }
        }

        return self::SUCCESS;
    }
}
