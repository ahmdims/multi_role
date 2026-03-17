<div class="px-4 sm:px-0">
    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Role & Izin</h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola role dan hak akses pengguna &mdash;
                <span class="font-medium text-indigo-600">{{ $myLevelLabel }}</span>
            </p>
        </div>
        <button wire:click="create"
            class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            + Tambah Role
        </button>
    </div>

    {{-- Hierarchy Overview Table --}}
    <div class="mb-6 bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-start justify-between">
            <div>
                <h3 class="text-sm font-semibold text-gray-700">&#127959; Struktur Hierarki Role</h3>
                <p class="text-xs text-gray-400 mt-0.5">
                    Level disimpan di database. Ubah langsung dari input <strong>Nilai Level</strong>
                    di setiap kartu role di bawah &mdash; tanpa perlu deploy ulang.
                </p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nilai Level</th>
                        <th class="px-6 py-2 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                        <th class="px-6 py-2 text-left text-xs font-medium text-gray-500 uppercase">Dapat Mengelola</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($hierarchy as $roleName => $level)
                                    @php $lower = \App\Helpers\RoleHierarchy::getLowerRoles($roleName); @endphp
                                    <tr class="{{ $roleName === auth()->user()->getRoleNames()->first() ? 'bg-indigo-50' : '' }}">
                                        <td class="px-6 py-3 whitespace-nowrap">
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold
                                                {{ $level >= 100 ? 'bg-red-100 text-red-700'
                        : ($level >= 75 ? 'bg-orange-100 text-orange-700'
                            : ($level >= 50 ? 'bg-green-100 text-green-700'
                                : 'bg-blue-100 text-blue-700')) }}">
                                                {{ $level }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-3 whitespace-nowrap">
                                            <span class="text-sm font-medium text-gray-900 capitalize">{{ $roleName }}</span>
                                            @if($roleName === auth()->user()->getRoleNames()->first())
                                                <span class="ml-2 text-xs text-indigo-600 font-medium">(Anda)</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-3 text-xs text-gray-600">
                                            @if(empty($lower))
                                                <span class="text-gray-400 italic">Tidak ada</span>
                                            @else
                                                @foreach($lower as $lr)
                                                    <span
                                                        class="inline-flex items-center rounded px-1.5 py-0.5 mr-1 text-xs bg-gray-100 text-gray-600 capitalize">{{ $lr }}</span>
                                                @endforeach
                                            @endif
                                        </td>
                                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Role Cards --}}
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        @foreach($roles as $role)
            @php
                $roleLvl = \App\Helpers\RoleHierarchy::getLevel($role->name);
                $isAboveMe = $roleLvl >= $myLevel;
                $isProtected = in_array($role->name, \App\Livewire\Admin\RoleManagement::PROTECTED_ROLES);
            @endphp
            <div class="bg-white rounded-lg shadow overflow-hidden {{ $isAboveMe ? 'ring-1 ring-red-100' : '' }}">
                {{-- Card Header --}}
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 flex-1 min-w-0">
                            <h3 class="text-lg font-semibold text-gray-900 capitalize truncate">{{ $role->name }}</h3>
                            <span class="flex-shrink-0 text-xs rounded-full px-2 py-0.5 font-bold
                                {{ $roleLvl >= 100 ? 'bg-red-100 text-red-700'
            : ($roleLvl >= 75 ? 'bg-orange-100 text-orange-700'
                : ($roleLvl >= 50 ? 'bg-green-100 text-green-700'
                    : 'bg-blue-100 text-blue-700')) }}">
                                {{ $roleLvl }}
                            </span>
                            @if($isAboveMe)
                                <span class="flex-shrink-0 text-xs rounded-full px-2 py-0.5 bg-red-100 text-red-600">
                                    &#128274;&nbsp;Di atas Anda
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 ml-3 flex-shrink-0">
                            @if(!$isAboveMe || auth()->user()->hasRole('admin'))
                                <button wire:click="edit({{ $role->id }})"
                                    class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit</button>
                            @endif
                            @if(!$isProtected && !$isAboveMe)
                                <button wire:click="delete({{ $role->id }})"
                                    class="text-red-600 hover:text-red-900 text-sm font-medium">Hapus</button>
                            @elseif($isProtected)
                                <span class="text-xs text-gray-400 italic">Dilindungi</span>
                            @endif
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">{{ $role->users->count() }} pengguna</p>

                    {{-- Inline Level Editor (Admin only) --}}
                    @if(auth()->user()->hasRole('admin'))
                        <div class="mt-3 flex items-center gap-2">
                            <label class="text-xs text-gray-500 whitespace-nowrap font-medium">Nilai Level:</label>
                            <input type="number" min="0" max="999" value="{{ $roleLvl }}"
                                wire:change="updateLevel({{ $role->id }}, $event.target.value)"
                                class="w-20 rounded border border-gray-300 px-2 py-1 text-sm text-center font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-400"
                                title="Ubah nilai level. Semakin tinggi = semakin tinggi otoritas.">
                            <span class="text-xs text-gray-400">&#8593; = otoritas lebih besar</span>
                        </div>
                    @endif
                </div>

                {{-- Permissions --}}
                <div class="px-6 py-4">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-3">
                        Izin Akses ({{ $role->permissions->count() }})
                    </p>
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
                <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl sm:my-8 sm:w-full sm:max-w-lg"
                    style="max-height:90vh;overflow-y:auto;">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">
                            {{ $editingId ? 'Edit Role' : 'Tambah Role' }}
                        </h3>
                        <form wire:submit="save" class="space-y-4">
                            {{-- Name --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Role</label>
                                <input wire:model="roleName" type="text" placeholder="contoh: supervisor"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                @error('roleName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            {{-- Level --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Level Hierarki
                                    <span class="font-normal text-gray-400 text-xs ml-1">(0–999, lebih tinggi = otoritas
                                        lebih besar)</span>
                                </label>
                                <input wire:model="roleLevel" type="number" min="0" max="999" placeholder="0"
                                    class="mt-1 block w-32 rounded-md border border-gray-300 px-3 py-2 text-sm font-semibold focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <p class="mt-1 text-xs text-gray-400">
                                    Nilai bawaan: admin=100, operator=75, dosen=50, mahasiswa=10
                                </p>
                                @error('roleLevel') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            {{-- Permissions --}}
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