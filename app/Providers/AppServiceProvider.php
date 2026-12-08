<?php

namespace App\Providers;

use App\Models\Bill;
use App\Models\BillExpense;
use App\Models\Booking;
use App\Models\CreditNote;
use App\Models\DebitNote;
use App\Models\DispatchItem;
use App\Models\Fuel;
use App\Models\GoodsReceived;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Purchase;
use App\Models\Ticket;
use App\Models\TopUp;
use App\Models\Trip;
use App\Observers\BillExpenseObserver;
use App\Observers\BillObserver;
use App\Observers\BookingObserver;
use App\Observers\CreditNoteObserver;
use App\Observers\DebitNoteObserver;
use App\Observers\DispatchItemObserver;
use App\Observers\FuelObserver;
use App\Observers\GoodsReceivedObserver;
use App\Observers\InvoiceObserver;
use App\Observers\PaymentObserver;
use App\Observers\PurchaseObserver;
use App\Observers\TicketObserver;
use App\Observers\TopUpObserver;
use App\Observers\TripObserver;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Livewire\Component as LivewireComponent;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Load PDF images from disk instead of over HTTP (see LocalAssetPdf).
        $this->app->bind('dompdf.wrapper', function ($app) {
            return new \App\Support\Pdf\LocalAssetPdf($app['dompdf'], $app['config'], $app['files'], $app['view']);
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Fuel/top-up on a station with no linked vendor (RequiresVendorLinkedStation):
        // also toast it, since approval screens have no station field for the error.
        \Livewire\Livewire::listen('failed-validation', function ($validator, $component) {
            // Trait constants can't be read via the trait name; go through a using class.
            $key = \App\Models\Fuel::STATION_VENDOR_ERROR_KEY;
            if ($component && $validator->errors()->has($key)) {
                $component->dispatchBrowserEvent('alert', [
                    'type' => 'error',
                    'message' => $validator->errors()->first($key),
                ]);
            }
        });

        // Editing a record must never re-stamp its author as the editor.
        \Illuminate\Support\Facades\Event::listen(
            'eloquent.updating: *',
            [\App\Support\PreserveRecordCreator::class, 'handle']
        );

        // Anything saved in the reporting currency gets exchange rate 1 -
        // a rate left over from a foreign currency picked earlier on the
        // form is never stored (TPI00007's 31,920 FX loss).
        \Illuminate\Support\Facades\Event::listen(
            'eloquent.saving: *',
            [\App\Support\BaseCurrencyRate::class, 'handle']
        );

        Builder::macro('search', function($field, $string){
            return $string ? $this->where($field, 'like', '%'.$string.'%') : $this;
        });

        // Livewire\Component (v2) doesn't ship an authorize() helper the way
        // Illuminate\Routing\Controller does. Several Livewire components in
        // this app call $this->authorize(...) expecting policy-based
        // authorization — without this macro that call throws
        // BadMethodCallException before the policy check ever runs.
        LivewireComponent::macro('authorize', function ($ability, $arguments = []) {
            return Gate::authorize($ability, $arguments);
        });

        Blade::directive('convert', function ($amount) {
            return "<?php echo '$' . number_format($amount, 2); ?>";
        });

        Bill::observe(BillObserver::class);
        BillExpense::observe(BillExpenseObserver::class);
        Invoice::observe(InvoiceObserver::class);
        Payment::observe(PaymentObserver::class);
        \App\Models\InvoicePayment::observe(\App\Observers\InvoicePaymentObserver::class);
        \App\Models\BillPayment::observe(\App\Observers\BillPaymentObserver::class);
        CreditNote::observe(CreditNoteObserver::class);
        DebitNote::observe(DebitNoteObserver::class);
        Fuel::observe(FuelObserver::class);
        Purchase::observe(PurchaseObserver::class);
        GoodsReceived::observe(GoodsReceivedObserver::class);
        Booking::observe(BookingObserver::class);
        Ticket::observe(TicketObserver::class);
        TopUp::observe(TopUpObserver::class);
        DispatchItem::observe(DispatchItemObserver::class);
        Trip::observe(TripObserver::class);
        \App\Models\ShipmentLeg::observe(\App\Observers\ShipmentLegObserver::class);
        \App\Models\Document::observe(\App\Observers\DocumentObserver::class);
    }
}
