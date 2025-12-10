<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CounterService extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'id_counter_service';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_counter',
        'id_service',
        'created_by',
        'updated_by',
    ];

    // Relationships
    public function counter()
    {
        return $this->belongsTo(Counter::class, 'id_counter');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service');
    }
}
