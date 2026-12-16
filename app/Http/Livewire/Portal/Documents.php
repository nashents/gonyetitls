<?php

namespace App\Http\Livewire\Portal;

use App\Models\DocumentMovement;
use App\Support\CustomerPortal;
use Livewire\Component;
use Livewire\WithPagination;

/** Customer Portal > Documents sent to the client for comments and review. */
class Documents extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $status = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
    ];

    public function updating($name)
    {
        if (in_array($name, ['search', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = CustomerPortal::documentReviews()
            ->with(['document' => fn ($q) => $q->withoutGlobalScope('company'), 'fromUser:id,name,surname']);

        match ($this->status) {
            'awaiting' => $query->where('status', DocumentMovement::PENDING),
            'approved' => $query->where('review_decision', DocumentMovement::APPROVED),
            'changes' => $query->where('review_decision', DocumentMovement::CHANGES_REQUESTED),
            default => null,
        };

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->whereHas('document', fn ($q) => $q->withoutGlobalScope('company')
                ->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('filename', 'like', $term)));
        }

        // Awaiting your review first, then newest.
        $reviews = $query
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('handed_over_at')->orderByDesc('id')
            ->paginate(15);

        return view('livewire.portal.documents', [
            'reviews' => $reviews,
            'awaiting' => CustomerPortal::pendingDocumentReviews(),
        ]);
    }
}
