<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    /**
     * Show the 2FA verification form.
     */
    public function show(Request $request): View
    {
        $userId = session('2fa:user:id');

        if (!$userId) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-verify');
    }

    /**
     * Verify the 2FA code.
     */
    public function verify(Request $request): RedirectResponse
    {
        $userId = session('2fa:user:id');

        if (!$userId) {
            return redirect()->route('login');
        }

        $request->validate([
            'code' => ['required', 'numeric', 'digits:6'],
        ]);

        $user = User::findOrFail($userId);

        // Check if code is valid (using loose comparison with explicit casting)
        if ((int)$user->two_factor_code != (int)$request->code) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        // Check if code has expired
        if (now()->isAfter($user->two_factor_expires_at)) {
            return back()->withErrors(['code' => 'Verification code has expired. Please login again.']);
        }

        // Clear the code
        $user->two_factor_code = null;
        $user->two_factor_expires_at = null;
        $user->save();

        // Clear session and login user
        session()->forget('2fa:user:id');
        Auth::login($user);
        $request->session()->regenerate();

        // send login notification now that user is fully authenticated
        \Illuminate\Support\Facades\Notification::send($user, new \App\Notifications\AuthEventNotification(
            'login',
            'You have successfully logged in.'
        ));

        return redirect()->intended('/dashboard');
    }
}
