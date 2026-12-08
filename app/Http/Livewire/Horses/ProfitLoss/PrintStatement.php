<?php

namespace App\Http\Livewire\Horses\ProfitLoss;

use App\Models\Fuel;
use App\Models\Trip;
use App\Models\Horse;
use App\Models\Account;
use Livewire\Component;
use App\Models\AccountType;
use App\Models\AccountTypeGroup;
use App\Models\BillExpense;
use Illuminate\Support\Facades\Auth;

class PrintStatement extends Component
{
    public $selectedHorse;
    public $selected_horse;
    public $from;
    public $to;
    public $company;

  
    public $horses;
    public $trips;
    public $details;
    public $summary = "summary";
    
    public $income_account_type;
    public $income_accounts;
    public $income_accounts_ids = [];
   
    public $cost_of_goods_sold_account_type;
    public $cost_of_goods_sold_accounts;
    public $cost_of_goods_sold_accounts_ids = [];

    public $operating_expenses_account_type;
    public $operating_expenses_accounts;
    public $operating_expenses_accounts_ids = [];


    public $operating_expenses = 0;
    public $exchange_operating_expenses = 0;
    public $total_operating_expenses = 0;

    public $cost_of_goods_sold = 0;
    public $exchange_cost_of_goods_sold = 0;
    public $total_cost_of_goods_sold = 0;

    public $income = 0;
    public $exchange_income = 0;
    public $total_income = 0;

    public $default_currency;
    public $default_currency_id;
    public $net_profit;
    public $net_profit_percentage;
    public $gross_profit;
    public $gross_profit_percentage;
    public $total_trips;
    public $total_fuel;
    public $total_fuel_orders;
   

