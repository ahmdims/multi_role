{{-- Dropdown pemilih role aktif (ditampilkan di navbar) --}}
<div class="relative" x-data="{ open: false }">

    {{-- Trigger --}}
    <button @click="open = !open" @click.outside="open = false"
        class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-white/30 hover:bg-white/10 transition text-sm font-medium text-white">

        <span class="hidden sm:inline">{{ ucfirst($activeRole) }}</span>
        <span class="inline sm:hidden">
            {{-- singkatan --}}
            {{ strtoupper(substr($activeRole, 0, 1)) }}
        </span>

        @if(count($availableRoles) > 1)
            <svg class="w-3 h-3 transition-transform" :class="{ 'rotate-180': open }" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                    d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                    clip-rule="evenodd" />
            </svg>
        @endif
    </button>

    {{-- Dropdown menu --}}
    @if(count($availableRoles) > 1)
        <div x-show="open" x-transition
            class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-lg border border-gray-100 z-50 overflow-hidden">

            <div
                class="px-3 py-2 bg-gray-50 border-b border-gray-100 text-xs text-gray-500 font-semibold uppercase tracking-wide">
                Ganti Role
            </div>

            @foreach($availableRoles as $role)
                <button wire:click="switch('{{ $role['name'] }}')" class="w-full flex items-center justify-between px-3 py-2.5 text-sm hover:bg-indigo-50 transition
                                   {{ $role['is_active'] ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700' }}">

                    <span class="flex items-center gap-2">
                        @if($role['is_active'])
                            <svg class="w-4 h-4 text-indigo-500 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                    clip-rule="evenodd" />
                            </svg>
                        @else
                            <span class="w-4 h-4 shrink-0"></span>
                        @endif
                        {{ $role['label'] }}
                    </span>

                    <span class="text-xs px-1.5 py-0.5 rounded-full bg-gray-100 text-gray-500">
                        Lv.{{ $role['level'] }}
                    </span>
                </button>
            @endforeach
        </div>
    @endif
</div>