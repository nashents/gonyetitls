<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Trip;
use App\Models\Commission;
use App\Models\Destination;
use App\Models\InvoiceItem;
use App\Models\TripExpense;
use App\Models\TripDocument;
use App\Models\TripLocation;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;

class HorseTripExport implements FromQuery,
ShouldAutoSize,
WithMapping,
WithHeadings,
WithEvents,
WithDrawings,
WithCustomStartCell
{
    use Exportable;
    /**
    * @return \Illuminate\Support\Collection
    */

    public $commission;
    public $trips;
    public $horse_id;

    public function __construct($horse_id = null)
    {
        
            $this->horse_id = $horse_id;
          
           
    }
    public function query()
    {
        return Trip::query()->where('horse_id', $this->horse_id)
        ->whereYear('created_at', date('Y'))->orderBy('created_at','desc');
    }

    /**
     * Amount columns are in the reporting (base) currency; Rate / Trans Rate
     * stay in the trip's currency (the Trip Currency column).
     */
    private function toBase($amount, $currencyId, $rate, $exchange = null): float
    {
        if (! is_numeric($amount) || (float) $amount == 0.0) {
            return 0.0;
        }
        if (! $currencyId || \App\Support\BaseCurrencyRate::isBase($currencyId)) {
            return (float) $amount;
        }
        if (is_numeric($exchange) && (float) $exchange != 0.0) {
            return (float) $exchange;
        }

        // No rate: not guessed, left out (forms now require one)
        return (is_numeric($rate) && (float) $rate > 0) ? round((float) $amount * (float) $rate, 2) : 0.0;
    }

    public function map($trip): array{
        if ( $trip->horse) {
            $horse_make =  $trip->horse->horse_make ? $trip->horse->horse_make->name : "";
            $horse_model = $trip->horse->horse_model ? $trip->horse->horse_model->name : "";
            $horse_full_details = $trip->horse->identifier_label.' '.$horse_make.' '.$horse_model;
            }else {
                $horse_full_details = "";
            }

            foreach ($trip->trailers as $trailer) {
                $trailers[] = $trailer->identifier_label;
            }
            if (isset($trailers)) {
                $trailer_list = implode(', ',$trailers);
            }else {
                $trailer_list = "";
            }
           

            if ($trip->truck_stops->count()>0) {
                foreach ($trip->truck_stops as $truck_stop) {
                    $truck_stops[] = $truck_stop->name; 
                }
                $truck_stop_list = implode(',',$truck_stops);
            }else{
                $truck_stop_list = "";
            }
          
            $from_destination = Destination::find($trip->from);
            $to_destination =  Destination::find($trip->to);
            if (isset($from_destination)) {
                $from_country = $from_destination->country ? $from_destination->country->name : "";
                $from_city =    $from_destination->city;
            }
            else {
                $from_country = "";
                $from_city = "";
            }
            if (isset($to_destination)) { 
                $to_country =   $to_destination->country ? $to_destination->country->name : "";
                $to_city =  $to_destination->city;
            }else {
                $to_country = "";
                $to_city = "";
            }
          
           
           
           
            if ($trip->driver) {
                $driver_name =  $trip->driver->employee ? $trip->driver->employee->name : ""; 
                $driver_surname =  $trip->driver->employee ? $trip->driver->employee->surname : ""; 
            }else {
               $driver_name = "";
               $driver_surname = "";
            }
           
            if ($trip->borders->count()>0) {
                foreach ($trip->borders as $border) {
                    $borders[] = $border->name; 
                }
                $border_list = implode(',',$borders);
            }else{
                $border_list = "";
            }
           
            if ($trip->clearing_agents->count()>0) {
                foreach ($trip->clearing_agents as $clearing_agent) {
                    $clearing_agents[] = $clearing_agent->name; 
                }
                $clearing_agent_list = implode(',',$clearing_agents);
            }else{
                $clearing_agent_list = "";
            }
           

           
            $agent = $trip->agent;
            $agent_name =   $trip->agent ? $trip->agent->name : "";
            $agent_surname =  $trip->agent ? $trip->agent->surname : ""; 
            if ($agent) {
                $this->commission = Commission::where('trip_id', $trip->id)
                ->where('agent_id',$agent->id)->first();
               
            }
           if ( $this->commission) {
            $commission_percentage =  $this->commission->commission ? $this->commission->commission : "";
            $commission_amount =  $this->commission->amount ? $this->commission->amount : "";
           }else{
            $commission_percentage =  "";
            $commission_amount =  "";
           }
            $symbol = $trip->currency ? $trip->currency->symbol : "";

           


           

            $latest_location = TripLocation::where('trip_id',$trip->id)->orderBy('created_at','desc')->get()->first();
            if (isset($latest_location)) {
                $location = $latest_location->country ? $latest_location->country->name : "" .' | '. $latest_location->description;
            }else{
                $location = "";
            }
          

            // Expense totals by category, every currency, in the reporting currency
            $total_transporter_expenses = 0;
            $total_customer_expenses = 0;
            $total_expenses = 0;
                foreach ($trip->trip_expenses as $expense) {
                    $amount = $this->toBase($expense->amount, $expense->currency_id ?: $trip->currency_id,
                        $expense->exchange_rate ?: $trip->exchange_rate, $expense->exchange_amount);
                    if ($expense->category == "Transporter") {
                        $total_transporter_expenses += $amount;
                    } elseif ($expense->category == "Customer") {
                        $total_customer_expenses += $amount;
                    } elseif ($expense->category == "Self") {
                        $total_expenses += $amount;
                    }
                }

           
         
           
            if (isset($trip->starting_mileage) && isset($trip->ending_mileage)) {
                $actual_distance = $trip->ending_mileage - $trip->starting_mileage;
            }else {
                $actual_distance = "";
            }
            $emptyrun_distance = (float) $trip->emptyruns()->sum('distance');
            $total_trip_distance = (is_numeric($actual_distance) ? (float) $actual_distance : 0) + $emptyrun_distance;
            $distance_cell = "Lp-Op Distance: " . ($actual_distance !== "" ? $actual_distance : 0) . "\nTotal Distance: " . $total_trip_distance;
          

            $pod = TripDocument::where('trip_id',$trip->id)->where('title','POD')->get()->first();
            $invoice_item = InvoiceItem::where('trip_id',$trip->id)->first();
            if (isset($invoice_item)) {
               $invoice_number = $invoice_item->invoice ? $invoice_item->invoice->invoice_number : "";
               $invoice_date = $invoice_item->invoice ? $invoice_item->invoice->date : "";
            }else {
                $invoice_number = "";
                $invoice_date = "";
            }
        

            if ($trip->start_date){
                $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                if ((preg_match($pattern, $trip->start_date)) ){
                    $start_date = Carbon::parse($trip->start_date)->format('d M Y g:i A');
                }else{
                    $start_date = $trip->start_date;
                }  
            }

            if ($trip->delivery_note){
                $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                if ((preg_match($pattern, $trip->delivery_note->loaded_date)) ){
                    $loading_date = Carbon::parse($trip->delivery_note->loaded_date)->format('d M Y g:i A');
                }else{
                    $loading_date = $trip->delivery_note->loaded_date;
                }  
            }else {
                $loading_date = "";
            }     
              
            if ($trip->delivery_note){
                $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                if ((preg_match($pattern, $trip->delivery_note->offloaded_date)) ){
                    $offloading_date = Carbon::parse($trip->delivery_note->offloaded_date)->format('d M Y g:i A');
                }else{
                    $offloading_date = $trip->delivery_note->offloaded_date;
                }  
            }else {
                $offloading_date = "";
            }     
            
                $fuelBase = fn ($column) => round($trip->fuels->sum(fn ($fuel) => $this->toBase($fuel->{$column}, $fuel->currency_id, $fuel->exchange_rate)), 2);
                $fuel_purchased = $fuelBase('amount');
                $fuel_sold = $fuelBase('transporter_total');
                $fuel_profit = $fuelBase('profit');
            
                $weight = $trip->weight ? $trip->weight : "";
                $quantity = $trip->quantity ? $trip->quantity : "";
                $litreage = $trip->litreage ? $trip->litreage : "";
                $litreage_at_20 = $trip->litreage_at_20 ? $trip->litreage_at_20 : "";
               
            if ($trip->delivery_note) {
                $loaded_weight = $trip->delivery_note ? $trip->delivery_note->loaded_weight : "";
                $loaded_quantity = $trip->delivery_note ? $trip->delivery_note->loaded_quantity : "";
                $loaded_litreage = $trip->delivery_note ? $trip->delivery_note->loaded_litreage : "";
                $loaded_litreage_at_20 = $trip->delivery_note ? $trip->delivery_note->loaded_litreage_at_20 : "";

                $offloaded_weight = $trip->delivery_note ? $trip->delivery_note->offloaded_weight : "";
                $offloaded_quantity = $trip->delivery_note ? $trip->delivery_note->offloaded_quantity : "";
                $offloaded_litreage = $trip->delivery_note ? $trip->delivery_note->offloaded_litreage : "";
                $offloaded_litreage_at_20 = $trip->delivery_note ? $trip->delivery_note->offloaded_litreage_at_20 : "";
            }else {
                $loaded_weight = "";
                $loaded_quantity = "";
                $loaded_litreage =  "";
                $loaded_litreage_at_20 = "";
                $offloaded_weight = "";
                $offloaded_quantity = "";
                $offloaded_litreage =  "";
                $offloaded_litreage_at_20 = "";
            }
            
            if ((isset($trip->delivery_note->loaded_weight) && $trip->delivery_note->loaded_weight > 0 ) && ( isset($trip->delivery_note->offloaded_weight) && $trip->delivery_note->offloaded_weight > 0 )) {
                $weight_loss = $trip->delivery_note->loaded_weight - $trip->delivery_note->offloaded_weight;
            }else {
                $weight_loss = "";
            }
            if ((isset($trip->delivery_note->loaded_quantity) && $trip->delivery_note->loaded_quantity > 0 ) && (isset($trip->delivery_note->offloaded_quantity) && $trip->delivery_note->offloaded_quantity > 0) ) {
                $quantity_loss = $trip->delivery_note->loaded_quantity - $trip->delivery_note->offloaded_quantity;
            }else {
                $quantity_loss = "";
            }
            if ((isset($trip->delivery_note->loaded_litreage_at_20) && $trip->delivery_note->loaded_litreage_at_20 > 0 ) && (isset($trip->delivery_note->offloaded_litreage_at_20) && $trip->delivery_note->offloaded_litreage_at_20 > 0)) {
                $litreage_at_20_loss = $trip->delivery_note->loaded_litreage_at_20 - $trip->delivery_note->offloaded_litreage_at_20;
            }else {
                $litreage_at_20_loss = "";
            }
            if ((isset($litreage_at_20_loss) && $litreage_at_20_loss > 0) && (isset($trip->allowable_loss_litreage) && $trip->allowable_loss_litreage > 0)) {
                $chargeable_litreage_loss =   $litreage_at_20_loss - $trip->allowable_loss_litreage;

                if (isset($trip->rate) && isset($chargeable_litreage_loss)) {
                    $deductable_litreage_loss =   $trip->rate * $chargeable_litreage_loss;
                }else {
                    $deductable_litreage_loss = "";
                }
                if (isset($trip->transporter_rate) && isset($chargeable_litreage_loss)) {
                    $transporter_deductable_litreage_loss =   $trip->transporter_rate * $chargeable_litreage_loss;
                }else {
                    $transporter_deductable_litreage_loss = "";
                }
               }else {
                $chargeable_litreage_loss = "";
                $transporter_deductable_litreage_loss = "";
                $deductable_litreage_loss = "";
               }
               if ((isset($quantity_loss) && $quantity_loss > 0) && (isset($trip->allowable_loss_quantity) && $trip->allowable_loss_quantity > 0)) {
                $chargeable_quantity_loss =   $quantity_loss - $trip->allowable_loss_quantity;
               }else{
                $chargeable_quantity_loss = "";
               }
               if ((isset($weight_loss) && $weight_loss > 0) && (isset($trip->allowable_loss_weight) && $trip->allowable_loss_weight > 0)) {
                $chargeable_weight_loss =   $weight_loss - $trip->allowable_loss_weight;
                if (isset($trip->rate) && isset($chargeable_weight_loss)) {
                    $deductable_weight_loss =   $trip->rate * $chargeable_weight_loss;
                }else {
                    $deductable_weight_loss = "";
                }
                if (isset($trip->transporter_rate) && isset($chargeable_weight_loss)) {
                    $transporter_deductable_weight_loss =   $trip->transporter_rate * $chargeable_weight_loss;
                }else {
                    $transporter_deductable_weight_loss = "";
                }
               
                
                
               }else {
                $chargeable_weight_loss = "";
                $deductable_weight_loss = "";
                $transporter_deductable_weight_loss = "";
               }

              $cost_of_sales_less_transporter_expenses = 0 ;

            $base_transporter_freight = $this->toBase($trip->transporter_freight, $trip->currency_id, $trip->exchange_rate, $trip->exchange_transporter_freight);
            if ($total_transporter_expenses > 0) {
                $cost_of_sales_less_transporter_expenses = $base_transporter_freight - $total_transporter_expenses;
            }

                if (isset($trip->cost_of_sales) && $trip->cost_of_sales != "" && $trip->cost_of_sales > 0) {
                    if (isset($trip->turnover) && $trip->turnover != "" && $trip->turnover > 0) {
                        $net_profit = $trip->turnover - $trip->cost_of_sales;
                        if((isset($net_profit) && $net_profit > 0) && (isset($trip->turnover) && $trip->turnover > 0)){
                            $markup_percentage = (($net_profit/$trip->cost_of_sales) * 100);
                            $net_profit_percentage = (($net_profit/$trip->turnover) * 100);
                        }else{
                            $net_profit_percentage = 100 ;
                            $markup_percentage = 100 ;
                        }
                    } else {
                        $net_profit = $trip->turnover ;
                        $net_profit_percentage = 100 ;
                        $markup_percentage = 100 ;
                    }
                }else {
                    $net_profit = $trip->turnover ;
                    $net_profit_percentage = 100 ;
                    $markup_percentage = 100 ;
                }

                return   [
                    $trip->trip_number ,
                    $start_date,
                    $loading_date,
                    $offloading_date,
                    $trip->trip_type ? $trip->trip_type->name : "",
                    $border_list,
                    $clearing_agent_list,
                    $trip->transporter ? $trip->transporter->name : "",
                    $horse_full_details,
                    $trailer_list,
                    $driver_name .' '. $driver_surname,
                    $trip->customer ? $trip->customer->name : "",
                    $trip->consignee ? $trip->consignee->name : "",
                    $agent_name .' '. $agent_surname,
                    $commission_percentage,
                    $symbol . number_format($commission_amount ? $commission_amount : 0,2),
                    $trip->broker ? $trip->broker->name : "",
                    $from_country .' '. $from_city,
                    $to_country .' '. $to_city,
                    $trip->loading_point ? $trip->loading_point->name : "",
                    $trip->offloading_point ? $trip->offloading_point->name : "",
                    $trip->route ? $trip->route->name : "",
                    $truck_stop_list,
                    $trip->trip_fuel ? $trip->trip_fuel.' L' : "",
                    $trip->starting_mileage ? $trip->starting_mileage : "" ,
                    $trip->ending_mileage ? $trip->ending_mileage : "",
                    $distance_cell,
                    $trip->cargo ? $trip->cargo->name : "",
                    $weight,
                    $loaded_weight,
                    $offloaded_weight,
                    $quantity ? $quantity.' '.$trip->measurement : ""  ,
                    $loaded_quantity ? $loaded_quantity.' '.$trip->measurement : ""  ,
                    $offloaded_quantity ? $offloaded_quantity.' '.$trip->measurement :""   ,
                    $litreage_at_20 ? $litreage_at_20 : "",
                    $loaded_litreage_at_20 ? $loaded_litreage_at_20 : "",
                    $offloaded_litreage_at_20 ? $offloaded_litreage_at_20 : "",
                    $weight_loss ? $weight_loss : "",
                    $quantity_loss ? $quantity_loss : "",
                    $litreage_at_20_loss ? $litreage_at_20_loss : "",
                    $trip->allowable_loss_weight ? $trip->allowable_loss_weight : "",
                    $trip->allowable_loss_quantity ? $trip->allowable_loss_quantity : "",
                    $trip->allowable_loss_litreage ? $trip->allowable_loss_litreage : "",
                    $chargeable_weight_loss ? $chargeable_weight_loss : "",
                    $chargeable_quantity_loss ? $chargeable_quantity_loss : "",
                    $chargeable_litreage_loss ? $chargeable_litreage_loss : "",
                    $trip->currency ? $trip->currency->name : "",
                    $trip->rate ? number_format($trip->rate,2) : 0,
                    $trip->freight ? number_format($this->toBase($trip->freight, $trip->currency_id, $trip->exchange_rate, $trip->exchange_customer_freight),2) : 0,
                    $total_customer_expenses ? number_format($total_customer_expenses,2) : 0,
                    $trip->transporter_rate ? number_format($trip->transporter_rate,2) : 0,
                    $trip->transporter_freight ? number_format($this->toBase($trip->transporter_freight, $trip->currency_id, $trip->exchange_rate, $trip->exchange_transporter_freight),2) : 0,
                    $total_transporter_expenses ? number_format($total_transporter_expenses,2) : 0,
                    $trip->turnover ? number_format($trip->turnover,2) : 0,
                    $trip->gross_profit ? number_format($trip->gross_profit,2) : 0,
                    $trip->transporter_freight ? number_format($this->toBase($trip->transporter_freight, $trip->currency_id, $trip->exchange_rate, $trip->exchange_transporter_freight),2) : 0,
                    $total_expenses ? number_format($total_expenses,2) : 0,
                    $deductable_weight_loss ? number_format($this->toBase($deductable_weight_loss, $trip->currency_id, $trip->exchange_rate, null),2) : 0,
                    $transporter_deductable_weight_loss ? number_format($this->toBase($transporter_deductable_weight_loss, $trip->currency_id, $trip->exchange_rate, null),2) : 0,
                    $deductable_litreage_loss ? number_format($this->toBase($deductable_litreage_loss, $trip->currency_id, $trip->exchange_rate, null),2) : 0,
                    $transporter_deductable_litreage_loss ? number_format($this->toBase($transporter_deductable_litreage_loss, $trip->currency_id, $trip->exchange_rate, null),2) : 0,
                    $trip->cost_of_sales ? number_format($trip->cost_of_sales,2) : 0,
                    $net_profit ? number_format($net_profit,2) : 0,
                    $cost_of_sales_less_transporter_expenses ? number_format($cost_of_sales_less_transporter_expenses,2) : 0,
                    isset($net_profit_percentage) ? number_format($net_profit_percentage,2).'%' : 0,
                    isset($markup_percentage) ? number_format($markup_percentage,2).'%' : 0,
                    $fuel_purchased ? $fuel_purchased : "",
                    $fuel_sold ? $fuel_sold : "",
                    $fuel_profit ? $fuel_profit : "",
                    $trip->trip_status,
                    $trip->trip_status_date,
                    $location,
                    isset($pod) ? "Submitted" : "Pending",
                    $invoice_date,
                    $invoice_number,
                    $trip->comments,

                     ];

    }

    public function headings(): array{
            return[
                'Trip#',
                'Date Booked',
                'Date Loaded',
                'Date Offloaded',
                'Trip Type',
                'Border',
                'Clearing Agent',
                'Transporter',
                'Horse',
                'Trailer(s)',
                'Driver',
                'Customer',
                'Consignee',
                'Agent',
                'Commision %',
                'Commission Amount',
                'Broker',
                'From',
                'To',
                'Loading Point',
                'Offloading Point',
                'Route',
                'Truck Stop(s)',
                'Approximate Fuel',
                'Starting Mileage',
                'Ending Mileage',
                'Distances',
                'Cargo',
                'Scheduled Weight (Tons)',
                'Loaded Weight (Tons)',
                'Offloaded Weight (Tons)',
                'Scheduled Quantity',
                'Loaded Quantity',
                'Offloaded Quantity',
                'Scheduled Vol (Litre)',
                'Loaded Vol (Litre)',
                'Offloaded Vol (Litre)',
                'Transit Loss (Tons)',
                'Transit Qty Loss',
                'Transit Loss (Litres)',
                'Allowable Loss (Tons)',
                'Allowable Qty Loss',
                'Allowable Loss (Litres)',
                'Chargeable Loss (Tons)',
                'Chargeable Qty Loss',
                'Chargeable Loss (Litres)',
                'Trip Currency (rates)',
                'Rate',
                'Freight (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Client Expenses (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Trans Rate',
                'Trans Freight (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Trans Expenses (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'TurnOver (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Gross Profit (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Trans Gross Profit (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Expenses (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Deductable Weight Loss Val (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Trans Deductable Weight Loss Val (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Deductable Vol Loss Val (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Trans Deductable Vol Loss Val (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Cost Of Sales (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Net Profit (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Trans Net Profit (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Net Profit Percentage',
                'Markup Percentage',
                'Fuel Purchased (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Fuel Sold (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Fuel Profit (' . (Auth::user()->employee->company->currency->name ?? 'base') . ')',
                'Trip Status',
                'Updated On',
                'Location',
                'POD Status',
                'Date Invoiced',
                'Invoice#',
                'Comments',
            ];
    }
    public function registerEvents(): array{
        return[
            AfterSheet::class    => function(AfterSheet $event) {
                $event->sheet->getStyle('A7:BX7')->applyFromArray([
                    'font' => [
                        'bold' => true
                    ],
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
                            'color' => ['argb' => 'FFFF0000'],
                        ],
                    ]
                ]);
            },
        ];

    }

    public function drawings()
    {
        $drawing = new Drawing();
        if (isset(Auth::user()->employee->company)) {
        $drawing->setName(Auth::user()->employee->company->name);
        $drawing->setDescription(Auth::user()->employee->company->name . 'Logo');
      if (file_exists(public_path('/images/uploads/'.Auth::user()->employee->company->logo))){
            $drawing->setPath(public_path('/images/uploads/'.Auth::user()->employee->company->logo));
        }else{
            $drawing->setPath(public_path('/images/uploads/logo.png'));
        }
        } 
        $drawing->setHeight(90);
        $drawing->setCoordinates('A2');
        return $drawing;
    }

    public function startCell(): string{
        return 'A7';
    }
}
