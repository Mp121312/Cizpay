<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Only disabled accounts are blocked here.
        // Subscription expiry does NOT block dashboard pages.

        if ($user && ! $user->is_active) {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Your account has been disabled.',
            ]);
        }

        // Dashboard, Orders, Settings, Accounts and Billing
        // remain accessible even when subscription has expired.

        return $next($request);
    }
}
