<div>
    <div id="invoice">
        <div class="toolbar hidden-print">
            <div class="text-end">
                <button type="button" onclick="goBack()" class="btn btn-default" ><i class="fa fa-arrow-left"></i> {{ __('Back') }}</button>
                @if (isset($from) && isset($to))
               <a href="{{ route('trips.summary.range.print',['from' => $from, 'to' => $to,'trip_filter'=>$trip_filter]) }}" class="btn btn-secondary" ><i class="fa fa-print"></i> {{ __('Print') }}</a>
                @elseif (isset($from) && isset($to) && isset($search))
                    <a href="{{ route('trips.summary.all.print',['from' => $from, 'to' => $to, 'search' => $search,'trip_filter'=>$trip_filter]) }}" class="btn btn-secondary" ><i class="fa fa-print"></i> {{ __('Print') }}</a>
                @elseif (isset($search))
                <a href="{{ route('trips.summary.search.print',['search' => $search,'trip_filter'=>$trip_filter]) }}" class="btn btn-secondary" ><i class="fa fa-print"></i> {{ __('Print') }}</a>
                @else
                <a href="{{ route('trips.summary.print',['trip_filter'=>$trip_filter]) }}" class="btn btn-secondary" ><i class="fa fa-print"></i> {{ __('Print') }}</a>
                @endif
            </div>
            <hr>
        </div>
        <div class="invoice overflow-auto">
            <div style="min-width: 600px">
                <header>
                    <div class="row">
                        <div class="col">
                            <a href="javascript:;">
                                <img src="{{asset('images/uploads/'.$company->logo)}}" width="80" alt="">
                            </a>
                        </div>
                        <div class="col company-details">
                            <h4 class="name">
                                <a target="_blank" href="javascript:;">
                            {{$company->name}}
                            </a>
                            </h4>
                            <div>{{$company->street_address}}, {{$company->suburb}}, {{$company->city}} {{$company->country}}</div>
                            <div>{{$company->phonenumber}}
                            </div>
                            <div>{{$company->email}}</div>
                        </div>
                    </div>
                </header>
                <main>
                    <div class="row contacts">
                        <div class="col invoice-to">
                            <div class="text-gray-light">{{ __('Data Summary Report') }}</div>
                            <div class="text-gray-light">Company`s default trading currency <strong>{{ Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->name : "" }}</strong></div>
                        </div>
                        <div class="col invoice-details">
                            @if (isset($from) && isset($to) )
                            <div class="date">
                                <strong>{{ __('From:') }} </strong> {{$from ? $from : ""}}
                            </div>
                            <div class="date">
                                <strong>{{ __('To:') }} </strong> {{$to ? $to : ""}}    
                            </div>
                            @else
                            <div class="date">
                                <strong>{{ __('Current Month:') }} </strong>  {{ date('F') }}   
                            </div>
                           
                            @endif
                            
                        </div>
                    </div>
                    <table>
                        <tbody>
                            <tr>
                                <th class="text-center"><strong>{{ __('Total Trips') }}</strong></th>
                                <td class="unit text-center">
                                    {{$trips ? $trips->count() : ""}}</td>
                            </tr>
                            @include('livewire.trips._summary-totals')
                           
                        </tbody>
                    </table>
                </main>
                <center> <footer style="   position: fixed; 
                    bottom: 0px; 
                    left: 0px; 
                    right: 0px;
                    height: 50px;">{{ucfirst($company->name)}} Data Summary</footer></center>  
               
            </div>
            <!--DO NOT DELETE THIS div. IT is responsible for showing footer always at the bottom-->
            <div></div>
        </div>
    </div>
</div>
