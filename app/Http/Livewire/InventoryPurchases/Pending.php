<?php

namespace App\Http\Livewire\InventoryPurchases;

use App\Models\Bill;
use Livewire\Component;
use App\Http\Livewire\Concerns\HasStayOnPageAuthorization;
use App\Models\Purchase;
use App\Models\BillExpense;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Pending extends Component
{

    use WithPagination, HasStayOnPageAuthorization;
    protected $paginationTheme = 'bootstrap';
    public $search;
    protected $queryString = ['search'];
    public $from;
    public $to;
    public $purchase_filter;

    private $purchases;
    public $purchase;
    public $purchase_id;
    public $department;
    public $authorize;
    public $comments;

    public function billNumber(){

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

        $bill = Bill::latest()->orderBy('id','desc')->first();

        if (!$bill) {
            $bill_number =  $initials .'B'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $bill->id + 1;
            $bill_number =  $initials .'B'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }

        return  $bill_number;


    }

    public function mount($category){
        $this->department = $category;
    }
    public function authorize($id){
        $purchase = Purchase::find($id);
        $this->purchase_id = $purchase->id;
        $this->purchase = $purchase;
        $this->dispatchBrowserEvent('show-purchaseAuthorizationModal');
      }

      public function update(){
        $purchase = Purchase::find($this->purchase_id);
        if ($purchase->authorization == "approved") {
            $this->dispatchBrowserEvent('hide-purchaseAuthorizationModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("Purchase Order Approved Already")
            ]);
        }else {
            $purchase->authorized_by_id = Auth::user()->id;
            $purchase->authorization = $this->authorize;
            $purchase->authorization_comments = $this->comments;
            $purchase->update();
        if ($this->authorize == "approved") {

            $bill = new Bill;
            $bill->user_id = Auth::user()->id;
            $bill->bill_number = $this->billNumber();
            $bill->purchase_id = $purchase->id;
            $bill->category = "Inventory Expense";
            $bill->bill_date = $purchase->date;
            $bill->currency_id = $purchase->currency_id;
            $bill->total = $purchase->value;
            $bill->balance = $purchase->value;
            // Use the rate entered on the PO (not only Exchange Rates)
            \App\Support\BaseCurrencyRate::carryRate($bill, $purchase->exchange_rate);
            $bill->save();

            $bill_expense = new BillExpense;
            $bill_expense->user_id = Auth::user()->id;
            $bill_expense->bill_id = $bill->id;
            $bill_expense->currency_id = $bill->currency_id;
            $bill_expense->expense_id = $purchase->expense_id;
            $bill_expense->qty = 1;
            $bill_expense->amount = $purchase->value;
            $bill_expense->subtotal = $purchase->value;
            \App\Support\BaseCurrencyRate::carryRate($bill_expense, $purchase->exchange_rate);
            $bill_expense->save();

            $this->dispatchBrowserEvent('hide-purchaseAuthorizationModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Purchase Order Approved Successfully")
            ]);
            return $this->redirectOrStay('inventory_purchases.approved');
        }else {
            $this->dispatchBrowserEvent('hide-purchaseAuthorizationModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Purchase Order Approved Successfully")
            ]);
            return $this->redirectOrStay('inventory_purchases.rejected');
        }
        }
      }

    public function render()
    {
        return view('livewire.inventory-purchases.pending',[
            'purchases' => Purchase::where('authorization', 'pending')
            ->where('department',$this->department)->latest()->paginate(10)
        ]);
    }
}
