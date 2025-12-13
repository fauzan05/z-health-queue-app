<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class ServiceController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index(Request $request, Tenant $tenant): Response
    {
        $query = Service::where('id_tenant', $tenant->id_tenant)
            ->with(['updatedBy:id_user,name']);

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('letter_code', 'like', "%{$search}%");
            });
        }

        // Filter by flow_type
        if ($flowType = $request->input('flow_type')) {
            $query->where('flow_type', $flowType);
        }

        // Filter by is_kiosk_visible
        if ($request->has('is_kiosk_visible') && $request->input('is_kiosk_visible') !== '') {
            $query->where('is_kiosk_visible', $request->boolean('is_kiosk_visible'));
        }

        // Filter by is_registration
        if ($request->has('is_registration') && $request->input('is_registration') !== '') {
            $query->where('is_registration', $request->boolean('is_registration'));
        }

        // Sorting
        $sortField = $request->input('sort', 'name');
        $sortDirection = $request->input('direction', 'asc');
        
        $allowedSorts = ['name', 'letter_code', 'flow_type', 'is_kiosk_visible', 'created_at', 'updated_at'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderBy('name', 'asc');
        }

        // Pagination
        $services = $query->paginate($request->input('per_page', 10))
            ->withQueryString();

        return Inertia::render('Tenant/Services/Index', [
            'tenant' => $tenant,
            'services' => $services,
            'filters' => $request->only(['search', 'flow_type', 'is_kiosk_visible', 'is_registration', 'sort', 'direction', 'per_page']),
        ]);
    }

    /**
     * Show the form for creating a new service.
     */
    public function create(Tenant $tenant): Response
    {
        return Inertia::render('Tenant/Services/Form', [
            'tenant' => $tenant,
            'service' => null,
        ]);
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'letter_code' => ['required', 'size:3', 'regex:/^[A-Z0-9]{3}$/'],
            'flow_type' => ['nullable', 'in:direct,via_registration'],
            'is_kiosk_visible' => ['nullable', 'boolean'],
            'is_registration' => ['boolean'],
        ]);

        $validated['is_kiosk_visible'] = $validated['is_kiosk_visible'] ?? false;

        // Check if letter_code already exists for this tenant
        $existingService = Service::where('id_tenant', $tenant->id_tenant)
            ->where('letter_code', $validated['letter_code'])
            ->whereNull('deleted_at')
            ->first();

        if ($existingService) {
            return back()->withErrors([
                'letter_code' => 'Kode layanan sudah digunakan untuk tenant ini.',
            ])->withInput();
        }

        try {
            Service::create([
                'id_service' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => $validated['name'],
                'letter_code' => strtoupper($validated['letter_code']),
                'flow_type' => $validated['flow_type'] ?? null,
                'is_kiosk_visible' => $validated['is_kiosk_visible'] ?? null,
                'is_registration' => $validated['is_registration'] ?? false,
                'created_by' => $request->user()->id_user,
                'updated_by' => $request->user()->id_user,
            ]);

            return redirect()->route('tenant.dashboard.services.index', ['tenant' => $tenant->slug])
                ->with('success', 'Layanan berhasil ditambahkan.');
        } catch (\Exception $e) {
            \Log::error('Error creating service: ' . $e->getMessage(), [
                'tenant_id' => $tenant->id_tenant,
                'data' => $validated,
            ]);

            return back()->withErrors([
                'general' => 'Terjadi kesalahan saat menyimpan layanan. Silakan coba lagi.',
            ])->withInput();
        }
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Tenant $tenant, Service $service): Response
    {
        // Ensure service belongs to tenant
        if ($service->id_tenant !== $tenant->id_tenant) {
            abort(404);
        }

        return Inertia::render('Tenant/Services/Form', [
            'tenant' => $tenant,
            'service' => $service,
        ]);
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Tenant $tenant, Service $service): RedirectResponse
    {
        // Ensure service belongs to tenant
        if ($service->id_tenant !== $tenant->id_tenant) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'letter_code' => ['required', 'string', 'size:3', 'regex:/^[A-Z0-9]{3}$/'],
            'flow_type' => ['nullable', 'in:direct,via_registration'],
            'is_kiosk_visible' => ['nullable', 'boolean'],
            'is_registration' => ['boolean'],
        ]);

        // Check if letter_code already exists for this tenant (excluding current service)
        $existingService = Service::where('id_tenant', $tenant->id_tenant)
            ->where('letter_code', $validated['letter_code'])
            ->where('id_service', '!=', $service->id_service)
            ->whereNull('deleted_at')
            ->first();

        if ($existingService) {
            return back()->withErrors([
                'letter_code' => 'Kode layanan sudah digunakan untuk tenant ini.',
            ])->withInput();
        }

        // Check if trying to set as registration service
        if ($validated['is_registration'] ?? false) {
            $existingRegistration = Service::where('id_tenant', $tenant->id_tenant)
                ->where('is_registration', true)
                ->where('id_service', '!=', $service->id_service)
                ->whereNull('deleted_at')
                ->first();

            if ($existingRegistration) {
                return back()->withErrors([
                    'is_registration' => 'Sudah ada layanan pendaftaran untuk tenant ini: ' . $existingRegistration->name,
                ])->withInput();
            }
        }

        try {
            $service->update([
                'name' => $validated['name'],
                'letter_code' => strtoupper($validated['letter_code']),
                'flow_type' => $validated['flow_type'] ?? null,
                'is_kiosk_visible' => $validated['is_kiosk_visible'] ?? null,
                'is_registration' => $validated['is_registration'] ?? false,
                'updated_by' => $request->user()->id_user,
            ]);

            return redirect()->route('tenant.services.index', ['tenant' => $tenant->slug])
                ->with('success', 'Layanan berhasil diperbarui.');
        } catch (\Exception $e) {
            \Log::error('Error updating service: ' . $e->getMessage(), [
                'service_id' => $service->id_service,
                'tenant_id' => $tenant->id_tenant,
                'data' => $validated,
            ]);

            return back()->withErrors([
                'general' => 'Terjadi kesalahan saat memperbarui layanan. Silakan coba lagi.',
            ])->withInput();
        }
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Tenant $tenant, Service $service): RedirectResponse
    {
        // Ensure service belongs to tenant
        if ($service->id_tenant !== $tenant->id_tenant) {
            abort(404);
        }

        $service->delete();

        return redirect()->route('tenant.dashboard.services.index', ['tenant' => $tenant->slug])
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
