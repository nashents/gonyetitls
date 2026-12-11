<?php

namespace App\Http\Livewire\Trips;

use Carbon\Carbon;
use App\Models\Trip;
use Livewire\Component;
use App\Models\TripDocument;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class Documents extends Component
{
    use WithFileUploads;

    public $trip;
    public $trip_id;
    public $user_id;
    public $documents;
    public $document_id;
    public $rand;

    public $document_number;
    public $title;
    public $file;
    public $date;
    public $filename;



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

    private function resetInputFields(){
        $this->document_number = "" ;
        $this->title = "" ;
        $this->file = null;
        $this->date = "";
        $this->rand++;

    }

    public function updated($value){
        $this->validateOnly($value);
    }

    protected $messages = [
        'file*.max:10240' => 'The file must not be greater than 10 Megabytes.',
        'file.0.max:10240' => 'The file must not be greater than 10 Megabytes.',
      ];

    protected $rules = [
        'title.*' => 'required|string',
        'title.0' => 'required|string',
        'file.*' => 'required|file|max:10240',
        'file.0' => 'required|file|max:10240',
        'document_number.*' => 'nullable|unique:trip_documents,document_number,NULL,id,deleted_at,NULL|string|min:2',
        'document_number.0' => 'nullable|unique:trip_documents,document_number,NULL,id,deleted_at,NULL|string|min:2',
    ];

    public function mount($trip = null, $id = null){
        // Trip page passes the trip; the third-party trip page passes its id.
        $this->trip = $trip instanceof Trip ? $trip : Trip::findOrFail($trip ?: $id);
        $this->documents = $this->trip->trip_documents;
        $this->rand = rand();
    }

    /** Uploader, or anyone on an old row without one, or an admin. */
    private function canChange(TripDocument $document): bool
    {
        $user = Auth::user();
        return is_null($document->user_id) || $document->user_id == $user->id || $user->is_admin();
    }

    public function showDelete($id){
        $document = TripDocument::where('trip_id', $this->trip->id)->find($id);
        if (!$document || !$this->canChange($document)) {
            return;
        }
        $this->document_id = $document->id;
        $this->title = $document->title;
        $this->dispatchBrowserEvent('show-tripDocumentDeleteModal');
    }

    public function delete(){
        $document = TripDocument::where('trip_id', $this->trip->id)->find($this->document_id);
        if ($document && $this->canChange($document)) {
            $document->delete();
        }
        $this->document_id = null;
        $this->resetInputFields();
        $this->dispatchBrowserEvent('hide-tripDocumentDeleteModal');
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Document Deleted Successfully!!'),
        ]);
    }

   

    public function store(){
   
            if (isset($this->file)) {
          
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
                  
                  $document = new TripDocument;
                  $document->user_id = Auth::user()->id;
                  $document->trip_id = $this->trip->id;
                  if(isset($this->title[$key])){
                  $document->title = $this->title[$key];
                  }
                  if(isset($this->document_number[$key])){
                  $document->document_number = $this->document_number[$key];
                  }
                  if(isset($this->date[$key])){
                  $document->date = $this->date[$key];
                  }
                  if (isset($fileNameToStore)) {
                      $document->filename = $fileNameToStore;
                  }
               
                  $document->save();
    
                }
                       # code...
                $this->dispatchBrowserEvent('hide-documentModal');
                $this->resetInputFields();
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'success',
                    'message'=>\App\Support\Localization::msg("Document(s) Uploaded Successfully!!")
                ]);
            }else{
                $this->dispatchBrowserEvent('hide-documentModal');
                $this->resetInputFields();
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'error',
                    'message'=>\App\Support\Localization::msg("Attach File(s) Failed to Upload!!")
                ]);
            }
       
    }
    public function edit($id){

        $document = TripDocument::where('trip_id', $this->trip->id)->find($id);
        if (!$document || !$this->canChange($document)) {
            return;
        }
        $this->trip_id = $document->trip_id;
        $document->user_id = $document->user_id ?? Auth::user()->id;
        $this->title = $document->title;
        $this->document_number = $document->document_number;
        $this->filename = $document->filename;
        $this->date = $document->date;
        $this->document_id = $document->id;
        $this->dispatchBrowserEvent('show-documentEditModal');

        }

        public function update()
        {
            if ($this->document_id) {

                $fileNameToStore = Null;

                if(isset($this->file)){
                    $file = $this->file;
                    // get file with ext
                    $fileNameWithExt = $file->getClientOriginalName();
                    //get filename
                    $filename = pathinfo($fileNameWithExt, PATHINFO_FILENAME);
                    //get extention
                    $extention = $file->getClientOriginalExtension();
                    //file name to store
                    $fileNameToStore = $filename.'_'.time().'.'.$extention;
                    $file->storeAs('/documents', $fileNameToStore, 'my_files');
                }

                $document = TripDocument::find($this->document_id);
                // $document->user_id = Auth::user()->id;
                $document->trip_id = $this->trip->id;
                $document->document_number = $this->document_number;
                $document->title = $this->title;
                $document->date = $this->date;
                if ($fileNameToStore) {
                    $document->filename = $fileNameToStore;
                }
    
                $document->update();

                $this->dispatchBrowserEvent('hide-documentEditModal');
                $this->resetInputFields();
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'success',
                    'message'=>\App\Support\Localization::msg("Document Details Updated Successfully!!")
                ]);
                       

            }
        }
    public function render()
    {
        $this->documents = TripDocument::with(['user', 'document.latestMovement.fromUser', 'document.latestMovement.toUser'])
            ->where('trip_id', $this->trip->id)->latest()->get();
        return view('livewire.trips.documents',[
            'documents'=> $this->documents
        ]);
    }
}
