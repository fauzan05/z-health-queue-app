<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class TenantHomeController extends Controller
{
    /**
     * Display the tenant home page (landing page with menu options).
     */
    public function index(Tenant $tenant): Response
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->load(['role', 'tenant']);

        return Inertia::render('Tenant/Home', [
            'user' => $user,
            'tenant' => $tenant,
        ]);
    }
}
