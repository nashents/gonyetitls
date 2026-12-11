<?php

namespace App\Http\Livewire\Bills;


use App\Exports\BillsExport;
use App\Imports\BillsImport;
use App\Services\EditAuthorizationService;
use App\Services\Accounting\VendorPrepaymentService;
use App\Models\Account;
use App\Models\Asset;
use App\Models\BankAccount;
use App\Models\Bill;
use App\Models\BillExpense;
use App\Models\BillPayment;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Denomination;
use App\Models\Document;
use App\Models\Driver;
use App\Models\Horse;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\Trailer;
use App\Models\TransactionType;
use App\Models\Transporter;
use App\Models\Trip;
use App\Models\Vehicle;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Excel;
use Maatwebsite\Excel\Facades\Excel as ExcelFacade;
use Maatwebsite\Excel\Validators\ValidationException as ExcelValidationException;

class Index extends Component
{

    use WithFileUploads;

    use WithPagination;
    use \App\Http\Livewire\Concerns\DashboardDrillDown;
    use \App\Http\Livewire\Concerns\FiltersAuthStatus;
    protected $paginationTheme = 'bootstrap';

    // Bulk Bill Payments window (Bills\BulkPayments) - refresh balances/statuses after a run.
    protected $listeners = ['billsPaid' => '$refresh'];
    public $search;
    protected $queryString = ['search'];
    public $from;
    public $to;
    public $tax_status = "all";
    public $bank_accounts;
    public $bank_account_id;
    public $currencies;
    public $currency_id;
    public $selectedCurrency;
    public $payment_type;
    public $vehicles;
    public $vehicle_id;
    public $drivers;
    public $driver_id;
    public $horses;
    public $horse_id;
    public $trailers;
    public $trailer_id;
    public $customers;
    public $customer_id;
    public $assets;
    public $asset_id;

    // Fleet filter: pick a type, then one unit of that type. Maps onto
    // horse_id / trailer_id / vehicle_id / asset_id (what the query + export use).
    public $fleet_type = '';
    public $fleet_unit_id = '';
    public const FLEET_TYPES = ['horse' => 'Horse', 'trailer' => 'Trailer', 'vehicle' => 'Vehicle', 'asset' => 'Asset'];

    // Expense account filters (Bill::scopeChargedTo).
    public $bill_account_id = '';
    public $bill_account_type_id = '';
    public $billAccounts;
    public $billAccountTypes;
    public $transporters;
    public $transporter_id;
    public $trips;
    public $trip;
    public $trip_id;
    public $drawdown_bill_balance;
    public $amount_paid;
    public $drawdown_amount;
    public $bill_drawdown_current_balance;
    public $bill_drawdown_balance;
    public $payment_drawdown_balance;
    public $selectedVendorAccount;
    public $selectedVendor;
    public $importFile;
    private $bills;
    public $bill;
    public $selectedBill;
    public $unpaid_bills;
    public $account_payments;
    public $bill_id;
    public $bill_balance;
    public $bill_currency;
    public $bill_filter;
    public $selected_currency;
    public $selected_vendor;
    public $selected_bill;
    public $vendors;
    public $last_payment;
    // Payment - Bill Matching lines: [key, payment_id, bill_id (bill id or "j<journal id>"), amount]
    public $allocations = [];
    public $pop;
    public $reference_code;
    public $transaction_types;
    public $transaction_type_id;
    public $transaction_category;
    public $name;
    public $denomination;
    public $denomination_qty;
    public $surname;
    public $notes;
    public $user_id;
    public $vendor_id;
    public $amount;
    public $current_balance;
    public $mode_of_payment;
    public $accounts;
    public $account_id;
    public $company;
    public $filters;
    public $date;
    public $inputs = [];
    public $i = 1;
    public $n = 1;
    public $range;
    public $authorization;
    public $status;



    public $exchange_amount;
    public $exchange_rate;

    public $selectedRows = [];
    public $selectPageRows = false;
    public $editAuthorizationReason;

    public function updatedSelectPageRows($value)
    {
        if ($value) {
            $this->selectedRows = $this->filteredBillsQuery()
                ->orderByDesc($this->bill_filter)
                ->forPage($this->page ?: 1, 10)
                ->pluck('id')
                ->map(function ($id) {
                    return (string) $id;
                });
        } else {
            $this->reset(['selectedRows', 'selectPageRows']);
        }
    }

    public function showBulkRequestEdit()
    {
        $this->editAuthorizationReason = null;
        $this->dispatchBrowserEvent('show-bulkEditAuthorizationRequestModal');
    }

