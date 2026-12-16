<?php

namespace App\Http\Livewire\Portal;

use App\Models\Document;
use App\Models\DocumentMovement;
use App\Services\Documents\DocumentCustodyNotifier;
use App\Services\Documents\DocumentCustodyService;
use App\Support\CustomerPortal;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Customer Portal > one document sent for review. The client downloads it,
 * then approves it or requests changes (comments + optional marked-up copy).
 * The answer goes through DocumentCustodyService::customerRespond().
 */
class DocumentReview extends Component
{
    use WithFileUploads;

    public $movementId;

    public $decision = '';
    public $comments;
    public $file;
    public $rand;

    public function mount($movementId): void
    {
        $this->movementId = (int) $movementId;
        $movement = $this->movement();
        $this->rand = rand();

        if (!$movement->customer_viewed_at) {
            $movement->forceFill(['customer_viewed_at' => now()])->save();
        }
    }

    /** Always re-resolved through the customer-scoped query: another client's id 404s. */
    private function movement(): DocumentMovement
    {
        $movement = CustomerPortal::documentReviews()->with('fromUser:id,name,surname')->findOrFail((int) $this->movementId);
        $movement->setRelation('document', Document::withoutGlobalScope('company')->find($movement->document_id));

        return $movement;
    }

    public function respond(): void
    {
        $this->validate([
            'decision' => 'required|in:' . DocumentMovement::APPROVED . ',' . DocumentMovement::CHANGES_REQUESTED,
            'comments' => 'nullable|string|max:5000',
            'file' => 'nullable|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg',
        ], [
            'decision.required' => __('Choose to approve the document or to request changes.'),
        ], ['file' => 'marked-up copy']);

        try {
            $movement = app(DocumentCustodyService::class)->customerRespond(
                $this->movement(), CustomerPortal::customer(), $this->decision, $this->comments, $this->file
            );
        } catch (ValidationException $e) {
            $this->setErrorBag($e->validator->errors());
            return;
        }

        app(DocumentCustodyNotifier::class)->notify($movement, $movement->status === DocumentMovement::RECEIVED ? 'received' : 'rejected');

        $this->reset(['decision', 'comments', 'file']);
        $this->rand = rand();
        session()->flash('portal_review_done', $movement->review_decision === DocumentMovement::APPROVED
            ? __('Thank you. You have approved this document and we have been notified.')
            : __('Thank you. Your comments have been sent and we will get back to you with an updated version.'));
    }

    public function render()
    {
        $movement = $this->movement();

        return view('livewire.portal.document-review', [
            'movement' => $movement,
            'document' => $movement->document,
            'canRespond' => app(DocumentCustodyService::class)->canCustomerRespond(CustomerPortal::customer(), $movement),
            // Earlier rounds of review of the same document, for context.
            'history' => CustomerPortal::documentReviews()
                ->where('document_id', $movement->document_id)
                ->where('id', '!=', $movement->id)
                ->orderByDesc('id')->get(),
        ]);
    }
}
