<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class ResetBlankDecisionDispatchesToPending extends Migration
{
    /**
     * The single Authorize modal on pending dispatches saved without a decision
     * when "Select Decision" was left on. The dispatch got an authorizer and date
     * but a blank status: it dropped off the pending list, showed "pending" with
     * "RejectedBy" on the full list and could not be authorized again.
     *
     * Nothing else happened to those dispatches (approval effects only run for
     * "approved"), so they go back to pending with the stamp cleared. A dispatch
     * that somehow has its Ticket Dispatch bill is left alone.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasTable('dispatches')) {
            return;
        }

        $query = DB::table('dispatches')
            ->where(function ($q) {
                $q->whereNull('authorization')
                    ->orWhereNotIn('authorization', ['pending', 'approved', 'rejected']);
            });

        if (Schema::hasTable('bills') && Schema::hasColumn('bills', 'dispatch_id')) {
            $query->whereNotExists(function ($q) {
                $q->select(DB::raw(1))->from('bills')->whereColumn('bills.dispatch_id', 'dispatches.id');
            });
        }

        $ids = $query->pluck('id');
        if ($ids->isEmpty()) {
            return;
        }

        DB::table('dispatches')->whereIn('id', $ids)->update([
            'authorization' => 'pending',
            'authorized_by_id' => null,
            'authorization_date' => null,
            'authorization_comments' => null,
        ]);

        Log::info('Reset '.$ids->count().' dispatch(es) saved without a decision back to pending: '.$ids->implode(', '));
    }

    /**
     * @return void
     */
    public function down()
    {
        // Data repair: the blank decisions are not worth restoring.
    }
}
