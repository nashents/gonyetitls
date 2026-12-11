<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('Consolidations') }}</h5>
                            </div>
                            <div>
                                @include('includes.messages')
                            </div>
                        </div>
                        <div class="panel-body p-20">
                            <div class="row mb-20">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" wire:model.debounce.300ms="search" placeholder="{{ __('Search consolidation # or master shipment #') }}">
                                </div>
                            </div>

                            {{-- Toolbar below the search, same buttons as Manage Jobs. --}}
                            <div class="mb-20">
                                <a href="{{ route('freight.consolidations.create') }}" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-plus-square-o"></i>{{ __('Consolidation') }}</a>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Consolidation #') }}</th>
                                            <th>{{ __('Master Shipment') }}</th>
                                            <th>{{ __('Master Customer') }}</th>
                                            <th>{{ __('House Shipments') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($consolidations as $consolidation)
                                            <tr wire:key="consolidation-{{ $consolidation->id }}">
                                                <td>{{ $consolidation->consolidation_number }}</td>
                                                <td>{{ $consolidation->master_shipment?->shipment_number }}</td>
                                                <td>{{ $consolidation->master_shipment?->freight_job?->customer_label }}</td>
                                                <td>{{ $consolidation->house_shipments->count() }}</td>
                                                <td><span class="label label-{{ $consolidation->statusBadge() }} label-wide" title="{{ \App\Models\Consolidation::STATUS_HINTS[$consolidation->status] ?? '' }}">{{ $consolidation->statusLabel() }}</span></td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-bars"></i> <span class="caret"></span>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-right">
                                                            <li><a href="{{ route('freight.consolidations.show', $consolidation->id) }}"><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">{{ __('No consolidations found.') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @include('livewire.freight.partials.pagination', ['paginator' => $consolidations])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
