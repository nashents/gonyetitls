<div>

    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">

                            <div>
                                @include('includes.messages')
                            </div>


                            <div class="row">
                                <div class="col-md-12">
                                    <div class="panel">
                                        <div class="panel-heading">
                                            <div class="panel-title">
                                                <h5>{{ __('Purchase by Vendor') }}</h5>
                                            </div>
                                        </div>
                                        <div class="panel-body">

                                            <div class="row hidden-print">
                                                <form wire:submit.prevent="generateStatement()">
                                                <div class="col-lg-4">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                    {{ __('Report Type') }}
                                                    </span>
                                                    <select wire:model.debounce.300ms="selectedType" class="form-control" aria-label="..." >
                                                    <option value="Accrual (Paid & Unpaid)">{{ __('Accrual (Paid & Unpaid)') }}</option>
                                                    <option value="Cash Basis">{{ __('Cash Basis (Paid)') }}</option>
                                                    </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                  {{ __('From') }}
                                                  </span>
                                                  <input type="date" wire:model.debounce.300ms="from" class="form-control" aria-label="...">
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-lg-2" style="margin-left: 10px">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                  {{ __('To') }}
                                                  </span>
                                                  <input type="date" wire:model.debounce.300ms="to" class="form-control" aria-label="...">
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                </form>
                                            </div>
                                            <!-- /.row -->
                                            <br>
                                            <br>

                                            <div class="row hidden-print">
                                                <div class="col-md-12 text-center">
                                                    <div class="btn-group">
                                                        <button wire:click.prevent="set_report('summary')" class="btn btn-default {{$summary == "summary" ? 'border-primary' : ""}} btn-wide btn-rounded" type="button" aria-haspopup="true" aria-expanded="true">
                                                            {{ __('Top 10') }}
                                                        </button>
                                                        <button wire:click.prevent="set_report('details')" class="btn btn-default {{$details == "details" ? 'border-primary' : ""}} btn-wide btn-rounded" type="button" aria-haspopup="true" aria-expanded="true">
                                                            {{ __('All Vendors') }}
                                                        </button>
                                                    </div>
                                                    <div class="btn-group" style="margin-left: 25px">
                                                        <a href="{{ route('reports.purchase_by_vendor.print', ['from' => $from, 'to' => $to, 'type' => $selectedType, 'view' => $this->viewMode()]) }}" target="_blank" class="btn btn-default btn-wide btn-rounded">
                                                            <i class="fa fa-print"></i> {{ __('Print') }}
                                                        </a>
                                                        <a href="{{ route('reports.purchase_by_vendor.pdf', ['from' => $from, 'to' => $to, 'type' => $selectedType, 'view' => $this->viewMode()]) }}" target="_blank" class="btn btn-default btn-wide btn-rounded">
                                                            <i class="fa fa-file-pdf-o"></i> {{ __('Export PDF') }}
                                                        </a>
                                                        <a href="{{ route('reports.purchase_by_vendor.excel', ['from' => $from, 'to' => $to, 'type' => $selectedType, 'view' => $this->viewMode()]) }}" class="btn btn-default btn-wide btn-rounded">
                                                            <i class="fa fa-file-excel-o"></i> {{ __('Export Excel') }}
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-8 col-md-offset-2">
                                                    <div class="row text-center">
                                                        <div class="col-md-6">
                                                            <h5>{{ __('Total Purchases') }}</h5>
                                                            <br>
                                                            <h4 style="margin-top:-15px" class="{{ $total_purchases < 0 ? 'text-danger' : '' }}">{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($total_purchases)}}</h4>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5>{{ __('Vendors with Purchases') }}</h5>
                                                            <br>
                                                            <h4 style="margin-top:-15px">{{ count($vendor_items) }}</h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- /.col-md-12 -->
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                                <div class="col-md-10 col-md-offset-1">
                                    <div class="panel">
                                        <div class="panel-heading">
                                            <div class="panel-title" >
                                                <div class="col-xs-5 p-n">
                                                   <strong>{{ __('VENDORS') }}</strong>
                                                </div>
                                                <div class="col-xs-6 p-n">
                                                    <p style="font-size: 15px;"><strong><span style="float: right" >{{ __('From:') }} {{$from}}</span></strong></p>
                                                    <p style="font-size: 15px;"><strong><span style="float: right" >{{ __('To:') }} {{$to}}</span></strong></p>
                                                </div>

                                            </div>

                                        </div>
                                        <br>
                                        <br>
                                        <hr style="width:100%;", size="3", color=black>


                                        <div class="panel-body ">

                                            @foreach ($vendor_items as $item)
                                            <div class="col-xs-12 p-n">
                                                <div class="col-xs-5 p-n">
                                                <span style="margin-left:5px">{{$item['label']}}</span>
                                                </div>
                                                <div class="col-xs-6 p-n">
                                                <span style="float: right">{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($item['amount'])}}</span>
                                                </div>
                                            </div>
                                            <hr style="width:100%;", size="3", color=black>
                                            @endforeach

                                            <div class="col-xs-12 p-n" style="background-color: #D3D3D3">
                                                <div class="col-xs-5 p-n">
                                                    <strong><span style="margin-left:5px">{{ __('Total Purchases') }}</span></strong>
                                                </div>
                                                <div class="col-xs-6 p-n">
                                                <span style="float: right">{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($total_purchases)}}</span>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>

                            </div>
                    </div>
                </div>


            </div>
            <!-- /.row -->

        </div>
        <!-- /.container-fluid -->
    </section>

      <!-- Modal -->


</div>
