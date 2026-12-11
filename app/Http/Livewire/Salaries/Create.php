<?php

namespace App\Http\Livewire\Salaries;

use App\Models\Loan;
use App\Models\Salary;
use App\Models\Earning;
use Livewire\Component;
use App\Models\Currency;
use App\Models\Employee;
use App\Models\Recovery;
use App\Models\Allowance;
use App\Models\Deduction;
use App\Models\SalaryItem;
use App\Services\Payroll\SalaryPayeService;
use App\Models\SalaryDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Create extends Component
{
    use \App\Http\Livewire\Concerns\CalculatesSalaryItemAmounts;



    public $employees;
    public $currencies;
    public $loans;
    public $earning_recoveries;
    public $deduction_recoveries;
    public $loan_amount;
    public $deductions;
    public $allowances;
    public $earnings;
    public $salary_items;
    public $salary_item_id;
    public $net;
    public $payment_per_month;
    public $gross;
    public $salary;
    public $driver;
    public $total_recoveries;


    public $salary_id;
    public $salary_number;
    public $selectedEmployee;
    public $selectedEarningCurrency;
    public $selectedAllowanceCurrency;
    public $selectedDeductionCurrency;
    public $selectedEarningRecoveryCurrency;  
    public $earning_recovery_amount;  
    public $recovery_amount;  
    public $selectedRecoveryCurrency;
    public $selectedCurrency;
    public $selected_currency;
    public $basic;
    // public $earning_selected_currency = [];
    public $earningExchangeRate = [];
    public $earningExchangeAmount = [];
    public $selectedEarning = [];
    public $allowance_selected_currency = [];
    public $allowanceExchangeRate = [];
    public $recoveryExchangeRate = [];
    public $earningRecoveryExchangeRate = [];
    public $allowanceExchangeAmount = [];
    public $selectedAllowance = [];
    public $selectedEarningRecovery = [];
    public $allowance_amount = [];
    public $earning_amount = [];
    public $deduction_selected_currency = [];
    public $deductionExchangeAmount = [];
    public $deductionExchangeRate = [];
    public $selectedDeduction = [];
    public $deduction_amount = [];
    public $selectedLoan = [];
    public $selectedRecovery = [];
    public $paye = false;
    public $aids_levy = false;
    public $total_allowances = 0;
    public $total_deductions = 0;
    public $total_earning_recoveries = 0;
    public $total_deduction_recoveries = 0;
    public $frequency;
    public $exchange_amount;
    public $exchange_rate;
    public $total_earnings;
    public $company;

    public $earnings_inputs = [];
    public $e = 1;
    public $f = 1;
    
    public function earningsAdd($e)
    {
        $e = $e + 1;
        $this->e = $e;
        array_push($this->earnings_inputs ,$e);
    }
    
    public function earningsRemove($e)
    {
        unset($this->earnings_inputs[$e]);
    }
 
    public $inputs = [];
    public $i = 1;
    public $n = 1;
    
    public function add($i)
    {
        $i = $i + 1;
        $this->i = $i;
        array_push($this->inputs ,$i);
    }
    
    public function remove($i)
    {
        unset($this->inputs[$i]);
    }

    public $deductions_inputs = [];
    public $l = 1;
    public $m = 1;
    
    public function deductionsAdd($l)
    {
        $l = $l + 1;
        $this->l = $l;
        array_push($this->deductions_inputs ,$l);
    }
    
    public function deductionsRemove($l)
    {
        unset($this->deductions_inputs[$l]);
    }
    
    public $loans_inputs = [];
    public $j = 1;
    public $k = 1;
    
    public function loansAdd($j)
    {
        $j = $j + 1;
        $this->j = $j;
        array_push($this->loans_inputs ,$j);
    }
    
    public function loansRemove($j)
    {
        unset($this->loans_inputs[$j]);
    }

    public $recoveries_inputs = [];
    public $r = 1;
    public $s = 1;
    
    public function recoveriesAdd($r)
    {
        $r = $r + 1;
        $this->r = $r;
        array_push($this->recoveries_inputs ,$r);
    }
    
    public function recoveriesRemove($r)
    {
        unset($this->recoveries_inputs[$r]);
    }
  
    public $earnings_recoveries_inputs = [];
    public $er = 1;
    public $es = 1;
    
    public function earningsRecoveriesAdd($er)
    {
        $er = $er + 1;
        $this->er = $er;
        array_push($this->earnings_recoveries_inputs ,$er);
    }
    
    public function earningsRecoveriesRemove($er)
    {
        unset($this->earnings_recoveries_inputs[$er]);
    }
    

    public function updated($value){
        $this->validateOnly($value);
    }


    protected $messages =[
        'selectedEmployee.required' => 'Please select an employee.',
    ];
    protected $rules = [
        'selectedEmployee' => 'required',
        'selectedCurrency' => 'required',
        'frequency' => 'required',
        
    ];

    public function salaryNumber(){

        if (isset(Auth::user()->company)) {
            $str = Auth::user()->company->name;
            $words = explode(' ', $str);
            if (isset($words[1][0])) {
                $initials = $words[0][0].$words[1][0];
            }else {
                $initials = $words[0][0];
            }
        }elseif (isset(Auth::user()->employee->company)) {
            $str = Auth::user()->employee->company->name;
            $words = explode(' ', $str);
            if (isset($words[1][0])) {
                $initials = $words[0][0].$words[1][0];
            }else {
                $initials = $words[0][0];
            }
        }
 
        $salary = Salary::orderBy('id','desc')->first();

        if (!$salary) {
            $salary_number =  $initials .'S'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $salary->id + 1;
            $salary_number =  $initials .'S'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }

        return  $salary_number;

    }

    public function mount(){
        // Only HR and Super Admin can create salary records
        $this->authorize('create', \App\Models\Salary::class);

        $this->company = Auth::user()->employee?->company;
        if (!$this->company) {
            abort(422, 'Your user account is not linked to an employee record with a company, so a salary cannot be created.');
        }
        $this->selectedCurrency = $this->company->currency_id;
        $this->frequency = "monthly";
        $this->employees = Employee::with('user')
        ->whereHas('user', function ($query) {
            $query->where('category', '!=', 'admin');
        })
        ->orderBy('name', 'asc')
        ->orderBy('surname', 'asc')
        ->get();
        $this->currencies = Currency::orderBy('name','asc')->get();
        // The form's "Allowances" section lists payroll EARNINGS (Accommodation,
        // Transport ...). The Allowances module is for driver trip expenses only.
        $this->allowances = Earning::where('status','1')->orderBy('name','asc')->get();
        $this->earnings = $this->allowances;
        $this->deductions = Deduction::where('status','1')->where('name','!=','PAYE')->where('name','!=','AIDS Levy')->orderBy('name','asc')->get();
        $this->loans = collect();
       
       
    }

    public function updatedSelectedEmployee($id){
        if (!is_null($id)) {
            $this->loans =   Loan::where('employee_id',$id)->where('balance','>','0')->where('authorization','approved')->get();
            
            $employee = Employee::find($id);
            $this->driver = $employee?->driver;

            if ($this->driver) {
                $this->earning_recoveries =   Recovery::where('driver_id',$this->driver->id)->where('type','Gain')->where('balance','>','0')->where('authorization','approved')->get();
                $this->deduction_recoveries =   Recovery::where('driver_id',$this->driver->id)->where('type','Loss')->where('balance','>','0')->where('authorization','approved')->get();
            }
           
        }
    }

   
    public function updatedSelectedAllowance($id, $key){
            if (!is_null($id)) {
              $allowance = Earning::find($id);
              if (isset($allowance)) {
                 $this->selectedAllowanceCurrency[$key] = $allowance->currency_id;
                 // Fixed amount, or % of basic worked out (not the raw percentage).
                 $this->fillEarningAmount($key);
                 // Deductions that are a % of gross follow the new earning.
                 $this->recalculatePercentageRows(false);
              }
            }
    }
   


    public function updatedSelectedDeduction($id, $key){
            if (!is_null($id)) {
                $deduction = Deduction::find($id);
                if (isset($deduction)) {
                     $this->selectedDeductionCurrency[$key] = $deduction->currency_id;
                     // Fixed amount, shared-premium employee share, or % of basic / gross worked out.
                     $this->fillDeductionAmount($key);
                }
            }
    }
   
    public function updatedSelectedEarningRecovery($id, $key){
        if (!is_null($id)) {
            $recovery = Recovery::find($id);
            if (isset($recovery)) {
                $this->selectedEarningRecoveryCurrency[$key] = $recovery->currency_id;
                 $this->earningRecoveryExchangeRate[$key] = $recovery->exchange_rate;
                $this->earning_recovery_amount[$key] = $recovery->payment_per_month;
            }
        }
    }
    public function updatedSelectedRecovery($id, $key){
        if (!is_null($id)) {
            $recovery = Recovery::find($id);
            if (isset($recovery)) {
                $this->selectedRecoveryCurrency[$key] = $recovery->currency_id;
                $this->recoveryExchangeRate[$key] = $recovery->exchange_rate;
                $this->recovery_amount[$key] = $recovery->payment_per_month;
            }
        }
    }
  
    public function updatedSelectedCurrency($id){
            if (!is_null($id)) {
                $currency = Currency::find($id);
                if (isset($currency)) {
                     $this->selected_currency = $currency;
                }
            }
    }

    
    public function refresh($category){

      if($category == "allowances"){
            $this->allowances = Earning::where('status',1)->orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Earnings Refreshed Successfully!!.")
            ]);
        }
        elseif($category == "deductions"){
            $this->deductions = Deduction::where('status',1)->orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Deductions Refreshed Successfully!!.")
            ]);
        }
    }

    
    public function store(){
        $this->authorize('create', \App\Models\Salary::class);

        try {
            // Create Salary Record

            $existingSalary = Salary::where('employee_id', $this->selectedEmployee)->first();
            if ($existingSalary) {
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'error',
                    'message'=>\App\Support\Localization::msg("Salary record already exists for this employee.")
                ]);
                return;
            }

                // DB::beginTransaction();
                DB::transaction(function () {
                    
                $salary = new Salary;
                $salary->user_id = Auth::id();
                $salary->salary_number = $this->salaryNumber();
                $salary->employee_id = $this->selectedEmployee;
                $salary->currency_id = $this->selectedCurrency;
                $salary->basic = $this->basic;
                $salary->paye = $this->paye;
                $salary->aids_levy = $this->aids_levy;
                $salary->frequency = $this->frequency;
                $salary->save();
            
                $this->salary_id = $salary->id;
                // Process Allowances
                if (!empty($this->selectedEarningRecovery)) {
                    $this->total_earning_recoveries = $this->processSalaryItems($this->selectedEarningRecovery, 'recovery_id', $this->earning_recovery_amount, $this->selectedEarningRecoveryCurrency, $this->earningRecoveryExchangeRate);
                }
                if (!empty($this->selectedRecovery)) {
                   $this->total_recoveries = $this->processSalaryItems($this->selectedRecovery, 'recovery_id', $this->recovery_amount, $this->selectedRecoveryCurrency, $this->recoveryExchangeRate);
                }
                $this->total_allowances = $this->total_earning_recoveries + $this->processSalaryItems($this->selectedAllowance, 'earning_id', $this->allowance_amount, $this->selectedAllowanceCurrency, $this->allowanceExchangeRate);
                // FIX: total_deduction_recoveries is already captured above — do NOT call processSalaryItems
                // again here with allowance arrays, which was creating duplicate items and wrong totals.
                $this->total_deduction_recoveries = $this->total_recoveries;

                // Decrement Recovery balances for Loss-type (deduction) recoveries
                if (!empty($this->selectedRecovery)) {
                    foreach ($this->selectedRecovery as $key => $recoveryId) {
                        if (!empty($recoveryId) && isset($this->recovery_amount[$key])) {
                            $recovery = Recovery::find($recoveryId);
                            if ($recovery) {
                                $deducted   = min((float) $this->recovery_amount[$key], (float) $recovery->balance);
                                $newBalance = max(0, (float) $recovery->balance - $deducted);
                                $recovery->update(['balance' => $newBalance]);
                            }
                        }
                    }
                }
              
                // Process Deductions
                $this->total_deductions = $this->processSalaryItems($this->selectedDeduction, 'deduction_id', $this->deduction_amount, $this->selectedDeductionCurrency, $this->deductionExchangeRate);
                
                
                // Process Loans
                if (!empty($this->selectedLoan)) {
                    foreach ($this->selectedLoan as $key => $loanId) {
                        $loan = Loan::find($loanId);
                        if ($loan && (float) $loan->balance >= (float) $loan->payment_per_month) {
                            $installment    = (float) $loan->payment_per_month;
                            $exchange_amount = $this->exchange_rate * $installment;
                            SalaryItem::create([
                                'salary_id'      => $this->salary_id,
                                'loan_id'        => $loanId,
                                'amount'         => $installment,
                                'exchange_rate'  => $this->exchange_rate,
                                'exchange_amount'=> $exchange_amount,
                            ]);
                            $this->total_deductions += $installment;
                            // Decrement loan balance
                            $newBalance = max(0, (float) $loan->balance - $installment);
                            $loan->update(['balance' => $newBalance]);
                        } elseif ($loan && (float) $loan->balance > 0 && (float) $loan->balance < (float) $loan->payment_per_month) {
                            $finalAmount    = (float) $loan->balance;
                            $exchange_amount = $this->exchange_rate * $finalAmount;
                            SalaryItem::create([
                                'salary_id'      => $this->salary_id,
                                'loan_id'        => $loanId,
                                'amount'         => $finalAmount,
                                'exchange_rate'  => $this->exchange_rate,
                                'exchange_amount'=> $exchange_amount,
                            ]);
                            $this->total_deductions += $finalAmount;
                            // Loan fully settled — zero the balance
                            $loan->update(['balance' => 0]);
                        }
                    }
                }
                
                // Calculate Gross Salary
                $gross = $this->basic + $this->total_allowances ;
                
                // Process PAYE & AIDS Levy - on gross less non-taxable allowances
                if ($this->paye) {
                    // Less non-taxable earnings, plus taxable company benefits, less PAYE credits.
                    $this->total_deductions += (new SalaryPayeService())->applyPayeFor($salary, $gross, $this->company->currency_id, $this->exchange_rate);
                }

                // Process NSSA, NEC and Pension statutory contributions
                $this->processStatutoryContributions($salary, $gross);

                // Final Salary Calculation
                $salary->gross = $gross;
                $salary->net = $gross - $this->total_deductions;
                $salary->total_allowances = $this->total_allowances;
                $salary->total_deductions = $this->total_deductions;
                $salary->update();


                 });
                
                Session::flash('success',\App\Support\Localization::msg('Salary Created Successfully!!'));
                return redirect()->route('salaries.index');

        

         

        } catch (\Exception $e) {
            // DB::rollBack();
            Log::error("Salary Processing Error: " . $e->getMessage());
            throw $e;
        }
        

    }

        // Helper function for processing Salary Items
        private function processSalaryItems($items, $column, $amounts, $currencyIds, $exchangeRates) {
            $total = 0;
            if (!empty($items)) {

                foreach ($items as $key => $item) {

                    // A row with no currency picked (deduction/earning set up without a
                    // default currency) is in the salary currency - it used to be dropped.
                    if (!empty($item) && empty($currencyIds[$key])) {
                        $currencyIds[$key] = $this->selectedCurrency;
                    }

                    if (!empty($item) && isset($amounts[$key]) && $amounts[$key] !== '' && isset($currencyIds[$key])) {

                        $exchange_amount = 0;

                        if (isset($exchangeRates[$key]) && ($currencyIds[$key] != $this->company->currency_id)) {
                            $exchange_amount = $exchangeRates[$key] * $amounts[$key];
                        }
                        $movement = Null;
                        if($column == "recovery_id"){
                            $recovery = Recovery::find($item);
                            $movement = $recovery?->type;
                        }

                        SalaryItem::create([
                            'salary_id' => $this->salary_id,
                            $column => $item,
                            'currency_id' => $currencyIds[$key],
                            'amount' => $amounts[$key],
                            'movement' => $movement ,
                            'exchange_rate' => $exchangeRates[$key] ?? Null,
                            'exchange_amount' =>  $exchange_amount,
                        ]);
                        $total += $currencyIds[$key] != $this->company->currency_id ? $exchange_amount : $amounts[$key];
                    }
                }
            }
            return $total;
        }
    
        // Helper function to process NSSA, NEC and Pension statutory contributions.
        // Each is independently no-op (returns zero) if no rate/assignment is
        // configured for this employee, so it's always safe to call.
        private function processStatutoryContributions(Salary $salary, float $gross) {
            $employee = Employee::find($this->selectedEmployee);
            if (!$employee) return;

            $calculator = new \App\Services\Payroll\StatutoryCalculator($this->company->id);
            $today = now()->toDateString();

            $nssa = $calculator->computeNssa($gross, $today);
            if ($nssa['employee_amount'] > 0) {
                $nssaDeduction = Deduction::firstOrCreate(['name' => 'NSSA'], ['status' => 1]);
                $exchange_amount = $this->exchange_rate * $nssa['employee_amount'];
                SalaryItem::create([
                    'salary_id' => $this->salary_id,
                    'deduction_id' => $nssaDeduction->id,
                    'amount' => $nssa['employee_amount'],
                    'exchange_rate' => $this->exchange_rate,
                    'exchange_amount' => $exchange_amount,
                ]);
                $this->total_deductions += $nssa['employee_amount'];
            }
            $salary->nssa_employee_amount = $nssa['employee_amount'];
            $salary->nssa_employer_amount = $nssa['employer_amount'];

            $nec = $calculator->computeNec($employee, $gross, $today);
            if ($nec['employee_amount'] > 0) {
                $necDeduction = Deduction::firstOrCreate(['name' => 'NEC'], ['status' => 1]);
                $exchange_amount = $this->exchange_rate * $nec['employee_amount'];
                SalaryItem::create([
                    'salary_id' => $this->salary_id,
                    'deduction_id' => $necDeduction->id,
                    'amount' => $nec['employee_amount'],
                    'exchange_rate' => $this->exchange_rate,
                    'exchange_amount' => $exchange_amount,
                ]);
                $this->total_deductions += $nec['employee_amount'];
            }
            $salary->nec_category_id = $nec['nec_category_id'];
            $salary->nec_employee_amount = $nec['employee_amount'];
            $salary->nec_employer_amount = $nec['employer_amount'];

            $pension = $calculator->computePension($employee, $gross, $today);
            if ($pension['employee_amount'] > 0) {
                $pensionDeduction = Deduction::firstOrCreate(['name' => 'Pension'], ['status' => 1]);
                $exchange_amount = $this->exchange_rate * $pension['employee_amount'];
                SalaryItem::create([
                    'salary_id' => $this->salary_id,
                    'deduction_id' => $pensionDeduction->id,
                    'amount' => $pension['employee_amount'],
                    'exchange_rate' => $this->exchange_rate,
                    'exchange_amount' => $exchange_amount,
                ]);
                $this->total_deductions += $pension['employee_amount'];
            }
            $salary->pension_scheme_id = $pension['pension_scheme_id'];
            $salary->pension_employee_amount = $pension['employee_amount'];
            $salary->pension_employer_amount = $pension['employer_amount'];
        }

    public function render()
    {
        $this->allowances = Earning::where('status','1')->orderBy('name','asc')->get();
        $this->deductions = Deduction::where('status','1')->where('name','!=','PAYE')->where('name','!=','AIDS Levy')->orderBy('name','asc')->get();
        return view('livewire.salaries.create',[
            'allowances' => $this->allowances,
            'deductions' => $this->deductions,
        ]);
    }
}
