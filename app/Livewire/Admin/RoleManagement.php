<?php

namespace App\Livewire\Admin;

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

    public function create(): void
    {
        $this->reset(['editingId', 'roleName', 'selectedPermissions']);
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $role = Role::with('permissions')->findOrFail($id);
        $this->editingId = $role->id;
        $this->roleName = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editingId) {
            $role = Role::findOrFail($this->editingId);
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

        if (in_array($role->name, ['admin', 'dosen', 'mahasiswa', 'operator'])) {
            session()->flash('error', 'Role default tidak bisa dihapus.');
            return;
        }

        $role->delete();
        session()->flash('success', 'Role berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.admin.role-management', [
            'roles' => Role::with(['permissions', 'users'])->get(),
            'permissions' => Permission::all()->groupBy(fn($p) => explode('.', $p->name)[0]),
        ])->layout('layouts.app');
    }
}
