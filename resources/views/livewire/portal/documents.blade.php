<div>
    @include('portal.partials.account-styles')

    <div class="page-title">
        <div>
            <h3>{{ __('Documents for Review') }}</h3>
            <p>{{ __('Documents we have sent you for comments and review. Open one to approve it or tell us what needs to change.') }}</p>
        </div>
    </div>

    @if ($awaiting)
        <div class="p-card" style="border-top-color: var(--hold);">
            <div class="p-card-body" style="display:flex;align-items:center;gap:12px;">
                <i class="fa-solid fa-file-pen" style="font-size:22px;color:var(--hold);"></i>
                <div>
                    <strong>{{ $awaiting }} {{ $awaiting === 1 ? __('document is waiting for your review') : __('documents are waiting for your review') }}</strong>
                </div>
                @if ($status !== 'awaiting')
                    <a href="#" wire:click.prevent="$set('status', 'awaiting')" class="icon-btn" style="margin-left:auto;">{{ __('Show them') }}</a>
                @endif
            </div>
        </div>
    @endif

    <div class="p-card">
        <div class="p-card-head">
            <div class="p-filters">
                <div class="search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="form-control" wire:model.debounce.400ms="search" placeholder="{{ __('Document title') }}">
                </div>
                <select class="form-control" wire:model="status" style="width:auto;">
                    <option value="">{{ __('All documents') }}</option>
                    <option value="awaiting">{{ __('Awaiting your review') }}</option>
                    <option value="approved">{{ __('Approved') }}</option>
                    <option value="changes">{{ __('Changes requested') }}</option>
                </select>
            </div>
            <span class="text-muted" style="font-size:12px;">{{ $reviews->total() }} {{ __('documents') }}</span>
        </div>

        @if ($reviews->count())
            <div class="table-responsive">
                <table class="p-table">
                    <thead>
                        <tr><th>{{ __('Document') }}</th><th>{{ __('Sent by') }}</th><th>{{ __('Sent on') }}</th><th>{{ __('Respond by') }}</th><th>{{ __('Status') }}</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($reviews as $review)
                            @php
                                [$tone, $label] = match (true) {
                                    $review->isPending() && $review->isOverdueForReview() => ['cancelled', __('Overdue')],
                                    $review->isPending() => ['hold', __('Awaiting your review')],
                                    $review->review_decision === \App\Models\DocumentMovement::APPROVED => ['done', __('Approved')],
                                    $review->review_decision === \App\Models\DocumentMovement::CHANGES_REQUESTED => ['active', __('Changes requested')],
                                    $review->status === 'received' => ['done', __('Completed')],
                                    default => ['pending', __('Closed')],
                                };
                            @endphp
                            <tr wire:key="dr-{{ $review->id }}">
                                <td>
                                    <span class="p-ref">{{ $review->document?->title ?: __('Document') }}</span>
                                    @if ($review->purpose)<span class="p-sub">{{ $review->purpose }}</span>@endif
                                </td>
                                <td>{{ $review->fromLabel() }}</td>
                                <td>{{ optional($review->handed_over_at)->format('d M Y') ?: '-' }}</td>
                                <td>{{ optional($review->respond_by)->format('d M Y') ?: '-' }}</td>
                                <td><span class="pill pill-{{ $tone }}">{{ $label }}</span></td>
                                <td class="text-right">
                                    <a href="{{ route('customer.documents.show', $review->id) }}" class="icon-btn">
                                        @if ($review->isPending())
                                            <i class="fa-solid fa-pen-to-square"></i> {{ __('Review') }}
                                        @else
                                            <i class="fa-solid fa-eye"></i> {{ __('View') }}
                                        @endif
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($reviews->hasPages())
                <div class="p-card-body" style="padding-top:6px;padding-bottom:6px;">{{ $reviews->links() }}</div>
            @endif
        @else
            <div class="empty">
                <i class="fa-solid fa-folder-open"></i>
                {{ ($search || $status) ? __('No documents match your filters.') : __('No documents have been sent to you for review yet.') }}
            </div>
        @endif
    </div>
</div>
