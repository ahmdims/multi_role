<!-- Header -->
<header class="flex items-center fixed z-10 top-0 left-0 right-0 shrink-0 h-(--header-height) bg-muted" id="header">
    <!-- Container -->
    <div class="kt-container-fluid flex justify-between items-stretch px-5 lg:ps-0 lg:gap-4" id="header_container">
        <div class="flex items-center me-1">
            <div class="flex items-center justify-center lg:w-(--sidebar-width) gap-1 shrink-0">
                <button class="kt-btn kt-btn-icon kt-btn-ghost -ms-2 lg:hidden" data-kt-drawer-toggle="#sidebar">
                    <i class="ki-filled ki-menu">
                    </i>
                </button>
                <a class="mx-1" href="{{ route('dashboard') }}">
                    <img class="dark:hidden min-h-[24px]" src="{{ asset('assets/media/app/mini-logo-primary.svg') }}" />
                    <img class="hidden dark:block min-h-[24px]" src="{{ asset('assets/media/app/mini-logo-primary.svg') }}" />
                </a>
            </div>
            <div class="flex items-center">
                <h3 class="text-secondary-foreground text-base hidden md:block">
                    {{ config('app.name') }}
                </h3>
                <span class="text-sm text-muted-foreground font-medium px-2.5 hidden md:inline">
                    /
                </span>
                <div class="kt-menu kt-menu-default" data-kt-menu="true">
                    <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px"
                        data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown"
                        data-kt-menu-item-trigger="hover">
                        <button class="kt-menu-toggle text-mono font-medium">
                            {{ ucfirst(auth()->user()->activeRoleName() ?: 'Menu') }}
                            <span class="kt-menu-arrow">
                                <i class="ki-filled ki-down">
                                </i>
                            </span>
                        </button>
                        <div class="kt-menu-dropdown w-48 py-2">
                            <div class="kt-menu-item">
                                <a class="kt-menu-link" href="{{ route('dashboard') }}" tabindex="0">
                                    <span class="kt-menu-icon">
                                        <i class="ki-filled ki-chart-line-star">
                                        </i>
                                    </span>
                                    <span class="kt-menu-title">
                                        Dashboard
                                    </span>
                                </a>
                            </div>
                            <div class="kt-menu-item {{ request()->routeIs('profile') ? 'active' : '' }}">
                                <a class="kt-menu-link" href="{{ route('profile') }}" tabindex="0">
                                    <span class="kt-menu-icon">
                                        <i class="ki-filled ki-profile-circle">
                                        </i>
                                    </span>
                                    <span class="kt-menu-title">
                                        Profil Saya
                                    </span>
                                </a>
                            </div>
                            @if(in_array(auth()->user()->activeRoleName(), ['admin', 'operator']))
                                <div class="kt-menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                    <a class="kt-menu-link" href="{{ route('users.index') }}" tabindex="0">
                                        <span class="kt-menu-icon">
                                            <i class="ki-filled ki-users">
                                            </i>
                                        </span>
                                        <span class="kt-menu-title">
                                            Pengguna
                                        </span>
                                    </a>
                                </div>
                            @endif
                            @if(auth()->user()->activeRoleName() === 'admin')
                                <div class="kt-menu-item {{ request()->routeIs('admin.roles') ? 'active' : '' }}">
                                    <a class="kt-menu-link" href="{{ route('admin.roles') }}" tabindex="0">
                                        <span class="kt-menu-icon">
                                            <i class="ki-filled ki-security-user">
                                            </i>
                                        </span>
                                        <span class="kt-menu-title">
                                            Role & Izin
                                        </span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Logo -->
        <!-- Topbar -->
        <div class="flex items-center lg:gap-3.5">

            <!-- Search -->
            <div>
                <button
                    class="kt-btn kt-btn-ghost kt-btn-icon hover:bg-primary/10 hover:[&_i]:text-primary group size-9 rounded-full">
                    <i class="ki-filled ki-magnifier group-hover:text-primary text-lg">
                    </i>
                </button>
            </div>
            <!-- End of Search -->

            <!-- Chat -->
            <button
                class="kt-btn kt-btn-ghost kt-btn-icon hover:bg-primary/10 hover:[&_i]:text-primary size-9 rounded-full"
                data-kt-drawer-toggle="#chat_drawer">
                <i class="ki-filled ki-messages text-lg">
                </i>
            </button>
            <!-- End of Chat -->

            <!-- Apps -->
            <div data-kt-dropdown="true" data-kt-dropdown-offset="10px, 10px" data-kt-dropdown-offset-rtl="-10px, 10px"
                data-kt-dropdown-placement="bottom-end" data-kt-dropdown-placement-rtl="bottom-start">
                <button
                    class="kt-btn kt-btn-ghost kt-btn-icon hover:bg-primary/10 hover:[&_i]:text-primary kt-dropdown-open:bg-primary/10 kt-dropdown-open:[&_i]:text-primary size-9 rounded-full"
                    data-kt-dropdown-toggle="true">
                    <i class="ki-filled ki-element-11 text-lg">
                    </i>
                </button>
                <div class="kt-dropdown-menu w-screen max-w-[320px] p-0" data-kt-dropdown-menu="true">
                    <div
                        class="flex items-center justify-between gap-2.5 border-b border-b-border px-5 py-3 text-xs font-medium text-secondary-foreground">
                        <span>Apps</span>
                        <span>Enabled</span>
                    </div>
                    <div class="kt-scrollable-y-auto flex max-h-[400px] flex-col divide-y divide-border">
                        <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <div
                                    class="bg-accent/60 flex size-10 shrink-0 items-center justify-center rounded-full border border-border">
                                    <img alt="" class="size-6" src="{{ asset('assets/media/brand-logos/jira.svg') }}" />
                                </div>
                                <div class="flex flex-col">
                                    <a class="hover:text-primary text-sm font-semibold text-mono" href="#">Jira</a>
                                    <span class="text-xs font-medium text-secondary-foreground">Project
                                        management</span>
                                </div>
                            </div>
                            <input class="kt-switch" type="checkbox" value="1" />
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <div
                                    class="bg-accent/60 flex size-10 shrink-0 items-center justify-center rounded-full border border-border">
                                    <img alt="" class="size-6"
                                        src="{{ asset('assets/media/brand-logos/inferno.svg') }}" />
                                </div>
                                <div class="flex flex-col">
                                    <a class="hover:text-primary text-sm font-semibold text-mono" href="#">Inferno</a>
                                    <span class="text-xs font-medium text-secondary-foreground">Ensures healthcare
                                        app</span>
                                </div>
                            </div>
                            <input checked="" class="kt-switch" type="checkbox" value="1" />
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <div
                                    class="bg-accent/60 flex size-10 shrink-0 items-center justify-center rounded-full border border-border">
                                    <img alt="" class="size-6"
                                        src="{{ asset('assets/media/brand-logos/evernote.svg') }}" />
                                </div>
                                <div class="flex flex-col">
                                    <a class="hover:text-primary text-sm font-semibold text-mono" href="#">Evernote</a>
                                    <span class="text-xs font-medium text-secondary-foreground">Notes management
                                        app</span>
                                </div>
                            </div>
                            <input checked="" class="kt-switch" type="checkbox" value="1" />
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <div
                                    class="bg-accent/60 flex size-10 shrink-0 items-center justify-center rounded-full border border-border">
                                    <img alt="" class="size-6"
                                        src="{{ asset('assets/media/brand-logos/gitlab.svg') }}" />
                                </div>
                                <div class="flex flex-col">
                                    <a class="hover:text-primary text-sm font-semibold text-mono" href="#">Gitlab</a>
                                    <span class="text-xs font-medium text-secondary-foreground">DevOps platform</span>
                                </div>
                            </div>
                            <input class="kt-switch" type="checkbox" value="1" />
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <div
                                    class="bg-accent/60 flex size-10 shrink-0 items-center justify-center rounded-full border border-border">
                                    <img alt="" class="size-6"
                                        src="{{ asset('assets/media/brand-logos/google-webdev.svg') }}" />
                                </div>
                                <div class="flex flex-col">
                                    <a class="hover:text-primary text-sm font-semibold text-mono" href="#">Google
                                        webdev</a>
                                    <span class="text-xs font-medium text-secondary-foreground">Building web
                                        experiences</span>
                                </div>
                            </div>
                            <input checked="" class="kt-switch" type="checkbox" value="1" />
                        </div>
                    </div>
                    <div class="grid border-t border-t-border p-5">
                        <a class="kt-btn kt-btn-outline justify-center" href="#">Go to Apps</a>
                    </div>
                </div>
            </div>
            <!-- End of Apps -->

            <!-- Notifications -->
            <button
                class="kt-btn kt-btn-ghost kt-btn-icon hover:bg-primary/10 hover:[&_i]:text-primary size-9 rounded-full"
                data-kt-drawer-toggle="#notifications_drawer">
                <i class="ki-filled ki-notification-status text-lg">
                </i>
            </button>
            <!-- End of Notifications -->

            <!-- User -->
            <div class="shrink-0" data-kt-dropdown="true" data-kt-dropdown-offset="10px, 10px"
                data-kt-dropdown-offset-rtl="-20px, 10px" data-kt-dropdown-placement="bottom-end"
                data-kt-dropdown-placement-rtl="bottom-start" data-kt-dropdown-trigger="click">
                <div class="shrink-0 cursor-pointer" data-kt-dropdown-toggle="true">
                    <div
                        class="size-9 rounded-full border-primary/40 bg-primary/10 flex items-center justify-center">
                        <span
                            class="text-sm font-bold text-primary uppercase">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                </div>
                <div class="kt-dropdown-menu w-[250px] hidden" data-kt-dropdown-menu="true">
                    <div class="flex items-center justify-between gap-1.5 px-2.5 py-1.5">
                        <div class="flex items-center gap-2">
                            <div
                                class="size-9 rounded-full border-primary/40 bg-primary/10 flex items-center justify-center shrink-0">
                                <span
                                    class="text-sm font-bold text-primary uppercase">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <span class="text-sm font-semibold leading-none text-foreground">
                                    {{ auth()->user()->name }}
                                </span>
                                <span class="text-xs font-medium leading-none text-secondary-foreground">
                                    {{ auth()->user()->email }}
                                </span>
                            </div>
                        </div>
                        <!-- <span class="kt-badge kt-badge-sm kt-badge-primary kt-badge-outline capitalize">
                            {{ auth()->user()->activeRoleName() ?: 'User' }}
                        </span> -->
                    </div>
                    <ul class="kt-dropdown-menu-sub">
                        <li>
                            <div class="kt-dropdown-menu-separator">
                            </div>
                        </li>
                        <li>
                            <a class="kt-dropdown-menu-link" href="{{ route('dashboard') }}">
                                <i class="ki-filled ki-chart-line-star">
                                </i>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a class="kt-dropdown-menu-link" href="{{ route('profile') }}">
                                <i class="ki-filled ki-profile-circle">
                                </i>
                                Profil Saya
                            </a>
                        </li>
                        @if(count($availableRoles) > 1)
                        <li data-kt-dropdown="true" data-kt-dropdown-placement="right-start" data-kt-dropdown-trigger="hover">
                            <button class="kt-dropdown-menu-toggle" data-kt-dropdown-toggle="true">
                                <i class="ki-filled ki-shield-tick"></i>
                                Ganti Role
                                <span class="kt-dropdown-menu-indicator">
                                    <i class="ki-filled ki-right text-xs"></i>
                                </span>
                            </button>
                            <div class="kt-dropdown-menu w-[200px]" data-kt-dropdown-menu="true">
                                <ul class="kt-dropdown-menu-sub">
                                    @foreach($availableRoles as $role)
                                    <li class="{{ $role['is_active'] ? 'active' : '' }}">
                                        <button wire:click="switchRole('{{ $role['name'] }}')" class="kt-dropdown-menu-link w-full text-left">
                                            @if($role['is_active'])
                                                <i class="ki-filled ki-check-circle text-primary"></i>
                                            @else
                                                <i class="ki-outline ki-circle"></i>
                                            @endif
                                            <span class="capitalize">{{ $role['label'] }}</span>
                                            <span class="kt-badge kt-badge-xs kt-badge-outline ms-auto">Lv.{{ $role['level'] }}</span>
                                        </button>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                        @endif
                        <li>
                            <div class="kt-dropdown-menu-separator">
                            </div>
                        </li>
                    </ul>
                    <div class="mb-2.5 flex flex-col gap-3.5 px-2.5 pt-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2">
                                <i class="ki-filled ki-moon text-base text-muted-foreground">
                                </i>
                                <span class="text-2sm font-medium">
                                    Dark Mode
                                </span>
                            </span>
                            <input class="kt-switch" data-kt-theme-switch-state="dark"
                                data-kt-theme-switch-toggle="true" name="check" type="checkbox" value="1" />
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="kt-btn kt-btn-outline w-full justify-center">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End of User -->

        </div>
        <!-- End of Topbar -->
    </div>
    <!-- End of Container -->
</header>
<!-- End of Header -->