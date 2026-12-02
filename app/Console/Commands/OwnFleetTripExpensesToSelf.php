<?php

namespace App\Console\Commands;

use App\Models\Bill;
use App\Models\Fuel;
use App\Models\Transporter;
use App\Models\Trip;
use App\Models\TripExpense;
use App\Models\User;
use App\Services\Accounting\FuelJournalService;
use App\Services\Accounting\TransporterPaymentBillService;
use App\Services\Accounting\TripExpenseJournalService;
use App\Services\Accounting\TripExpenseRecoveryService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Company-fleet trips (transporter is the default / own fleet)
 * whose expenses were captured with category "Transporter"
 * (the expense form prefilled the last category used) posted them to
 * Transporter Recoverable - the company "recovering" its own costs from
 * itself - so the horse P&L showed no COGS (AHA0661 / Trinitas, 2026-12-01).
 * Re-labels those lines (and their fuel orders) Self and reposts them to their
 * expense / Fuel - COGS accounts. Lines funded by the transporter (record
 * only, no bill) are left alone and listed.
 */
class OwnFleetTripExpensesToSelf extends Command
{
    protected $signature = 'trip-expenses:own-fleet-to-self
                            {--dry-run : Report what would change without posting}
                            {--user= : User id recorded as poster (default: first user with an employee)}';

    protected $description = 'Re-categorise own-fleet "Transporter" trip expenses to Self and repost them to COGS';

    public function handle(TripExpenseRecoveryService $recovery, TripExpenseJournalService $journal, FuelJournalService $fuelJournal, TransporterPaymentBillService $transporterBills): int
    {
        $user = $this->option('user') ? User::find($this->option('user')) : User::whereHas('employee')->orderBy('id')->first();
        if (!$user) {
            $this->error('No user to post as.');
            return self::FAILURE;
        }
        Auth::setUser($user);
        $dryRun = (bool) $this->option('dry-run');

        $ownIds = collect(Transporter::companyFleetIds());
        if ($ownIds->isEmpty()) {
            $this->info('No own-fleet transporter - nothing to do.');
            return self::SUCCESS;
        }

        // Unscoped (company filter): every company-fleet trip on the instance.
        $tripIds = DB::table('trips')->whereIn('transporter_id', $ownIds)->whereNull('deleted_at')->pluck('id');

        $base = TripExpense::where('category', 'Transporter')
            ->whereNull('transporter_id')
            ->whereIn('trip_id', $tripIds);

        $skipped = (clone $base)->where('funded_by_transporter', true)->count();

        $rows = [];
        $fuelIds = [];
        $failed = 0;
        (clone $base)->where(fn ($q) => $q->whereNull('funded_by_transporter')->orWhere('funded_by_transporter', false))
            ->orderBy('id')
            ->chunkById(200, function ($expenses) use ($journal, $dryRun, &$rows, &$fuelIds, &$failed) {
                foreach ($expenses as $te) {
                    $bill = Bill::where('trip_expense_id', $te->id)->whereNull('fuel_id')->first();
                    $rows[] = [$te->id, DB::table('trips')->where('id', $te->trip_id)->value('trip_number'), $te->fuel_id ? 'Fuel order' : 'Expense', $bill?->bill_number ?? '-', (float) $te->amount];
                    if ($te->fuel_id) {
                        $fuelIds[] = $te->fuel_id;
                    }
                    if ($dryRun) {
                        continue;
                    }
                    try {
                        DB::transaction(function () use ($te, $journal) {
                            $te->category = 'Self';
                            $te->save();
                            if (!$te->fuel_id) {
                                $journal->postExpense($te->fresh());
                            }
                        });
                    } catch (\Throwable $e) {
                        $failed++;
                        $this->warn("Trip expense #{$te->id}: " . $e->getMessage());
                    }
                }
            });

        // Fuel orders on company-fleet trips flagged Transporter (on the order or
        // via its trip expense): drop the transporter pricing and repost to
        // Fuel - COGS (FuelJournalService now ignores Transporter on company fleet).
        $fuels = Fuel::withoutGlobalScope('company')
            ->whereIn('trip_id', $tripIds)
            ->where(fn ($q) => $q->where('category', 'Transporter')->orWhereIn('id', $fuelIds))
            ->get();
        foreach ($fuels as $fuel) {
            if ($dryRun) {
                continue;
            }
            try {
                DB::transaction(function () use ($fuel, $fuelJournal) {
                    if ($fuel->category === 'Transporter') {
                        $fuel->category = 'Self';
                    }
                    $fuel->transporter_price = null;
                    $fuel->transporter_total = null;
                    $fuel->profit = null;
                    $fuel->saveQuietly();
                    if ($fuel->authorization === 'approved') {
                        $fuelJournal->postConsumption($fuel->fresh());
                    }
                });
            } catch (\Throwable $e) {
                $failed++;
                $this->warn("Fuel order {$fuel->order_number}: " . $e->getMessage());
            }
        }

        if ($rows) {
            $this->table(['Trip expense', 'Trip', 'Kind', 'Bill', 'Amount'], array_slice($rows, 0, 200));
        }
        $this->info(($dryRun ? 'Would move ' : 'Moved ') . count($rows) . ' trip expense(s) and ' . $fuels->count() . ' fuel order(s) to Self.' . ($failed ? " {$failed} failed - see warnings." : ''));
        if ($skipped) {
            $this->warn("{$skipped} own-fleet line(s) are 'Funded By: Transporter' (record only, no bill) - left as they are; review them on the trip.");
        }

        // A transporter payment bill on a company-fleet trip must stop deducting them.
        if (!$dryRun) {
            Trip::withoutGlobalScope('company')->whereIn('transporter_id', $ownIds)
                ->where('authorization', 'approved')
                ->whereHas('trip_expenses', fn ($q) => $q->whereNotNull('transporter_id'))
                ->get()
                ->each(fn ($trip) => $transporterBills->syncTrip($trip));
        }

        return self::SUCCESS;
    }
}
