<?php

namespace App\Http\Livewire\CreditNotes;

use App\Models\Trip;
use App\Models\Cargo;
use App\Models\Invoice;
use Livewire\Component;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\CreditNote;
use App\Models\BankAccount;
use App\Models\Destination;
use App\Models\Notification;
use App\Models\CreditNoteItem;
use App\Models\InvoiceItem;
use App\Models\InvoiceProduct;
use App\Models\Tax;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\PendingNotificationEmails;
use Illuminate\Support\Facades\Session;

class Create extends Component
{


    public $invoices;
    public $search;
    public $reason;
    public $invoice_products;
    public $invoice;
    public $invoice_product_id;
    public $credit_note_number;
    public $selectedInvoice;
    public $customers;
    public $customer_id;
    public $company_id;
    public $currencies;
    public $currency_id;
    public $date;
    public $subheading;
    public $memo;
    public $footer;
    public $credit_note_reason;
    public $item;
    public $initials;
    public $tax_rate;
    public $tax_amount;
    public $credit_note_amount;
    public $exchange_rate;
    public $exchange_amount;
    public $description;
    public $subtotal;
    public $total;
    public $invoice_total;
    public $user_id;
    public $type;
    public $selectedCustomer;
    public $customer;
    public $product_name;
    public $product_description;
    public $company;
    public $invoiceItems = [];
    // Why the selected invoice can't take a credit note (greys out Save), or null.
    public $selectedBlockReason = null;
    public $rows = [];
    public $invoice_attached = 'Yes';
    public $tax_accounts = [];

    public $inputs = [];
    public $i = 1;
    public $n = 1;
    public $isSubmitting = false;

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

    private function resetInputFields(){
        $this->product_name = '';
    }

    public function updatedInvoiceAttached($value){
        $this->selectedInvoice = null;
        $this->invoice = null;
        $this->selectedBlockReason = null;
        $this->invoiceItems = [];
        $this->selectedCustomer = null;
        $this->customer = null;
        $this->currency_id = null;
        $this->rows = [];
        $this->recalculateTotals();
    }

