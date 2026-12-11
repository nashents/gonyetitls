<?php

namespace App\Http\Livewire\Routes;

use App\Models\Route;
use App\Models\Expense;
use Livewire\Component;
use App\Models\Currency;
use App\Models\RouteExpense;
use Livewire\WithPagination;
use App\Models\PaymentMethod;
use App\Models\Vendor;
use Livewire\WithFileUploads;
use App\Support\BaseCurrencyRate;

class Expenses extends Component
{

    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    protected $queryString = ['search'];

    private $route_expenses;
    public $route_expense_id;
    public $route_id;
    public $payment_methods;
    public $payment_method_id;
    public $vendors;
    public $vendor_id;
    public $route;
    public $expenses;
    public $expense_id;
    public $currencies;
    public $currency_id;
    public $exchange_rate;
    public $baseCurrencyId;
    public $amount;
    public $category;
    public $status;

    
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

    public function mount($id){
        $this->route_id = $id;
        $this->route = Route::find($id);
         $this->expenses = Expense::whereHas('account', function($q){
            $q->where('name', 'Trip Expense');
        })->get();
        $this->currencies = Currency::orderBy('name','asc')->get();
        $this->payment_methods = PaymentMethod::orderBy('name','asc')->get();
        $this->vendors = Vendor::orderBy('name','asc')->get(['id','name']);
        $this->baseCurrencyId = BaseCurrencyRate::baseId();
    }

    // ---- Conversion rates (foreign currency -> base) ----

    public function isForeign($currencyId): bool
    {
        return $currencyId && !is_array($currencyId) && $this->baseCurrencyId && (int) $currencyId !== (int) $this->baseCurrencyId;
    }

    /** Rate to store: 1 for base, the entered rate for foreign, null when no currency. */
    private function rateFor($currencyId, $rate)
    {
        if (!$currencyId) {
            return null;
        }
        if (!$this->isForeign($currencyId)) {
            return 1;
        }

        return is_numeric($rate) && (float) $rate > 0 ? $rate : null;
    }

    /** Picking a currency pre-fills the predefined rate (never carries the old one over). Handles add rows (currency_id.N) and the edit form. */
    public function updatedCurrencyId($value, $key = null)
    {
        $rate = $this->isForeign($value) ? BaseCurrencyRate::predefinedRate($value) : null;

        if (is_array($this->currency_id) && !is_null($key)) {
            $rates = is_array($this->exchange_rate) ? $this->exchange_rate : [];
            $rates[$key] = $rate;
            $this->exchange_rate = $rates;
        } else {
            $this->exchange_rate = $rate;
        }
    }

    private function applyRate(RouteExpense $route_expense, $rate)
    {
        $route_expense->exchange_rate = $this->rateFor($route_expense->currency_id, $rate);
        $route_expense->exchange_amount = $route_expense->exchange_rate && is_numeric($route_expense->amount)
            ? round((float) $route_expense->amount * (float) $route_expense->exchange_rate, 2)
            : null;
    }

        public function updated($value){
        $this->validateOnly($value);
    }
    protected $rules = [
        'expense_id' => 'required',
        'route_id' => 'required',
    ];

    private function resetInputFields(){
        // route_id is fixed for this component (set in mount), never clear it.
        $this->expense_id = Null;
        $this->currency_id = Null;
        $this->exchange_rate = Null;
        $this->amount = Null;
        $this->route_expense_id = Null;
        $this->category = Null;
        $this->payment_method_id = Null;
        $this->vendor_id = Null;
       
    }

