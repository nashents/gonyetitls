<?php

namespace App\Support;

use App\Models\Company;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\FreightJob;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/**
 * Customer Portal helpers (customer guard). One portal serves both freight
 * forwarding customers (freight job tracking) and transport & logistics
 * customers (trip tracking); sections() decides which of the two a
 * customer sees. Never expose rates, costs or margins through here.
 */
class CustomerPortal
{
    public const DEFAULT_COLOR = '#1f3fbf'; // Gonyeti blue
    public const ACCENT_COLOR = '#f47b20';  // Gonyeti orange

    /** Freight job statuses a customer never sees (internal only). */
    public const HIDDEN_JOB_STATUSES = ['draft'];

    private static array $sections = [];

    public static function customer(): ?Customer
    {
        return Auth::guard('customer')->user();
    }

    public static function company(): ?Company
    {
        return self::customer()?->company;
    }

    public static function color(): string
    {
        $color = trim((string) self::company()?->color);

        return preg_match('/^#[0-9a-fA-F]{3,8}$/', $color) ? $color : self::DEFAULT_COLOR;
    }

    /** Freight jobs this customer may see. */
    public static function jobs(?Customer $customer = null): Builder
    {
        $customer ??= self::customer();

        return FreightJob::withoutGlobalScopes()
            ->where('customer_id', $customer?->id ?? 0)
            ->whereNotIn('status', self::HIDDEN_JOB_STATUSES)
            ->whereNull('deleted_at');
    }

    /** Trips this customer may see (rejected trips never existed for them). */
    public static function trips(?Customer $customer = null): Builder
    {
        $customer ??= self::customer();

        return Trip::withoutGlobalScopes()
            ->where('customer_id', $customer?->id ?? 0)
            ->where(fn ($q) => $q->whereNull('authorization')->orWhere('authorization', '!=', 'rejected'))
            ->whereNull('deleted_at');
    }

    /** Invoices this customer may see: approved only (pending/rejected are internal). */
    public static function invoices(?Customer $customer = null): Builder
    {
        $customer ??= self::customer();

        return Invoice::withoutGlobalScopes()
            ->where('customer_id', $customer?->id ?? 0)
            ->where('authorization', 'approved')
            ->whereNull('deleted_at');
    }

    /** Unpaid / part-paid approved invoices. */
    public static function openInvoices(?Customer $customer = null): Builder
    {
        return self::invoices($customer)->whereIn('status', ['Unpaid', 'Partial'])->where('balance', '>', 0);
    }

    public static function quotations(?Customer $customer = null): Builder
    {
        $customer ??= self::customer();

        return Quotation::withoutGlobalScopes()
            ->where('customer_id', $customer?->id ?? 0)
            ->whereNull('deleted_at');
    }

    public static function payments(?Customer $customer = null): Builder
    {
        $customer ??= self::customer();

        return Payment::withoutGlobalScopes()
            ->where('customer_id', $customer?->id ?? 0)
            ->whereNull('deleted_at');
    }

    /**
     * Documents sent to this customer for comments and review (document
     * hand-overs addressed to them). Withdrawn ones are deleted rows, so they
     * simply disappear.
     */
    public static function documentReviews(?Customer $customer = null): Builder
    {
        $customer ??= self::customer();

        if (! \Illuminate\Support\Facades\Schema::hasColumn('document_movements', 'to_customer_id')) {
            return \App\Models\DocumentMovement::query()->whereRaw('1 = 0');
        }

        return \App\Models\DocumentMovement::query()
            ->where('to_customer_id', $customer?->id ?? 0)
            ->whereHas('document', fn ($q) => $q->withoutGlobalScope('company'));
    }

    public static function pendingDocumentReviews(?Customer $customer = null): int
    {
        return self::documentReviews($customer)->where('status', \App\Models\DocumentMovement::PENDING)->count();
    }

    public static function isOverdue($invoice): bool
    {
        return in_array($invoice->status, ['Unpaid', 'Partial'], true)
            && (float) $invoice->balance > 0
            && $invoice->expiry
            && \Carbon\Carbon::parse($invoice->expiry)->lt(now()->startOfDay());
    }

    /** Currencies the customer has invoices, payments or quotations in. */
    public static function currencies(?Customer $customer = null)
    {
        $ids = self::invoices($customer)->distinct()->pluck('currency_id')
            ->merge(self::payments($customer)->distinct()->pluck('currency_id'))
            ->filter()->unique()->values();

        return Currency::whereIn('id', $ids)->orderBy('name')->get();
    }

