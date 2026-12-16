<?php

namespace App\Services\Inventory;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * GRVs vs Dispatches: what came in on approved GRVs against what went out on
 * dispatches, per product, for inventory products, tyres and assets.
 *
 * Received = items on approved GRVs dated in the period (a GRV reversed in full
 * becomes 'rejected' and drops out; items reversed in full count 0, part reversals
 * already reduced the item qty). Inventory qty x weight, tyres 1 each.
 * Dispatched = still-issued lines (DispatchItem::active) on approved, unreversed
 * dispatches dated in the period. Old 2025 lines kept the qty in weight.
 * Pending = lines on dispatches still awaiting authorization.
 * Values are in the base currency: exchange_amount, else the native total.
 *
 * Stock received outside a GRV (opening stock, imports) is not "received" here,
 * but its dispatches still count, so Net can be negative.
 */
class GrvVsDispatchReport
{
    /** key => [stock table, dispatch_items column, label, number column] */
    public const TYPES = [
        'inventory' => ['inventories', 'inventory_id', 'Inventory', 'inventory_number'],
        'tyre'      => ['tyres', 'tyre_id', 'Tyre', 'tyre_number'],
        'asset'     => ['assets', 'asset_id', 'Asset', 'asset_number'],
    ];

    public function __construct(
        protected ?string $from = null,
        protected ?string $to = null,
        protected string $type = 'all',
        protected $storeId = null,
        protected ?string $search = null,
        // One exact product (the picker on the page); applied on top of the search text.
        protected $productId = null,
    ) {
        if ($this->type !== 'all' && !isset(self::TYPES[$this->type])) {
            $this->type = 'all';
        }
    }

    protected function types(): array
    {
        return $this->type === 'all' ? self::TYPES : [$this->type => self::TYPES[$this->type]];
    }

