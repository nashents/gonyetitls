<?php

namespace App\Http\Livewire\Invoices;

use App\Mail\PendingNotificationEmails;
use App\Models\Account;
use App\Models\BankAccount;
use App\Models\Booking;
use App\Models\Cargo;
use App\Models\CashFlow;
use App\Models\Count;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\DeliveryNote;
use App\Models\Denomination;
use App\Models\Destination;
use App\Models\Discount;
use App\Models\ExchangeRate;
use App\Models\Inventory;
use App\Models\InventoryDispatch;
use App\Models\InventoryRequisition;
use App\Models\Invoice;
use App\Models\InvoiceCount;
use App\Models\InvoiceItem;
use App\Models\InvoicePayment;
use App\Services\Accounting\BankAccountGlLinkService;
use App\Models\InvoiceTrip;
use App\Models\Measurement;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductService;
use App\Models\Rental;
use App\Models\Tax;
use App\Models\Transporter;
use App\Models\TransportOrder;
use App\Models\Trip;
use App\Models\TripDocument;
use App\Models\TripTransportOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Create extends Component
{
    use \App\Http\Livewire\Concerns\AttachesSalesOrder;
    use \App\Http\Livewire\Concerns\ValidatesUniqueReference;

    public $searchBooking;
    public $searchRental;
    public $searchTrip;
    public $searchTTO;
    public $searchTransportOrder;
    public $from;
    public $to;
    public $multi_select = False;

    public $inventories;
    public $selectedInventory = [];

    public $fiscalize_invoice;
    public $reason;
    public $trip_filter;
    public $invoice_to = "Customer";
    public $booking_filter;
    public $rental_filter;
    public $products;
    public $inventory_products;
    public $weight = [];
    public $measurement = [];
    public array $is_custom_item = [];
    public array $update_trip_freight = [];
    public $selectedProduct = [];
    public $description = [];
    public $qty = [];
    public $amount = [];
    public $is_discount = False;
    public $invoices;
    public $invoice_number;
    public $number;
    public $invoice_id;
    public $initials;
    public $customers;
    public $transporters;
    public $selectedTransporter;
    public $source = "Generic";
    public $invoice_type = "earned";
    public $advance_payment_type = null;
    public $from_trips = false;
    public $from_ttos = false;
    public $from_transport_orders = false;
    public $selectedTransportOrder = [];
    public $exchange_rate;
    public $from_inventory = false;
    public $from_bookings = false;
    public $record_payment = false;
    public $exchange_amount;
    public $trip;
    public $invoice_trip;
    public $trip_id;
    public $selectedBooking;
    public $selectedCustomer;
    public $bank_accounts;
    public $bank_account_id;
    public $company_id;
    public $currencies;
    public $destinations;
    public $selectedCurrency;
    public $selected_currency;
    public $selectedMultiTrip;
    public $selectedTrip = [];
    public $selectedTTO = [];
    public $selectedRental = [];
    public $trip_sum = [];
    public $tax_rate = [];
    public $hs_code = [];
    public $tax_amount;
    public $total_tax_amount;
    public $measurements;
    public $invoice_sub_amount = 0;
    public $turnover = 0;
    public $invoice_total_amount = 0;
    public $date;
    public $expiry;
    public $subheading;
    public $memo;
    public $values = "scheduled";
    public $footer;
    public $purchase_order_number;
    public $custom_ref;
    public $selectedAccount = [];
        //discount vars
    
        public $discount_name;
        public $discount_description;
        public $discount_unit;
        public $discount_amount;
    
        public $item_name;
        public $item_description;
        public $sell_price;
        public $buy_price;
        public $tax_id;
        public $tax;
        public $tax_accounts;
        public $selectedMultiTax;
        public $selectedTax = [];
        public $income_accounts;
        public $expense_accounts;
        public $income_account_id;
        public $expense_account_id;
        public $sell = True;
        public $buy = False;
    
        public $item_key;

            //customer vars
    public $customer_name;
    public $phonenumber;
    public $currency_id;
    public $worknumber;
    public $email;
    public $country;
    public $tin_number;
    public $vat_number;
    public $city;
    public $suburb;
    public $street_address;
    public $base_currency;

    // bank acc vars

    public $bank_name;
    public $bank_currency_id;
    public $type;
    public $account_name;
    public $account_number;
    public $branch;
    public $branch_code;
    public $swift_code;
    public $status;

    // payment vars

    public $accounts;
    public $account_id;
    public $notes;
    public $invoice_balance;
    public $pop;
    public $reference_code;
    public $invoice_currency;
    public $name;
    public $denomination;
    public $denomination_qty;
    public $surname;
    public $customer_id;
    public $current_balance;
    public $mode_of_payment;
    public $payment_amount;
    public $company;
       
    
    
    public $total_customer_expenses = 0;
    // Recharge portion per line (invoice_items.recharge_amount)
    public $recharge_amount = [];
    public $current_recharge_amount = [];
    public $item_subtotal = 0;
    public $subtotal = 0;
    public $subtotal_incl = 0;
    public $total = 0;
    public $user_id;
  
    public $inputs = [];
    public $i = 1;
    public $n = 1;

    public function add($i)
    {
        $i = $i + 1;
        $this->i = $i;
        $this->is_custom_item[$i] = false;
        $this->update_trip_freight[$i] = false;
        array_push($this->inputs ,$i);
    }

    public function updatedInvoiceType($value)
    {
        if ($value !== 'advance') {
            $this->advance_payment_type = null;
        }
    }

    public function remove($i, $value)
    {

        unset($this->inputs[$i]);
        unset($this->is_custom_item[$value]);
        unset($this->update_trip_freight[$value]);
        unset($this->description[$value]);
        unset($this->qty[$value]);
        unset($this->amount[$value]);
        unset($this->selectedTax[$value]);
        unset($this->selectedProduct[$value]);
        unset($this->selectedTrip[$value]);
        unset($this->selectedTTO[$value]);
        unset($this->selectedRental[$value]);
        unset($this->selectedInventory[$value]);
        
    }

    private function resetInputFields(){
        $this->item_name = '';
        $this->item_description = '';
        $this->sell_price = '';
        $this->buy_price = '';
        $this->tax_id = '';
        $this->income_account_id = '';
        $this->expense_account_id = '';
        $this->sell = True;
        $this->buy = False;

        //bank vars
        $this->branch = "" ;
        $this->bank_currency_id = "" ;
        $this->branch_code = "";
        $this->swift_code = "";
        $this->bank_name = "";
        $this->account_number = "";
        $this->account_name = "";
        $this->status = "";
        
        //customer vars
        $this->customer_name = "" ;
        $this->phonenumber = "" ;
        $this->worknumber = "";
        $this->email = "";
        $this->country = "";
        $this->tin_number = "";
        $this->vat_number = "";
        $this->city = "";
        $this->suburb = "";
        $this->street_address = "";
        $this->currency_id = "";
    }

    public function customerNumber(){
       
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

            $customer = Customer::orderBy('id', 'desc')->first();

        if (!$customer) {
            $customer_number =  $initials .'C'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $customer->id + 1;
            $customer_number =  $initials .'C'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }

        return  $customer_number;


    }

    public function updatedInvoiceTo($value){
        if(!is_null($value)){
            if($value == "Transporter"){
                $this->source = "Booking";
                $this->selectedCustomer = Null;
                $this->selectedCurrency = Auth::user()->employee->company->currency_id;
                $this->bank_accounts = BankAccount::where('company_id',$this->company->id)->orderBy('name','asc')->get();
            }elseif($value == "Customer"){
                 $this->selectedTransporter = Null;
            }
        }
    }

    public function storeBankAccount(){
        try{
            $bank_account = new BankAccount;
            $bank_account->user_id = Auth::user()->id;
            $bank_account->company_id = $this->company_id;
            $bank_account->name = $this->bank_name;
            $bank_account->currency_id = $this->bank_currency_id;
            $bank_account->type = $this->type;
            $bank_account->account_number = $this->account_number;
            $bank_account->account_name = $this->account_name;
            $bank_account->branch = $this->branch;
            $bank_account->branch_code = $this->branch_code;
            $bank_account->swift_code = $this->swift_code;
            $bank_account->status = 1;
            $bank_account->save();

            app(BankAccountGlLinkService::class)->ensureLinkedAccount($bank_account);

            $this->bank_account_id[] = $bank_account->id;

            $this->dispatchBrowserEvent('hide-bank_accountModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Bank Account(s) Uploaded Successfully!!")
            ]);
        }catch(\Exception $e){
            // Set Flash Message
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("Something went wrong while creating bank account(s)!!")
            ]);
        }
    }

    public function storeCustomer()
    {

            $customer = new Customer;
            $customer->customer_number = $this->customerNumber();
            $customer->name = $this->customer_name;
            $customer->phonenumber = $this->phonenumber;
            $customer->vat_number = $this->vat_number;
            $customer->tin_number = $this->tin_number;
            $customer->email = $this->email;
            $customer->currency_id = $this->currency_id;
            $customer->country = $this->country;
            $customer->city = $this->city;
            $customer->suburb = $this->suburb;
            $customer->street_address = $this->street_address;
            $customer->save();
            $this->selectedCustomer = $customer->id;

            $this->dispatchBrowserEvent('hide-customerModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Customer Created Successfully!!")
            ]);
         

        
    }

    public function updatedSelectedCustomer($id){

        $customer = Customer::find($id);
        $this->initials = $customer?->serialInitials();
        $this->invoice_number = $this->invoiceNumber();
    
    }

 

    public function invoiceNumber(){
        if (Auth::user()->employee->company->invoice_serialize_by_customer == TRUE) {
            if (isset($this->initials) &&  $this->initials != NULL) {
            }else {
                $str = Auth::user()->employee->company->name;
                $words = explode(' ', $str);
                if (isset($words[1][0])) {
                    $this->initials = $words[0][0].$words[1][0];
                }else {
                    $this->initials = $words[0][0];
                }
            }

            if($this->invoice_to == "Customer"){
                 $invoice = Invoice::where('customer_id', $this->selectedCustomer)->orderBy('id', 'desc')->get()->first();
            }elseif($this->invoice_to == "Transporter"){
                 $invoice = Invoice::where('transporter_id', $this->selectedTransporter)->orderBy('id', 'desc')->get()->first();
            }
           

           
    
            if (!$invoice) {
                $this->number = 1;
                $invoice_number =  $this->initials .'I'. str_pad(1, 5, "0", STR_PAD_LEFT);
            }else {
                if ($invoice->number) {
                    $this->number = $invoice->number + 1;
                }else{
                    $this->number = $invoice->id + 1;
                }
               
                $invoice_number = $this->initials .'I'. str_pad($this->number, 5, "0", STR_PAD_LEFT);
            }
        
            return  $invoice_number;
        }else {
            $str = Auth::user()->employee->company->name;
            $words = explode(' ', $str);
            if (isset($words[1][0])) {
                $this->initials = $words[0][0].$words[1][0];
            }else {
                $this->initials = $words[0][0];
            }
            $invoice = Invoice::orderBy('id','desc')->first();
            if (!$invoice) {
                $this->number = 1;
                $invoice_number =  $this->initials .'I'. str_pad(1, 5, "0", STR_PAD_LEFT);
            }else {
                $this->number = $invoice->id + 1;
                $invoice_number =  $this->initials .'I'. str_pad($this->number, 5, "0", STR_PAD_LEFT);
            }
        
            return  $invoice_number;
        }
    
    }

    
    public function mount(){

        $this->trip_filter = "created_at";
        $this->booking_filter = "created_at";
        $this->rental_filter = "created_at";
        $this->company = Auth::user()->employee->company;
        $this->base_currency = $this->company->currency;

        $this->accounts = Account::active()->where('account_type_id',1)->latest()->get();

        $this->invoice_number = $this->invoiceNumber();
        $this->invoices = Invoice::latest()->get();
        $this->measurements = Measurement::orderBy('name','asc')->get();
        $this->income_accounts = Account::active()->whereHas('account_type', function($q){
            $q->where('name', 'Income');
         })->orderBy('name','asc')->get();
        $this->tax_accounts = Tax::whereHas('account', function ($query) {
            return $query->where('name','Value Added Tax');
        })->orderBy('name','asc')->get();
        $this->expense_accounts = Account::active()->whereHas('account_type.account_type_group', function ($query) {
            return $query->where('name','Expenses');
        })->orderBy('name','asc')->get();

        
        $this->inventories = Inventory::with('product.brand')->where('status',1)->get()->sortBy('product.brand.name');
        $this->income_account_id = Account::where('name','Sales')->first()->id;
     
        $this->bank_accounts = BankAccount::where('company_id',$this->company->id)->orderBy('name','asc')->get();
        $this->products = Product::where('sell',True)->where('status',True)->orderBy('name','asc')->get();


        $this->currencies = Currency::orderBy('name','asc')->get();
      
        $this->customers = Customer::orderBy('name','asc')->get();
        $this->transporters = Transporter::orderBy('name','asc')->get();
        if (Auth::user()->employee->company) {
            $this->memo = Auth::user()->employee->company->invoice_memo;
            $this->footer = Auth::user()->employee->company->invoice_footer;
            $this->company_id = Auth::user()->employee->company->id;
            $this->fiscalize_invoice = Auth::user()->employee->company->fiscalize;
        }
    }


    public function updatedSelectedProduct($id, $key){
        if (!is_null($id)) {
            $product = Product::find($id);
            $this->selectedAccount[$key] = $product->account_id;
            if (isset($product)) {
                // For a Transport Order line the description + amount (freight) come
                // from the order — the product is only the Sage item; don't clobber.
                if ($this->source != "Transport Order") {
                    if ($product->sell_price) {
                        $this->amount[$key] = $product->sell_price;
                    }
                    $this->qty[$key] = 1;
                    $this->description[$key] = $product->description;
                }
                if ($product->tax_id) {
                    $this->selectedTax[$key] = $product->tax_id;
                    $tax = Tax::find($product->tax_id);
                    if (isset($tax)) {
                        $this->tax_rate[$key] = $tax->rate;
                        $this->hs_code[$key] = $tax->hs_code;
                    }
                    
                }  
            }
        }
    }

    public function updatedSelectedInventory($id, $key){
        if (!is_null($id)) {
            $inventory = Inventory::find($id);
            $product = $inventory->product;
            $this->qty[$key] = 1;
            $this->amount[$key] = $inventory->amount;
            $this->measurement[$key] = $inventory->measurement;
            $this->weight[$key] = $inventory->balance;
            $this->description[$key] = $product->description;
            if ($product->tax_id) {
                $this->selectedTax[$key] = $product->tax_id;
                $tax = Tax::find($product->tax_id);
                if (isset($tax)) {
                    $this->tax_rate[$key] = $tax->rate;
                    $this->hs_code[$key] = $tax->hs_code;
                }
                
            }  
            
           
        }
    }

    public function updatedSelectedTax($id, $key){
      
        if(!is_null($id)){
            $tax = Tax::find($id);
            if (isset($tax)) {
                $this->tax_rate[$key] = $tax->rate;
                $this->hs_code[$key] = $tax->hs_code;
            }else{
                $this->tax_rate[$key] = "";
                $this->hs_code[$key] = "";
            }
           
        }
    }



    public function discount(){
        $this->is_discount = True;
    }
    public function removeDiscount(){
        $this->is_discount = False;
        $this->discount_amount = "";
        $this->discount_description = "";
        $this->discount_unit = "";
    }

    public function updatedSelectedTrip($id, $key){
      
        if (!is_null($id)) {
            $this->total_customer_expenses = 0;
            
            $trip = Trip::find($id);
          
            $delivery_note = $trip?->delivery_note;

            if (isset($trip)) {

                foreach($trip->trip_expenses as $expense){

                    if (isset($expense->category)  && isset($expense->currency_id)) {
    
                        if ($expense->currency_id == $trip->currency_id) {
                            if ($expense->category == "Customer") {
                               if(is_numeric($expense->amount)){
                                $this->total_customer_expenses = $this->total_customer_expenses + $expense->amount;
                               }
                            }
                           
                        }
                    }
                }
                

                if($this->invoice_to == "Transporter"){
                    $this->description[$key] = $this->setTransporterDescription($id); 
                    $base_currency_id = $this->base_currency->id;
                    $this->amount[$key] = $this->transporterRecoveryAmount($trip);
                }elseif($this->invoice_to == "Customer"){
                    if (isset($this->total_customer_expenses) && $this->total_customer_expenses > 0) {
                    if($this->values == "scheduled"){
                        $this->amount[$key] = $trip->freight + $this->total_customer_expenses; 
                    }elseif($this->values == "loading"){
                        $this->amount[$key] = $delivery_note?->loaded_freight + $this->total_customer_expenses; 
                    }elseif($this->values == "offloading"){
                        $this->amount[$key] =  $delivery_note?->offloaded_freight + $this->total_customer_expenses; 
                    }
                 
                }else{
                    if($this->values == "scheduled"){
                        $this->amount[$key] = $trip->freight ; 
                    }elseif($this->values == "loading"){
                        $this->amount[$key] = $delivery_note?->loaded_freight ; 
                    }elseif($this->values == "offloading"){
                        $this->amount[$key] = $delivery_note?->offloaded_freight ; 
                    }
                   
                }
                    $this->description[$key] = $this->setDescription($id); 
                }
                
                $this->qty[$key] = 1; 
                $this->selectedAccount[$key] =  $this->income_account_id;
                $this->recharge_amount[$key] = $this->customerRechargeAmount($trip, $trip->currency_id);
            }
           
            
        }
   
    }
   
    public function updatedSelectedTTO($id, $key){
      
        if (!is_null($id)) {
            $this->total_customer_expenses = 0;
            
            $tto = TripTransportOrder::find($id);
            $trip = $tto?->trip;
            $transport_order = $tto?->transport_order;
            $delivery_note = DeliveryNote::where('trip_id',$trip?->id)->where('transport_order_id',$transport_order?->id)->first();

            if (isset($tto)) {

                foreach($trip->trip_expenses as $expense){

                    if (isset($expense->category)  && isset($expense->currency_id)) {
    
                        if ($expense->currency_id == $tto->currency_id) {
                            if ($expense->category == "Customer") {
                               if(is_numeric($expense->amount)){
                                $this->total_customer_expenses = $this->total_customer_expenses + $expense->amount;
                               }
                            }
                           
                        }
                    }
                }
                

              if($this->invoice_to == "Customer"){
                    if (isset($this->total_customer_expenses) && $this->total_customer_expenses > 0) {
                        if($this->values == "scheduled"){
                            $this->amount[$key] = $tto->allocated_freight + $this->total_customer_expenses; 
                        }elseif($this->values == "loading"){
                            $this->amount[$key] = $delivery_note?->loaded_freight + $this->total_customer_expenses; 
                        }elseif($this->values == "offloading"){
                            $this->amount[$key] =  $delivery_note?->offloaded_freight + $this->total_customer_expenses; 
                        }
                    }else{
                        if($this->values == "scheduled"){
                            $this->amount[$key] = $tto->allocated_freight ; 
                        }elseif($this->values == "loading"){
                            $this->amount[$key] = $delivery_note?->loaded_freight ; 
                        }elseif($this->values == "offloading"){
                            $this->amount[$key] = $delivery_note?->offloaded_freight ; 
                        }
                    
                    }
                    $this->description[$key] = $this->setTTODescription($id); 
                }
                
                $this->qty[$key] = 1; 
                $this->selectedAccount[$key] =  $this->income_account_id;
                $this->recharge_amount[$key] = $this->customerRechargeAmount($trip, $tto->currency_id);
            }
           
            
        }
   
    }
    public function updatedSelectedRental($id, $key){
      
        if (!is_null($id)) {
            
            $rental = Rental::find($id);
          
            if (isset($rental)) {
                $this->amount[$key] = $rental->rate_amount ; 
                $this->description[$key] = $this->setRentalDescription($id); 
                $this->qty[$key] = 1; 
                $this->selectedAccount[$key] =  $this->income_account_id;
            }
           
            
        }
   
    }

     public function updatedSelectedBooking($id, $key){
      
        if (!is_null($id)) {
            
            $booking = Booking::find($id);
            $ticket = $booking?->ticket;

            if (!$booking || !$ticket) {
                return ;
            }
            $dispatches = $ticket?->dispatches;
            $this->amount[$key] = $dispatches?->sum('total');
            $this->description[$key] = $this->setBookingDescription($id); 
            $this->qty[$key] = 1; 
            $this->selectedAccount[$key] =  $this->income_account_id;
           
            
        }
   
    }


    public function setRentalDescription($id)
    {
        $rental = Rental::with([
            'vehicle','customer','transporter','driver','currency',
        ])->find($id);

        if (! $rental ) {
            return '';
        }
        $from = $rental->pickup_at;
        $to = $rental->due_back_at;
        $make = $rental->vehicle->vehicle_make ? $rental->vehicle->vehicle_make->name : "";
        $model = $rental->vehicle->vehicle_model ? $rental->vehicle->vehicle_model->name : "";
        $reg_number = $rental->vehicle ? $rental->vehicle->registration_number : "";
        $vehicle = $make." ".$model." (".$reg_number.")";

        return "Rental of ".$vehicle." from ".$from." to ".$to;
    }

    public function setBookingDescription($id)
    {
        $booking = Booking::with([
            'ticket.dispatches.dispatch_items.inventory.product',
            'ticket.dispatches.dispatch_items.asset.product',
            'ticket.dispatches.dispatch_items.product',
            'ticket.dispatches.dispatch_items.tyre.product',
            'ticket.dispatches.dispatch_items.currency',
        ])->find($id);

        if (! $booking || ! $booking->ticket) {
            return '';
        }

        $parts = [];

        foreach ($booking->ticket->dispatches as $dispatch) {

            foreach ($dispatch->dispatch_items as $dispatch_item) {

                $name = null;

                if ($dispatch_item->inventory?->product) {
                    $name = $dispatch_item->inventory->product->name;
                } elseif ($dispatch_item->asset?->product) {
                    $name = $dispatch_item->asset->product->name;
                } elseif ($dispatch_item->product) {
                    $name = $dispatch_item->product->name;
                } elseif ($dispatch_item->tyre?->product) {
                    $name = $dispatch_item->tyre->product->name;
                }

                if (! $name) {
                    continue; // skip items without a proper name
                }

                $qty = $dispatch_item->qty ?? 0;

                $currencyName   = $dispatch_item->currency?->name   ?? '';
                $currencySymbol = $dispatch_item->currency?->symbol ?? '';
                $unit_cost          = number_format($dispatch_item->unit_cost ?? 0, 2);

                // Build: Name x Qty (CurrencyName CurrencySymbolTotal)
                $parts[] = "{$name} x {$qty} ({$currencyName} {$currencySymbol}{$unit_cost})";
            }
        }

        return implode(', ', $parts);
    }
   
    public function setTransporterDescription($id)
    {
        $trip = Trip::with([
            'trip_expenses'
        ])->find($id);

        if (! $trip || ! $trip->trip_expenses) {
            return '';
        }

        $parts = [];

        $trip_expenses = app(\App\Services\Accounting\TripExpenseRecoveryService::class)->transporterDeductions($trip); // company-paid, recoverable lines only

        foreach ($trip_expenses as $trip_expense) {

                $name = null;

                if ($trip_expense->allowance) {
                    $name = $trip_expense->allowance->name;
                } elseif ($trip_expense->expense) {
                    $name = $trip_expense->expense->name;
                } 

                if (! $name) {
                    continue; // skip items without a proper name
                }

                $defaultCurrencyName = $this->base_currency?->name ?? '';
                $defaultCurrencySymbol = $this->base_currency?->symbol ?? '';
                $currencyName   = $trip_expense->currency?->name   ?? '';
                $currencySymbol = $trip_expense->currency?->symbol ?? '';
                $amount = number_format($trip_expense->amount ?? 0, 2);
                $exchange_amount = number_format($trip_expense->exchange_amount ?? 0, 2);
                $exchange_rate = $trip_expense->exchange_rate;

                // Build: Name x Qty (CurrencyName CurrencySymbolTotal)
                if($trip_expense->exchange_amount && $trip_expense->exchange_rate){
                     $parts[] = "{$name} ({$currencyName} {$currencySymbol}{$amount} Exc at {$exchange_rate} {$defaultCurrencyName} {$defaultCurrencySymbol}{$exchange_amount} ) ";
                }else{
                    $parts[] = "{$name} ({$currencyName} {$currencySymbol}{$amount}) ";
                }
               
       
        }

         // Registration number (horse first, then vehicle)
        $regNumber = $trip->horse?->registration_number
            ?? $trip->vehicle?->registration_number
            ?? '';

        // Origin / destination
        $originCity      = Destination::find($trip->from)?->city ?? '';
        $destinationCity = Destination::find($trip->to)?->city ?? '';

        $lp = $trip->loading_point?->name ?? '';
        $op = $trip->offloading_point?->name ?? '';

        $from = trim("{$originCity} {$lp}");
        $to   = trim("{$destinationCity} {$op}");

        $route = $from && $to
            ? "{$from} to {$to}"
            : trim($from . ' ' . $to);

        $trip_details = $route ." (".$regNumber.") : ";

        return $trip_details . " ".implode(', ', $parts);
    }
  
    

    public function setDescription($id)
    {
        $trip = Trip::find($id);

        if (! $trip) {
            return '';
        }

        $cargo      = $trip->cargo;
        $cargoName  = $cargo?->name ?? '';
        $cargoType  = $cargo?->type ?? null;
        $measurement = $trip->measurement ?? '';

        // Weight with unit
        $weightText = $trip->weight
            ? $trip->weight . ' tons'
            : '';

        // Quantity / litreage text
        $quantityText = ($trip->quantity && $measurement)
            ? $trip->quantity . ' ' . $measurement
            : '';

        $litreageText = ($trip->litreage_at_20 && $measurement)
            ? $trip->litreage_at_20 . ' ' . $measurement
            : '';

        // Cargo description based on type
        if ($cargoType === 'Solid') {
            $cargoDescription = trim("{$cargoName} {$weightText} {$quantityText}");
        } elseif ($cargoType === 'Liquid') {
            $cargoDescription = trim("{$cargoName} {$weightText} {$litreageText}");
        } else {
            $cargoDescription = '';
        }

        // Registration number (horse first, then vehicle)
        $regNumber = $trip->horse?->registration_number
            ?? $trip->vehicle?->registration_number
            ?? '';

        // Origin / destination
        $originCity      = Destination::find($trip->from)?->city ?? '';
        $destinationCity = Destination::find($trip->to)?->city ?? '';

        $lp = $trip->loading_point?->name ?? '';
        $op = $trip->offloading_point?->name ?? '';

        $from = trim("{$originCity} {$lp}");
        $to   = trim("{$destinationCity} {$op}");

        $route = $from && $to
            ? "{$from} to {$to}"
            : trim($from . ' ' . $to);

        // Freight calculation: formula + variables
        $symbol    = $trip->currency?->symbol ?? '';
        $formula   = '';
        $variables = '';

        if ($trip->freight_calculation) {
            switch ($trip->freight_calculation) {
                case 'flat_rate':
                    $formula   = 'R';
                    $variables = $symbol . $trip->rate;
                    break;

                case 'rate_weight':
                    if ($cargoType === 'Solid') {
                        $formula   = 'R*W';
                        $variables = $symbol . $trip->rate . '*' . $trip->weight;
                    } elseif ($cargoType === 'Liquid') {
                        $formula   = 'R*L';
                        $variables = $symbol . $trip->rate . '*' . $trip->litreage_at_20;
                    }
                    break;

                case 'rate_distance':
                    $formula   = 'R*D';
                    $variables = $symbol . $trip->rate . '*' . $trip->distance;
                    break;

                case 'rate_weight_distance':
                    if ($cargoType === 'Solid') {
                        $formula   = 'R*W*D';
                        $variables = $symbol . $trip->rate . '*' . $trip->weight . '*' . $trip->distance;
                    } elseif ($cargoType === 'Liquid') {
                        $formula   = 'R*L*D';
                        $variables = $symbol . $trip->rate . '*' . $trip->litreage_at_20 . '*' . $trip->distance;
                    }
                    break;
            }
        }

        $formulaBlock = trim(
            ($formula ? $formula : '') .
            ($formula && $variables ? ' ' : '') .
            ($variables ?: '')
        );

        // POD document
        $document   = TripDocument::where('trip_id', $trip->id)
                        ->where('title', 'POD')
                        ->first();
        $podNumber  = $document?->document_number ?? '';

        // Build the final description from meaningful chunks
        $segments = array_filter([
            $cargoDescription,
            $formulaBlock,
            $route,
            $regNumber,
            $podNumber,
        ]);

        return implode(' ', $segments);
    }
    public function setTTODescription($id)
    {
        $tto = TripTransportOrder::find($id);
        $transport_order = $tto?->transport_order;
        $trip = $tto?->trip;
        if (! $tto) {
            return '';
        }

        $cargo      = $transport_order->cargo;
        $cargoName  = $cargo?->name ?? '';
        $cargoType  = $cargo?->type ?? null;
        $measurement = $tto->units_of_measure?->name ?? '';

        // Weight with unit
        $weightText = $trip->weight
            ? $trip->weight . ' tons'
            : '';

        // Quantity / litreage text
        $quantityText = ($tto->quantity && $measurement)
            ? $tto->quantity . ' ' . $measurement
            : '';

        $litreageText = ($tto->litreage && $measurement)
            ? $tto->litreage . ' ' . $measurement
            : '';

        // Cargo description based on type
        if ($cargoType === 'Solid') {
            $cargoDescription = trim("{$cargoName} {$weightText} {$quantityText}");
        } elseif ($cargoType === 'Liquid') {
            $cargoDescription = trim("{$cargoName} {$weightText} {$litreageText}");
        } else {
            $cargoDescription = '';
        }

        // Registration number (horse first, then vehicle)
        $regNumber = $trip->horse?->registration_number
            ?? $trip->vehicle?->registration_number
            ?? '';

        // Origin / destination
        $originCity      = Destination::find($transport_order->from)?->city ?? '';
        $destinationCity = Destination::find($transport_order->to)?->city ?? '';

        $lp = $transport_order->loading_point?->name ?? '';
        $op = $transport_order->offloading_point?->name ?? '';

        $from = trim("{$originCity} {$lp}");
        $to   = trim("{$destinationCity} {$op}");

        $route = $from && $to
            ? "{$from} to {$to}"
            : trim($from . ' ' . $to);

        // Freight calculation: formula + variables
        $symbol    = $tto->currency?->symbol ?? '';
        $formula   = '';
        $variables = '';

        if ($transport_order->freight_calculation) {
            switch ($transport_order->freight_calculation) {
                case 'flat_rate':
                    $formula   = 'R';
                    $variables = $symbol . $tto->allocated_rate;
                    break;

                case 'rate_weight':
                    if ($cargoType === 'Solid') {
                        $formula   = 'R*W';
                        $variables = $symbol . $tto->allocated_rate . '*' . $tto->allocated_weight;
                    } elseif ($cargoType === 'Liquid') {
                        $formula   = 'R*L';
                        $variables = $symbol . $tto->allocated_rate . '*' . $trip->litreage;
                    }
                    break;

                case 'rate_distance':
                    $formula   = 'R*D';
                    $variables = $symbol . $tto->rate . '*' . $transport_order->distance;
                    break;

                case 'rate_weight_distance':
                    if ($cargoType === 'Solid') {
                        $formula   = 'R*W*D';
                        $variables = $symbol . $tto->allocated_rate . '*' . $tto->allocated_weight . '*' . $transport_order->distance;
                    } elseif ($cargoType === 'Liquid') {
                        $formula   = 'R*L*D';
                        $variables = $symbol . $tto->allocated_rate . '*' . $tto->allocated_litreage . '*' . $transport_order->distance;
                    }
                    break;
            }
        }

        $formulaBlock = trim(
            ($formula ? $formula : '') .
            ($formula && $variables ? ' ' : '') .
            ($variables ?: '')
        );

        // POD document
        $document   = TripDocument::where('trip_id', $trip->id)
                        ->where('title', 'POD')
                        ->first();
        $podNumber  = $document?->document_number ?? '';

        // Build the final description from meaningful chunks
        $segments = array_filter([
            $cargoDescription,
            $formulaBlock,
            $route,
            $regNumber,
            $podNumber,
        ]);

        return implode(' ', $segments);
    }

   


    public function updated($value){
        $this->validateOnly($value);
    }
    protected $messages =[

        'trip_id.required' => 'Trip field is required',
        'bank_account_id.required' => 'Bank Account field is required',

    ];

    protected $rules = [
        'trip_id' => 'required',
        'invoice_number' => 'required',
        'memo' => 'required',
        'subheading' => 'required',
        'expiry' => 'required',
        'date' => 'required',
        'footer' => 'required',
        'item_name' => 'required',
        'customer_name' => 'required|unique:customers,name,NULL,id,deleted_at,NULL|string|min:2',
    ];

    public function productNumber(){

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

        $product = Product::orderBy('id','desc')->first();

        if (!$product) {
            $product_number =  $initials .'AP'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $product->id + 1;
            $product_number =  $initials .'AP'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }

        return  $product_number;


    }

    public function showItem($key){
        $this->item_key = $key;
        $this->income_account_id = Account::where('name','Sales')->first()->id;
        $this->dispatchBrowserEvent('show-product_serviceModal');
    }

    public function storeItem(){
        // try{
        
            $product = new Product;
            $product->user_id = Auth::user()->id;
            $product->product_number = $this->productNumber();
            $product->name = $this->item_name;
            $product->description = $this->item_description;
            $product->price = $this->buy_price;
            $product->sell_price = $this->sell_price;
            $product->sell = $this->sell;
            $product->buy = $this->buy;
            $product->account_id = $this->income_account_id;
            $product->expense_account_id = $this->expense_account_id;
            $product->tax_id = $this->tax_id;
            $product->save(); 

            $this->selectedProduct[$this->item_key] = $product->id;
            $this->selectedAccount[$this->item_key] = $product->account_id;
            if (isset($product)) {
                if ($product->sell_price) {
                    $this->amount[$this->item_key] = $product->sell_price;
                }
                $this->qty[$this->item_key] = 1;
                $this->description[$this->item_key] = $product->description;
                if ($product->tax_id) {
                    $this->selectedTax[$this->item_key] = $product->tax_id;
                    $tax = Tax::find($product->tax_id);
                    if (isset($tax)) {
                        $this->tax_rate[$this->item_key] = $tax->rate;
                        $this->hs_code[$this->item_key] = $tax->hs_code;
                    }
                    
                }  
            }
    
            $this->dispatchBrowserEvent('hide-product_serviceModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Item Created Successfully!!")
            ]);
    
            // }
            //     catch(\Exception $e){
            //     // Set Flash Message
            //     $this->dispatchBrowserEvent('alert',[
            //         'type'=>'error',
            //         'message'=>"Something went wrong while creating item!!"
            //     ]);
            //  }
        }

        public function paymentNumber(){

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


 
  

    /**
     * Earned/Final invoices may only be raised once a trip has actually been
     * delivered (Offloaded); Advance invoices are specifically for billing
     * before that point, so they only require the trip to be approved and
     * not cancelled.
     */
    private function tripIsInvoiceable(?Trip $trip): bool
    {
        if (!$trip || strcasecmp((string) $trip->authorization, 'approved') !== 0) {
            return false;
        }

        if (strcasecmp((string) $trip->trip_status, 'Cancelled') === 0) {
            return false;
        }

        if ($this->invoice_type !== 'advance' && strcasecmp((string) $trip->trip_status, 'Offloaded') !== 0) {
            return false;
        }

        return true;
    }

    private function selectedTripsAreInvoiceable(): bool
    {
        if ($this->source == "Trip") {
            $tripIds = $this->multi_select
                ? (array) $this->selectedMultiTrip
                : array_filter((array) $this->selectedTrip);

            foreach ($tripIds as $tripId) {
                if (!$this->tripIsInvoiceable(Trip::find($tripId))) {
                    return false;
                }
            }
        }

        if ($this->source == "TTO") {
            $ttoIds = $this->multi_select
                ? (array) $this->selectedMultiTTO
                : array_filter((array) $this->selectedTTO);

            foreach ($ttoIds as $ttoId) {
                $tto = TripTransportOrder::find($ttoId);
                if (!$this->tripIsInvoiceable($tto?->trip)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Advance invoices need at least one trip-linked line so there's a trip
     * to watch for the Offload-triggered revenue reclass; custom lines (e.g.
     * a clearing fee) may still ride alongside those trip lines.
     */
    private function advanceInvoiceHasTripLine(): bool
    {
        if ($this->invoice_type !== 'advance') {
            return true;
        }

        if ($this->source == "Trip") {
            $tripIds = $this->multi_select
                ? array_filter((array) $this->selectedMultiTrip)
                : array_filter((array) $this->selectedTrip, fn ($id, $key) => !($this->is_custom_item[$key] ?? false) && !empty($id), ARRAY_FILTER_USE_BOTH);

            return count($tripIds) > 0;
        }

        if ($this->source == "TTO") {
            $ttoIds = $this->multi_select
                ? array_filter((array) $this->selectedMultiTTO)
                : array_filter((array) $this->selectedTTO, fn ($id, $key) => !($this->is_custom_item[$key] ?? false) && !empty($id), ARRAY_FILTER_USE_BOTH);

            return count($ttoIds) > 0;
        }

        return false;
    }

    /**
     * Guards the "Update Trip Freight" checkbox: only rows whose trip is not
     * already financially locked by another approved invoice may push their
     * amount back onto trips.freight. Checked before the transaction opens
     * so a violation aborts with no partial writes. Only applies to the
     * single-select "Trip" mode, where each row has its own editable amount
     * — multi-select rows already just copy trip->freight verbatim, so
     * there's nothing to push back.
     */
    private function selectedTripsAreFreightUpdateSafe(): bool
    {
        if ($this->source != "Trip" || $this->multi_select || empty($this->update_trip_freight)) {
            return true;
        }

        $safe = true;

        foreach ($this->update_trip_freight as $key => $shouldUpdate) {
            if (!$shouldUpdate) {
                continue;
            }

            $tripId = $this->selectedTrip[$key] ?? null;
            $trip = $tripId ? Trip::find($tripId) : null;

            if ($trip && $trip->is_financially_locked) {
                $this->addError('update_trip_freight.'.$key, "Trip #{$trip->trip_ref} is already part of an approved invoice - its freight cannot be overwritten from this invoice.");
                $safe = false;
            }
        }

        return $safe;
    }

    public function updatedCustomRef(){
        $this->checkUniqueReference('custom_ref', Invoice::class, 'custom_ref', null, 'invoice reference');
    }

    public function store(){

        if ($this->transporterDeductModeBlocks()) {
            return;
        }


        if (!$this->selectedTripsAreInvoiceable()) {
            $this->addError('selectedTrip', 'One or more selected trips are not eligible - Earned invoices require an approved, Offloaded trip; Advance invoices require an approved, non-cancelled trip.');
            return;
        }

        if (!$this->advanceInvoiceHasTripLine()) {
            $this->addError('invoice_type', 'Advance invoices need at least one trip-linked line - add a trip, or use an Earned invoice for a purely custom charge.');
            return;
        }

        if ($this->invoice_type === 'advance' && empty($this->advance_payment_type)) {
            $this->addError('advance_payment_type', 'Select whether this is a Partial/Down Payment or Full Payment advance invoice.');
            return;
        }

        if (!$this->selectedTripsAreFreightUpdateSafe()) {
            return;
        }

        $this->assertUniqueReference('custom_ref', Invoice::class, 'custom_ref', $this->custom_ref, null, 'invoice reference');

        $this->normalizeBaseCurrencyRate();

        DB::transaction(function () {

                $invoice = new Invoice;
                $invoice->user_id = Auth::user()->id;
                $invoice->company_id = $this->company_id ?? Null;
                $invoice->currency_id = $this->selectedCurrency ?? Null;
                $invoice->exchange_rate = is_numeric($this->exchange_rate) && $this->exchange_rate > 0 ? $this->exchange_rate : null;
                $invoice->fiscalize = $this->fiscalize_invoice;
                $invoice->customer_id = $this->selectedCustomer ?? Null;
                $invoice->transporter_id = $this->selectedTransporter ?? Null;
                $invoice->invoice_number = $this->invoice_number;
                $invoice->number = $this->number;
                $invoice->invoice_to = $this->invoice_to;
                $invoice->account_id = $this->income_account_id;
                $invoice->date = $this->date;
                $invoice->expiry = $this->expiry;
                $invoice->invoicing_values = $this->values;
                $invoice->purchase_order_number = $this->purchase_order_number;
                $invoice->quotation_id = $this->quotation_id ?: null;
                $invoice->sales_order_number = $this->sales_order_number;
                $invoice->custom_ref = trim((string) $this->custom_ref) !== '' ? trim($this->custom_ref) : null;
                $invoice->source = $this->source;
                $invoice->memo = $this->memo;
                $invoice->footer = $this->footer;
                $invoice->from_inventory = $this->from_inventory;
                $invoice->from_trips = $this->from_trips;
                $invoice->from_ttos = $this->from_ttos;
                $invoice->invoice_type = $this->invoice_type;
                $invoice->advance_payment_type = $this->invoice_type === 'advance' ? $this->advance_payment_type : null;
                $invoice->save();
                
                $validAccounts = BankAccount::whereIn('id', (array) $this->bank_account_id)->pluck('id')->toArray();
                if (!empty($validAccounts)) {
                    $invoice->bank_accounts()->sync($validAccounts);
                }
                $this->invoice_id = $invoice->id;

                $discount_account = Account::where('name','Sales Discounts')->first();

            if ($this->is_discount == True) {
                $discount = new Discount;
                $discount->user_id = Auth::user()->id;
                $discount->invoice_id = $invoice->id;
                $discount->account_id = $discount_account ? $discount_account->id : "";
                $discount->name = 'Discount';
                $discount->description = $this->discount_description;
                $discount->unit = $this->discount_unit;
                $discount->amount = $this->discount_amount;
                $discount->save();
            }

            if ($this->source == "Trip") {
              
                if($this->multi_select == True){
                    
                    foreach($this->selectedMultiTrip as $tripId){
                            $trip = Trip::find($tripId);
                            $delivery_note = $trip?->delivery_note;
                            $invoice_item = new InvoiceItem;
                            $invoice_item->invoice_id = $invoice->id;
                            $invoice_item->account_id = $this->income_account_id;
                            $invoice_item->multi_select = True;
                            $invoice_item->trip_id = $tripId;
                            $invoice_item->qty = 1;
                            if($this->values == "scheduled"){
                                $invoice_item->amount = $trip?->freight;
                            }elseif($this->values == "loading"){
                                $invoice_item->amount = $delivery_note?->loaded_freight;
                            }elseif($this->values == "offloading"){
                                $invoice_item->amount = $delivery_note?->offloaded_freight;
                            }
                           
                            $invoice_item->description = $this->setDescription($tripId);
                            $tax_rate = Null;
                           
                            if(!is_null($this->selectedMultiTax)){
                                
                                $tax = Tax::find($this->selectedMultiTax);
                                $invoice_item->tax_rate = $tax?->rate;
                                $tax_rate = $tax?->rate;
                                $invoice_item->hs_code = $tax?->hs_code;
                                $invoice_item->tax_id = $this->selectedMultiTax;
                
                            }
                            
                            $amount = $trip?->freight;
                            $qty = 1;
                            if ((isset($amount) && is_numeric($amount)) && ( isset($qty) && is_numeric($qty) ) ) {

                                $item_subtotal = $amount*$qty;
                                $invoice_item->subtotal = $item_subtotal;
                                $this->subtotal = $this->subtotal + $item_subtotal;

                            }
                            if (isset($tax_rate) && is_numeric($tax_rate)) {

                                $item_tax_amount = ($item_subtotal * ($tax_rate / 100 ));
                                $invoice_item->tax_amount =  $item_tax_amount;
                                $this->tax_amount = $this->tax_amount + $item_tax_amount;
                                $item_subtotal_incl = $item_tax_amount + $item_subtotal;
                                $invoice_item->subtotal_incl =  $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;

                            }else{
                                $item_subtotal_incl = $item_subtotal;
                                $invoice_item->subtotal_incl = $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;
                            }
                            
                            if ((isset($this->exchange_rate) && is_numeric($this->exchange_rate))) {
                                $invoice_item->exchange_rate = $this->exchange_rate;
                                $invoice_item->exchange_amount = $this->exchange_rate * $item_subtotal_incl ;
                            }
                            $invoice_item->save();
                        
                    }

                    }else{


                    foreach($this->qty as $key => $value){

                            $invoice_item = new InvoiceItem;
                            $invoice_item->invoice_id = $invoice->id;
                            if (isset($this->selectedAccount[$key])) {
                                $invoice_item->account_id = $this->selectedAccount[$key];
                            }
                            if (isset($this->selectedTrip[$key])) {
                                $invoice_item->trip_id = $this->selectedTrip[$key];
                                $invoice_item->recharge_amount = $this->recharge_amount[$key] ?? null;
                            }
                            if (isset($this->selectedProduct[$key])) {
                                $invoice_item->product_id = $this->selectedProduct[$key];
                            }
                            if (isset($this->is_custom_item[$key])) {
                                $invoice_item->is_custom_item = $this->is_custom_item[$key];
                            }
                            if (isset($this->update_trip_freight[$key])) {
                                $invoice_item->is_update_trip_freight = (bool) $this->update_trip_freight[$key];
                            }
                            if (isset($this->qty[$key])) {
                                $invoice_item->qty = $this->qty[$key];
                            }
                            if (isset($this->amount[$key])) {
                                $invoice_item->amount = $this->amount[$key];
                            }
                            if (isset($this->description[$key])) {
                               
                                $invoice_item->description = $this->description[$key];
                            }
                            if (isset($this->tax_rate[$key])) {
                                $invoice_item->tax_rate = $this->tax_rate[$key];
                            }
                            if (isset($this->hs_code[$key])) {
                                $invoice_item->hs_code = $this->hs_code[$key];
                            }
                            if (isset($this->selectedTax[$key])) {
                                $invoice_item->tax_id = $this->selectedTax[$key];
                            }
                            if ((isset($this->amount[$key]) && is_numeric($this->amount[$key])) && ( isset($this->qty[$key]) && is_numeric($this->qty[$key]) ) ) {

                                $item_subtotal = $this->amount[$key]*$this->qty[$key];
                                $invoice_item->subtotal = $item_subtotal;
                                $this->subtotal = $this->subtotal + $item_subtotal;

                            }
                            if ((isset($this->tax_rate[$key]) && is_numeric($this->tax_rate[$key])) && isset($this->selectedTax[$key])) {

                                $item_tax_amount = ($item_subtotal * ($this->tax_rate[$key] / 100 ));
                                $invoice_item->tax_amount =  $item_tax_amount;
                                $this->tax_amount = $this->tax_amount + $item_tax_amount;
                                $item_subtotal_incl = $item_tax_amount + $item_subtotal;
                                $invoice_item->subtotal_incl =  $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;

                            }else{
                                $item_subtotal_incl = $item_subtotal;
                                $invoice_item->subtotal_incl = $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;
                            }
                            
                            if ((isset($this->exchange_rate) && is_numeric($this->exchange_rate))) {
                                $invoice_item->exchange_rate = $this->exchange_rate;
                                $invoice_item->exchange_amount = $this->exchange_rate * $item_subtotal_incl ;
                            }
                            $invoice_item->save();
                            // Note: trips.freight is NOT updated here even when
                            // is_update_trip_freight is checked - that only happens
                            // once this invoice is authorized (approved), via
                            // InvoiceTripFreightSyncService, wired into
                            // InvoiceObserver alongside the journal posting trigger.
                            // Keeps trip figures untouched for an invoice that may
                            // still be rejected.

                    }
                }

            }
            elseif ($this->source == "TTO") {
              
                if($this->multi_select == True){
                    
                    foreach($this->selectedMultiTTO as $ttoId){
                            $tto = TripTransportOrder::find($ttoId);
                            $delivery_note = $tto?->delivery_note;
                            $invoice_item = new InvoiceItem;
                            $invoice_item->invoice_id = $invoice->id;
                            $invoice_item->account_id = $this->income_account_id;
                            $invoice_item->multi_select = True;
                            $invoice_item->trip_transport_order_id = $ttoId;
                            $invoice_item->qty = 1;
                            if($this->values == "scheduled"){
                                $invoice_item->amount = $tto?->allocated_freight;
                            }elseif($this->values == "loading"){
                                $invoice_item->amount = $delivery_note?->loaded_freight;
                            }elseif($this->values == "offloading"){
                                $invoice_item->amount = $delivery_note?->offloaded_freight;
                            }
                           
                            $invoice_item->description = $this->setTTODescription($ttoId);
                            $tax_rate = Null;
                           
                            if(!is_null($this->selectedMultiTax)){
                                
                                $tax = Tax::find($this->selectedMultiTax);
                                $invoice_item->tax_rate = $tax?->rate;
                                $tax_rate = $tax?->rate;
                                $invoice_item->hs_code = $tax?->hs_code;
                                $invoice_item->tax_id = $this->selectedMultiTax;
                
                            }
                            
                            $amount = $tto?->allocated_freight;
                            $qty = 1;
                            if ((isset($amount) && is_numeric($amount)) && ( isset($qty) && is_numeric($qty) ) ) {

                                $item_subtotal = $amount*$qty;
                                $invoice_item->subtotal = $item_subtotal;
                                $this->subtotal = $this->subtotal + $item_subtotal;

                            }
                            if (isset($tax_rate) && is_numeric($tax_rate)) {

                                $item_tax_amount = ($item_subtotal * ($tax_rate / 100 ));
                                $invoice_item->tax_amount =  $item_tax_amount;
                                $this->tax_amount = $this->tax_amount + $item_tax_amount;
                                $item_subtotal_incl = $item_tax_amount + $item_subtotal;
                                $invoice_item->subtotal_incl =  $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;

                            }else{
                                $item_subtotal_incl = $item_subtotal;
                                $invoice_item->subtotal_incl = $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;
                            }
                            
                            if ((isset($this->exchange_rate) && is_numeric($this->exchange_rate))) {
                                $invoice_item->exchange_rate = $this->exchange_rate;
                                $invoice_item->exchange_amount = $this->exchange_rate * $item_subtotal_incl ;
                            }
                            $invoice_item->save();
                        
                    }

                    }else{

                    foreach($this->qty as $key => $value){

                            $invoice_item = new InvoiceItem;
                            $invoice_item->invoice_id = $invoice->id;
                            if (isset($this->selectedAccount[$key])) {
                                $invoice_item->account_id = $this->selectedAccount[$key];
                            }
                            if (isset($this->selectedTTO[$key])) {
                                $invoice_item->trip_transport_order_id = $this->selectedTTO[$key];
                                $invoice_item->recharge_amount = $this->recharge_amount[$key] ?? null;
                            }
                            if (isset($this->selectedProduct[$key])) {
                                $invoice_item->product_id = $this->selectedProduct[$key];
                            }
                            if (isset($this->is_custom_item[$key])) {
                                $invoice_item->is_custom_item = $this->is_custom_item[$key];
                            }
                            if (isset($this->qty[$key])) {
                                $invoice_item->qty = $this->qty[$key];
                            }
                            if (isset($this->amount[$key])) {
                                $invoice_item->amount = $this->amount[$key];
                            }
                            if (isset($this->description[$key])) {
                               
                                $invoice_item->description = $this->description[$key];
                            }
                            if (isset($this->tax_rate[$key])) {
                                $invoice_item->tax_rate = $this->tax_rate[$key];
                            }
                            if (isset($this->hs_code[$key])) {
                                $invoice_item->hs_code = $this->hs_code[$key];
                            }
                            if (isset($this->selectedTax[$key])) {
                                $invoice_item->tax_id = $this->selectedTax[$key];
                            }
                            if ((isset($this->amount[$key]) && is_numeric($this->amount[$key])) && ( isset($this->qty[$key]) && is_numeric($this->qty[$key]) ) ) {

                                $item_subtotal = $this->amount[$key]*$this->qty[$key];
                                $invoice_item->subtotal = $item_subtotal;
                                $this->subtotal = $this->subtotal + $item_subtotal;

                            }
                            if ((isset($this->tax_rate[$key]) && is_numeric($this->tax_rate[$key])) && isset($this->selectedTax[$key])) {

                                $item_tax_amount = ($item_subtotal * ($this->tax_rate[$key] / 100 ));
                                $invoice_item->tax_amount =  $item_tax_amount;
                                $this->tax_amount = $this->tax_amount + $item_tax_amount;
                                $item_subtotal_incl = $item_tax_amount + $item_subtotal;
                                $invoice_item->subtotal_incl =  $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;

                            }else{
                                $item_subtotal_incl = $item_subtotal;
                                $invoice_item->subtotal_incl = $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;
                            }
                            
                            if ((isset($this->exchange_rate) && is_numeric($this->exchange_rate))) {
                                $invoice_item->exchange_rate = $this->exchange_rate;
                                $invoice_item->exchange_amount = $this->exchange_rate * $item_subtotal_incl ;
                            }
                            $invoice_item->save();
                    
                    }
                }
                    
            }
            elseif ($this->source == "Rental") {
            
                    foreach($this->qty as $key => $value){

                            $invoice_item = new InvoiceItem;
                            $invoice_item->invoice_id = $invoice->id;
                            if (isset($this->selectedAccount[$key])) {
                                $invoice_item->account_id = $this->selectedAccount[$key];
                            }
                            if (isset($this->selectedRental[$key])) {
                                $invoice_item->rental_id = $this->selectedRental[$key];
                            }
                            if (isset($this->selectedProduct[$key])) {
                                $invoice_item->product_id = $this->selectedProduct[$key];
                            }
                            if (isset($this->is_custom_item[$key])) {
                                $invoice_item->is_custom_item = $this->is_custom_item[$key];
                            }
                            if (isset($this->qty[$key])) {
                                $invoice_item->qty = $this->qty[$key];
                            }
                            if (isset($this->amount[$key])) {
                                $invoice_item->amount = $this->amount[$key];
                            }
                            if (isset($this->description[$key])) {
                               
                                $invoice_item->description = $this->description[$key];
                            }
                            if (isset($this->tax_rate[$key])) {
                                $invoice_item->tax_rate = $this->tax_rate[$key];
                            }
                            if (isset($this->hs_code[$key])) {
                                $invoice_item->hs_code = $this->hs_code[$key];
                            }
                            if (isset($this->selectedTax[$key])) {
                                $invoice_item->tax_id = $this->selectedTax[$key];
                            }
                            if ((isset($this->amount[$key]) && is_numeric($this->amount[$key])) && ( isset($this->qty[$key]) && is_numeric($this->qty[$key]) ) ) {

                                $item_subtotal = $this->amount[$key]*$this->qty[$key];
                                $invoice_item->subtotal = $item_subtotal;
                                $this->subtotal = $this->subtotal + $item_subtotal;

                            }
                            if ((isset($this->tax_rate[$key]) && is_numeric($this->tax_rate[$key])) && isset($this->selectedTax[$key])) {

                                $item_tax_amount = ($item_subtotal * ($this->tax_rate[$key] / 100 ));
                                $invoice_item->tax_amount =  $item_tax_amount;
                                $this->tax_amount = $this->tax_amount + $item_tax_amount;
                                $item_subtotal_incl = $item_tax_amount + $item_subtotal;
                                $invoice_item->subtotal_incl =  $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;

                            }else{
                                $item_subtotal_incl = $item_subtotal;
                                $invoice_item->subtotal_incl = $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;
                            }
                            
                            if ((isset($this->exchange_rate) && is_numeric($this->exchange_rate))) {
                                $invoice_item->exchange_rate = $this->exchange_rate;
                                $invoice_item->exchange_amount = $this->exchange_rate * $item_subtotal_incl ;
                            }
                            $invoice_item->save();
                
                    }
                    
            }
            elseif ($this->source == "Transport Order") {

                    // One freight line per selected transport order (qty 1, amount
                    // = the order's freight). The transport_order_id link lets the
                    // order's trips show as invoiced.
                    foreach($this->qty as $key => $value){

                            $invoice_item = new InvoiceItem;
                            $invoice_item->invoice_id = $invoice->id;
                            if (isset($this->selectedAccount[$key])) {
                                $invoice_item->account_id = $this->selectedAccount[$key];
                            }
                            if (isset($this->selectedTransportOrder[$key])) {
                                $invoice_item->transport_order_id = $this->selectedTransportOrder[$key];
                            }
                            if (isset($this->selectedProduct[$key])) {
                                $invoice_item->product_id = $this->selectedProduct[$key];
                            }
                            if (isset($this->is_custom_item[$key])) {
                                $invoice_item->is_custom_item = $this->is_custom_item[$key];
                            }
                            if (isset($this->qty[$key])) {
                                $invoice_item->qty = $this->qty[$key];
                            }
                            if (isset($this->amount[$key])) {
                                $invoice_item->amount = $this->amount[$key];
                            }
                            if (isset($this->description[$key])) {
                                $invoice_item->description = $this->description[$key];
                            }
                            if (isset($this->tax_rate[$key])) {
                                $invoice_item->tax_rate = $this->tax_rate[$key];
                            }
                            if (isset($this->hs_code[$key])) {
                                $invoice_item->hs_code = $this->hs_code[$key];
                            }
                            if (isset($this->selectedTax[$key])) {
                                $invoice_item->tax_id = $this->selectedTax[$key];
                            }
                            if ((isset($this->amount[$key]) && is_numeric($this->amount[$key])) && ( isset($this->qty[$key]) && is_numeric($this->qty[$key]) ) ) {

                                $item_subtotal = $this->amount[$key]*$this->qty[$key];
                                $invoice_item->subtotal = $item_subtotal;
                                $this->subtotal = $this->subtotal + $item_subtotal;

                            }
                            if ((isset($this->tax_rate[$key]) && is_numeric($this->tax_rate[$key])) && isset($this->selectedTax[$key])) {

                                $item_tax_amount = ($item_subtotal * ($this->tax_rate[$key] / 100 ));
                                $invoice_item->tax_amount =  $item_tax_amount;
                                $this->tax_amount = $this->tax_amount + $item_tax_amount;
                                $item_subtotal_incl = $item_tax_amount + $item_subtotal;
                                $invoice_item->subtotal_incl =  $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;

                            }else{
                                $item_subtotal_incl = $item_subtotal;
                                $invoice_item->subtotal_incl = $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;
                            }

                            if ((isset($this->exchange_rate) && is_numeric($this->exchange_rate))) {
                                $invoice_item->exchange_rate = $this->exchange_rate;
                                $invoice_item->exchange_amount = $this->exchange_rate * $item_subtotal_incl ;
                            }
                            $invoice_item->save();

                    }

            }
            elseif ($this->source == "Booking") {

                    foreach($this->selectedBooking as $key => $value){

                            $invoice_item = new InvoiceItem;
                            $invoice_item->invoice_id = $invoice->id;
                            if (isset($this->selectedAccount[$key])) {
                                $invoice_item->account_id = $this->selectedAccount[$key];
                            }
                            if (isset($this->selectedBooking[$key])) {
                                $invoice_item->booking_id = $this->selectedBooking[$key];
                            }
                            if (isset($this->qty[$key])) {
                                $invoice_item->qty = $this->qty[$key];
                            }
                            if (isset($this->amount[$key])) {
                                $invoice_item->amount = $this->amount[$key];
                            }
                            if (isset($this->description[$key])) {
                                $invoice_item->description = $this->description[$key];
                            }
                            if (isset($this->tax_rate[$key])) {
                                $invoice_item->tax_rate = $this->tax_rate[$key];
                            }
                            if (isset($this->hs_code[$key])) {
                                $invoice_item->hs_code = $this->hs_code[$key];
                            }
                            if (isset($this->selectedTax[$key])) {
                                $invoice_item->tax_id = $this->selectedTax[$key];
                            }
                            if ((isset($this->amount[$key]) && is_numeric($this->amount[$key])) && ( isset($this->qty[$key]) && is_numeric($this->qty[$key]) ) ) {

                                $item_subtotal = $this->amount[$key]*$this->qty[$key];
                                $invoice_item->subtotal = $item_subtotal;
                                $this->subtotal = $this->subtotal + $item_subtotal;

                            }
                            if ((isset($this->tax_rate[$key]) && is_numeric($this->tax_rate[$key])) && isset($this->selectedTax[$key])) {

                                $item_tax_amount = ($item_subtotal * ($this->tax_rate[$key] / 100 ));
                                $invoice_item->tax_amount =  $item_tax_amount;
                                $this->tax_amount = $this->tax_amount + $item_tax_amount;
                                $item_subtotal_incl = $item_tax_amount + $item_subtotal;
                                $invoice_item->subtotal_incl =  $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;

                            }else{
                                $item_subtotal_incl = $item_subtotal;
                                $invoice_item->subtotal_incl = $item_subtotal_incl;
                                $this->total =  $this->total + $item_subtotal_incl;
                            }
                            
                            if ((isset($this->exchange_rate) && is_numeric($this->exchange_rate))) {
                                $invoice_item->exchange_rate = $this->exchange_rate;
                                $invoice_item->exchange_amount = $this->exchange_rate * $item_subtotal_incl ;
                            }
                            $invoice_item->save();
                
                    }
                    
            }
            elseif ($this->source == "Generic") {

                foreach($this->selectedProduct as $key => $value){
                    
                    $invoice_item = new InvoiceItem;
                    $invoice_item->invoice_id = $invoice->id;
                    if (isset($this->selectedAccount[$key])) {
                        $invoice_item->account_id = $this->selectedAccount[$key];
                    }
                    if (isset($this->selectedProduct[$key])) {
                        $invoice_item->product_id = $this->selectedProduct[$key];
                    }
                    if (isset($this->qty[$key])) {
                        $invoice_item->qty = $this->qty[$key];
                    }
                    if (isset($this->amount[$key])) {
                        $invoice_item->amount = $this->amount[$key];
                    }
                    if (isset($this->description[$key])) {
                        $invoice_item->description = $this->description[$key];
                    }
                    if (isset($this->tax_rate[$key])) {
                        $invoice_item->tax_rate = $this->tax_rate[$key];
                    }
                    if (isset($this->hs_code[$key])) {
                        $invoice_item->hs_code = $this->hs_code[$key];
                    }
                    if (isset($this->selectedTax[$key])) {
                        $invoice_item->tax_id = $this->selectedTax[$key];
                    }
                    if ((isset($this->amount[$key]) && is_numeric($this->amount[$key])) && ( isset($this->qty[$key]) && is_numeric($this->qty[$key]) ) ) {

                        $item_subtotal = $this->amount[$key]*$this->qty[$key];
                        $invoice_item->subtotal = $item_subtotal;
                        $this->subtotal = $this->subtotal + $item_subtotal;

                    }
                    if (isset($this->tax_rate[$key]) && is_numeric($this->tax_rate[$key])) {

                        $item_tax_amount = ($item_subtotal * ($this->tax_rate[$key] / 100 ));
                        $invoice_item->tax_amount =  $item_tax_amount;
                        $this->tax_amount = $this->tax_amount + $item_tax_amount;
                        $item_subtotal_incl = $item_tax_amount + $item_subtotal;
                        $invoice_item->subtotal_incl =  $item_subtotal_incl;
                        $this->total =  $this->total + $item_subtotal_incl;

                    }else{
                        $item_subtotal_incl = $item_subtotal;
                        $invoice_item->subtotal_incl = $item_subtotal_incl;
                        $this->total =  $this->total + $item_subtotal_incl;
                    }
                    
                    if ((isset($this->exchange_rate) && is_numeric($this->exchange_rate))) {
                        $invoice_item->exchange_rate = $this->exchange_rate;
                        $invoice_item->exchange_amount = $this->exchange_rate * $item_subtotal_incl ;
                    }
                    $invoice_item->save();
                }

            }elseif ($this->source == "Inventory") {

                foreach($this->selectedInventory as $key => $value){
                    $invoice_item = new InvoiceItem;
                    $invoice_item->invoice_id = $invoice->id;
                    if($this->selectedInventory[$key]){
                        $inventory = Inventory::find($this->selectedInventory[$key]);
                        $product = $inventory->product;
                        $invoice_item->product_id = $product->id;
                        $invoice_item->inventory_id = $this->selectedInventory[$key];
                    }

                    if (isset($this->qty[$key])) {
                        $invoice_item->qty = $this->qty[$key];
                    }
                    if (isset($this->weight[$key])) {
                        $invoice_item->weight = $this->weight[$key];
                    }
                    if (isset($this->measurement[$key])) {
                        $invoice_item->measurement = $this->measurement[$key];
                    }
                    if (isset($this->tax_rate[$key])) {
                        $invoice_item->tax_rate = $this->tax_rate[$key];
                    }
                    if (isset($this->hs_code[$key])) {
                        $invoice_item->hs_code = $this->hs_code[$key];
                    }
                    if (isset($this->selectedTax[$key])) {
                        $invoice_item->tax_id = $this->selectedTax[$key];
                    }
                    if (isset($this->amount[$key])) {
                        $invoice_item->amount = $this->amount[$key];
                    }
                    if (isset($this->description[$key])) {
                        $invoice_item->description = $this->description[$key];
                    }
                    if ((isset($this->amount[$key]) && is_numeric($this->amount[$key])) && ( isset($this->qty[$key]) && is_numeric($this->qty[$key]) ) ) {

                        $item_subtotal = $this->amount[$key]*$this->qty[$key];
                        $invoice_item->subtotal = $item_subtotal;
                        $this->subtotal = $this->subtotal + $item_subtotal;
        
                    }
                    if (isset($this->tax_rate[$key]) && is_numeric($this->tax_rate[$key])) {
        
                        $item_tax_amount = ($item_subtotal * ($this->tax_rate[$key] / 100 ));
                        $invoice_item->tax_amount =  $item_tax_amount;
                        $this->tax_amount = $this->tax_amount + $item_tax_amount;
                        $item_subtotal_incl = $item_tax_amount + $item_subtotal;
                        $invoice_item->subtotal_incl =  $item_subtotal_incl;
                        $this->total =  $this->total + $item_subtotal_incl;
        
                    }else{
                        $item_subtotal_incl = $item_subtotal;
                        $invoice_item->subtotal_incl = $item_subtotal_incl;
                        $this->total =  $this->total + $item_subtotal_incl;
                    }
                
                    $invoice_item->save();

                
                    $dispatch = new InventoryDispatch;
                    $dispatch->user_id = Auth::user()->id;
                    $dispatch->inventory_id = $this->selectedInventory[$key];
                    $dispatch->invoice_id = $invoice->id;
                    $dispatch->issue_date = $invoice->date;
                    $dispatch->weight = $this->weight[$key];
                    $dispatch->measurment = $this->measurement[$key];
                    $dispatch->save();
                    
            
                    $inventory = Inventory::find($this->selectedInventory[$key]);
            
                    if ((isset($inventory->balance) && is_numeric($inventory->balance) && $inventory->balance > 0) && (isset($this->weight[$key]) && is_numeric($this->weight[$key]) && $this->weight[$key] > 0)) {
                        $inventory->balance = $inventory->balance - $this->weight[$key];
                        if ($inventory->balance <= 0) {
                            $inventory->status = 0;
                        }
                        $inventory->update();
                    }

                }

               

                


            }



            if (isset($discount)) {
                if($this->discount_unit == "currency"){
                    $this->total = $this->total - $this->discount_amount;
                }elseif($this->discount_unit == "percentage"){
                    if ((is_numeric($this->discount_amount) && $this->discount_amount > 0) && ( is_numeric($this->total) && $this->total > 0)) {
                        $discount_amount = ($this->discount_amount/100)*$this->total;
                        $this->total = $this->total - $discount_amount;
                    }
                }
            }
           

            $invoice = Invoice::find($invoice->id);
            $invoice->tax_amount =  $this->tax_amount;
            $invoice->subtotal = $this->subtotal;
            $invoice->total = $this->total;
            $invoice->exchange_rate = $this->exchange_rate;
            $invoice->exchange_amount = $this->exchange_amount;
            $invoice->balance = $this->total;
            $invoice->update();

           
        
            $notifications = Notification::where('when','before')->where('category','Invoice Authorization')->where('status',1)->get();

            if ($notifications->isNotEmpty()) {
                foreach ($notifications as $notification) {
                    if($notification && isset($notification->category)){
                    $email = $notification->email ?? $notification->employee->email ?? null;
                    if($email){
                        Mail::to($email)->send(new PendingNotificationEmails($this->company, $notification, $invoice));
                    }
                    }
                }
            }


            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Invoice Created Successfully!!")
            ]);

            return redirect()->route('invoices.index');

        });
    
    }

    public function invoiceDate(){
        if ($this->expiry == "") {
            $this->expiry  = $this->date;
        }
    }

    public function updatedSelectedCurrency($id){
        if (!is_null($id)) {
            $this->selected_currency = Currency::find($id);
            $this->invoice_currency = $this->selectedCurrency;
            $this->bank_accounts = BankAccount::where('company_id',$this->company->id)->orderBy('name','asc')->get();
            if($id != $this->company->currency_id){
                $predefined_exchange_rate = ExchangeRate::where('currency_id', $id)
                    ->where('status', 1)
                    ->where('expiry', '>', Carbon::today())
                    ->first();
                // Never carry the previously picked currency's rate over.
                $this->exchange_rate = $predefined_exchange_rate ? $predefined_exchange_rate->exchange_rate : null;
            } else {
                // Reporting currency: always 1. A rate left over from e.g.
                // ZAR picked earlier used to be saved on the USD invoice
                // (TPI00007 -> 31,920 FX loss on payment).
                $this->exchange_rate = 1;
            }
        }
    }

    /**
     * Save-time guard: an invoice in the company's own currency is stored
     * with rate 1 whatever the (hidden) rate field holds.
     */
    private function normalizeBaseCurrencyRate(): void
    {
        if ($this->selectedCurrency && $this->company && (int) $this->selectedCurrency === (int) $this->company->currency_id) {
            $this->exchange_rate = 1;
        }
    }

      public function refresh($category){

        if($category == "customers"){

            $this->customers = Customer::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Customers Refreshed Successfully!!.")
            ]);

        }
        elseif($category == "transporters"){

            $this->transporters = Transporter::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Transporters Refreshed Successfully!!.")
            ]);

        }
        elseif($category == "products"){

            $this->products = Product::where('sell',True)->where('status',True)->orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Products & Services Refreshed Successfully!!.")
            ]);

        }
        elseif($category == "bank_accounts"){
            $this->bank_accounts = BankAccount::where('company_id',$this->company->id)->orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Bank Accounts Refreshed Successfully!!.")
            ]);
        }
    }

    public function getTripsProperty(){

            $query = Trip::query()
            ->with('transporter:id,name','customer:id,name','loading_point:id,name','offloading_point:id,name','currency')
            ->where('authorization','approved')
            ->where('trip_status','!=', 'Cancelled')
            ->when($this->invoice_type !== 'advance', function ($q) {
                $q->where('trip_status', 'Offloaded');
            })
            ->has('trip_transport_orders', '<=', 1)
            ->when($this->invoice_to === 'Customer', function ($q) {
                $q->where('currency_id', $this->selectedCurrency);
            })
            ->when($this->invoice_to === 'Transporter', function ($q) {
                $q->where('transporter_agreement', True);
            });

                 // Date window
            if ($this->from && $this->to ) {
                $from = Carbon::parse($this->from)->startOfDay();
                $to   = Carbon::parse($this->to)->endOfDay();
                $query->whereBetween($this->trip_filter, [$from, $to]);
            } else {
                $query->whereBetween($this->trip_filter, [
                    now()->startOfMonth(),
                    now()->endOfMonth(),
                ]);
            }

            if($this->selectedCustomer){
                $query->where('customer_id', $this->selectedCustomer);
            }
            if($this->selectedTransporter){
                $query->where('transporter_id', $this->selectedTransporter);
            }

            if (filled($this->searchTrip)) {
            $term = '%'.$this->searchTrip.'%';

            $query->where(function ($q) use ($term) {
                $q->where('trip_number', 'like', $term)
                ->orWhere('start_date', 'like', $term)
                ->orWhere('turnover', 'like', $term)
                ->orWhere('freight', 'like', $term)
                ->orWhereHas('horse', function ($qq) use ($term) {
                return $qq->where('registration_number', 'like', $term)
                        ->where('fleet_number', 'like', $term);
                })
                ->orWhereHas('vehicle', function ($qq) use ($term)  {
                return $qq->where('registration_number', 'like', $term)
                            ->where('fleet_number', 'like', $term);
                })
                ->orWhereHas('trip_documents', function ($qq) use ($term) {
                return $qq->where('document_number', 'like', $term);
                });
            });
        }

         return $query->orderByDesc($this->trip_filter)->get();

    }
    
    public function getTripTransportOrdersProperty()
    {
        $query = TripTransportOrder::query()
            ->with([
                'trip.horse',
                'trip.vehicle',
                'trip.trip_documents',
                'transport_order.customer',
                'transport_order.currency',
            ])
            ->whereHas('trip', function ($q) {
                $q->where('authorization', 'approved')
                  ->where('trip_status', '!=', 'Cancelled')
                  ->when($this->invoice_type !== 'advance', function ($qq) {
                      $qq->where('trip_status', 'Offloaded');
                  });
            })
            ->when($this->invoice_to === 'Customer', function ($q) {
                $q->where('currency_id', $this->selectedCurrency);
            })
            ->when($this->invoice_to === 'Transporter', function ($q) {
                $q->whereHas('trip', function ($qq) {
                    $qq->where('transporter_agreement', true);
                });
            });

        // Date window via trip
        if ($this->from && $this->to) {
            $from = Carbon::parse($this->from)->startOfDay();
            $to   = Carbon::parse($this->to)->endOfDay();

            $query->whereHas('trip', function ($q) use ($from, $to) {
                $q->whereBetween($this->trip_filter, [$from, $to]);
            });
        } else {
            $query->whereHas('trip', function ($q) {
                $q->whereBetween($this->trip_filter, [
                    now()->startOfMonth(),
                    now()->endOfMonth(),
                ]);
            });
        }

        // Customer / transporter via transport order
        if ($this->selectedCustomer) {
            $query->whereHas('transport_order', function ($q) {
                $q->where('customer_id', $this->selectedCustomer);
            });
        }

        if ($this->selectedTransporter) {
            $query->whereHas('trip', function ($q) {
                $q->where('transporter_id', $this->selectedTransporter);
            });
        }

        if (filled($this->searchTTO)) {
            $term = '%' . $this->searchTTO . '%';

            $query->where(function ($q) use ($term) {
                $q->whereHas('trip', function ($qq) use ($term) {
                    $qq->where('trip_number', 'like', $term)
                        ->orWhere('start_date', 'like', $term)
                        ->orWhere('turnover', 'like', $term)
                        ->orWhere('freight', 'like', $term)
                        ->orWhereHas('horse', function ($qqq) use ($term) {
                            $qqq->where('registration_number', 'like', $term)
                                ->orWhere('fleet_number', 'like', $term);
                        })
                        ->orWhereHas('vehicle', function ($qqq) use ($term) {
                            $qqq->where('registration_number', 'like', $term)
                                ->orWhere('fleet_number', 'like', $term);
                        })
                        ->orWhereHas('trip_documents', function ($qqq) use ($term) {
                            $qqq->where('document_number', 'like', $term);
                        });
                });
            });
        }

        return $query
            ->whereHas('trip')
            ->with([
                'trip' => function ($q) {
                    $q->orderByDesc($this->trip_filter);
                }
            ])
            ->get()
            ->sortByDesc(fn ($item) => optional($item->trip)->{$this->trip_filter})
            ->values();
    }

    public function updatedSource($value){
            if(!$value){
                return;
            }
            if($value == "Trip"){
                $this->from_trips = True;
            }
            elseif($value == "Inventory"){
                 $this->from_inventory = True;
            }
            elseif($value == "TTO"){
                 $this->from_ttos = True;
            }
            elseif($value == "Transport Order"){
                 $this->from_transport_orders = True;
            }
    }

    /**
     * Populate a "Transport Order" invoice line: description from the order's
     * cargo details, qty 1, amount = its freight. Mirrors updatedSelectedTTO.
     */
    public function updatedSelectedTransportOrder($id, $key){
        if (is_null($id)) {
            return;
        }

        $transport_order = TransportOrder::find($id);
        if (! $transport_order) {
            return;
        }

        if ($this->invoice_to == "Customer") {
            $this->amount[$key]      = $transport_order->freight;
            $this->description[$key] = $this->setTransportOrderDescription($id);
        }

        $this->qty[$key]             = 1;
        $this->selectedAccount[$key] = $this->income_account_id;
    }

    /** Description for a Transport Order line (its cargo details + reference). */
    protected function setTransportOrderDescription($id){
        $transport_order = TransportOrder::find($id);
        if (! $transport_order) {
            return null;
        }

        $ref  = $transport_order->transport_order_number ? ('Transport Order ' . $transport_order->transport_order_number) : 'Transport Order';
        $body = $transport_order->cargo_details ?: (optional($transport_order->cargo)->name ?? '');

        return trim($ref . ($body !== '' ? ' - ' . $body : ''));
    }
 
    public function getBookingsProperty(){

            $query = Booking::query()
            ->with('transporter','horse','trailer','vehicle','asset','service_type','ticket')
            ->where('authorization','approved')
            ->where('transaction_type','income')
            ->where('status', 0);
            if($this->invoice_to == "Transporter"){
                $query->where('transporter_id', $this->selectedTransporter);
            }

                 // Date window
            if ($this->from && $this->to ) {
                $from = Carbon::parse($this->from)->startOfDay();
                $to   = Carbon::parse($this->to)->endOfDay();
                $query->whereBetween($this->booking_filter, [$from, $to]);
            } else {
                $query->whereBetween($this->booking_filter, [
                    now()->startOfMonth(),
                    now()->endOfMonth(),
                ]);
            }

           

            if (filled($this->searchBooking)) {
            $term = '%'.$this->searchBooking.'%';

            $query->where(function ($q) use ($term) {
                $q->where('booking_number', 'like', $term)
                ->orWhere('in_date', 'like', $term)
                ->orWhere('turnover', 'like', $term)
                ->orWhere('freight', 'like', $term)
                ->orWhereHas('horse', function ($qq) use ($term) {
                return $qq->where('registration_number', 'like', $term)
                        ->where('fleet_number', 'like', $term);
                })
                ->orWhereHas('trailer', function ($qq) use ($term) {
                return $qq->where('registration_number', 'like', $term)
                        ->where('fleet_number', 'like', $term);
                })
                ->orWhereHas('vehicle', function ($qq) use ($term)  {
                return $qq->where('registration_number', 'like', $term)
                            ->where('fleet_number', 'like', $term);
                });
            });
        }

         return $query->orderByDesc($this->booking_filter)->get();

    }
 
    public function getRentalsProperty(){

            $query = Rental::query()
            ->with('transporter','customer','driver','vehicle')
            ->whereIn('status',['Active','Reserved']);
                 // Date window
            if ($this->from && $this->to ) {
                $from = Carbon::parse($this->from)->startOfDay();
                $to   = Carbon::parse($this->to)->endOfDay();
                $query->whereBetween($this->rental_filter, [$from, $to]);
            } else {
                $query->whereBetween($this->rental_filter, [
                    now()->startOfMonth(),
                    now()->endOfMonth(),
                ]);
            }

            if (filled($this->searchRental)) {
            $term = '%'.$this->searchRental.'%';

            $query->where(function ($q) use ($term) {
                $q->where('car_rental_number', 'like', $term)
                ->orWhere('pickup_at', 'like', $term)
                ->orWhere('due_at', 'like', $term)
                ->orWhere('rate_amount', 'like', $term)
                ->orWhereHas('customer', function ($qq) use ($term) {
                return $qq->where('name', 'like', $term);
                })
                ->orWhereHas('transporter', function ($qq) use ($term) {
                return $qq->where('name', 'like', $term);
                })
                ->orWhereHas('vehicle', function ($qq) use ($term)  {
                return $qq->where('registration_number', 'like', $term)
                            ->where('fleet_number', 'like', $term);
                });
            });
        }

         return $query->orderByDesc($this->rental_filter)->get();

    }

    /** Transport orders available to invoice (customer's, not yet invoiced). */
    public function getTransportOrdersProperty(){

        $query = \App\Models\TransportOrder::query()
            ->with('customer','currency','cargo')
            ->whereDoesntHave('invoice_items');

        if ($this->invoice_to == "Customer" && $this->selectedCustomer) {
            $query->where('customer_id', $this->selectedCustomer);
        }

        if (filled($this->searchTransportOrder)) {
            $term = '%'.$this->searchTransportOrder.'%';
            $query->where(function ($q) use ($term) {
                $q->where('transport_order_number', 'like', $term)
                  ->orWhere('manifest_number', 'like', $term)
                  ->orWhere('freight', 'like', $term)
                  ->orWhere('cargo_details', 'like', $term)
                  ->orWhereHas('customer', function ($qq) use ($term) {
                      return $qq->where('name', 'like', $term);
                  });
            });
        }

        return $query->orderByDesc('id')->get();

    }

    public function render()
    {

      

        if ((isset($this->exchange_rate) && $this->exchange_rate > 0)  &&  ( isset($this->total) && $this->total > 0 )) {

            $this->exchange_amount = $this->exchange_rate * $this->total;

        }

        return view('livewire.invoices.create',[
            'trips' => $this->trips, 
            'trip_transport_orders' => $this->trip_transport_orders, 
            'bookings' => $this->bookings,
            'rentals' => $this->rentals,
        ]);


    }

    /** Company-paid Transporter-category trip expenses in base currency - what an invoice to the transporter recovers (TripExpenseRecoveryService). */
    private function transporterRecoveryAmount($trip): float
    {
        $recovery = app(\App\Services\Accounting\TripExpenseRecoveryService::class);
        $company = Auth::user()->employee->company;

        return round($recovery->transporterDeductions($trip)->sum(fn ($e) => $recovery->amountIn($e, $this->base_currency->id, $company)), 2);
    }

    /** Part of a customer line recharging Customer-category expenses - credited to Customer Recoverable, not Sales. */
    private function customerRechargeAmount($trip, $currencyId): float
    {
        if ($this->invoice_to !== 'Customer' || !$trip || !($this->total_customer_expenses > 0)) {
            return 0.0;
        }

        return round((float) app(\App\Services\Accounting\TripExpenseRecoveryService::class)->customerRecharges($trip, $currencyId)->sum('amount'), 2);
    }


    /**
     * In 'deduct' mode (Business Settings) company-paid Transporter trip
     * expenses already come off the transporter payment bill - invoicing them
     * to the transporter too would recover them twice.
     */
    private function transporterDeductModeBlocks(): bool
    {
        if ($this->invoice_to !== 'Transporter') {
            return false;
        }
        $tripLines = collect(["selectedTrip", "selectedMultiTrip", "selectedCurrentTrip", "selectedTTO", "selectedMultiTTO", "selectedCurrentTTO"])
            ->filter(fn ($p) => property_exists($this, $p))
            ->flatMap(fn ($p) => array_filter((array) $this->{$p}));
        if ($tripLines->isEmpty()) {
            return false;
        }
        $mode = app(\App\Services\Accounting\TripExpenseRecoveryService::class)->transporterRecoveryMode(Auth::user()->employee->company);
        if ($mode !== 'deduct') {
            return false;
        }
        $this->dispatchBrowserEvent('alert', [
            'type'    => 'error',
            'message' => 'Transporter trip expenses are set to be deducted from the transporter payment bill (Business Settings), so they can\'t also be invoiced to the transporter. Switch the setting to "Invoice the transporter separately" to raise this invoice.',
        ]);

        return true;
    }

}
