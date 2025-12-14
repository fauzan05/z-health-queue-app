<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use App\Models\QueueEntry;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    /**
     * Display the super admin dashboard.
     */
    public function index(): Response
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->load(['role']);

        // Get statistics
        $totalTenants = Tenant::count();
        $activeTenants = Tenant::where('is_active', true)->count();
        $totalUsers = User::count();
        $totalServices = Service::count();

        // Today's queue statistics across all tenants
        $todayQueues = QueueEntry::whereDate('created_at', today())->count();
        $todayCompleted = QueueEntry::whereDate('created_at', today())
            ->where('status', 'completed')
            ->count();

        // Recent tenants
        $recentTenants = Tenant::with(['admin.role'])
            ->latest()
            ->limit(5)
            ->get();

        // Tenant activity (queues per tenant today)
        $tenantActivity = Tenant::select('tenants.*')
            ->withCount(['tickets as today_queues' => function ($query) {
                $query->whereDate('created_at', today());
            }])
            ->orderBy('today_queues', 'desc')
            ->limit(10)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'user' => $user,
            'stats' => [
                'total_tenants' => $totalTenants,
                'active_tenants' => $activeTenants,
                'total_users' => $totalUsers,
                'total_services' => $totalServices,
                'today_queues' => $todayQueues,
                'today_completed' => $todayCompleted,
            ],
            'recent_tenants' => $recentTenants,
            'tenant_activity' => $tenantActivity,
        ]);
    }

    /**
     * List all tenants
     */
    public function tenants(Request $request): Response
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $tenants = Tenant::query()
            ->with(['admin.role'])
            ->withCount(['users', 'services', 'counters'])
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate($perPage);

        return Inertia::render('Admin/Tenants/Index', [
            'tenants' => $tenants,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    /**
     * Show tenant details
     */
    public function showTenant(Tenant $tenant): Response
    {
        // Load relationships with explicit eager loading
        $tenant->load([
            'users' => function ($query) {
                $query->with('role');
            },
            'services',
            'counters.services',
        ]);

        // Get admin explicitly - find first user with Admin role
        $admin = $tenant->users->first(function ($user) {
            return $user->role && $user->role->slug === 'admin';
        });

        // Get queue statistics for this tenant through tickets relationship
        $stats = [
            'total_queues' => QueueEntry::whereHas('ticket', function ($query) use ($tenant) {
                $query->where('id_tenant', $tenant->id_tenant);
            })->count(),
            'today_queues' => QueueEntry::whereHas('ticket', function ($query) use ($tenant) {
                $query->where('id_tenant', $tenant->id_tenant);
            })->whereDate('queue_entries.created_at', today())->count(),
            'today_completed' => QueueEntry::whereHas('ticket', function ($query) use ($tenant) {
                $query->where('id_tenant', $tenant->id_tenant);
            })->whereDate('queue_entries.created_at', today())
                ->where('status', 'completed')
                ->count(),
            'this_month_queues' => QueueEntry::whereHas('ticket', function ($query) use ($tenant) {
                $query->where('id_tenant', $tenant->id_tenant);
            })->whereMonth('queue_entries.created_at', now()->month)
                ->whereYear('queue_entries.created_at', now()->year)
                ->count(),
        ];

        // Manually attach admin to tenant for the response
        $tenantData = $tenant->toArray();
        $tenantData['admin'] = $admin;

        return Inertia::render('Admin/Tenants/Show', [
            'tenant' => $tenantData,
            'stats' => $stats,
        ]);
    }

    /**
     * Toggle tenant active status
     */
    public function toggleTenantStatus(Tenant $tenant)
    {
        $tenant->update([
            'is_active' => !$tenant->is_active,
        ]);

        return back()->with('success', 'Status tenant berhasil diubah.');
    }

    /**
     * Show create tenant form
     */
    public function createTenant(): Response
    {
        return Inertia::render('Admin/Tenants/Create');
    }

    /**
     * Store new tenant
     */
    public function storeTenant(Request $request)
    {
        $validated = $request->validate([
            'tenant_name' => 'required|string|max:255',
            'admin_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::beginTransaction();
        try {
            // Generate slug from tenant name
            $slug = \Illuminate\Support\Str::slug($validated['tenant_name']);
            
            // Make sure slug is unique
            $originalSlug = $slug;
            $counter = 1;
            while (Tenant::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            // Create tenant
            $tenant = Tenant::create([
                'name' => $validated['tenant_name'],
                'slug' => $slug,
                'is_active' => true,
                'ticket_padding_digits' => 3,
            ]);

            // Create admin role for this tenant
            $adminRole = \App\Models\Role::create([
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Admin',
                'description' => 'Administrator tenant dengan akses penuh',
            ]);

            // Create admin user
            $adminUser = \App\Models\User::create([
                'id_tenant' => $tenant->id_tenant,
                'id_role' => $adminRole->id_role,
                'name' => $validated['admin_name'],
                'email' => $validated['email'],
                'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
                'email_verified_at' => now(), // Auto-verify email for admin-created tenants
            ]);

            DB::commit();

            return redirect()
                ->route('admin.tenants.show', $tenant->id_tenant)
                ->with('success', 'Tenant berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error creating tenant: ' . $e->getMessage());
            return back()
                ->withInput()
                ->withErrors(['error' => 'Gagal membuat tenant. Silakan coba lagi.']);
        }
    }
}
