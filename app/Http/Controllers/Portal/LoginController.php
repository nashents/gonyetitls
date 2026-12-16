<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function login()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('customer.dashboard');
        }

        return view('portal.login');
    }

    public function postLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        $credentials['portal_enabled'] = true;

        if (! Auth::guard('customer')->attempt($credentials)) {
            Session::flash('error', \App\Support\Localization::msg('Failed to authenticate. Check your email and PIN, or contact us if your access has been disabled.'));
            return back()->withInput($request->only('email'));
        }

        // Honour a portal deep link (e.g. "Review document" in an email) that
        // sent them here; anything outside /portal goes to the overview.
        $intended = (string) $request->session()->pull('url.intended', '');
        $path = '/' . ltrim((string) parse_url($intended, PHP_URL_PATH), '/');
        if ($intended !== '' && parse_url($intended, PHP_URL_HOST) === $request->getHost()
            && str_starts_with($path, '/portal/') && !str_starts_with($path, '/portal/log')) {
            return redirect()->to($intended);
        }

        return redirect()->route('customer.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login');
    }
}
