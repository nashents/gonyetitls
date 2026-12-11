<div>
    @php
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
        $lineLabel = function ($line) {
            $stock = $line->stock_number;
            $serial = optional($line->tyre)->serial_number;
            return trim(($stock ? $stock . ' ' : '') . optional($line->product)->name . ($serial ? " (SN# {$serial})" : ''));
        };
    @endphp
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="dispatchLineReversalModal" tabindex="-1" role="dialog" aria-labelledby="dispatchLineReversalLabel">
        <div class="modal-dialog" role="document" style="width: 95%; max-width: 1000px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="dispatchLineReversalLabel">
                        <i class="fas fa-undo"></i>
                        {{ $mode === 'cancel' ? 'Cancel reversal of dispatch' : 'Reverse dispatch lines' }}
                        {{ $dispatch ? $dispatch->dispatch_number : '' }}
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                    </h4>
                </div>
                <div class="modal-body">
                    @if (!$dispatch)
                        <p class="text-muted">{{ __('Loading...') }}</p>
                    @elseif ($mode === 'cancel')
                        @php $lines = $dispatch->dispatch_items->whereNull('reversed_at')->where('status', 'returned'); @endphp
                        @if (!$dispatch->isReversed())
                            <p class="text-muted">{{ __('This dispatch is not reversed.') }}</p>
                        @else
                            <p>
                                {{ __('Reversed on') }} {{ optional($dispatch->reversed_at)->format('Y-m-d H:i') }}
                                @if ($dispatch->reversal_comments) <br><small class="text-muted">{{ __('Reason:') }} {{ $dispatch->reversal_comments }}</small>@endif
                            </p>
                            <p>Cancelling puts things back as they were before the reversal: these lines are issued again (stock out of stores,
                                job card rows, tyre fitments), the dispatch goes back to Approved and a new dispatch bill is posted.</p>
                            <div style="overflow-x:auto;">
                                <table class="table table-bordered table-sm">
                                    <thead><tr><th>{{ __('Item') }}</th><th class="text-right">{{ __('Qty') }}</th><th class="text-right">{{ __('Amount') }}</th></tr></thead>
                                    <tbody>
                                        @foreach ($lines as $line)
                                            <tr wire:key="cancel-line-{{ $line->id }}">
                                                <td>{{ $lineLabel($line) }}</td>
                                                <td class="text-right">{{ $fmt($line->qty) }}</td>
                                                <td class="text-right">{{ number_format((float) $line->amount, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if ($problems)
                                <div class="alert alert-danger">
                                    <strong>The reversal can't be cancelled yet:</strong>
                                    <ul style="margin-bottom:0">@foreach ($problems as $p)<li>{{ $p }}</li>@endforeach</ul>
                                </div>
                            @endif
                            <div class="form-group">
                                <label>{{ __('Why is the reversal being cancelled?') }}<span class="required" style="color: red">*</span></label>
                                <textarea class="form-control" wire:model.defer="comments" rows="2" placeholder="e.g. Reversed the wrong dispatch"></textarea>
                                @error('comments') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        @endif
                    @else
                        @php
                            $active = $dispatch->dispatch_items->filter(fn ($l) => !$l->reversed_at && $l->status !== 'returned');
                            $reversed = $dispatch->dispatch_items->whereNotNull('reversed_at');
                        @endphp
                        <p>Tick the lines to take back. Only those lines' stock returns to stores; the dispatch stays approved and its bill is reposted for the lines left.
                            Ticking every line reverses the whole dispatch.</p>
                        <div style="overflow-x:auto;">
                            <table class="table table-bordered table-sm">
                                <thead><tr><th style="width:30px"></th><th>{{ __('Item') }}</th><th class="text-right">{{ __('Qty') }}</th><th class="text-right">{{ __('Amount') }}</th></tr></thead>
                                <tbody>
                                    @forelse ($active as $line)
                                        <tr wire:key="active-line-{{ $line->id }}">
                                            <td><input type="checkbox" wire:model.defer="selected_lines" value="{{ $line->id }}"></td>
                                            <td>{{ $lineLabel($line) }}</td>
                                            <td class="text-right">{{ $fmt($line->qty) }}</td>
                                            <td class="text-right">{{ number_format((float) $line->amount, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-muted">{{ __('No issued lines left.') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @error('selected_lines') <span class="text-danger error">{{ $message }}</span>@enderror
                        <div class="form-group">
                            <label>{{ __('Why are these lines being reversed?') }}<span class="required" style="color: red">*</span></label>
                            <textarea class="form-control" wire:model.defer="comments" rows="2" placeholder="e.g. Wrong items received on GRV, going back to the supplier"></textarea>
                            @error('comments') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>

                        @if ($reversed->isNotEmpty())
                            <hr>
                            <h5><strong>{{ __('Lines already reversed') }}</strong></h5>
                            <div style="overflow-x:auto;">
                                <table class="table table-bordered table-sm">
                                    <thead><tr><th style="width:30px"></th><th>{{ __('Item') }}</th><th class="text-right">{{ __('Qty') }}</th><th>{{ __('Reversed') }}</th></tr></thead>
                                    <tbody>
                                        @foreach ($reversed as $line)
                                            <tr wire:key="reversed-line-{{ $line->id }}">
                                                <td><input type="checkbox" wire:model.defer="reissue_lines" value="{{ $line->id }}"></td>
                                                <td>{{ $lineLabel($line) }}</td>
                                                <td class="text-right">{{ $fmt($line->qty) }}</td>
                                                <td style="white-space: normal;">
                                                    <small>{{ optional($line->reversed_at)->format('Y-m-d') }}
                                                        @if ($line->reversed_by) by {{ $line->reversed_by->name }} {{ $line->reversed_by->surname }} @endif
                                                        @if ($line->reversal_comments)<br><em class="text-muted">{{ $line->reversal_comments }}</em>@endif
                                                    </small>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @error('reissue_lines') <span class="text-danger error">{{ $message }}</span>@enderror
                            <button type="button" class="btn btn-default btn-sm" wire:click="reissueLines" wire:loading.attr="disabled"
                                    wire:confirm="Issue the ticked lines again? Their stock leaves stores and the bill is reposted.">
                                <i class="fa fa-redo"></i> {{ __('Cancel reversal of ticked lines') }}
                            </button>
                        @endif
                    @endif
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        @if ($dispatch && $mode === 'cancel' && $dispatch->isReversed())
                            <button type="button" class="btn bg-success btn-wide btn-rounded" wire:click="cancelReversal" wire:loading.attr="disabled" @if ($problems) disabled @endif>
                                <i class="fa fa-redo"></i>{{ __('Cancel reversal') }}
                            </button>
                        @elseif ($dispatch && $mode === 'lines')
                            <button type="button" class="btn bg-danger btn-wide btn-rounded" wire:click="reverseLines" wire:loading.attr="disabled">
                                <i class="fa fa-undo"></i>{{ __('Reverse ticked lines') }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
