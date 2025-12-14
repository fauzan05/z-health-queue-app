<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Counter;
use App\Models\Ticket;
use App\Models\QueueEntry;
use App\Models\CounterSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request, \App\Models\Tenant $tenant)
    {
        $user = $request->user();
        $tenantId = $user->id_tenant;
        $today = Carbon::today();

        // Stats Cards Data
        $stats = [
            'total_services' => Service::where('id_tenant', $tenantId)
                ->where('is_kiosk_visible', true)
                ->whereNull('deleted_at')
                ->count(),
            
            'total_counters' => Counter::where('id_tenant', $tenantId)
                ->where('is_active', true)
                ->whereNull('deleted_at')
                ->count(),
            
            'total_queue_today' => Ticket::where('id_tenant', $tenantId)
                ->whereDate('transaction_date', $today)
                ->whereNull('deleted_at')
                ->count(),
            
            'active_counters' => CounterSession::where('id_tenant', $tenantId)
                ->whereNull('closed_at')
                ->whereNull('deleted_at')
                ->count(),
        ];

        // Chart 1: Tren Antrian 7 Hari Terakhir
        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Ticket::where('id_tenant', $tenantId)
                ->whereDate('transaction_date', $date)
                ->whereNull('deleted_at')
                ->count();
            
            $last7Days[] = [
                'date' => $date->format('Y-m-d'),
                'day' => $date->format('D'),
                'count' => $count,
            ];
        }

        // Chart 2: Antrian per Layanan Hari Ini
        $queueByService = Ticket::where('tickets.id_tenant', $tenantId)
            ->whereDate('tickets.transaction_date', $today)
            ->join('services', 'tickets.target_service_id', '=', 'services.id_service')
            ->select('services.name', DB::raw('count(*) as total'))
            ->whereNull('tickets.deleted_at')
            ->whereNull('services.deleted_at')
            ->groupBy('services.id_service', 'services.name')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->name,
                    'total' => $item->total,
                ];
            });

        // Chart 3: Status Antrian Real-time
        $queueStatus = QueueEntry::join('tickets', 'queue_entries.id_ticket', '=', 'tickets.id_ticket')
            ->where('tickets.id_tenant', $tenantId)
            ->whereDate('tickets.transaction_date', $today)
            ->select('queue_entries.status', DB::raw('count(*) as total'))
            ->whereNull('queue_entries.deleted_at')
            ->whereNull('tickets.deleted_at')
            ->groupBy('queue_entries.status')
            ->get()
            ->map(function ($item) {
                return [
                    'status' => ucfirst($item->status),
                    'total' => $item->total,
                ];
            });

        // Recent Activities (for display)
        $recentActivities = QueueEntry::join('tickets', 'queue_entries.id_ticket', '=', 'tickets.id_ticket')
            ->join('services', 'queue_entries.id_service', '=', 'services.id_service')
            ->leftJoin('counters', 'queue_entries.id_counter', '=', 'counters.id_counter')
            ->where('tickets.id_tenant', $tenantId)
            ->whereDate('tickets.transaction_date', $today)
            ->select(
                'queue_entries.status',
                'tickets.ticket_code',
                'services.name as service_name',
                'counters.name as counter_name',
                'queue_entries.updated_at'
            )
            ->whereNull('queue_entries.deleted_at')
            ->whereNull('tickets.deleted_at')
            ->orderBy('queue_entries.updated_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'description' => $this->formatActivity($item),
                    'time' => Carbon::parse($item->updated_at)->diffForHumans(),
                ];
            });

        return Inertia::render('Tenant/Dashboard/Dashboard', [
            'tenant' => $tenant,
            'stats' => $stats,
            'charts' => [
                'trendLast7Days' => $last7Days,
                'queueByService' => $queueByService,
                'queueStatus' => $queueStatus,
            ],
            'recentActivities' => $recentActivities,
        ]);
    }

    private function formatActivity($item)
    {
        $statusMessages = [
            'waiting' => "Antrian {$item->ticket_code} menunggu di {$item->service_name}",
            'called' => "Antrian {$item->ticket_code} dipanggil di {$item->counter_name}",
            'serving' => "Loket {$item->counter_name} melayani {$item->ticket_code}",
            'completed' => "Antrian {$item->ticket_code} selesai dilayani",
            'skipped' => "Antrian {$item->ticket_code} dilewati",
            'transferred' => "Antrian {$item->ticket_code} ditransfer",
        ];

        return $statusMessages[$item->status] ?? "Update antrian {$item->ticket_code}";
    }
}
