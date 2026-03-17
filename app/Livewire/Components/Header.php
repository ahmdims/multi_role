<?php

namespace App\Livewire\Components;

use App\Helpers\RoleHierarchy;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Header extends Component
{
    public string $activeRole = '';
    public array $availableRoles = [];

    public function mount(): void
    {
        $this->loadRoles();
    }

    public function switchRole(string $roleName): void
    {
        $user = Auth::user();

        if (!$user->switchActiveRole($roleName)) {
            session()->flash('error', 'Role tidak valid.');
            return;
        }

        $this->redirect(route('dashboard'), navigate: true);
    }

    private function loadRoles(): void
    {
        $user = Auth::user();
        $this->activeRole = $user->activeRoleName();

        $this->availableRoles = $user->roles
            ->sortByDesc('level')
            ->map(fn($role) => [
                'name' => $role->name,
                'label' => ucfirst($role->name),
                'level' => $role->level ?? 0,
                'is_active' => $role->name === $this->activeRole,
            ])
            ->values()
            ->toArray();
    }

    public function render()
    {
        return view('livewire.components.header');
    }
}
