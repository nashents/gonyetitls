<?php

namespace App\Http\Livewire\CreditNotes;

use App\Models\Invoice;
use Livewire\Component;
use App\Models\CreditNote;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Http\Livewire\Concerns\HasStayOnPageAuthorization;

class Pending extends Component
{
    use WithPagination, HasStayOnPageAuthorization;

    protected $paginationTheme = 'bootstrap';

    public $invoices;
    public $invoice;
    public $invoice_total;
    public $invoice_balance;
    public $invoice_id;
    public $credit_note_id;
    public $trip_id;
    public $authorize;
    public $comments;
    public $credit_note;

    public function authorize($id){
        $credit_note = CreditNote::find($id);
        $this->credit_note_id = $credit_note->id;
        $this->credit_note = $credit_note;
        $this->invoice = $credit_note->invoice;
        $this->invoice_total = $this->invoice->total;
        $this->invoice_balance = $this->invoice->balance;
        $this->dispatchBrowserEvent('show-credit_noteAuthorizationModal');
      }

      public function update(){
    //   try{
            $credit_note = CreditNote::find($this->credit_note_id);

            if ($this->authorize == "approved" && $credit_note->invoice
                && ($blockReason = $credit_note->invoice->creditNoteBlockReason($credit_note->id, false, $credit_note->total))) {
                $this->dispatchBrowserEvent('hide-credit_noteAuthorizationModal');
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'error',
                    'message'=>$blockReason
                ]);
                return;
            }

            $credit_note->authorized_by_id = Auth::user()->id;
            $credit_note->authorization = $this->authorize;
            $credit_note->reason = $this->comments;
            $credit_note->update();
            

        if ($this->authorize == "approved") {
            // CreditNoteObserver recomputes the invoice balance and posts the journal.

            $this->dispatchBrowserEvent('hide-credit_noteAuthorizationModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Credit Note Approved Successfully")
            ]);
            return $this->redirectOrStay('credit_notes.approved');
        }else {
            $this->dispatchBrowserEvent('hide-credit_noteAuthorizationModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Credit Note Rejected Successfully")
            ]);
            return $this->redirectOrStay('credit_notes.rejected');
        }
// }
// catch(\Exception $e){
//     $this->dispatchBrowserEvent('hide-credit_noteAuthorizationModal');
//     $this->dispatchBrowserEvent('alert',[
//         'type'=>'error',
//         'message'=>"Something went wrong while trying to authorize an Credit Note!!"
//     ]);
//     }

      }
    public function render()
    {
        return view('livewire.credit-notes.pending',[
            'credit_notes' => CreditNote::where('authorization', 'pending')->latest()->paginate(10)
        ]);
    }
}
