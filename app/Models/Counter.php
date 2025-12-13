<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Counter extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'id_counter';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_tenant',
        'name',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'id_tenant');
    }

    public function counterServices()
    {
        return $this->hasMany(CounterService::class, 'id_counter');
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'counter_services', 'id_counter', 'id_service');
    }

    public function counterSessions()
    {
        return $this->hasMany(CounterSession::class, 'id_counter');
    }

    public function queueEntries()
    {
        return $this->hasMany(QueueEntry::class, 'id_counter');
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
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
