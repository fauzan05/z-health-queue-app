<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Models\CounterService;
use App\Models\Service;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class CounterController extends Controller
{
    /**
     * Display a listing of counters with pagination, filtering, and sorting
     */
    public function index(Request $request, Tenant $tenant)
    {
        $query = Counter::query()
            ->where('id_tenant', $tenant->id_tenant)
            ->with(['services', 'updatedBy']);

        // Search
        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        // Filter by status
        if ($request->has('is_active') && $request->input('is_active') !== '') {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Sorting
        $sortField = $request->input('sort', 'name');
        $sortDirection = $request->input('direction', 'asc');
        
        $allowedSortFields = ['name', 'is_active', 'updated_at'];
        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        }

        // Pagination
        $perPage = $request->input('per_page', 10);
        $counters = $query->paginate($perPage)->withQueryString();

        // Get all services for the modal
        $services = Service::where('id_tenant', $tenant->id_tenant)
            ->orderBy('name')
            ->get(['id_service', 'name', 'letter_code']);

        // Get all operators
        $operators = \App\Models\User::query()
            ->with(['counterSessions' => function ($q) {
                $q->whereNull('closed_at')->with('counter');
            }])
            ->where('id_tenant', $tenant->id_tenant)
            ->whereHas('role', function ($q) {
                $q->where('slug', 'operator');
            })
            ->orderBy('name')
            ->get(['id_user', 'name', 'email']);

        return Inertia::render('Tenant/Counters/Index', [
            'tenant' => $tenant,
            'counters' => $counters,
            'services' => $services,
            'operators' => $operators,
            'filters' => $request->only(['search', 'is_active', 'sort', 'direction', 'per_page']),
        ]);
    }

    /**
     * Store a newly created counter
     */
    public function store(Request $request, Tenant $tenant)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'is_active' => 'required|boolean',
                'services' => 'nullable|array',
                'services.*' => 'exists:services,id_service',
            ]);

            DB::beginTransaction();

            // Create counter
            $counter = Counter::create([
                'id_tenant' => $tenant->id_tenant,
                'name' => $validated['name'],
                'is_active' => $validated['is_active'],
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            // Attach services if provided
            if (!empty($validated['services'])) {
                foreach ($validated['services'] as $serviceId) {
                    CounterService::create([
                        'id_counter' => $counter->id_counter,
                        'id_service' => $serviceId,
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('tenant.dashboard.counters.index', ['tenant' => $tenant->slug])
                ->with('success', 'Loket berhasil ditambahkan.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating counter: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menambahkan loket.'])->withInput();
        }
    }

    /**
     * Update the specified counter
     */
    public function update(Request $request, Tenant $tenant, Counter $counter)
    {
        try {
            // Ensure counter belongs to tenant
            if ($counter->id_tenant !== $tenant->id_tenant) {
                abort(403, 'Unauthorized action.');
            }

            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'is_active' => 'required|boolean',
                'services' => 'nullable|array',
                'services.*' => 'exists:services,id_service',
            ]);

            DB::beginTransaction();

            // Update counter
            $counter->update([
                'name' => $validated['name'],
                'is_active' => $validated['is_active'],
                'updated_by' => Auth::id(),
            ]);

            // Sync services professionally
            $newServiceIds = $validated['services'] ?? [];
            $existingServices = CounterService::where('id_counter', $counter->id_counter)
                ->pluck('id_service')
                ->toArray();

            // Remove services that are no longer selected
            $servicesToRemove = array_diff($existingServices, $newServiceIds);
            if (!empty($servicesToRemove)) {
                CounterService::where('id_counter', $counter->id_counter)
                    ->whereIn('id_service', $servicesToRemove)
                    ->delete();
            }

            // Add new services that don't exist yet
            $servicesToAdd = array_diff($newServiceIds, $existingServices);
            if (!empty($servicesToAdd)) {
                foreach ($servicesToAdd as $serviceId) {
                    CounterService::create([
                        'id_counter' => $counter->id_counter,
                        'id_service' => $serviceId,
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('tenant.dashboard.counters.index', ['tenant' => $tenant->slug])
                ->with('success', 'Loket berhasil diperbarui.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating counter: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui loket.'])->withInput();
        }
    }

    /**
     * Remove the specified counter
     */
    public function destroy(Tenant $tenant, Counter $counter)
    {
        try {
            // Ensure counter belongs to tenant
            if ($counter->id_tenant !== $tenant->id_tenant) {
                abort(403, 'Unauthorized action.');
            }

            DB::beginTransaction();

            // Soft delete related counter services
            CounterService::where('id_counter', $counter->id_counter)->delete();

            // Soft delete counter
            $counter->delete();

            DB::commit();

            return redirect()
                ->route('tenant.dashboard.counters.index', ['tenant' => $tenant->slug])
                ->with('success', 'Loket berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting counter: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus loket.']);
        }
    }

    /**
     * Get counter sessions
     */
    public function getSessions(Tenant $tenant, Counter $counter)
    {
        $sessions = \App\Models\CounterSession::where('id_counter', $counter->id_counter)
            ->with('user')
            ->orderBy('opened_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json(['sessions' => $sessions]);
    }

    /**
     * Open counter session
     */
    public function openSession(Request $request, Tenant $tenant, Counter $counter)
    {
        $validated = $request->validate([
            'id_user' => 'required|exists:users,id_user',
        ]);

        // Check if operator already has an active session
        $existingSession = \App\Models\CounterSession::where('id_user', $validated['id_user'])
            ->whereNull('closed_at')
            ->first();

        if ($existingSession) {
            return back()->withErrors(['error' => 'Operator sudah memiliki sesi aktif di loket lain.']);
        }

        // Check if counter already has an active session
        $counterSession = \App\Models\CounterSession::where('id_counter', $counter->id_counter)
            ->whereNull('closed_at')
            ->first();

        if ($counterSession) {
            return back()->withErrors(['error' => 'Loket sudah memiliki sesi aktif.']);
        }

        \App\Models\CounterSession::create([
            'id_tenant' => $tenant->id_tenant,
            'id_counter' => $counter->id_counter,
            'id_user' => $validated['id_user'],
            'opened_at' => now(),
            'created_by' => $request->user()->id_user,
            'updated_by' => $request->user()->id_user,
        ]);

        // Get updated sessions
        $sessions = \App\Models\CounterSession::where('id_counter', $counter->id_counter)
            ->with('user')
            ->orderBy('opened_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Sesi operator berhasil dibuka.',
            'sessions' => $sessions,
        ]);
    }

    /**
     * Close counter session
     */
    public function closeSession(Request $request, Tenant $tenant, Counter $counter, $session)
    {
        $counterSession = \App\Models\CounterSession::findOrFail($session);

        if ($counterSession->id_counter !== $counter->id_counter) {
            abort(403, 'Unauthorized action.');
        }

        if ($counterSession->closed_at) {
            return back()->withErrors(['error' => 'Sesi sudah ditutup.']);
        }

        $counterSession->update([
            'closed_at' => now(),
            'updated_by' => $request->user()->id_user,
        ]);

        // Get updated sessions
        $sessions = \App\Models\CounterSession::where('id_counter', $counter->id_counter)
            ->with('user')
            ->orderBy('opened_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Sesi operator berhasil ditutup.',
            'sessions' => $sessions,
        ]);
    }
}
