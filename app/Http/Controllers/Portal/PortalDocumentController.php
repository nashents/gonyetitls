<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Receipt;
use App\Services\Invoices\InvoicePdf;
use App\Support\CustomerPortal;
use App\Support\CustomerPortalStatement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/**
 * Customer Portal PDF downloads. Every document is resolved through the
 * customer-scoped CustomerPortal queries, so another customer's id 404s.
 * Reuses the staff PDF templates so the customer gets the same document.
 */
class PortalDocumentController extends Controller
{
    public function invoicePdf($invoice)
    {
        $invoice = CustomerPortal::invoices()->findOrFail((int) $invoice);

        return app(InvoicePdf::class)->download($invoice);
    }

    public function quotationPdf($quotation)
    {
        $quotation = CustomerPortal::quotations()->findOrFail((int) $quotation);
        $isSalesOrder = $quotation->isSalesOrder();

        $pdf = Pdf::loadView('quotations.quotation', [
            'quotation' => $quotation,
            'quotation_items' => $quotation->quotation_items,
            'company' => $quotation->company,
            'document' => $isSalesOrder ? 'sales_order' : 'quotation',
        ]);

        $number = $isSalesOrder ? $quotation->sales_order_number : $quotation->quotation_number;

        return $pdf->download(preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) ($number ?: 'quotation-' . $quotation->id)) . '.pdf');
    }

    public function receiptPdf($payment)
    {
        $payment = CustomerPortal::payments()->findOrFail((int) $payment);
        $receipt = Receipt::withoutGlobalScopes()->where('payment_id', $payment->id)->whereNull('deleted_at')->latest('id')->firstOrFail();

        $invoice = $receipt->invoice;
        $pdf = Pdf::loadView('receipts.receipt', [
            'receipt' => $receipt,
            'company' => $receipt->company ?? $payment->company,
            'invoice' => $invoice,
            'invoice_items' => $invoice?->invoice_items,
        ]);

        return $pdf->download(preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) ($receipt->receipt_number ?: 'receipt-' . $receipt->id)) . '.pdf');
    }

    /**
     * A document sent for review: 'sent' = the version we sent, 'response' =
     * the marked-up copy the client attached to their answer. Streamed from
     * here (not a public link) so only the addressed client can open it.
     */
    public function reviewFile($movement, string $which)
    {
        $movement = CustomerPortal::documentReviews()->findOrFail((int) $movement);
        $movement->setRelation('document', \App\Models\Document::withoutGlobalScope('company')->find($movement->document_id));

        $file = $which === 'sent'
            ? app(\App\Services\Documents\DocumentCustodyService::class)->sentFile($movement)
            : $movement->receipt_file;

        abort_unless($file && basename($file) === $file, 404);
        $path = public_path('myfiles/' . \App\Services\Documents\DocumentCustodyService::DIR . '/' . $file);
        abort_unless(is_file($path), 404);

        if ($which === 'sent' && !$movement->customer_viewed_at) {
            $movement->forceFill(['customer_viewed_at' => now()])->save();
        }

        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $name = trim(preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) ($movement->document->title ?? 'document')), '-') . '.' . $ext;

        // ?view=1 opens PDFs / images in the browser; everything else downloads.
        if (request()->boolean('view') && in_array($ext, ['pdf', 'png', 'jpg', 'jpeg', 'gif', 'webp'], true)) {
            return response()->file($path, ['Content-Disposition' => 'inline; filename="' . $name . '"']);
        }

        return response()->download($path, $name);
    }

    public function statementPdf(Request $request)
    {
        $data = $request->validate([
            'currency' => 'required|integer',
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
        ]);

        $customer = CustomerPortal::customer();
        abort_unless(CustomerPortal::currencies($customer)->contains('id', (int) $data['currency']), 404);

        $statement = CustomerPortalStatement::build($customer, (int) $data['currency'], $data['from'], $data['to']);

        $pdf = Pdf::loadView('portal.statement-pdf', [
            'statement' => $statement,
            'customer' => $customer,
            'company' => $customer->company,
        ])->setPaper('a4');

        return $pdf->download('Statement-' . ($statement['currency']?->name ?? '') . '-' . $data['from'] . '-to-' . $data['to'] . '.pdf');
    }
}
