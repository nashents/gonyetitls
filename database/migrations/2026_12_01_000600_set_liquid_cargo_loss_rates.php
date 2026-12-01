<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Liquid fuel loss terms as given for the Manifest report (2026-12-01):
// allowable loss quoted as a FRACTION (stored as a percent, x100) and the
// subcontractor chargeable loss rate per litre. Cargo-level defaults only -
// customer / customer+cargo agreements on the Loss Rates page still win.
class SetLiquidCargoLossRates extends Migration
{
    // normalised name (letters+digits only, lower case) => [allowable fraction, subbie rate]
    private const TERMS = [
        'diesel'   => [0.003, 1.60],
        'petrol'   => [0.005, 1.64],
        'ethanol'  => [0.005, 1.22],
        'jeta1'    => [0.005, 1.64],
        'paraffin' => [0.005, 1.64],
    ];

    public function up()
    {
        if (!Schema::hasColumn('cargos', 'allowable_loss_percentage')
            || !Schema::hasColumn('cargos', 'subcontractor_chargeable_loss_rate')) {
            return;
        }

        foreach (DB::table('cargos')->get(['id', 'name']) as $cargo) {
            $key = preg_replace('/[^a-z0-9]/', '', strtolower((string) $cargo->name));
            if (!isset(self::TERMS[$key])) {
                continue;
            }
            [$fraction, $rate] = self::TERMS[$key];

            DB::table('cargos')->where('id', $cargo->id)->update([
                'allowable_loss_percentage' => $fraction * 100,
                'subcontractor_chargeable_loss_rate' => $rate,
            ]);
        }
    }

    public function down()
    {
        // Data fix - previous values are not kept.
    }
}
