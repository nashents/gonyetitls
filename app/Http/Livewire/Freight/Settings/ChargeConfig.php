<?php

namespace App\Http\Livewire\Freight\Settings;

use App\Models\ChargeFreeDayPolicy;
use App\Models\ChargeRateTier;
use App\Models\ContainerChargeExposure;
use App\Models\Currency;
use App\Models\ShippingLine;
use Illuminate\Validation\Rule;
use Livewire\Component;
use App\Http\Livewire\Freight\Concerns\FreightEmbeddedPagination;

class ChargeConfig extends Component
{
    use FreightEmbeddedPagination;

    public $policiesPage = 1;
    public $tiersPage = 1;

    public $shippingLines;
    public $currencies;
    public $chargeTypes = [];

    // Free Day Policy form
    public $policy_id;
    public $policy_charge_type;
    public $policy_shipping_line_id;
    public $policy_free_days;

    // Rate Tier form
    public $tier_id;
    public $tier_charge_type;
    public $tier_shipping_line_id;
    public $tier_day_from;
    public $tier_day_to;
    public $tier_rate;
    public $tier_currency_id;

    public function mount()
    {
        $this->shippingLines = ShippingLine::where('is_active', true)->orderBy('name', 'asc')->get();
        $this->currencies = Currency::orderBy('name', 'asc')->get();
        $this->chargeTypes = ContainerChargeExposure::chargeTypes();
    }

    /**
     * Port storage (and any custom type flagged as not line-specific) is
     * levied by the port/terminal, not the shipping line, so a line-specific
     * policy or tier for it doesn't reflect how the charge actually works.
     */
    private function chargeTypeAllowsShippingLine($chargeType): bool
    {
        return ContainerChargeExposure::chargeTypeAllowsShippingLine($chargeType);
    }

    private function chargeTypeRule(): array
    {
        return ['required', 'string', Rule::in(array_keys(ContainerChargeExposure::chargeTypes(true)))];
    }

    // Editing a row whose custom type has since been deactivated: keep it in the dropdown.
    private function keepChargeTypeSelectable($code): void
    {
        if ($code && !array_key_exists($code, $this->chargeTypes)) {
            $this->chargeTypes[$code] = ContainerChargeExposure::chargeTypes(true)[$code] ?? $code;
        }
    }

    protected function rules()
    {
        return [
            'policy_charge_type' => 'required_with:policy_free_days|string',
        ];
    }

    public function updatedPolicyChargeType($value)
    {
        if (!$this->chargeTypeAllowsShippingLine($value)) {
            $this->policy_shipping_line_id = null;
        }
    }

    public function updatedTierChargeType($value)
    {
        if (!$this->chargeTypeAllowsShippingLine($value)) {
            $this->tier_shipping_line_id = null;
        }
    }

    public function editPolicy($id)
    {
        $policy = ChargeFreeDayPolicy::findOrFail($id);
        $this->policy_id = $policy->id;
        $this->policy_charge_type = $policy->charge_type;
        $this->keepChargeTypeSelectable($policy->charge_type);
        $this->policy_shipping_line_id = $policy->shipping_line_id;
        $this->policy_free_days = $policy->free_days;
    }

    public function savePolicy()
    {
        $this->validate([
            'policy_charge_type' => $this->chargeTypeRule(),
            'policy_free_days' => 'required|integer|min:0',
        ]);

        $shippingLineId = $this->chargeTypeAllowsShippingLine($this->policy_charge_type)
            ? ($this->policy_shipping_line_id ?: null)
            : null;

        $duplicate = ChargeFreeDayPolicy::where('charge_type', $this->policy_charge_type)
            ->where('shipping_line_id', $shippingLineId)
            ->when($this->policy_id, fn ($q) => $q->where('id', '!=', $this->policy_id))
            ->exists();

        if ($duplicate) {
            $this->addError('policy_charge_type', 'A policy already exists for this charge type and shipping line.');
            return;
        }

        ChargeFreeDayPolicy::updateOrCreate(
            ['id' => $this->policy_id],
            [
                'charge_type' => $this->policy_charge_type,
                'shipping_line_id' => $shippingLineId,
                'free_days' => $this->policy_free_days,
            ]
        );

        $this->resetPolicyForm();
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Free day policy saved.')]);
    }

