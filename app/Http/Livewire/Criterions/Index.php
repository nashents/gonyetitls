<?php

namespace App\Http\Livewire\Criterions;
use App\Models\Criterion;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Excel;

class Index extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $search;
    protected $queryString = ['search'];
    private $criterions;
    public $name;
    public $description;
    public $status = 1;
    public $criterion_id;
    public $user_id;

    public function mount(){
       
    }
 
    public function updated($value){
        $this->validateOnly($value);
    }
    private function resetInputFields(){
        $this->criterion_id = null;
        $this->name = "";
        $this->status = 1;
        $this->description = "";
        $this->resetErrorBag();
    }

    protected function rules()
    {
        // Unique among live rows, ignoring the record being edited.
        $ignore = $this->criterion_id ?: 'NULL';

        return [
            'name' => "required|string|min:2|unique:" . (new Criterion)->getTable() . ",name,{$ignore},id,deleted_at,NULL",
        ];
    }

    public function create(){
        $this->resetInputFields();
        $this->dispatchBrowserEvent('show-criterionModal');
    }

    public function store(){
      
        $this->validate();
        
        $criterion = new Criterion;
        $criterion->user_id = Auth::user()->id;
        $criterion->name = $this->name;
        $criterion->description = $this->description;
        $criterion->status = $this->status;
        $criterion->save();

        $this->dispatchBrowserEvent('hide-criterionModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Recruitment Criterion Created Successfully!!")
        ]);

   
    }

    public function edit($id){

    $criterion = Criterion::find($id);
    $this->name = $criterion->name;
    $this->description = $criterion->description;
    $this->status = $criterion->status;
    $this->criterion_id = $criterion->id;
    $this->dispatchBrowserEvent('show-criterionEditModal');

    }

    public function delete($id){

        $criterion = Criterion::find($id);
        if (!$criterion) return;
        $this->criterion_id = $criterion->id;
        $this->name = $criterion->name;
        $this->dispatchBrowserEvent('show-criterionDeleteModal');

    }
    public function destroy(){

        Criterion::find($this->criterion_id)?->delete();
        $this->dispatchBrowserEvent('hide-criterionDeleteModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Recruitment Criterion Deleted Successfully!!")
            ]);
    }

    public function update()
    {
        if ($this->criterion_id) {

            $this->validate();


            $criterion = Criterion::find($this->criterion_id);
            $criterion->name = $this->name;
            $criterion->description = $this->description;
            $criterion->status = $this->status;
            $criterion->update();

            $this->dispatchBrowserEvent('hide-criterionEditModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Recruitment Criterion Updated Successfully!!")
            ]);
            // return redirect()->route('criterions.index');
       

        }
    }


    public function render()
    {
        $search = trim($this->search);

        $query = Criterion::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('name', 'like', "%{$search}%");
                });
            })
        ->orderBy('name', 'asc')
        ->paginate(10);

        return view('livewire.criterions.index',[
            'criterions' => $query
        ]);
    }
}
