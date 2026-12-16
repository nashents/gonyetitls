<div>
    <h6 class="underline mt-10 mb-10"><strong>{{ __('Job Costing Summary') }}</strong></h6>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th></th>
                <th>{{ __('Revenue') }}</th>
                <th>{{ __('Cost') }}</th>
                <th>{{ __('Gross Profit') }}</th>
                <th>{{ __('Margin %') }}</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>{{ __('Estimated') }}</th>
                <td>{{ $job->currency?->symbol }}{{ number_format($job->estimated_revenue ?? 0, 2) }}</td>
                <td>{{ $job->currency?->symbol }}{{ number_format($job->estimated_cost ?? 0, 2) }}</td>
                <td>{{ $job->currency?->symbol }}{{ number_format($job->estimated_margin ?? 0, 2) }}</td>
                <td>{{ $estimatedMarginPercent !== null ? $estimatedMarginPercent.'%' : '-' }}</td>
            </tr>
            <tr>
                <th>{{ __('Actual') }}</th>
                <td>{{ $job->currency?->symbol }}{{ number_format($job->actual_revenue ?? 0, 2) }}</td>
                <td>{{ $job->currency?->symbol }}{{ number_format($job->actual_cost ?? 0, 2) }}</td>
                <td>{{ $job->currency?->symbol }}{{ number_format($job->actual_margin ?? 0, 2) }}</td>
                <td>{{ $actualMarginPercent !== null ? $actualMarginPercent.'%' : '-' }}</td>
            </tr>
            <tr>
                <th>{{ __('Variance') }}</th>
                <td>{{ $job->currency?->symbol }}{{ number_format(($job->actual_revenue ?? 0) - ($job->estimated_revenue ?? 0), 2) }}</td>
                <td>{{ $job->currency?->symbol }}{{ number_format(($job->actual_cost ?? 0) - ($job->estimated_cost ?? 0), 2) }}</td>
                <td>{{ $job->currency?->symbol }}{{ number_format(($job->actual_margin ?? 0) - ($job->estimated_margin ?? 0), 2) }}</td>
                <td>-</td>
            </tr>
            @if ((float) $job->consolidation_cost != 0)
                <tr class="info">
                    <th>{{ $job->consolidation_cost > 0 ? 'Consolidation Cost Share' : 'Shared to Consolidation Clients' }}</th>
                    <td colspan="3">{{ $job->currency?->symbol }}{{ number_format($job->consolidation_cost, 2) }}</td>
                    <td><small>{{ $job->consolidation_cost > 0 ? 'Share of the master container cost, included in Actual Cost' : 'Master cost carried by client jobs, deducted from Actual Cost' }}</small></td>
                </tr>
            @endif
            <tr class="warning">
                <th>{{ __('Accrued (Unverified) Cost') }}</th>
                <td colspan="3">{{ $job->currency?->symbol }}{{ number_format($accruedCost, 2) }}</td>
                <td><small>{{ __('Not yet in Actual Cost') }}</small></td>
            </tr>
        </tbody>
    </table>

    <form wire:submit.prevent="saveEstimates" class="row mb-20">
        <div class="col-md-3">
            <div class="form-group">
                <label>{{ __('Estimated Revenue') }}</label>
                <input type="number" step="any" class="form-control" wire:model="estimated_revenue">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>{{ __('Estimated Cost') }}</label>
                <input type="number" step="any" class="form-control" wire:model="estimated_cost">
            </div>
        </div>
        <div class="col-md-2">
            <label>&nbsp;</label>
            <button type="submit" class="btn btn-primary btn-block">{{ __('Save Estimates') }}</button>
        </div>
    </form>

    <h6 class="underline mt-20 mb-10"><strong>{{ __('Freight Costs (Supplier)') }}</strong></h6>
    <a href="#" wire:click.prevent="showAddCost" class="btn btn-xs btn-info mb-10" data-toggle="modal" data-target="#costModal{{ $job->id }}"><i class="fa fa-plus"></i> {{ __('Add Cost') }}</a>
    <a href="#" wire:click.prevent="generateBills" wire:confirm="Generate Bills for all verified/approved, not-yet-billed cost lines?" class="btn btn-xs btn-success mb-10"><i class="fa fa-file-invoice-dollar"></i> {{ __('Generate Bills from Approved Costs') }}</a>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>{{ __('Charge Type') }}</th><th>{{ __('Supplier') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Verification') }}</th><th>{{ __('Bill') }}</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($costRows as $cost)
                <tr wire:key="{{ 'f54020-72-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($cost->id ?? '') }}">
                    <td>{{ $cost->charge_type?->name }}</td>
                    <td>{{ $cost->vendor?->name }}</td>
                    <td>{{ $cost->currency?->symbol }}{{ number_format($cost->amount, 2) }}</td>
                    <td>
                        <span class="label label-wide" style="background-color: {{ $cost->statusColor() }}; color: #fff;">{{ $cost->statusLabel() }}</span>
                        @if (in_array($cost->verification_status, \App\Models\FreightCost::REASON_STATUSES) && $cost->dispute_reason)
                            <i class="fa fa-comment-o" title="{{ $cost->dispute_reason }}"></i>
                        @endif
                    </td>
                    <td>{{ $cost->bill?->bill_number ?? '-' }}</td>
                    <td style="white-space:nowrap">
                        @unless ($cost->statusLocked())
                            <div class="btn-group">
                                <button type="button" class="btn btn-xs btn-info dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="{{ __('Update verification status') }}">
                                    <i class="fa fa-exchange"></i> {{ __('Status') }} <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    @foreach ($verificationStatuses as $code => $label)
                                        @if ($code !== $cost->verification_status)
                                            <li>
                                                <a href="#" wire:click.prevent="transitionCost({{ $cost->id }}, '{{ $code }}')">
                                                    <span class="label" style="background-color: {{ \App\Models\FreightCost::VERIFICATION_COLORS[$code] }};">&nbsp;</span>
                                                    {{ __('Mark as') }} {{ $label }}@if (in_array($code, \App\Models\FreightCost::REASON_STATUSES)) &hellip;@endif
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endunless
                        <a href="#" wire:click.prevent="toggleExpandCost({{ $cost->id }})" class="btn btn-xs btn-default" title="{{ __('Details') }}"><i class="fa fa-eye"></i></a>
                        <a href="#" wire:click.prevent="editCost({{ $cost->id }})" class="btn btn-xs btn-default" title="{{ __('Edit') }}"><i class="fa fa-edit"></i></a>
                        @if ($cost->bill)
                            <span class="btn btn-xs btn-danger disabled" style="cursor: not-allowed;" title="{{ __('On bill') }} {{ $cost->bill->bill_number }}. {{ __('Remove it from the bill (or delete the bill) first.') }}"><i class="fa fa-lock"></i></span>
                        @else
                            <a href="#" wire:click.prevent="deleteCost({{ $cost->id }})" wire:confirm="Remove this cost line?" class="btn btn-xs btn-danger" title="{{ __('Delete') }}"><i class="fa fa-trash"></i></a>
                        @endif
                    </td>
                </tr>
                @if ($expanded_cost_id == $cost->id)
                    <tr>
                        <td colspan="6" style="background-color:#f9f9f9;">
                            @if (in_array($cost->verification_status, \App\Models\FreightCost::REASON_STATUSES))
                                <p><strong>{{ $cost->statusLabel() }} reason:</strong> {{ $cost->dispute_reason ?: '-' }}</p>
                            @endif
                            @if ($cost->verified_at)
                                <p class="mb-10"><small>{{ __('Verified') }} {{ $cost->verified_at->format('d M Y H:i') }}</small></p>
                            @endif
                            <h6 class="underline mt-10 mb-10"><strong>{{ __('Documents') }}</strong></h6>
                            @livewire('documents.index', ['id' => $cost->id, 'category' => 'freight_cost'], key('cost-docs-'.$cost->id))
                        </td>
                    </tr>
                @endif
            @empty
                <tr><td colspan="6" class="text-center">{{ __('No cost lines recorded for this job yet.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    @include('livewire.freight.partials.pagination', ['paginator' => $costRows])

    <h6 class="underline mt-20 mb-10"><strong>{{ __('Freight Charges (Customer)') }}</strong></h6>
    <a href="#" wire:click.prevent="showAddCharge" class="btn btn-xs btn-info mb-10" data-toggle="modal" data-target="#chargeModal{{ $job->id }}"><i class="fa fa-plus"></i> {{ __('Add Charge') }}</a>
    <a href="#" wire:click.prevent="generateInvoices" wire:confirm="Generate Invoices for all approved, not-yet-invoiced charge lines?" class="btn btn-xs btn-success mb-10"><i class="fa fa-file-invoice-dollar"></i> {{ __('Generate Invoices from Approved Charges') }}</a>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>{{ __('Charge Type') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Status') }}</th><th>{{ __('Invoice') }}</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($chargeRows as $charge)
                <tr wire:key="{{ 'f54020-122-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($charge->id ?? '') }}">
                    <td>{{ $charge->charge_type?->name }}</td>
                    <td>{{ $charge->customer?->name }}</td>
                    <td>{{ $charge->currency?->symbol }}{{ number_format($charge->amount, 2) }}</td>
                    <td><span class="label label-wide" style="background-color: {{ $charge->statusColor() }}; color: #fff;">{{ $charge->statusLabel() }}</span></td>
                    <td>{{ $charge->invoice?->invoice_number ?? '-' }}</td>
                    <td style="white-space:nowrap">
                        @unless ($charge->statusLocked())
                            <div class="btn-group">
                                <button type="button" class="btn btn-xs btn-info dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="{{ __('Update status') }}">
                                    <i class="fa fa-exchange"></i> {{ __('Status') }} <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    @foreach ($chargeStatuses as $code => $label)
                                        @if ($code !== $charge->status)
                                            <li>
                                                <a href="#" wire:click.prevent="transitionCharge({{ $charge->id }}, '{{ $code }}')">
                                                    <span class="label" style="background-color: {{ \App\Models\FreightCharge::STATUS_COLORS[$code] }};">&nbsp;</span> {{ __('Mark as') }} {{ $label }}
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endunless
                        <a href="#" wire:click.prevent="toggleExpandCharge({{ $charge->id }})" class="btn btn-xs btn-default" title="{{ __('Details') }}"><i class="fa fa-eye"></i></a>
                        <a href="#" wire:click.prevent="editCharge({{ $charge->id }})" class="btn btn-xs btn-default" title="{{ __('Edit') }}"><i class="fa fa-edit"></i></a>
                        @if ($charge->invoice)
                            <span class="btn btn-xs btn-danger disabled" style="cursor: not-allowed;" title="{{ __('On invoice') }} {{ $charge->invoice->invoice_number }}. {{ __('Remove it from the invoice (or delete the invoice) first.') }}"><i class="fa fa-lock"></i></span>
                        @else
                            <a href="#" wire:click.prevent="deleteCharge({{ $charge->id }})" wire:confirm="Remove this charge line?" class="btn btn-xs btn-danger" title="{{ __('Delete') }}"><i class="fa fa-trash"></i></a>
                        @endif
                    </td>
                </tr>
                @if ($expanded_charge_id == $charge->id)
                    <tr>
                        <td colspan="6" style="background-color:#f9f9f9;">
                            <h6 class="underline mt-10 mb-10"><strong>{{ __('Documents') }}</strong></h6>
                            @livewire('documents.index', ['id' => $charge->id, 'category' => 'freight_charge'], key('charge-docs-'.$charge->id))
                        </td>
                    </tr>
                @endif
            @empty
                <tr><td colspan="6" class="text-center">{{ __('No charge lines recorded for this job yet.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    @include('livewire.freight.partials.pagination', ['paginator' => $chargeRows])

    <!-- Add/Edit Cost Modal -->
    <div wire:ignore.self class="modal fade" id="costModal{{ $job->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form wire:submit.prevent="saveCost">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        <h4 class="modal-title">{{ $cost_id ? 'Edit' : 'Add' }} Freight Cost</h4>
                    </div>
                    <div class="modal-body">
                        @if ($cost_locked_by)
                            <div class="alert alert-warning"><i class="fa fa-lock"></i> {{ __('This cost is on bill') }} <strong>{{ $cost_locked_by }}</strong>. {{ __('Vendor, charge type, currency, quantity, rate, amount, exchange rate and tax are locked. Delete the bill to change them.') }}</div>
                        @endif
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Charge Type') }}</label>
                                    <select class="form-control" wire:model="cost_charge_type_id" @if($cost_locked_by) disabled @endif>
                                        <option value="">{{ __('Select') }}</option>
                                        @foreach ($chargeTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('freight.settings.charge-types') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }}</a></small>
                                    <a href="#" wire:click.prevent="refresh('charge_types')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Supplier') }}</label>
                                    <select class="form-control" wire:model="cost_vendor_id" @if($cost_locked_by) disabled @endif>
                                        <option value="">{{ __('Select') }}</option>
                                        @foreach ($vendors as $vendor)
                                            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('vendors.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vendor') }}</a></small>
                                    <a href="#" wire:click.prevent="refresh('vendors')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Supplier Invoice Ref') }}</label>
                                    <input type="text" class="form-control" wire:model="cost_supplier_invoice_reference">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Shipment') }}</label>
                                    <select class="form-control" wire:model="cost_shipment_id">
                                        <option value="">{{ __('None') }}</option>
                                        @foreach ($job->shipments as $shipment)
                                            <option value="{{ $shipment->id }}">{{ $shipment->shipment_number }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Date Received') }}</label>
                                    <input type="date" class="form-control" wire:model="cost_date_received">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Currency') }}</label>
                                    <select class="form-control" wire:model="cost_currency_id" @if($cost_locked_by) disabled @endif>
                                        <option value="">{{ __('Select') }}</option>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('currencies.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Currency') }}</a></small>
                                    <a href="#" wire:click.prevent="refresh('currencies')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Qty') }}</label>
                                    <input type="number" step="any" class="form-control" wire:model="cost_quantity" @if($cost_locked_by) disabled @endif>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Chargeable Days') }}</label>
                                    <input type="number" class="form-control" wire:model="cost_chargeable_days" @if($cost_locked_by) disabled @endif>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Rate') }}</label>
                                    <input type="number" step="any" class="form-control" wire:model="cost_rate" @if($cost_locked_by) disabled @endif>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Amount') }} <span class="required text-danger">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model="cost_amount" @if($cost_locked_by) disabled @endif @if(is_numeric($cost_rate)) readonly title="{{ __('Rate x Qty x Chargeable Days - clear the Rate to type an amount') }}" @endif>
                                    @if(is_numeric($cost_rate))<small class="text-muted">{{ __('Rate x Qty x Days') }}</small>@endif
                                    @error('cost_amount') <span class="text-danger error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Exch. Rate') }}</label>
                                    <input type="number" step="any" class="form-control" wire:model="cost_exchange_rate" @if($cost_locked_by) disabled @endif>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Tax') }}</label>
                                    <select class="form-control" wire:model="cost_tax_id" @if($cost_locked_by) disabled @endif>
                                        <option value="">{{ __('None') }}</option>
                                        @foreach ($taxes as $tax)
                                            <option value="{{ $tax->id }}">{{ $tax->name }}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }}</a></small>
                                    <a href="#" wire:click.prevent="refresh('taxes')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <p class="mb-10">
                            @if ($cost_rate_card_note)
                                <small style="color: {{ $cost_rate_card_id ? 'green' : '#c77a00' }}"><i class="fa fa-tag"></i> {{ $cost_rate_card_note }}</small>
                            @endif
                            @if ($cost_charge_type_id && !$cost_locked_by)
                                <a href="#" wire:click.prevent="applyCostRateCard" class="btn btn-xs btn-default" style="margin-left: 6px;"><i class="fa fa-tag"></i> {{ __('Apply rate card') }}</a>
                            @endif
                        </p>
                        <div class="checkbox">
                            <label><input type="checkbox" wire:model="cost_recoverable"> {{ __('Recoverable Disbursement') }}</label>
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" wire:model="cost_customer_billable"> {{ __('Customer Billable') }}</label>
                        </div>
                        @php $costLocked = $cost_id && optional($job->costs->firstWhere('id', $cost_id))->statusLocked(); @endphp
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Verification Status') }} <span class="required text-danger">*</span></label>
                                    @if ($costLocked)
                                        <input type="text" class="form-control" value="{{ $verificationStatuses[$cost_status] ?? $cost_status }} (on a bill - locked)" disabled>
                                    @else
                                        <select class="form-control" wire:model="cost_status">
                                            @foreach ($verificationStatuses as $code => $label)
                                                <option value="{{ $code }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <div style="margin-top:4px; font-size:12px; line-height:1.4; color:#31708f;"><i class="fa fa-info-circle"></i> {{ __('Verified or Approved costs can be billed.') }}</div>
                                    @endif
                                    @error('cost_status') <span class="text-danger error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            @if (!$costLocked && in_array($cost_status, \App\Models\FreightCost::REASON_STATUSES))
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>{{ $verificationStatuses[$cost_status] }} Reason <span class="required text-danger">*</span></label>
                                        <input type="text" class="form-control" wire:model.defer="dispute_reason" placeholder="Why is this cost {{ strtolower($verificationStatuses[$cost_status]) }}?">
                                        @error('dispute_reason') <span class="text-danger error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="form-group">
                            <label>{{ __('Notes') }}</label>
                            <textarea class="form-control" wire:model="cost_notes"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-gray" data-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{ __('Save Cost') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add/Edit Charge Modal -->
    <div wire:ignore.self class="modal fade" id="chargeModal{{ $job->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form wire:submit.prevent="saveCharge">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        <h4 class="modal-title">{{ $charge_id ? 'Edit' : 'Add' }} Freight Charge</h4>
                    </div>
                    <div class="modal-body">
                        @if ($charge_locked_by)
                            <div class="alert alert-warning"><i class="fa fa-lock"></i> {{ __('This charge is on invoice') }} <strong>{{ $charge_locked_by }}</strong>. {{ __('Customer, charge type, currency, quantity, rate, amount, exchange rate and tax are locked. Delete the invoice to change them.') }}</div>
                        @endif
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Charge Type') }}</label>
                                    <select class="form-control" wire:model="charge_charge_type_id" @if($charge_locked_by) disabled @endif>
                                        <option value="">{{ __('Select') }}</option>
                                        @foreach ($chargeTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('freight.settings.charge-types') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }}</a></small>
                                    <a href="#" wire:click.prevent="refresh('charge_types')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Customer') }}</label>
                                    <select class="form-control" wire:model="charge_customer_id" @if($charge_locked_by) disabled @endif>
                                        <option value="">{{ __('Select') }}</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('customers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Customer') }}</a></small>
                                    <a href="#" wire:click.prevent="refresh('customers')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Customer Invoice Ref') }}</label>
                                    <input type="text" class="form-control" wire:model="charge_customer_invoice_reference">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Shipment') }}</label>
                                    <select class="form-control" wire:model="charge_shipment_id">
                                        <option value="">{{ __('None') }}</option>
                                        @foreach ($job->shipments as $shipment)
                                            <option value="{{ $shipment->id }}">{{ $shipment->shipment_number }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Date Billed') }}</label>
                                    <input type="date" class="form-control" wire:model="charge_date_billed">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Currency') }}</label>
                                    <select class="form-control" wire:model="charge_currency_id" @if($charge_locked_by) disabled @endif>
                                        <option value="">{{ __('Select') }}</option>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('currencies.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Currency') }}</a></small>
                                    <a href="#" wire:click.prevent="refresh('currencies')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Qty') }}</label>
                                    <input type="number" step="any" class="form-control" wire:model="charge_quantity" @if($charge_locked_by) disabled @endif>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Chargeable Days') }}</label>
                                    <input type="number" class="form-control" wire:model="charge_chargeable_days" @if($charge_locked_by) disabled @endif>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Rate') }}</label>
                                    <input type="number" step="any" class="form-control" wire:model="charge_rate" @if($charge_locked_by) disabled @endif>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Amount') }} <span class="required text-danger">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model="charge_amount" @if($charge_locked_by) disabled @endif @if(is_numeric($charge_rate)) readonly title="{{ __('Rate x Qty x Chargeable Days - clear the Rate to type an amount') }}" @endif>
                                    @if(is_numeric($charge_rate))<small class="text-muted">{{ __('Rate x Qty x Days') }}</small>@endif
                                    @error('charge_amount') <span class="text-danger error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Exch. Rate') }}</label>
                                    <input type="number" step="any" class="form-control" wire:model="charge_exchange_rate" @if($charge_locked_by) disabled @endif>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>{{ __('Tax') }}</label>
                                    <select class="form-control" wire:model="charge_tax_id" @if($charge_locked_by) disabled @endif>
                                        <option value="">{{ __('None') }}</option>
                                        @foreach ($taxes as $tax)
                                            <option value="{{ $tax->id }}">{{ $tax->name }}</option>
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New') }}</a></small>
                                    <a href="#" wire:click.prevent="refresh('taxes')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <p class="mb-10">
                            @if ($charge_rate_card_note)
                                <small style="color: {{ $charge_rate_card_id ? 'green' : '#c77a00' }}"><i class="fa fa-tag"></i> {{ $charge_rate_card_note }}</small>
                            @endif
                            @if ($charge_charge_type_id && !$charge_locked_by)
                                <a href="#" wire:click.prevent="applyChargeRateCard" class="btn btn-xs btn-default" style="margin-left: 6px;"><i class="fa fa-tag"></i> {{ __('Apply rate card') }}</a>
                            @endif
                        </p>
                        @php $chargeLocked = $charge_id && optional($job->charges->firstWhere('id', $charge_id))->statusLocked(); @endphp
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Status') }} <span class="required text-danger">*</span></label>
                                    @if ($chargeLocked)
                                        <input type="text" class="form-control" value="{{ $chargeStatuses[$charge_status] ?? $charge_status }} (on an invoice - locked)" disabled>
                                    @else
                                        <select class="form-control" wire:model="charge_status">
                                            @foreach ($chargeStatuses as $code => $label)
                                                <option value="{{ $code }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <div style="margin-top:4px; font-size:12px; line-height:1.4; color:#31708f;"><i class="fa fa-info-circle"></i> {{ __('Approved charges can be invoiced.') }}</div>
                                    @endif
                                    @error('charge_status') <span class="text-danger error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>{{ __('Notes') }}</label>
                            <textarea class="form-control" wire:model="charge_notes"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-gray" data-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{ __('Save Charge') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        window.addEventListener('hide-costModal-{{ $job->id }}', event => { $('#costModal{{ $job->id }}').modal('hide'); })
        window.addEventListener('show-costModal-{{ $job->id }}', event => { $('#costModal{{ $job->id }}').modal('show'); })
        window.addEventListener('hide-chargeModal-{{ $job->id }}', event => { $('#chargeModal{{ $job->id }}').modal('hide'); })
        window.addEventListener('show-chargeModal-{{ $job->id }}', event => { $('#chargeModal{{ $job->id }}').modal('show'); })
    </script>
</div>
