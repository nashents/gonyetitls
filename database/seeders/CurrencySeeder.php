<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $currencies = [
            ['fullname'=>'United States Dollar', 'name'=>'USD','symbol' => '$'],
            ['fullname'=>'Zimbabwean Gold','name'=>'ZWG','symbol' => 'ZWG'],
            ['fullname'=>'South African Rand','name'=>'ZAR', 'symbol' => 'R'],
        ];
        // Idempotent: AccountSeeder may call this when run on its own.
        foreach ($currencies as $currency) {
            if (!Currency::where('name', $currency['name'])->exists()) {
                Currency::insert($currency + ['created_at' => now(), 'updated_at' => now()]);
            }
        }
    }
}
