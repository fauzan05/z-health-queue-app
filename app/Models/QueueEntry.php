<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QueueEntry extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'id_queue_entry';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_ticket',
        'id_service',
        'id_counter',
        'id_user',
        'status',
        'priority',
        'check_in_at',
        'called_at',
        'served_at',
        'completed_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'priority' => 'integer',
        'check_in_at' => 'datetime',
        'called_at' => 'datetime',
        'served_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Relationships
    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'id_ticket');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service');
    }

    public function counter()
    {
        return $this->belongsTo(Counter::class, 'id_counter');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function servedBy()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id_user');
    }

    // Scopes
    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    public function scopeCalled($query)
    {
        return $query->where('status', 'called');
    }

    public function scopeServing($query)
    {
        return $query->where('status', 'serving');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeSkipped($query)
    {
        return $query->where('status', 'skipped');
    }

    public function scopeTransferred($query)
    {
        return $query->where('status', 'transferred');
    }
}
