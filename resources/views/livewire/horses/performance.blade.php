<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div>
                                @include('includes.messages')
                            </div>
                        </div>

                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="panel-title">
                                <div class="row">
                                <div class="col-lg-3">
                                <div class="input-group">
                                  <span class="input-group-addon">{{ __('Filter By') }}</span>
                                  <select wire:model.debounce.300ms="filter" class="form-control" aria-label="..." >
                                    <option value="">{{ __('Select Filter') }}</option>
                                    <option value="created_at">{{ __('Created At') }}</option>
                                    <option value="start_date">{{ __('Start Date') }}</option>
                                  </select>
                                </div>
                                    <!-- /input-group -->
                                </div>
                              
                                <div class="col-lg-2" style="margin-right: 7px">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                  {{ __('From') }}
                                  </span>
                                  <input type="date" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                    </div>
                                    <!-- /input-group -->
                                </div>
                                <div class="col-lg-2" style="margin-left: 7px">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                  {{ __('To') }}
                                  </span>
                                  <input type="date" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                    </div>
                                    <!-- /input-group -->
                                </div>
                             
                               
                                <!-- /input-group -->
                            
                            </div>
                                <small style="color: green">Dist(Km) = Total distance travelled in kilometers, Fuel(l) = Total fuel used in litres,
                                    F/C(Km/l) = Fuel Consumption using mileage/distance: Litre per Kilometer,
                                    F/C(H/l) = Fuel Consumption using engine hours: Litre per Engine Hour,
                                    Vol(l) = Total volume/litreage moved in litres, V/Loss(l) Total volume/litreage losses in litres,
                                    V/Loss(%) Total volume/litreage losses in percentage,
                                    W/Loss(t) = Total weight/tonnage losses in tons, W/Loss(%) = Total weight/tonnage losses in percentage.
                                </small>
                                <br>
                             <div class="mt-15 mb-15">
                                <a href="#" wire:click="exportHorsesPerformanceExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click="exportHorsesPerformanceCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click="exportHorsesPerformancePDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                            </div>
                                
                            
                            </div>

                                        <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                               <tr>
                                    <th class="th-sm">{{ __('Transporter') }}
                                    </th>
                                    <th class="th-sm">{{ __('Horse') }}
                                    </th>
                                    <th class="th-sm">{{ __('Trip(s)') }}
                                    </th>
                                    <th class="th-sm">{{ __('Revenue(') }}{{$currency->name}})
                                    </th>
                                    <th class="th-sm">
                                        {{ __('Dist(Km)') }} 
                                         <hr style="margin-top:2px; margin-bottom:2px">
                                        {{ __('Hours(H)') }}
                                    </th>
                                    <th class="th-sm">{{ __('Fuel(l)') }} 
                                    </th>
                                    <th class="th-sm">
                                        {{ __('F/C(Km/l)') }}
                                        <hr style="margin-top:2px; margin-bottom:2px">
                                        F/C(H/l)
                                    </th>
                                    <th class="th-sm">{{ __('Vol(l)') }}
                                    </th>
                                   <th class="th-sm">
                                        {{ __('V/Loss(l)') }}
                                        <hr style="margin-top:2px; margin-bottom:2px">
                                        {{ __('V/Loss(%)') }}
                                    </th>
                                    <th class="th-sm">{{ __('Weight(t)') }}
                                    </th>
                                     <th class="th-sm">
                                        {{ __('W/Loss(t)') }}
                                        <hr style="margin-top:2px; margin-bottom:2px">
                                        {{ __('W/Loss(%)') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($horses))
                                <tbody>               
                                    @forelse ($horses as $selected_horse)
                                  <tr>
                                    @php
                                         $horse = App\Models\Horse::find($selected_horse->horse_id);
                                    @endphp
                                    <td>
                                        @if (isset($horse))
                                            {{$horse->transporter ? $horse->transporter->name : ""}}
                                        @endif
                                    </td>
                                    <td>
                                        @if (isset($horse))
                                            {{$horse->identifier_label}}
                                        @endif
                                    </td>
                                    <td>{{$selected_horse->total_trips ? $selected_horse->total_trips : ""}}</td>
                                    <td>
                                        {{$this->calculateTotalRevenue($selected_horse->horse_id)}}
                                    </td>
                                     <td>
                                        @if ($selected_horse->total_kilometers)
                                          {{$selected_horse->total_kilometers ? $selected_horse->total_kilometers."Kms" : ""}}
                                          <hr style="margin-top:5px; margin-bottom:5px">
                                           {{$selected_horse->total_hours ? $selected_horse->total_hours."H" : ""}}  
                                        @else
                                              {{$this->calculateShiftsDistance($selected_horse->horse_id)}}  
                                               <hr style="margin-top:5px; margin-bottom:5px">
                                            {{$this->calculateShiftsHours($selected_horse->horse_id)}}  
                                        @endif
                                    </td>
                                    <td>
                                        @if ($selected_horse->total_fuel_quantity)
                                            {{$selected_horse->total_fuel_quantity ? $selected_horse->total_fuel_quantity."l" : ""}}
                                        @else
                                            {{$this->calculateShiftsFuel($selected_horse->horse_id)}}     
                                        @endif
                                    </td>
                                    <td>
                                        @if ($selected_horse->avg_fuel_consumption_mileage || $selected_horse->avg_fuel_consumption_hours)
                                            {{$selected_horse->avg_fuel_consumption_mileage ? $selected_horse->avg_fuel_consumption_mileage." L/Km" : ""}} 
                                                <hr style="margin-top:5px; margin-bottom:5px">  
                                            {{$selected_horse->avg_fuel_consumption_hours ? $selected_horse->avg_fuel_consumption_hours." L/H"  : ""}}
                                        @else
                                            {{$this->calculateFuelConsumptionMileage($selected_horse->horse_id)}}
                                                <hr style="margin-top:5px; margin-bottom:5px">  
                                            {{$this->calculateFuelConsumptionHours($selected_horse->horse_id)}}
                                        @endif
                                    </td>
                                    <td>
                                        {{$selected_horse->total_volume ? $selected_horse->total_volume."l" : ""}}
                                    </td>
                                    <td>
                                        
                                        {{$selected_horse->total_volume_loss ? $selected_horse->total_volume_loss."l" : ""}}
                                       <hr style="margin-top:5px; margin-bottom:5px">  
                                        {{$this->calculateVolumeLosses($selected_horse)}}
                                    </td>
                                    <td>{{$selected_horse->total_tonnage ? $selected_horse->total_tonnage."t" : ""}}</td>
                                    <td>
                                        {{$selected_horse->total_tonnage_loss ? $selected_horse->total_tonnage_loss."t" : ""}}
                                       <hr style="margin-top:5px; margin-bottom:5px">  
                                        {{$this->calculateTonnageLosses($selected_horse)}}
                                    </td>
                                   
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="12">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Horse Perfomance Details Found ....') }}
                                        </div>
                                       
                                    </td>
                                  </tr>  
                                  @endforelse
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                              </table>

                              <nav class="text-center" style="float: right">
                                <ul class="pagination rounded-corners">
                                    @if (isset($horses))
                                        {{ $horses->links() }} 
                                    @endif 
                                </ul>
                            </nav>    

                            <div class="panel border-primary no-border border-3-top">
                                <div class="panel-heading">
                                    <div class="panel-title d-flex align-items-center justify-content-between">
                                        <h5>{{ __('Horses: Total Weight (') }}{{ $year }})</h5>
                                        <select class="form-control" style="width: 140px;" wire:model.debounce.300ms="year">
                                            @for($y = now()->year; $y >= now()->year - 5; $y--)
                                                <option value="{{ $y }}">{{ $y }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="panel-body">
                                    <div wire:ignore id="horses-weight-chart"
                                        style="min-width:310px;height:400px;margin:0 auto"></div>
                                </div>
                            </div>
                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.row -->

        </div>
        <!-- /.container-fluid -->
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="mileageModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Update Mileage') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Prev Service Mileage') }}</label>
                                <input type="number" step="any" min="0" wire:model.debounce.300ms="prev_service" class="form-control">
                                @error('prev_service') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
            
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Prev Service Date') }}</label>
                                <input type="date"  wire:model.debounce.300ms="prev_service_date" class="form-control">
                                @error('prev_service_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Current Mileage') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" min="0" wire:model.debounce.300ms="mileage" class="form-control" required>
                                @error('mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
            
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Next Service Mileage') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" min="0" wire:model.debounce.300ms="next_service" class="form-control" required>
                                @error('next_service') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>
   
@section('extra-js')
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/highcharts-3d.js"></script>
<script src="https://code.highcharts.com/modules/funnel.js"></script>
<script src="https://code.highcharts.com/highcharts-more.js"></script>


<script src="{{asset('js/prism/prism.js')}}"></script>
<script src="{{asset('js/amcharts/amcharts.js')}}"></script>
<script src="{{asset('js/amcharts/serial.js')}}"></script>
<script src="{{asset('js/amcharts/pie.js')}}"></script>
<script src="{{asset('js/amcharts/plugins/animate/animate.min.js')}}"></script>
<script src="{{asset('js/amcharts/plugins/export/export.min.js')}}"></script>
<link rel="stylesheet" href="{{asset('js/amcharts/plugins/export/export.css')}}" type="text/css" media="all" />
<script src="{{asset('js/amcharts/themes/light.js')}}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.bundle.js"></script>
<script src="{{asset('js/chartjs/utils.js')}}"></script>
<script src="{{asset('js/chartjs/globalchartjs.js')}}"></script>

<script>
    Highcharts.setOptions({
    global: { useUTC: false },
    chart: { style: { fontFamily: 'Poppins' } }
});

(function () {
    const elId = 'horses-weight-chart';
    const initialData = @json($chartData);
    const initialYear = @json($year);

    let chart = Highcharts.chart(elId, {
        chart: { type: 'column' },
        title: { text: `Horses Total Weight Moved (${initialYear})` },
        subtitle: { text: 'Source: Trips (system)' },

        xAxis: {
            type: 'category',
            labels: {
                rotation: -45,
                style: { fontSize: '13px', fontFamily: 'Poppins' }
            }
        },

        yAxis: {
            min: 0,
            title: { text: 'Total Weight' } // e.g. "Tonnes"
        },

        legend: { enabled: false },

        tooltip: {
            pointFormat: 'Total: <b>{point.y:,.2f}</b>'
        },

        series: [{
            name: 'Total Weight',
            data: initialData,
            dataLabels: {
                enabled: true,
                rotation: -90,
                align: 'right',
                format: '{point.y:,.1f}',
                y: 10,
                style: { fontSize: '13px', fontFamily: 'Poppins' }
            }
        }]
    });

    // Livewire v2 event listener
   (() => {
    document.addEventListener('livewire:load', function () {
        window.livewire.on('horses-weight-updated', function (payload) {
            const data = payload.data || [];
            const year = payload.year || '';

            chart.setTitle({ text: `Horses Total Weight (${year})` });
            chart.series[0].setData(data, true);
        });
    });
    })();

})();

</script>
@endsection


</div>

