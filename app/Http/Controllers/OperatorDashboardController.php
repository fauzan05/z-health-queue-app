<?php

namespace App\Http\Controllers;

use App\Models\CounterSession;
use App\Models\QueueEntry;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        // Get active counter session for this operator
        $activeSession = CounterSession::where('id_user', $user->id_user)
            ->whereNull('closed_at')
            ->with(['counter.services'])
            ->first();

        $currentQueue = null;
        $waitingQueues = [];
        $todayStats = [
            'total_served' => 0,
            'average_time' => 0,
            'remaining' => 0,
        ];

        if ($activeSession) {
            $counter = $activeSession->counter;

            // Get current queue being served by this operator
            $currentQueue = QueueEntry::where('id_counter', $counter->id_counter)
                ->where('status', 'serving')
                ->where('id_user', $user->id_user)
                ->with(['ticket.service'])
                ->first();

            // Get waiting queues for services handled by this counter
            $serviceIds = $counter->services->pluck('id_service')->toArray();
            
            $waitingQueues = QueueEntry::whereIn('id_service', $serviceIds)
                ->where('status', 'waiting')
                ->whereDate('created_at', today())
                ->with(['ticket.service'])
                ->orderBy('created_at', 'asc')
                ->limit(10)
                ->get();

            // Today's statistics for this operator
            $todayQueues = QueueEntry::where('id_user', $user->id_user)
                ->whereDate('created_at', today())
                ->get();

            $todayStats['total_served'] = $todayQueues->where('status', 'completed')->count();
            $todayStats['remaining'] = $waitingQueues->count();

            // Calculate average service time
            $completedQueues = $todayQueues->where('status', 'completed')
                ->filter(function ($queue) {
                    return $queue->served_at && $queue->completed_at;
                });

            if ($completedQueues->count() > 0) {
                $totalMinutes = $completedQueues->sum(function ($queue) {
                    return \Carbon\Carbon::parse($queue->served_at)
                        ->diffInMinutes(\Carbon\Carbon::parse($queue->completed_at));
                });
                $todayStats['average_time'] = round($totalMinutes / $completedQueues->count());
            }
        }

        return Inertia::render('Operator/Dashboard', [
            'user' => $user,
            'tenant' => $tenant,
            'activeSession' => $activeSession,
            'currentQueue' => $currentQueue,
            'waitingQueues' => $waitingQueues,
            'todayStats' => $todayStats,
        ]);
    }

    /**
     * Call next queue
     */
    public function callNext(Request $request, Tenant $tenant)
    {
        $user = auth()->user();

        // Get active counter session
        $activeSession = CounterSession::where('id_user', $user->id_user)
            ->whereNull('closed_at')
            ->with('counter.services')
            ->first();

        if (!$activeSession) {
            return back()->withErrors(['error' => 'Tidak ada sesi aktif.']);
        }

        // Check if there's already a queue being served
        $currentQueue = QueueEntry::where('id_counter', $activeSession->counter->id_counter)
            ->where('status', 'serving')
            ->where('id_user', $user->id_user)
            ->first();

        if ($currentQueue) {
            return back()->withErrors(['error' => 'Selesaikan antrian saat ini terlebih dahulu.']);
        }

        // Get next waiting queue
        $serviceIds = $activeSession->counter->services->pluck('id_service')->toArray();
        
        $nextQueue = QueueEntry::whereIn('id_service', $serviceIds)
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->first();

        if (!$nextQueue) {
            return back()->withErrors(['error' => 'Tidak ada antrian menunggu.']);
        }

        // Update queue status
        $nextQueue->update([
            'status' => 'serving',
            'id_counter' => $activeSession->counter->id_counter,
            'id_user' => $user->id_user,
            'called_at' => now(),
            'served_at' => now(),
            'updated_by' => $user->id_user,
        ]);

        return back()->with('success', 'Antrian berhasil dipanggil.');
    }

    /**
     * Complete current queue
     */
    public function complete(Request $request, Tenant $tenant)
    {
        $user = auth()->user();

        // Get active counter session
        $activeSession = CounterSession::where('id_user', $user->id_user)
            ->whereNull('closed_at')
            ->first();

        if (!$activeSession) {
            return back()->withErrors(['error' => 'Tidak ada sesi aktif.']);
        }

        // Get current serving queue
        $currentQueue = QueueEntry::where('id_counter', $activeSession->counter->id_counter)
            ->where('status', 'serving')
            ->where('id_user', $user->id_user)
            ->first();

        if (!$currentQueue) {
            return back()->withErrors(['error' => 'Tidak ada antrian yang sedang dilayani.']);
        }

        // Complete the queue
        $currentQueue->update([
            'status' => 'completed',
            'completed_at' => now(),
            'updated_by' => $user->id_user,
        ]);

        return back()->with('success', 'Antrian berhasil diselesaikan.');
    }

    /**
     * Skip current queue
     */
    public function skip(Request $request, Tenant $tenant)
    {
        $user = auth()->user();

        // Get active counter session
        $activeSession = CounterSession::where('id_user', $user->id_user)
            ->whereNull('closed_at')
            ->with('counter.services')
            ->first();

        if (!$activeSession) {
            return back()->withErrors(['error' => 'Tidak ada sesi aktif.']);
        }

        // Get current serving queue
        $currentQueue = QueueEntry::where('id_counter', $activeSession->counter->id_counter)
            ->where('status', 'serving')
            ->where('id_user', $user->id_user)
            ->first();

        if (!$currentQueue) {
            return back()->withErrors(['error' => 'Tidak ada antrian yang sedang dilayani.']);
        }

        // Get the last queue position for reordering
        $serviceIds = $activeSession->counter->services->pluck('id_service')->toArray();
        
        $lastQueue = QueueEntry::whereIn('id_service', $serviceIds)
            ->whereDate('created_at', today())
            ->whereIn('status', ['waiting', 'skipped'])
            ->orderBy('created_at', 'desc')
            ->first();

        // Update current queue to skipped and move to end
        $currentQueue->update([
            'status' => 'skipped',
            'id_counter' => null,
            'id_user' => null,
            'priority' => -1, // Lower priority
            'created_at' => $lastQueue ? $lastQueue->created_at->addSecond() : now(),
            'updated_by' => $user->id_user,
        ]);

        return back()->with('success', 'Antrian berhasil dilewati dan dipindahkan ke posisi terakhir.');
    }
}
