<?php

namespace App\Http\Controllers;

use App\Models\CounterSession;
use App\Models\QueueEntry;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class OperatorDashboardController extends Controller
{
    /**
     * Display the operator dashboard.
     */
    public function index(Tenant $tenant): Response
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->load(['tenant', 'role']);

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
                ->with(['ticket.targetService'])
                ->first();

            // Get waiting queues for services handled by this counter
            $serviceIds = $counter->services->pluck('id_service')->toArray();

            $waitingQueues = QueueEntry::whereIn('id_service', $serviceIds)
                ->where('status', 'waiting')
                ->whereDate('created_at', today())
                ->with(['ticket.targetService'])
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
        $user = Auth::user();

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
            ->with(['ticket.targetService', 'service'])
            ->first();

        // If there's a current queue, auto-complete it first
        if ($currentQueue) {
            DB::beginTransaction();
            try {
                // Check if this is a registration service and needs to be transferred
                $currentService = $currentQueue->service;
                $targetService = $currentQueue->ticket->targetService;

                // If current service is registration AND target service is different
                if ($currentService->is_registration && $currentService->id_service !== $targetService->id_service) {
                    // Mark current queue as transferred and clear counter/user assignment
                    $currentQueue->update([
                        'status' => 'transferred',
                        'id_counter' => null,
                        'id_user' => null,
                        'completed_at' => now(),
                        'updated_by' => $user->id_user,
                    ]);

                    // Create new queue entry for target service
                    $newQueueEntry = QueueEntry::create([
                        'id_ticket' => $currentQueue->id_ticket,
                        'id_service' => $targetService->id_service,
                        'status' => 'waiting',
                        'priority' => 0,
                        'check_in_at' => now(),
                        'created_by' => $user->id_user,
                        'updated_by' => $user->id_user,
                    ]);

                    // Broadcast transferred event
                    broadcast(new \App\Events\QueueUpdated($currentQueue->fresh(), $tenant->slug, 'transferred'));
                    // Broadcast new queue created for target service
                    broadcast(new \App\Events\QueueUpdated($newQueueEntry, $tenant->slug, 'created'));
                } else {
                    // This is the final service, mark as completed
                    $currentQueue->update([
                        'status' => 'completed',
                        'completed_at' => now(),
                        'updated_by' => $user->id_user,
                    ]);

                    // Broadcast completed event
                    broadcast(new \App\Events\QueueUpdated($currentQueue->fresh(), $tenant->slug, 'completed'));
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error auto-completing queue: ' . $e->getMessage());
                return back()->withErrors(['error' => 'Gagal menyelesaikan antrian saat ini.']);
            }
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

        // Broadcast queue called event with counter info
        $nextQueue->refresh();
        $nextQueue->load(['ticket.targetService', 'counter']);
        
        broadcast(new \App\Events\QueueUpdated(
            $nextQueue, 
            $tenant->slug, 
            'called',
            $activeSession->counter->name
        ));

        return back()->with('success', 'Antrian berhasil dipanggil.');
    }

    /**
     * Recall current queue (re-announce without status change)
     */
    public function recall(Request $request, Tenant $tenant)
    {
        $user = Auth::user();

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
            ->with(['ticket.targetService', 'counter'])
            ->first();

        if (!$currentQueue) {
            return back()->withErrors(['error' => 'Tidak ada antrian yang sedang dilayani.']);
        }

        // Just broadcast the recall event (no status change)
        broadcast(new \App\Events\QueueUpdated(
            $currentQueue, 
            $tenant->slug, 
            'called',  // Use 'called' action to trigger audio
            $activeSession->counter->name
        ));

        return back()->with('success', 'Antrian berhasil dipanggil ulang.');
    }

    /**
     * Complete current queue
     */
    public function complete(Request $request, Tenant $tenant)
    {
        $user = Auth::user();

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
            ->with(['ticket.targetService', 'service'])
            ->first();

        if (!$currentQueue) {
            return back()->withErrors(['error' => 'Tidak ada antrian yang sedang dilayani.']);
        }

        DB::beginTransaction();
        try {
            // Check if this is a registration service and needs to be transferred
            $currentService = $currentQueue->service;
            $targetService = $currentQueue->ticket->targetService;

            // If current service is registration AND target service is different
            // This means patient needs to be transferred to target service
            if ($currentService->is_registration && $currentService->id_service !== $targetService->id_service) {
                // Mark current queue as transferred and clear counter/user assignment
                $currentQueue->update([
                    'status' => 'transferred',
                    'id_counter' => null,  // Clear counter assignment
                    'id_user' => null,      // Clear operator assignment
                    'completed_at' => now(),
                    'updated_by' => $user->id_user,
                ]);

                // Create new queue entry for target service
                $newQueueEntry = QueueEntry::create([
                    'id_ticket' => $currentQueue->id_ticket,
                    'id_service' => $targetService->id_service,
                    'status' => 'waiting',
                    'priority' => 0,
                    'check_in_at' => now(),
                    'created_by' => $user->id_user,
                    'updated_by' => $user->id_user,
                ]);

                DB::commit();

                // Broadcast transferred event
                broadcast(new \App\Events\QueueUpdated($currentQueue->fresh(), $tenant->slug, 'transferred'));
                // Broadcast new queue created for target service
                broadcast(new \App\Events\QueueUpdated($newQueueEntry, $tenant->slug, 'created'));

                return back()->with('success', 'Pasien berhasil ditransfer ke ' . $targetService->name . '.');
            } else {
                // This is the final service, mark as completed
                $currentQueue->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                    'updated_by' => $user->id_user,
                ]);

                DB::commit();

                // Broadcast completed event
                broadcast(new \App\Events\QueueUpdated($currentQueue->fresh(), $tenant->slug, 'completed'));

                return back()->with('success', 'Antrian berhasil diselesaikan.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error completing queue: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyelesaikan antrian.']);
        }
    }

    /**
     * Skip current queue
     */
    public function skip(Request $request, Tenant $tenant)
    {
        $user = Auth::user();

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

        // Broadcast skipped event
        broadcast(new \App\Events\QueueUpdated($currentQueue->fresh(), $tenant->slug, 'skipped'));

        return back()->with('success', 'Antrian berhasil dilewati dan dipindahkan ke posisi terakhir.');
    }
}
