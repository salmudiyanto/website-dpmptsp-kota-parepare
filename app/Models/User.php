<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Check if user is superadmin.
     *
     * @return bool
     */
    public function isSuperAdmin()
    {
        return $this->role === 'superadmin';
    }

    /**
     * Check if user has specific role or is superadmin.
     *
     * @param string|array $roles
     * @return bool
     */
    public function hasRole($roles)
    {
        if ($this->role === 'superadmin') {
            return true;
        }

        if (is_array($roles)) {
            return in_array($this->role, $roles, true);
        }

        return $this->role === $roles;
    }

    /**
     * Get label for user role.
     *
     * @return string
     */
    public function getRoleLabelAttribute()
    {
        $labels = [
            'superadmin' => 'Superadmin',
            'pengaduan' => 'Pengaduan',
            'perizinan' => 'Perizinan',
            'penanaman_modal' => 'Penanaman Modal',
            'editor' => 'Editor',
            'sekretariat' => 'Sekretariat',
        ];

        return $labels[$this->role] ?? ucfirst($this->role);
    }
}
