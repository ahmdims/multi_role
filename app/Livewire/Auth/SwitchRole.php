<?php

namespace App\Livewire\Auth;

use App\Helpers\RoleHierarchy;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * Komponen navbar kecil untuk berganti role aktif.
 * Mirip SessionController::switchRole() di siakad-id.
 */
class SwitchRole extends Component
{
    /** Nama role aktif saat ini */
    public string $activeRole = '';

    /** Semua role yang dimiliki user beserta level-nya */
    public array $availableRoles = [];

    public function mount(): void
    {
        $this->refresh();
    }

    public function switchRole(string $roleName): void
    {
        $user = Auth::user();

        if (!$user->switchActiveRole($roleName)) {
            session()->flash('error', 'Role tidak valid atau Anda tidak memiliki role tersebut.');
            return;
        }

        $this->activeRole = $roleName;

        // Redirect ke dashboard agar semua komponen muat ulang dengan role baru
        $this->redirect(route('dashboard'), navigate: true);
    }

    private function refresh(): void
    {
        $user = Auth::user();
        $this->activeRole = $user->activeRoleName();

        $this->availableRoles = $user->roles
            ->sortByDesc('level')
            ->map(fn($role) => [
                'name' => $role->name,
                'label' => ucfirst($role->name),
                'level' => $role->level ?? 0,
                'level_label' => RoleHierarchy::getLevelLabel($role->name),
                'is_active' => $role->name === $this->activeRole,
            ])
            ->values()
            ->toArray();
    }

    public function render()
    {
        return view('livewire.auth.switch-role');
    }
}