    public function store(){

        // A foreign-currency row needs a conversion rate to base.
        $missing = false;
        foreach ((array) $this->expense_id as $key => $value) {
            if ($this->isForeign($this->currency_id[$key] ?? null)
                && !(is_numeric($this->exchange_rate[$key] ?? null) && (float) $this->exchange_rate[$key] > 0)) {
                $this->addError('exchange_rate.'.$key, 'The conversion rate is required for a foreign currency.');
                $missing = true;
            }
        }
        if ($missing) {
            return;
        }

        if ($this->expense_id) {
            foreach ($this->expense_id as $key => $value) {
                $route_expense = new RouteExpense;
                $route_expense->route_id = $this->route_id;
                if (isset($this->expense_id[$key])) {
                   $route_expense->expense_id = $this->expense_id[$key];
                }
                if (isset($this->currency_id[$key])) {
                    $route_expense->currency_id = $this->currency_id[$key];
                }
                if (isset($this->amount[$key])) {
                      $route_expense->amount = $this->amount[$key];
                }
                if (isset($this->category[$key])) {
                   $route_expense->category = $this->category[$key];
                }
                if (!empty($this->payment_method_id[$key])) {
                   $route_expense->payment_method_id = $this->payment_method_id[$key];
                }
                if (!empty($this->vendor_id[$key])) {
                   $route_expense->vendor_id = $this->vendor_id[$key];
                }
                $this->applyRate($route_expense, $this->exchange_rate[$key] ?? null);
                $route_expense->status = 1;
                $route_expense->save();
            }
        }

        $this->dispatchBrowserEvent('hide-expenseModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Expense(s) Added to Route Successfully!!")
        ]);

      
    }

     public function edit($id){
        $route_expense = RouteExpense::find($id);
        if ($route_expense && $route_expense->source == 'fuel') {
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("This is an auto-generated Fuel estimate. Edit the route's fuel fields instead.")
            ]);
            return;
        }
        $this->route_expense_id = $id;
        $this->currency_id = $route_expense->currency_id;
        $this->exchange_rate = $route_expense->exchange_rate;
        $this->expense_id = $route_expense->expense_id;
        $this->amount = $route_expense->amount;
        $this->category = $route_expense->category;
        $this->payment_method_id = $route_expense->payment_method_id;
        $this->vendor_id = $route_expense->vendor_id;
        $this->status = $route_expense->status;
        $this->dispatchBrowserEvent('show-expenseEditModal');
      
    }

    public function update(){

        if ($this->isForeign($this->currency_id) && !(is_numeric($this->exchange_rate) && (float) $this->exchange_rate > 0)) {
            $this->addError('exchange_rate', 'The conversion rate is required for a foreign currency.');
            return;
        }

        $route_expense = RouteExpense::find($this->route_expense_id);
        $route_expense->route_id = $this->route_id;
        $route_expense->expense_id = $this->expense_id;
        $route_expense->currency_id = $this->currency_id;
        $route_expense->amount = $this->amount;
        $route_expense->payment_method_id = $this->payment_method_id ?: null;
        $route_expense->vendor_id = $this->vendor_id ?: null;
        $route_expense->category = $this->category;
        $this->applyRate($route_expense, $this->exchange_rate);
        $route_expense->status = $this->status;
        $route_expense->update();

        $this->dispatchBrowserEvent('hide-expenseEditModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Route Expense Update Successfully!!")
        ]);

        redirect(request()->header('Referer'));
    }

    public function removeExpense($id){
        $route_expense = RouteExpense::find($id);
        if ($route_expense && $route_expense->source == 'fuel') {
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("This is an auto-generated Fuel estimate. Clear the route's fuel fields instead to remove it.")
            ]);
            return;
        }
        $this->route_expense_id = $id;
        $this->dispatchBrowserEvent('show-expenseDeleteModal');

    }
    public function delete(){
        $route_expense = RouteExpense::find($this->route_expense_id);
        if ($route_expense) {
            $route_expense->delete();
        }
         $this->route_expenses = RouteExpense::where('route_id',$this->route_id)->paginate(10);
        $this->dispatchBrowserEvent('hide-expenseDeleteModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Route Expense Deleted Successfully!!")
        ]);

        redirect(request()->header('Referer'));
    }

    public function render()
    {
        // Search stays inside this route (the or-conditions are grouped).
        $query = RouteExpense::with('currency', 'expense', 'payment_method', 'vendor')
            ->where('route_id', $this->route_id);

        if (filled($this->search)) {
            $query->where(function ($q) {
                $q->where('amount', 'like', '%'.$this->search.'%')
                  ->orWhereHas('expense', fn ($e) => $e->where('name', 'like', '%'.$this->search.'%'))
                  ->orWhereHas('currency', fn ($c) => $c->where('name', 'like', '%'.$this->search.'%'));
            });
        }

        return view('livewire.routes.expenses', [
            'route_expenses' => $query->paginate(10),
            'baseCurrencyName' => optional($this->currencies->firstWhere('id', $this->baseCurrencyId))->name ?? '',
        ]);
    }
}
