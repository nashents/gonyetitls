<?php

namespace App\Http\Livewire\ExchangeRates;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Currency;
use App\Models\ExchangeRate;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{

    public $exchange_rates;
    public $exchange_rate_id;
    public $rate;
    public $currencies;
    public $selectedCurrency;
    public $selected_currency;
    public $frequency;
    public $status;
    public $company;


    /** Existing rate for the currency picked in the Add form (drives the "update it instead" hint). */
    public $existing_rate_id;

    public function mount(){
        $this->company = Auth::user()->employee->company;
        $this->exchange_rates = ExchangeRate::with('currency')->get()->sortBy('currency.name');
        $this->currencies = Currency::where('id','!=',$this->company->currency_id)->orderBy('name','asc')->get();
        $this->frequency = $this->currentFrequency();
    }

    private function resetInputFields(){
        $this->rate = "" ;
        $this->selectedCurrency = "";
        $this->selected_currency = null;
        $this->existing_rate_id = null;
        $this->status = "";
        $this->resetErrorBag();
    }

    /** The company's frequency as set now in Business Settings (read fresh on every save). */
    private function currentFrequency(): string
    {
        return $this->company->fresh()->exchange_rate_frequency ?: 'daily';
    }

    private function applyFrequency(ExchangeRate $exchange_rate): void
    {
        $this->frequency = $this->currentFrequency();
        $exchange_rate->frequency = $this->frequency;

        $today = Carbon::today();
        $expiry = match ($this->frequency) {
            'weekly'  => $today->addWeek(),
            'monthly' => $today->addMonth(),
            default   => $today->addDay(),
        };
        $exchange_rate->expiry = $expiry->format('Y-m-d');
    }

    private function existingRateFor($currencyId, $ignoreId = null): ?ExchangeRate
    {
        if (blank($currencyId)) {
            return null;
        }

        return ExchangeRate::where('currency_id', $currencyId)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->first();
    }

    public function updatedSelectedCurrency($id){
        $this->selected_currency = blank($id) ? null : Currency::find($id);
        $this->resetErrorBag('selectedCurrency');

        // Add form only: flag a currency that already has a rate
        $this->existing_rate_id = $this->exchange_rate_id
            ? null
            : $this->existingRateFor($id)?->id;
    }

    /** Add and Edit share these props: start Add clean after an (abandoned) Edit. */
    public function openAdd(){
        $this->resetInputFields();
        $this->exchange_rate_id = null;
        $this->frequency = $this->currentFrequency();
        $this->dispatchBrowserEvent('show-exchange_rateModal');
    }

    /** From the Add form hint: jump straight to editing the existing rate. */
    public function editExisting(){
        $id = $this->existing_rate_id;
        if (!$id) {
            return;
        }
        $this->dispatchBrowserEvent('hide-exchange_rateModal');
        $this->resetInputFields();
        $this->edit($id);
    }

    public function store(){

            $this->validate([
                'selectedCurrency' => 'required',
                'rate' => 'required|numeric|gt:0',
            ]);

            if ($existing = $this->existingRateFor($this->selectedCurrency)) {
                $this->existing_rate_id = $existing->id;
                $this->addError('selectedCurrency', ($existing->currency?->name ?? 'This currency').' already has an exchange rate. Update the existing record instead.');
                return;
            }

            $exchange_rate = new ExchangeRate;
            $exchange_rate->user_id = Auth::user()->id;
            $exchange_rate->currency_id = $this->selectedCurrency;
            $this->applyFrequency($exchange_rate);
            $exchange_rate->exchange_rate = $this->rate;
            $exchange_rate->status = 1;
            $exchange_rate->save();

            $this->dispatchBrowserEvent('hide-exchange_rateModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>"Exchange Rate Created Successfully!!"
            ]);

    }

    public function edit($id){

        $exchange_rate = ExchangeRate::find($id);
        $this->resetErrorBag();
        $this->existing_rate_id = null;
        $this->rate = $exchange_rate->exchange_rate;
        $this->status = $exchange_rate->status;
        $this->selectedCurrency = $exchange_rate->currency_id;
        $this->selected_currency = Currency::find($exchange_rate->currency_id);
        $this->frequency = $this->currentFrequency();
        $this->exchange_rate_id = $exchange_rate->id;
        $this->dispatchBrowserEvent('show-exchange_rateEditModal');

    }
    public function update(){
        $this->validate([
            'selectedCurrency' => 'required',
            'rate' => 'required|numeric|gt:0',
            'status' => 'required',
        ]);

        if ($existing = $this->existingRateFor($this->selectedCurrency, $this->exchange_rate_id)) {
            $this->addError('selectedCurrency', ($existing->currency?->name ?? 'This currency').' already has its own exchange rate record. Edit that record instead.');
            return;
        }

        $exchange_rate = ExchangeRate::find($this->exchange_rate_id);
        $exchange_rate->user_id = Auth::user()->id;
        $exchange_rate->exchange_rate = $this->rate;
        $exchange_rate->currency_id = $this->selectedCurrency;
        $this->applyFrequency($exchange_rate);
        $exchange_rate->status = $this->status;
        $exchange_rate->update();
        $this->exchange_rate_id = null;
        $this->dispatchBrowserEvent('hide-exchange_rateEditModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>"Exchange Rate Updated Successfully!!"
        ]);
    }
    public function render()
    {
        $this->exchange_rates = ExchangeRate::with('currency')->get()->sortBy('currency.name');
        return view('livewire.exchange-rates.index',[
            'exchange_rates' =>  $this->exchange_rates
        ]);
    }
}
