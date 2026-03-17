<!-- Navbar -->
<div class="flex items-stretch lg:fixed z-5 top-(--header-height) start-(--sidebar-width) end-5 h-(--navbar-height) mx-5 lg:mx-0 bg-muted"
    id="navbar">
    <div class="rounded-t-xl border border-input border-b-input bg-background flex items-stretch grow">
        <!-- Container -->
        <div class="kt-container-fluid flex justify-between items-stretch gap-5">
            <div class="grid items-stretch">
                <div class="kt-scrollable-x-auto flex items-stretch">
                    <div class="kt-menu gap-5 lg:gap-7.5" data-kt-menu="true">

                        {{-- Dashboard --}}
                        <div
                            class="kt-menu-item {{ request()->routeIs('dashboard') ? 'kt-menu-item-active' : '' }} border-b-2 border-b-transparent kt-menu-item-active:border-b-mono">
                            <a class="kt-menu-link gap-1.5" href="{{ route('dashboard') }}">
                                <span
                                    class="kt-menu-title text-nowrap text-sm text-foreground kt-menu-item-active:text-mono kt-menu-item-active:font-medium">
                                    Dashboard
                                </span>
                            </a>
                        </div>

                        {{-- Profile --}}
                        <div
                            class="kt-menu-item {{ request()->routeIs('profile') ? 'kt-menu-item-active' : '' }} border-b-2 border-b-transparent kt-menu-item-active:border-b-mono">
                            <a class="kt-menu-link gap-1.5" href="{{ route('profile') }}">
                                <span
                                    class="kt-menu-title text-nowrap text-sm text-foreground kt-menu-item-active:text-mono kt-menu-item-active:font-medium">
                                    Profil
                                </span>
                            </a>
                        </div>

                        @auth
                            @php $activeRole = auth()->user()->activeRoleName(); @endphp

                            {{-- User Management --}}
                            @if(in_array($activeRole, ['admin', 'operator']))
                                <div
                                    class="kt-menu-item {{ request()->routeIs('users.*') ? 'kt-menu-item-active' : '' }} border-b-2 border-b-transparent kt-menu-item-active:border-b-mono">
                                    <a class="kt-menu-link gap-1.5" href="{{ route('users.index') }}">
                                        <span
                                            class="kt-menu-title text-nowrap text-sm text-foreground kt-menu-item-active:text-mono kt-menu-item-active:font-medium">
                                            Pengguna
                                        </span>
                                    </a>
                                </div>
                            @endif

                            {{-- Admin: Role Management --}}
                            @if($activeRole === 'admin')
                                <div
                                    class="kt-menu-item {{ request()->routeIs('admin.roles') ? 'kt-menu-item-active' : '' }} border-b-2 border-b-transparent kt-menu-item-active:border-b-mono">
                                    <a class="kt-menu-link gap-1.5" href="{{ route('admin.roles') }}">
                                        <span
                                            class="kt-menu-title text-nowrap text-sm text-foreground kt-menu-item-active:text-mono kt-menu-item-active:font-medium">
                                            Role & Izin
                                        </span>
                                    </a>
                                </div>
                            @endif
                        @endauth

                    </div>
                </div>
            </div>

            {{-- Right side: role badge --}}
            @auth
                <div class="flex items-center shrink-0 gap-2">
                    <span class="kt-badge kt-badge-sm kt-badge-primary kt-badge-outline capitalize">
                        {{ auth()->user()->activeRoleName() ?: '-' }}
                    </span>
                </div>
            @endauth
        </div>
        <!-- End of Container -->
    </div>
</div>
<!-- End of Navbar -->