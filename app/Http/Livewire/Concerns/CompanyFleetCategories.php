<?php

namespace App\Http\Livewire\Concerns;

use App\Models\Transporter;
use Illuminate\Validation\ValidationException;

/**
 * Trips Create / Edit: a trip whose transporter is the company's own fleet (the
 * default transporter) can't use the "Transporter"
 * expense/fuel category - it would post the company's own cost to
 * Transporter Recoverable and leave the horse P&L without COGS (AHA0661,
 * 2026-12-01). The views hide the option ($this->companyFleet), prefilled
 * categories are swapped to Self, and save refuses any left over.
 * Same rule as TripExpenseRecoveryService::isCompanyFleetTrip().
 *
 * Expects $selectedTransporter; touches $category, $allowance_category,
 * $fuel_category and $expense_funded_by where the component has them.
 */
trait CompanyFleetCategories
{
    public function getCompanyFleetProperty(): bool
    {
        return $this->selectedTransporter
            && (bool) Transporter::withoutGlobalScopes()->find($this->selectedTransporter)?->isCompanyFleet();
    }

    /** A prefilled category (route expense, last used): Transporter becomes Self on a company-fleet trip. */
    protected function companyFleetCategory(?string $category): ?string
    {
        return $category === 'Transporter' && $this->companyFleet ? 'Self' : $category;
    }

    /** Transporter picked/changed to a company fleet: swap what the form already holds. */
    protected function normaliseCompanyFleetCategories(): void
    {
        if (! $this->companyFleet) {
            return;
        }

        foreach (['category', 'allowance_category'] as $property) {
            if (property_exists($this, $property) && is_array($this->$property)) {
                foreach ($this->$property as $key => $value) {
                    if ($value === 'Transporter') {
                        $this->$property[$key] = 'Self';
                    }
                }
            }
        }

        if (property_exists($this, 'fuel_category') && $this->fuel_category === 'Transporter') {
            $this->fuel_category = 'Self';
        }

        // "Transporter's driver paid" has no transporter on a company-fleet trip.
        if (property_exists($this, 'expense_funded_by') && is_array($this->expense_funded_by)) {
            foreach ($this->expense_funded_by as $key => $value) {
                if ((string) $value === '2') {
                    $this->expense_funded_by[$key] = '0';
                }
            }
        }
    }

    /** Save guard: refuse any Transporter category / funding still on a company-fleet trip. */
    protected function assertNoTransporterCategoryOnCompanyFleet(): void
    {
        if (! $this->companyFleet) {
            return;
        }

        $name = Transporter::withoutGlobalScopes()->find($this->selectedTransporter)?->name ?? 'This transporter';
        $message = "{$name} is your own fleet - its trip costs are the company's. Use category Self (or Customer to recharge the customer).";
        $errors = [];

        foreach (['category', 'allowance_category'] as $property) {
            if (property_exists($this, $property) && is_array($this->$property)) {
                foreach ($this->$property as $key => $value) {
                    if ($value === 'Transporter') {
                        $errors["{$property}.{$key}"] = $message;
                    }
                }
            }
        }

        if (property_exists($this, 'fuel_category') && $this->fuel_category === 'Transporter') {
            $errors['fuel_category'] = $message;
        }

        if (property_exists($this, 'expense_funded_by') && is_array($this->expense_funded_by)) {
            foreach ($this->expense_funded_by as $key => $value) {
                if ((string) $value === '2') {
                    $errors["expense_funded_by.{$key}"] = $message;
                }
            }
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }
}
