<?php

namespace App\Http\Livewire\Expenses;

use App\Models\Account;
use App\Models\Expense;
use App\Models\Tax;
use Livewire\Component;
use App\Models\Currency;
use Livewire\WithPagination;
use Maatwebsite\Excel\Excel;
use App\Models\PaymentMethod;
use Livewire\WithFileUploads;
use App\Exports\ExpensesExport;
use App\Imports\ExpensesImport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Services\Sage\SageIntegration;
use App\Http\Livewire\Concerns\PullsFromSage;
use App\Services\Accounting\DefaultExpenseResolver;

class Index extends Component
{

  use WithFileUploads;
    use WithPagination;
    use PullsFromSage;

    protected $paginationTheme = 'bootstrap';
    public $search;
    protected $queryString = ['search'];
    public $from;
    public $to;


    public $accounts;
    public $account_id;
    public $payment_methods;
    public $payment_method_id;
    private $expenses;
    public $status;
    public $name;
    public $amount;
    public $currencies;
    public $currency_id;
    public $frequency;
    public $description;
    public $type;
    public $taxes;
    public $tax_id;
    public $importFile;
    public $visible_on_trip_sheet = true;
    public $billable = true;
    public $is_locked = false;

    public $expense_id;
    public $user_id;

    public function mount(){
        $this->resetPage();
        $this->reset(['search']);
        $this->currencies = Currency::orderBy('name','asc')->get();
        $this->payment_methods = PaymentMethod::orderBy('name','asc')->get();
        $this->accounts = Account::active()->whereHas('account_type', function ($query) {
            $query->where('name', 'Cost Of Goods Sold');
        })->orderBy('name','asc')->get();
        $this->taxes = Tax::whereHas('account', function ($query) {
            return $query->where('name','Value Added Tax');
        })->orderBy('name','asc')->get();
    }

     public function exportExpensesCSV(Excel $excel){

        return $excel->download(new ExpensesExport, 'expenses_'.time().'.csv', Excel::CSV);
    }
    public function exportExpensesPDF(Excel $excel){

        return $excel->download(new ExpensesExport, 'expenses_'.time().'.pdf', Excel::DOMPDF);
    }
    public function exportExpensesExcel(Excel $excel){
        return $excel->download(new ExpensesExport, 'expenses_'.time().'.xlsx');
    }
    private function resetInputFields(){
        $this->account_id = '';
        $this->payment_method_id = '';
        $this->name = '';
        $this->amount = '';
        $this->frequency = '';
        $this->currency_id = '';
        $this->description = '';
        $this->type = '';
        $this->tax_id = '';
        $this->visible_on_trip_sheet = true;
        $this->billable = true;
        $this->is_locked = false;
    }
    public function updated($value){
        $this->validateOnly($value);
    }
    protected $rules = [
        'name' => 'required|unique:expenses,name,NULL,id,deleted_at,NULL|string|min:2',
        'type' => 'required',
        'account_id' => 'required',
    ];

