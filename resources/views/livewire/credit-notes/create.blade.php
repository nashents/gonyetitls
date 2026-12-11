<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('New Credit Note') }}</h5>
                            </div>
                        </div>
                        <div class="panel-body">
                            <form wire:submit.prevent="store()" >
                                <div class="modal-body">
                                  
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('CreditNote#') }}<span class="required" style="color: red">*</span></label>
                                                <input type="text" class="form-control" wire:model.debounce.300ms="credit_note_number" placeholder="{{ __('Enter Credit Note Number') }}" required >
                                                @error('credit_note_number') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                                <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter Credit Note Date') }}" required >
                                                @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="subheading">{{ __('Subheading') }}</label>
                                                <input type="text" class="form-control" wire:model.debounce.300ms="subheading" placeholder="{{ __('Enter Subheading') }}">
                                                @error('subheading') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                            </div>
                                    </div>
                                    
                                    


                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name">{{ __('Attach to Invoice?') }}</label>
                                                <div class="mb-10">
                                                    <input type="radio" wire:model="invoice_attached" value="Yes" class="line-style" id="invoice_attached_yes" />
                                                    <label for="invoice_attached_yes" class="radio-label">{{ __('Yes') }}</label>
                                                    <input type="radio" wire:model="invoice_attached" value="No" class="line-style" id="invoice_attached_no" />
                                                    <label for="invoice_attached_no" class="radio-label">{{ __('No') }}</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($invoice_attached === 'Yes')
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="country">{{ __('Invoice(s)') }}<span class="required" style="color: red">*</span></label>
                                                <input type="text" wire:model.debounce.300ms="search" placeholder="{{ __('Search with invoice number, customer, date...') }}" class="form-control">
                                                <select wire:model="selectedInvoice" class="form-control" size="4" required >
                                                   {{-- Greyed-out invoices are fully paid/credited (or covered by pending credit notes). --}}
                                                   <option value="" disabled>{{ __('Select Invoice') }}</option>
                                                    @foreach ($invoices as $invoiceOption)
                                                        @php $credit = $creditable[$invoiceOption->id] ?? null; $blocked = $credit && $credit['amount'] <= 0; @endphp
                                                        <option value="{{$invoiceOption->id}}" @if ($blocked) disabled style="color:#aaa" title="{{ $credit['pending'] ? 'Balance already covered by pending credit notes' : 'No outstanding balance to credit' }}" @endif>@if ($blocked)[{{ $credit['pending'] ? 'Pending credit' : 'Nothing to credit' }}] @endif{{$invoiceOption->invoice_number}} | {{$invoiceOption->customer ? $invoiceOption->customer->name : ""}} | {{ $invoiceOption->date }} | {{ $invoiceOption->currency ? $invoiceOption->currency->name : "" }} {{ $invoiceOption->currency ? $invoiceOption->currency->symbol : "" }}{{number_format($invoiceOption->total,2)}} </option>
                                                    @endforeach
                                               </select>
                                                @error('selectedInvoice') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                @if ($selectedBlockReason)
                                                    <div class="alert alert-warning py-1 px-2 mt-2 mb-0"><i class="fa fa-exclamation-triangle"></i> {{ $selectedBlockReason }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="vat">{{ __('Customer') }}<span class="required" style="color: red">*</span></label>
                                               <select class="form-control" wire:model="selectedCustomer" required>
                                                <option value="">{{ __('Select Customer') }}</option>
                                                @foreach ($customers as $customerOption)
                                                        <option value="{{ $customerOption->id }}">{{ $customerOption->name }} </option>
                                                @endforeach
                                               </select>
                                                @error('selectedCustomer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if ($invoice_attached === 'Yes' && $invoice)
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label>{{ __('Invoice Line Items') }} <small>(click "Add" to credit a specific item, or add a custom line below)</small></label>
                                            <table class="table table-sm table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('Description') }}</th>
                                                        <th class="text-right">{{ __('Invoice Amount') }}</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($invoiceItems as $invoiceItem)
                                                        <tr wire:key="{{ '7b0c80-104-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($invoiceItem->id ?? '') }}">
                                                            <td>{{ $invoiceItem->description ?: $invoiceItem->trip_details }}</td>
                                                            <td class="text-right">{{ $invoice->currency ? $invoice->currency->symbol : "" }}{{ number_format($invoiceItem->subtotal, 2) }}</td>
                                                            <td class="text-right">
                                                                <button type="button" class="btn btn-xs bg-primary" wire:click="addFromInvoiceItem({{ $invoiceItem->id }})"><i class="fa fa-plus"></i> {{ __('Add') }}</button>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr><td colspan="3">{{ __('No line items found on this invoice.') }}</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    @endif

                                    @if (($invoice_attached === 'Yes' && $invoice) || ($invoice_attached === 'No' && $selectedCustomer))
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label>{{ __('Credit Note Item(s)') }}<span class="required" style="color: red">*</span></label>
                                            <table class="table table-sm table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('Description') }}</th>
                                                        <th style="width:170px">{{ __('Tax Category') }}</th>
                                                        <th style="width:130px" class="text-right">{{ __('Amount') }}</th>
                                                        <th style="width:110px" class="text-right">{{ __('VAT') }}</th>
                                                        <th style="width:130px" class="text-right">{{ __('Total (Incl)') }}</th>
                                                        <th style="width:60px"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($rows as $index => $row)
                                                        <tr wire:key="credit-note-row-{{ $index }}">
                                                            <td>
                                                                <input type="text" class="form-control" wire:model.lazy="rows.{{ $index }}.description" placeholder="{{ __('Enter description') }}" required>
                                                                @error('rows.'.$index.'.description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                            </td>
                                                            <td>
                                                                <select class="form-control" wire:model="rows.{{ $index }}.tax_id" required>
                                                                    <option value="">{{ __('Select Tax') }}</option>
                                                                    @foreach ($tax_accounts as $tax)
                                                                        <option value="{{ $tax->id }}">{{ $tax->abbreviation }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('rows.'.$index.'.tax_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                            </td>
                                                            <td>
                                                                <input type="number" step="any" class="form-control" wire:model.lazy="rows.{{ $index }}.amount" placeholder="0.00" required>
                                                                @error('rows.'.$index.'.amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                            </td>
                                                            <td class="text-right">
                                                                {{ number_format($row['tax_amount'] ?? 0, 2) }}
                                                            </td>
                                                            <td class="text-right">
                                                                {{ number_format($row['subtotal_incl'] ?? 0, 2) }}
                                                            </td>
                                                            <td class="text-center">
                                                                <button type="button" class="btn btn-xs bg-danger" wire:click="removeRow({{ $index }})"><i class="fa fa-trash"></i></button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            @error('rows') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            <button type="button" class="btn btn-sm bg-gray" wire:click="addRow"><i class="fa fa-plus"></i> {{ __('Add Custom Line') }}</button>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="vat">{{ __('Currency') }}<span class="required" style="color: red">*</span></label>
                                               <select class="form-control" wire:model.debounce.300ms="currency_id" required @if ($invoice_attached === 'Yes') disabled @endif>
                                                <option value="">{{ __('Select Currency') }}</option>
                                                @foreach ($currencies as $currency)
                                                        <option value="{{ $currency->id }}">{{ $currency->name }} </option>
                                                @endforeach
                                               </select>
                                                @error('currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                            @if (!is_null($currency_id))
                                            @if (Auth::user()->employee->company)
                                                @if ($currency_id != Auth::user()->employee->company->currency_id)
                                                    <div class="form-group">
                                                        <label for="customer">{{ __('Exchange Rate') }}</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate" placeholder="The exchange rate @ trip date">
                                                        @error('exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                @endif
                                            @endif
                                        @endif
                                            </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="vat">{{ __('Tax Amount') }}</label>
                                                <input type="text" class="form-control" value="{{ number_format($tax_amount ?? 0, 2) }}" disabled>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ __('Subtotal') }}</label>
                                                <input type="text" class="form-control" value="{{ number_format($subtotal ?? 0, 2) }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ __('Total') }}</label>
                                                <input type="text" class="form-control" value="{{ number_format($total ?? 0, 2) }}" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">{{ __('Reason') }}</label>
                                               <textarea wire:model.debounce.300ms="credit_note_reason" class="form-control" cols="30" rows="4" placeholder="Enter reason for credit note"></textarea>
                                                @error('credit_note_reason') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="footer">{{ __('Footer') }}</label>
                                               <textarea class="form-control" wire:model.debounce.300ms="footer" cols="30" rows="3"></textarea>
                                                @error('footer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <div class="btn-group" role="group">
                                        <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                                        @php $saveBlocked = $invoice_attached === 'Yes' && $selectedBlockReason; @endphp
                                        <button type="submit" class="btn bg-success btn-wide btn-rounded {{ $saveBlocked ? 'opacity-50' : '' }}" wire:loading.attr="disabled" wire:target="store" wire:loading.class="opacity-50 cursor-not-allowed"
                                                @if ($saveBlocked) disabled style="cursor:not-allowed" title="{{ $selectedBlockReason }}" @endif><i class="fa fa-save"></i>{{ __('Save') }}</button>
                                    </div>
                                    <!-- /.btn-group -->
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /.col-md-6 -->


            </div>

        </div>
        <!-- /.container-fluid -->
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="invoice_productModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('New Product') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="storeProduct()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="comment">{{ __('Product') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="product_name" placeholder="{{ __('Enter Name') }}" required>
                        @error('product_name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>

</div>
