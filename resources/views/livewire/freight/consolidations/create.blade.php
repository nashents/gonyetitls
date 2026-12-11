<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('New Consolidation') }}</h5>
                            </div>
                        </div>
                        <div class="panel-body">
                            <form wire:submit.prevent="store()" class="p-20">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('Master Shipment') }} <span class="required text-danger">*</span></label>
                                            <select class="form-control" wire:model="master_shipment_id">
                                                <option value="">{{ __('Select Master Shipment') }}</option>
                                                @foreach ($shipments as $shipment)
                                                    <option value="{{ $shipment->id }}">
                                                        {{ $shipment->shipment_number }} &mdash; {{ $shipment->freight_job?->job_number }} &mdash; {{ $shipment->freight_job?->customer_label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('master_shipment_id') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label title="{{ \App\Services\Freight\ConsolidationCostAllocator::BASIS_HELP }}" style="cursor:help;">{{ __('Cost Allocation Basis') }} <i class="fa fa-info-circle" style="color:#1f4e79;"></i></label>
                                            <select class="form-control" wire:model="cost_allocation_basis">
                                                @foreach (\App\Services\Freight\ConsolidationCostAllocator::BASES as $basisKey => $basisLabel)
                                                    <option value="{{ $basisKey }}" title="{{ \App\Services\Freight\ConsolidationCostAllocator::BASIS_DESCRIPTIONS[$basisKey] ?? '' }}">{{ $basisLabel }}</option>
                                                @endforeach
                                            </select>
                                            <small style="display:block; margin-top:4px; color:#1f4e79;"><i class="fa fa-info-circle"></i> {{ \App\Services\Freight\ConsolidationCostAllocator::BASIS_DESCRIPTIONS[$cost_allocation_basis] ?? '' }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>{{ __('Notes') }}</label>
                                    <textarea class="form-control" rows="3" wire:model="notes"></textarea>
                                </div>
                                <div class="row mt-20">
                                    <div class="col-md-12">
                                        <div class="btn-group pull-right">
                                            <button type="submit" class="btn btn-primary btn-wide btn-rounded"><i class="fa fa-save"></i> {{ __('Save Consolidation') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