    public static function money($amount, $currency = null): string
    {
        $code = $currency?->name ?: $currency?->symbol ?: '';

        return trim($code . ' ' . number_format((float) $amount, 2));
    }

    /**
     * Which tabs to show: jobs/trips by records held or the provider's line
     * of business; quotations and billing (invoices, payments, statement)
     * only when the customer has such records.
     */
    public static function sections(): array
    {
        $customer = self::customer();
        $key = $customer?->id ?? 0;
        if (isset(self::$sections[$key])) {
            return self::$sections[$key];
        }

        $company = $customer?->company;
        $jobs = $customer && (self::jobs($customer)->exists()
            || ($company && $company->hasCompanyType('Freight Forwarding & Clearing')));
        $trips = $customer && (self::trips($customer)->exists()
            || ($company && ! $company->isFreightForwarderOnly()));

        if (! $jobs && ! $trips) {
            $jobs = $trips = true;
        }

        $quotations = $customer && self::quotations($customer)->exists();
        $billing = $customer && (self::invoices($customer)->exists() || self::payments($customer)->exists());
        $documents = $customer && self::documentReviews($customer)->exists();

        return self::$sections[$key] = [
            'jobs' => $jobs,
            'trips' => $trips,
            'quotations' => $quotations,
            'billing' => $billing,
            'documents' => $documents,
        ];
    }

    /** Destination label: "City, Country" (destinations have no name column). */
    public static function place($destination): ?string
    {
        if (! $destination) {
            return null;
        }
        $label = collect([$destination->city, $destination->country?->name])->filter()->implode(', ');

        return $label !== '' ? $label : null;
    }

    /* ---------------- Trip status presentation ---------------- */

    public const TRIP_STEPS = ['Scheduled', 'Loading Point', 'Loaded', 'InTransit', 'Offloading Point', 'Offloaded'];

    public static function tripLabel(?string $status): string
    {
        return match ($status) {
            'InTransit' => 'In Transit',
            'OnHold' => 'On Hold',
            null, '' => 'Scheduled',
            default => $status,
        };
    }

    /** css modifier: done | active | hold | pending */
    public static function tripTone(?string $status): string
    {
        return match ($status) {
            'Offloaded' => 'done',
            'OnHold' => 'hold',
            'Scheduled', null, '' => 'pending',
            default => 'active',
        };
    }

    public static function tripStep(?string $status): int
    {
        $i = array_search($status ?: 'Scheduled', self::TRIP_STEPS, true);

        return $i === false ? -1 : $i;
    }

    public static function tripIsActive(?string $status): bool
    {
        return ! in_array($status, ['Offloaded', 'Scheduled', null, ''], true);
    }

    /* ---------------- Freight job status presentation ---------------- */

    public const JOB_STEPS = [
        'confirmed' => 'Confirmed',
        'in_progress' => 'In Progress',
        'customs_clearance' => 'Customs Clearance',
        'transport_arranged' => 'Transport Arranged',
        'delivered' => 'Delivered',
    ];

    public static function jobLabel(?string $status): string
    {
        return ucwords(str_replace('_', ' ', (string) $status));
    }

    public static function jobTone(?string $status): string
    {
        return match ($status) {
            'delivered', 'invoiced', 'closed' => 'done',
            'cancelled' => 'cancelled',
            'port_storage' => 'hold',
            'confirmed' => 'pending',
            default => 'active',
        };
    }

    public static function jobStep(?string $status): int
    {
        $status = match ($status) {
            'port_storage' => 'customs_clearance',
            'invoiced', 'closed' => 'delivered',
            default => $status,
        };
        $i = array_search($status, array_keys(self::JOB_STEPS), true);

        return $i === false ? -1 : $i;
    }

    public static function jobIsActive(?string $status): bool
    {
        return ! in_array($status, ['delivered', 'invoiced', 'closed', 'cancelled'], true);
    }

    public static function modeIcon(?string $mode): string
    {
        return match (strtolower((string) $mode)) {
            'sea', 'ocean' => 'fa-ship',
            'air' => 'fa-plane',
            'rail' => 'fa-train',
            default => 'fa-truck',
        };
    }
}
