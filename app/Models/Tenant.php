<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'id_tenant';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'slug',
        'address',
        'email',
        'phone',
        'logo_path',
        'video_link_path',
        'timezone',
        'ticket_padding_digits',
        'printer_width',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'ticket_padding_digits' => 'integer',
    ];

    // Relationships
    public function roles()
    {
        return $this->hasMany(Role::class, 'id_tenant');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'id_tenant');
    }

    public function admin()
    {
        return $this->hasOne(User::class, 'id_tenant')
            ->whereHas('role', function ($query) {
                $query->where('slug', 'admin');
            })
            ->with('role')
            ->oldest(); // Get the first created admin
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'id_tenant');
    }

    public function counters()
    {
        return $this->hasMany(Counter::class, 'id_tenant');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'id_tenant');
    }
}
