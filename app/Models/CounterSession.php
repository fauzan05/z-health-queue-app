<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CounterSession extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'id_counter_session';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_tenant',
        'id_counter',
        'id_user',
        'opened_at',
        'closed_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'id_tenant');
    }

    public function counter()
    {
        return $this->belongsTo(Counter::class, 'id_counter');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNull('closed_at');
    }

    public function scopeClosed($query)
    {
        return $query->whereNotNull('closed_at');
    }
}
