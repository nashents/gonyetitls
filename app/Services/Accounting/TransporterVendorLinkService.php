<?php

namespace App\Services\Accounting;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\Transporter;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * A subcontracted transporter is paid as a vendor: transporters.vendor_id
 * names that vendor record. Once linked, every bill and outgoing payment that
 * carries the transporter also carries the vendor, so the same debt shows on
 * the transporter statement (keyed on transporter_id) and on the vendor
 * statement / aged payables (keyed on vendor_id).
 *
 * Only an empty vendor_id is filled: a bill raised by another supplier for
 * the transporter (e.g. a fuel station's bill, Bills > "Bill For:
 * Transporter") keeps its own vendor. Customer receipts never carry
 * transporter_id, and payments tied to an invoice or customer are skipped
 * anyway, so the receivable side is never touched.
 */
class TransporterVendorLinkService
{
    /** @var array<int, int|null> per-request cache of transporter => vendor */
    private static array $cache = [];

    public static function forget(?int $transporterId = null): void
    {
        if ($transporterId) {
            unset(self::$cache[$transporterId]);
        } else {
            self::$cache = [];
        }
    }

    public function vendorIdFor($transporterId): ?int
    {
        $transporterId = (int) $transporterId;
        if ($transporterId <= 0) {
            return null;
        }

        if (! array_key_exists($transporterId, self::$cache)) {
            $vendorId = Transporter::withoutGlobalScopes()->whereKey($transporterId)->value('vendor_id');
            self::$cache[$transporterId] = $vendorId ? (int) $vendorId : null;
        }

        return self::$cache[$transporterId];
    }

    /** Called from BillObserver::saving. */
    public function stampBill(Bill $bill): void
    {
        if ($bill->transporter_id && empty($bill->vendor_id) && ($vendorId = $this->vendorIdFor($bill->transporter_id))) {
            $bill->vendor_id = $vendorId;
        }
    }

    /** Called from PaymentObserver::saving: outgoing (payable side) payments only. */
    public function stampPayment(Payment $payment): void
    {
        if ($payment->transporter_id && empty($payment->vendor_id)
            && empty($payment->customer_id) && empty($payment->invoice_id)
            && ($vendorId = $this->vendorIdFor($payment->transporter_id))) {
            $payment->vendor_id = $vendorId;
        }
    }

    /**
     * Bring existing records in step after the link is set or changed:
     * bills, outgoing payments, their bill_payments, suppliers journals and
     * the vendor tag on their journal lines. Rows with no vendor are filled;
     * rows that carried the previously linked vendor move to the new one.
     * Unlinking ($vendorId null) leaves existing rows as they are.
     *
     * @return array{bills:int, payments:int, journals:int}
     */
    public function backfill(Transporter $transporter, ?int $previousVendorId = null): array
    {
        $vendorId = $transporter->vendor_id ? (int) $transporter->vendor_id : null;
        self::forget($transporter->id);

        if (! $vendorId) {
            return ['bills' => 0, 'payments' => 0, 'journals' => 0];
        }

        $matchVendor = function ($q) use ($previousVendorId) {
            $q->whereNull('vendor_id');
            if ($previousVendorId) {
                $q->orWhere('vendor_id', $previousVendorId);
            }
        };

        return DB::transaction(function () use ($transporter, $vendorId, $matchVendor) {
            $billIds = Bill::withoutGlobalScopes()->withTrashed()
                ->where('transporter_id', $transporter->id)
                ->where($matchVendor)
                ->pluck('id');

            $paymentIds = Payment::withoutGlobalScopes()->withTrashed()
                ->where('transporter_id', $transporter->id)
                ->whereNull('customer_id')
                ->whereNull('invoice_id')
                ->where($matchVendor)
                ->pluck('id');

            // Query builder: no observers fire (no re-posting), timestamps kept.
            if ($billIds->isNotEmpty()) {
                DB::table('bills')->whereIn('id', $billIds)->update(['vendor_id' => $vendorId]);
                DB::table('bill_payments')->whereIn('bill_id', $billIds)->update(['vendor_id' => $vendorId]);
            }
            if ($paymentIds->isNotEmpty()) {
                DB::table('payments')->whereIn('id', $paymentIds)->update(['vendor_id' => $vendorId]);
            }

            $journals = DB::table('supplier_journals')
                ->where('transporter_id', $transporter->id)
                ->where($matchVendor)
                ->pluck('id');
            if ($journals->isNotEmpty()) {
                DB::table('supplier_journals')->whereIn('id', $journals)->update(['vendor_id' => $vendorId]);
            }

            // Journal lines of those documents: tag the vendor so GL-by-vendor
            // views agree with the subledger.
            $entryIds = DB::table('journal_entries')
                ->where(function ($q) use ($billIds, $paymentIds, $journals) {
                    $q->whereIn('bill_id', $billIds->all() ?: [0])
                        ->orWhereIn('payment_id', $paymentIds->all() ?: [0])
                        ->orWhereIn('supplier_journal_id', $journals->all() ?: [0]);
                })
                ->pluck('id');
            if ($entryIds->isNotEmpty()) {
                DB::table('journal_entry_lines')
                    ->whereIn('journal_entry_id', $entryIds)
                    ->where($matchVendor)
                    ->update(['vendor_id' => $vendorId]);
            }

            return ['bills' => $billIds->count(), 'payments' => $paymentIds->count(), 'journals' => $journals->count()];
        });
    }

    /**
     * The vendor a transporter should be linked to: an existing vendor of
     * the same name, or (when $create) a new vendor built from the
     * transporter's details. Returns null when none matches and none was
     * created.
     */
    public function findOrCreateVendor(Transporter $transporter, bool $create = true): ?Vendor
    {
        $name = trim((string) $transporter->name);
        if ($name === '') {
            return null;
        }

        $vendor = Vendor::whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower($name)])->first();
        if ($vendor || ! $create) {
            return $vendor;
        }

        $vendor = new Vendor;
        $vendor->creator_id = Auth::id();
        $vendor->user_id = Auth::id();
        $vendor->company_id = $transporter->company_id ?? Auth::user()?->employee?->company_id;
        $vendor->vendor_number = Vendor::nextVendorNumber();
        $vendor->name = $name;
        $vendor->email = $transporter->email;
        $vendor->phonenumber = $transporter->phonenumber;
        $vendor->worknumber = $transporter->worknumber;
        $vendor->country = $transporter->country;
        $vendor->city = $transporter->city;
        $vendor->suburb = $transporter->suburb;
        $vendor->street_address = $transporter->street_address;
        $vendor->status = 1;
        $vendor->save();

        return $vendor;
    }
}
