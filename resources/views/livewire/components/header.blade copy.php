<!-- Header -->
<header class="flex items-center fixed z-10 top-0 left-0 right-0 shrink-0 h-(--header-height) bg-muted" id="header">
    <!-- Container -->
    <div class="kt-container-fluid flex justify-between items-stretch px-5 lg:ps-0 lg:gap-4" id="header_container">
        <!-- Logo & App Name -->
        <div class="flex items-center me-1">
            <div class="flex items-center justify-center lg:w-(--sidebar-width) gap-1 shrink-0">
                <button class="kt-btn kt-btn-icon kt-btn-ghost -ms-2 lg:hidden" data-kt-drawer-toggle="#sidebar">
                    <i class="ki-filled ki-menu"></i>
                </button>
                <a class="mx-1" href="{{ route('dashboard') }}">
                    <img class="dark:hidden min-h-[24px]" src="{{ asset('assets/media/app/mini-logo-primary.svg') }}"
                        alt="{{ config('app.name') }}" />
                    <img class="hidden dark:block min-h-[24px]"
                        src="{{ asset('assets/media/app/mini-logo-primary-dark.svg') }}"
                        alt="{{ config('app.name') }}" />
                </a>
            </div>
            <div class="flex items-center">
                <h3 class="text-secondary-foreground text-base hidden md:block font-semibold">
                    {{ config('app.name') }}
                </h3>
            </div>
        </div>

        <!-- Topbar -->
        <div class="flex items-center lg:gap-3.5">

            {{-- Role Switcher --}}
            @auth
                <div class="hidden sm:flex items-center">
                    @livewire('auth.switch-role')
                </div>
            @endauth

            {{-- Theme Toggle Button --}}
            <button class="kt-btn kt-btn-icon kt-btn-ghost" id="theme_toggle_btn" onclick="toggleTheme()"
                title="Toggle Theme">
                <i class="ki-filled ki-moon text-lg dark:hidden"></i>
                <i class="ki-filled ki-sun text-lg hidden dark:inline"></i>
            </button>

            {{-- User Dropdown --}}
            @auth
                <div class="shrink-0" data-kt-dropdown="true" data-kt-dropdown-offset="10px, 10px"
                    data-kt-dropdown-placement="bottom-end" data-kt-dropdown-trigger="click">
                    <div class="shrink-0 cursor-pointer flex items-center gap-2" data-kt-dropdown-toggle="true">
                        <div
                            class="size-9 shrink-0 rounded-full bg-primary/10 flex items-center justify-center border-2 border-primary/30">
                            <span class="text-sm font-bold text-primary uppercase">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </span>
                        </div>
                        <span class="text-sm font-medium text-secondary-foreground hidden md:block">
                            {{ auth()->user()->name }}
                        </span>
                        <i class="ki-filled ki-down text-xs text-muted-foreground hidden md:inline"></i>
                    </div>
                    <div class="kt-dropdown-menu w-[220px] hidden" data-kt-dropdown-menu="true">
                        <div class="flex items-center gap-2.5 px-2.5 py-2 border-b border-border">
                            <div class="size-9 shrink-0 rounded-full bg-primary/10 flex items-center justify-center">
                                <span class="text-sm font-bold text-primary uppercase">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </span>
                            </div>
                            <div class="flex flex-col gap-0.5 min-w-0">
                                <span class="text-sm font-semibold text-foreground truncate">
                                    {{ auth()->user()->name }}
                                </span>
                                <span class="text-xs text-muted-foreground truncate">
                                    {{ auth()->user()->email }}
                                </span>
                                <span class="text-xs text-primary capitalize font-medium">
                                    {{ auth()->user()->activeRoleName() ?: '-' }}
                                </span>
                            </div>
                        </div>
                        <ul class="kt-dropdown-menu-sub">
                            <li>
                                <a class="kt-dropdown-menu-link" href="{{ route('profile') }}">
                                    <i class="ki-filled ki-profile-circle"></i>
                                    Profil Saya
                                </a>
                            </li>
                            <li>
                                <div class="kt-dropdown-menu-separator"></div>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="kt-dropdown-menu-link w-full text-left text-red-500 hover:text-red-600">
                                        <i class="ki-filled ki-exit-right"></i>
                                        Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            @endauth
        </div>
        <!-- End of Topbar -->
    </div>
    <!-- End of Container -->
</header>
<!-- End of Header -->

<script>
    function toggleTheme() {
        const html = document.documentElement;
        const isDark = html.classList.contains('dark');
        html.classList.toggle('dark', !isDark);
        html.classList.toggle('light', isDark);
        localStorage.setItem('kt-theme', isDark ? 'light' : 'dark');
    }
</script>