    /** GRV item lines in the period. */
    public function receipts(): Collection
    {
        $rows = collect();
        $hasReversals = Schema::hasTable('goods_received_item_reversals');

        foreach ($this->types() as $key => [$table, , $label, $numberColumn]) {
            $qtyExpr = $key === 'tyre'
                ? '1'
                : ($key === 'inventory'
                    ? "COALESCE(i.qty, 1) * (CASE WHEN i.weight > 0 THEN i.weight ELSE 1 END)"
                    : 'COALESCE(i.qty, 1)');

            $query = DB::table("{$table} as i")
                ->join('goods_receiveds as g', 'g.id', '=', 'i.goods_received_id')
                ->leftJoin('products as p', 'p.id', '=', 'i.product_id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('stores as s', 's.id', '=', 'i.store_id')
                ->leftJoin('vendors as v', 'v.id', '=', 'g.vendor_id')
                ->whereNull('g.deleted_at')
                ->whereNull('i.deleted_at')
                ->where('g.authorization', 'approved')
                ->when($this->from, fn ($q) => $q->whereDate('g.date', '>=', $this->from))
                ->when($this->to, fn ($q) => $q->whereDate('g.date', '<=', $this->to))
                ->when(filled($this->storeId), fn ($q) => $q->where('i.store_id', $this->storeId))
                ->when(filled($this->search), fn ($q) => $this->searchProduct($q))
                ->when(filled($this->productId), fn ($q) => $q->where('p.id', $this->productId))
                ->selectRaw("i.id as item_id, i.product_id, g.id as doc_id, g.goods_received_number as doc_number, g.date,
                    i.{$numberColumn} as stock_number, p.name as product_name, b.name as brand_name, p.unit_of_measure as uom,
                    s.name as store_name, v.name as party,
                    {$qtyExpr} as qty,
                    COALESCE(NULLIF(i.exchange_amount, 0), i.total, 0) as value");

            if ($hasReversals) {
                $query->selectRaw('EXISTS(SELECT 1 FROM goods_received_item_reversals r WHERE r.item_id = i.id AND r.item_type = ? AND r.full = 1) as fully_reversed', [$table]);
            }

            foreach ($query->get() as $line) {
                $reversed = !empty($line->fully_reversed);
                $rows->push([
                    'kind' => 'grv',
                    'type' => $key,
                    'type_label' => $label,
                    'product_id' => $line->product_id,
                    'product' => $this->productName($line),
                    'uom' => $line->uom,
                    'date' => $line->date,
                    'doc_id' => $line->doc_id,
                    'doc_number' => $line->doc_number ?: '#'.$line->doc_id,
                    'stock_number' => $line->stock_number,
                    'store' => $line->store_name,
                    'party' => $line->party,
                    'qty' => $reversed ? 0.0 : (float) $line->qty,
                    'value' => $reversed ? 0.0 : (float) $line->value,
                    'status' => $reversed ? 'reversed' : 'approved',
                ]);
            }
        }

        return $rows;
    }

    /** Dispatch lines in the period: approved (live) and pending. */
    public function dispatches(): Collection
    {
        $rows = collect();

        foreach ($this->types() as $key => [$table, $column, $label, $numberColumn]) {
            $lines = DB::table('dispatch_items as di')
                ->join('dispatches as d', 'd.id', '=', 'di.dispatch_id')
                ->join("{$table} as i", 'i.id', '=', "di.{$column}")
                ->leftJoin('products as p', 'p.id', '=', DB::raw('COALESCE(di.product_id, i.product_id)'))
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('stores as s', 's.id', '=', DB::raw('COALESCE(d.store_id, i.store_id)'))
                ->leftJoin('horses as h', 'h.id', '=', 'd.horse_id')
                ->leftJoin('vehicles as ve', 've.id', '=', 'd.vehicle_id')
                ->leftJoin('trailers as t', 't.id', '=', 'd.trailer_id')
                ->leftJoin('employees as e', 'e.id', '=', 'd.employee_id')
                ->whereNull('d.deleted_at')
                ->whereNull('di.deleted_at')
                ->whereNull('d.reversed_at')
                ->whereNull('di.reversed_at')
                ->where(fn ($q) => $q->whereNull('di.status')->orWhere('di.status', '!=', 'returned'))
                ->where(fn ($q) => $q->whereNull('d.authorization')->orWhereIn('d.authorization', ['approved', 'pending']))
                ->when($this->from, fn ($q) => $q->whereDate('d.date', '>=', $this->from))
                ->when($this->to, fn ($q) => $q->whereDate('d.date', '<=', $this->to))
                ->when(filled($this->storeId), fn ($q) => $q->whereRaw('COALESCE(d.store_id, i.store_id) = ?', [$this->storeId]))
                ->when(filled($this->search), fn ($q) => $this->searchProduct($q))
                ->when(filled($this->productId), fn ($q) => $q->where('p.id', $this->productId))
                ->selectRaw("di.id as line_id, p.id as product_id, d.id as doc_id, d.dispatch_number as doc_number, d.date,
                    COALESCE(d.authorization, 'pending') as status, d.department,
                    i.{$numberColumn} as stock_number, p.name as product_name, b.name as brand_name, p.unit_of_measure as uom,
                    s.name as store_name, h.registration_number as horse, ve.registration_number as vehicle,
                    t.registration_number as trailer, e.name as emp_name, e.surname as emp_surname,
                    " . ($key === 'tyre' ? '1' : 'COALESCE(di.qty, di.weight, 0)') . " as qty,
                    COALESCE(NULLIF(di.exchange_amount, 0), di.amount, 0) as value")
                ->get();

            foreach ($lines as $line) {
                $issuedTo = collect([
                    $line->horse ? 'Horse '.$line->horse : null,
                    $line->vehicle ? 'Vehicle '.$line->vehicle : null,
                    $line->trailer ? 'Trailer '.$line->trailer : null,
                    trim(($line->emp_name ?? '').' '.($line->emp_surname ?? '')) ?: null,
                ])->filter()->implode(', ');

                $rows->push([
                    'kind' => 'dispatch',
                    'type' => $key,
                    'type_label' => $label,
                    'product_id' => $line->product_id,
                    'product' => $this->productName($line),
                    'uom' => $line->uom,
                    'date' => $line->date,
                    'doc_id' => $line->doc_id,
                    'doc_number' => $line->doc_number ?: '#'.$line->doc_id,
                    'stock_number' => $line->stock_number,
                    'store' => $line->store_name,
                    'party' => $issuedTo ?: ($line->department ? ucfirst($line->department) : null),
                    'qty' => (float) $line->qty,
                    'value' => (float) $line->value,
                    'status' => $line->status,
                ]);
            }
        }

        return $rows;
    }

    /** One row per type + product. */
    public function summary(): Collection
    {
        $receipts = $this->receipts();
        $dispatches = $this->dispatches();
        $stock = $this->currentStock();

        $keys = $receipts->concat($dispatches)
            ->map(fn ($r) => $r['type'].'|'.($r['product_id'] ?? 0))
            ->unique();

        return $keys->map(function ($k) use ($receipts, $dispatches, $stock) {
            [$type, $productId] = explode('|', $k);
            $match = fn ($r) => $r['type'] === $type && (string) ($r['product_id'] ?? 0) === $productId;

            $in = $receipts->filter($match)->where('status', 'approved');
            $allOut = $dispatches->filter($match);
            $out = $allOut->where('status', 'approved');
            $pending = $allOut->where('status', 'pending');
            $sample = $receipts->first($match) ?? $allOut->first();

            $received = $in->sum('qty');
            $dispatched = $out->sum('qty');

            return [
                'type' => $type,
                'type_label' => self::TYPES[$type][2],
                'product_id' => (int) $productId ?: null,
                'product' => $sample['product'],
                'uom' => $sample['uom'],
                'grv_count' => $in->pluck('doc_id')->unique()->count(),
                'received_qty' => $received,
                'received_value' => $in->sum('value'),
                'dispatch_count' => $out->pluck('doc_id')->unique()->count(),
                'dispatched_qty' => $dispatched,
                'dispatched_value' => $out->sum('value'),
                'pending_qty' => $pending->sum('qty'),
                'net_qty' => $received - $dispatched,
                'in_stock' => $stock[$k] ?? 0.0,
            ];
        })->sortBy([['type_label', 'asc'], ['product', 'asc']])->values();
    }

    /** GRV and dispatch lines together, by date. */
    public function detail(): Collection
    {
        return $this->receipts()->concat($this->dispatches())
            ->sortBy([['date', 'asc'], ['kind', 'desc'], ['doc_number', 'asc']])
            ->values();
    }

    /** Stock on hand now (not date bound), keyed "type|product_id". */
    protected function currentStock(): array
    {
        $out = [];
        foreach ($this->types() as $key => [$table]) {
            DB::table($table)
                ->whereNull('deleted_at')
                ->where('status', 1)
                ->where(fn ($q) => $q->whereNull('disposed')->orWhere('disposed', 0))
                ->where('balance', '>', 0)
                ->when(filled($this->storeId), fn ($q) => $q->where('store_id', $this->storeId))
                ->when(filled($this->productId), fn ($q) => $q->where('product_id', $this->productId))
                ->selectRaw('product_id, SUM('.($key === 'tyre' ? '1' : 'balance').') as qty')
                ->groupBy('product_id')
                ->get()
                ->each(function ($r) use (&$out, $key) {
                    $out[$key.'|'.($r->product_id ?? 0)] = (float) $r->qty;
                });
        }
        return $out;
    }

    protected function searchProduct($query)
    {
        $term = '%'.trim($this->search).'%';
        return $query->where(fn ($q) => $q->where('p.name', 'like', $term)
            ->orWhere('b.name', 'like', $term)
            ->orWhere('p.product_number', 'like', $term));
    }

    protected function productName($line): string
    {
        $name = trim($line->product_name ?? '');
        $brand = trim($line->brand_name ?? '');
        // Many product names already start with the brand ("Goodyear 205/65R22").
        if ($brand !== '' && stripos($name, $brand) !== 0) {
            $name = trim($brand.' '.$name);
        }
        return $name !== '' ? $name : 'Unknown product';
    }
}
