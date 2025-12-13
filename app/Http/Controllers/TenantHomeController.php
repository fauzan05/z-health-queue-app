<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TenantHomeController extends Controller
{
    /**
     * Display the tenant home page (landing page with menu options).
     */
    public function index(Tenant $tenant): Response
    {
        return Inertia::render('Tenant/Home', [
            'user' => auth()->user()->load(['role', 'tenant']),
            'tenant' => $tenant,
        ]);
    }
}
