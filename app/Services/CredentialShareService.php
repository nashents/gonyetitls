<?php

namespace App\Services;

use App\Mail\AccountCreationMail;
use App\Models\CredentialShare;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

/**
 * Sends employee/driver login details and logs who sent them. Only users
 * allowed by User::canShareCredentials() (is_admin or the Business Settings
 * allow-list) may share.
 */
class CredentialShareService
{
    public function email(Employee $employee, bool $bulk = false): bool
    {
        $this->authorize();

        $user = $employee->user;
        if (!$user || empty($employee->email) || !filter_var($employee->email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        Mail::to($employee->email)->send(new AccountCreationMail($user, $employee->company, $employee->pin));
        $user->sent_credentials = True;
        $user->update();

        $this->log($employee, 'email', $employee->email, $bulk);

        return true;
    }

    /** WhatsApp links open client-side; this records the click. */
    public function logWhatsapp(Employee $employee): void
    {
        $this->authorize();
        $this->log($employee, 'whatsapp', $employee->user?->phonenumber ?? $employee->phonenumber, false);
    }

    /**
     * WhatsApp number for a customer's portal credentials: Phone Number, else
     * Work Number, normalised to Zimbabwe international format (as employees).
     */
    public static function customerWhatsappNumber(Customer $customer): ?string
    {
        foreach ([$customer->phonenumber, $customer->worknumber] as $raw) {
            $number = self::normaliseWhatsappNumber($raw);
            if ($number) {
                return $number;
            }
        }
        return null;
    }

    public static function normaliseWhatsappNumber(?string $raw): ?string
    {
        $number = preg_replace('/\D/', '', (string) $raw);
        if ($number === '') {
            return null;
        }

        if (str_starts_with($number, '2630')) {
            $number = '263' . substr($number, 4);
        } elseif (str_starts_with($number, '263')) {
            // already correct
        } elseif (str_starts_with($number, '0')) {
            $number = '263' . substr($number, 1);
        } else {
            $number = '263' . $number;
        }

        // Must be at least 12 digits (263 + 9 digits)
        return strlen($number) >= 12 ? $number : null;
    }

    /** Records a customer portal credential send (email or WhatsApp click). */
    public function logCustomer(Customer $customer, string $channel, ?string $recipient): void
    {
        if ($channel === 'whatsapp') {
            $this->authorize();
        }

        CredentialShare::create([
            'customer_id'  => $customer->id,
            'shared_by_id' => Auth::id(),
            'channel'      => $channel,
            'recipient'    => $recipient,
            'bulk'         => false,
            'ip_address'   => request()->ip(),
        ]);
    }

    private function authorize(): void
    {
        abort_unless(Auth::user()?->canShareCredentials(), 403, 'You are not allowed to share login credentials.');
    }

    private function log(Employee $employee, string $channel, ?string $recipient, bool $bulk): void
    {
        CredentialShare::create([
            'employee_id'  => $employee->id,
            'user_id'      => $employee->user?->id,
            'shared_by_id' => Auth::id(),
            'channel'      => $channel,
            'recipient'    => $recipient,
            'bulk'         => $bulk,
            'ip_address'   => request()->ip(),
        ]);
    }
}