    public function updatedSelectedInvoice($id){
        if (!is_null($id)) {
            $this->invoice = Invoice::find($this->selectedInvoice);
            $this->selectedBlockReason = $this->invoice->creditNoteBlockReason();
            if ($blockReason = $this->selectedBlockReason) {
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'warning',
                    'message'=>$blockReason
                ]);
            }
            $this->currency_id = $this->invoice->currency_id;
            $this->tax_rate =  $this->invoice->tax_rate;
            $this->selectedCustomer =  $this->invoice->customer_id;
            $this->customer = Customer::find( $this->invoice->customer_id);
            $this->initials = $this->customer->serialInitials();
            $this->invoiceItems = $this->invoice->invoice_items;
            $this->rows = [];
            $this->recalculateTotals();
        }
    }

    public function updatedSelectedCustomer($id){
        if ($this->invoice_attached === 'No' && !is_null($id)) {
            $this->customer = Customer::find($id);
            $this->initials = $this->customer->serialInitials();
        }
    }

    public function addFromInvoiceItem($invoiceItemId){
        $invoiceItem = InvoiceItem::where('invoice_id', $this->selectedInvoice)->find($invoiceItemId);
        if ($invoiceItem) {
            $index = count($this->rows);
            $this->rows[] = [
                'description' => $invoiceItem->description ?: $invoiceItem->trip_details,
                'amount' => $invoiceItem->subtotal,
                'tax_id' => $invoiceItem->tax_id,
                'tax_amount' => 0,
                'subtotal_incl' => 0,
            ];
            $this->recalculateRowTax($index);
            $this->recalculateTotals();
        }
    }

    public function addRow(){
        $this->rows[] = ['description' => '', 'amount' => '', 'tax_id' => '', 'tax_amount' => 0, 'subtotal_incl' => 0];
    }

    public function removeRow($index){
        unset($this->rows[$index]);
        $this->rows = array_values($this->rows);
        $this->recalculateTotals();
    }

    private function recalculateRowTax($index){
        if (!isset($this->rows[$index])) {
            return;
        }

        $amount = (float) ($this->rows[$index]['amount'] ?? 0);
        $taxId = $this->rows[$index]['tax_id'] ?? null;
        $rate = 0;

        if ($taxId) {
            $tax = Tax::find($taxId);
            $rate = $tax->rate ?? 0;
        }

        $taxAmount = $amount * ($rate / 100);
        $this->rows[$index]['tax_amount'] = $taxAmount;
        $this->rows[$index]['subtotal_incl'] = $amount + $taxAmount;
    }

    private function recalculateTotals(){
        $this->subtotal = collect($this->rows)->sum(fn($row) => (float) ($row['amount'] ?? 0));
        $this->tax_amount = collect($this->rows)->sum(fn($row) => (float) ($row['tax_amount'] ?? 0));
        $this->total = $this->subtotal + $this->tax_amount;
    }

    public function storeProduct(){
        try{
    
            $product = new InvoiceProduct;
            $product->user_id = Auth::user()->id;
            $product->name = $this->product_name;
            $product->save(); 
    
            $this->dispatchBrowserEvent('hide-invoice_productModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Product Created Successfully!!")
            ]);
    
            }
                catch(\Exception $e){
                // Set Flash Message
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'error',
                    'message'=>\App\Support\Localization::msg("Something went wrong while creating product!!")
                ]);
             }
        }

    public function credit_noteNumber(){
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
            $credit_note = CreditNote::where('customer_id', $this->selectedCustomer)->orderBy('id', 'desc')->get()->first();
    
            if (!$credit_note) {
                $this->number = 1;
                $credit_note_number =  $this->initials .'I'. str_pad(1, 5, "0", STR_PAD_LEFT);
            }else {
                if ($credit_note->number) {
                    $this->number = $credit_note->number + 1;
                }else{
                    $this->number = $credit_note->id + 1;
                }
               
                $credit_note_number = $this->initials .'I'. str_pad($this->number, 5, "0", STR_PAD_LEFT);
            }
        
            return  $credit_note_number;
        }else {
            $str = Auth::user()->employee->company->name;
            $words = explode(' ', $str);
            if (isset($words[1][0])) {
                $this->initials = $words[0][0].$words[1][0];
            }else {
                $this->initials = $words[0][0];
            }
            $credit_note = CreditNote::orderBy('id','desc')->first();
            if (!$credit_note) {
                $this->number = 1;
                $credit_note_number =  $this->initials .'CN'. str_pad(1, 5, "0", STR_PAD_LEFT);
            }else {
                $this->number = $credit_note->id + 1;
                $credit_note_number =  $this->initials .'CN'. str_pad($this->number, 5, "0", STR_PAD_LEFT);
            }
        
            return  $credit_note_number;
        }
    
       
    
    
    }

    public function mount(){
        $this->credit_note_number = $this->credit_noteNumber();
        $this->currencies = Currency::all();
        $this->invoice_products = InvoiceProduct::orderBy('name','asc')->get();
        $this->invoices = Invoice::where('authorization','approved')->orderBy('created_at','desc')->get();
        $this->customers = Customer::orderBy('name','asc')->get();
        $this->company_id = Auth::user()->employee->company->id;
        $this->company = Auth::user()->employee->company;
        $this->tax_accounts = Tax::whereHas('account', function ($query) {
            return $query->where('name', 'Value Added Tax');
        })->orderBy('name', 'asc')->get();
    }

    public function updated($value){
        $this->validateOnly($value);
        if (Str::startsWith($value, 'rows.')) {
            $segments = explode('.', $value);
            $index = $segments[1] ?? null;
            if ($index !== null && isset($this->rows[$index])) {
                $this->recalculateRowTax($index);
            }
            $this->recalculateTotals();
        }
    }
    protected $messages =[

        'trip_id.required' => 'Trip field is required',
        'bank_account_id.required' => 'Bank Account field is required',

    ];

    protected $validationAttributes = [
        'rows.*.description' => 'description',
        'rows.*.amount' => 'amount',
        'rows.*.tax_id' => 'tax category',
    ];

    protected function rules(){
        $rules = [
            'currency_id' => 'required',
            'credit_note_number' => 'required',
            'date' => 'required',
            'rows' => 'required|array|min:1',
            'rows.*.description' => 'required|string',
            'rows.*.amount' => 'required|numeric',
            'rows.*.tax_id' => 'required',
        ];

        if ($this->invoice_attached === 'Yes') {
            $rules['selectedInvoice'] = 'required';
        } else {
            $rules['selectedCustomer'] = 'required';
        }

        return $rules;
    }

    public function store(){
        if ($this->isSubmitting) {
            return;
        }
        $this->isSubmitting = true;

        try {
            $this->validate();
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->isSubmitting = false;
            throw $e;
        }

        $this->recalculateTotals();

        if ($this->invoice_attached === 'Yes') {
            $blockReason = Invoice::find($this->selectedInvoice)?->creditNoteBlockReason(null, true, $this->total);
            if ($blockReason) {
                $this->isSubmitting = false;
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'error',
                    'message'=>$blockReason
                ]);
                return;
            }
        }

        $credit_note = new CreditNote;
        $credit_note->user_id = Auth::user()->id;
        $credit_note->company_id = Auth::user()->employee->company_id;
        $credit_note->currency_id = $this->currency_id;
        $credit_note->tax_rate = $this->tax_rate;
        $credit_note->tax_amount = $this->tax_amount;
        $credit_note->credit_note_number = $this->credit_note_number;
        $credit_note->date = $this->date;
        $credit_note->memo = $this->memo;
        $credit_note->footer = $this->footer;
        $credit_note->subheading = $this->subheading;
        $credit_note->credit_note_reason = $this->credit_note_reason;
        $credit_note->exchange_rate = $this->exchange_rate;
        $credit_note->subtotal = $this->subtotal;
        $credit_note->total = $this->total;

        if ($this->invoice_attached === 'Yes') {
            $credit_note->customer_id = $this->invoice->customer_id;
            $credit_note->invoice_id = $this->selectedInvoice;
            $credit_note->invoice_amount = $this->invoice->total;
            $credit_note->invoice_balance = $this->invoice->total - $this->total;
        } else {
            $credit_note->customer_id = $this->selectedCustomer;
            $credit_note->invoice_id = null;
            $credit_note->invoice_amount = null;
            $credit_note->invoice_balance = null;
        }

        $credit_note->save();

        foreach ($this->rows as $row) {
            $credit_note->credit_note_items()->create([
                'user_id' => Auth::user()->id,
                'description' => $row['description'],
                'qty' => 1,
                'amount' => $row['amount'],
                'subtotal' => $row['amount'],
                'tax_id' => $row['tax_id'] ?: null,
                'tax_amount' => $row['tax_amount'] ?? 0,
                'subtotal_inclusive' => $row['subtotal_incl'] ?? $row['amount'],
            ]);
        }

        $notifications = Notification::where('when','before')->where('category','Credit Note Authorization')->where('status',1)->get();
        
        if ($notifications->isNotEmpty()) {
            foreach ($notifications as $notification) {
                if($notification && isset($notification->category)){
                $email = $notification->email ?? $notification->employee->email ?? null;
                if($email){
                    Mail::to($email)->send(new PendingNotificationEmails($this->company, $notification, $credit_note));
                }
                }
            }
        }


        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Credit Note Created Successfully!!")
        ]);

        return redirect()->route('credit_notes.index');
    }


    /**
     * What each listed invoice can still be credited, keyed by invoice id:
     * balance less pending credit notes — the same rule as
     * Invoice::creditNoteBlockReason(), in one grouped query for the list.
     */
    protected function creditableAmounts(): array
    {
        $invoices = collect($this->invoices ?? []);
        if ($invoices->isEmpty()) {
            return [];
        }

        $pending = \App\Models\CreditNote::where('authorization', 'pending')
            ->whereIn('invoice_id', $invoices->pluck('id'))
            ->groupBy('invoice_id')
            ->selectRaw('invoice_id, SUM(COALESCE(total+0,0)) as pending_total')
            ->pluck('pending_total', 'invoice_id');

        return $invoices->mapWithKeys(fn ($invoice) => [
            $invoice->id => [
                'amount'  => round((float) $invoice->balance - (float) ($pending[$invoice->id] ?? 0), 2),
                'pending' => (float) ($pending[$invoice->id] ?? 0) > 0,
            ],
        ])->all();
    }

    public function render()
    {
        if (isset($this->search)) {
            // Search terms grouped so the approved-only filter applies to every match.
            $this->invoices = Invoice::query()->with('customer:id,name')
                                ->where('authorization', 'approved')
                                ->where(function ($query) {
                                    $query->where('invoice_number', 'like', '%'.$this->search.'%')
                                        ->orWhere('date', 'like', '%'.$this->search.'%')
                                        ->orWhereHas('customer', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'));
                                })->orderBy('created_at','desc')->get();
        }

        return view('livewire.credit-notes.create', [
            'creditable' => $this->creditableAmounts(),
        ]);



    }
}
