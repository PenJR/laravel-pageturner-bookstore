<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerifyEmailController extends Controller
{
    /**
     * Verify the user's email address using a signed verification link.
     */
    public function __invoke(Request $request, $id, $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->email))) {
            abort(403, 'This action is unauthorized.');
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')->with('status', 'Your email is already verified. Please log in.');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        if (auth()->check() && auth()->id() === $user->id) {
            return redirect()->route('dashboard', ['verified' => 1]);
        }

        return redirect()->route('login')->with('status', 'Your email has been verified. Please log in.');
    }
}
