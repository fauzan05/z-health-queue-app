<?php

namespace App\Http\Controllers;

use App\Models\QueueEntry;
use App\Models\Tenant;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QueueTrackingController extends Controller
{
    /**
     * Display queue tracking page for a specific ticket
     */
    public function show(Tenant $tenant, $ticketId): Response
    {
        $ticket = Ticket::with([
            'targetService',
            'queueEntries' => function($query) {
                $query->with(['service', 'counter'])
                    ->orderBy('created_at', 'desc');
            }
        ])->findOrFail($ticketId);

        // Verify ticket belongs to tenant
        if ($ticket->id_tenant !== $tenant->id_tenant) {
            abort(403, 'Tiket tidak ditemukan.');
        }

        // Get current active queue entry
        $currentQueue = $ticket->queueEntries()
            ->whereIn('status', ['waiting', 'called', 'serving'])
            ->with(['service', 'counter'])
            ->first();

        // Count queue ahead (same service, waiting or called status, earlier check_in)
        $queueAhead = 0;
        if ($currentQueue && in_array($currentQueue->status, ['waiting', 'called'])) {
            $queueAhead = QueueEntry::where('id_service', $currentQueue->id_service)
                ->whereIn('status', ['waiting', 'called'])
                ->where('check_in_at', '<', $currentQueue->check_in_at)
                ->count();
        }

        // Get completed queue entries
        $completedQueues = $ticket->queueEntries()
            ->whereIn('status', ['completed', 'cancelled', 'no_show'])
            ->with(['service', 'counter'])
            ->orderBy('completed_at', 'desc')
            ->get();

        return Inertia::render('Tenant/QueueTracking', [
            'tenant' => $tenant,
            'ticket' => $ticket,
            'currentQueue' => $currentQueue,
            'queueAhead' => $queueAhead,
            'completedQueues' => $completedQueues,
        ]);
    }

    /**
     * API endpoint to get real-time queue status
     */
    public function status(Tenant $tenant, $ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);

        // Verify ticket belongs to tenant
        if ($ticket->id_tenant !== $tenant->id_tenant) {
            abort(403, 'Tiket tidak ditemukan.');
        }

        // Get current active queue entry
        $currentQueue = $ticket->queueEntries()
            ->whereIn('status', ['waiting', 'called', 'serving'])
            ->with(['service', 'counter'])
            ->first();

        if (!$currentQueue) {
            return response()->json([
                'status' => 'completed',
                'message' => 'Antrian Anda sudah selesai',
            ]);
        }

        // Count queue ahead
        $queueAhead = 0;
        if (in_array($currentQueue->status, ['waiting', 'called'])) {
            $queueAhead = QueueEntry::where('id_service', $currentQueue->id_service)
                ->whereIn('status', ['waiting', 'called'])
                ->where('check_in_at', '<', $currentQueue->check_in_at)
                ->count();
        }

        return response()->json([
            'status' => $currentQueue->status,
            'ticket_code' => $ticket->ticket_code,
            'service_name' => $currentQueue->service->name,
            'counter_number' => $currentQueue->counter?->counter_number,
            'queue_ahead' => $queueAhead,
            'called_at' => $currentQueue->called_at?->format('H:i'),
            'estimated_wait_minutes' => $queueAhead * 5, // Estimasi 5 menit per antrian
        ]);
    }
}
