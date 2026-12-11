<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">

            {{-- KPI Summary (HR/Finance only) --}}
            @if($isHR || $isFinance)
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fa fa-money"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">{{ __('Total Advances Granted') }}</span>
                            <span class="info-box-number">{{ number_format($totalGranted, 2) }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-warning">
                        <span class="info-box-icon"><i class="fa fa-hourglass-half"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">{{ __('Outstanding Balance') }}</span>
                            <span class="info-box-number">{{ number_format($totalOutstanding, 2) }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-success">
                        <span class="info-box-icon"><i class="fa fa-check-circle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">{{ __('Recovered') }}</span>
                            <span class="info-box-number">{{ number_format(max(0, $totalGranted - $totalOutstanding), 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div>@include('includes.messages')</div>
                            <div class="panel-title">
                                <button wire:click="openCreateModal" class="btn btn-default">
                                    <i class="fa fa-plus-square-o"></i> {{ __('Request Advance') }}
                                </button>
                            </div>
                        </div>

                        <div class="panel-body p-20">
                            {{-- Filters --}}
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <input wire:model.debounce.300ms="search" type="text" class="form-control" placeholder="{{ __('Search employee...') }}">
                                </div>
                                <div class="col-md-3">
                                    <select wire:model="filterAuth" class="form-control">
                                        <option value="">{{ __('All Authorizations') }}</option>
                                        <option value="pending">{{ __('Pending') }}</option>
                                        <option value="approved">{{ __('Approved') }}</option>
                                        <option value="rejected">{{ __('Rejected') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select wire:model="filterStatus" class="form-control">
                                        <option value="">{{ __('All Statuses') }}</option>
                                        <option value="Unpaid">{{ __('Unpaid') }}</option>
                                        <option value="Partially Paid">{{ __('Partially Paid') }}</option>
                                        <option value="Paid">{{ __('Paid') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div style="overflow-x:auto;">
                                <table class="table table-striped table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Advance #') }}</th>
                                            <th>{{ __('Employee') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th>{{ __('Currency') }}</th>
                                            <th>{{ __('Amount') }}</th>
                                            <th>{{ __('Balance') }}</th>
                                            <th>{{ __('Monthly Recovery') }}</th>
                                            <th>{{ __('Reason') }}</th>
                                            <th>Auth</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($advances as $adv)
                                        @php
                                            $authColor = ['pending'=>'warning','approved'=>'success','rejected'=>'danger'][$adv->authorization] ?? 'secondary';
                                            $statusColor = ['Unpaid'=>'danger','Partially Paid'=>'warning','Paid'=>'success'][$adv->status] ?? 'secondary';
                                            $pct = $adv->amount > 0 ? round((($adv->amount - $adv->balance) / $adv->amount) * 100) : 0;
                                        @endphp
                                        <tr wire:key="{{ 'f82d19-93-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($adv->id ?? '') }}">
                                            <td><code>{{ $adv->advance_number }}</code></td>
                                            <td>{{ $adv->employee?->name }} {{ $adv->employee?->surname }}</td>
                                            <td>{{ \Carbon\Carbon::parse($adv->advance_date)->format('d M Y') }}</td>
                                            <td>{{ $adv->currency?->code }}</td>
                                            <td class="text-right">{{ number_format($adv->amount, 2) }}</td>
                                            <td class="text-right">
                                                <div>{{ number_format($adv->balance, 2) }}</div>
                                                <div class="progress" style="height:4px; margin-top:4px;">
                                                    <div class="progress-bar bg-success" style="width:{{ $pct }}%"></div>
                                                </div>
                                                <small class="text-muted">{{ $pct }}% recovered</small>
                                            </td>
                                            <td class="text-right">{{ number_format($adv->monthly_recovery_amount, 2) }}</td>
                                            <td>{{ Str::limit($adv->reason, 30) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $authColor }} text-white">{{ ucfirst($adv->authorization) }}</span>
                                                @if($adv->authorizedBy)
                                                <br><small class="text-muted">{{ $adv->authorizedBy?->name }}</small>
                                                @endif
                                            </td>
                                            <td><span class="badge bg-{{ $statusColor }} text-white">{{ $adv->status }}</span></td>
                                            <td>
                                                @if(($isHR || $isFinance) && $adv->authorization === 'pending')
                                                <button wire:click="openAuthModal({{ $adv->id }}, 'approve')" class="btn btn-xs btn-success" title="{{ __('Approve') }}">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                                <button wire:click="openAuthModal({{ $adv->id }}, 'reject')" class="btn btn-xs btn-danger" title="{{ __('Reject') }}">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="11" class="text-center py-4">
                                                <img src="{{ asset('images/nodata.png') }}" style="max-width:180px;" alt="">
                                                <p class="text-muted mt-2">{{ __('No salary advances found.') }}</p>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            {{ $advances->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Create Modal --}}
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="advanceModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fa fa-money"></i> {{ __('Request Salary Advance') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Employee') }} <span class="text-danger">*</span></label>
                                <select wire:model.defer="selectedEmployee" class="form-control @error('selectedEmployee') is-invalid @enderror">
                                    <option value="">{{ __('Select employee') }}</option>
                                    @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->name }} {{ $emp->surname }}</option>
                                    @endforeach
                                </select>
                                @error('selectedEmployee') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>{{ __('Currency') }} <span class="text-danger">*</span></label>
                                <select wire:model.defer="selectedCurrency" class="form-control">
                                    @foreach($currencies as $currency)
                                     <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>                                      
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>{{ __('Advance Date') }} <span class="text-danger">*</span></label>
                                <input wire:model.defer="advance_date" type="date" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __('Amount') }} <span class="text-danger">*</span></label>
                                <input wire:model.defer="amount" type="number" step="0.01" min="0" class="form-control @error('amount') is-invalid @enderror" placeholder="0.00">
                                @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __('Monthly Recovery') }} <small class="text-muted">(0 = full balance each run)</small></label>
                                <input wire:model.defer="monthly_recovery_amount" type="number" step="0.01" min="0" class="form-control" placeholder="0.00">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __('Repayment Start Date') }}</label>
                                <input wire:model.defer="repayment_start_date" type="date" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>{{ __('Reason') }} <span class="text-danger">*</span></label>
                        <input wire:model.defer="reason" type="text" class="form-control @error('reason') is-invalid @enderror" placeholder="{{ __('Brief reason for advance') }}">
                        @error('reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>{{ __('Additional Notes') }}</label>
                        <textarea wire:model.defer="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button class="btn btn-primary" wire:click="store" wire:loading.attr="disabled">
                        <span wire:loading wire:target="store"><i class="fa fa-spinner fa-spin"></i></span>
                        {{ __('Submit Request') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Approve/Reject Modal --}}
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="advanceAuthModal" tabindex="-1" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-{{ $authAction === 'approve' ? 'success' : 'danger' }}">
                    <h4 class="modal-title text-white">
                        <i class="fa fa-{{ $authAction === 'approve' ? 'check' : 'times' }}"></i>
                        {{ ucfirst($authAction) }} Advance
                    </h4>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>{{ __('Comments') }} <small class="text-muted">{{ __('(optional)') }}</small></label>
                        <textarea wire:model.defer="authComments" class="form-control" rows="3" placeholder="Add any notes for the employee..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button class="btn btn-{{ $authAction === 'approve' ? 'success' : 'danger' }}" wire:click="authorise" wire:loading.attr="disabled">
                        <span wire:loading wire:target="authorise"><i class="fa fa-spinner fa-spin"></i></span>
                        {{ __('Confirm') }} {{ ucfirst($authAction) }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
