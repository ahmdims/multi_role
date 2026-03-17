<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - {{ $title ?? 'Dashboard' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>

<body class="h-full">

    <div class="min-h-full">
        {{-- Navbar --}}
        <nav class="bg-indigo-600">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <span class="text-white font-bold text-xl">{{ config('app.name') }}</span>
                        </div>
                        <div class="hidden md:block ml-10">
                            <div class="flex items-baseline space-x-4">
                                <a href="{{ route('dashboard') }}"
                                    class="{{ request()->routeIs('dashboard') ? 'bg-indigo-700 text-white' : 'text-indigo-200 hover:bg-indigo-500 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
                                    Dashboard
                                </a>

                                @php $activeRole = auth()->user()->activeRoleName(); @endphp

                                @if(in_array($activeRole, ['admin', 'operator']))
                                    <a href="{{ route('users.index') }}"
                                        class="{{ request()->routeIs('users.*') ? 'bg-indigo-700 text-white' : 'text-indigo-200 hover:bg-indigo-500 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
                                        Pengguna
                                    </a>
                                @endif

                                @if($activeRole === 'admin')
                                    <a href="{{ route('admin.roles') }}"
                                        class="{{ request()->routeIs('admin.roles') ? 'bg-indigo-700 text-white' : 'text-indigo-200 hover:bg-indigo-500 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
                                        Role & Izin
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- User dropdown --}}
                    <div class="hidden md:block">
                        <div class="ml-4 flex items-center md:ml-6 space-x-4">
                            {{-- Role Switcher (tampil jika user punya >1 role) --}}
                            @livewire('auth.switch-role')

                            <div class="text-right">
                                <p class="text-white text-sm font-medium">{{ auth()->user()->name }}</p>
                                <p class="text-indigo-200 text-xs capitalize">
                                    {{ auth()->user()->activeRoleName() ?: '-' }}
                                </p>
                            </div>
                            <a href="{{ route('profile') }}" class="text-indigo-200 hover:text-white text-sm">Profil</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-indigo-200 hover:text-white text-sm">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Page Header --}}
        @if(isset($header))
            <header class="bg-white shadow">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-4">
                <div class="rounded-md bg-green-50 p-4 border border-green-200">
                    <p class="text-sm text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-4">
                <div class="rounded-md bg-red-50 p-4 border border-red-200">
                    <p class="text-sm text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        {{-- Main Content --}}
        <main>
            <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </main>
    </div>

    @livewireScripts
</body>

</html>