    public function importExpenses(){
        
        $file = $this->importFile;
        $import = new ExpensesImport;
        $import->import($file);

        $this->dispatchBrowserEvent('hide-expenseImportModal');
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Expense(s) Imported Successfully!!")
        ]);

        return redirect(request()->header('Referer'));
      
    }

    /** Sage integration gate — when active, master data is pull-only (no create/edit/delete). */
    public function getSageEnabledProperty()
    {
        return SageIntegration::enabledForUser();
    }

    /**
     * Pull Sage non-inventory items into the expenses listing. Each item becomes
     * a non-inventory billable Product linked to an Expense (expenses.product_id),
     * populating name, description, cost and tax from the Sage item row.
     */
    public function pullFromSage()
    {
        $this->dispatchSagePull('expense', 'expenses');
    }

    /** Generate a product number (company initials + P + zero-padded next id). */
    private function productNumber()
    {
        $company  = Auth::user()->employee?->company ?? Auth::user()->company;
        $name     = $company?->name ?? 'GY';
        $words    = explode(' ', trim($name));
        $initials = strtoupper(($words[0][0] ?? 'G') . ($words[1][0] ?? ''));
        $last     = \App\Models\Product::orderBy('id', 'desc')->first();
        $number   = $last ? $last->id + 1 : 1;

        return $initials . 'P' . str_pad((string) $number, 5, '0', STR_PAD_LEFT);
    }

    /** Bulk: create + link a non-inventory billable product for expenses missing one. */
    public function syncMissingProducts()
    {
        $missing = Expense::whereNull('product_id')
            ->orWhereDoesntHave('product')
            ->get();

        $count = 0;
        foreach ($missing as $expense) {
            if ($expense->product_id && $expense->product) {
                continue; // already linked to a live product
            }
            $product = new \App\Models\Product;
            $product->user_id        = Auth::user()->id;
            $product->product_number = $this->productNumber();
            $product->name           = $expense->name;
            $product->type           = 'Non Inventory';
            $product->buy            = 1;
            $product->sell           = 0;
            $product->status         = 1;
            $product->save();

            $expense->product_id = $product->id;
            $expense->saveQuietly();
            $count++;
        }

        $this->dispatchBrowserEvent('alert', [
            'type'    => 'success',
            'message' => $count > 0 ? "Created + linked products for {$count} expense(s)." : 'All expenses already have a linked product.',
        ]);
    }

    public function store(){

         $this->validate();

        try{

       
        $expense = new Expense;
        $expense->user_id = Auth::user()->id;
        $expense->account_id = $this->account_id;
        $expense->payment_method_id = $this->payment_method_id;
        $expense->name = $this->name;
        if (isset($this->currency_id) && $this->currency_id !="") {
            $expense->currency_id = $this->currency_id;
        }
      
        $expense->amount = $this->amount;
        $expense->frequency = $this->frequency;
        $expense->description = $this->description;
        $expense->type = $this->type;
        $expense->tax_id = $this->tax_id;
        $expense->item_type = 'Non Inventory';
        $expense->visible_on_trip_sheet = (bool) $this->visible_on_trip_sheet;
        $expense->billable = (bool) $this->billable;
        $expense->save();

        // Every Gonyeti expense is also a non-inventory billable Product — auto-create
        // it and link (expenses.product_id) so the two stay in step (mirrors Sage,
        // where a non-inventory item is both an item and an expense line).
        $product = new \App\Models\Product;
        $product->user_id        = Auth::user()->id;
        $product->product_number = $this->productNumber();
        $product->name           = $this->name;
        $product->type           = 'Non Inventory';
        $product->buy            = 1; // billable
        $product->sell           = 0;
        $product->status         = 1;
        $product->save();

        $expense->product_id = $product->id;
        $expense->save();

        $this->dispatchBrowserEvent('hide-expenseModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Expense Created Successfully!!")
        ]);
        }
        catch(\Exception $e){
        $this->dispatchBrowserEvent('hide-expenseModal');
        $this->dispatchBrowserEvent('alert',[
            'type'=>'error',
            'message'=>\App\Support\Localization::msg("Something goes wrong while creating expenses!!")
        ]);
    }

    }

    public function edit($id){
    $expense = Expense::find($id);
    $this->user_id = $expense->user_id;
    $this->name = $expense->name;
    $this->type = $expense->type;
    $this->tax_id = $expense->tax_id;
    $this->amount = $expense->amount;
    $this->payment_method_id = $expense->payment_method_id;
    $this->currency_id = $expense->currency_id;
    $this->frequency = $expense->frequency;
    $this->description = $expense->description;
    $this->visible_on_trip_sheet = (bool) ($expense->visible_on_trip_sheet ?? true);
    $this->billable = (bool) ($expense->billable ?? true);
    $this->is_locked = (bool) $expense->is_locked;
    $this->account_id = $expense->account_id;
    $this->status = $expense->status;
    $this->expense_id = $expense->id;
    $this->dispatchBrowserEvent('show-expenseEditModal');

    }

    /**
     * Repair the small set of "core" expense categories (Fuel - COGS i.e. Expense::FUEL_TOPUP,
     * Transporter Payment) that fuel/trip billing flows look up by hardcoded
     * name - re-points a drifted account_id/type back to the intended
     * default and restores the row if it was ever deleted. Same definitions
     * ExpenseSeeder uses, so this is safe to run any time.
     */
    public function resolveDefaultExpenses()
    {
        $summary = app(DefaultExpenseResolver::class)->resolve();

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => implode(' ', $summary),
        ]);
    }

    /**
     * Flip whether this expense shows on driver trip sheets. Available even when
     * Sage is active (Edit is hidden then) - it is a Gonyeti-only display flag.
     */
    public function toggleTripSheetVisibility($id)
    {
        $expense = Expense::find($id);
        if (!$expense) {
            return;
        }
        $expense->visible_on_trip_sheet = !($expense->visible_on_trip_sheet ?? true);
        $expense->save();

        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>$expense->name.($expense->visible_on_trip_sheet ? " will now show on trip sheets." : " is now hidden from trip sheets.")
        ]);
    }

    /**
     * Flip whether trip expenses using this expense raise a supplier Bill.
     * Non-billable ones stay a trip cost only (see TripExpenseJournalService).
     * Available even when Sage is active or the expense is locked - it is a
     * Gonyeti-only posting flag.
     */
    public function toggleBillable($id)
    {
        $expense = Expense::find($id);
        if (!$expense) {
            return;
        }
        if ($expense->is_locked) {
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>$expense->name." is a core system expense and always stays billable."
            ]);
            return;
        }
        $expense->billable = !($expense->billable ?? true);
        $expense->save();

        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>$expense->name.($expense->billable ? " is now billable - trip expenses will raise a bill." : " is now non-billable - trip expenses stay a trip cost, no bill.")
        ]);
    }

    public function update()
    {
        if ($this->expense_id) {
            try{
            $expense = Expense::find($this->expense_id);
            if ($expense->is_locked) {
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'error',
                    'message'=>"This expense is a core system expense required by the application - use \"Resolve Default Expenses\" to fix it instead of editing directly."
                ]);
                return;
            }
            $expense->user_id = Auth::user()->id;
            $expense->account_id = $this->account_id;
            $expense->payment_method_id = $this->payment_method_id;
            $expense->amount = $this->amount;
            if (isset($this->currency_id) && $this->currency_id  != "" ) {
                $expense->currency_id = $this->currency_id;
            }
           
            $expense->name = $this->name;
            $expense->type = $this->type;
            $expense->tax_id = $this->tax_id;
            $expense->item_type = 'Non Inventory';
            $expense->visible_on_trip_sheet = (bool) $this->visible_on_trip_sheet;
            $expense->billable = (bool) $this->billable;
            $expense->frequency = $this->frequency;
            $expense->description = $this->description;
            $expense->status = $this->status;
            $expense->update();

            $this->dispatchBrowserEvent('hide-expenseEditModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Expense Updated Successfully!!")
            ]);
            }
            catch(\Exception $e){
            $this->dispatchBrowserEvent('hide-expenseEditModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("Something goes wrong while updating expenses!!")
            ]);
        }
        }
    }


    /** Archive an expense: hide from the list, show under Archived Expenses. */
    public function archive($id)
    {
        $expense = Expense::find($id);
        if ($expense) {
            $expense->archive = 1;
            $expense->status  = 0;
            $expense->save();
            $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Expense archived.')]);
        }
    }

    public function render()
    {
        if (filled($this->search)) {
            return view('livewire.expenses.index',[
                'expenses' => Expense::query()->with('currency','account','tax','product','product.sageMapping','sageMapping')
                ->where('archive', 0)
                ->where(function ($q) {
                    $q->where('name','like', '%'.$this->search.'%')
                    ->orWhere('type','like', '%'.$this->search.'%')
                    ->orWhere('amount','like', '%'.$this->search.'%')
                    ->orWhere('frequency','like', '%'.$this->search.'%')
                    ->orWhere('description','like', '%'.$this->search.'%')
                    ->orWhereHas('currency', function ($query) {
                        return $query->where('name', 'like', '%'.$this->search.'%');
                    })
                    ->orWhereHas('account', function ($query) {
                        return $query->where('name', 'like', '%'.$this->search.'%');
                    });
                })
                ->orderBy('name','asc')->paginate(10),
            ]);

        }else{
            return view('livewire.expenses.index',[
                'expenses' => Expense::with('currency','account','tax','product')->where('archive', 0)->orderBy('name','asc')->paginate(10)
            ]);
        }
    }
}
