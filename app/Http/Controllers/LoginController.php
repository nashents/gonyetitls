<?php

namespace App\Http\Controllers;
use App\Models\Role;
use App\Models\User;
use App\Services\Auth\ActiveSessionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;



class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    /**
     * Staff landing page after login: the page they were sent to log in from
     * (e.g. a link in a notification email), else the dashboard.
     */
    private function staffHome()
    {
        $intended = Session::pull('url.intended');
        $path = $intended ? (parse_url($intended, PHP_URL_PATH) ?? '') : '';
        $sameHost = $intended && parse_url($intended, PHP_URL_HOST) === request()->getHost();

        if ($sameHost && $path !== '' && $path !== '/' && !Str::startsWith($path, ['/livewire', '/login', '/logout'])) {
            return redirect()->to($intended);
        }

        return redirect()->route('dashboard.index');
    }

    public function login(Request $request)
    {
        $ended = app(ActiveSessionService::class)->pullEndedNotice($request->session()->getId());
        if ($ended) {
            Session::now('warning', 'You were signed out because your account was signed in on another device'
                . ($ended['ip'] ? " ({$ended['ip']})" : '') . " at {$ended['at']}. "
                . 'If that was not you, change your password and tell your administrator.');
        }

        return view('authentication.login');
    }

    public function signup()
    {
        $roles = Role::all();
        return view('authentication.signup')->with('roles', $roles);
    }

    public function adminSignup()
    {
        $roles = Role::all();
        return view('authentication.admin-signup')->with('roles', $roles);
    }

    public function postLogin(Request $request)
    {
        // 1) Validate input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2) Attempt login
        $credentials = $request->only('username', 'password');

        if (! Auth::attempt($credentials)) {
            Session::flash('error', \App\Support\Localization::msg('Failed to authenticate user.'));
            return back()->withInput($request->only('username'));
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $displayName = trim($user->name . ' ' . ($user->surname ?? ''));

        // 3) Account active check
        if ($user->active !== 1) {
            Auth::logout();
            Session::flash('error', \App\Support\Localization::msg('Failed to login. User account suspended.'));
            return back();
        }

        // 3b) One live session per account (discourages shared logins). The user can
        // take over by ticking "Sign out the other session" and signing in again.
        $sessions = app(ActiveSessionService::class);
        $others = $sessions->others($user, $request->session()->getId());
        if ($others->isNotEmpty()) {
            if (! $request->boolean('end_other_sessions')) {
                Auth::logout();
                Session::flash('warning', 'This account is already signed in somewhere else ('
                    . $sessions->describe($others->first()) . '). '
                    . 'Accounts are personal and must not be shared. Log out there first, '
                    . 'or tick "Sign out the other session" below and sign in again.');
                Session::flash('concurrent_login', true);
                return back()->withInput($request->only('username'));
            }
            $sessions->endOthers($user, $request->session()->getId(), $request->ip());
            Log::info('Login took over an open session', ['user_id' => $user->id, 'ip' => $request->ip(), 'ended' => $others->count()]);
        }

        // 4) Category routing
        switch ($user->category) {
            case 'company':
                Session::flash('success', \App\Support\Localization::msg('Welcome to your company dashboard :p1', ['p1' => $displayName]));
                return $this->staffHome();

            case 'agent':
            case 'customer':
            case 'broker':
                Session::flash('success', \App\Support\Localization::msg('Welcome to your company dashboard :p1', ['p1' => $displayName]));
                return redirect()->route('dashboard.third_parties');

            case 'transporter':
                $transporter = $user->transporter;

                if ($transporter && $transporter->authorization === "approved") {
                    Session::flash('success', \App\Support\Localization::msg('Welcome to your company dashboard :p1', ['p1' => $displayName]));
                    return redirect()->route('dashboard.third_parties');
                }

                Auth::logout();
                Session::flash('error', \App\Support\Localization::msg('Failed to login. Account pending authorization.'));
                return back();

            case 'employee':
            case 'driver':
            case 'admin':
                $employee    = $user->employee;
                $company     = $employee->company ?? null;
                $roles       = $user->roles ?? collect();
                $ranks       = $employee->ranks ?? collect();
                $departments = $employee->departments ?? collect();

                if ((! $company || $company->status !== 1) && ! $user->is_admin()) {
                    Auth::logout();
                    Session::flash('error', \App\Support\Localization::msg('Failed to login. Company account suspended.'));
                    return back();
                }

                if ($roles->isEmpty() || $ranks->isEmpty() || $departments->isEmpty()) {
                    Auth::logout();
                    Session::flash('error', \App\Support\Localization::msg('Failed to login. User Role | Rank | Department is not defined.'));
                    return back();
                }

                // Record login time and IP immediately (coords come async from browser)
                $user->last_login_at = now();
                $user->last_login_ip = $request->ip();
                $user->save();

                // Ask the browser for the login location once, on the first page after
                // login, when the employer has switched it on (Company Settings).
                if ($company && ($company->record_login_location ?? true)) {
                    Session::put('login_location_pending', true);
                }

                Session::flash('success', \App\Support\Localization::msg('Welcome to your admin dashboard :p1', ['p1' => $displayName]));
                return $this->staffHome();

            default:
                Auth::logout();
                Session::flash('error', \App\Support\Localization::msg('Failed to login. User category is not recognized.'));
                return back();
        }
    }


    public function saveLoginLocation(Request $request)
    {
        // One capture per login: only while the flag set at login is still pending.
        if (! Session::pull('login_location_pending')) {
            return response()->json(['ok' => false], 409);
        }

        // User refused (or the browser could not get a fix): record nothing.
        if ($request->boolean('declined')) {
            return response()->json(['ok' => true]);
        }

        $data = $request->validate([
            'lat'      => 'required|numeric|between:-90,90',
            'lng'      => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric',
        ]);

        $address = $this->reverseGeocode($data['lat'], $data['lng']);

        $request->user()->update([
            'last_login_lat'      => $data['lat'],
            'last_login_lng'      => $data['lng'],
            'last_login_accuracy' => $data['accuracy'] ?? null,
            'last_login_address'  => $address,
        ]);

        return response()->json(['ok' => true]);
    }

    private function reverseGeocode(float $lat, float $lng): ?string
    {
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(5)
                ->get('https://maps.googleapis.com/maps/api/geocode/json', [
                    'latlng'   => "{$lat},{$lng}",
                    'key'      => config('services.google.maps_key'),
                    'language' => 'en',
                ])
                ->json();

            if (($response['status'] ?? '') !== 'OK' || empty($response['results'])) {
                Log::warning('Geocoding failed', [
                    'status' => $response['status'] ?? 'no status',
                    'lat'    => $lat,
                    'lng'    => $lng,
                ]);
                return null;
            }

            return $response['results'][0]['formatted_address'];

        } catch (\Throwable $e) {
            Log::error('Geocoding exception: ' . $e->getMessage());
            return null;
        }
    }

  

    private function sendResetEmail($email, $token)
    {
    //Retrieve the user from the database
    $user = DB::table('users')->where('email', $email)->select('name', 'email')->first();
    //Generate, the password reset link. The token generated is embedded in the link
    $link = env('APP_URL') . $token . '/reset-password';

    $data= array(
        'name'=> $user->name,
        'email'=>$user->email,
        'link'=>$link
    );
    Mail::send('emails.verify',$data, function($message) use($data){
        $message->to($data['email']);
        $message->subject('Reset Password Notification');
        $message->from("noreply@gonyetitls.com");
    });
}

    public function postEmail(Request $request){

        $this->validate($request,[
            'email'=>'required|email|exists:users'
        ]);

        $user = User::where('email', $request->email)->first();

        DB::table('password_resets')->insert([
            'email' => $request->email,
            'token' => Str::random(60),
            'created_at' => Carbon::now()
        ]);


        $tokenData = DB::table('password_resets')
        ->where('email', $request->email)->first();

        if ($this->sendResetEmail($request->email, $tokenData->token)) {
            Session::flash('success',\App\Support\Localization::msg('A reset link has been sent to your email address.'));
            return redirect()->back();
        } else {
            Session::flash('success',\App\Support\Localization::msg('A reset link has been sent to your email address.'));
            return redirect()->back();
        }

       }

    public function forgotPassword()
    {
        return view('authentication.forgot-password');
    }
    
    public function resetPassword($token, $id)
    {
        $user = User::find($id);

        if (!\App\Http\Livewire\Authentication\ResetPassword::tokenIsValid($user, $token)) {
            Session::flash('error', \App\Support\Localization::msg('This reset link is invalid or has expired. Please request a new one.'));
            return redirect()->route('forgot-password');
        }

        return view('authentication.reset-password')->with([
                'token' => $token,
                'user' => $user,
            ]);
    }

    public function logout(Request $request){
        Auth::logout();
        // End the session itself so it no longer counts as an open login.
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Session::flash('success',\App\Support\Localization::msg('Logout Successful'));
        return redirect('/');
    }
}
