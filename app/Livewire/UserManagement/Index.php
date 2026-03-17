<?php

namespace App\Livewire\UserManagement;

use App\Helpers\RoleHierarchy;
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
    /** @var array<string> Roles yang dipilih untuk user; mendukung multi-role */
    public array $selectedRoles = [];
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
            'selectedRoles' => 'required|array|min:1',
            'selectedRoles.*' => 'exists:roles,name',
            'isActive' => 'boolean',
        ];
    }

    protected array $messages = [
        'name.required' => 'Nama wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.unique' => 'Email sudah digunakan.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'selectedRoles.required' => 'Minimal satu role harus dipilih.',
        'selectedRoles.min' => 'Minimal satu role harus dipilih.',
    ];

    // -------------------------------------------------------------------------
    // Helpers: ambil role & daftar role yang boleh dikelola user saat ini
    // -------------------------------------------------------------------------

    private function currentUserRole(): string
    {
        return auth()->user()->activeRoleName();
    }

    private function manageableRoles(): array
    {
        return RoleHierarchy::getLowerRoles($this->currentUserRole());
    }

    /**
     * Periksa apakah pengguna saat ini boleh mengelola $user.
     * Kembalikan false jika target memiliki level ≥ level pengelola.
     */
    private function canManageUser(User $user): bool
    {
        // Gunakan highest role target user (bukan active role session-nya),
        // agar admin tidak bisa mengelola user yang punya role lebih tinggi.
        $targetRole = $user->getHighestRole();
        return RoleHierarchy::canManage($this->currentUserRole(), $targetRole);
    }

    // -------------------------------------------------------------------------
    // Pagination reset
    // -------------------------------------------------------------------------

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    // -------------------------------------------------------------------------
    // CRUD actions dengan penjagaan hierarki
    // -------------------------------------------------------------------------

    public function create(): void
    {
        if (empty($this->manageableRoles())) {
            session()->flash('error', 'Anda tidak memiliki izin untuk membuat pengguna baru.');
            return;
        }

        $this->reset(['editingId', 'name', 'email', 'password', 'selectedRoles', 'isActive']);
        $this->selectedRoles = [];
        $this->isActive = true;
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $user = User::findOrFail($id);

        // Cegah edit pengguna dengan role sama atau lebih tinggi
        if (!$this->canManageUser($user)) {
            session()->flash('error', 'Anda tidak dapat mengedit pengguna dengan role yang sama atau lebih tinggi dari Anda.');
            return;
        }

        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        // Muat SEMUA role yang dimiliki user (multi-role support)
        $this->selectedRoles = $user->roles->pluck('name')->toArray();
        $this->isActive = $user->is_active;
        $this->password = '';
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        $currentRole = $this->currentUserRole();
        $assignedRoles = $this->selectedRoles;

        // Cegah penetapan role yang setara atau lebih tinggi dari pengelola
        foreach ($assignedRoles as $assignedRole) {
            if (!RoleHierarchy::canManage($currentRole, $assignedRole)) {
                $this->addError(
                    'selectedRoles',
                    sprintf(
                        'Anda tidak dapat menetapkan role "%s". Anda hanya boleh menetapkan role dengan level di bawah Anda (%s).',
                        $assignedRole,
                        RoleHierarchy::getLevelLabel($currentRole)
                    )
                );
                return;
            }
        }

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);

            // Validasi ulang: target masih di bawah level pengelola?
            if (!$this->canManageUser($user)) {
                session()->flash('error', 'Anda tidak dapat mengubah pengguna ini.');
                $this->showModal = false;
                return;
            }

            $user->update([
                'name' => $this->name,
                'email' => $this->email,
                'is_active' => $this->isActive,
            ]);

            if ($this->password) {
                $user->update(['password' => Hash::make($this->password)]);
            }

            $user->syncRoles($assignedRoles);
            session()->flash('success', 'Pengguna berhasil diperbarui.');
        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'is_active' => $this->isActive,
            ]);
            $user->syncRoles($assignedRoles);
            session()->flash('success', 'Pengguna berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->reset(['editingId', 'name', 'email', 'password', 'selectedRoles']);
        $this->selectedRoles = [];
    }

    public function confirmDelete(int $id): void
    {
        $user = User::findOrFail($id);

        // Cegah hapus pengguna dengan role sama atau lebih tinggi
        if (!$this->canManageUser($user)) {
            session()->flash('error', 'Anda tidak dapat menghapus pengguna dengan role yang sama atau lebih tinggi dari Anda.');
            return;
        }

        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        $user = User::findOrFail($this->deletingId);

        // Validasi ulang sebelum eksekusi hapus
        if (!$this->canManageUser($user)) {
            session()->flash('error', 'Anda tidak dapat menghapus pengguna ini.');
            $this->showDeleteModal = false;
            return;
        }

        $user->delete();
        session()->flash('success', 'Pengguna berhasil dihapus.');
        $this->showDeleteModal = false;
        $this->deletingId = null;
    }

    public function toggleActive(int $id): void
    {
        $user = User::findOrFail($id);

        // Cegah pengubahan status pengguna dengan role sama atau lebih tinggi
        if (!$this->canManageUser($user)) {
            session()->flash('error', 'Anda tidak dapat mengubah status pengguna dengan role yang sama atau lebih tinggi dari Anda.');
            return;
        }

        $user->update(['is_active' => !$user->is_active]);
        session()->flash('success', 'Status pengguna berhasil diubah.');
    }

    // -------------------------------------------------------------------------
    // Render: filter daftar & role berdasarkan hierarki
    // -------------------------------------------------------------------------

    public function render()
    {
        $lowerRoles = $this->manageableRoles();
        $myLevel = RoleHierarchy::getLevel($this->currentUserRole());

        // Role dengan level >= level pengelola — user yang punya salah satu ini
        // TIDAK boleh ditampilkan (multi-role safety check)
        $higherOrEqualRoles = \Spatie\Permission\Models\Role::where('level', '>=', $myLevel)
            ->pluck('name')
            ->toArray();

        // Tampilkan user yang:
        // 1. Memiliki setidaknya satu role yang boleh dikelola (di bawah level kita)
        // 2. Tidak memiliki satupun role dengan level >= level kita
        $users = User::with('roles')
            ->when(
                !empty($lowerRoles),
                fn($q) => $q->whereHas('roles', fn($r) => $r->whereIn('name', $lowerRoles))
                    ->whereDoesntHave('roles', fn($r) => $r->whereIn('name', $higherOrEqualRoles)),
                fn($q) => $q->whereNull('id') // tidak ada role di bawah → daftar kosong
            )
            ->when($this->search, fn($q) => $q->where(
                fn($q) =>
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%")
            ))
            ->when($this->roleFilter, fn($q) => $q->role($this->roleFilter))
            ->when($this->statusFilter !== '', fn($q) => $q->where('is_active', (bool) $this->statusFilter))
            ->latest()
            ->paginate(10);

        // Hanya tampilkan role yang boleh ditetapkan (lebih rendah dari pengelola)
        $manageableRoles = Role::whereIn('name', $lowerRoles)->get();

        return view('livewire.user-management.index', [
            'users' => $users,
            'roles' => $manageableRoles,
            'currentUserRole' => $this->currentUserRole(),
            'myLevel' => RoleHierarchy::getLevel($this->currentUserRole()),
            'myLevelLabel' => RoleHierarchy::getLevelLabel($this->currentUserRole()),
        ])->layout('layouts.app');
    }
}
