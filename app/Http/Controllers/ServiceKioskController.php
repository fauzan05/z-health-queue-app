<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ServiceKioskController extends Controller
{
    /**
     * Display the service kiosk page (public - for taking tickets).
     */
    public function index(Tenant $tenant): Response
    {
        // Get all services that are visible on kiosk for this tenant
        $services = Service::where('id_tenant', $tenant->id_tenant)
            ->where('is_kiosk_visible', true)
            ->orderBy('name')
            ->get();

        return Inertia::render('Tenant/Services', [
            'tenant' => $tenant,
            'services' => $services,
        ]);
    }
}
