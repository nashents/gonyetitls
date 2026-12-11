<?php

namespace App\Http\Livewire\Purchases;

use App\Exports\PurchasesExport;
use App\Mail\PendingNotificationEmails;
use App\Models\Account;
use App\Models\AccountType;
use App\Models\Booking;
use App\Models\Category;
use App\Models\CategoryValue;
use App\Models\Contact;
use App\Models\Currency;
use App\Models\Document;
use App\Models\Employee;
use App\Models\ExchangeRate;
use App\Models\Expense;
use App\Models\Notification;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDocument;
use App\Models\PurchaseProduct;
use App\Models\Store;
use App\Models\Requisition;
use App\Models\Tax;
use App\Models\Vendor;
use App\Models\VendorType;
use App\Services\Sage\SageIntegration;
use App\Services\Sage\SageSyncService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Excel;

class Index extends Component
{
    use WithFileUploads;

    use WithPagination;
    use \App\Http\Livewire\Concerns\DashboardDrillDown;
    use \App\Http\Livewire\Concerns\FiltersAuthStatus;
    protected $paginationTheme = 'bootstrap';
    public $search;
    protected $queryString = ['search'];
    public $from;
    public $to;
    public $purchase_filter;

    
    public $purchase_number;
    private $purchases;
    public $purchase_id;
    public $purchase;
    public $currencies;
    public $selectedCurrency;
    public $employees;
    public $employee_id;
    public $selected_currency;
    public $currency_id;
    public $department;
    public $value = 0;
    public $description;
    public $date;
    public $purchase_order_products = [];

    public $exchange_rate;
    public $exchange_amount;
    public $attach_to;
    public $has_reason = false;

    // "Reason for Purchase Order" unticked: drop any booking/requisition already picked.
    public function updatedHasReason($value){
        if (!$value) {
            $this->clearPurchaseReason();
        }
    }

    // Switching Booking <-> Requisition clears the other choice.
    public function updatedAttachTo($value){
        if ($value !== 'Booking') {
            $this->booking_id = null;
        }
        if ($value !== 'Requisition') {
            $this->requisition_id = null;
        }
    }

    // Date range for the Booking / Requisition pickers; defaults to the current month.
    public $reason_from;
    public $reason_to;

    public function updatedReasonFrom(){
        $this->loadReasonOptions();
    }

    public function updatedReasonTo(){
        $this->loadReasonOptions();
    }

    /**
     * Open, approved bookings (job card not closed) and approved, not completed
     * PO requisitions within the date range. The currently linked booking /
     * requisition is always kept so editing an older PO still shows it.
     */
    private function loadReasonOptions(){
        $from = $this->reason_from ?: null;
        $to = $this->reason_to ?: null;
        if ($from && $to && $from > $to) {
            [$from, $to] = [$to, $from];
        }

        $this->bookings = Booking::where(function ($q) use ($from, $to) {
                $q->where(function ($q) use ($from, $to) {
                    $q->where('authorization', 'approved')->where('status', 1)
                        ->whereDoesntHave('ticket', fn ($t) => $t->where('status', 0))
                        ->when($from, fn ($q) => $q->whereDate('in_date', '>=', $from))
                        ->when($to, fn ($q) => $q->whereDate('in_date', '<=', $to));
                })->when($this->booking_id, fn ($q) => $q->orWhere('id', $this->booking_id));
            })->latest('in_date')->latest('id')->get();

        $this->requisitions = Requisition::where(function ($q) use ($from, $to) {
                $q->where(function ($q) use ($from, $to) {
                    $q->where('type', 'po_requisition')
                        ->where('authorization', 'approved')
                        ->where(fn ($q) => $q->where('is_completed', false)->orWhereNull('is_completed'))
                        ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
                        ->when($to, fn ($q) => $q->whereDate('date', '<=', $to));
                })->when($this->requisition_id, fn ($q) => $q->orWhere('id', $this->requisition_id));
            })->latest('date')->latest('id')->get();
    }

    private function clearPurchaseReason(){
        $this->attach_to = null;
        $this->booking_id = null;
        $this->requisition_id = null;
        $this->resetErrorBag(['booking_id', 'requisition_id']);
    }

    
    public $expense_accounts;
    public $item_account_id = [];          // per-line expense account (new lines) - only picked when the product has none
    public $current_item_account_id = [];  // per-line expense account (existing lines, edit)
    public $expenses;
    public $expense_id;

    public $payment_methods;
    public $vendor_id;
    // Built fresh in render() - kept out of public state so Livewire does not
    // serialise and re-query thousands of rows on every round trip
    protected $vendors;
    public $vendor_types;
    public $selectedVendorType;

    public $booking_id;
    public $bookings;
    public $requisition_id;
    public $requisitions;

    public $contact_name;
    public $contact_surname;
    public $contact_email;
    public $contact_phonenumber;
    public $name;
    public $phonenumber;
    public $worknumber;
    public $email;
    public $country;
    public $city;
    public $website;
    public $suburb;
    public $street_address;
    public $company;
    public $vendor;
    public $all_products = False;

    public $tax_rate = [];
    public $current_tax_rate = [];
    public $tax_amount;

