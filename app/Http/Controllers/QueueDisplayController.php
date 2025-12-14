<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Counter;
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
        // Get the most recently called queue (untuk highlight utama)
        $currentQueue = QueueEntry::whereHas('ticket', function ($query) use ($tenant) {
            $query->where('id_tenant', $tenant->id_tenant)
                  ->whereDate('transaction_date', Carbon::today())
                  ->whereNull('deleted_at');
        })
        ->whereIn('status', ['called', 'serving'])
        ->whereNull('deleted_at')
        ->with(['ticket.targetService', 'service', 'counter'])
        ->orderBy('called_at', 'desc')
        ->first();

        // Get all active counters for this tenant
        $activeCounters = Counter::where('id_tenant', $tenant->id_tenant)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('name', 'asc')
            ->get();

        // Get current queue entries that are being served or called
        $currentQueueEntries = QueueEntry::whereHas('ticket', function ($query) use ($tenant) {
            $query->where('id_tenant', $tenant->id_tenant)
                  ->whereDate('transaction_date', Carbon::today())
                  ->whereNull('deleted_at');
        })
        ->whereIn('status', ['called', 'serving'])
        ->whereNull('deleted_at')
        ->whereNotNull('id_counter')
        ->with(['ticket.targetService', 'service', 'counter'])
        ->get()
        ->groupBy('id_counter')
        ->map(function ($queues) {
            // Get the most recent queue for this counter
            return $queues->sortByDesc('called_at')->first();
        });

        // Format current queue data (highlight utama)
        $currentQueueData = null;
        if ($currentQueue) {
            $currentQueueData = [
                'number' => $currentQueue->ticket->ticket_code,
                'counter' => $currentQueue->counter ? $currentQueue->counter->name : '-',
                'service' => $currentQueue->service ? $currentQueue->service->name : '-',
            ];
        }

        // Format counter queues data - show all active counters with their current queue
        $counterQueuesData = $activeCounters->map(function ($counter) use ($currentQueueEntries) {
            $queueEntry = $currentQueueEntries->get($counter->id_counter);
            
            if ($queueEntry) {
                return [
                    'counter_id' => $counter->id_counter,
                    'counter' => $counter->name,
                    'number' => $queueEntry->ticket->ticket_code,
                    'service' => $queueEntry->service ? $queueEntry->service->name : '-',
                    'status' => $queueEntry->status,
                    'has_queue' => true,
                ];
            }
            
            // Counter has no current queue
            return [
                'counter_id' => $counter->id_counter,
                'counter' => $counter->name,
                'number' => null,
                'service' => null,
                'status' => null,
                'has_queue' => false,
            ];
        })->toArray();

        return Inertia::render('Tenant/Display', [
            'tenant' => $tenant,
            'currentQueue' => $currentQueueData,
            'counterQueues' => $counterQueuesData,
        ]);
    }
}
