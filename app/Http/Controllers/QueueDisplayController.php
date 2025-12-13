<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QueueDisplayController extends Controller
{
    /**
     * Display the queue monitor (public - for viewing queue status).
     */
    public function index(Tenant $tenant): Response
    {
        return Inertia::render('Tenant/Display', [
            'tenant' => $tenant,
        ]);
    }
}
