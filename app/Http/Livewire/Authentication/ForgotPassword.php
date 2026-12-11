<?php

namespace App\Http\Livewire\Authentication;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Str;
use App\Mail\ForgotPasswordMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPassword extends Component
{
    /** Minutes a reset link stays valid. Keep in step with LoginController::resetPassword. */
    public const TOKEN_TTL_MINUTES = 60;

    public $username;
    public $message = "";
    public $sent = false;

    protected $rules = [
        'username' => 'required|string|max:255',
    ];

    public function findAccount()
    {
        $this->validate();
        $this->sent = false;

        // Same answer whether or not the username exists, so the form cannot
        // be used to discover which usernames are valid.
        $generic = \App\Support\Localization::msg('If that username exists and has an email address on file, a password reset link has been sent to it.');

        $user = User::where('username', $this->username)->first();
        $email = $user ? optional($user->employee)->email : null;
        $company = $user ? ($user->company ?? optional($user->employee)->company) : null;

        if ($user && $email && $company) {
            $token = Str::random(64);

            // One live token per user: drop any earlier ones before issuing a new link.
            DB::table('password_resets')->where('username', $user->username)->delete();
            DB::table('password_resets')->insert([
                'username' => $user->username,
                'token' => Hash::make($token),
                'created_at' => Carbon::now(),
            ]);

            $link = route('reset-password', ['token' => $token, 'id' => $user->id]);

            try {
                Mail::to($email)->send(new ForgotPasswordMail($user, $company, $link));
            } catch (\Throwable $e) {
                Log::error('Forgot password email failed for user '.$user->id.': '.$e->getMessage());
            }
        }

        $this->message = $generic;
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.authentication.forgot-password');
    }
}
