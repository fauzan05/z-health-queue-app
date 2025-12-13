<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'id_service';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_tenant',
        'name',
        'letter_code',
        'flow_type',
        'is_kiosk_visible',
        'is_registration',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_kiosk_visible' => 'boolean',
        'is_registration' => 'boolean',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'id_tenant');
    }

    public function counterServices()
    {
        return $this->hasMany(CounterService::class, 'id_service');
    }

    public function counters()
    {
        return $this->belongsToMany(Counter::class, 'counter_services', 'id_service', 'id_counter');
    }

    public function queueEntries()
    {
        return $this->hasMany(QueueEntry::class, 'id_service');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'target_service_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id_user');
    }
}
