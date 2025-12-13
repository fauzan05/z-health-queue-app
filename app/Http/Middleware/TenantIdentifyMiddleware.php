<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantIdentifyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenantSlug = $request->route('tenant');

        // If tenant is already a model instance (route model binding)
        if ($tenantSlug instanceof Tenant) {
            // Store in request for easy access
            $request->merge(['current_tenant' => $tenantSlug]);
            return $next($request);
        }

        // If tenant is a slug string, find the tenant
        if (is_string($tenantSlug)) {
            $tenant = Tenant::where('slug', $tenantSlug)
                ->where('is_active', true)
                ->first();

            if (!$tenant) {
                abort(404, 'Tenant not found or inactive.');
            }

            // Store in request for easy access
            $request->merge(['current_tenant' => $tenant]);
        }

        return $next($request);
    }
}
