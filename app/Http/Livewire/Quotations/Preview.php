<?php

namespace App\Http\Livewire\Quotations;

use Livewire\Component;
use App\Models\Quotation;
use App\Mail\SendingQuotationMail;
use Illuminate\Support\Facades\Mail;

class Preview extends Component
{
    public $quotation;
    public $quotation_items;
    public $company;
    // 'quotation' or 'sales_order' (converted quotations only)
    public $document = 'quotation';

    public function mount($quotation, $quotation_items, $company, $document = 'quotation'){
        $this->document = $document === 'sales_order' ? 'sales_order' : 'quotation';
        $this->quotation = $quotation;
        $this->quotation_items = $quotation_items;
        $this->company = $company;
    }

    public function sendEmail($id){
        $quotation = Quotation::find($id);
        $quotation_items = $quotation->quotation_items;
        $company = $quotation->company;
        $this->email = $quotation->customer ? $quotation->customer->email : "";
         
        if ($this->email != "") {
            try {
                Mail::to($this->email)->send(new SendingQuotationMail($quotation, $quotation_items, $company));
            }
            catch(\Exception $e){
            // Set Flash Message
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("Something went wrong while sending quotation!!")
            ]);
        }
           
        }
     
        return redirect()->back();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Email Sent Successfully!!")
        ]);
    }
    
    public function render()
    {
        return view('livewire.quotations.preview');
    }
}
