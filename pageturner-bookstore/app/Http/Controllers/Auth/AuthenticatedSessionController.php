<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\TwoFactorCodeMail;
use Throwable;


class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
{
    $request->authenticate();

    $request->session()->regenerate();

    $user = auth()->user();

    // notify user of login (if two-factor is not required right now, we'll send below as final login happens)
    if (! $user->two_factor_enabled) {
        \Illuminate\Support\Facades\Notification::send($user, new \App\Notifications\AuthEventNotification(
            'login',
            'You have successfully logged in.'
        ));
    }

    // handle two-factor code generation & redirect
    if ($user->two_factor_enabled) {
        $code = rand(100000,999999);

        $user->two_factor_code = $code;
        $user->two_factor_expires_at = now()->addMinutes(10);
        $user->save();

        try {
            Mail::to($user->email)->send(new TwoFactorCodeMail($code));
        } catch (Throwable $e) {
            report($e);

            // Reset generated code and keep user logged out when delivery fails.
            $user->two_factor_code = null;
            $user->two_factor_expires_at = null;
            $user->save();

            auth()->logout();

            return back()->withErrors([
                'email' => 'Unable to send the two-factor verification code right now. Please try again shortly.',
            ]);
        }

        auth()->logout();

        session(['2fa:user:id' => $user->id]);

        return redirect()->route('2fa.verify');
    }

    return redirect()->intended('/dashboard');
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
