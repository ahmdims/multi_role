<div class="kt-container-fluid pb-7.5">
    {{-- Header --}}
    <div class="mb-7 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-semibold text-mono">Manajemen Pengguna</h1>
            <p class="text-sm text-muted-foreground mt-1">
                Kelola pengguna sistem &mdash;
                <span class="font-medium text-primary">{{ $myLevelLabel }}</span>
            </p>
        </div>
        @can('user.create')
            <button wire:click="create" class="kt-btn kt-btn-primary">
                <i class="ki-filled ki-plus"></i> Tambah Pengguna
            </button>
        @endcan
    </div>

    {{-- Hierarchy Info Banner --}}
    <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 p-4">
        <div class="flex items-start gap-3">
            <span class="text-amber-500 mt-0.5">&#9432;</span>
            <div class="text-sm text-amber-800">
                <p class="font-medium">Pembatasan Hierarki Role</p>
                <p class="mt-1">
                    Sebagai <strong class="capitalize">{{ $currentUserRole }}</strong> (level {{ $myLevel }}),
                    Anda hanya dapat melihat, membuat, mengubah, dan menghapus pengguna dengan
                    role di <strong>bawah</strong> level Anda.
                    Pengguna dengan role yang sama atau lebih tinggi tidak ditampilkan dan tidak dapat dikelola.
                </p>
                @if($roles->isNotEmpty())
                    <p class="mt-1">
                        Role yang dapat Anda kelola:
                        @foreach($roles as $r)
                            <span
                                class="inline-flex items-center rounded px-1.5 py-0.5 text-xs font-medium bg-amber-200 text-amber-900 capitalize">{{ $r->name }}</span>
                        @endforeach
                    </p>
                @else
                    <p class="mt-1 font-medium text-amber-900">Tidak ada role di bawah level Anda.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="mb-4 bg-white rounded-lg shadow p-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama atau email..."
                class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <select wire:model.live="roleFilter"
                class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                @endforeach
            </select>
            <select wire:model.live="statusFilter"
                class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Status</option>
                <option value="1">Aktif</option>
                <option value="0">Tidak Aktif</option>
            </select>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Level
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $user)
                    @php
                        $userHighestLevel = $user->roles->max('level') ?? 0;
                    @endphp
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center mr-3">
                                    <span
                                        class="text-indigo-700 font-medium text-xs">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                                </div>
                                <span class="text-sm font-medium text-gray-900">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @foreach($user->roles as $role)
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize
                                                    @if($role->name === 'admin') bg-red-100 text-red-800
                                                    @elseif($role->name === 'dosen') bg-green-100 text-green-800
                                                    @elseif($role->name === 'mahasiswa') bg-blue-100 text-blue-800
                                                    @else bg-yellow-100 text-yellow-800
                                                    @endif">
                                    {{ $role->name }}
                                </span>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-xs text-gray-400">Lv.{{ $userHighestLevel }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button wire:click="toggleActive({{ $user->id }})"
                                class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium cursor-pointer
                                                {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-500' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            @can('user.edit')
                                <button wire:click="edit({{ $user->id }})"
                                    class="text-indigo-600 hover:text-indigo-900">Edit</button>
                            @endcan
                            @can('user.delete')
                                <button wire:click="confirmDelete({{ $user->id }})"
                                    class="text-red-600 hover:text-red-900">Hapus</button>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">
                            Tidak ada data pengguna yang dapat Anda kelola.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $users->links() }}
        </div>
    </div>

    {{-- Create/Edit Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                    wire:click="$set('showModal', false)"></div>
                <div
                    class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-1">
                            {{ $editingId ? 'Edit Pengguna' : 'Tambah Pengguna' }}
                        </h3>
                        {{-- Hierarchy note in modal --}}
                        <p class="text-xs text-amber-600 mb-4">
                            &#9432; Role yang tersedia hanya role dengan level di bawah Anda (Lv.{{ $myLevel }}).
                        </p>
                        <form wire:submit="save" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                <input wire:model="name" type="text"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <input wire:model="email" type="email"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Password {{ $editingId ? '(kosongkan jika tidak diubah)' : '' }}
                                </label>
                                <input wire:model="password" type="password"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Role
                                    <span class="text-xs text-gray-400 font-normal ml-1">(bisa pilih lebih dari satu; hanya
                                        role di bawah level Anda)</span>
                                </label>
                                @if($roles->isEmpty())
                                    <p class="text-sm text-red-500">Tidak ada role yang dapat Anda tetapkan.</p>
                                @else
                                    <div class="grid grid-cols-2 gap-2 mt-1">
                                        @foreach($roles as $role)
                                            @php $lvl = \App\Helpers\RoleHierarchy::getLevel($role->name); @endphp
                                            <label
                                                class="flex items-center gap-2 p-2 rounded-md border border-gray-200 hover:bg-indigo-50 cursor-pointer
                                                                                  {{ in_array($role->name, $selectedRoles) ? 'border-indigo-400 bg-indigo-50' : '' }}">
                                                <input type="checkbox" wire:model="selectedRoles" value="{{ $role->name }}"
                                                    class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                                <span class="text-sm text-gray-800 capitalize">{{ $role->name }}</span>
                                                <span class="ml-auto text-xs text-gray-400">Lv.{{ $lvl }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                                @error('selectedRoles') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="flex items-center">
                                <input wire:model="isActive" type="checkbox" id="isActive"
                                    class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                <label for="isActive" class="ml-2 block text-sm text-gray-700">Pengguna Aktif</label>
                            </div>
                            <div class="flex justify-end space-x-3 pt-4 border-t">
                                <button type="button" wire:click="$set('showModal', false)"
                                    class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                                    <span wire:loading.remove>Simpan</span>
                                    <span wire:loading>Menyimpan...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" wire:click="$set('showDeleteModal', false)"></div>
                <div
                    class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl sm:my-8 sm:w-full sm:max-w-sm">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                        <h3 class="text-lg font-medium text-gray-900">Konfirmasi Hapus</h3>
                        <p class="mt-2 text-sm text-gray-500">Apakah Anda yakin ingin menghapus pengguna ini? Tindakan ini
                            tidak bisa dibatalkan.</p>
                        <div class="mt-4 flex justify-end space-x-3">
                            <button wire:click="$set('showDeleteModal', false)"
                                class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Batal
                            </button>
                            <button wire:click="delete"
                                class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>