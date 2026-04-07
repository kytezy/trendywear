<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        Log::info('Email verification attempt', [
            'user_id' => $request->user()->id,
            'id' => $request->route('id'),
            'hash' => $request->route('hash'),
        ]);

        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('account', absolute: false).'?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new \Illuminate\Auth\Events\Verified($request->user()));
        }

        return redirect()->intended(route('account', absolute: false).'?verified=1');
    }
}
