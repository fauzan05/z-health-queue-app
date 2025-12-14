<?php

namespace App\Events;

use App\Models\QueueEntry;
use App\Models\Tenant;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QueueUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $queueEntry;
    public $tenantSlug;
    public $action; // 'created', 'called', 'completed', 'transferred', 'skipped'
    public $counterName;

    /**
     * Create a new event instance.
     */
    public function __construct(QueueEntry $queueEntry, string $tenantSlug, string $action = 'created', ?string $counterName = null)
    {
        $this->queueEntry = $queueEntry->load(['ticket.targetService', 'service', 'counter']);
        $this->tenantSlug = $tenantSlug;
        $this->action = $action;
        $this->counterName = $counterName ?? $queueEntry->counter?->name;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('queue.' . $this->tenantSlug),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'queue.updated';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'action' => $this->action,
            'queueEntry' => [
                'id' => $this->queueEntry->id_queue_entry,
                'status' => $this->queueEntry->status,
                'service_id' => $this->queueEntry->id_service,
                'service_name' => $this->queueEntry->service->name,
                'ticket' => [
                    'ticket_code' => $this->queueEntry->ticket->ticket_code,
                    'ticket_number' => $this->queueEntry->ticket->ticket_number,
                    'target_service' => [
                        'name' => $this->queueEntry->ticket->targetService->name,
                        'letter_code' => $this->queueEntry->ticket->targetService->letter_code,
                    ],
                ],
                'created_at' => $this->queueEntry->created_at,
            ],
            'counterName' => $this->counterName,
        ];
    }
}
