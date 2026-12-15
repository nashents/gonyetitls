<div>
    {{-- Bulk Invoice Payments: one receiving account, many invoices (BulkInvoicePaymentService) --}}
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="bulkInvoicePaymentsModal" tabindex="-1" role="dialog" aria-labelledby="bulkInvoicePaymentsLabel" data-backdrop-color="blue">
        <div class="modal-dialog modal-lg" role="document" style="width:90%; max-width:1200px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="bulkInvoicePaymentsLabel"><i class="fa fa-money"></i> {{ __('Bulk Invoice Payments') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="pay()">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __('Date Of Payment') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" class="form-control" wire:model.defer="date" required>
                                    @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>{{ __('Method Of Payment') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.defer="mode_of_payment" required>
                                        <option value="">{{ __('Select Method Of Payment') }}</option>
                                        <option value="Cash">{{ __('Cash') }}</option>
                                        <option value="Bank Payment">{{ __('Bank Payment') }}</option>
                                        <option value="Credit Card">{{ __('Credit Card') }}</option>
                                        <option value="Paypal">{{ __('Paypal') }}</option>
                                        <option value="Other">{{ __('Other') }}</option>
                                    </select>
                                    @error('mode_of_payment') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Receiving Account') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model="account_id" required>
                                        <option value="">{{ __('Select Receiving Account') }}</option>
                                        @foreach ($accounts as $acc)
                                            <option value="{{ $acc->id }}">{{ $acc->picker_label }} ({{ $acc->currency?->symbol }}{{ number_format((float) $acc->balance, 2) }})</option>
                                        @endforeach
                                    </select>
                                    @include('partials.account-sitting-balance', ['accounts' => $accounts, 'selected' => $account_id])
                                @error('account_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                @if ($needsRate)
                                    <div class="form-group">
                                        <label>{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.defer="exchange_rate" placeholder="{{ __('Rate') }}">
                                        @error('exchange_rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if ($account)
                            @php $sym = $account->currency?->symbol; @endphp
                            <div class="row" style="margin-bottom:10px">
                                <div class="col-md-4">
                                    <div style="padding:8px 12px; background:#f5f7fa; border-radius:4px">
                                        <small class="text-muted">{{ __('Account balance') }}</small><br>
                                        <strong style="font-size:16px">{{ $sym }}{{ number_format($accountBalance, 2) }}</strong>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div style="padding:8px 12px; background:#f5f7fa; border-radius:4px">
                                        <small class="text-muted">{{ __('Receiving (') }}{{ count($planned) }} invoice{{ count($planned) == 1 ? '' : 's' }})</small><br>
                                        <strong style="font-size:16px">{{ $sym }}{{ number_format($total, 2) }}</strong>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div style="padding:8px 12px; background:#eaf7ee; border-radius:4px">
                                        <small class="text-muted">{{ __('Balance after receipt') }}</small><br>
                                        <strong style="font-size:16px; color:#1e8449">{{ $sym }}{{ number_format($accountBalance + $total, 2) }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <select class="form-control" wire:model="customer_id">
                                        <option value="">{{ __('All customers') }}</option>
                                        @foreach ($customers as $cu)
                                            <option value="{{ $cu->id }}">{{ $cu->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" wire:model.debounce.400ms="search" placeholder="{{ __('Search invoice # or customer...') }}">
                                </div>
                                <div class="col-md-4 text-right">
                                    <button type="button" class="btn btn-default btn-xs" wire:click="selectAllShown"><i class="fa fa-check-square-o"></i> {{ __('Tick all shown') }}</button>
                                    <button type="button" class="btn btn-default btn-xs" wire:click="clearSelection"><i class="fa fa-square-o"></i> {{ __('Clear') }}</button>
                                </div>
                            </div>

                            <div style="max-height:380px; overflow-y:auto; margin-top:10px">
                                <table class="table table-sm table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th style="width:30px"></th>
                                            <th>{{ __('Invoice #') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th>{{ __('Customer') }}</th>
                                            <th class="text-right">{{ __('Total') }}</th>
                                            <th class="text-right">{{ __('Balance') }}</th>
                                            <th style="width:170px">{{ __('Amount received') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($invoices as $invoice)
                                            @php $ticked = !empty($selected[$invoice->id]); @endphp
                                            <tr wire:key="bulk-invoice-{{ $invoice->id }}" @if ($ticked) style="background:#eef6ff" @endif>
                                                <td><input type="checkbox" wire:model="selected.{{ $invoice->id }}"></td>
                                                <td><a href="{{ route('invoices.show', $invoice->id) }}" target="_blank">{{ $invoice->invoice_number }}</a></td>
                                                <td style="white-space:nowrap">{{ $invoice->date }}</td>
                                                <td>{{ $invoice->customer?->name }}</td>
                                                <td class="text-right">{{ $sym }}{{ number_format((float) $invoice->total, 2) }}</td>
                                                <td class="text-right">{{ $sym }}{{ number_format((float) $invoice->balance, 2) }}</td>
                                                <td>
                                                    <input type="number" step="0.01" min="0" class="form-control input-sm" wire:model.lazy="amounts.{{ $invoice->id }}" placeholder="{{ __('Tick to fill') }}">
                                                    @if (isset($lineErrors[$invoice->id]))
                                                        <small style="color:red">{{ $lineErrors[$invoice->id] }}</small>
                                                    @endif
                                                    @error('amounts.' . $invoice->id) <small style="color:red">{{ $message }}</small> @enderror
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="7" class="text-muted text-center">{{ __('No approved unpaid invoices in') }} {{ $account->currency?->name }}{{ $customer_id ? ' for this customer' : '' }}.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                @if ($invoicesCapped)
                                    <small class="text-muted">{{ __('Showing the oldest') }} {{ \App\Http\Livewire\Invoices\BulkPayments::MAX_INVOICES_LISTED }} invoices - filter by customer or search to find others.</small>
                                @endif
                            </div>
                            <small class="text-muted">{{ __('Only approved invoices with a balance, in') }} {{ $account->currency?->name }} (the account's currency), are listed. Ticking fills in the balance; change it for a part payment. Each invoice is recorded as its own payment with its own receipt.</small>

                            <div class="row" style="margin-top:12px">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Reference Code') }}</label>
                                        <input type="text" class="form-control" wire:model.defer="reference_code" placeholder="{{ __('Bank reference / approval code') }}">
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>{{ __('Notes') }}</label>
                                        <input type="text" class="form-control" wire:model.defer="notes" placeholder="{{ __('Saved on every payment in this batch') }}">
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="text-muted">{{ __('Pick the receiving account to see the invoices you can record payments against.') }}</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded"
                                    wire:loading.attr="disabled" wire:target="pay"
                                    @if (!$account || !count($planned) || count($lineErrors)) disabled @endif>
                                <i class="fa fa-money"></i>{{ __('Record') }} {{ count($planned) }} Payment{{ count($planned) == 1 ? '' : 's' }}
                                @if ($account && count($planned)) ({{ $account->currency?->symbol }}{{ number_format($total, 2) }}) @endif
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('custom-scripts')
        <script type="text/javascript">
            window.addEventListener('hide-bulkInvoicePaymentsModal', () => $('#bulkInvoicePaymentsModal').modal('hide'));
        </script>
    @endpush
</div>