    protected $products;
    public $selectedProduct = [];
    public $stores;
    public $selectedStore = [];        // per-line store (new lines, create + edit)
    public $selectedCurrentStore = []; // per-line store for existing lines (edit)
    public $payment_method_id = [];
    public $selectedCurrentProduct = [];
    public $tax_accounts;
    public $selectedTax = [];
    public $selectedCurrentTax = [];
    public $qty = [];
    public $current_qty = [];
    public $current_payment_method_id = [];
    public $amount  = [];
    public $current_amount = [];
    public $total;
    public $subtotal;
    public $subtotal_incl;
    public $account_types;
    public $income_accounts;
    public $status;
    public $purchase_product;

    public $inputs = [];
    public $i = 1;
    public $n = 1;

    public function add($i)
    {
        $i = $i + 1;
        $this->i = $i;
        array_push($this->inputs ,$i);
    }
    private function resetInputFields(){
        $this->title = '';
        $this->file = '';
        $this->date = '';
        $this->selectedCurrency = '';
        $this->vendor_id = '';
        $this->inputs = [];
        $this->current_amount = [];
    }

    public function remove($i)
    {
        // Clear the removed line's data too - otherwise it still gets
        // validated and saved even though it's gone from the form
        $line = $this->inputs[$i] ?? null;
        unset($this->inputs[$i]);
        if (!is_null($line)) {
            $this->forgetLine($line);
        }
    }

    protected function forgetLine($line): void
    {
        foreach (['selectedProduct', 'selectedStore', 'item_account_id', 'qty', 'amount', 'payment_method_id', 'tax_rate', 'selectedTax'] as $field) {
            if (is_array($this->{$field})) {
                unset($this->{$field}[$line]);
            }
        }
    }

    /**
     * Only lines still on the form: row 0 plus the added rows on create,
     * just the added rows on edit (existing lines are the current_* ones).
     */
    protected function pruneRemovedLines(bool $includeFirstRow): void
    {
        $live = array_map('strval', array_values($this->inputs));
        if ($includeFirstRow) {
            $live[] = '0';
        }

        foreach (array_keys((array) $this->selectedProduct) as $line) {
            if (!in_array((string) $line, $live, true)) {
                $this->forgetLine($line);
            }
        }
    }

    /**
     * "8,66" -> "8.66", "1,200.50" -> "1200.50", "1 200" -> "1200" - a
     * decimal comma or thousands separators shouldn't make a value invalid.
     */
    public static function normalizeNumber($value)
    {
        if (!is_string($value)) {
            return $value;
        }

        $v = str_replace([' ', "\u{00A0}"], '', trim($value));

        if (preg_match('/^-?\d{1,3}(,\d{3})+(\.\d+)?$/', $v)) {
            $v = str_replace(',', '', $v);          // thousands separators
        } elseif (preg_match('/^-?\d+,\d+$/', $v)) {
            $v = str_replace(',', '.', $v);         // decimal comma
        }

        return $v;
    }

    protected function normalizeLineNumbers(): void
    {
        foreach (['qty', 'amount', 'current_qty', 'current_amount'] as $field) {
            if (is_array($this->{$field})) {
                foreach ($this->{$field} as $key => $value) {
                    $this->{$field}[$key] = self::normalizeNumber($value);
                }
            }
        }
    }

    public $title;
    public $file;
    public $expires_at;

    public $documentInputs = [];
    public $m = 1;
    public $o = 1;

    public function documentsAdd($m)
    {
        $m = $m + 1;
        $this->m = $m;
        array_push($this->documentInputs ,$m);
    }

    public function documentsRemove($m)
    {
        unset($this->documentInputs[$m]);
    }

    public function exportPurchasesCSV(Excel $excel){
        return $excel->download(new PurchasesExport($this->from, $this->to, $this->purchase_filter, $this->department,  $this->search, $this->auth_status), 'purchase_orders' .time().'.csv', Excel::CSV);
    }
    public function exportPurchasesPDF(Excel $excel){
        return $excel->download(new PurchasesExport($this->from, $this->to, $this->purchase_filter,$this->department,  $this->search, $this->auth_status), 'purchase_orders' .time().'.pdf', Excel::DOMPDF);
    }
    public function exportPurchasesExcel(Excel $excel){
        return $excel->download(new PurchasesExport($this->from, $this->to, $this->purchase_filter, $this->department, $this->search, $this->auth_status), 'purchase_orders' .time().'.xlsx');
    }

    public function vendorNumber(){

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

            $last_vendor_id = Vendor::latest()->pluck('id')->first();

        if (!$last_vendor_id) {
            $vendor_number =  $initials .'V'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $vendor_number = $last_vendor_id + 1;
            $vendor_number =  $initials .'V'. str_pad($vendor_number, 5, "0", STR_PAD_LEFT);
        }

        return  $vendor_number;


    }

