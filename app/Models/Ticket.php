<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'id_ticket';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_tenant',
        'transaction_date',
        'ticket_number',
        'ticket_code',
        'target_service_id',
        'customer_name',
        'customer_phone',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'ticket_number' => 'integer',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'id_tenant');
    }

    public function targetService()
    {
        return $this->belongsTo(Service::class, 'target_service_id');
    }

    public function queueEntries()
    {
        return $this->hasMany(QueueEntry::class, 'id_ticket');
    }
}
