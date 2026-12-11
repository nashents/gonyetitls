<?php

namespace App\Http\Livewire\Trips;

use App\Models\Trip;
use App\Models\Expense;
use Livewire\Component;
use App\Models\CashFlow;
use App\Models\Currency;
use App\Models\Allowance;
use App\Models\TripExpense;
use App\Models\PaymentMethod;
use App\Models\AllowanceDriver;
use App\Models\ExpenseCategory;
use App\Models\IntegrationMapping;
use App\Models\Vendor;
use App\Services\Accounting\TripExpenseJournalService;
use App\Services\Sage\Concerns\ResolvesSageIntegration;
use App\Services\Sage\SageIntegration;
use App\Services\Sage\SageRequisitionService;
use App\Services\Sage\SageSyncService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Expenses extends Component
{
    use ResolvesSageIntegration;

    public $trip;
    public $trip_id;
    public $user_id;
    public $expenses;
    public $trip_expense_type ;
    public $allowances;
    public $payment_methods;
    public $payment_method_id;
    public $category;
    public $selectedExpense;
    public $selectedAllowance;
    public $trip_expenses;
    public $trip_expense_id;
    public $edit;
    public $exchange_rate;
    public $exchange_amount;
    public $turnover;
    public $cost_of_sales;
    public $net_profit;
    public $trip_expense;

    // Funded By per line: '0' = company, '1' = the trip's customer (paid /
    // supplied as part-payment) - see CustomerFuelSupplyService. Array on
    // the add form, scalar on the edit form, same as $category.
    public $funded_by;



    public $name;
    public $amount;
    public $currencies;
    public $selectedCurrency;
    public $selected_currency;
    public $vendors;
    public $selectedVendor;
    public $date;

    public $total_customer_expenses;
    public $total_transporter_expenses;
    public $total_expenses;


    public $inputs = [];
    public $i = 1;
    public $n = 1;

    public function add($i)
    {
        $i = $i + 1;
        $this->i = $i;
        $this->trip_expense_type[$i] = "expense";
        $this->date[$i] = $this->tripStartDate();
        array_push($this->inputs ,$i);
    }

    public function remove($i)
    {
        unset($this->inputs[$i]);
        unset($this->trip_expense_type[$i]);
        unset($this->date[$i]);
    }

    public function addExpense()
    {
        $index = count($this->inputs); // Get new index
        $this->inputs[] = $index; // Add new input field index
        $this->trip_expense_type[$index] = "expense"; // Default each new entry to 'expense'
        $this->date[$index] = $this->tripStartDate();
    }

    /** Date portion (Y-m-d) of the trip's start_date, for defaulting a new expense's date. */
    private function tripStartDate(): ?string
    {
        return $this->trip && $this->trip->start_date
            ? substr($this->trip->start_date, 0, 10)
            : null;
    }

    private function resetInputFields(){
        $this->inputs = [];
        $this->trip_expense_type = Null ;
        $this->selectedExpense = Null ;
        $this->selectedAllowance = Null ;
        $this->exchange_amount = Null ;
        $this->exchange_rate = Null ;
        $this->amount = Null;
        $this->edit = Null;
        $this->selectedCurrency = Null;
        $this->selectedVendor = Null;
        $this->date = Null;
        $this->funded_by = Null;
        $this->category = Null;
        $this->payment_method_id = Null;
        $this->total_customer_expenses = 0;
        $this->total_transporter_expenses = 0;
        $this->total_expenses = 0;

    }

    /**
     * Add modal: start from a clean per-row (array) state. The Edit modal
     * shares these properties as scalars (category = "Self",
     * trip_expense_type = "expense"), so adding after an edit - common on
     * bulk-scheduled trips, which arrive with expense lines - hid the
     * Expense/Funded By fields, broke the category binding and failed on
     * "Cannot use a scalar value as an array" when an expense was picked.
     */
    public function openAdd(): void
    {
        $this->resetInputFields();
        $this->resetErrorBag();
        $this->trip_expense_id = null;
        foreach (['selectedExpense', 'selectedAllowance', 'funded_by', 'category', 'payment_method_id',
                  'selectedCurrency', 'exchange_rate', 'selectedVendor', 'amount'] as $property) {
            $this->$property = [];
        }
        $this->trip_expense_type = [0 => 'expense'];
        $this->date = [0 => $this->tripStartDate()];
        $this->dispatchBrowserEvent('show-tripExpenseModal');
    }

    public function mount($trip){

    $this->trip = $trip;

    $this->trip_expense_type[0] = "expense";
    $this->date[0] = $this->tripStartDate();
    foreach ($this->inputs as $index) {
        $this->trip_expense_type[$index] = $this->trip_expense_type[$index] ?? 'expense';
        $this->date[$index] = $this->date[$index] ?? $this->tripStartDate();
    }

    $this->trip_id = $trip->addid;
    $this->currencies = Currency::orderBy('name')->get();
    $this->vendors = Vendor::orderBy('name')->get();
    $this->allowances = Allowance::orderBy('name')->get();
    $this->payment_methods = PaymentMethod::orderBy('name')->get();
    $this->expenses = Expense::get();
   
    }

    public function updated($value){
        $this->validateOnly($value);
    }

    protected $messages =[
       
        'selectedExpense.*.required' => 'Expense field is required',
        'selectedExpense.0.required' => 'Expense field is required',
    ];
    protected $rules = [
        'selectedExpense.0' => 'required',
        'selectedExpense.*' => 'required',
    ];

    public function updatedSelectedExpense($id, $key = null)
    {
        if (!is_null($id)) {
            $expense = Expense::find($id);
            $lastTripExpense = TripExpense::where('expense_id', $id)->latest('id')->first();

            if ($key !== null) {
                // Per-row arrays - an earlier Edit may have left scalars here.
                foreach (['amount', 'selectedCurrency', 'payment_method_id', 'category', 'selectedVendor'] as $property) {
                    if (!is_array($this->$property)) {
                        $this->$property = [];
                    }
                }

                $this->amount[$key] = $expense->amount ?? null;
                $this->selectedCurrency[$key] = $expense->currency_id ?? null;
                $this->payment_method_id[$key] = $expense->payment_method_id ?? null;
                $this->category[$key] = $this->prefillCategory($lastTripExpense->category ?? null);
                $this->selectedVendor[$key] = $lastTripExpense->vendor_id ?? null;
            } else {
                $this->amount = $expense->amount ?? null;
                $this->selectedCurrency = $expense->currency_id ?? null;
                $this->payment_method_id = $expense->payment_method_id ?? null;
                $this->category = $this->prefillCategory($lastTripExpense->category ?? null);
                $this->selectedVendor = $lastTripExpense->vendor_id ?? null;
            }
        }
    }

       public function refresh($category){

        if($category == "expenses"){
            $this->expenses = Expense::orderBy('name','asc')->get();
             $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Expenses Refreshed Successfully!!.")
            ]);
        } elseif($category == 'allowances'){
            $this->allowances = Allowance::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Allowances Refreshed Successfully!!.")
            ]);
        } elseif($category == 'vendors'){
            $this->vendors = Vendor::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Vendors Refreshed Successfully!!.")
            ]);
        }
    }

    private function companyCurrencyId()
    {
        return $this->trip->company->currency_id ?? null;
    }

    public function updatedSelectedCurrency($id, $key = Null){
        if(!is_null($id)){
            if ($key !== null) {
                $this->selected_currency[$key] = Currency::find($id);
            }else{
                $this->selected_currency = Currency::find($id);
            }

            if ($id == $this->companyCurrencyId()) {
                if ($key !== null) {
                    $this->exchange_rate[$key] = null;
                    $this->exchange_amount[$key] = null;
                } else {
                    $this->exchange_rate = null;
                    $this->exchange_amount = null;
                }
            }
        }
    }

    public function updatedAmount($amount, $key = null){
        if (!is_null($amount)) {
            if (isset($key)) {
                if ((isset($this->exchange_rate[$key]) && $this->exchange_rate[$key] > 0)  &&  ( isset($amount) && $amount > 0 )) {
                    $this->exchange_amount[$key] = $this->exchange_rate[$key] * $amount;
                }
            }else{
                if ((isset($this->exchange_rate) && $this->exchange_rate > 0)  &&  ( isset($amount) && $amount > 0 )) {
                    $this->exchange_amount = $this->exchange_rate * $amount;
                }
            }
        }
    }
    public function updatedExchangeRate($rate, $key = null){

        if (!is_null($rate)) {
            
            if (isset($key)) {
                if ((isset($this->amount[$key]) && $this->amount[$key] > 0)  &&  ( isset($rate) && $rate > 0 )) {
                    $this->exchange_amount[$key] = $this->amount[$key] * $rate;
                }
            }else{
                if ((isset($this->amount) && $this->amount > 0)  &&  ( isset($rate) && $rate > 0 )) {
                    $this->exchange_amount = $this->amount * $rate;
                }
            }
                
        }
        
    }

    public function store(){

            if ($this->trip_expense_type) {
                foreach ($this->trip_expense_type as $key => $type) {
                    if ($type === 'expense' && !empty($this->selectedExpense[$key])) {
                        $this->validateFunding((string) ($this->funded_by[$key] ?? '0'), $this->category[$key] ?? null, "funded_by.{$key}", "category.{$key}");
                    }
                }
            }

            if ($this->trip_expense_type) {

                $created = false;
                $companyCurrencyId = $this->companyCurrencyId();

                foreach ($this->trip_expense_type as $key => $value) {
                    // Skip if type is missing or not recognized
                    if (!isset($this->trip_expense_type[$key])) {
                        continue;
                    }
                
                    $type = $this->trip_expense_type[$key];
                
                    // Skip if type is 'expense' but no expense selected
                    if ($type === 'expense' && empty($this->selectedExpense[$key])) {
                        continue;
                    }
                
                    // Skip if type is 'allowance' but no allowance selected
                    if ($type === 'allowance' && empty($this->selectedAllowance[$key])) {
                        continue;
                    }
                
                    // Proceed to save only valid records
                    $trip_expense = new TripExpense;
                    $trip_expense->user_id = Auth::user()->id;
                    $trip_expense->trip_id = $this->trip->id;
                    $trip_expense->currency_id = $this->selectedCurrency[$key] ?? null;
                    $trip_expense->vendor_id = $this->selectedVendor[$key] ?? null;
                    $trip_expense->payment_method_id = $this->payment_method_id[$key] ?? null;

                    if ($type === 'expense') {
                        $trip_expense->expense_id = $this->selectedExpense[$key];
                        $trip_expense->allowance_id = null;
                    } elseif ($type === 'allowance') {
                        $trip_expense->allowance_id = $this->selectedAllowance[$key];
                        $trip_expense->expense_id = null;

                        $allowance_driver = new AllowanceDriver;
                        $allowance_driver->driver_id = $this->trip->driver_id ? $this->trip->driver_id : Null;
                        $allowance_driver->trip_id = $this->trip->id ? $this->trip->id : Null;
                        $allowance_driver->allowance_id = $this->selectedAllowance[$key] ? $this->selectedAllowance[$key] : Null;    
                        $allowance_driver->currency_id = $this->selectedCurrency[$key] ?? null;     
                        $allowance_driver->amount = $this->amount[$key] ?? Null;      
                        $allowance_driver->save();

                    }
                
                    $trip_expense->category = (string) ($this->funded_by[$key] ?? '0') === '2' ? 'Transporter' : ($this->category[$key] ?? null);
                    $customerFunded = $type === 'expense' && (string) ($this->funded_by[$key] ?? '0') === '1';
                    $trip_expense->supplied_by_customer = $customerFunded;
                    $trip_expense->customer_id = $customerFunded ? $this->trip->customer_id : null;
                    // 2 = the transporter's own driver paid: record only (TripExpenseRecoveryService)
                    $trip_expense->funded_by_transporter = $type === 'expense' && (string) ($this->funded_by[$key] ?? '0') === '2';
                    $trip_expense->amount = $this->amount[$key] ?? 0;
                    $trip_expense->date = $this->date[$key] ?? $this->tripStartDate();

                    if ($trip_expense->currency_id && $trip_expense->currency_id != $companyCurrencyId) {
                        $trip_expense->exchange_rate = $this->exchange_rate[$key] ?? null;

                        if (isset($this->exchange_amount[$key]) && $this->exchange_amount[$key] !== null) {
                            $trip_expense->exchange_amount = $this->exchange_amount[$key];
                        } elseif (
                            isset($this->exchange_rate[$key], $this->amount[$key]) &&
                            $this->exchange_rate[$key] > 0 &&
                            $this->amount[$key] > 0
                        ) {
                            $trip_expense->exchange_amount = $this->exchange_rate[$key] * $this->amount[$key];
                        }
                    } else {
                        $trip_expense->exchange_rate = null;
                        $trip_expense->exchange_amount = null;
                    }

                    $trip_expense->save();

                    app(TripExpenseJournalService::class)->postExpense($trip_expense->fresh());

                    $this->recalculateExpenses($this->trip->id);
                    $created = true;
                }


                $this->dispatchBrowserEvent('hide-tripExpenseModal');
                $this->resetInputFields();
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'success',
                    'message'=>\App\Support\Localization::msg("Expense(s) Added Successfully!!")
                ]);

                if ($created) {
                    $this->syncNewExpensesToSage();
                }

                redirect(request()->header('Referer'));
    
                
            }
      
      
    }

    /**
     * Push newly-added (non-fuel) expense/allowance lines to Sage right away
     * instead of waiting for a manual trip resync — reuses the full trip sync
     * (ensures the project, then every vendor × currency group), which is
     * idempotent per group: a brand-new (vendor, currency) group gets its
     * Purchase Requisition / Dispatch Sheet created now; a group that already
     * has a document just reports "skipped" (there's no append-to-existing-
     * document capability yet, so a line added to an already-synced group
     * still needs a manual follow-up in Sage). Never blocks the expense save —
     * failures surface as a warning toast only, fuel-topup lines sync on their
     * own via FuelObserver so they're not touched here.
     */
    protected function syncNewExpensesToSage(): void
    {
        if (! $this->sageEnabled) {
            return;
        }

        try {
            $result = app(SageSyncService::class)->syncTrip($this->trip);

            if (empty($result['success']) && empty($result['skipped'])) {
                $this->dispatchBrowserEvent('alert', [
                    'type'    => 'warning',
                    'message' => 'Expense saved, but Sage sync failed: ' . ($result['error'] ?? 'unknown error'),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Sage trip-expense auto-sync failed: ' . $e->getMessage());
        }
    }

    private function recalculateExpenses($trip_id){

        $trip = Trip::find($trip_id);
        $this->trip_expenses = TripExpense::where('trip_id', $trip_id)->get();
        
        $this->total_transporter_expenses = 0;
        $this->total_customer_expenses = 0;
        $this->total_expenses = 0;
        
        if ($this->trip_expenses->isNotEmpty()) {
            foreach ($this->trip_expenses as $expense) {
                $use_amount = ($expense->currency_id == Auth::user()->employee->company->currency_id) 
                    ? $expense->amount 
                    : $expense->exchange_amount;
        
                if (is_numeric($use_amount)) {
                    switch ($expense->category) {
                        case 'Transporter':
                            $this->total_transporter_expenses += $use_amount;
                            break;
                        case 'Customer':
                            $this->total_customer_expenses += $use_amount;
                            break;
                        case 'Self':
                            $this->total_expenses += $use_amount;
                            break;
                    }
                }
            }
        }
        
        $this->cost_of_sales = $this->total_expenses;
        $trip->cost_of_sales = $this->cost_of_sales;
        $this->turnover = $trip->turnover;
        
        if ($this->cost_of_sales > 0 && $this->turnover > 0) {
            $this->net_profit = $this->turnover - $this->cost_of_sales;
            $trip->net_profit = $this->net_profit;
        
            if ($this->net_profit > 0) {
                $trip->markup_percentage = ($this->net_profit / $this->cost_of_sales) * 100;
                $trip->net_profit_percentage = ($this->net_profit / $this->turnover) * 100;
            } else {
                $trip->markup_percentage = 0;
                $trip->net_profit_percentage = 0;
            }
        } else {
            $trip->net_profit_percentage = 100;
            $trip->markup_percentage = 100;
        }
        
        $trip->update();

        $this->trip = Trip::find($trip->id);
    }

    public function edit($id){

        $expense = TripExpense::find($id);
        abort_unless($expense->can_edit, 403);
        $this->user_id = $expense->user_id;
        $this->trip_id = $expense->trip_id;
        $this->edit = True;
        $this->trip = Trip::find($this->trip_id);
        $this->selectedCurrency = $expense->currency_id;
        $this->selectedVendor = $expense->vendor_id;
        $this->payment_method_id = $expense->payment_method_id;
        $this->selectedExpense = $expense->expense_id;
        $this->selectedAllowance = $expense->allowance_id;
        if ($expense->expense_id) {
            $this->trip_expense_type = "expense";
        }elseif($expense->allowance_id){
            $this->trip_expense_type = "allowance";
        }
        $this->category = $expense->category;
        $this->funded_by = $expense->supplied_by_customer ? '1' : ($expense->funded_by_transporter ? '2' : '0');
        $this->amount = $expense->amount;
        $this->date = $expense->date ?? $this->tripStartDate();
        $this->exchange_rate = $expense->exchange_rate;
        $this->exchange_amount = $expense->exchange_amount;
        $this->trip_expense_id = $expense->id;
        $this->dispatchBrowserEvent('show-tripExpenseEditModal');

        }

        public function update()
        {
            if ($this->trip_expense_id) {

                $trip_expense = TripExpense::find($this->trip_expense_id);
                abort_unless($trip_expense->can_edit, 403);
                if ($this->trip_expense_type == 'expense') {
                    $this->validateFunding((string) ($this->funded_by ?? '0'), $this->category, 'funded_by', 'category');
                }
                $trip_expense->amount = $this->amount;
                $trip_expense->trip_id = $this->trip_id;
                $trip_expense->user_id = Auth::user()->id;
                if ($this->trip_expense_type == "expense") {
                    $trip_expense->expense_id = $this->selectedExpense;
                    $trip_expense->allowance_id = Null;
                }elseif($this->trip_expense_type == "allowance"){
                    $trip_expense->allowance_id = $this->selectedAllowance;
                    $trip_expense->expense_id = Null;
                }

                $trip_expense->category = (string) ($this->funded_by ?? '0') === '2' ? 'Transporter' : $this->category;
                $customerFunded = $this->trip_expense_type == 'expense' && (string) ($this->funded_by ?? '0') === '1';
                $trip_expense->supplied_by_customer = $customerFunded;
                $trip_expense->customer_id = $customerFunded ? $this->trip->customer_id : null;
                $trip_expense->funded_by_transporter = $this->trip_expense_type == 'expense' && (string) ($this->funded_by ?? '0') === '2';
                $trip_expense->date = $this->date;
                $trip_expense->currency_id = $this->selectedCurrency;
                $trip_expense->vendor_id = $this->selectedVendor;
                $trip_expense->payment_method_id = $this->payment_method_id;

                if ($trip_expense->currency_id && $trip_expense->currency_id != $this->companyCurrencyId()) {
                    if ((isset($this->exchange_rate) && $this->exchange_rate > 0)  &&  ( isset($this->amount) && $this->amount > 0 )) {
                        $this->exchange_amount = $this->exchange_rate * $this->amount;
                    }

                    $trip_expense->exchange_rate = $this->exchange_rate;
                    $trip_expense->exchange_amount = $this->exchange_amount;
                } else {
                    $trip_expense->exchange_rate = null;
                    $trip_expense->exchange_amount = null;
                }

                $trip_expense->update();

                try {
                    app(TripExpenseJournalService::class)->postExpense($trip_expense->fresh());
                } catch (\RuntimeException $e) {
                    $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => $e->getMessage()]);
                    return;
                }

                $this->recalculateExpenses($this->trip->id);

                $this->dispatchBrowserEvent('hide-tripExpenseEditModal');
                $this->resetInputFields();
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'success',
                    'message'=>\App\Support\Localization::msg("Expense Updated Successfully!!")
                ]);

                redirect(request()->header('Referer'));
           

            }
        }

        public function showDelete($id){
            $this->trip_expense_id = $id;
            $this->trip_expense = TripExpense::find($id);
            $this->dispatchBrowserEvent('show-expenseDeleteModal');
        }

        public function deleteExpense(){
            abort_unless($this->trip_expense->can_delete, 403);
            $bill = $this->trip_expense->bill;
            if (isset($bill)) {
                $bill_expenses = $bill->bill_expenses;
                if (isset($bill_expenses)) {
                    foreach ($bill_expenses as $bill_expense) {
                        $bill_expense->delete();
                    }
                }
                $bill->delete();
            }
            

           app(\App\Services\Accounting\CustomerFuelSupplyService::class)->voidForTripExpense($this->trip_expense, "Trip expense #{$this->trip_expense->id} deleted");

           $deleted = $this->trip_expense;
           $this->trip_expense->delete();
           app(TripExpenseJournalService::class)->refreshTransporterDeductions($deleted);

           $this->recalculateExpenses($this->trip->id);

           $this->dispatchBrowserEvent('hide-expenseDeleteModal');
           $this->resetInputFields();
           $this->dispatchBrowserEvent('alert',[
               'type'=>'success',
               'message'=>\App\Support\Localization::msg("Expense Deleted Successfully!!")
           ]);
        }



    /**
     * A customer-funded line settles against the trip's customer, so the trip
     * needs one - and it can't also be category "Customer" (that recharges
     * the cost onto the invoice, the opposite of the customer having paid it).
     */
    /** Funded By: Transporter only makes sense for a Transporter-category line - set it for the user. */
    public function updatedFundedBy($value, $key = null)
    {
        if ((string) $value !== '2') {
            return;
        }
        if ($key === null) {
            $this->category = 'Transporter';
        } else {
            $this->category = (array) $this->category;
            $this->category[$key] = 'Transporter';
        }
    }

    /** A company-fleet trip (the default transporter) - its costs are the company's, so no Transporter category. */
    public function getCompanyFleetProperty(): bool
    {
        return app(\App\Services\Accounting\TripExpenseRecoveryService::class)->isCompanyFleetTrip($this->trip);
    }

    /** The expense's last category, except Transporter on a company-fleet trip (it would post to Transporter Recoverable). */
    private function prefillCategory(?string $category): ?string
    {
        return $category === 'Transporter' && $this->companyFleet ? 'Self' : $category;
    }

    private function validateFunding(string $fundedBy, ?string $category, string $fundedField, string $categoryField): void
    {
        if ($this->companyFleet && ($category === 'Transporter' || $fundedBy === '2')) {
            $name = $this->trip->transporter?->name ?? 'This transporter';
            throw \Illuminate\Validation\ValidationException::withMessages([
                ($category === 'Transporter' ? $categoryField : $fundedField) => "{$name} is your own fleet - its trip costs are the company's. Use category Self (or Customer to recharge the customer).",
            ]);
        }

        if ($fundedBy === '2' && $category !== 'Transporter') {
            throw \Illuminate\Validation\ValidationException::withMessages([$fundedField => 'Only Transporter-category expenses can be funded by the transporter.']);
        }

        if ($fundedBy !== '1') {
            return;
        }

        if (!$this->trip->customer_id) {
            throw \Illuminate\Validation\ValidationException::withMessages([$fundedField => 'This trip has no customer - set the trip customer before marking an expense as customer funded.']);
        }

        if ($category === 'Customer') {
            throw \Illuminate\Validation\ValidationException::withMessages([$categoryField => 'Customer funded expenses can\'t also be recharged to the customer - use Self or Transporter.']);
        }
    }

    /** Sage sync column only shows when THIS trip's own company has Sage active. */
    public function getSageEnabledProperty()
    {
        return SageIntegration::activeForCompany($this->trip->company_id);
    }

    public function render()
    {

        $this->expenses = Expense::get();

        $this->trip_expenses = TripExpense::where('trip_id',$this->trip->id)->with(['vendor', 'currency'])->get();

        return view('livewire.trips.expenses', [
            'sync_badges' => $this->sageEnabled ? $this->syncBadges() : [],
        ]);
    }

    /**
     * Sage sync status per trip_expense row, keyed by trip_expense id.
     *
     * A fuel-topup line (fuel_id set) is its OWN "PR - Diesel" document,
     * mapped by entity_type="fuel_pr_diesel", local_id=fuel_id — it never
     * joins a requisition/dispatch group (SageRequisitionService excludes
     * fuel-linked lines to avoid double-posting the same spend twice).
     *
     * Every other expense/allowance line with a vendor: each (vendor,
     * currency) group on the trip shares ONE Purchase Requisition or
     * Dispatch Sheet (see SageRequisitionService::syncTripRequisitions), so
     * every line in a group shares the same badge/status.
     *
     * @return array<int, array{doc_type:string, status:?string, external_id:?string, error:?string, resync:string}>
     */
    protected function syncBadges(): array
    {
        $integration = $this->activeSageIntegration($this->trip->company_id);
        if (! $integration) {
            return [];
        }

        $badges = [];

        $fuelLines = $this->trip_expenses->filter(fn ($e) => $e->fuel_id);
        if ($fuelLines->isNotEmpty()) {
            $fuelMappings = IntegrationMapping::where('company_integration_id', $integration->id)
                ->where('entity_type', 'fuel_pr_diesel')
                ->whereIn('local_id', $fuelLines->pluck('fuel_id'))
                ->get()
                ->keyBy('local_id');

            foreach ($fuelLines as $e) {
                $mapping = $fuelMappings->get($e->fuel_id);

                $badges[$e->id] = [
                    'doc_type'    => 'PR - Diesel',
                    'status'      => $mapping->sync_status ?? null,
                    'external_id' => $mapping->external_id ?? null,
                    'error'       => $mapping->last_error ?? null,
                    'resync'      => 'resyncFuel',
                ];
            }
        }

        $groupLines = $this->trip_expenses->filter(fn ($e) => ! $e->fuel_id && ($e->expense_id || $e->allowance_id));
        if ($groupLines->isNotEmpty()) {
            $entityTypes = $groupLines
                ->map(fn ($e) => $this->requisitionEntityType($e))
                ->unique()
                ->values();

            $mappings = IntegrationMapping::where('company_integration_id', $integration->id)
                ->where('local_id', $this->trip->id)
                ->whereIn('entity_type', $entityTypes)
                ->get()
                ->keyBy('entity_type');

            foreach ($groupLines as $e) {
                $entity  = $this->requisitionEntityType($e);
                $mapping = $mappings->get($entity);

                $badges[$e->id] = [
                    'doc_type'    => SageRequisitionService::isDispatchVendor($e->vendor) ? 'Dispatch Sheet' : 'Purchase Requisition',
                    'status'      => $mapping->sync_status ?? null,
                    'external_id' => $mapping->external_id ?? null,
                    'error'       => $mapping->last_error ?? null,
                    'resync'      => 'resyncRequisition',
                ];
            }
        }

        return $badges;
    }

    /**
     * Push a single fuel-topup line's PR - Diesel to Sage (idempotent — an
     * already-synced-with-the-right-project fuel just reports "skipped").
     */
    public function resyncFuel($tripExpenseId)
    {
        if (! $this->sageEnabled) {
            return;
        }

        $fuel = optional(TripExpense::find($tripExpenseId))->fuel;
        if (! $fuel) {
            return;
        }

        if (strcasecmp((string) $fuel->authorization, 'approved') !== 0) {
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'warning',
                'message' => \App\Support\Localization::msg('Only authorized (approved) fuel orders can be synced to Sage.'),
            ]);
            return;
        }

        $result = app(SageSyncService::class)->syncFuel($fuel);
        $ok     = ! empty($result['success']) && ! empty($result['external_id']);

        $this->dispatchBrowserEvent('alert', [
            'type'    => $ok ? 'success' : 'warning',
            'message' => $ok
                ? 'Fuel order synced to Sage PR - Diesel (' . $result['external_id'] . ').'
                : ('Sage sync: ' . ($result['error'] ?? 'see status.')),
        ]);
    }

    /**
     * Re-sync this trip's Purchase Requisitions / Dispatch Sheets to Sage —
     * reuses the full trip sync (ensures the project, then every vendor ×
     * currency group), idempotent per group so already-synced groups just
     * report "skipped".
     */
    public function resyncRequisition($tripExpenseId)
    {
        if (! $this->sageEnabled) {
            return;
        }

        $result = app(SageSyncService::class)->syncTrip($this->trip);

        $this->dispatchBrowserEvent('alert', [
            'type'    => ! empty($result['success']) ? 'success' : 'warning',
            'message' => ! empty($result['success'])
                ? 'Trip requisitions / dispatch sheets synced to Sage.'
                : ('Sage sync: ' . ($result['error'] ?? 'see status.')),
        ]);
    }

    /** Same (vendor × currency) mapping key SageRequisitionService::syncGroup() writes under. */
    protected function requisitionEntityType(TripExpense $e): string
    {
        $prefix = SageRequisitionService::isDispatchVendor($e->vendor) ? 'trip_dispatch_v' : 'trip_requisition_v';

        return $prefix . ($e->vendor_id ?: 0) . '_c' . ($e->currency_id ?: 0);
    }
}
