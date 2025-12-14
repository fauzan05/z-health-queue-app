<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CounterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\OperatorDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\QueueDisplayController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceKioskController;
use App\Http\Controllers\TenantHomeController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ============================================================================
// GLOBAL ROUTES (No Tenant Context)
// ============================================================================

// Redirect root based on authentication status and role
Route::get('/', function () {
    // If user is authenticated, redirect based on role
    if (Auth::check()) {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->load(['tenant', 'role']);

        // 1. SUPER ADMIN - Redirect to admin dashboard
        if (is_null($user->id_tenant) && $user->role->slug === 'super-admin') {
            return redirect()->route('admin.dashboard');
        }

        // 2. SECURITY: If id_tenant NULL but role is NOT super-admin (invalid configuration)
        if (is_null($user->id_tenant) && $user->role->slug !== 'super-admin') {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Invalid account configuration. Please contact administrator.',
            ]);
        }

        $tenant = $user->tenant;

        // 3. OPERATOR - Redirect to operator dashboard
        if ($user->role->slug === 'operator') {
            return redirect()->route('tenant.operator.dashboard', ['tenant' => $tenant->slug]);
        }

        // 4. ADMIN (Tenant) - Redirect to tenant home/landing page
        if ($user->role->slug === 'admin') {
            return redirect()->route('tenant.home', ['tenant' => $tenant->slug]);
        }

        // 5. FALLBACK - Other custom roles, redirect to tenant home
        if ($tenant) {
            return redirect()->route('tenant.home', ['tenant' => $tenant->slug]);
        }
    }

    // If not authenticated, show login page
    return Inertia::render('Auth/Login', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'canResetPassword' => Route::has('password.request'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// ============================================================================
// SUPER ADMIN ROUTES
// ============================================================================

Route::prefix('admin')
    ->middleware(['auth', 'super_admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Tenant Management
        Route::get('/tenants', [AdminDashboardController::class, 'tenants'])->name('tenants.index');
        Route::get('/tenants/create', [AdminDashboardController::class, 'createTenant'])->name('tenants.create');
        Route::post('/tenants', [AdminDashboardController::class, 'storeTenant'])->name('tenants.store');
        Route::get('/tenants/{tenant}', [AdminDashboardController::class, 'showTenant'])->name('tenants.show');
        Route::post('/tenants/{tenant}/toggle-status', [AdminDashboardController::class, 'toggleTenantStatus'])->name('tenants.toggle-status');
    });

// ============================================================================
// TENANT ROUTES (Multi-Tenant Context)
// ============================================================================

Route::prefix('{tenant:slug}')
    ->middleware(['tenant.identify'])
    ->name('tenant.')
    ->group(function () {

        // --------------------------------------------------------------------
        // PUBLIC ROUTES (No Authentication Required)
        // --------------------------------------------------------------------
        
        // Service Kiosk - Public page for taking tickets
        Route::get('/kiosk', [ServiceKioskController::class, 'index'])
            ->name('kiosk');
        Route::post('/kiosk/generate-ticket', [ServiceKioskController::class, 'generateTicket'])
            ->name('kiosk.generate-ticket');
        Route::get('/kiosk/download-ticket/{ticket}', [ServiceKioskController::class, 'downloadTicket'])
            ->name('kiosk.download-ticket');

        // Queue Display Monitor - Public page for viewing queue
        Route::get('/display', [QueueDisplayController::class, 'index'])
            ->name('display');

        // Queue Tracking - Public page for tracking queue status via QR code
        Route::get('/track/{ticket}', [\App\Http\Controllers\QueueTrackingController::class, 'show'])
            ->name('track.show');
        Route::get('/track/{ticket}/status', [\App\Http\Controllers\QueueTrackingController::class, 'status'])
            ->name('track.status');

        // --------------------------------------------------------------------
        // TENANT ADMIN ROUTES
        // --------------------------------------------------------------------

        // Landing page - Choose between Dashboard/Kiosk/Display
        Route::get('/home', [TenantHomeController::class, 'index'])
            ->middleware(['auth', 'tenant.belongs', 'role:admin'])
            ->name('home');

        // Admin Dashboard Routes (Grouped under /dashboard prefix)
        Route::prefix('dashboard')
            ->middleware(['auth', 'tenant.belongs', 'role:admin'])
            ->name('dashboard.')
            ->group(function () {
                // Dashboard overview/statistics
                Route::get('/', [DashboardController::class, 'index'])->name('index');

                // Services Management - CRUD
                Route::resource('services', ServiceController::class)
                    ->parameters(['services' => 'service:id_service']);

                // Counters Management - CRUD
                Route::resource('counters', CounterController::class)
                    ->parameters(['counters' => 'counter:id_counter']);
                
                // Counter Sessions
                Route::get('counters/{counter:id_counter}/sessions', [CounterController::class, 'getSessions'])
                    ->name('counters.sessions');
                Route::post('counters/{counter:id_counter}/sessions/open', [CounterController::class, 'openSession'])
                    ->name('counters.sessions.open');
                Route::post('counters/{counter:id_counter}/sessions/{session}/close', [CounterController::class, 'closeSession'])
                    ->name('counters.sessions.close');

                // Queue Management - Monitoring
                Route::get('queues', [QueueController::class, 'index'])->name('queues.index');

                // Operators Management - CRUD
                Route::resource('operators', OperatorController::class)
                    ->parameters(['operators' => 'operator:id_user']);

                // Settings Management
                Route::get('settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
                Route::put('settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
            });

        // --------------------------------------------------------------------
        // OPERATOR ROUTES
        // --------------------------------------------------------------------

        // Operator Panel - Direct access for operators
        Route::prefix('operator')
            ->middleware(['auth', 'tenant.belongs', 'role:operator'])
            ->name('operator.')
            ->group(function () {
                Route::get('/dashboard', [OperatorDashboardController::class, 'index'])->name('dashboard');
                Route::post('/call-next', [OperatorDashboardController::class, 'callNext'])->name('call-next');
                Route::post('/recall', [OperatorDashboardController::class, 'recall'])->name('recall');
                Route::post('/complete', [OperatorDashboardController::class, 'complete'])->name('complete');
                Route::post('/skip', [OperatorDashboardController::class, 'skip'])->name('skip');
            });
    });

// ============================================================================
// PROFILE ROUTES (All Authenticated Users)
// ============================================================================

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
