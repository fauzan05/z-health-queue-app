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
    public function index(Tenant $tenant): Response
    {
        $services = Service::where('id_tenant', $tenant->id_tenant)
            ->with(['updatedBy:id_user,name'])
            ->orderBy('name')
            ->get();

        return Inertia::render('Tenant/Services/Index', [
            'tenant' => $tenant,
            'services' => $services,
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
            'letter_code' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'flow_type' => ['required', 'in:direct,via_registration'],
            'is_kiosk_visible' => ['boolean'],
        ]);

        // Check if letter_code already exists for this tenant
        $existingService = Service::where('id_tenant', $tenant->id_tenant)
            ->where('letter_code', $validated['letter_code'])
            ->whereNull('deleted_at')
            ->first();

        if ($existingService) {
            return back()->withErrors([
                'letter_code' => 'Kode layanan sudah digunakan untuk tenant ini.',
            ]);
        }

        $service = Service::create([
            'id_service' => Str::uuid(),
            'id_tenant' => $tenant->id_tenant,
            'name' => $validated['name'],
            'letter_code' => strtoupper($validated['letter_code']),
            'flow_type' => $validated['flow_type'],
            'is_kiosk_visible' => $validated['is_kiosk_visible'] ?? true,
            'created_by' => $request->user()->id_user,
            'updated_by' => $request->user()->id_user,
        ]);

        return redirect()->route('tenant.services.index', ['tenant' => $tenant->slug])
            ->with('success', 'Layanan berhasil ditambahkan.');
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
            'letter_code' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'flow_type' => ['required', 'in:direct,via_registration'],
            'is_kiosk_visible' => ['boolean'],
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
            ]);
        }

        $service->update([
            'name' => $validated['name'],
            'letter_code' => strtoupper($validated['letter_code']),
            'flow_type' => $validated['flow_type'],
            'is_kiosk_visible' => $validated['is_kiosk_visible'] ?? true,
            'updated_by' => $request->user()->id_user,
        ]);

        return redirect()->route('tenant.services.index', ['tenant' => $tenant->slug])
            ->with('success', 'Layanan berhasil diperbarui.');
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

        return redirect()->route('tenant.services.index', ['tenant' => $tenant->slug])
            ->with('success', 'Layanan berhasil dihapus.');
    }
}

