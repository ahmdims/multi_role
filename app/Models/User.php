<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // -------------------------------------------------------------------------
    // Active Role (session-based, mirip siakad-id user.id_role)
    // -------------------------------------------------------------------------

    /**
     * Nama role yang sedang aktif untuk sesi ini.
     * Diambil dari session 'active_role_name', fallback ke role pertama.
     */
    public function activeRoleName(): string
    {
        $fromSession = session('active_role_name');

        // Pastikan session role masih valid (user bisa saja role-nya dicabut)
        if ($fromSession && $this->hasRole($fromSession)) {
            return $fromSession;
        }

        // Fallback: ambil role dengan level tertinggi
        return $this->getHighestRole();
    }

    /**
     * Model Role yang aktif.
     */
    public function activeRole(): ?Role
    {
        return $this->roles->firstWhere('name', $this->activeRoleName());
    }

    /**
     * Ganti role aktif di session.
     * Mirip AuthenticationService::switchRole() di siakad-id.
     */
    public function switchActiveRole(string $roleName): bool
    {
        if (!$this->hasRole($roleName)) {
            return false;
        }

        session()->put('active_role_name', $roleName);
        session()->forget('active_role_permissions_cache');

        return true;
    }

    /**
     * Nama role dengan level tertinggi yang dimiliki user (default setelah login).
     */
    public function getHighestRole(): string
    {
        return $this->roles
            ->sortByDesc('level')
            ->first()
                ?->name ?? '';
    }
}

