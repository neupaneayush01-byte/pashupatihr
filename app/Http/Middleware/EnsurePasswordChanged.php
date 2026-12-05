<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_change_password) {
            if (! $request->routeIs('portal.password.force*', 'logout')) {
                return redirect()->route('portal.password.force')
                    ->with('status', 'For your security, please set a new password before continuing.');
            }
        }

        return $next($request);
    }
}