    public function deletePolicy($id)
    {
        ChargeFreeDayPolicy::findOrFail($id)->delete();
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Free day policy removed.')]);
    }

    private function resetPolicyForm()
    {
        $this->reset(['policy_id', 'policy_charge_type', 'policy_shipping_line_id', 'policy_free_days']);
    }

    public function editTier($id)
    {
        $tier = ChargeRateTier::findOrFail($id);
        $this->tier_id = $tier->id;
        $this->tier_charge_type = $tier->charge_type;
        $this->keepChargeTypeSelectable($tier->charge_type);
        $this->tier_shipping_line_id = $tier->shipping_line_id;
        $this->tier_day_from = $tier->day_from;
        $this->tier_day_to = $tier->day_to;
        $this->tier_rate = $tier->rate;
        $this->tier_currency_id = $tier->currency_id;
    }

    public function saveTier()
    {
        $this->validate([
            'tier_charge_type' => $this->chargeTypeRule(),
            'tier_day_from' => 'required|integer|min:1',
            'tier_day_to' => 'nullable|integer|gte:tier_day_from',
            'tier_rate' => 'required|numeric|min:0',
        ]);

        ChargeRateTier::updateOrCreate(
            ['id' => $this->tier_id],
            [
                'charge_type' => $this->tier_charge_type,
                'shipping_line_id' => $this->chargeTypeAllowsShippingLine($this->tier_charge_type)
                    ? ($this->tier_shipping_line_id ?: null)
                    : null,
                'day_from' => $this->tier_day_from,
                'day_to' => $this->tier_day_to ?: null,
                'rate' => $this->tier_rate,
                'currency_id' => $this->tier_currency_id ?: null,
            ]
        );

        $this->resetTierForm();
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Rate tier saved.')]);
    }

    public function deleteTier($id)
    {
        ChargeRateTier::findOrFail($id)->delete();
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Rate tier removed.')]);
    }

    private function resetTierForm()
    {
        $this->reset(['tier_id', 'tier_charge_type', 'tier_shipping_line_id', 'tier_day_from', 'tier_day_to', 'tier_rate', 'tier_currency_id']);
    }

    public function refresh($category)
    {
        if ($category === 'shipping_lines') {
            $this->shippingLines = ShippingLine::where('is_active', true)->orderBy('name', 'asc')->get();
            $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Shipping Lines Refreshed Successfully!!.')]);
        } elseif ($category === 'currencies') {
            $this->currencies = Currency::orderBy('name', 'asc')->get();
            $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Currencies Refreshed Successfully!!.')]);
        } elseif ($category === 'charge_types') {
            $this->chargeTypes = ContainerChargeExposure::chargeTypes();
            $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Charge Types Refreshed Successfully!!.')]);
        }
    }

    public function render()
    {
        return view('livewire.freight.settings.charge-config', [
            // Labels include deactivated custom types so existing rows still read properly.
            'chargeTypeLabels' => ContainerChargeExposure::chargeTypes(true),
            'policyLineAllowed' => $this->chargeTypeAllowsShippingLine($this->policy_charge_type),
            'tierLineAllowed' => $this->chargeTypeAllowsShippingLine($this->tier_charge_type),
            'policies' => ChargeFreeDayPolicy::with('shipping_line')->orderBy('charge_type')->orderBy('id')->paginate(10, ['*'], 'policiesPage'),
            'tiers' => ChargeRateTier::with(['shipping_line', 'currency'])->orderBy('charge_type')->orderBy('day_from')->orderBy('id')->paginate(10, ['*'], 'tiersPage'),
        ]);
    }
}
