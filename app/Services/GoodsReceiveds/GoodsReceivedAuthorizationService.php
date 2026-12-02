<?php

namespace App\Services\GoodsReceiveds;

use App\Models\GoodsReceived;
use App\Services\Accounting\InventoryJournalService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GoodsReceivedAuthorizationService
{
    public function __construct(private InventoryJournalService $inventoryJournal)
    {
    }

    /**
     * Authorize (approve/reject) a pending GRV. Approving flips the suspended
     * inventory/tyre/asset rows it created to status=1 (the moment they actually
     * become available stock) and posts the receipt to the GL (debit Spares
     * Inventory, credit Accounts Payable; see InventoryJournalService).
     * Rejecting only touches the GRV header; the items stay suspended
     * (status=0) rather than being deleted, and nothing is posted.
     */
    public function authorize(GoodsReceived $goodsReceived, string $decision, ?string $comments, int $userId): GoodsReceived
    {
        return DB::transaction(function () use ($goodsReceived, $decision, $comments, $userId) {

            $goodsReceived = GoodsReceived::lockForUpdate()->find($goodsReceived->id);

            if (! $goodsReceived) {
                throw ValidationException::withMessages([
                    'goods_received' => 'This GRV could not be found.',
                ]);
            }

            if ($goodsReceived->authorization !== 'pending') {
                throw ValidationException::withMessages([
                    'goods_received' => 'Only pending GRVs can be authorized.',
                ]);
            }

            // An approved GRV can no longer take items, and a zero total raises no
            // bill, so approving an empty or zero-value GRV leaves a dead record
            // (stock released at no cost). Rejecting is still allowed.
            if ($decision === 'approved') {
                $this->assertApprovable($goodsReceived);
            }

            $goodsReceived->authorized_by_id = $userId;
            $goodsReceived->authorization = $decision;
            $goodsReceived->authorization_date = now();
            $goodsReceived->authorization_comments = $comments;
            $goodsReceived->save();

            if ($decision === 'approved') {
                foreach ($goodsReceived->inventories as $inventory) {
                    $inventory->status = 1;
                    $inventory->save();
                }
                foreach ($goodsReceived->tyres as $tyre) {
                    $tyre->status = 1;
                    $tyre->save();
                }
                foreach ($goodsReceived->assets as $asset) {
                    $asset->status = 1;
                    $asset->save();
                }

                $this->inventoryJournal->postReceipt($goodsReceived->fresh());
            }

            return $goodsReceived;
        });
    }

    /** Same line set and total as InventoryJournalService::postReceipt(). */
    private function assertApprovable(GoodsReceived $goodsReceived): void
    {
        $lines = collect()
            ->concat($goodsReceived->inventories)
            ->concat($goodsReceived->tyres)
            ->concat($goodsReceived->assets);

        if ($lines->isEmpty()) {
            throw ValidationException::withMessages([
                'goods_received' => "GRV {$goodsReceived->goods_received_number} has no items. Add items before authorizing, or reject it.",
            ]);
        }

        $total = $lines->sum(fn ($line) => is_numeric($line->subtotal ?? null) ? (float) $line->subtotal : 0);

        if ($total <= 0) {
            throw ValidationException::withMessages([
                'goods_received' => "GRV {$goodsReceived->goods_received_number} has a total value of 0. Enter the item costs before authorizing, or reject it.",
            ]);
        }
    }
}
