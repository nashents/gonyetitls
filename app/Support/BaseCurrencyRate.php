<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * A record in the company's own (reporting) currency always carries an
 * exchange rate of 1.
 *
 * Forms across the app fill the rate in when a foreign currency is picked
 * (ZAR, ZWG, ...) and only HIDE the rate field when the user switches back
 * to the reporting currency - the old rate stayed in the component and was
 * saved. On an invoice that booked Sales/AR at amount x the foreign rate and
 * the payment then cleared it as a huge "Realized FX loss" (TPI00007:
 * 2,100 USD at 16.2 -> 31,920 loss). Twenty-odd forms resolve rates their own
 * way, so this is enforced once, at save time, for every model.
 *
 * Runs on every Eloquent `saving` event. When the record's currency is its
 * company's reporting currency and its rate is not 1, the rate is set to 1
 * and every exchange_* amount column is brought back to the native figure
 * (it was native x old rate). The paid_currency_id / paid_exchange_rate pair
 * (cross-currency payments) gets the same treatment.
 *
 * Only on create, or when the currency or rate is itself being changed in
 * this save - an unrelated update (status, approval) of an old record must
 * not silently move its figures away from what is already in the ledger.
 * Old records are repaired by migration, which reposts the ledger too.
 */
class BaseCurrencyRate
{
    /** [currency column => [rate column, amount-column prefix]] */
    private const PAIRS = [
        'currency_id'      => ['exchange_rate', 'exchange_'],
        'paid_currency_id' => ['paid_exchange_rate', null],
    ];

    /**
     * Ledger lines carry what their posting service decided; exchange_rates
     * is the rate table itself.
     */
    private const SKIP_MODELS = [
        \App\Models\JournalEntryLine::class,
        \App\Models\ExchangeRate::class,
    ];

    /** company_id => reporting currency_id, per request */
    private static ?array $bases = null;

    public static function handle(string $event, array $payload): void
    {
        $model = $payload[0] ?? null;

        if (! $model instanceof Model || in_array(get_class($model), self::SKIP_MODELS, true)) {
            return;
        }

        self::requireForeignRate($model);

        foreach (self::PAIRS as $currencyColumn => [$rateColumn, $amountPrefix]) {
            if (! array_key_exists($rateColumn, $model->getAttributes())) {
                continue;
            }

            if ($model->exists && ! $model->isDirty([$currencyColumn, $rateColumn])) {
                continue;
            }

            $currencyId = $model->getAttribute($currencyColumn);
            $rate = $model->getAttribute($rateColumn);

            if (! $currencyId || ! is_numeric($rate) || abs((float) $rate - 1) < 0.000001) {
                continue;
            }

            $base = self::baseCurrencyFor($model);
            if (! $base || (int) $currencyId !== (int) $base) {
                continue;
            }

            $model->setAttribute($rateColumn, 1);

            if ($amountPrefix && (float) $rate > 0) {
                $attributes = $model->getAttributes();
                foreach ($attributes as $column => $value) {
                    if ($column === $rateColumn || ! str_starts_with($column, $amountPrefix) || ! is_numeric($value)) {
                        continue;
                    }

                    // At rate 1 the reporting figure IS the native one: copy
                    // it (exchange_amount <- amount, document headers <- total).
                    // Dividing is the fallback - a form may already have
                    // worked exchange_amount out at 1.
                    $native = substr($column, strlen($amountPrefix));
                    if (! array_key_exists($native, $attributes) && $column === 'exchange_amount') {
                        $native = 'total';
                    }

                    $model->setAttribute($column, array_key_exists($native, $attributes) && is_numeric($attributes[$native])
                        ? $attributes[$native]
                        : round((float) $value / (float) $rate, 2));
                }
            }
        }
    }

