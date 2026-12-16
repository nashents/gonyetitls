<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One hand-over in a document's chain of custody. See DocumentCustodyService.
 */
class DocumentMovement extends Model
{
    public const PENDING = 'pending';
    public const RECEIVED = 'received';
    public const REJECTED = 'rejected';

    public const CONDITIONS = ['Good', 'Stamped / Endorsed', 'Damaged', 'Incomplete', 'Other'];

    /** Client review outcomes (hand-overs to a customer through the Customer Portal). */
    public const APPROVED = 'approved';
    public const CHANGES_REQUESTED = 'changes_requested';

    protected $guarded = [];

    protected $casts = [
        'handed_over_at' => 'datetime',
        'received_at' => 'datetime',
        'customer_viewed_at' => 'datetime',
        'respond_by' => 'date',
    ];

    public function toCustomer()
    {
        return $this->belongsTo(Customer::class, 'to_customer_id')->withoutGlobalScopes();
    }

    /** Sent to a client for review in the Customer Portal. */
    public function isClientReview(): bool
    {
        return (bool) $this->to_customer_id;
    }

    /** The client answered from the portal themselves (not captured by staff on their behalf). */
    public function respondedInPortal(): bool
    {
        return $this->isClientReview() && $this->review_decision && !$this->received_by;
    }

    public function reviewLabel(): ?string
    {
        return match ($this->review_decision) {
            self::APPROVED => 'Approved',
            self::CHANGES_REQUESTED => 'Changes requested',
            default => null,
        };
    }

    public function isOverdueForReview(): bool
    {
        return $this->isPending() && $this->respond_by && $this->respond_by->lt(now()->startOfDay());
    }

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fromLabel(): string
    {
        return $this->from_user_id && $this->fromUser
            ? trim($this->fromUser->name . ' ' . $this->fromUser->surname)
            : ($this->from_name ?: 'N/A');
    }

    public function toLabel(): string
    {
        if ($this->to_user_id && $this->toUser) {
            return trim($this->toUser->name . ' ' . $this->toUser->surname);
        }
        if ($this->to_customer_id && $this->toCustomer) {
            return $this->toCustomer->name;
        }

        return $this->to_name ?: 'N/A';
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }
}
