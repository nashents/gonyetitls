<div>
    @include('portal.partials.account-styles')
    <style>
        .dr-meta { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px 22px; }
        .dr-meta .lbl { font-size: 12px; color: var(--muted); }
        .dr-meta .val { font-weight: 500; }
        .dr-msg { background: #f8fafc; border-left: 3px solid var(--brand); border-radius: 8px; padding: 12px 14px; margin-top: 16px; white-space: pre-line; }
        .dr-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 16px; }
        .dr-choice { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 12px; margin-bottom: 16px; }
        .dr-choice label { display: flex; gap: 12px; align-items: flex-start; border: 2px solid var(--line); border-radius: 12px; padding: 14px 16px; cursor: pointer; margin: 0; font-weight: 400; transition: .15s; }
        .dr-choice label:hover { border-color: var(--brand); }
        .dr-choice input { margin-top: 4px; }
        .dr-choice .t { font-weight: 600; display: block; }
        .dr-choice .d { font-size: 12px; color: var(--muted); }
        .dr-choice label.on-approve { border-color: var(--done); background: #f0fdf4; }
        .dr-choice label.on-changes { border-color: var(--hold); background: #fffbeb; }
        .dr-btn { background: var(--brand); color: #fff; border: 0; border-radius: 8px; padding: 9px 18px; font-weight: 500; }
        .dr-btn:disabled { opacity: .6; }
        .dr-ok { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; border-radius: 10px; padding: 12px 14px; margin-bottom: 18px; }
        .err { color: var(--cancelled); font-size: 12px; margin-top: 4px; }
    </style>

    <div class="page-title">
        <div>
            <h3>{{ $document?->title ?: __('Document') }}</h3>
            <p><a href="{{ route('customer.documents') }}"><i class="fa-solid fa-arrow-left"></i> {{ __('All documents for review') }}</a></p>
        </div>
        <div>
            @if ($movement->isPending())
                <span class="pill {{ $movement->isOverdueForReview() ? 'pill-cancelled' : 'pill-hold' }}">{{ $movement->isOverdueForReview() ? __('Overdue') : __('Awaiting your review') }}</span>
            @elseif ($movement->review_decision === \App\Models\DocumentMovement::APPROVED)
                <span class="pill pill-done">{{ __('Approved') }}</span>
            @elseif ($movement->review_decision === \App\Models\DocumentMovement::CHANGES_REQUESTED)
                <span class="pill pill-active">{{ __('Changes requested') }}</span>
            @else
                <span class="pill pill-pending">{{ __('Closed') }}</span>
            @endif
        </div>
    </div>

    @if (session()->has('portal_review_done'))
        <div class="dr-ok"><i class="fa-solid fa-circle-check"></i> {{ session('portal_review_done') }}</div>
    @endif

    <div class="p-card">
        <div class="p-card-head"><h5><i class="fa-solid fa-file-lines"></i> {{ __('Document') }}</h5></div>
        <div class="p-card-body">
            <div class="dr-meta">
                <div><div class="lbl">{{ __('Sent by') }}</div><div class="val">{{ $movement->fromLabel() }}</div></div>
                <div><div class="lbl">{{ __('Sent on') }}</div><div class="val">{{ optional($movement->handed_over_at)->format('d M Y H:i') ?: '-' }}</div></div>
                <div><div class="lbl">{{ __('Purpose') }}</div><div class="val">{{ $movement->purpose ?: '-' }}</div></div>
                <div><div class="lbl">{{ __('Please respond by') }}</div><div class="val {{ $movement->isOverdueForReview() ? 'overdue-text' : '' }}">{{ optional($movement->respond_by)->format('d M Y') ?: '-' }}</div></div>
            </div>
            @if ($movement->handover_notes)
                <div class="dr-msg">{{ $movement->handover_notes }}</div>
            @endif
            <div class="dr-actions">
                <a href="{{ route('customer.documents.file', [$movement->id, 'sent']) }}?view=1" target="_blank" class="icon-btn"><i class="fa-solid fa-eye"></i> {{ __('Open document') }}</a>
                <a href="{{ route('customer.documents.file', [$movement->id, 'sent']) }}" class="icon-btn"><i class="fa-solid fa-download"></i> {{ __('Download') }}</a>
            </div>
        </div>
    </div>

    @if ($canRespond)
        <div class="p-card">
            <div class="p-card-head"><h5><i class="fa-solid fa-pen-to-square"></i> {{ __('Your review') }}</h5></div>
            <div class="p-card-body">
                <div class="dr-choice">
                    <label class="{{ $decision === 'approved' ? 'on-approve' : '' }}">
                        <input type="radio" wire:model="decision" value="approved">
                        <span><span class="t"><i class="fa-solid fa-circle-check" style="color:var(--done)"></i> {{ __('Approve') }}</span>
                            <span class="d">{{ __('The document is correct and we can go ahead.') }}</span></span>
                    </label>
                    <label class="{{ $decision === 'changes_requested' ? 'on-changes' : '' }}">
                        <input type="radio" wire:model="decision" value="changes_requested">
                        <span><span class="t"><i class="fa-solid fa-rotate-left" style="color:var(--hold)"></i> {{ __('Request changes') }}</span>
                            <span class="d">{{ __('Something needs to be corrected. Tell us what, and we will send an updated version.') }}</span></span>
                    </label>
                </div>
                @error('decision') <div class="err" style="margin:-8px 0 12px;">{{ $message }}</div> @enderror

                <div class="form-group">
                    <label>{{ __('Comments') }} @if ($decision === 'changes_requested')<span style="color:var(--cancelled)">*</span>@endif</label>
                    <textarea class="form-control" rows="5" wire:model.defer="comments"
                              placeholder="{{ $decision === 'changes_requested' ? __('What needs to change? Refer to pages or sections where you can.') : __('Optional comments') }}"></textarea>
                    @error('comments') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>{{ __('Attach a marked-up or signed copy') }} <small class="text-muted">{{ __('(optional, PDF, Word, Excel or image, max 10 MB)') }}</small></label>
                    <input type="file" class="form-control" wire:model="file" id="drf{{ $rand }}" accept=".pdf,.doc,.docx,.xls,.xlsx,image/*">
                    <div wire:loading wire:target="file"><small>{{ __('Uploading...') }}</small></div>
                    @error('file') <div class="err">{{ $message }}</div> @enderror
                </div>

                <button type="button" class="dr-btn" wire:click="respond" wire:loading.attr="disabled" wire:target="respond,file"
                        @if (!$decision) disabled @endif>
                    <i class="fa-solid fa-paper-plane"></i>
                    {{ $decision === 'changes_requested' ? __('Send comments') : __('Submit review') }}
                </button>
            </div>
        </div>
    @elseif ($movement->review_decision || $movement->received_at)
        <div class="p-card">
            <div class="p-card-head"><h5><i class="fa-solid fa-comment-dots"></i> {{ __('Your response') }}</h5></div>
            <div class="p-card-body">
                <div class="dr-meta">
                    <div><div class="lbl">{{ __('Decision') }}</div><div class="val">{{ $movement->reviewLabel() ? __($movement->reviewLabel()) : __('Recorded on your behalf') }}</div></div>
                    <div><div class="lbl">{{ __('Responded on') }}</div><div class="val">{{ optional($movement->received_at)->format('d M Y H:i') ?: '-' }}</div></div>
                </div>
                @if ($movement->receipt_notes)
                    <div class="dr-msg">{{ $movement->receipt_notes }}</div>
                @endif
                @if ($movement->receipt_file)
                    <div class="dr-actions">
                        <a href="{{ route('customer.documents.file', [$movement->id, 'response']) }}" class="icon-btn"><i class="fa-solid fa-paperclip"></i> {{ __('Your attached copy') }}</a>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if ($history->count())
        <div class="p-card">
            <div class="p-card-head"><h5><i class="fa-solid fa-clock-rotate-left"></i> {{ __('Earlier reviews of this document') }}</h5></div>
            <div class="table-responsive">
                <table class="p-table">
                    <thead><tr><th>{{ __('Sent on') }}</th><th>{{ __('Your decision') }}</th><th>{{ __('Comments') }}</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($history as $h)
                            <tr>
                                <td>{{ optional($h->handed_over_at)->format('d M Y') ?: '-' }}</td>
                                <td>{{ $h->isPending() ? __('Awaiting your review') : ($h->reviewLabel() ? __($h->reviewLabel()) : '-') }}</td>
                                <td style="max-width:360px;">{{ \Illuminate\Support\Str::limit((string) $h->receipt_notes, 120) ?: '-' }}</td>
                                <td class="text-right"><a href="{{ route('customer.documents.show', $h->id) }}" class="icon-btn"><i class="fa-solid fa-eye"></i> {{ __('View') }}</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
