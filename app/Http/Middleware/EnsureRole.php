<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        abort_unless($user && (in_array('admin', $roles, true) && $user->isAdmin()
            || in_array($user->role, array_diff($roles, ['admin']), true)), 403);
        return $next($request);
    }
}
