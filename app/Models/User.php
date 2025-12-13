<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\CustomResetPasswordNotification;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasUuids, SoftDeletes;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_user';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The data type of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_tenant',
        'id_role',
        'name',
        'email',
        'password',
        'email_verified_at',
        'verification_code',
        'verification_code_sent_at',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'verification_code_sent_at' => 'datetime',
            'verification_code' => 'string',
        ];
    }

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'id_tenant');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role');
    }

    public function counterSessions()
    {
        return $this->hasMany(CounterSession::class, 'id_user');
    }

    public function queueEntries()
    {
        return $this->hasMany(QueueEntry::class, 'id_user');
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPasswordNotification($token));
    }

    /**
     * Check if user is a super admin.
     *
     * @return bool
     */
    public function isSuperAdmin(): bool
    {
        return is_null($this->id_tenant) && $this->role->slug === 'super-admin';
    }

    /**
     * Check if user is a tenant admin.
     *
     * @return bool
     */
    public function isTenantAdmin(): bool
    {
        return !is_null($this->id_tenant) && $this->role->slug === 'admin';
    }

    /**
     * Check if user is an operator.
     *
     * @return bool
     */
    public function isOperator(): bool
    {
        return !is_null($this->id_tenant) && $this->role->slug === 'operator';
    }

    /**
     * Check if user has a specific role.
     *
     * @param  string  $roleSlug
     * @return bool
     */
    public function hasRole(string $roleSlug): bool
    {
        return $this->role->slug === $roleSlug;
    }
}
