<?php

namespace App\Http\Livewire\Portal;

use App\Support\CustomerPortal;
use App\Support\CustomerPortalStatement;
use Livewire\Component;

/** Customer Portal > Account Statement: pick currency + period, view and download. */
class Statement extends Component
{
    public $currency = '';
    public $from = '';
    public $to = '';

    protected $queryString = [
        'currency' => ['except' => ''],
        'from' => ['except' => ''],
        'to' => ['except' => ''],
    ];

    public function mount()
    {
        $currencies = CustomerPortal::currencies();
        if ($this->currency === '' || ! $currencies->contains('id', (int) $this->currency)) {
            // Default to the currency with the most invoices.
            $top = CustomerPortal::invoices()->selectRaw('currency_id, COUNT(*) c')->groupBy('currency_id')->orderByDesc('c')->value('currency_id');
            $this->currency = (string) ($top ?? $currencies->first()?->id ?? '');
        }
        $this->from = $this->validDate($this->from) ?? now()->startOfYear()->format('Y-m-d');
        $this->to = $this->validDate($this->to) ?? now()->format('Y-m-d');
    }

    public function preset($range)
    {
        [$this->from, $this->to] = match ($range) {
            'month' => [now()->startOfMonth(), now()],
            'last_month' => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
            '3months' => [now()->subMonthsNoOverflow(3)->startOfDay(), now()],
            'year' => [now()->startOfYear(), now()],
            'last_year' => [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()],
            default => [now()->startOfYear(), now()],
        };
        $this->from = $this->from->format('Y-m-d');
        $this->to = $this->to->format('Y-m-d');
    }

    private function validDate($value): ?string
    {
        return is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) && strtotime($value) ? $value : null;
    }

    public function render()
    {
        $customer = CustomerPortal::customer();
        $currencies = CustomerPortal::currencies($customer);
        $statement = null;
        $error = null;

        $from = $this->validDate($this->from);
        $to = $this->validDate($this->to);

        if (! $currencies->contains('id', (int) $this->currency)) {
            $error = $currencies->isEmpty() ? __('There is no account activity to show yet.') : __('Choose a currency.');
        } elseif (! $from || ! $to) {
            $error = __('Choose a valid period.');
        } elseif ($from > $to) {
            $error = __('The start date must be before the end date.');
        } else {
            $statement = CustomerPortalStatement::build($customer, (int) $this->currency, $from, $to);
        }

        return view('livewire.portal.statement', [
            'currencies' => $currencies,
            'statement' => $statement,
            'error' => $error,
            'customer' => $customer,
        ]);
    }
}
