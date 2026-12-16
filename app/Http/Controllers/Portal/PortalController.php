<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\CustomerPortal;

/**
 * Customer Portal pages (customer guard). Records are always resolved through
 * CustomerPortal::jobs()/trips(), which are scoped to the signed-in customer,
 * so another customer's id simply 404s. No route-model binding: the staff
 * company scope must not decide what a customer can see.
 */
class PortalController extends Controller
{
    public function dashboard()
    {
        return view('portal.dashboard');
    }

    public function jobs()
    {
        abort_unless(CustomerPortal::sections()['jobs'], 404);

        return view('portal.jobs.index');
    }

    public function jobShow($job)
    {
        $job = CustomerPortal::jobs()->findOrFail((int) $job);

        return view('portal.jobs.show', ['jobId' => $job->id, 'jobNumber' => $job->job_number]);
    }

    public function trips()
    {
        abort_unless(CustomerPortal::sections()['trips'], 404);

        return view('portal.trips.index');
    }

    public function quotations()
    {
        abort_unless(CustomerPortal::sections()['quotations'], 404);

        return view('portal.account', ['component' => 'portal.quotations', 'title' => 'Quotations']);
    }

    public function invoices()
    {
        return view('portal.account', ['component' => 'portal.invoices', 'title' => 'Invoices']);
    }

    public function payments()
    {
        return view('portal.account', ['component' => 'portal.payments', 'title' => 'Payments']);
    }

    public function statement()
    {
        return view('portal.account', ['component' => 'portal.statement', 'title' => 'Account Statement']);
    }

    public function documents()
    {
        return view('portal.account', ['component' => 'portal.documents', 'title' => 'Documents for Review']);
    }

    public function documentShow($movement)
    {
        $movement = CustomerPortal::documentReviews()->findOrFail((int) $movement);

        return view('portal.account', [
            'component' => 'portal.document-review',
            'title' => 'Document Review',
            'params' => ['movementId' => $movement->id],
        ]);
    }

    public function tripShow($trip)
    {
        $trip = CustomerPortal::trips()->findOrFail((int) $trip);

        return view('portal.trips.show', ['tripId' => $trip->id, 'tripNumber' => $trip->trip_number]);
    }
}
