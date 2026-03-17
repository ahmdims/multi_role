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
    public array $selectedPermissions = [];

    protected array $rules = [
        'roleName' => 'required|string|max:100|alpha_dash',
    ];

    protected array $messages = [
        'roleName.required' => 'Nama role wajib diisi.',
        'roleName.alpha_dash' => 'Nama role hanya boleh huruf, angka, dan tanda hubung.',
    ];

    /** Role bawaan yang tidak boleh dihapus */
    const PROTECTED_ROLES = ['admin', 'operator', 'dosen', 'mahasiswa'];

    public function create(): void
    {
        $this->reset(['editingId', 'roleName', 'selectedPermissions']);
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $role = Role::with('permissions')->findOrFail($id);

        // Role bawaan dengan level setara atau lebih tinggi tidak boleh diubah selain oleh admin
        $currentRole = auth()->user()->getRoleNames()->first() ?? '';
        if (!RoleHierarchy::canManage($currentRole, $role->name) && $role->name !== 'admin') {
            session()->flash('error', 'Anda tidak dapat mengubah role dengan level yang sama atau lebih tinggi dari Anda.');
            return;
        }

        $this->editingId = $role->id;
        $this->roleName = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        $currentRole = auth()->user()->getRoleNames()->first() ?? '';

        if ($this->editingId) {
            $role = Role::findOrFail($this->editingId);

            // Cegah ubah role bawaan tingkat tinggi (admin hanya boleh ubah dirinya sendiri)
            if (!in_array($currentRole, ['admin']) && !RoleHierarchy::canManage($currentRole, $role->name)) {
                session()->flash('error', 'Anda tidak memiliki izin untuk mengubah role ini.');
                $this->showModal = false;
                return;
            }

            $role->update(['name' => $this->roleName]);
            $role->syncPermissions($this->selectedPermissions);
            session()->flash('success', 'Role berhasil diperbarui.');
        } else {
            $role = Role::create(['name' => $this->roleName]);
            $role->syncPermissions($this->selectedPermissions);
            session()->flash('success', 'Role berhasil ditambahkan.');
        }

        $this->showModal = false;
    }

    public function delete(int $id): void
    {
        $role = Role::findOrFail($id);

        if (in_array($role->name, self::PROTECTED_ROLES)) {
            session()->flash('error', 'Role bawaan sistem tidak dapat dihapus.');
            return;
        }

        $currentRole = auth()->user()->getRoleNames()->first() ?? '';

        // Cegah hapus role dengan level setara atau lebih tinggi
        if (!RoleHierarchy::canManage($currentRole, $role->name)) {
            session()->flash('error', 'Anda tidak dapat menghapus role dengan level yang sama atau lebih tinggi dari Anda.');
            return;
        }

        $role->delete();
        session()->flash('success', 'Role berhasil dihapus.');
    }

    public function render()
    {
        $currentRole = auth()->user()->getRoleNames()->first() ?? '';
        $myLevel = RoleHierarchy::getLevel($currentRole);

        return view('livewire.admin.role-management', [
            'roles' => Role::with(['permissions', 'users'])->get(),
            'permissions' => Permission::all()->groupBy(fn($p) => explode('.', $p->name)[0]),
            'myLevel' => $myLevel,
            'myLevelLabel' => RoleHierarchy::getLevelLabel($currentRole),
            'hierarchy' => RoleHierarchy::getAllSorted(),
        ])->layout('layouts.app');
    }
}
