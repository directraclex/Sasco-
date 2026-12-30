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
        if (! $user) {
            return redirect()->route('login');
        }
        if (! $user->is_active) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Your account has been deactivated. Contact support.');
        }
        if (! in_array($user->role, $roles, true)) {
            return redirect()->route($user->homeRoute())
                ->with('error', 'That area is for '.implode(' / ', $roles).' accounts.');
        }
        return $next($request);
    }
}
