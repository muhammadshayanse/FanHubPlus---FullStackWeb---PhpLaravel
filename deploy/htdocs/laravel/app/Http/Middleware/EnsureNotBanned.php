<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotBanned
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && method_exists(Auth::user(), 'isBanned') && Auth::user()->isBanned()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect(route('login', absolute: false))
                ->withErrors(['email' => 'Your account was banned by an administrator. You cannot log in. Contact support if you think this is a mistake.']);
        }

        return $next($request);
    }
}
