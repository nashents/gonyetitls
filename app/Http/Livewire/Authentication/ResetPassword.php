<?php

namespace App\Http\Livewire\Authentication;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Mail\PasswordResetEmail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ResetPassword extends Component
{
    public $token;
    public $userId;
    public $message;
    public $done = false;

    /**
     * True when $token is the live, unexpired reset token issued to $user.
     */
    public static function tokenIsValid($user, $token): bool
    {
        if (!$user || !$token) {
            return false;
        }

        $row = DB::table('password_resets')
            ->where('username', $user->username)
            ->orderByDesc('created_at')
            ->first();

        if (!$row || !$row->created_at) {
            return false;
        }

        if (Carbon::parse($row->created_at)->lt(Carbon::now()->subMinutes(ForgotPassword::TOKEN_TTL_MINUTES))) {
            return false;
        }

        return Hash::check($token, $row->token);
    }

    public function generatePIN($digits = 4)
    {
        $pin = "";
        for ($i = 0; $i < $digits; $i++) {
            $pin .= random_int(0, 9);
        }
        return $pin;
    }

    public function mount($token, $user)
    {
        $this->token = $token;
        $this->userId = optional($user)->id;
    }

    public function resetPassword()
    {
        $user = User::find($this->userId);

        // Checked again here, not only when the page loads: the link may have
        // expired or been used since, and Livewire state can be replayed.
        if (!self::tokenIsValid($user, $this->token)) {
            $this->message = \App\Support\Localization::msg('This reset link is invalid or has expired. Please request a new one.');
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => $this->message]);
            return;
        }

        $employee = $user->employee;
        $email = optional($employee)->email;
        $company = $user->company ?? optional($employee)->company;

        if (!$email || !$company) {
            $this->message = \App\Support\Localization::msg('No email address is on file for this account. Please contact your administrator.');
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => $this->message]);
            return;
        }

        $pin = $this->generatePIN();
        $user->password = Hash::make($pin);
        $user->update();

        $employee->pin = $pin;
        $employee->update();

        // A link works once.
        DB::table('password_resets')->where('username', $user->username)->delete();

        try {
            Mail::to($email)->send(new PasswordResetEmail($user, $company, $pin));
        } catch (\Throwable $e) {
            Log::error('Password reset email failed for user '.$user->id.': '.$e->getMessage());
        }

        $this->done = true;
        $this->message = \App\Support\Localization::msg('Your password has been reset and sent to your email.');
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Pin reset was successful, please check your email!!'),
        ]);
    }

    public function render()
    {
        return view('livewire.authentication.reset-password');
    }
}