    /**
     * A record in a foreign currency must carry an exchange rate to the
     * reporting currency: reports and the dashboard convert every figure with
     * it. When the form left it empty, the active rate from Settings >
     * Exchange Rates is used (the same rate the forms pre-fill); with no such
     * rate the save is refused (App\Exceptions\MissingExchangeRate).
     *
     * Like the rate-1 rule: only on create or when the currency / rate is
     * itself changed, so old records still save on unrelated updates. Only the
     * document currency (currency_id + exchange_rate); a cross-currency
     * payment's paid_exchange_rate is relative to the document, not the base.
     */
    private static function requireForeignRate(Model $model): void
    {
        if (! self::hasColumn($model, 'exchange_rate') || ! self::hasColumn($model, 'currency_id')) {
            return;
        }

        if ($model->exists && ! $model->isDirty(['currency_id', 'exchange_rate'])) {
            return;
        }

        $currencyId = $model->getAttribute('currency_id');
        $rate = $model->getAttribute('exchange_rate');

        if (! $currencyId || (is_numeric($rate) && (float) $rate > 0)) {
            return;
        }

        $base = self::baseCurrencyFor($model);
        if (! $base || (int) $currencyId === (int) $base) {
            return;
        }

        // Where the rate comes from, in order: the rate the user typed on the
        // form doing this save (many forms save the header first and the rate
        // only afterwards), then the parent document's rate (a record raised
        // from an invoice/PO/bill in the same currency, e.g. at authorization),
        // and only then a current rate under Settings > Exchange Rates.
        $predefined = self::formRate($currencyId)
            ?? self::parentRate($model, $currencyId)
            ?? self::predefinedRate($currencyId);

        if (! is_numeric($predefined) || (float) $predefined <= 0) {
            $names = DB::table('currencies')->whereIn('id', [$currencyId, $base])->pluck('name', 'id');
            $foreign = $names[$currencyId] ?? 'this currency';
            $baseName = $names[$base] ?? 'the reporting currency';

            throw \App\Exceptions\MissingExchangeRate::make('exchange_rate',
                "Enter the exchange rate for {$foreign} ({$baseName} per 1 {$foreign}), or add a current {$foreign} rate under Exchange Rates.");
        }

        $model->setAttribute('exchange_rate', $predefined);

        // Fill the reporting-currency amounts the form left empty: native x rate.
        $attributes = $model->getAttributes();
        foreach ($attributes as $column => $value) {
            if ($column === 'exchange_rate' || ! str_starts_with($column, 'exchange_')
                || (is_numeric($value) && (float) $value != 0.0)) {
                continue;
            }

            $native = substr($column, strlen('exchange_'));
            if (! array_key_exists($native, $attributes) && $column === 'exchange_amount') {
                $native = 'total';
            }

            if (array_key_exists($native, $attributes) && is_numeric($attributes[$native])) {
                $model->setAttribute($column, round((float) $attributes[$native] * (float) $predefined, 2));
            }
        }
    }

    /**
     * The exchange rate entered on the Livewire form behind this request, when
     * that form is in the same currency as the record. Read from the request
     * payload (component data + this round trip's input updates), so it works
     * for every form without each one having to set the rate before its first
     * save.
     */
    private static function formRate($currencyId): ?float
    {
        $request = request();
        if (! $request || ! $request->hasHeader('X-Livewire')) {
            return null;
        }

        $data = (array) $request->input('serverMemo.data', []);
        foreach ((array) $request->input('updates', []) as $update) {
            if (($update['type'] ?? null) === 'syncInput' && isset($update['payload']['name'])) {
                $data[$update['payload']['name']] = $update['payload']['value'] ?? null;
            }
        }

        $rate = $data['exchange_rate'] ?? null;
        if (! is_numeric($rate) || (float) $rate <= 0) {
            return null;
        }

        // The form must be in the record's currency, else the rate is for something else.
        foreach (['selectedCurrency', 'currency_id', 'selected_currency_id'] as $key) {
            $formCurrency = $data[$key] ?? null;
            if (is_array($formCurrency)) {
                $formCurrency = $formCurrency['id'] ?? null;
            }
            if (is_numeric($formCurrency)) {
                return (int) $formCurrency === (int) $currencyId ? (float) $rate : null;
            }
        }

        return null;
    }

    /**
     * The rate of a parent document the record points at (invoice_id, bill_id,
     * purchase_order_id, trip_id, ...) when that parent is in the same currency
     * and carries a positive rate.
     */
    private static function parentRate(Model $model, $currencyId): ?float
    {
        foreach ($model->getAttributes() as $column => $value) {
            if (! $value || ! is_numeric($value) || ! str_ends_with($column, '_id')
                || in_array($column, ['currency_id', 'paid_currency_id', 'company_id', 'user_id'], true)) {
                continue;
            }

            $table = \Illuminate\Support\Str::plural(substr($column, 0, -3));
            if ($table === $model->getTable() || ! self::tableHasRate($table)) {
                continue;
            }

            $parent = DB::table($table)->where('id', $value)->first(['currency_id', 'exchange_rate']);
            if ($parent && (int) $parent->currency_id === (int) $currencyId
                && is_numeric($parent->exchange_rate) && (float) $parent->exchange_rate > 0) {
                return (float) $parent->exchange_rate;
            }
        }

        return null;
    }

