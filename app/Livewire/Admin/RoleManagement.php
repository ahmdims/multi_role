<?php

namespace App\Livewire\Admin;

use App\Helpers\RoleHierarchy;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleManagement extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $roleName = '';
    public int $roleLevel = 0;
    public array $selectedPermissions = [];

    protected function rules(): array
    {
        $nameRule = $this->editingId
            ? 'required|string|max:100|alpha_dash|unique:roles,name,' . $this->editingId
            : 'required|string|max:100|alpha_dash|unique:roles,name';

        return [
            'roleName' => $nameRule,
            'roleLevel' => 'required|integer|min:0|max:999',
        ];
    }

    protected array $messages = [
        'roleName.required' => 'Nama role wajib diisi.',
        'roleName.alpha_dash' => 'Nama role hanya boleh huruf, angka, dan tanda hubung.',
        'roleName.unique' => 'Nama role sudah digunakan.',
        'roleLevel.required' => 'Level wajib diisi.',
        'roleLevel.min' => 'Level minimal 0.',
        'roleLevel.max' => 'Level maksimal 999.',
    ];

    /** Role bawaan yang tidak boleh dihapus */
    const PROTECTED_ROLES = ['admin', 'operator', 'dosen', 'mahasiswa'];

    public function create(): void
    {
        $this->reset(['editingId', 'roleName', 'roleLevel', 'selectedPermissions']);
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $role = Role::with('permissions')->findOrFail($id);
        $currentRole = auth()->user()->getRoleNames()->first() ?? '';

        if (!RoleHierarchy::canManage($currentRole, $role->name) && $role->name !== 'admin') {
            session()->flash('error', 'Anda tidak dapat mengubah role dengan level yang sama atau lebih tinggi dari Anda.');
            return;
        }

        $this->editingId = $role->id;
        $this->roleName = $role->name;
        $this->roleLevel = $role->level;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        $currentRole = auth()->user()->getRoleNames()->first() ?? '';

        if ($this->editingId) {
            $role = Role::findOrFail($this->editingId);

            if (!in_array($currentRole, ['admin']) && !RoleHierarchy::canManage($currentRole, $role->name)) {
                session()->flash('error', 'Anda tidak memiliki izin untuk mengubah role ini.');
                $this->showModal = false;
                return;
            }

            $role->update(['name' => $this->roleName, 'level' => $this->roleLevel]);
            $role->syncPermissions($this->selectedPermissions);
            session()->flash('success', 'Role berhasil diperbarui.');
        } else {
            $role = Role::create(['name' => $this->roleName, 'guard_name' => 'web', 'level' => $this->roleLevel]);
            $role->syncPermissions($this->selectedPermissions);
            session()->flash('success', 'Role berhasil ditambahkan.');
        }

        // Hapus cache hierarki agar perubahan level langsung efektif
        RoleHierarchy::clearCache();

        $this->showModal = false;
    }

    public function updateLevel(int $id, int $newLevel): void
    {
        // Quick-edit level langsung dari tabel (tanpa buka modal)
        $role = Role::findOrFail($id);
        $currentRole = auth()->user()->getRoleNames()->first() ?? '';

        if (!in_array($currentRole, ['admin'])) {
            session()->flash('error', 'Hanya Admin yang dapat mengubah level role.');
            return;
        }

        if ($newLevel < 0 || $newLevel > 999) {
            session()->flash('error', 'Level harus antara 0 dan 999.');
            return;
        }

        $role->update(['level' => $newLevel]);
        RoleHierarchy::clearCache();
        session()->flash('success', "Level role '{$role->name}' diubah menjadi {$newLevel}.");
    }

    public function delete(int $id): void
    {
        $role = Role::findOrFail($id);

        if (in_array($role->name, self::PROTECTED_ROLES)) {
            session()->flash('error', 'Role bawaan sistem tidak dapat dihapus.');
            return;
        }

        $currentRole = auth()->user()->getRoleNames()->first() ?? '';

        if (!RoleHierarchy::canManage($currentRole, $role->name)) {
            session()->flash('error', 'Anda tidak dapat menghapus role dengan level yang sama atau lebih tinggi dari Anda.');
            return;
        }

        $role->delete();
        RoleHierarchy::clearCache();
        session()->flash('success', 'Role berhasil dihapus.');
    }

    public function render()
    {
        $currentRole = auth()->user()->getRoleNames()->first() ?? '';
        $myLevel = RoleHierarchy::getLevel($currentRole);

        return view('livewire.admin.role-management', [
            'roles' => Role::with(['permissions', 'users'])->orderByDesc('level')->get(),
            'permissions' => Permission::all()->groupBy(fn($p) => explode('.', $p->name)[0]),
            'myLevel' => $myLevel,
            'myLevelLabel' => RoleHierarchy::getLevelLabel($currentRole),
            'hierarchy' => RoleHierarchy::getAllSorted(),
        ])->layout('layouts.app');
    }
}

