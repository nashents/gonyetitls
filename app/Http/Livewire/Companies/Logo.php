<?php

namespace App\Http\Livewire\Companies;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class Logo extends Component
{
    use WithFileUploads;

    public $logo;
    public $company;

    public function mount($company){
        $this->company = $company;
    }

    public function updated($value){
        $this->validateOnly($value);
    }
    protected $rules = [
        'logo' => 'required|image',
    ];

    private function resetInputFields(){
        $this->logo = '';
    }

    public function upload(){
      
        if($this->logo){
            $image =  $this->logo;
            $filename = time() . '.' . $image->getClientOriginalExtension();

            $uploadsPath = public_path('/images/uploads');
            if (!File::isDirectory($uploadsPath)) {
                File::makeDirectory($uploadsPath, 0755, true);
            }

            Image::make($image)->resize(300,300,function ($constraint) {
                $constraint->aspectRatio();
            })->save($uploadsPath . '/' . $filename);

         
            $company = $this->company;
            $company->logo = $filename;
            $company->update();

            $this->dispatchBrowserEvent('hide-logoModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Logo Uploaded Successfully!!")
            ]);
        }
        else{
            return redirect()->back();
        }
    }
    public function render()
    {
        return view('livewire.companies.logo');
    }
}