    public function storeVendor(){

        $vendor = new Vendor;
        $vendor->user_id = Auth::user()->id;
        $vendor->vendor_number = $this->vendorNumber();
        $vendor->name = $this->name;
        $vendor->email = $this->email;
        $vendor->phonenumber = $this->phonenumber;
        $vendor->currency_id = $this->currency_id ? $this->currency_id : NULL;
        $vendor->worknumber = $this->worknumber;
        $vendor->website = $this->website;
        $vendor->country = $this->country;
        $vendor->city = $this->city;
        $vendor->suburb = $this->suburb;
        $vendor->street_address = $this->street_address;
        $vendor->status = 1;
        $vendor->save();

        $this->vendor_id = $vendor->id;
        
        $this->dispatchBrowserEvent('hide-vendorModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Vendor Created Successfully!!")
        ]);

      
    }


    public function purchaseNumber(){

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

            $purchase = Purchase::orderBy('id', 'desc')->first();

        if (!$purchase) {
            $purchase_number =  $initials .'PO'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $purchase->id + 1;
            $purchase_number =  $initials .'PO'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }

        return  $purchase_number;


    }

    public function mount($category){
            $this->resetPage();
            $this->company = Auth::user()->employee->company;
            $this->purchase_filter = "created_at";
            $this->employees = Employee::where('archive', 0)->where('status',1)->orderBy('name','asc')->orderBy('surname','asc')->get();
            $this->reason_from = now()->startOfMonth()->toDateString();
            $this->reason_to = now()->endOfMonth()->toDateString();
            $this->loadReasonOptions();
            $this->department = $category;
            $this->products = Product::query()
            ->with('brand:id,name')
            ->where('status', true)
            ->when(!$this->all_products, function ($query) {
                $query->where('buy', true)->where('department', $this->department);
            })
            ->orderBy('name', 'asc')
            ->get();
            $this->vendor_types = VendorType::latest()->get();
            $this->stores = Store::orderBy('name','asc')->get();
            $this->payment_methods = PaymentMethod::orderBy('name','asc')->get();
            $this->account_types = AccountType::orderBy('name','asc')->get();
            $this->expense_accounts = Account::active()->whereHas('account_type.account_type_group', function ($query) {
                return $query->where('name','Expenses');
            })->orderBy('name','asc')->get();
            $this->income_accounts = Account::active()->whereHas('account_type', function($q){
                $q->where('name', 'Income');
             })->orderBy('name','asc')->get();
            $this->tax_accounts = Tax::whereHas('account', function ($query) {
                    return $query->where('name','Value Added Tax');
                })->orderBy('name','asc')->get();
            $this->vendors = Vendor::orderBy('name','asc')->get();
            $this->currencies = Currency::orderBy('name','asc')->get();
            $this->purchase_number = $this->purchaseNumber();
    }

   
    public function updatedSelectedProduct($id, $key){
        if (!is_null($id)) {
            $product = Product::find($id);
            if (isset($product)) {
                // Prefill the line store with the product's default store.
                $this->selectedStore[$key] = $product->store_id ?: ($this->selectedStore[$key] ?? null);
                if ($product->price) {
                    $this->amount[$key] = $product->price;
                }
                $this->qty[$key] = 1;

                if ($product->tax_id) {
                    $this->selectedTax[$key] = $product->tax_id;
                    $tax = Tax::find($product->tax_id);
                    if (isset($tax)) {
                        $this->tax_rate[$key] = $tax->rate;
                    }
                    
                }  
            }
           
        }
    }

    public function updatedSelectedTax($id, $key){
        if(!is_null($id)){
            $tax = Tax::find($id);
            if (isset($tax)) {
                $this->tax_rate[$key] = $tax->rate;
            }else{
                $this->tax_rate[$key] = "";
            }
           
        }
    }

    public function updatedSelectedCurrentProduct($id, $key){
        if (!is_null($id)) {
            $product = Product::find($id);
            if (isset($product)) {
                // Prefill the line store with the product's default store.
                $this->selectedCurrentStore[$key] = $product->store_id ?: ($this->selectedCurrentStore[$key] ?? null);
                if ($product->price) {
                    $this->current_amount[$key] = $product->price;
                }
                $this->current_qty[$key] = 1;

                if ($product->tax_id) {
                    $this->selectedCurrentTax[$key] = $product->tax_id;
                    $tax = Tax::find($product->tax_id);
                    if (isset($tax)) {
                        $this->current_tax_rate[$key] = $tax->rate;
                    }
                    
                }  
            }
           
        }
    }

    public function updatedSelectedCurrentTax($id, $key){
        if(!is_null($id)){
            $tax = Tax::find($id);
            if (isset($tax)) {
                $this->current_tax_rate[$key] = $tax->rate;
            }
           
        }
    }


    public function updated($value){
        if (preg_match('/^(current_)?(qty|amount)\.(\w+)$/', $value, $m)) {
            $field = $m[1].$m[2];
            $this->{$field}[$m[3]] = self::normalizeNumber($this->{$field}[$m[3]] ?? null);
        }
        $this->validateOnly($value);
    }
    protected $rules = [
        'date' => 'required',
        'selectedCurrency' => 'required',
        'selectedVendorType' => 'required',
        'vendor_id' => 'required',
        'purchase_number' => 'required',
        'value' => 'required',
        'selectedProduct.0' => 'required',
        'amount.0' => 'required',
        'qty.0' => 'required',
        'selectedProduct.*' => 'required',
        'amount.*' => 'required',
        'qty.*' => 'required',
    ];
  
    public function markSent($id){
        $purchase = Purchase::find($id);
        $purchase->is_sent = True;
        $purchase->update();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Purchase Order Marked As Sent")
        ]);
    }

     public function updatedSelectedCurrency($id){
        if(!is_null($id)){
            $this->selected_currency = Currency::find($id);
            if($id != $this->company->currency_id){
                $predefined_exchange_rate = ExchangeRate::where('currency_id', $id)
                    ->where('status', 1)
                    ->where('expiry', '>', Carbon::today())
                    ->first();
                if ($predefined_exchange_rate) {   
                    $this->exchange_rate = $predefined_exchange_rate->exchange_rate;
                }
            }
        }
    }

    public function calculateExchangeAmount(){
        if (($this->total && is_numeric($this->total)) && ($this->exchange_rate && is_numeric($this->exchange_rate)) ) {
            $this->exchange_amount = $this->exchange_rate * $this->total;
        }
    }

    public function purchaseRequisition($id){
        if(!is_null($id)){
            $requisition = Requisition::find($id);
            if ($requisition) {
                 return "#: ".$requisition->requisition_number ." ". " - ". Carbon::parse($requisition->date)->format('d M, Y');
            }else{
                 return Null;
            }
           
        }
    }

    /**
     * Guards against stale/removed store selections (e.g. a store deleted
     * after the page loaded) causing an FK violation on purchase_products.store_id.
     */
    private function validStoreId($id)
    {
        if (empty($id)) {
            return null;
        }
        return Store::whereKey($id)->exists() ? $id : null;
    }

    /**
     * Every line being saved needs a numeric amount and quantity - store()
     * and update() work out line totals from them.
     */
    protected function linesAreValid(bool $includeCurrent = false): bool
    {
        // Create has a fixed first row (key 0); edit's new lines are only the added rows
        $this->pruneRemovedLines(! $includeCurrent);
        $this->normalizeLineNumbers();

        $sets = [['selectedProduct', 'amount', 'qty', 'item_account_id']];
        if ($includeCurrent) {
            $sets[] = ['selectedCurrentProduct', 'current_amount', 'current_qty', 'current_item_account_id'];
        }
        $valid = true;
        $missingAccount = false;

        foreach ($sets as [$products, $amounts, $qtys, $accounts]) {
            foreach ((array) $this->{$products} as $key => $value) {
                if ($this->lineNeedsAccount($value) && blank($this->{$accounts}[$key] ?? null)) {
                    $this->addError("{$accounts}.{$key}", 'This product has no expense category. Select one.');
                    $missingAccount = true;
                }
                if (! is_numeric($this->{$amounts}[$key] ?? null)) {
                    $this->addError("{$amounts}.{$key}", 'Enter a valid rate, e.g. 8.66.');
                    $valid = false;
                }
                if (! is_numeric($this->{$qtys}[$key] ?? null)) {
                    $this->addError("{$qtys}.{$key}", 'Enter a valid quantity, e.g. 10.');
                    $valid = false;
                }
            }
        }

        if (! $valid) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg('Every item line needs a numeric amount and quantity.'),
            ]);
            return false;
        }

        if ($missingAccount) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg('Select an expense category for each item whose product has none.'),
            ]);
            return false;
        }

        return true;
    }

    /**
     * True when a line's product has no expense account, so the line must pick one itself.
     * Inventory POs never need one: the GRV posts them to Spares Inventory.
     */
    public function lineNeedsAccount($productId): bool
    {
        if ($this->department === 'inventory' || blank($productId)) {
            return false;
        }

        $accounts = $this->productAccounts();

        return array_key_exists((int) $productId, $accounts) && blank($accounts[(int) $productId]);
    }

    /** Line expense account: the product's own account wins; otherwise what was picked on the line. */
    private function lineAccountId($productId, $picked)
    {
        if ($this->department === 'inventory') {
            return null;
        }

        $productAccount = $productId ? Product::whereKey($productId)->value('expense_account_id') : null;

        return $productAccount ?: ($picked ?: null);
    }

    private $productStoreCache = [];

    /** Store ids the line's product may be kept in (product_store), for listing them first on the PO line. */
    public function productStoreIds($productId): array
    {
        if (blank($productId)) {
            return [];
        }

        return $this->productStoreCache[(int) $productId] ??= \Illuminate\Support\Facades\DB::table('product_store')
            ->where('product_id', $productId)->pluck('store_id')->map(fn ($id) => (int) $id)->all();
    }

    private $productAccountCache;

    /** product id => expense_account_id (null when unset), loaded once per request. */
    private function productAccounts(): array
    {
        return $this->productAccountCache ??= Product::query()->pluck('expense_account_id', 'id')->all();
    }

    public function store(){

        if (! $this->linesAreValid()) {
            return;
        }

        DB::transaction(function () {

        $purchase = new Purchase;
        $purchase->user_id = Auth::user()->id;
        $purchase->purchase_number = $this->purchase_number;
        $purchase->date = $this->date;
        $purchase->department = $this->department;
        $purchase->booking_id = Null;
        $purchase->requisition_id = Null;
        if($this->has_reason && $this->attach_to == "Booking"){
              $purchase->booking_id = $this->booking_id;
        }elseif($this->has_reason && $this->attach_to == "Requisition"){
             $purchase->requisition_id = $this->requisition_id;
        }
        $purchase->description = $this->description;
        $purchase->vendor_id = $this->vendor_id;
        $purchase->employee_id = $this->employee_id;
        $purchase->currency_id = $this->selectedCurrency;
        $purchase->status = '1';
        $purchase->expiry = Carbon::parse($this->date)->addMonth()->format('Y-m-d');
        $purchase->save();

        $this->purchase_id = $purchase->id;

        foreach($this->selectedProduct as $key => $value){
               
            $purchase_product = new PurchaseProduct;
            $purchase_product->purchase_id = $purchase->id;

            if (isset($this->selectedProduct[$key])) {
                $purchase_product->product_id = $this->selectedProduct[$key];
            }
            // Optional per-line store/warehouse.
            $purchase_product->store_id = $this->validStoreId($this->selectedStore[$key] ?? null);
            $purchase_product->account_id = $this->lineAccountId($purchase_product->product_id, $this->item_account_id[$key] ?? null);
            if (isset($this->qty[$key])) {
                $purchase_product->qty = $this->qty[$key];
            }
            if (isset($this->payment_method_id[$key])) {
                $purchase_product->payment_method_id = $this->payment_method_id[$key];
            }
            if (isset($this->amount[$key])) {
                $purchase_product->amount = $this->amount[$key];
            }
            if (isset($this->tax_rate[$key])) {
                $purchase_product->tax_rate = $this->tax_rate[$key];
            }
            if (isset($this->selectedTax[$key])) {
                $purchase_product->tax_id = $this->selectedTax[$key];
            }
             $item_subtotal = 0;
             if ((isset($this->amount[$key]) && is_numeric($this->amount[$key])) && ( isset($this->qty[$key]) && is_numeric($this->qty[$key]) ) ) {

                $item_subtotal = $this->amount[$key]*$this->qty[$key];
                $purchase_product->subtotal = $item_subtotal;
                $this->subtotal = $this->subtotal + $item_subtotal;

            }
            if (isset($this->tax_rate[$key]) && is_numeric($this->tax_rate[$key])) {

                $item_tax_amount = ($item_subtotal * ($this->tax_rate[$key] / 100 ));
                $purchase_product->tax_amount =  $item_tax_amount;
                $this->tax_amount = $this->tax_amount + $item_tax_amount;
                $item_subtotal_incl = $item_tax_amount + $item_subtotal;
                $purchase_product->subtotal_incl =  $item_subtotal_incl;
                $this->total =  $this->total + $item_subtotal_incl;

            }else{
                $item_subtotal_incl = $item_subtotal;
                $purchase_product->subtotal_incl = $item_subtotal_incl;
                $this->total =  $this->total + $item_subtotal_incl;
            }

            if ((isset($this->exchange_rate) && is_numeric($this->exchange_rate))) {
                $purchase_product->exchange_rate = $this->exchange_rate;
                $purchase_product->exchange_amount = $this->exchange_rate * $item_subtotal_incl ;
             }
            
            $purchase_product->save();
        }
            $this->calculateExchangeAmount();
            $purchase = Purchase::find($purchase->id);
            $purchase->tax_amount = $this->tax_amount;
            $purchase->subtotal = $this->subtotal;
            $purchase->total = $this->total;
            $purchase->exchange_rate = $this->exchange_rate;
            $purchase->exchange_amount = $this->exchange_amount;
            $purchase->update();


          
        if ( isset($this->title) && (isset($this->file) && !empty($this->file))) {
    
            foreach ($this->file as $key => $value) {
                if(isset($this->file[$key])){
                    $file = $this->file[$key];
                    // get file with ext
                    $fileNameWithExt = $file->getClientOriginalName();
                    //get filename
                    $filename = pathinfo($fileNameWithExt, PATHINFO_FILENAME);
                    //get extention
                    $extention = $file->getClientOriginalExtension();
                    //file name to store
                    $fileNameToStore= $filename.'_'.time().'.'.$extention;
                    $file->storeAs('/documents', $fileNameToStore, 'my_files');
                }
                $document = new Document;
                $document->user_id = Auth::user()->id;
                $document->purchase_id = $purchase->id;
                $document->category = 'purchase';
                if(isset($this->title[$key])){
                $document->title = $this->title[$key];
                }
                if (isset($fileNameToStore)) {
                    $document->filename = $fileNameToStore;
                }

                if(isset($this->expires_at[$key])){
                    $document->expires_at = Carbon::create($this->expires_at[$key])->toDateTimeString();
                    $today = now()->toDateTimeString();
                    $expire = Carbon::create($this->expires_at[$key])->toDateTimeString();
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
    
        }

         $notifications = Notification::where('when','before')->where('category','Purchase Order Authorization')->where('status',1)->get();
       
                
        if ($notifications->isNotEmpty()) {
            foreach ($notifications as $notification) {
                if($notification && isset($notification->category)){
                $email = $notification->email ?? $notification->employee->email ?? null;
                if($email){
                    Mail::to($email)->send(new PendingNotificationEmails($this->company, $notification, $purchase));
                }
                }
            }
        }

         
            $this->inputs = [];
            $this->subtotal = Null;
            $this->total = Null;
            $this->tax_amount = Null;

            redirect(request()->header('Referer'));

          $this->dispatchBrowserEvent('hide-purchaseModal');
          
          $this->dispatchBrowserEvent('alert',[
              'type'=>'success',
              'message'=>\App\Support\Localization::msg("Purchase Order Created Successfully!!")
          ]);

        });
    }

    public function quotation($id){
        $purchase = Purchase::find($id);
        $this->purchase_id = $purchase->id;
        $this->dispatchBrowserEvent('show-purchaseQuotationsModal');
    }
    

    public function edit($id){
        $this->purchase = Purchase::find($id);
        $this->purchase_number = $this->purchase->purchase_number;
        $this->date = $this->purchase->date;
        $this->selectedCurrency = $this->purchase->currency_id;
        $this->selected_currency = Currency::find($this->selectedCurrency);
        $this->booking_id = $this->purchase->booking_id;
        $this->employee_id = $this->purchase->employee_id;
        $this->requisition_id = $this->purchase->requisition_id;
        $this->attach_to = null;
        if($this->requisition_id){
            $this->attach_to = "Requisition";
        }elseif($this->booking_id){
             $this->attach_to = "Booking";
        }
        $this->has_reason = !is_null($this->attach_to);
        $this->loadReasonOptions();
        $this->purchase_order_products = $this->purchase->purchase_products;
        if(isset($this->purchase_order_products)){

            // Start the existing-line arrays fresh, or a second edit appends after the first PO's lines.
            $this->selectedCurrentProduct = $this->selectedCurrentStore = $this->current_item_account_id = [];
            $this->current_qty = $this->current_payment_method_id = $this->current_amount = [];
            $this->selectedCurrentTax = $this->current_tax_rate = [];

            foreach($this->purchase_order_products as $purchase_product){
                $this->selectedCurrentProduct[] = $purchase_product->product_id;
                $this->selectedCurrentStore[] = $purchase_product->store_id;
                $this->current_item_account_id[] = $purchase_product->account_id;
                $this->current_qty[] = $purchase_product->qty;
                $this->current_payment_method_id[] = $purchase_product->payment_method_id; 
                $this->current_amount[] = $purchase_product->amount; 
                $this->selectedCurrentTax[] = $purchase_product->tax_id; 
                $this->current_tax_rate[] = $purchase_product->tax_rate; 
            }

        }
        $this->vendor_id = $this->purchase->vendor_id;
        $this->selectedVendorType = $this->purchase->vendor_type_id;
        $this->expense_id = $this->purchase->expense_id;
        $this->status = $this->purchase->status;
        $this->exchange_rate = $this->purchase->exchange_rate;
        $this->exchange_amount = $this->purchase->exchange_amount;
        $this->description = $this->purchase->description;
        $this->purchase_id = $this->purchase->id;
        $this->purchase = $this->purchase;
        $this->vendors = Vendor::where('vendor_type_id',$this->selectedVendorType)->orderBy('name','asc')->get();
        // new lines on the edit form start empty, not with the create form's rows
        foreach (array_keys((array) $this->selectedProduct) as $line) {
            $this->forgetLine($line);
        }
        $this->inputs = [];
        $this->dispatchBrowserEvent('show-purchaseEditModal');
    }
    public function update(){

        if (! $this->linesAreValid(true)) {
            return;
        }

         DB::transaction(function () {

        if ($this->purchase_id) {

        $purchase = Purchase::find($this->purchase_id);
        $purchase->user_id = Auth::user()->id;
        $purchase->purchase_number = $this->purchase_number;
        $purchase->date = $this->date;
        $purchase->description = $this->description;
        $purchase->employee_id = $this->employee_id;
        $purchase->booking_id = Null;
        $purchase->requisition_id = Null;
        if($this->has_reason && $this->attach_to == "Booking"){
              $purchase->booking_id = $this->booking_id;
        }elseif($this->has_reason && $this->attach_to == "Requisition"){
             $purchase->requisition_id = $this->requisition_id;
        }
        $purchase->expense_id = $this->expense_id;
        $purchase->vendor_id = $this->vendor_id;
        $purchase->vendor_type_id = $this->selectedVendorType;
        $purchase->currency_id = $this->selectedCurrency;
        $purchase->expiry = Carbon::parse($this->date)->addDays(7)->format('Y-m-d');
        $purchase->status = '1';
        $purchase->update();
        
        // dd($this->purchase_order_products->count());

        foreach($this->purchase_order_products as $key => $purchase_product){
               
            $purchase_product = PurchaseProduct::find($purchase_product->id);
            $purchase_product->purchase_id = $purchase->id;
            if (isset($this->selectedCurrentProduct[$key])) {
                $purchase_product->product_id = $this->selectedCurrentProduct[$key];
            }
            // Optional per-line store on an existing line.
            $purchase_product->store_id = $this->validStoreId($this->selectedCurrentStore[$key] ?? null);
            $purchase_product->account_id = $this->lineAccountId($purchase_product->product_id, $this->current_item_account_id[$key] ?? null);
            if (isset($this->current_qty[$key])) {
                $purchase_product->qty = $this->current_qty[$key];
            }
            
            if (isset($this->current_amount[$key])) {
                $purchase_product->amount = $this->current_amount[$key];
            }
            if (isset($this->current_payment_method_id[$key])) {
                $purchase_product->payment_method_id = $this->current_payment_method_id[$key];
            }
            if (isset($this->current_tax_rate[$key])) {
                $purchase_product->tax_rate = $this->current_tax_rate[$key];
            }
            if (isset($this->selectedCurrentTax[$key])) {
                $purchase_product->tax_id = $this->selectedCurrentTax[$key];
            }

             $item_subtotal = 0;

             if ((isset($this->current_amount[$key]) && is_numeric($this->current_amount[$key])) && ( isset($this->current_qty[$key]) && is_numeric($this->current_qty[$key]) ) ) {

                $item_subtotal = $this->current_amount[$key]*$this->current_qty[$key];
                $purchase_product->subtotal = $item_subtotal;
                $this->subtotal = $this->subtotal + $item_subtotal;

            }

            if (isset($this->current_tax_rate[$key]) && is_numeric($this->current_tax_rate[$key])) {

                $item_tax_amount = ($item_subtotal * ($this->current_tax_rate[$key] / 100 ));
                $purchase_product->tax_amount =  $item_tax_amount;
                $this->tax_amount = $this->tax_amount + $item_tax_amount;
                $item_subtotal_incl = $item_tax_amount + $item_subtotal;
                $purchase_product->subtotal_incl =  $item_subtotal_incl;
                $this->total =  $this->total + $item_subtotal_incl;

            }else{
                $item_subtotal_incl = $item_subtotal;
                $purchase_product->subtotal_incl = $item_subtotal_incl;
                $this->total =  $this->total + $item_subtotal_incl;
            }

            if ((isset($this->exchange_rate) && is_numeric($this->exchange_rate))) {
                $purchase_product->exchange_rate = $this->exchange_rate;
                $purchase_product->exchange_amount = $this->exchange_rate * $item_subtotal_incl ;
             }
            
            $purchase_product->update();


        }

        $this->calculateExchangeAmount();
        $purchase = Purchase::find($purchase->id);
        $purchase->tax_amount = $this->tax_amount;
        $purchase->subtotal = $this->subtotal;
        $purchase->total = $this->total;
        $purchase->exchange_rate = $this->exchange_rate;
        $purchase->exchange_amount = $this->exchange_amount;
        $purchase->update();

        if (isset($this->selectedProduct)) {
            foreach($this->selectedProduct as $key => $value){
               
                $purchase_product = new PurchaseProduct;
                $purchase_product->purchase_id = $purchase->id;
    
                if (isset($this->selectedProduct[$key])) {
                    $purchase_product->product_id = $this->selectedProduct[$key];
                }
                // Optional per-line store on a newly added line.
                $purchase_product->store_id = $this->validStoreId($this->selectedStore[$key] ?? null);
                $purchase_product->account_id = $this->lineAccountId($purchase_product->product_id, $this->item_account_id[$key] ?? null);
                if (isset($this->qty[$key])) {
                    $purchase_product->qty = $this->qty[$key];
                }
                if (isset($this->amount[$key])) {
                    $purchase_product->amount = $this->amount[$key];
                }
                if (isset($this->payment_method_id[$key])) {
                    $purchase_product->payment_method_id = $this->payment_method_id[$key];
                }
                if (isset($this->tax_rate[$key])) {
                    $purchase_product->tax_rate = $this->tax_rate[$key];
                }
                if (isset($this->selectedTax[$key])) {
                    $purchase_product->tax_id = $this->selectedTax[$key];
                }
                 $item_subtotal = 0;
                 if ((isset($this->amount[$key]) && is_numeric($this->amount[$key])) && ( isset($this->qty[$key]) && is_numeric($this->qty[$key]) ) ) {
    
                    $item_subtotal = $this->amount[$key]*$this->qty[$key];
                    $purchase_product->subtotal = $item_subtotal;
                    $this->subtotal = $this->subtotal + $item_subtotal;
    
                }
                if (isset($this->tax_rate[$key]) && is_numeric($this->tax_rate[$key])) {
    
                    $item_tax_amount = ($item_subtotal * ($this->tax_rate[$key] / 100 ));
                    $purchase_product->tax_amount =  $item_tax_amount;
                    $this->tax_amount = $this->tax_amount + $item_tax_amount;
                    $item_subtotal_incl = $item_tax_amount + $item_subtotal;
                    $purchase_product->subtotal_incl =  $item_subtotal_incl;
                    $this->total =  $this->total + $item_subtotal_incl;
    
                }else{
                    $item_subtotal_incl = $item_subtotal;
                    $purchase_product->subtotal_incl = $item_subtotal_incl;
                    $this->total =  $this->total + $item_subtotal_incl;
                }

                if ((isset($this->exchange_rate) && is_numeric($this->exchange_rate))) {
                    $purchase_product->exchange_rate = $this->exchange_rate;
                    $purchase_product->exchange_amount = $this->exchange_rate * $item_subtotal_incl ;
                 }
                
                $purchase_product->save();
            }

            $purchase = Purchase::find($purchase->id);
            $purchase->tax_amount = $this->tax_amount;
            $purchase->subtotal = $this->subtotal;
            $purchase->total = $this->total;
            $purchase->exchange_rate = $this->exchange_rate;
            $purchase->exchange_amount = $this->exchange_amount;
            $purchase->update();
        }

          $this->inputs = [];
          $this->subtotal = Null;
          $this->total = Null;
          $this->tax_amount = Null;

          redirect(request()->header('Referer'));
          $this->dispatchBrowserEvent('hide-purchaseEditModal');
          $this->dispatchBrowserEvent('alert',[
              'type'=>'success',
              'message'=>\App\Support\Localization::msg("Purchase Order Updated Successfully!!")
          ]);
        
        }
    });
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function removeShow($id){

        $this->purchase_product = PurchaseProduct::find($id);
        $this->tax_amount = $this->purchase->tax_amount;
        $this->total = $this->purchase->total;
        $this->subtotal = $this->purchase->subtotal;
        $this->dispatchBrowserEvent('show-removeModal');
    }


    public function removePurchaseItem(){ 

        if (is_numeric($this->subtotal) && $this->purchase_product->subtotal) {
            $this->subtotal = $this->subtotal - $this->purchase_product->subtotal;
        }
        if (is_numeric($this->total) && $this->purchase_product->subtotal_incl) {
            $this->total = $this->total - $this->purchase_product->subtotal_incl;
        }
        if (is_numeric($this->tax_amount) && $this->purchase_product->tax_amount) {
            $this->tax_amount = $this->tax_amount - $this->purchase_product->tax_amount;

        }
      
        $purchase =  Purchase::find($this->purchase->id);
        $purchase->total = $this->total;
        $purchase->subtotal = $this->subtotal;
        $purchase->tax_amount = $this->tax_amount;
        $purchase->update();

        $this->purchase_product->delete();

        $this->purchase_order_products = PurchaseProduct::where('purchase_id',$this->purchase->id)->get();
        
        $this->total = Null;
        $this->subtotal = Null;
        $this->tax_amount = Null;

        $this->dispatchBrowserEvent('hide-removeModal');
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Item Deleted Successfully!!")
        ]);
      

    }

   

    public function updateStar($id)
    {
        $purchase = Purchase::findOrFail($id);

        $purchase->star = !$purchase->star;
        $purchase->save();

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => $purchase->star 
                ? 'PO Starred Successfully!!' 
                : 'PO Unstarred Successfully!!'
        ]);
    }

    
     public function refresh($category){

        if($category == "vendors"){
            $this->vendors = Vendor::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Vendors Refreshed Successfully!!.")
            ]);
        }
        elseif($category == "products"){
            $this->products = Product::query()
            ->with('brand:id,name')
            ->where('status', true)
            ->when(!$this->all_products, function ($query) {
                $query->where('buy', true)->where('department', $this->department);
            })
            ->orderBy('name', 'asc')
            ->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Products Refreshed Successfully!!.")
            ]);
        }
        elseif($category == "accounts"){
             $this->expense_accounts = Account::active()->whereHas('account_type.account_type_group', function ($query) {
                return $query->where('name','Expenses');
            })->orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Accounts Refreshed Successfully!!.")
            ]);
        }
    }

    /** Sage integration gate — controls the PO sync badge/button. */
    public function getSageEnabledProperty()
    {
        return SageIntegration::enabledForUser();
    }

    /**
     * Manually push a purchase order to Sage (badge Sync / Re-sync / Retry).
     * Only authorized (approved) POs sync — the service enforces the same gate.
     */
    public function syncPurchaseToSage($id)
    {
        if (! $this->sageEnabled) {
            return;
        }

        $purchase = Purchase::find($id);
        if (! $purchase) {
            return;
        }

        if (strcasecmp((string) $purchase->authorization, 'approved') !== 0) {
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'warning',
                'message' => \App\Support\Localization::msg('Only authorized (approved) purchase orders can be synced to Sage.'),
            ]);
            return;
        }

        try {
            $result = app(SageSyncService::class)->syncPurchase($purchase);
            $ok     = ! empty($result['success']) && ! empty($result['external_id']);
            $this->dispatchBrowserEvent('alert', [
                'type'    => $ok ? 'success' : 'warning',
                'message' => $ok
                    ? 'Purchase order synced to Sage (' . $result['external_id'] . ').'
                    : 'Sage sync: ' . ($result['error'] ?? 'could not sync this purchase order.'),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Sage purchase-order manual push failed: ' . $e->getMessage());
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('Sage sync failed for this purchase order.')]);
        }
    }

    public function render()
    {

        if($this->purchase){
            $this->purchase_order_products = PurchaseProduct::where('purchase_id',$this->purchase->id)->get();
        }
      
        $this->vendors = Vendor::orderBy('name','asc')->get();

        $this->products = Product::query()
            ->with('brand:id,name')
            ->where('status', true)
            ->when(!$this->all_products, function ($query) {
                $query->where('buy', true)->where('department', $this->department);
            })
            ->orderBy('name', 'asc')
            ->get();
        
        $query = Purchase::query()
        ->with(['vendor', 'booking', 'purchase_products', 'purchase_products.product', 'sageMapping'])
        ->where('department', $this->department);

        $drillDown = $this->dashboardMetricActive(Purchase::class);

        // Date filter (a dashboard drill-down shows the metric's orders over all dates)
        if ($drillDown) {

            $this->applyDashboardMetric($query);

        } elseif (!empty($this->from) && !empty($this->to)) {

            $query->whereBetween($this->purchase_filter, [$this->from, $this->to]);

        } elseif (blank($this->search)) {

            // Default to current month only when not searching
            $query->whereYear($this->purchase_filter, now()->year)
                ->whereMonth($this->purchase_filter, now()->month);
        }

        // Search filter
        if (filled($this->search)) {

            $search = '%' . $this->search . '%';

            $query->where(function ($q) use ($search) {
                $q->where('purchase_number', 'like', $search)
                ->orWhere('date', 'like', $search)
                ->orWhere('description', 'like', $search)
                ->orWhereHas('vendor', function ($sub) use ($search) {
                    $sub->where('name', 'like', $search);
                })
                ->orWhereHas('booking', function ($sub) use ($search) {
                    $sub->where('booking_number', 'like', $search);
                })
                ->orWhereHas('purchase_products.product', function ($sub) use ($search) {
                    $sub->where('name', 'like', $search);
                });
            });
        }

        if (!$drillDown) {
            $this->applyAuthStatus($query);
        }

        $purchases = $query
            ->orderBy($this->purchase_filter, 'desc')
            ->paginate(10);

        return view('livewire.purchases.index', [
            'purchases' => $purchases,
            'products'  => $this->products,
            'vendors'   => $this->vendors,
        ]);
 
    }
}
