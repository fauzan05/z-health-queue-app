<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->load(['tenant', 'role']);

        // 1. SUPER ADMIN CHECK (double validation)
        if (is_null($user->id_tenant) && $user->role->slug === 'super-admin') {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        // 2. SECURITY: If id_tenant NULL but role is NOT super-admin (invalid configuration)
        if (is_null($user->id_tenant) && $user->role->slug !== 'super-admin') {
            Auth::guard('web')->logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Invalid account configuration. Please contact administrator.',
            ]);
        }

        $tenant = $user->tenant;
        // 3. OPERATOR - Direct to operator panel
        if ($user->role->slug === 'operator') {
            return redirect()->intended(route('tenant.operator.dashboard', ['tenant' => $tenant->slug], absolute: false));
        }

        // 4. ADMIN - To landing page (choose menu)
        if ($user->role->slug === 'admin') {
            return redirect()->intended(route('tenant.home', ['tenant' => $tenant->slug], absolute: false));
        }

        // 5. FALLBACK - Other custom roles
        return redirect()->intended(route('tenant.home', ['tenant' => $tenant->slug], absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
