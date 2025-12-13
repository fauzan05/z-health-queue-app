<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OperatorDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QueueDisplayController;
use App\Http\Controllers\ServiceKioskController;
use App\Http\Controllers\TenantHomeController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ============================================================================
// GLOBAL ROUTES (No Tenant Context)
// ============================================================================

// Redirect root to login
Route::get('/', function () {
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
        
        // TODO: Add more super admin routes here
        // Route::resource('/tenants', TenantController::class);
        // Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics');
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
        Route::get('/services', [ServiceKioskController::class, 'index'])
            ->name('services');
        
        // Queue Display Monitor - Public page for viewing queue
        Route::get('/display', [QueueDisplayController::class, 'index'])
            ->name('display');
        
        // --------------------------------------------------------------------
        // TENANT ADMIN ROUTES
        // --------------------------------------------------------------------
        
        // Landing page - Choose between Dashboard/Kiosk/Display
        Route::get('/home', [TenantHomeController::class, 'index'])
            ->middleware(['auth', 'tenant.belongs', 'role:admin'])
            ->name('home');
        
        // Admin Dashboard - Full management features
        Route::prefix('dashboard')
            ->middleware(['auth', 'tenant.belongs', 'role:admin'])
            ->name('dashboard.')
            ->group(function () {
                Route::get('/', [DashboardController::class, 'index'])->name('index');
                
                // TODO: Add more tenant admin routes here
                // Route::resource('/services', ServiceController::class);
                // Route::resource('/counters', CounterController::class);
                // Route::resource('/operators', OperatorController::class);
                // Route::get('/reports', [ReportController::class, 'index'])->name('reports');
            });
        
        // --------------------------------------------------------------------
        // OPERATOR ROUTES
        // --------------------------------------------------------------------
        
        // Operator Panel - Direct access for operators
        Route::get('/operator/dashboard', [OperatorDashboardController::class, 'index'])
            ->middleware(['auth', 'tenant.belongs', 'role:operator'])
            ->name('operator.dashboard');
        
        // TODO: Add more operator routes here
        // Route::post('/operator/call-next', [OperatorController::class, 'callNext'])->name('operator.call-next');
        // Route::post('/operator/complete', [OperatorController::class, 'complete'])->name('operator.complete');
    });

// ============================================================================
// PROFILE ROUTES (All Authenticated Users)
// ============================================================================

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
