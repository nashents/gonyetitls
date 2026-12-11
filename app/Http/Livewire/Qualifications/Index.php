<?php

namespace App\Http\Livewire\Qualifications;

use App\Models\Qualification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $search;
    protected $queryString = ['search'];
    
    private $qualifications;
    public $qualification_id;
    public $code;
    public $name;
    public $category;
    public $level;
    public $is_expiring = False;
    public $validity_months;
    public $description;
    public $user_id;

    public function mount(){
        $this->resetPage();
    }
    
      public function updatingSearch()
    {
        $this->resetPage();
    }

     private function resetInputFields(){
        $this->qualification_id = null;
        $this->resetErrorBag();
        $this->name = '';
        $this->code= '';
        $this->category = '';
        $this->level = '';
        $this->validity_months = '';
        $this->is_expiring = '';
        $this->description = '';
    }

    public function updated($value){
        $this->validateOnly($value);
    }
    protected function rules()
    {
        // Unique among live rows, ignoring the record being edited.
        $ignore = $this->qualification_id ?: 'NULL';

        return [
            'name' => "required|string|unique:" . (new Qualification)->getTable() . ",name,{$ignore},id,deleted_at,NULL",
        ];
    }

    /**
     * qualifications.code has a DB unique index that also covers deleted rows,
     * so a code already used (even by a deleted qualification) gets -2, -3...
     */
    private function uniqueCode(string $code, $ignoreId = null): string
    {
        $base = $code !== '' ? $code : 'qualification';
        $candidate = $base;
        $n = 2;
        while (Qualification::withTrashed()->where('code', $candidate)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $candidate = $base . '-' . $n++;
        }
        return $candidate;
    }

    public function create(){
        $this->resetInputFields();
        $this->is_expiring = false;
        $this->dispatchBrowserEvent('show-qualificationModal');
    }

    public function delete($id){
        $qualification = Qualification::find($id);
        if (!$qualification) return;
        $this->qualification_id = $qualification->id;
        $this->name = $qualification->name;
        $this->dispatchBrowserEvent('show-qualificationDeleteModal');
    }

    public function destroy(){
        Qualification::find($this->qualification_id)?->delete();
        $this->dispatchBrowserEvent('hide-qualificationDeleteModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Qualification Deleted Successfully!!")
        ]);
    }

    

    public function store(){

        $this->validate();

        $qualification = new Qualification;
        $qualification->user_id = Auth::user()->id;
        $qualification->name = $this->name;
        $qualification->code = $this->uniqueCode($this->code ?: Str::slug($this->name));
        $qualification->category = $this->category;
        $qualification->level = $this->level;
        $qualification->is_expiring = $this->is_expiring;
        $qualification->validity_months = $this->validity_months;
        $qualification->description = $this->description;
        $qualification->save();

        $this->dispatchBrowserEvent('hide-qualificationModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Qualification Created Successfully!!")
        ]);
    }
  
    public function edit($id){
        $qualification = Qualification::find($id);
        $this->user_id = $qualification->user_id;
        $this->name = $qualification->name;
        $this->code = $qualification->code;
        $this->level = $qualification->level;
        $this->category = $qualification->category;
        $this->validity_months = $qualification->validity_months;
        $this->is_expiring = $qualification->is_expiring;
        $this->description = $qualification->description;
        $this->qualification_id = $qualification->id;
        $this->dispatchBrowserEvent('show-qualificationEditModal');

    }

    public function update(){

        $this->validate();

        $qualification = Qualification::find($this->qualification_id);
        $qualification->code = $this->uniqueCode($this->code ?: Str::slug($this->name), $qualification->id);
        $qualification->name = $this->name;
        $qualification->category = $this->category;
        $qualification->level = $this->level;
        $qualification->is_expiring = $this->is_expiring;
        $qualification->validity_months = $this->validity_months;
        $qualification->description = $this->description;
        $qualification->update();

        $this->dispatchBrowserEvent('hide-qualificationEditModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Qualification Updated Successfully!!")
        ]);
    }
    public function render()
    {

        if (filled($this->search)) {
             return view('livewire.qualifications.index',[
            'qualifications' => Qualification::where('name','LIKE', '%'.$this->search.'%')
                ->orWhere('code','LIKE', '%'.$this->search.'%')
                ->orWhere('level','LIKE', '%'.$this->search.'%')
                ->orWhere('category','LIKE', '%'.$this->search.'%')
                ->orWhere('description','LIKE', '%'.$this->search.'%')
                ->orWhere('validity_months','LIKE', '%'.$this->search.'%')
                ->orderBy('name','asc')->paginate(10)
            ]);
        }else{
            return view('livewire.qualifications.index',[
            'qualifications' => Qualification::orderBy('name','asc')->paginate(10)
            ]);
        }
       
    }
}
