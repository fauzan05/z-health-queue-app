<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Double check: id_tenant NULL AND role super-admin
        if ($user && is_null($user->id_tenant) && $user->role->slug === 'super-admin') {
            return $next($request);
        }

        // Unauthorized
        abort(403, 'Unauthorized access. Super admin privileges required.');
    }
}