    public function submitBulkEditAuthorizationRequest()
    {
        $this->validate([
            'editAuthorizationReason' => 'required|string|max:1000',
        ], [
            'editAuthorizationReason.required' => 'Please give a reason for requesting edit access.',
        ]);

        $bills = Bill::whereIn('id', $this->selectedRows)->where('authorization', 'approved')->get();

        $result = app(EditAuthorizationService::class)->requestEditBatch($bills, Auth::user(), $this->editAuthorizationReason);

        $message = count($result['created']).' bill(s) sent for edit authorization.';
        if ($result['skipped']->isNotEmpty()) {
            $message .= ' '.count($result['skipped']).' skipped (already have a pending request).';
        }

        $this->dispatchBrowserEvent('hide-bulkEditAuthorizationRequestModal');
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => $message,
        ]);

        $this->reset(['selectedRows', 'selectPageRows', 'editAuthorizationReason']);
    }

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
   

    public function updated($value){
        $this->validateOnly($value);
    }
    protected $rules = [
        'account_id' => 'required',
    ];

    private function resetInputFields(){
        $this->payment_type = '';
         
    }

    private function recalculateBills(){
        $bills = Bill::where('trip_id',"!=", Null)
                        ->where('transporter_id','!=', Null)
                        ->where('status','!=','Paid')->get();

        if ((isset($bills) && $bills->count()>0)) {
                foreach ($bills as $bill) {
                    if (Auth::user()->employee->company->offloading_details == TRUE) {
                        $delivery_note = $bill->trip->delivery_note;
                        $bill->total = $delivery_note->transporter_offloaded_freight; 
                    }
                }
        }
    }


    public function exportBillsCSV(Excel $excel){
        return $excel->download(new BillsExport($this->from, $this->to, $this->filters, $this->search), 'bills_' .time().'.csv', Excel::CSV);
    }
    public function exportBillsPDF(Excel $excel){
        return $excel->download(new BillsExport($this->from, $this->to, $this->filters, $this->search), 'bills_' .time().'.pdf', Excel::DOMPDF);
    }
    public function exportBillsExcel(Excel $excel){
        return $excel->download(new BillsExport($this->from, $this->to, $this->filters, $this->search), 'bills_' .time().'.xlsx');
    }

   // In your Livewire component

  

    public function importBills()
    {
        $this->validate([
            'importFile' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $import = new BillsImport($this->company);
            ExcelFacade::import($import, $this->importFile);

            $this->importFile = null;
            session()->flash('success', \App\Support\Localization::msg('Bills imported successfully!'));

        } catch (ExcelValidationException $e) {
            $lines = [];
            foreach ($e->failures() as $failure) {
                $lines[] = "Row {$failure->row()}: " . implode(', ', $failure->errors());
            }
            session()->flash('error', implode(' | ', $lines));
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }

        return redirect(request()->header('Referer'));
    }

    public function mount(){

      $this->status = request()->query('status');
        $this->range = request()->query('range');
        $this->authorization = request()->query('authorization');
        $this->auth_status = in_array($this->authorization, ['pending', 'approved', 'rejected'], true) ? $this->authorization : '';
        $this->company = Auth::user()->employee->company;
        $this->resetPage();
        $this->recalculateBills();
        $this->bill_filter = "created_at";
        $this->currencies = Currency::orderBy('name','asc')->get();
        $this->drivers = Driver::query()
        ->join('employees', 'employees.id', '=', 'drivers.employee_id')
        ->select('drivers.*')          // important so you still get Driver models
        ->with('employee')             // eager load relationship
        ->orderBy('employees.name', 'asc')
        ->orderBy('employees.surname', 'asc')
        ->get();
        $this->assets = Asset::query()
        ->join('products', 'products.id', '=', 'assets.product_id')
        ->select('assets.*')
        ->with(['product.brand'])
        ->orderBy('products.name', 'asc')
        ->get();
        $this->customers = Customer::orderBy('name','asc')->get();
        $this->transporters = Transporter::orderBy('name','asc')->get();
        $this->trips = Trip::with('customer','horse','trailers','vehicle','loading_point','offloading_point')->whereYear('start_date',date('Y'))->orderBy('start_date','desc')->get();
        $this->horses = Horse::orderByIdentifier('asc')->get();
        $this->vehicles = Vehicle::orderByIdentifier('asc')->get();
        $this->trailers = Trailer::orderByIdentifier('asc')->get();
        $this->transaction_type_id = TransactionType::where('name','Withdrawal')->first()->id;
        $this->bank_accounts = BankAccount::orderBy('name','asc')->get()->sortBy('account_name');
        $this->accounts = Account::active()->where('account_type_id',1)->orderBy('name','asc')->get();
        $this->loadBillAccounts();
        $this->transaction_category = "Bills";
        $this->tax_status = "all";
        $this->vendors = Vendor::orderBy('name','asc')->get();
        $this->resetAllocations();
    
    }
 

      public function updatedSelectedVendor($id){
        if (!is_null($id)) {
            $this->selectedVendor = $id;
            $this->selected_vendor = Vendor::find($id);
        } 
        $this->resetAllocations();
    }
    public function updatedSelectedCurrency($id){
        if (!is_null($id)) {
         
            $this->selected_currency = Currency::find($id);
        } 
        $this->resetAllocations();
    }

    public function updatedSelectedVendorAccount($id){
        if (!is_null($id)) {
            $this->selectedVendorAccount = $id;
            $account = Account::find($id);
            $currency_id = $account->currency_id;
           

            $this->account_payments = Payment::where('vendor_account_id',$id)
            ->where('drawdown_balance','>',0)
            ->orderBy('created_at','desc')->get();
        } 
    }


    public function receiptNumber(){

        $initials = "";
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
    
        $receipt = Receipt::orderBy('id','desc')->first();
    
        if (!$receipt) {
            $receipt_number =  $initials .'R'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $receipt->id + 1;
            $receipt_number =  $initials .'R'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }
    
        return  $receipt_number;
    
    
    }
    public function paymentNumber(){

     $initials = "";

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
    
        $payment = Payment::orderBy('id','desc')->first();
    
        if (!$payment) {
            $payment_number =  $initials .'P'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $payment->id + 1;
            $payment_number =  $initials .'P'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }
    
        return  $payment_number;
    
    
    }

        public function updatedSelectedBill($id){
            if (!is_null($id)) {
                $this->selectedBill = $id;
                $this->bill = Bill::find($id);
                $this->bill_drawdown_balance = $this->bill->balance;
            }
        }

   
    protected function resetAllocations(): void
    {
        $this->allocations = [];
        $this->addAllocation();
    }

    public function addAllocation(){
        $this->allocations[] = ['key' => uniqid(), 'payment_id' => '', 'bill_id' => '', 'amount' => ''];
    }

    public function removeAllocation($index){
        unset($this->allocations[$index]);
        $this->allocations = array_values($this->allocations);
    }

    /**
     * Picking the payment or the bill/journal on a line fills in the most
     * that pairing can take, after the other lines.
     */
    public function updatedAllocations($value, $key){
        [$index, $field] = array_pad(explode('.', $key), 2, null);

        if (! in_array($field, ['payment_id', 'bill_id'], true) || ! isset($this->allocations[$index])) {
            return;
        }

        $line = $this->allocations[$index];

        if (blank($line['payment_id']) || blank($line['bill_id'])) {
            return;
        }

        $others = collect($this->allocations)->except($index)->filter(fn ($other) => is_numeric($other['amount'] ?? null));

        $prepayment = app(VendorPrepaymentService::class)
            ->prepayments((int) $this->selectedVendor, (int) $this->selectedCurrency)
            ->first(fn ($prepayment) => (int) $prepayment->payment->id === (int) $line['payment_id']);

        // The target is a bill id, or "j<id>" for a credit suppliers journal (e.g. opening balance)
        $journalId = VendorPrepaymentService::journalTarget($line['bill_id']);
        $target_balance = $journalId
            ? optional(\App\Models\SupplierJournal::find($journalId))->outstandingAmount()
            : optional(Bill::find($line['bill_id']))->balance;

        if (! $prepayment || $target_balance === null) {
            return;
        }

        $left_on_payment = $prepayment->available - $others->where('payment_id', $line['payment_id'])->sum('amount');
        $left_on_target = (float) $target_balance - $others->where('bill_id', $line['bill_id'])->sum('amount');

        $this->allocations[$index]['amount'] = max(round(min($left_on_payment, $left_on_target), 2), 0);
    }

    /**
     * Payment - Bill Matching: applies vendor prepayments to bills or to
     * credit suppliers journals exactly as paired on the lines.
     */
    public function drawdownPayments(){

        $lines = collect($this->allocations)
            ->reject(fn ($line) => blank($line['payment_id'] ?? null) && blank($line['bill_id'] ?? null) && blank($line['amount'] ?? null))
            ->values()
            ->all();

        if (blank($this->selectedVendor) || blank($this->selectedCurrency) || empty($lines)) {
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("Add at least one line saying which payment pays which bill.")
            ]);
            return;
        }

        try {
            $result = app(VendorPrepaymentService::class)->allocate(
                (int) $this->selectedVendor,
                (int) $this->selectedCurrency,
                $lines
            );
        } catch (\RuntimeException $e) {
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>$e->getMessage()
            ]);
            return;
        }

        $this->resetAllocations();

        $symbol = $this->selected_currency ? $this->selected_currency->symbol : "";

        $this->dispatchBrowserEvent('hide-paymentDrawdownModal');
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>$symbol.number_format($result['applied'],2)." applied to ".$result['documents']." bill(s)/journal(s) successfully!!"
        ]);
    }

    public function showPayment($id){
        $this->bill_id = $id ;
        $this->bill = Bill::find($id);
        $this->name = Auth::user()->name;
        $this->surname = Auth::user()->surname;
        $this->selectedCurrency = $this->bill->currency_id;
        $this->bill_currency = $this->bill->currency;
        $this->bill_balance = $this->bill->balance;
        $this->current_balance = $this->bill_balance - $this->amount;
        $this->dispatchBrowserEvent('show-paymentModal');
    }

    public function recordPayment(){

        DB::transaction(function () {

            $account = Account::find($this->account_id);
            $current_balance = $account->balance;

            if (isset($current_balance)) {
           
                if ($current_balance >= $this->amount ) {
                    $payment = new Payment;
                    $payment->company_id = Auth::user()->employee->company ? Auth::user()->employee->company->id : "";
                    $payment->vendor_id = $this->bill->vendor_id;
                    $payment->transporter_id = $this->bill->transporter_id;
                    $payment->container_id = $this->bill->container_id;
                    $payment->top_up_id = $this->bill->top_up_id;
                    $payment->trip_id = $this->bill->trip_id;
                    $payment->bill_id = $this->bill->id;
                    $payment->transaction_type_id = $this->transaction_type_id;
                    $payment->movement = "Dbt";
                    $payment->description =  $this->bill->notes;
                    $payment->user_id = Auth::user()->id;
                    $payment->currency_id = $this->bill->currency_id;
                    $payment->payment_number = $this->paymentNumber();   
                    $payment->name = $this->name;
                    $payment->surname = $this->surname;
                    $payment->notes = $this->notes;
                    $payment->category = "Bill";
                    $payment->mode_of_payment = $this->mode_of_payment;
                    $payment->reference_code = $this->reference_code;
                    $payment->bank_account_id = $this->bank_account_id;
                    $payment->account_id = $this->account_id;
                    $payment->amount = $this->amount;
                    $payment->exchange_rate = $this->exchange_rate;
                    $payment->exchange_amount = $this->exchange_amount;
                    if (is_numeric($this->bill->balance) && is_numeric($this->amount)) {
                        $this->current_balance = $this->bill->balance - $this->amount;
                    }
                    $payment->balance = $this->current_balance;
        $payment->date = $this->date;
        $payment->save();

        $bill_payment = new BillPayment;
        $bill_payment->vendor_id = $this->bill->vendor_id;
        $bill_payment->bill_id = $this->bill->id;
        $bill_payment->payment_id = $payment->id;
        $bill_payment->source = 'direct';
        $bill_payment->currency_id = $this->bill->currency_id;
        $bill_payment->amount = $this->amount;
        $bill_payment->save();  

        $account->balance = $current_balance - $this->amount;
        $account->update();

        if(isset($this->pop)){
            $file = $this->pop;
            // get file with ext
            $fileNameWithExt = $file->getClientOriginalName();
            //get filename
            $filename = pathinfo($fileNameWithExt, PATHINFO_FILENAME);
            //get extention
            $extention = $file->getClientOriginalExtension();
            //file name to store
            $fileNameToStore = $filename.'_'.time().'.'.$extention;
            $file->storeAs('/documents', $fileNameToStore, 'my_files');

                    $document = new Document;
        $document->payment_id = $payment->id;
        $document->category = 'payment';
        $document->title = "Proof Of Payment";
        if (isset( $fileNameToStore)) {
             $document->filename = $fileNameToStore;
        }
        if(isset($this->expires_at)){
            $document->expires_at = Carbon::create($this->expires_at)->toDateTimeString();
            $today = now()->toDateTimeString();
            $expire = Carbon::create($this->expires_at)->toDateTimeString();
            if ($today <=  $expire) {
                $document->status = 1;
            }else{
                $document->status = 0;
            }
        }else {
        $document->status = 1;
        }
        $document->save();
  

        }

        $bill = Bill::find($this->bill->id);
        $bill->balance = $this->current_balance;
        if ($this->current_balance <= 0) {
            $bill->status = "Paid";
        }else {
            $bill->status = "Partial";
        }
        $bill->update();

        if ($this->denomination) {
            foreach ($this->denomination as $key => $value) {
                $denomination = new Denomination;
                $denomination->payment_id = $payment->id;
                if (isset($this->denomination[$key])) {
                    $denomination->denomination = $this->denomination[$key];
                }
              if (isset($this->denomination_qty[$key])) {
                $denomination->quantity =  $this->denomination_qty[$key];
              }
               
                $denomination->save();
            }
        }



        $this->dispatchBrowserEvent('hide-paymentModal');
        
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Payment Recorded Successfully!!")
        ]);
        return redirect()->route('payments.index');
              # code...
            } else {

         $this->dispatchBrowserEvent('hide-paymentModal');
         $this->dispatchBrowserEvent('alert',[
            'type'=>'error',
            'message'=>\App\Support\Localization::msg("Transaction failed, amount to pay exceeds account floating balance!!")
        ]);
                # code...
            }
        }

    });
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedFleetType()
    {
        $this->fleet_unit_id = '';
        $this->applyFleetFilter();
    }

    public function updatedFleetUnitId()
    {
        $this->applyFleetFilter();
    }

    private function applyFleetFilter(): void
    {
        $this->horse_id = $this->trailer_id = $this->vehicle_id = $this->asset_id = '';
        if (filled($this->fleet_unit_id) && isset(self::FLEET_TYPES[$this->fleet_type])) {
            $this->{$this->fleet_type.'_id'} = $this->fleet_unit_id;
        }
        $this->resetPage();
    }

    /** Units listed in the second fleet dropdown for the chosen type. */
    public function getFleetUnitsProperty()
    {
        return match ($this->fleet_type) {
            'horse'   => $this->horses->map(fn ($h) => ['id' => $h->id, 'label' => $h->identifier_label]),
            'trailer' => $this->trailers->map(fn ($t) => ['id' => $t->id, 'label' => $t->identifier_label]),
            'vehicle' => $this->vehicles->map(fn ($v) => ['id' => $v->id, 'label' => $v->identifier_label]),
            'asset'   => $this->assets->map(fn ($a) => ['id' => $a->id, 'label' => trim($a->asset_number.' '.optional($a->product)->name)]),
            default   => collect(),
        };
    }

    public function updatedBillAccountTypeId()
    {
        // Keep the account only if it belongs to the newly picked type.
        if (filled($this->bill_account_id) && filled($this->bill_account_type_id)
            && !$this->billAccounts->where('id', (int) $this->bill_account_id)->where('account_type_id', (int) $this->bill_account_type_id)->count()) {
            $this->bill_account_id = '';
        }
        $this->resetPage();
    }

    public function updatedBillAccountId()
    {
        $this->resetPage();
    }

    /** Accounts actually charged on bills (line, expense type or header), for the filter dropdowns. */
    private function loadBillAccounts(): void
    {
        $ids = \App\Models\BillExpense::whereNotNull('account_id')->distinct()->pluck('account_id')
            ->merge(\App\Models\Expense::whereIn('id', \App\Models\BillExpense::whereNull('account_id')->whereNotNull('expense_id')->distinct()->pluck('expense_id'))->pluck('account_id'))
            ->merge(Bill::whereNotNull('account_id')->distinct()->pluck('account_id'))
            ->filter()->unique()->values();

        $this->billAccounts = Account::whereIn('id', $ids)->with('account_type:id,name')
            ->orderBy('name')->get(['id', 'name', 'account_type_id']);
        $this->billAccountTypes = \App\Models\AccountType::whereIn('id', $this->billAccounts->pluck('account_type_id')->filter()->unique())->orderBy('name')->get(['id', 'name']);
    }


    /** Why the selected bill can't be deleted on its own (raised from a source document), else null. */
    public $delete_block_reason;

    public function delete($id){
        $this->bill_id = $id;
        $this->selected_bill = Bill::find($id);
        $this->delete_block_reason = $this->selected_bill
            ? app(\App\Services\Accounting\BillDeletionService::class)->sourceBlockReason($this->selected_bill)
            : null;
         $this->dispatchBrowserEvent('show-deleteModal');
        
    }

    public function destroy(){

        $bill = Bill::findOrFail($this->bill_id);

        try {
            app(\App\Services\Accounting\BillDeletionService::class)
                ->delete($bill, Auth::id());
        } catch (\RuntimeException $e) {
            $this->dispatchBrowserEvent('hide-deleteModal');
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => $e->getMessage()]);
            return;
        }

        $this->dispatchBrowserEvent('hide-deleteModal');
        $this->dispatchBrowserEvent('alert',[
        'type'=>'success',
        'message'=>\App\Support\Localization::msg("Bill Deleted and related transactions reversed Successfully!!")
        ]);
    }

    public function getUnpostedBillsCountProperty()
    {
        return app(\App\Services\Accounting\LedgerBackfillService::class)->missingBillsQuery()->count();
    }

    /**
     * Posts every approved, to-be-paid bill with no JournalEntry yet - the
     * same query/logic as `php artisan ledger:backfill`, just triggered
     * from the list page instead of the CLI.
     */
    public function bulkPostToLedger()
    {
        $result = app(\App\Services\Accounting\LedgerBackfillService::class)->runBills();
        $posted = count($result['posted']);
        $errors = count($result['errors']);

        $this->dispatchBrowserEvent('alert', [
            'type'    => $errors > 0 ? 'warning' : 'success',
            'message' => "Posted {$posted} of {$result['total']} bill(s) to the ledger."
                . ($errors > 0 ? " {$errors} failed - see logs." : ''),
        ]);
    }

    /**
     * One-off data fix for foreign-currency bills whose header exchange_amount
     * doesn't match exchange_rate * total (e.g. edited after the rate
     * changed), plus any bill_expenses whose own exchange_amount is stale
     * against exchange_rate * subtotal_incl. Mirrors Trips::fixForexAmounts().
     */
    public function fixForexAmounts()
    {
        if (!Auth::user()->is_admin()) {
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'danger',
                'message' => \App\Support\Localization::msg('You are not authorized to run this fix.'),
            ]);
            return;
        }

        $baseCurrencyId = $this->company->currency_id;

        $bills = Bill::query()
            ->whereNotNull('currency_id')
            ->where('currency_id', '!=', $baseCurrencyId)
            ->whereNotNull('exchange_rate')
            ->get(['id', 'currency_id', 'total', 'exchange_rate', 'exchange_amount']);

        $fixed = 0;
        $expensesFixed = 0;

        foreach ($bills as $bill) {
            $rate = is_numeric($bill->exchange_rate) ? (float) $bill->exchange_rate : null;

            if (!$rate || $rate <= 0) {
                continue;
            }

            if (is_numeric($bill->total) && (float) $bill->total > 0) {
                $correct = round($rate * (float) $bill->total, 2);
                $current = is_numeric($bill->exchange_amount) ? round((float) $bill->exchange_amount, 2) : null;

                if ($current !== $correct) {
                    $bill->exchange_amount = $correct;
                    $bill->save();
                    $fixed++;
                }
            }

            $expenses = BillExpense::where('bill_id', $bill->id)->get(['id', 'subtotal_incl', 'exchange_amount']);

            foreach ($expenses as $expense) {
                if (!is_numeric($expense->subtotal_incl) || (float) $expense->subtotal_incl <= 0) {
                    continue;
                }

                $correctExpense = round($rate * (float) $expense->subtotal_incl, 2);
                $currentExpense = is_numeric($expense->exchange_amount) ? round((float) $expense->exchange_amount, 2) : null;

                if ($currentExpense !== $correctExpense) {
                    $expense->exchange_amount = $correctExpense;
                    $expense->exchange_rate = $rate;
                    $expense->save();
                    $expensesFixed++;
                }
            }
        }

        $this->dispatchBrowserEvent('alert', [
            'type'    => ($fixed || $expensesFixed) ? 'success' : 'info',
            'message' => ($fixed || $expensesFixed)
                ? "Fixed forex amounts on {$fixed} bill(s) and {$expensesFixed} bill expense(s)."
                : 'No bills needed a forex amount fix.',
        ]);
    }

    /**
     * Manually push an approved bill to the general ledger. Covers bills
     * that were approved without ever triggering BillObserver (e.g. bills
     * created already-approved in one save, which never fire an
     * isDirty('authorization') transition) - the same gap the ledger
     * backfill command closes for historical records.
     */
    public function postToLedger($id)
    {
        $bill = Bill::find($id);
        if (! $bill) {
            return;
        }

        // Transporter payment bills post when their trip is Offloaded.
        if ($bill->category === \App\Services\Accounting\TransporterPaymentBillService::CATEGORY && $bill->trip) {
            if ($bill->trip->trip_status !== 'Offloaded') {
                $this->dispatchBrowserEvent('alert', [
                    'type'    => 'error',
                    'message' => \App\Support\Localization::msg('Not posted - trip :p1 is :p2. The transporter payment posts when the trip is Offloaded.', ['p1' => $bill->trip->trip_number, 'p2' => $bill->trip->trip_status]),
                ]);
                return;
            }
            $warning = null;
            app(\App\Services\Accounting\TransporterPaymentBillService::class)->syncTrip($bill->trip, $warning);
            $this->dispatchBrowserEvent('alert', [
                'type'    => $warning ? 'error' : 'success',
                'message' => $warning ?: 'Transporter payment bill posted to the general ledger.',
            ]);
            return;
        }

        if (strcasecmp((string) $bill->authorization, 'approved') !== 0) {
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'warning',
                'message' => \App\Support\Localization::msg('Only authorized (approved) bills can be posted to the ledger.'),
            ]);
            return;
        }

        try {
            app(\App\Services\Accounting\BillJournalService::class)->post($bill);
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'success',
                'message' => \App\Support\Localization::msg('Bill posted to the general ledger.'),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Manual bill ledger post failed: ' . $e->getMessage());
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'error',
                'message' => 'Could not post this bill to the ledger: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * For a bill that was already posted, then edited afterward (e.g. a
     * corrected exchange_rate) - BillJournalService posts once and never
     * again, and editing a bill never touches the ledger at all, so the
     * original (now wrong) journal entry otherwise sits in the Trial
     * Balance forever. Reverses it and posts a fresh one from the bill's
     * current figures.
     */
    public function resyncLedger($id)
    {
        $bill = Bill::find($id);
        if (! $bill) {
            return;
        }

        try {
            // force: true - a manual, human-confirmed click should always
            // reverse+repost, not silently no-op via isUnchanged()'s
            // control-account-only check (see Bill::getIsLedgerOutOfSyncAttribute).
            app(\App\Services\Accounting\LedgerResyncService::class)->resyncBill($bill, null, force: true);
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'success',
                'message' => \App\Support\Localization::msg('Bill resynced to the general ledger.'),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Bill ledger resync failed: ' . $e->getMessage());
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'error',
                'message' => 'Could not resync this bill to the ledger: ' . $e->getMessage(),
            ]);
        }
    }

    protected function filteredBillsQuery()
    {
        $cur = Auth::user()->employee?->company?->currency_id;

        $base = Bill::query()
            ->with([
                'invoice','transporter','container','top_up','trip',
                'horse','driver','purchase','currency','payments',
                // add these if the relationships exist and you use them in search:
                'vehicle','trailer','ticket','vendor',
                'journal_entry.journal_entry_lines','bill_expenses',
            ]);

        // Dashboard drill-down: exactly the metric's bills (search still narrows)
        $drillDown = $this->dashboardMetricActive(Bill::class);

        if ($drillDown) {
            $this->applyDashboardMetric($base);
        } else {
            $base->where('to_be_paid', true);
        }

        if ($drillDown) {
            // no date window / status defaults
        } elseif ($this->status === 'unpaid') {
            $base->where('currency_id',$cur)->where('status', '!=', 'Paid');
        }
        else{
            // Date filter: use provided range, else current month — but skip the
            // default "this month" restriction while searching so matches outside
            // the current period aren't hidden.
            $base->when(
                filled($this->from) && filled($this->to),
                fn ($q) => $q->whereBetween($this->bill_filter, [
                    Carbon::parse($this->from)->startOfDay(),
                    Carbon::parse($this->to)->endOfDay(),
                ]),
                function ($q) {
                    if (! filled($this->search)) {
                        $q->whereMonth($this->bill_filter, now()->month)
                            ->whereYear($this->bill_filter, now()->year);
                    }
                }
            );
        }

        // Search filter (grouped to keep AND/OR logic correct)
        $base->when(filled($this->search), function ($q) {
            $term = '%'.$this->search.'%';

            $q->where(function ($qq) use ($term) {
                $qq->where('bill_number', 'like', $term)
                ->orWhere('status', 'like', $term)
                ->orWhere('bill_date', 'like', $term)
                ->orWhereHas('horse', function ($sub) use ($term) {
                    $sub->where('registration_number', 'like', $term);
                })
                ->orWhereHas('vehicle', function ($sub) use ($term) {
                    $sub->where('registration_number', 'like', $term);
                })
                ->orWhereHas('trailer', function ($sub) use ($term) {
                    $sub->where('registration_number', 'like', $term);
                })
                ->orWhereHas('driver', function ($sub) use ($term) {
                    $sub->whereHas('employee', function ($emp) use ($term) {
                        $emp->where(DB::raw("concat(name, ' ', surname)"), 'like', $term);
                    });
                })
                ->orWhereHas('ticket', function ($sub) use ($term) {
                    $sub->where('ticket_number', 'like', $term);
                })
                ->orWhereHas('trip', function ($sub) use ($term) {
                    $sub->where('trip_number', 'like', $term);
                })
                ->orWhereHas('currency', function ($sub) use ($term) {
                    $sub->where('name', 'like', $term);
                })
                ->orWhereHas('invoice', function ($sub) use ($term) {
                    $sub->where('invoice_number', 'like', $term);
                })
                ->orWhereHas('transporter', function ($sub) use ($term) {
                    $sub->where('name', 'like', $term);
                })
                ->orWhereHas('container', function ($sub) use ($term) {
                    $sub->where('name', 'like', $term);
                })
                ->orWhereHas('purchase', function ($sub) use ($term) {
                    $sub->where('purchase_number', 'like', $term);
                })
                // Fuel order / station top-up a bill was raised from (CEFO00017 etc.)
                ->orWhereHas('fuel', function ($sub) use ($term) {
                    $sub->where('order_number', 'like', $term);
                })
                ->orWhereHas('top_up', function ($sub) use ($term) {
                    $sub->where('order_number', 'like', $term);
                })
                ->orWhereHas('vendor', function ($sub) use ($term) {
                    $sub->where('name', 'like', $term);
                })
                ->orWhereHas('bill_expenses.account', function ($sub) use ($term) {
                    $sub->where('name', 'like', $term)
                        ->orWhereHas('account_type', function ($t) use ($term) {
                            $t->where('name', 'like', $term);
                        })
                        ->orWhereHas('account_type_group', function ($g) use ($term) {
                            $g->where('name', 'like', $term);
                        });
                });
            });
        });

        if ($drillDown) {
            return $base;
        }

        if ($this->customer_id != "") {
            $base->where('customer_id', $this->customer_id);
        }
        if ($this->transporter_id != "") {
            $base->where('transporter_id', $this->transporter_id);
        }
        if ($this->trip_id != "") {
            $base->where('trip_id', $this->trip_id);
        }
        if ($this->currency_id != "") {
            $base->where('currency_id', $this->currency_id);
        }
        if ($this->tax_status === 'taxed') {
            $base->whereNotNull('tax_amount')
                ->where('tax_amount', '!=', 0)
                ->where('tax_amount', '!=', '');
        }
        if ($this->tax_status === 'non-taxed') {
            $base->where(function ($q) {
                $q->whereNull('tax_amount')
                ->orWhere('tax_amount', 0)
                ->orWhere('tax_amount', '');
            });
        }

        if ($this->horse_id != "") {
            $base->where('horse_id', $this->horse_id);
        }
        if ($this->trailer_id != "") {
            $base->where('trailer_id', $this->trailer_id);
        }
        if ($this->vehicle_id != "") {
            $base->where('vehicle_id', $this->vehicle_id);
        }
        if ($this->asset_id != "") {
            $base->where('asset_id', $this->asset_id);
        }
        $base->chargedTo($this->bill_account_id, $this->bill_account_type_id);
        $this->applyAuthStatus($base);

        return $base;
    }

    public function render()
    {

        $this->filters = [
            'customer_id' => $this->customer_id,
            'transporter_id' => $this->transporter_id,
            'bill_filter' => $this->bill_filter,
            'tax_status' => $this->tax_status,
            'currency_id' => $this->currency_id,
            'horse_id' => $this->horse_id,
            'trailer_id' => $this->trailer_id,
            'asset_id' => $this->asset_id,
            'vehicle_id' => $this->vehicle_id,
            'trip_id' => $this->trip_id,
            'auth_status' => $this->auth_status,
            'bill_account_id' => $this->bill_account_id,
            'bill_account_type_id' => $this->bill_account_type_id,
        ];

        if ((isset($this->exchange_rate) && $this->exchange_rate > 0)  &&  ( isset($this->amount) && $this->amount > 0 )) {

            $this->exchange_amount = $this->exchange_rate * $this->amount;

        }

        $prepayments = collect();
        $credit_journals = collect();

        if (filled($this->selectedVendor) && filled($this->selectedCurrency)) {
        
            // Payment - Bill Matching: prepayments with funds left, and credit suppliers journals still owed
            $prepayments = app(VendorPrepaymentService::class)
                ->prepayments((int) $this->selectedVendor, (int) $this->selectedCurrency)
                ->filter(fn ($prepayment) => $prepayment->available > 0)
                ->values();
            $credit_journals = app(VendorPrepaymentService::class)
                ->openCreditJournals((int) $this->selectedVendor, (int) $this->selectedCurrency);

            $this->unpaid_bills = Bill::where('vendor_id',$this->selectedVendor)
                                        ->where('currency_id',$this->selectedCurrency)
                                        ->where('authorization','approved')
                                        ->where('status','!=','Paid')
                                        ->orderBy($this->bill_filter,'desc')->get();
        }

       
          if ((is_numeric($this->bill_balance) && $this->bill_balance > 0) && (is_numeric($this->amount))) {
            $this->current_balance = $this->bill_balance - $this->amount;
        }
        
          $bills = $this->filteredBillsQuery()
                ->orderByDesc($this->bill_filter)
                ->paginate(10);

            return view('livewire.bills.index', [
                'bills' => $bills,
                'prepayments' => $prepayments,
                'credit_journals' => $credit_journals,
                // What the matching lines add up to, per payment and per bill/journal
                'allocating' => [
                    'payments' => collect($this->allocations)->filter(fn ($line) => filled($line['payment_id'] ?? null) && is_numeric($line['amount'] ?? null))->groupBy('payment_id')->map(fn ($lines) => round($lines->sum('amount'), 2)),
                    'bills' => collect($this->allocations)->filter(fn ($line) => filled($line['bill_id'] ?? null) && is_numeric($line['amount'] ?? null))->groupBy('bill_id')->map(fn ($lines) => round($lines->sum('amount'), 2)),
                ],
            ]);

    }
}