    public function mount($selectedHorse, $from, $to){
        $this->selectedHorse = $selectedHorse;
        $this->selected_horse = Horse::find($this->selectedHorse);
        $this->from = $from;
        $this->to = $to;
        $this->total_trips = Trip::where('horse_id',$selectedHorse)->where('trip_status','!=','Cancelled')->where('authorization','approved')
        ->whereDate('start_date','>=',$this->from)
        ->whereDate('start_date','<=',$this->to)->get()->count();
        $this->total_fuel_orders = Fuel::where('horse_id',$selectedHorse)->where('authorization','approved')
        ->whereDate('date','>=',$this->from)
        ->whereDate('date','<=',$this->to)->get()->count();
        $this->total_fuel = Fuel::where('horse_id',$selectedHorse)->where('authorization','approved')
        ->whereDate('date','>=',$this->from)
        ->whereDate('date','<=',$this->to)
        ->whereRaw('quantity REGEXP "^-?[0-9]+(\.[0-9]+)?$"')->get()->sum('quantity');
        $this->company = Auth::user()->employee->company;

     
        $this->horses = Horse::orderByIdentifier('asc')->get();
        $this->accounts = Account::orderBy('name','asc')->get();
        $this->account_types = AccountType::orderBy('name','asc')->get();
        $this->income_account_type = AccountType::where('name','Income')->first();
        $this->income_accounts = $this->income_account_type->accounts;
        $this->cost_of_goods_sold_account_type = AccountType::where('name','Cost Of Goods Sold')->first();
        $this->cost_of_goods_sold_accounts = $this->cost_of_goods_sold_account_type->accounts;
        // Everything under the Expenses group except Cost Of Goods Sold — Operating
        // Expense, Payment Processing Fee, Payroll Expense, Uncategorized Expense,
        // Loss On Foreign Exchange — not just accounts typed exactly "Operating Expense".
        $this->operating_expenses_account_type = AccountType::where('name','Operating Expense')->first();
        $expensesGroup = AccountTypeGroup::where('name', 'Expenses')->first();
        $this->operating_expenses_accounts = $expensesGroup
            ? $expensesGroup->accounts()
                ->when($this->cost_of_goods_sold_account_type, fn ($q) => $q->where('account_type_id', '!=', $this->cost_of_goods_sold_account_type->id))
                ->get()
            : collect();

        if (isset($this->operating_expenses_accounts)) {
            foreach ($this->operating_expenses_accounts as $account) {
                $this->operating_expenses_accounts_ids[] = $account->id;
              }
        }
        if (isset($this->cost_of_goods_sold_accounts)) {
            foreach ($this->cost_of_goods_sold_accounts as $account) {
                $this->cost_of_goods_sold_accounts_ids[] = $account->id;
              }
        }
        if (isset($this->income_accounts)) {
            foreach ($this->income_accounts as $account) {
                $this->income_accounts_ids[] = $account->id;
              }
        }

        
  
    }
    public function render()
    {

        $this->default_currency = Auth::user()->employee->company->currency;
        $this->default_currency_id = Auth::user()->employee->company->currency_id;
       
        if (isset($this->from) && isset($this->to)) {
            if ($this->selectedHorse) {
            // Reporting-currency income: base (or no currency) trips at freight,
            // foreign ones at their converted freight, else freight x the trip's
            // rate. A foreign trip with no rate is left out (rates are required).
            $incomeTrips = Trip::whereDate('start_date','>=',$this->from)
            ->whereDate('start_date','<=',$this->to)
            ->where('horse_id',$this->selectedHorse)
            ->where('authorization','approved')
            ->where('trip_status','!=','Cancelled')
            ->get(['id', 'currency_id', 'exchange_rate', 'freight', 'exchange_customer_freight']);
            $isBaseTrip = fn ($trip) => ! $trip->currency_id || (int) $trip->currency_id === (int) $this->default_currency_id;

            $this->income = $incomeTrips->filter($isBaseTrip)->sum(fn ($trip) => is_numeric($trip->freight) ? (float) $trip->freight : 0.0);
            $this->exchange_income = $incomeTrips->reject($isBaseTrip)->sum(function ($trip) {
                if (is_numeric($trip->exchange_customer_freight) && (float) $trip->exchange_customer_freight != 0.0) {
                    return (float) $trip->exchange_customer_freight;
                }

                return (is_numeric($trip->freight) && (float) $trip->exchange_rate > 0)
                    ? round((float) $trip->freight * (float) $trip->exchange_rate, 2) : 0.0;
            });
            
            $this->total_income = $this->income +  $this->exchange_income;
            $selected_horse = $this->selectedHorse;
            
            $this->cost_of_goods_sold = BillExpense::whereIn('account_id',$this->cost_of_goods_sold_accounts_ids)
            ->whereNull('allowance_id')
            ->whereHas('bill', function($q){
                $q->whereDate('bill_date','>=',$this->from);
            })
            ->whereHas('bill', function($q){
                $q->whereDate('bill_date','<=',$this->to);
            })
            ->whereHas('bill', function($q){
                $q->where('authorization', 'approved');
            })
            ->whereHas('bill', function($q){
                $q->where('currency_id', $this->default_currency_id);
            })
            ->whereHas('bill', function($q){
                $q->where('horse_id', $this->selectedHorse);
            })
            ->orWhereHas('bill', function ($billQuery) use ($selected_horse) {
                $billQuery->whereHas('trip', function ($tripQuery) use ($selected_horse) {
                    $tripQuery->where('horse_id', $selected_horse);
                });
            })
            ->whereRaw('subtotal_incl REGEXP "^-?[0-9]+(\.[0-9]+)?$"')->get()->sum('subtotal_incl');

            $this->exchange_cost_of_goods_sold = BillExpense::whereIn('account_id',$this->cost_of_goods_sold_accounts_ids)
            ->whereNull('allowance_id')
            ->whereHas('bill', function($q){
                $q->whereDate('bill_date','>=',$this->from);
            })
            ->whereHas('bill', function($q){
                $q->whereDate('bill_date','<=',$this->to);
            })
            ->whereHas('bill', function($q){
                $q->where('authorization', 'approved');
            })
            ->whereHas('bill', function($q){
                $q->where('currency_id','!=', $this->default_currency_id);
            })
            ->whereHas('bill', function($q){
                $q->where('horse_id', $this->selectedHorse);
            })
            ->orWhereHas('bill', function ($billQuery) use ($selected_horse) {
                $billQuery->whereHas('trip', function ($tripQuery) use ($selected_horse) {
                    $tripQuery->where('horse_id', $selected_horse);
                });
                })
            ->whereRaw('exchange_amount REGEXP "^-?[0-9]+(\.[0-9]+)?$"')->get()->sum('exchange_amount');

            $this->total_cost_of_goods_sold = $this->cost_of_goods_sold + $this->exchange_cost_of_goods_sold;


            $this->operating_expenses = BillExpense::whereIn('account_id',$this->operating_expenses_accounts_ids)
            ->whereHas('bill', function($q){
                $q->whereDate('bill_date','>=',$this->from);
            })
            ->whereHas('bill', function($q){
                $q->whereDate('bill_date','<=',$this->to);
            })
            ->whereHas('bill', function($q){
                $q->where('authorization', 'approved');
            })
            ->whereHas('bill', function($q){
                $q->where('currency_id', $this->default_currency_id);
            })
            ->whereHas('bill', function($q){
                $q->where('horse_id', $this->selectedHorse);
            })
            ->whereRaw('subtotal_incl REGEXP "^-?[0-9]+(\.[0-9]+)?$"')->get()->sum('subtotal_incl');
           
          

            $this->exchange_operating_expenses = BillExpense::whereIn('account_id',$this->operating_expenses_accounts_ids)
            ->whereHas('bill', function($q){
                $q->whereDate('bill_date','>=',$this->from);
            })
            ->whereHas('bill', function($q){
                $q->whereDate('bill_date','<=',$this->to);
            })
            ->whereHas('bill', function($q){
                $q->where('authorization', 'approved');
            })
            ->whereHas('bill', function($q){
                $q->where('currency_id','!=', $this->default_currency_id);
            })
            ->whereHas('bill', function($q){
                $q->where('horse_id', $this->selectedHorse);
            })
            ->whereRaw('exchange_amount REGEXP "^-?[0-9]+(\.[0-9]+)?$"')->get()->sum('exchange_amount');

            $this->total_operating_expenses = $this->operating_expenses + $this->exchange_operating_expenses;


        }

        }

        if ((isset($this->total_income) && is_numeric($this->total_income)) && (isset($this->total_cost_of_goods_sold) && is_numeric($this->total_cost_of_goods_sold))) {
            $this->gross_profit = $this->total_income -  $this->total_cost_of_goods_sold;
            if ((is_numeric($this->gross_profit) && $this->gross_profit > 0) && (is_numeric($this->total_income) && $this->total_income > 0)) {
                $this->gross_profit_percentage =  ($this->gross_profit / $this->total_income) * 100 ;
            }
        }else {
            $this->gross_profit_percentage = 0;
        }
     
        if ((isset($this->total_income) && is_numeric($this->total_income)) && (isset($this->total_cost_of_goods_sold) && is_numeric($this->total_cost_of_goods_sold)) && (isset($this->total_operating_expenses) && is_numeric($this->total_operating_expenses))) {
            $this->net_profit = $this->total_income -  $this->total_cost_of_goods_sold - $this->total_operating_expenses;
            if ((is_numeric($this->net_profit) && $this->net_profit > 0) && (is_numeric($this->total_income) && $this->total_income > 0) ) {
                $this->net_profit_percentage =  ($this->net_profit / $this->total_income) * 100 ;
            }
        } else {
            $this->net_profit_percentage = 0;
        }

        return view('livewire.horses.profit-loss.print-statement');
    }
}
