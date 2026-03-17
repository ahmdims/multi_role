<div class="px-4 sm:px-0">
    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Role & Izin</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola role dan hak akses pengguna</p>
        </div>
        <button wire:click="create"
            class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            + Tambah Role
        </button>
    </div>

    {{-- Role Cards --}}
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-2">
        @foreach($roles as $role)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 capitalize">{{ $role->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $role->users_count ?? $role->users->count() }} pengguna</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button wire:click="edit({{ $role->id }})"
                            class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit</button>
                        @if(!in_array($role->name, ['admin', 'dosen', 'mahasiswa', 'operator']))
                            <button wire:click="delete({{ $role->id }})"
                                class="text-red-600 hover:text-red-900 text-sm font-medium">Hapus</button>
                        @endif
                    </div>
                </div>
                <div class="px-6 py-4">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-3">Izin Akses
                        ({{ $role->permissions->count() }})</p>
                    @if($role->permissions->isEmpty())
                        <p class="text-sm text-gray-400 italic">Tidak ada izin</p>
                    @else
                        @foreach($permissions as $group => $groupPermissions)
                            @php $rolePerms = $role->permissions->pluck('name'); @endphp
                            @if($groupPermissions->filter(fn($p) => $rolePerms->contains($p->name))->isNotEmpty())
                                <div class="mb-2">
                                    <p class="text-xs font-medium text-gray-600 capitalize mb-1">{{ $group }}:</p>
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($groupPermissions as $perm)
                                            @if($rolePerms->contains($perm->name))
                                                <span
                                                    class="inline-flex items-center rounded px-1.5 py-0.5 text-xs bg-indigo-100 text-indigo-700">
                                                    {{ explode('.', $perm->name)[1] ?? $perm->name }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- Create/Edit Role Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" wire:click="$set('showModal', false)"></div>
                <div
                    class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl sm:my-8 sm:w-full sm:max-w-lg max-h-screen overflow-y-auto">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">
                            {{ $editingId ? 'Edit Role' : 'Tambah Role' }}
                        </h3>
                        <form wire:submit="save" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Role</label>
                                <input wire:model="roleName" type="text" placeholder="contoh: supervisor"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                @error('roleName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Izin Akses</label>
                                @foreach($permissions as $group => $groupPermissions)
                                    <div class="mb-3">
                                        <p class="text-xs font-semibold text-gray-500 uppercase mb-1">{{ $group }}</p>
                                        <div class="grid grid-cols-2 gap-1">
                                            @foreach($groupPermissions as $perm)
                                                <label class="flex items-center space-x-2 text-sm">
                                                    <input type="checkbox" wire:model="selectedPermissions"
                                                        value="{{ $perm->name }}"
                                                        class="h-4 w-4 rounded border-gray-300 text-indigo-600">
                                                    <span
                                                        class="text-gray-700">{{ explode('.', $perm->name)[1] ?? $perm->name }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="flex justify-end space-x-3 pt-4 border-t">
                                <button type="button" wire:click="$set('showModal', false)"
                                    class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>