<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OperatorDashboardController extends Controller
{
    /**
     * Display the operator dashboard.
     */
    public function index(Tenant $tenant): Response
    {
        $user = auth()->user()->load(['role', 'tenant']);

        return Inertia::render('Operator/Dashboard', [
            'user' => $user,
            'tenant' => $tenant,
        ]);
    }
}
