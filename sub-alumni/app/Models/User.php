<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Relationship: Impersonate logs where this user is the admin
     */
    public function impersonateLogs(): HasMany
    {
        return $this->hasMany(AdminImpersonateLog::class, 'admin_id');
    }

    /**
     * Relationship: Impersonate logs where this user was impersonated
     */
    public function impersonatedAsLogs(): HasMany
    {
        return $this->hasMany(AdminImpersonateLog::class, 'impersonated_user_id');
    }

    /**
     * Check if user is currently being impersonated
     */
    public function isBeingImpersonated(): bool
    {
        return session()->has('impersonate_original_user_id');
    }

    /**
     * Get original admin if currently impersonated
     */
    public function getOriginalAdmin(): ?User
    {
        if (!$this->isBeingImpersonated()) {
            return null;
        }
        
        $adminId = session('impersonate_original_user_id');
        return User::find($adminId);
    }

    /**
     * Check if this user can be impersonated
     */
    public function canBeImpersonated(): bool
    {
        // Cannot impersonate SuperAdmin
        return !$this->is_superadmin;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'roles',
        'mahasiswa_id',
        'admin_id',
        'email',
        'username',
        'password',
        'is_superadmin'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}
