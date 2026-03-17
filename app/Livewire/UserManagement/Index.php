<?php

namespace App\Livewire\UserManagement;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';
    public string $statusFilter = '';

    // Modal state
    public bool $showModal = false;
    public bool $showDeleteModal = false;
    public ?int $editingId = null;
    public ?int $deletingId = null;

    // Form fields
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $selectedRole = '';
    public bool $isActive = true;

    protected function rules(): array
    {
        $passwordRule = $this->editingId ? 'nullable|min:8' : 'required|min:8';
        $emailRule = $this->editingId
            ? 'required|email|unique:users,email,' . $this->editingId
            : 'required|email|unique:users,email';

        return [
            'name' => 'required|string|max:255',
            'email' => $emailRule,
            'password' => $passwordRule,
            'selectedRole' => 'required|exists:roles,name',
            'isActive' => 'boolean',
        ];
    }

    protected array $messages = [
        'name.required' => 'Nama wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.unique' => 'Email sudah digunakan.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'selectedRole.required' => 'Role wajib dipilih.',
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->reset(['editingId', 'name', 'email', 'password', 'selectedRole', 'isActive']);
        $this->isActive = true;
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $user = User::findOrFail($id);
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->selectedRole = $user->getRoleNames()->first() ?? '';
        $this->isActive = $user->is_active;
        $this->password = '';
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);
            $user->update([
                'name' => $this->name,
                'email' => $this->email,
                'is_active' => $this->isActive,
            ]);
            if ($this->password) {
                $user->update(['password' => Hash::make($this->password)]);
            }
            $user->syncRoles([$this->selectedRole]);
            session()->flash('success', 'Pengguna berhasil diperbarui.');
        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'is_active' => $this->isActive,
            ]);
            $user->assignRole($this->selectedRole);
            session()->flash('success', 'Pengguna berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->reset(['editingId', 'name', 'email', 'password', 'selectedRole']);
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        $user = User::findOrFail($this->deletingId);
        $user->delete();
        session()->flash('success', 'Pengguna berhasil dihapus.');
        $this->showDeleteModal = false;
        $this->deletingId = null;
    }

    public function toggleActive(int $id): void
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);
        session()->flash('success', 'Status pengguna berhasil diubah.');
    }

    public function render()
    {
        $users = User::with('roles')
            ->when($this->search, fn($q) => $q->where(
                fn($q) =>
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%")
            ))
            ->when($this->roleFilter, fn($q) => $q->role($this->roleFilter))
            ->when($this->statusFilter !== '', fn($q) => $q->where('is_active', (bool) $this->statusFilter))
            ->latest()
            ->paginate(10);

        return view('livewire.user-management.index', [
            'users' => $users,
            'roles' => Role::all(),
        ])->layout('layouts.app');
    }
}
