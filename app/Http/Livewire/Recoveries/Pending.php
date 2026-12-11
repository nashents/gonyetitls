<?php

namespace App\Http\Livewire\Recoveries;

use Livewire\Component;
use App\Models\Recovery;
use Illuminate\Support\Facades\Auth;
use App\Http\Livewire\Concerns\HasStayOnPageAuthorization;

class Pending extends Component
{
    use HasStayOnPageAuthorization;

    protected $recoveries;
    public $recovery_id;
    public $trip_id;
    public $authorize;
    public $comments;
    public $recovery;

    public function mount(){
       

    }
    public function authorize($id){
        $recovery = Recovery::find($id);
        $this->recovery_id = $recovery->id;
        $this->recovery = $recovery;
        $this->dispatchBrowserEvent('show-authorizationModal');
      }

      public function update(){
      try{
            $recovery = Recovery::find($this->recovery_id);
            $recovery->authorization = $this->authorize;
            $recovery->reason = $this->comments;
            $recovery->update();

        if ($this->authorize == "approved") {
            $this->dispatchBrowserEvent('hide-authorizationModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Recovery Approved Successfully")
            ]);
            return $this->redirectOrStay('recoveries.approved');
        }else {
            $this->dispatchBrowserEvent('hide-authorizationModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Recovery Rejected Successfully")
            ]);
            return $this->redirectOrStay('recoveries.rejected');
        }
}
catch(\Exception $e){
    $this->dispatchBrowserEvent('hide-authorizationModal');
    $this->dispatchBrowserEvent('alert',[
        'type'=>'error',
        'message'=>\App\Support\Localization::msg("Something went wrong while trying to authorize recovery!!")
    ]);
    }

      }
    public function render()
    {
         return view('livewire.recoveries.pending',[
            'recoveries' => $this->recoveries = Recovery::where('authorization', 'pending')->latest()->paginate(10)
        ]);
    }
}
