<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Models\QueueEntry;
use App\Models\Service;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Inertia\Inertia;

class QueueController extends Controller
{
    public function index(Request $request, Tenant $tenant)
    {
        $query = QueueEntry::query()
            ->with(['ticket', 'service', 'counter', 'servedBy'])
            ->whereHas('ticket', function ($q) use ($tenant) {
                $q->where('id_tenant', $tenant->id_tenant);
            });

        // Filter by service
        if ($request->filled('service')) {
            $query->where('id_service', $request->service);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by counter
        if ($request->filled('counter')) {
            $query->where('id_counter', $request->counter);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('check_in_at', $request->date);
        }

        // Search by queue number
        if ($request->filled('search')) {
            $query->whereHas('ticket', function ($q) use ($request) {
                $q->where('queue_number', 'like', '%' . $request->search . '%');
            });
        }

        // Sorting
        $sortField = $request->input('sort', 'check_in_at');
        $sortDirection = $request->input('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $queues = $query->paginate(10)->withQueryString();

        // Calculate stats
        $today = now()->toDateString();
        $baseQuery = QueueEntry::whereHas('ticket', function ($q) use ($tenant) {
            $q->where('id_tenant', $tenant->id_tenant);
        })->whereDate('check_in_at', $today);

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'waiting' => (clone $baseQuery)->where('status', 'waiting')->count(),
            'serving' => (clone $baseQuery)->where('status', 'serving')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
        ];

        // Get filter options
        $services = Service::where('id_tenant', $tenant->id_tenant)
            ->where('is_active', true)
            ->get(['id_service', 'name']);

        $counters = Counter::where('id_tenant', $tenant->id_tenant)
            ->where('is_active', true)
            ->get(['id_counter', 'name']);

        return Inertia::render('Tenant/Queues/Index', [
            'tenant' => $tenant,
            'queues' => $queues,
            'stats' => $stats,
            'services' => $services,
            'counters' => $counters,
            'filters' => [
                'search' => $request->search,
                'service' => $request->service,
                'status' => $request->status,
                'counter' => $request->counter,
                'date' => $request->date,
            ],
        ]);
    }
}
