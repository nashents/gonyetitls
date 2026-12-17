<?php

namespace Database\Seeders;

use App\Models\AccountType;
use Illuminate\Database\Seeder;
use App\Models\AccountTypeGroup;

class AccountTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $asset = AccountTypeGroup::where('name','Assets')->get()->first();
        $liabilities = AccountTypeGroup::where('name','Liabilities & Credit Cards')->get()->first();
        $income = AccountTypeGroup::where('name','Income')->get()->first();
        $expenses = AccountTypeGroup::where('name','Expenses')->get()->first();
        $equity = AccountTypeGroup::where('name','Equity')->get()->first();
        
        $account_types = [
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $asset->id, 'name' => 'Cash & Bank'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $asset->id, 'name' => 'Customer Payment Tracking Accounts'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $asset->id, 'name' => 'Money in Transit'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $asset->id, 'name' => 'Expected Payments from Customers'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $asset->id, 'name' => 'Inventory'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $asset->id, 'name' => 'Property, Plant, Equipment'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $asset->id, 'name' => 'Depriciation & Amortization'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $asset->id, 'name' => 'Vendor Prepayments & Vendor Credits'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $asset->id, 'name' => 'Other Short-Term Asset'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $asset->id, 'name' => 'Other Long-Term Asset'],

            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $liabilities->id,'name' => 'Credit Cards'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $liabilities->id,'name' => 'Loan & Line of Credit'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $liabilities->id,'name' => 'Expected Payments to Vendors'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $liabilities->id,'name' => 'Sales Taxes'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $liabilities->id,'name' => 'Due for Payroll'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $liabilities->id,'name' => 'Due to You & Other Business Owners'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $liabilities->id,'name' => 'Customer Prepayments & Customer Credits'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $liabilities->id,'name' => 'Other Short-Term Liability'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $liabilities->id,'name' => 'Other Long-Term Liability'],

            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $income->id,'name' => 'Income'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $income->id,'name' => 'Discount'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $income->id,'name' => 'Other Income'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $income->id,'name' => 'Gain On Foreign Exchange'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $income->id,'name' => 'Uncategorized Income'],

            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $expenses->id,'name' => 'Operating Expense'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $expenses->id,'name' => 'Cost Of Goods Sold'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $expenses->id,'name' => 'Payment Processing Fee'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $expenses->id,'name' => 'Payroll Expense'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $expenses->id,'name' => 'Uncategorized Expense'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $expenses->id,'name' => 'Loss On Foreign Exchange'],

            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $equity->id,'name' => 'Business Owner Contribution & Drawing'],
            ['user_id' => \Database\Seeders\Support\SeedUser::id(),'account_type_group_id' => $equity->id,'name' => 'Retained Earnings: Profit'],
      
           ];

           foreach ($account_types as $account_type) {
               AccountType::updateOrCreate(
                   ['name' => $account_type['name']],
                   $account_type + ['is_locked' => true]
               );
           }
    }
}
