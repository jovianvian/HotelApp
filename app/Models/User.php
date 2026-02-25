<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'role_id',
        'nama_lengkap',
        'username',
        'email',
        'no_hp',
        'password',
        'foto_profil',
        'status_aktif',
        'deleted_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'no_hp_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class);
    }

    public function tugasHousekeeping()
    {
        return $this->hasMany(TugasHousekeeping::class, 'petugas_id');
    }

    // Helper for RBAC
    public function hasRole($roles)
    {
        if (is_array($roles)) {
            return $this->role && in_array($this->role->nama_level, $roles);
        }
        return $this->role && $this->role->nama_level === $roles;
    }

    public function hasPermission($permissionName)
    {
        if (!$this->role) return false;
        
        // Check for wildcard permission
        if ($this->role->permissions()->where('nama_permission', '*')->exists()) {
            return true;
        }

        return $this->role->permissions()->where('nama_permission', $permissionName)->exists();
    }
}
