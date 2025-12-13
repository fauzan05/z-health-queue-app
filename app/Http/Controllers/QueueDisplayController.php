<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\QueueEntry;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Carbon\Carbon;

class QueueDisplayController extends Controller
{
    /**
     * Display the queue monitor (public - for viewing queue status).
     */
    public function index(Tenant $tenant): Response
    {
        // Get current serving queue entry
        $currentQueue = QueueEntry::whereHas('ticket', function ($query) use ($tenant) {
            $query->where('id_tenant', $tenant->id_tenant)
                  ->whereDate('transaction_date', Carbon::today())
                  ->whereNull('deleted_at');
        })
        ->where('status', 'serving')
        ->whereNull('deleted_at')
        ->with(['ticket.targetService', 'service', 'counter'])
        ->orderBy('served_at', 'desc')
        ->first();

        // Get upcoming queues (waiting or called status)
        $upcomingQueues = QueueEntry::whereHas('ticket', function ($query) use ($tenant) {
            $query->where('id_tenant', $tenant->id_tenant)
                  ->whereDate('transaction_date', Carbon::today())
                  ->whereNull('deleted_at');
        })
        ->whereIn('status', ['waiting', 'called'])
        ->whereNull('deleted_at')
        ->with(['ticket.targetService', 'service', 'counter'])
        ->orderBy('priority', 'desc')
        ->orderBy('check_in_at', 'asc')
        ->limit(10)
        ->get();

        // Format current queue data
        $currentQueueData = null;
        if ($currentQueue) {
            $currentQueueData = [
                'number' => $currentQueue->ticket->ticket_code,
                'counter' => $currentQueue->counter ? $currentQueue->counter->name : '-',
                'service' => $currentQueue->service ? $currentQueue->service->name : '-',
            ];
        }

        // Format upcoming queues data
        $upcomingQueuesData = $upcomingQueues->map(function ($queue) {
            return [
                'number' => $queue->ticket->ticket_code,
                'counter' => $queue->counter ? $queue->counter->name : '-',
                'service' => $queue->service ? $queue->service->name : '-',
            ];
        })->toArray();

        return Inertia::render('Tenant/Display', [
            'tenant' => $tenant,
            'currentQueue' => $currentQueueData,
            'upcomingQueues' => $upcomingQueuesData,
        ]);
    }
}
