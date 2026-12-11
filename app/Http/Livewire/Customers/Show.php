<?php

namespace App\Http\Livewire\Customers;

use Livewire\Component;
use App\Models\Currency;
use App\Mail\CustomerPortalCredentialsMail;
use App\Services\CredentialShareService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class Show extends Component
{

    public $customer;
    public $curencies;
    public $trips;
    public $invoices;

    private function generatePin($digits = 4)
    {
        $pin = '';
        for ($i = 0; $i < $digits; $i++) {
            $pin .= mt_rand(0, 9);
        }
        return $pin;
    }

    public function mount($customer){
        $this->customer = $customer;
        $this->currencies = Currency::all();
        $this->trips = $this->customer->trips;
        $this->invoices = $this->customer->invoices;
    }

    /**
     * Issue a new portal PIN without emailing it. The PIN is kept (encrypted)
     * so it can be sent later, as many times as needed, via sendCredentials().
     */
    public function generatePortalPin()
    {
        $pin = $this->generatePin();

        $this->customer->update([
            'password' => Hash::make($pin),
            'portal_pin' => $pin,
            'portal_enabled' => true,
        ]);

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Portal PIN generated. Use Send Credentials via Email when ready.'),
        ]);
    }

    /**
     * Email the customer their username and the CURRENT stored PIN
     * (no new PIN is generated).
     */
    public function sendCredentials()
    {
        $pin = $this->customer->viewablePortalPin();

        if (! $pin) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg('No PIN on record. Generate a PIN first.'),
            ]);
            return;
        }

        if (! filter_var($this->customer->email, FILTER_VALIDATE_EMAIL)) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg('This customer has no valid email address.'),
            ]);
            return;
        }

        $company = Auth::user()->company ?? Auth::user()->employee->company ?? null;

        Mail::to($this->customer->email)->send(
            new CustomerPortalCredentialsMail($this->customer, $company, $pin, route('customer.login'))
        );

        app(CredentialShareService::class)->logCustomer($this->customer, 'email', $this->customer->email);

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Credentials emailed to :p1.', ['p1' => $this->customer->email]),
        ]);
    }

    /** WhatsApp links open client-side; this records the click. */
    public function logWhatsappShare(CredentialShareService $shares)
    {
        $shares->logCustomer(
            $this->customer,
            'whatsapp',
            CredentialShareService::customerWhatsappNumber($this->customer)
        );
    }

    /** wa.me link with the portal username + current PIN, or null if not possible. */
    private function whatsappLink(): ?string
    {
        $pin = $this->customer->viewablePortalPin();
        $number = CredentialShareService::customerWhatsappNumber($this->customer);
        if (! $pin || ! $number) {
            return null;
        }

        $company = Auth::user()->company ?? Auth::user()->employee->company ?? null;

        $message = "🎉 *Your customer portal access is ready.*\n\n";
        $message .= "*Customer:* " . $this->customer->name;
        $message .= "\n*Username:* " . $this->customer->email;
        $message .= "\n*PIN:* " . $pin;
        $message .= "\n\n🔗 Log in: " . route('customer.login');
        $message .= "\n\n🔴 *Note:* Your PIN is confidential. Please do not share it.";
        if ($company?->name) {
            $message .= "\n\n" . $company->name;
        }

        return 'https://wa.me/' . $number . '?text=' . urlencode($message);
    }

    public function toggleActivation()
    {
        $this->customer->update(['portal_enabled' => ! $this->customer->portal_enabled]);

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => 'Portal access ' . ($this->customer->portal_enabled ? 'activated.' : 'disabled.'),
        ]);
    }

    public function render()
    {
        $canShare = Auth::user()->canShareCredentials();

        return view('livewire.customers.show', [
            'can_share_credentials' => $canShare,
            'whatsapp_link' => $canShare ? $this->whatsappLink() : null,
            'whatsapp_number' => CredentialShareService::customerWhatsappNumber($this->customer),
        ]);
    }
}
