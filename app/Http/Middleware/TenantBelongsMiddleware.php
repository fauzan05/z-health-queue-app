<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantBelongsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        $tenant = $request->route('tenant');

        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        // Security: Super admin cannot access tenant routes
        if (is_null($user->id_tenant)) {
            abort(403, 'Super admin cannot access tenant routes directly.');
        }

        // Get tenant slug
        $tenantSlug = $tenant instanceof Tenant ? $tenant->slug : $tenant;

        // Check if user belongs to this tenant
        if ($user->tenant->slug !== $tenantSlug) {
            abort(403, 'You do not have access to this tenant.');
        }

        return $next($request);
    }
}
