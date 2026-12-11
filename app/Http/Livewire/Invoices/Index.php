<?php

namespace App\Http\Livewire\Invoices;

use DateTime;
use Carbon\Carbon;
use App\Models\Loan;
use App\Models\Trip;
use App\Models\Cargo;
use App\Models\Account;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Receipt;
use Livewire\Component;
use App\Models\CashFlow;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Document;
use App\Models\AccountType;
use App\Models\BankAccount;
use App\Models\Destination;
use App\Models\InvoiceItem;
use App\Models\Transporter;
use App\Exports\SalesExport;
use App\Models\Denomination;
use App\Models\TripDocument;
use Livewire\WithPagination;
use Maatwebsite\Excel\Excel;
use Livewire\WithFileUploads;
use App\Models\InvoicePayment;
use App\Models\TransactionType;
use App\Services\Sage\SageIntegration;
use App\Services\Sage\SageSyncService;
use App\Services\Accounting\InvoiceDeletionService;
use App\Services\Accounting\CustomerDepositService;
use App\Services\Accounting\InvoicePaymentLineService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class Index extends Component
{
    use WithFileUploads;

    use WithPagination;
    use \App\Http\Livewire\Concerns\DashboardDrillDown;

    use \App\Http\Livewire\Concerns\FiltersAuthStatus;
    protected $paginationTheme = 'bootstrap';

    // Bulk Invoice Payments window (Invoices\BulkPayments) - refresh balances/statuses after a run.
    protected $listeners = ['invoicesPaid' => '$refresh'];

    public $search;
    protected $queryString = ['search'];
    public $from;
    public $to;
    public $invoice_filter;
    public $tax_status = "all";
    public $trip_filter;
    private $invoices;
    public $invoice_products;
    public $invoice;
    public $invoice_id;
    public $customers;
    public $transporters;
    public $transporter_id;
    public $currencies;
    public $currency_id;
    public $selectedCurrency;
    public $receipt_number;
    public $invoice_number;
    public $date;
    public $amount;
    public $receipt;
    public $balance;   
    public $accounts;
    public $account_id;
    public $bank_accounts;
    public $bank_account_id;
    public $trips;
    public $trip;
    public $trip_id;
    public $notes;
    public $loans;
    public $loan;
    public $selectedLoan;
    public $invoice_balance;
    public $pop;
    public $reference_code;
    public $invoice_currency;
    public $name;
    public $denomination;
    public $denomination_qty;
    public $income_account_id;
    public $surname;
    public $transaction_types;
    public $transaction_type_id;
    public $transaction_category;
    public $user_id;
    public $customer_id;
    public $current_balance;
    public $mode_of_payment;
    public $selectedCustomer ;
    public $customer_accounts;
    public $selectedCustomerAccount;
    public $unpaid_invoices;
    // Bulk invoice payments - one line per "this payment pays this invoice"
    // pairing made in the modal: [key, payment_id, invoice_id, amount]
    public $allocations = [];
    public $account_payments;
    public $selected_currency;
    public $selected_customer;
    public $payment_id;
    // Direct invoice payment received in a currency other than the invoice's
    public $payment_currency_id;
    public $payment_currency;
    public $paid_amount;
    public $paid_exchange_rate;
    // Payment currency -> invoice currency (1 payment unit = ? invoice units);
    // _auto while it is still the suggestion, not something the user typed
    public $invoice_conversion_rate;
    public $invoice_conversion_rate_auto = true;
    // Direct invoice payment split across the invoice's lines:
    // [id, trip_id, label, total, paid, outstanding] per line, and the
    // ticked state / amount per line keyed by invoice_item_id
    public $payment_lines = [];
    public $line_checked = [];
    public $line_amounts = [];
    public $uninvoiced_trips;
    public $item_subtotal = 0;
    public $subtotal = 0;
    public $subtotal_incl = 0;
    public $total = 0;

    public $exchange_amount;
    public $filters;
    public $exchange_rate;

    public $expires_at;
    public $title;
    public $file;
    
    public $company;
    public $range;
    public $authorization;
    public $status;

    // Bulk delete invoices for trips done within a chosen date range
    public $bulk_delete_trip_filter = 'end_date';
    public $bulk_delete_from;
    public $bulk_delete_to;
    public $bulk_delete_reason;
    public $bulk_delete_invoices;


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
   
    
    

    public function mount(){
        $this->status = request()->query('status');
        $this->range = request()->query('range');
        $this->authorization = request()->query('authorization');
        $this->auth_status = in_array($this->authorization, ['pending', 'approved', 'rejected'], true) ? $this->authorization : '';
        $this->resetPage();
        $this->invoice_filter = "created_at";
        $this->tax_status = "all";
        $this->company = Auth::user()->employee->company;
        $this->currencies = Currency::orderBy('name','asc')->get();
        $this->bank_accounts = BankAccount::orderBy('name','asc')->get()->sortBy('account_name');
        $this->customers = Customer::orderBy('name','asc')->get();
        $this->transporters = Transporter::orderBy('name','asc')->get();
        $this->accounts = Account::where('account_type_id',1)->orderBy('name','asc')->get();
        $this->transaction_type_id = TransactionType::where('name','Deposit')->first()->id;
        $this->transaction_category = "Sales";
        
    }



    
    public function exportSalesCSV(Excel $excel){
        return $excel->download(new SalesExport($this->from, $this->to, $this->filters, $this->search), 'sales_' .time().'.csv', Excel::CSV);
    }
    public function exportSalesPDF(Excel $excel){
        return $excel->download(new SalesExport($this->from, $this->to, $this->filters, $this->search), 'sales_' .time().'.pdf', Excel::DOMPDF);
    }
    public function exportSalesExcel(Excel $excel){
        return $excel->download(new SalesExport($this->from, $this->to, $this->filters, $this->search), 'sales_' .time().'.xlsx');
    }



    public function receiptNumber(){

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


    public function updatedSelectedCustomer($id){
        if (!is_null($id)) {
            $this->selectedCustomer = $id;
            $this->selected_customer = Customer::find($id);
        }
        $this->resetAllocations();
    }
    public function updatedSelectedCurrency($id){
        if (!is_null($id)) {

            $this->selected_currency = Currency::find($id);
        }
        $this->resetAllocations();
    }

    protected function resetAllocations(): void
    {
        $this->allocations = [];
        $this->addAllocation();
    }

    public function addAllocation(){
        $this->allocations[] = ['key' => uniqid(), 'payment_id' => '', 'invoice_id' => '', 'amount' => ''];
    }

    public function removeAllocation($index){
        unset($this->allocations[$index]);
        $this->allocations = array_values($this->allocations);
    }

    /**
     * Picking the payment or the invoice on a line fills in the most that
     * pairing can take - what is left on the payment or what is left on the
     * invoice, whichever is smaller, after the other lines.
     */
    public function updatedAllocations($value, $key){
        [$index, $field] = array_pad(explode('.', $key), 2, null);

        if (! in_array($field, ['payment_id', 'invoice_id'], true) || ! isset($this->allocations[$index])) {
            return;
        }

        $line = $this->allocations[$index];

        if (blank($line['payment_id']) || blank($line['invoice_id'])) {
            return;
        }

        $others = collect($this->allocations)->except($index)->filter(fn ($other) => is_numeric($other['amount'] ?? null));

        $deposit = app(CustomerDepositService::class)
            ->deposits((int) $this->selectedCustomer, (int) $this->selectedCurrency)
            ->first(fn ($deposit) => (int) $deposit->payment->id === (int) $line['payment_id']);
        // The target is an invoice id, or "j<id>" for a debit debtors journal (e.g. opening balance)
        $journalId = CustomerDepositService::journalTarget($line['invoice_id']);
        $target_balance = $journalId
            ? optional(\App\Models\DebtorJournal::find($journalId))->outstandingAmount()
            : optional(Invoice::find($line['invoice_id']))->balance;

        if (! $deposit || $target_balance === null) {
            return;
        }

        $left_on_payment = $deposit->available - $others->where('payment_id', $line['payment_id'])->sum('amount');
        $left_on_invoice = (float) $target_balance - $others->where('invoice_id', $line['invoice_id'])->sum('amount');

        $this->allocations[$index]['amount'] = max(round(min($left_on_payment, $left_on_invoice), 2), 0);
    }

    public function updatedPaymentCurrencyId($id){
        $this->payment_currency = filled($id) ? Currency::find($id) : null;
        // Receiving accounts are listed per currency, so the old pick no longer applies
        $this->account_id = null;
        $this->paid_amount = null;
        $this->paid_exchange_rate = null;
        $this->invoice_conversion_rate = null;
        $this->invoice_conversion_rate_auto = true;
        $this->suggestInvoiceConversionRate();
    }

    public function updatedModeOfPayment($mode){
        // A loan repayment clears through the loan's own account, in the invoice's currency
        if ($mode == "Loan" && $this->invoice_currency) {
            $this->payment_currency_id = $this->invoice_currency->id;
            $this->payment_currency = $this->invoice_currency;
        }
    }

    public function updatedPaidAmount(){
        $this->suggestAppliedAmount();
    }

    public function updatedPaidExchangeRate(){
        $this->suggestInvoiceConversionRate();
        $this->suggestAppliedAmount();
    }

    public function updatedInvoiceConversionRate(){
        $this->invoice_conversion_rate_auto = false;
        $this->suggestAppliedAmount();
    }

    public function updatedAmount(){
        $this->distributeAmountToLines();
        // Typing the applied amount directly is the same as giving the rate
        // it implies - keep the rate field saying so.
        if ($this->showsInvoiceConversionRate() && is_numeric($this->amount) && $this->amount > 0 && is_numeric($this->paid_amount) && $this->paid_amount > 0) {
            $this->invoice_conversion_rate = round($this->amount / $this->paid_amount, 6);
            $this->invoice_conversion_rate_auto = false;
        }
    }

    /**
     * Whether the payment form asks for a payment-currency to
     * invoice-currency rate of its own. Not when the invoice is in the
     * company's currency - the payment's conversion rate to the company
     * currency is already that rate.
     */
    protected function showsInvoiceConversionRate(): bool
    {
        return $this->isCrossCurrencyPayment()
            && (int) $this->invoice->currency_id !== (int) $this->company->currency_id;
    }

    /**
     * Starts the payment-currency to invoice-currency rate off at what the
     * invoice's own booking rate implies, until the user gives the actual
     * rate the payment was agreed at.
     */
    protected function suggestInvoiceConversionRate(): void
    {
        if (! $this->showsInvoiceConversionRate() || ! $this->invoice_conversion_rate_auto) {
            return;
        }

        if ((int) $this->payment_currency_id === (int) $this->company->currency_id) {
            $paid_rate = 1;
        } elseif (is_numeric($this->paid_exchange_rate) && $this->paid_exchange_rate > 0) {
            $paid_rate = (float) $this->paid_exchange_rate;
        } else {
            return;
        }

        if (is_numeric($this->invoice->exchange_rate) && $this->invoice->exchange_rate > 0) {
            $this->invoice_conversion_rate = round($paid_rate / $this->invoice->exchange_rate, 6);
        }
    }

    /**
     * Whether the payment being recorded is in a different currency to the
     * invoice it settles.
     */
    protected function isCrossCurrencyPayment(): bool
    {
        return $this->invoice
            && filled($this->payment_currency_id)
            && (int) $this->payment_currency_id !== (int) $this->invoice->currency_id;
    }

    /**
     * Pre-fills what a payment in another currency takes off the invoice
     * (still editable, capped at the invoice balance): the amount received
     * converted at the payment-currency to invoice-currency rate. That rate
     * differing from the one the invoice was booked at is what posts an FX
     * gain/loss.
     */
    protected function suggestAppliedAmount(): void
    {
        if (! $this->isCrossCurrencyPayment() || ! is_numeric($this->paid_amount)) {
            return;
        }

        // For an invoice in the company's currency, the payment's rate to
        // the company currency is the rate to the invoice currency
        $rate = $this->showsInvoiceConversionRate() ? $this->invoice_conversion_rate : $this->paid_exchange_rate;

        if (! is_numeric($rate) || $rate <= 0) {
            return;
        }

        $worth = round($this->paid_amount * $rate, 2);
        $this->amount = is_numeric($this->invoice_balance) ? min($worth, (float) $this->invoice_balance) : $worth;
        $this->distributeAmountToLines();
    }

    /**
     * Ticking a line puts its whole outstanding amount on it, unticking
     * takes it off; either way the payment amount becomes the lines' total.
     */
    public function updatedLineChecked($value, $key){
        $line = collect($this->payment_lines)->firstWhere('id', (int) $key);
        $this->line_amounts[$key] = $value && $line ? number_format($line['outstanding'], 2, '.', '') : 0;
        $this->syncAmountFromLines();
    }

    public function updatedLineAmounts($value, $key){
        $this->line_checked[$key] = is_numeric($value) && $value > 0;
        $this->syncAmountFromLines();
    }

    protected function syncAmountFromLines(): void
    {
        if (empty($this->payment_lines)) {
            return;
        }

        $this->amount = round($this->checkedLineTotal(), 2);
        // keeps the cross-currency rate in line with the new applied amount
        if ($this->showsInvoiceConversionRate() && $this->amount > 0 && is_numeric($this->paid_amount) && $this->paid_amount > 0) {
            $this->invoice_conversion_rate = round($this->amount / $this->paid_amount, 6);
            $this->invoice_conversion_rate_auto = false;
        }
    }

    protected function checkedLineTotal(): float
    {
        $total = 0.0;
        foreach ($this->payment_lines as $line) {
            $amount = $this->line_amounts[$line['id']] ?? 0;
            if (! empty($this->line_checked[$line['id']]) && is_numeric($amount)) {
                $total += (float) $amount;
            }
        }
        return $total;
    }

    /** invoice_item_id => amount for the ticked lines with something on them */
    protected function checkedLineAmounts(): array
    {
        $amounts = [];
        foreach ($this->payment_lines as $line) {
            $amount = $this->line_amounts[$line['id']] ?? 0;
            if (! empty($this->line_checked[$line['id']]) && is_numeric($amount) && $amount > 0) {
                $amounts[$line['id']] = round((float) $amount, 2);
            }
        }
        return $amounts;
    }

    /**
     * Spreads the payment amount over the lines top-down, each up to what
     * it still has outstanding.
     */
    protected function distributeAmountToLines(): void
    {
        $remaining = is_numeric($this->amount) ? round((float) $this->amount, 2) : 0.0;

        foreach ($this->payment_lines as $line) {
            $share = round(min($line['outstanding'], max(0, $remaining)), 2);
            $remaining = round($remaining - $share, 2);
            $this->line_amounts[$line['id']] = number_format($share, 2, '.', '');
            $this->line_checked[$line['id']] = $share > 0;
        }
    }

    protected function lineAllocationError(): ?string
    {
        foreach ($this->payment_lines as $line) {
            if (empty($this->line_checked[$line['id']])) {
                continue;
            }
            $amount = $this->line_amounts[$line['id']] ?? 0;
            if (! is_numeric($amount) || $amount < 0) {
                return "Enter a valid amount for {$line['label']}.";
            }
            if ($amount > $line['outstanding'] + 0.009) {
                return "The amount on {$line['label']} is more than its outstanding ".number_format($line['outstanding'], 2).".";
            }
        }

        if (abs($this->checkedLineTotal() - (float) $this->amount) > 0.009) {
            return "The line item amounts (".number_format($this->checkedLineTotal(), 2).") must add up to the payment amount (".number_format((float) $this->amount, 2).").";
        }

        return null;
    }

    public function updatedSelectedCustomerAccount($id){
        if (!is_null($id)) {
            $this->selectedCustomerAccount = $id;
            $account = Account::find($id);
            $currency_id = $account->currency_id;
           

            $this->account_payments = Payment::where('customer_account_id',$id)
            ->where('drawdown_balance','>',0)
            ->orderBy('created_at','desc')->get();
        } 
    }

 

    public function refresh($category){

        if($category == "accounts"){
            $this->accounts = Account::where('account_type_id',1)->orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Accounts Refreshed Successfully!!.")
            ]);
        }
    }

    public function updatedSelectedLoan($id){
        if(!is_null($id)){
            $this->loan = Loan::find($id);
            $this->amount = $this->loan->payment_per_month;
            $this->distributeAmountToLines();
        }
    }

    /**
     * Bulk invoice payments: applies each line made in the modal - this
     * payment to this invoice for this amount - exactly as paired.
     */
    public function drawdownPayments(){

        // Untouched blank lines are just ignored
        $lines = collect($this->allocations)
            ->reject(fn ($line) => blank($line['payment_id'] ?? null) && blank($line['invoice_id'] ?? null) && blank($line['amount'] ?? null))
            ->values()
            ->all();

        if (blank($this->selectedCustomer) || blank($this->selectedCurrency) || empty($lines)) {
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("Add at least one line saying which payment pays which invoice.")
            ]);
            return;
        }

        try {
            $result = app(CustomerDepositService::class)->allocate(
                (int) $this->selectedCustomer,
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
            'message'=>$symbol.number_format($result['applied'],2)." applied to ".$result['invoices']." invoice(s)/journal(s) successfully!!"
        ]);

    }

    public function invoiceNumber(){
  
            $str = Auth::user()->employee->company->name;
            $words = explode(' ', $str);
            if (isset($words[1][0])) {
                $initials = $words[0][0].$words[1][0];
            }else {
                $initials = $words[0][0];
            }
            $invoice = Invoice::orderBy('id','desc')->first();
            if (!$invoice) {
                $number = 1;
                $invoice_number =  $initials .'I'. str_pad(1, 5, "0", STR_PAD_LEFT);
            }else {
                $number = $invoice->id + 1;
                $invoice_number =  $initials .'I'. str_pad($number, 5, "0", STR_PAD_LEFT);
            }
        
            return  $invoice_number;
      
    
    }

    public function showBulkInvoices(){
            $this->trip_filter = "created_at";
            $this->dispatchBrowserEvent('show-bulkInvoicesModal');
    }

    public function showBulkDeleteInvoices(){
        $this->bulk_delete_trip_filter = $this->bulk_delete_trip_filter ?: 'end_date';
        $this->dispatchBrowserEvent('show-bulkDeleteInvoicesModal');
    }

    /**
     * Builds the query for invoices whose linked trips fall in the chosen
     * date range - shared by the preview (render) and the actual delete.
     */
    protected function bulkDeleteTripFilter(): string
    {
        $allowedFilters = ['end_date', 'start_date', 'trip_status_date', 'created_at'];

        return in_array($this->bulk_delete_trip_filter, $allowedFilters, true)
            ? $this->bulk_delete_trip_filter
            : 'end_date';
    }

    protected function bulkDeleteInvoicesQuery()
    {
        $filter = $this->bulkDeleteTripFilter();

        return Invoice::whereHas('invoice_items.trip', function ($q) use ($filter) {
            if (filled($this->bulk_delete_from)) {
                $q->where($filter, '>=', $this->bulk_delete_from);
            }
            if (filled($this->bulk_delete_to)) {
                $q->where($filter, '<=', $this->bulk_delete_to);
            }
        });
    }

    /**
     * Bulk-deletes every invoice for trips done within the chosen date
     * range, reversing their payments and journal entries via the same
     * InvoiceDeletionService used by the single-invoice delete action.
     * Each invoice is deleted in its own transaction so one failure (e.g. a
     * payment whose journal is cleared against a bank statement) doesn't
     * abort the rest of the batch.
     */
    public function bulkDeleteInvoicesByTripDate(){

        if (! Auth::user()->is_admin()) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg('Only administrators can bulk delete invoices.'),
            ]);
            return;
        }

        $this->validate([
            'bulk_delete_from' => 'nullable|date',
            'bulk_delete_to' => 'required|date',
        ]);

        $invoices = $this->bulkDeleteInvoicesQuery()->get();

        $deleted = 0;
        $failed = [];
        $reason = $this->bulk_delete_reason ?: "Bulk deleted - trip {$this->bulk_delete_trip_filter} between "
            . ($this->bulk_delete_from ?: '...') . ' and ' . $this->bulk_delete_to;

        foreach ($invoices as $invoice) {
            try {
                app(InvoiceDeletionService::class)->delete($invoice, Auth::id(), $reason);
                $deleted++;
            } catch (\Throwable $e) {
                Log::warning("Bulk invoice delete failed for invoice {$invoice->id}: " . $e->getMessage());
                $failed[] = $invoice->invoice_number . ': ' . $e->getMessage();
            }
        }

        $this->dispatchBrowserEvent('hide-bulkDeleteInvoicesModal');
        $this->dispatchBrowserEvent('alert', [
            'type' => count($failed) > 0 ? 'warning' : 'success',
            'message' => "{$deleted} invoice(s) deleted and their payments/journal entries reversed."
                . (count($failed) > 0 ? ' ' . count($failed) . ' failed - see logs: ' . implode('; ', $failed) : ''),
        ]);

        $this->bulk_delete_from = null;
        $this->bulk_delete_to = null;
        $this->bulk_delete_reason = null;
        $this->bulk_delete_invoices = null;

        return redirect(request()->header('Referer'));
    }

    public function setDescription($id){

        $trip = Trip::find($id);
                
        $cargo = $trip->cargo;
        $weight = $trip->weight.'tons' ;
        $cargo_name = $cargo ? $cargo->name : "";

        if (isset($cargo)) {
            if ($trip->cargo->type == "Solid") {
                $cargo_measurement = $trip->quantity.' '. $trip->measurement;
            }else {
                $cargo_measurement =  $trip->litreage_at_20.' '. $trip->measurement;
            }
            
        }else{
            $cargo_measurement = "";
        }
      
      

        if ($trip->horse) {
            $regnumber = $trip->horse ? $trip->horse->registration_number : "";
        }elseif ($trip->vehicle) {
            $regnumber = $trip->vehicle ? $trip->vehicle->registration_number : "";
        }else{
            $regnumber = "";
        }
        
        $origin = Destination::find($trip->from);
        $origin_city = $origin ? $origin->city : "";
        $destination = Destination::find($trip->to);
        $destination_city = $destination ? $destination->city : "";
        $symbol =  $trip->currency ? $trip->currency->symbol : "";

     

        if ($trip->freight_calculation) {
            
            if ($trip->freight_calculation == "flat_rate") {
               $formula = "R";
               $variables =  $symbol.$trip->rate;
            }
            elseif($trip->freight_calculation == "rate_weight"){
               
                if ($trip->cargo) {
                    if ($trip->cargo->type == "Solid") {
                        $formula = "R*W";
                        $variables = $symbol.$trip->rate.'*'.$trip->weight;
                    }elseif ($trip->cargo->type == "Liquid") {
                        $formula = "R*L";
                        $variables = $symbol.$trip->rate.'*'.$trip->litreage_at_20;
                    }
                }else{
                    $formula = "";
                    $variables = "";
                }
              
            }
            elseif($trip->freight_calculation == "rate_distance"){
                $formula = "R*D";
                $variables = $symbol.$trip->rate.'*'.$trip->distance;
            }
            elseif($trip->freight_calculation == "rate_weight_distance"){
                if ($trip->cargo) {
                    if ($trip->cargo->type == "Solid") {
                        $formula = "R*W*D";
                        $variables = $symbol.$trip->rate.'*'.$trip->weight.'*'.$trip->distance;
                    }elseif ($trip->cargo->type == "Liquid") {
                        $formula = "R*L*D";
                        $variables = $symbol.$trip->rate.'*'.$trip->litreage_at_20.'*'.$trip->distance;
                    }
                }else{
                    $formula = "";
                    $variables = "";
                }
            }else {
                $formula = "";
                $variables = "";
            }
        }else{
            $formula = "";
            $variables = "";
        }
        
        $lp = $trip->loading_point ? $trip->loading_point->name : "";
        $op = $trip->offloading_point ? $trip->offloading_point->name : "";
        $from = $origin_city.' '.$lp ;
        $to = $destination_city.' '.$op ;
        $rate = $trip->rate;
        $quantity = $trip->quantity.' '.$trip->measurement;
        $litreage = $trip->litreage_at_20.' '.$trip->measurement;
        $trip_number = $trip->trip_number;
        $document = TripDocument::where('trip_id',$trip->id)->where('title','POD')->get()->first();
        $pod_number = $document ? $document->document_number : "";
      

        if (isset($cargo) && $cargo->type == "Solid") {
            $cargo_description = $cargo_name .' '.$weight.' '. $quantity;
        }elseif (isset($cargo) && $cargo->type == "Liquid") {
            $cargo_description =  $cargo_name.' '.$weight .' '. $litreage;
        }else {
            $cargo_description = "";
        }
       
        $load_details = $cargo_description .' '.$formula .' '.$variables;

       $trip_details = $load_details .' '.  $from .' to '.  $to .' '.  $regnumber.' '.$pod_number;

        return  $trip_details;
    }

    public function createInvoices(){

         DB::transaction(function () {

        $this->income_account_id = Account::where('name','Sales')->first()->id;

        if (isset($this->uninvoiced_trips)) {
          
          foreach ($this->uninvoiced_trips as $trip) {
           
            $invoice = new Invoice;
            $invoice->user_id = Auth::user()->id;
            $invoice->company_id = Auth::user()->employee->company_id;
            $invoice->currency_id = $trip->currency_id;
            $invoice->customer_id = $trip->customer_id;
            $invoice->invoice_number = $this->invoiceNumber();
            $invoice->account_id = $this->income_account_id;
            $invoice->date = $trip->start_date;
            $invoice->expiry = $trip->start_date;
            $invoice->reason = 'Trip';
            $invoice->authorization = 'approved';
            $invoice->invoice_type = 'earned';
            $invoice->save();                   
                    
            $invoice_item = new InvoiceItem;
            $invoice_item->invoice_id = $invoice->id;
            $invoice_item->trip_id = $trip->id;
            $invoice_item->description = $this->setDescription($trip->id);
            $invoice_item->qty = 1;
            $invoice_item->amount = $trip->freight;
            $subtotal = $trip->freight;
            $invoice_item->subtotal = $subtotal;
            $invoice_item->subtotal_incl = $subtotal;
            $invoice_item->save();

            $invoice = Invoice::find($invoice->id);
            $invoice->subtotal = $subtotal;
            $invoice->total = $subtotal;
            $invoice->balance = $subtotal;
            $invoice->update();


          }

          $this->dispatchBrowserEvent('hide-bulkInvoicesModal');
          $this->dispatchBrowserEvent('alert',[
              'type'=>'success',
              'message'=>\App\Support\Localization::msg("Invoices Created Successfully!!")
          ]);

          return redirect(request()->header('Referer'));
      
        }

    });
    }

    public function showPayment($id){
        $this->invoice_id = $id ;
        $this->invoice = Invoice::find($id);
        $this->invoice_currency = $this->invoice->currency;
        $this->payment_currency_id = $this->invoice->currency_id;
        $this->payment_currency = $this->invoice_currency;
        $this->account_id = null;
        $this->paid_amount = null;
        $this->paid_exchange_rate = null;
        $this->invoice_conversion_rate = null;
        $this->invoice_conversion_rate_auto = true;
        $this->loans =Loan::where('authorization','approved')->where('currency_id',$this->invoice_currency->id)->where('movement','In')->where('balance','>',0)->where('status','Unpaid')->orWhere('status','Partial')->get();
        $this->invoice_balance = $this->invoice->balance;
        // Every line ticked by default, the balance spread over what each owes
        $this->payment_lines = app(InvoicePaymentLineService::class)->lines($this->invoice);
        $this->line_checked = [];
        $this->line_amounts = [];
        $this->amount = is_numeric($this->invoice_balance) ? round((float) $this->invoice_balance, 2) : null;
        $this->distributeAmountToLines();
        $this->current_balance = $this->invoice_balance - $this->amount;
        $this->dispatchBrowserEvent('show-paymentModal');
    }


    public function recordPayment(){

        $crossCurrency = $this->isCrossCurrencyPayment() && ! $this->loan;
        $baseCurrencyId = $this->company->currency_id;
        $error = null;

        if ($crossCurrency) {
            if (! is_numeric($this->paid_amount) || $this->paid_amount <= 0) {
                $error = "Enter the amount received in ".($this->payment_currency ? $this->payment_currency->name : "the payment currency").".";
            } elseif ((int) $this->payment_currency_id !== (int) $baseCurrencyId && (! is_numeric($this->paid_exchange_rate) || $this->paid_exchange_rate <= 0)) {
                $error = "Enter the conversion rate for the payment currency.";
            }
        }

        if (! $error && ! $this->loan && $this->account_id) {
            $receiving_account = Account::find($this->account_id);
            $payment_currency_id = $crossCurrency ? $this->payment_currency_id : $this->invoice->currency_id;
            if ($receiving_account && $receiving_account->currency_id && (int) $receiving_account->currency_id !== (int) $payment_currency_id) {
                $error = "The receiving account is not held in the payment currency.";
            }
        }

        if (! $error && ! empty($this->payment_lines)) {
            $error = $this->lineAllocationError();
        }

        if (! $error && $crossCurrency && (! is_numeric($this->amount) || $this->amount <= 0 || $this->amount > (float) $this->invoice->balance)) {
            $error = "The amount applied to the invoice should be greater than zero and not more than the invoice balance.";
        }

        if ($error) {
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>$error
            ]);
            return;
        }

        DB::transaction(function () use ($crossCurrency, $baseCurrencyId) {

        $payment = new Payment;
        $payment->company_id = Auth::user()->employee->company ? Auth::user()->employee->company->id : "";
        $payment->customer_id = $this->invoice->customer_id;
        $payment->user_id = Auth::user()->id;
        $payment->currency_id = $this->invoice->currency_id;
        $payment->payment_number = $this->paymentNumber();   
        $payment->transaction_type_id = $this->transaction_type_id;
        $payment->transaction_category = $this->transaction_category;
        $payment->movement = "Crt";
        $payment->notes = $this->notes;
        $payment->mode_of_payment = $this->mode_of_payment;
        $payment->category = "invoice";
        $payment->reference_code = $this->reference_code;
        $payment->bank_account_id = $this->bank_account_id;
        $payment->loan_id = $this->selectedLoan;
        if ($this->loan) {
            $loan_balance = $this->loan->balance - $this->amount;
            $this->loan->balance = $this->loan->balance - $this->amount;
            if ($loan_balance <= 0) {
                $this->loan->status = "Paid";
            }else {
                $this->loan->status = "Partial";
            }
            $this->loan->update();
            $payment->account_id = $this->loan->account_id;
           
        }else{
            $payment->account_id = $this->account_id;
        }
        $payment->invoice_id = $this->invoice->id;
        $payment->amount = $this->amount;
        $payment->exchange_rate = $this->exchange_rate;
        $payment->exchange_amount = $this->exchange_amount;
        if ($crossCurrency) {
            // amount/currency_id above stay in the invoice's currency (what
            // comes off the invoice and shows on the statement); these carry
            // what was actually received into the account.
            $paid_rate = (int) $this->payment_currency_id === (int) $baseCurrencyId ? 1 : $this->paid_exchange_rate;
            $payment->paid_currency_id = $this->payment_currency_id;
            $payment->paid_amount = $this->paid_amount;
            $payment->paid_exchange_rate = $paid_rate;

            if ((int) $this->invoice->currency_id !== (int) $baseCurrencyId) {
                // Reporting-currency value of what was received, and the
                // effective rate that gives the applied amount that value
                $payment->exchange_amount = round($this->paid_amount * $paid_rate, 2);
                $payment->exchange_rate = round($payment->exchange_amount / $this->amount, 6);
            } else {
                $payment->exchange_rate = null;
                $payment->exchange_amount = null;
            }
        }
        if (is_numeric($this->invoice->balance) && is_numeric($this->amount)) {
            $this->current_balance = $this->invoice->balance - $this->amount;
        }
        
        $payment->balance = $this->current_balance;
        $payment->date = $this->date;
        $payment->save();

        $invoice_payment = new InvoicePayment;
        $invoice_payment->customer_id = $this->invoice->customer_id;
        $invoice_payment->invoice_id = $this->invoice->id;
        $invoice_payment->payment_id = $payment->id;
        $invoice_payment->source = 'direct';
        $invoice_payment->currency_id = $this->invoice->currency_id;
        $invoice_payment->amount = $this->amount;
        $invoice_payment->save();  

        if (! empty($this->payment_lines)) {
            app(InvoicePaymentLineService::class)->apply($invoice_payment, $this->invoice, $this->checkedLineAmounts());
        }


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


        $invoice = Invoice::find($this->invoice->id);
        $invoice->balance = $this->current_balance;
     
        if ($this->current_balance <= 0) {
            $invoice->status = "Paid";
        }else {
            $invoice->status = "Partial";
        }
        $invoice->update();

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

        if (isset($this->account_id)) {
            $account = Account::find($this->account_id);
            $current_balance = $account->balance;
            if(is_numeric($current_balance) && is_numeric($this->amount) ){
                $account->balance = $current_balance + $payment->cashAmount();
            }
          
            $account->update();
        }
      
        $receipt =  new Receipt;
        $receipt->payment_id = $payment->id;
        $receipt->company_id = $payment->company_id;
        $receipt->invoice_id = $payment->invoice_id;
        $receipt->vendor_id = $payment->vendor_id;
        $receipt->transporter_id = $payment->transporter_id;
        $receipt->currency_id = $payment->currency_id;
        $receipt->receipt_number = $this->receiptNumber(); ;
        $receipt->user_id = Auth::user()->id;
        $receipt->amount = $this->amount;
        $receipt->balance = $this->current_balance;
        $receipt->date = $this->date;
        $receipt->save();

       
        $this->dispatchBrowserEvent('hide-paymentModal');
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Payment Recorded Successfully!!")
        ]);
        return redirect()->route('payments.index');

    });
       
    }

    public function checkExpiry(?string $expiry): bool
    {
        if (blank($expiry)) {
            return false; // or true depending on your business rule
        }

        return Carbon::parse($expiry)->endOfDay()->gte(now());
    }

   
    public function updatingSearch()
    {
        $this->resetPage();
    }


    /** Sage integration gate — controls the invoice sync badge/button. */
    public function getSageEnabledProperty()
    {
        return SageIntegration::enabledForUser();
    }

    /**
     * Manually push an invoice to Sage — Job Card Invoice (invoice to a
     * transporter) or OE sales invoice (invoice to a customer). Only authorized
     * (approved) invoices sync — the service enforces the same gate.
     */
    public function syncInvoiceToSage($id)
    {
        if (! $this->sageEnabled) {
            return;
        }

        $invoice = Invoice::find($id);
        if (! $invoice) {
            return;
        }

        if (strcasecmp((string) $invoice->authorization, 'approved') !== 0) {
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'warning',
                'message' => \App\Support\Localization::msg('Only authorized (approved) invoices can be synced to Sage.'),
            ]);
            return;
        }

        try {
            $result = app(SageSyncService::class)->syncInvoice($invoice);
            $ok     = ! empty($result['success']) && ! empty($result['external_id']);
            $this->dispatchBrowserEvent('alert', [
                'type'    => $ok ? 'success' : 'warning',
                'message' => $ok
                    ? 'Invoice synced to Sage (' . $result['external_id'] . ').'
                    : 'Sage sync: ' . ($result['error'] ?? 'could not sync this invoice.'),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Sage invoice manual push failed: ' . $e->getMessage());
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('Sage sync failed for this invoice.')]);
        }
    }

    public function getUnpostedInvoicesCountProperty()
    {
        return app(\App\Services\Accounting\LedgerBackfillService::class)->missingInvoicesQuery()->count();
    }

    /**
     * Posts every approved invoice with no JournalEntry yet - the same
     * query/logic as `php artisan ledger:backfill`, just triggered from
     * the list page instead of the CLI.
     */
    public function bulkPostToLedger()
    {
        $result = app(\App\Services\Accounting\LedgerBackfillService::class)->runInvoices();
        $posted = count($result['posted']);
        $errors = count($result['errors']);

        $this->dispatchBrowserEvent('alert', [
            'type'    => $errors > 0 ? 'warning' : 'success',
            'message' => "Posted {$posted} of {$result['total']} invoice(s) to the ledger."
                . ($errors > 0 ? " {$errors} failed - see logs." : ''),
        ]);
    }

    /**
     * One-off data fix for foreign-currency invoices whose header
     * exchange_amount doesn't match exchange_rate * total (e.g. edited after
     * the rate changed), plus any invoice_items whose own exchange_amount is
     * stale against exchange_rate * subtotal_incl. Mirrors
     * Trips::fixForexAmounts().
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

        $invoices = Invoice::query()
            ->whereNotNull('currency_id')
            ->where('currency_id', '!=', $baseCurrencyId)
            ->whereNotNull('exchange_rate')
            ->get(['id', 'currency_id', 'total', 'exchange_rate', 'exchange_amount']);

        $fixed = 0;
        $itemsFixed = 0;

        foreach ($invoices as $invoice) {
            $rate = is_numeric($invoice->exchange_rate) ? (float) $invoice->exchange_rate : null;

            if (!$rate || $rate <= 0) {
                continue;
            }

            if (is_numeric($invoice->total) && (float) $invoice->total > 0) {
                $correct = round($rate * (float) $invoice->total, 2);
                $current = is_numeric($invoice->exchange_amount) ? round((float) $invoice->exchange_amount, 2) : null;

                if ($current !== $correct) {
                    $invoice->exchange_amount = $correct;
                    $invoice->save();
                    $fixed++;
                }
            }

            $items = InvoiceItem::where('invoice_id', $invoice->id)->get(['id', 'subtotal_incl', 'exchange_amount']);

            foreach ($items as $item) {
                if (!is_numeric($item->subtotal_incl) || (float) $item->subtotal_incl <= 0) {
                    continue;
                }

                $correctItem = round($rate * (float) $item->subtotal_incl, 2);
                $currentItem = is_numeric($item->exchange_amount) ? round((float) $item->exchange_amount, 2) : null;

                if ($currentItem !== $correctItem) {
                    $item->exchange_amount = $correctItem;
                    $item->exchange_rate = $rate;
                    $item->save();
                    $itemsFixed++;
                }
            }
        }

        $this->dispatchBrowserEvent('alert', [
            'type'    => ($fixed || $itemsFixed) ? 'success' : 'info',
            'message' => ($fixed || $itemsFixed)
                ? "Fixed forex amounts on {$fixed} invoice(s) and {$itemsFixed} invoice item(s)."
                : 'No invoices needed a forex amount fix.',
        ]);
    }

    /**
     * Release an advance invoice from Customer Advances to Sales. Refuses
     * (with the reason) unless every attached trip is Offloaded - normally
     * this happens automatically when the last trip is saved as Offloaded.
     */
    public function postToSales($id)
    {
        $invoice = Invoice::find($id);
        if (! $invoice) {
            return;
        }

        try {
            [$ok, $message] = app(\App\Services\Accounting\AdvanceInvoiceReclassService::class)->postToSales($invoice);
        } catch (\Throwable $e) {
            [$ok, $message] = [false, 'Could not post to Sales: ' . $e->getMessage()];
        }

        $this->dispatchBrowserEvent('alert', [
            'type'    => $ok ? 'success' : 'error',
            'message' => $message,
        ]);
    }

    /**
     * Manually push an approved invoice to the general ledger. Covers
     * invoices approved without ever triggering InvoiceObserver (e.g.
     * invoices created already-approved in one save, which never fire an
     * isDirty('authorization') transition) - the same gap the ledger
     * backfill command closes for historical records.
     */
    public function postToLedger($id)
    {
        $invoice = Invoice::find($id);
        if (! $invoice) {
            return;
        }

        if (strcasecmp((string) $invoice->authorization, 'approved') !== 0) {
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'warning',
                'message' => \App\Support\Localization::msg('Only authorized (approved) invoices can be posted to the ledger.'),
            ]);
            return;
        }

        try {
            app(\App\Services\Accounting\InvoiceJournalService::class)->post($invoice);
            app(\App\Services\Accounting\InvoiceTripFreightSyncService::class)->syncApprovedFreightUpdates($invoice);
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'success',
                'message' => \App\Support\Localization::msg('Invoice posted to the general ledger.'),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Manual invoice ledger post failed: ' . $e->getMessage());
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'error',
                'message' => 'Could not post this invoice to the ledger: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * For an invoice that was already posted, then edited afterward (e.g. a
     * corrected exchange_rate) - InvoiceJournalService posts once and never
     * again, and editing an invoice never touches the ledger at all, so the
     * original (now wrong) journal entry otherwise sits in the Trial
     * Balance forever. Reverses it and posts a fresh one from the invoice's
     * current figures.
     */
    public function resyncLedger($id)
    {
        $invoice = Invoice::find($id);
        if (! $invoice) {
            return;
        }

        try {
            // force: true - a manual, human-confirmed click should always
            // reverse+repost, not silently no-op via isUnchanged()'s
            // control-account-only check (mirrors the Bills fix).
            app(\App\Services\Accounting\LedgerResyncService::class)->resyncInvoice($invoice, null, force: true);
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'success',
                'message' => \App\Support\Localization::msg('Invoice resynced to the general ledger.'),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Invoice ledger resync failed: ' . $e->getMessage());
            $this->dispatchBrowserEvent('alert', [
                'type'    => 'error',
                'message' => 'Could not resync this invoice to the ledger: ' . $e->getMessage(),
            ]);
        }
    }

    public function render()
    {

        // Bulk invoice payments: every deposit that still has funds on it
        $deposits = collect();
        // ...and debit debtors journals (opening balances etc.) still owed, matchable like invoices
        $debit_journals = collect();

        if (filled($this->selectedCustomer) && filled($this->selectedCurrency)) {

            $deposits = app(CustomerDepositService::class)
                ->deposits((int) $this->selectedCustomer, (int) $this->selectedCurrency)
                ->filter(fn ($deposit) => $deposit->available > 0)
                ->values();

            $debit_journals = app(CustomerDepositService::class)
                ->openDebitJournals((int) $this->selectedCustomer, (int) $this->selectedCurrency);

            $this->unpaid_invoices = Invoice::where('customer_id',$this->selectedCustomer)
                                        ->where('currency_id',$this->selectedCurrency)
                                        ->where('authorization','approved')
                                        // Partly credited invoices stay matchable - approved
                                        // credit notes already reduce balance (recalculateBalance)
                                        ->where('status','!=','Paid')
                                        ->orderBy($this->invoice_filter,'desc')->get();
        }
      

        if ((isset($this->exchange_rate) && $this->exchange_rate > 0)  &&  ( isset($this->amount) && $this->amount > 0 )) {

            $this->exchange_amount = $this->exchange_rate * $this->amount;

        }
       
        $this->tax_status;

        if (isset($this->from) && isset($this->to) && isset($this->trip_filter)) {
            $this->uninvoiced_trips = Trip::where('trip_status', 'Offloaded')->whereRaw('freight REGEXP "^-?[0-9]+(\.[0-9]+)?$"')->where('authorization','approved')->whereBetween($this->trip_filter,[$this->from, $this->to] )->doesntHave('invoice_items')->get();
        }else{
            $this->uninvoiced_trips = Trip::where('trip_status', 'Offloaded')->whereRaw('freight REGEXP "^-?[0-9]+(\.[0-9]+)?$"')->where('authorization','approved')->doesntHave('invoice_items')->get();
        }

        if (filled($this->bulk_delete_to)) {
            $this->bulk_delete_invoices = $this->bulkDeleteInvoicesQuery()
                ->with(['customer:id,name', 'currency', 'invoice_items.trip:id,trip_number,' . $this->bulkDeleteTripFilter()])
                ->get();
        } else {
            $this->bulk_delete_invoices = collect();
        }

        $this->amount;
        $this->invoice_balance;

        if ((is_numeric($this->invoice_balance) && $this->invoice_balance > 0) && (is_numeric($this->amount))) {
            $this->current_balance = $this->invoice_balance - $this->amount;
        }

        $this->filters = [
            'customer_id' => $this->customer_id,
            'transporter_id' => $this->transporter_id,
            'invoice_filter' => $this->invoice_filter,
            'tax_status' => $this->tax_status,
            'currency_id' => $this->currency_id,
            'auth_status' => $this->auth_status,
        ];

        $now            = Carbon::now();
        $today          = $now->toDateString();
        $cur = Auth::user()->employee?->company?->currency_id;

                $query = Invoice::query()
                ->with(['customer:id,name','transporter:id,name', 'currency', 'sageMapping', 'journal_entry', 'journal_entries']);

                $drillDown = $this->dashboardMetricActive(Invoice::class);

                if ($drillDown) {
                    // Dashboard drill-down: exactly the metric's invoices (search still narrows)
                    $this->applyDashboardMetric($query);
                } elseif ($this->status === 'unpaid') {
                    $query->where('currency_id',$cur)->where('status', '!=', 'Paid');
                } elseif ($this->status === 'overdue') {
                    $query->where('currency_id',$cur)->where('status', '!=', 'Paid')->where('expiry', '<', $today);
                } elseif (filled($this->from) && filled($this->to)) {
                    $query->whereBetween($this->invoice_filter, [
                        Carbon::parse($this->from)->startOfDay(),
                        Carbon::parse($this->to)->endOfDay(),
                    ]);
                } else {
                    $query->whereBetween($this->invoice_filter, match ($this->range) {
                        'td'  => [now()->startOfDay(), now()->endOfDay()],
                        'mtd' => [now()->startOfMonth(), now()->endOfDay()],
                        'ytd' => [now()->startOfYear(), now()->endOfDay()],
                        default => [now()->startOfMonth(), now()->endOfMonth()],
                    });
                }
                     
            
            
               // 1) Search (when present, your original logic ignores tax_status — we keep that behavior)
            if (filled($this->search)) {
                $s = $this->search;

                $query->where(function ($q) use ($s) {
                    $q->where('invoice_number', 'like', "%{$s}%")
                    ->orWhere('status', 'like', "%{$s}%")
                    ->orWhere('date', 'like', "%{$s}%")
                    ->orWhere('expiry', 'like', "%{$s}%")
                    ->orWhere('authorization', 'like', "%{$s}%")
                    ->orWhere('purchase_order_number', 'like', "%{$s}%")
                    ->orWhere('sales_order_number', 'like', "%{$s}%")
                    ->orWhere('custom_ref', 'like', "%{$s}%")
                    ->orWhereHas('customer', fn ($cq) => $cq->where('name', 'like', "%{$s}%"))
                    ->orWhereHas('transporter', fn ($cq) => $cq->where('name', 'like', "%{$s}%"))
                    ->orWhereHas('currency', fn ($cq) => $cq->where('name', 'like', "%{$s}%"));
                });
            }
            if (!$drillDown) {
            if ($this->customer_id != "") {
                $query->where('customer_id', $this->customer_id);
            }
            if ($this->transporter_id != "") {
                $query->where('transporter_id', $this->transporter_id);
            }
            if ($this->currency_id != "") {
                $query->where('currency_id', $this->currency_id);
            }
            if ($this->tax_status === 'taxed') {
                $query->whereNotNull('tax_amount')
                    ->where('tax_amount', '!=', 0)
                    ->where('tax_amount', '!=', '');
            }
            if ($this->tax_status === 'non-taxed') {
                $query->where(function ($q) {
                    $q->whereNull('tax_amount')
                    ->orWhere('tax_amount', 0)
                    ->orWhere('tax_amount', '');
                });
            }
            $this->applyAuthStatus($query);
            } // end normal list filters


            return view('livewire.invoices.index', [
                'invoices' => $query->orderByDesc($this->invoice_filter)->paginate(10),
                'current_balance' => $this->current_balance,
                'deposits' => $deposits,
                'debit_journals' => $debit_journals,
                // What the lines in the bulk payments modal add up to, per payment and per invoice
                'allocating' => [
                    'payments' => collect($this->allocations)->filter(fn ($line) => filled($line['payment_id'] ?? null) && is_numeric($line['amount'] ?? null))->groupBy('payment_id')->map(fn ($lines) => round($lines->sum('amount'), 2)),
                    'invoices' => collect($this->allocations)->filter(fn ($line) => filled($line['invoice_id'] ?? null) && is_numeric($line['amount'] ?? null))->groupBy('invoice_id')->map(fn ($lines) => round($lines->sum('amount'), 2)),
                ],
            ]);
         
        

    }
}