    /** table => has currency_id + exchange_rate, per request */
    private static array $rateTables = [];

    private static function tableHasRate(string $table): bool
    {
        if (! array_key_exists($table, self::$rateTables)) {
            $schema = \Illuminate\Support\Facades\Schema::class;
            self::$rateTables[$table] = $table !== 'exchange_rates'
                && $schema::hasTable($table)
                && $schema::hasColumns($table, ['currency_id', 'exchange_rate']);
        }

        return self::$rateTables[$table];
    }

    /** table => [column => true], per request */
    private static array $columns = [];

    private static function hasColumn(Model $model, string $column): bool
    {
        if (array_key_exists($column, $model->getAttributes())) {
            return true;
        }

        $table = $model->getTable();
        if (! isset(self::$columns[$table])) {
            self::$columns[$table] = array_flip(\Illuminate\Support\Facades\Schema::getColumnListing($table));
        }

        return isset(self::$columns[$table][$column]);
    }

    /** Whether $currencyId is the reporting currency of $companyId (or of the logged-in user's company). */
    public static function isBase($currencyId, $companyId = null): bool
    {
        $base = self::baseFor($companyId);

        return $currencyId && $base && (int) $currencyId === (int) $base;
    }

    /**
     * Copy a rate already captured on a source document (e.g. the PO's
     * exchange_rate) onto a record raised from it (its Bill / BillExpense),
     * and fill that record's reporting-currency amounts. Without this the
     * raised record is saved rate-less and requireForeignRate() demands a
     * current rate under Exchange Rates, even though the user entered one on
     * the source. No-op when $rate is empty or not positive.
     */
    public static function carryRate(Model $target, $rate): void
    {
        if (! is_numeric($rate) || (float) $rate <= 0) {
            return;
        }
        $rate = (float) $rate;

        $target->setAttribute('exchange_rate', $rate);

        $native = $target->getAttribute('total') ?? $target->getAttribute('subtotal');
        if (is_numeric($native)) {
            $target->setAttribute('exchange_amount', round((float) $native * $rate, 2));
        }
        if (is_numeric($target->getAttribute('balance'))) {
            $target->setAttribute('exchange_balance', round((float) $target->getAttribute('balance') * $rate, 2));
        }
    }

    /** Reporting currency id of $companyId (or of the logged-in user's company). */
    public static function baseId($companyId = null)
    {
        return self::baseFor($companyId);
    }

    /**
     * Active, unexpired predefined rate (foreign -> base) from the Exchange Rates table, or null.
     * Same lookup Trip Create uses.
     */
    public static function predefinedRate($currencyId)
    {
        if (! $currencyId) {
            return null;
        }

        return \App\Models\ExchangeRate::where('currency_id', $currencyId)
            ->where('status', 1)
            ->where('expiry', '>', \Carbon\Carbon::today())
            ->latest('id')
            ->value('exchange_rate');
    }

    private static function baseCurrencyFor(Model $model)
    {
        return self::baseFor($model->getAttribute('company_id'));
    }

    private static function baseFor($companyId)
    {
        if (self::$bases === null) {
            self::$bases = DB::table('companies')->whereNotNull('currency_id')->pluck('currency_id', 'id')->all();
        }

        if ($companyId && isset(self::$bases[$companyId])) {
            return self::$bases[$companyId];
        }

        // No company on the record (bills): every company sharing one
        // reporting currency settles it, else go by the user's company.
        $distinct = array_unique(array_map('intval', self::$bases));
        if (count($distinct) === 1) {
            return reset($distinct);
        }

        $userCompany = optional(optional(optional(Auth::user())->employee)->company)->id;

        return $userCompany && isset(self::$bases[$userCompany]) ? self::$bases[$userCompany] : null;
    }

    /** For tests / long-running processes after a company's currency changes. */
    public static function flush(): void
    {
        self::$bases = null;
    }
}
