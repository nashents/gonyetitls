<?php

namespace App\Http\Livewire\Concerns;

/**
 * "Reversal" filter for GRV and dispatch lists: reversed / partly reversed
 * (some lines or items only) / not reversed / reversal cancelled (dispatches).
 * Pair with @include('partials.reversal-filter') and call applyReversalStatus().
 */
trait FiltersReversal
{
    public $reversal_status = '';

    public function updatedReversalStatus(): void
    {
        if (method_exists($this, 'resetPage')) {
            $this->resetPage();
        }
    }

    public function reversalStatusOptions(): array
    {
        $options = [
            'reversed' => 'Reversed',
            'partly' => 'Partly reversed',
            'not_reversed' => 'Not reversed',
        ];
        if ($this->reversalPartRelation() === 'dispatch_items') {
            $options['cancelled'] = 'Reversal cancelled';
        }

        return $options;
    }

    /** dispatch_items (line reversals) for dispatches, item_reversals for GRVs. */
    protected function reversalPartRelation(): string
    {
        return 'dispatch_items';
    }

    protected function applyReversalStatus($query)
    {
        return static::filterByReversal($query, $this->reversal_status, $this->reversalPartRelation());
    }

    public static function filterByReversal($query, $status, string $partRelation)
    {
        $table = $query->getModel()->getTable();
        $part = fn ($q) => $partRelation === 'dispatch_items' ? $q->whereNotNull('reversed_at') : $q;

        switch ($status) {
            case 'reversed':
                return $query->whereNotNull("{$table}.reversed_at");
            case 'partly':
                return $query->whereNull("{$table}.reversed_at")->whereHas($partRelation, $part);
            case 'not_reversed':
                return $query->whereNull("{$table}.reversed_at")->whereDoesntHave($partRelation, $part);
            case 'cancelled':
                return $query->whereNotNull("{$table}.reversal_cancelled_at");
            default:
                return $query;
        }
    }
}
