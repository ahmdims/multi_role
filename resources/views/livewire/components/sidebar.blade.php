<!-- Sidebar -->
<div class="fixed w-(--sidebar-width) lg:top-(--header-height) top-0 bottom-0 z-20 hidden lg:flex flex-col items-stretch shrink-0 group py-3 lg:py-0 [--kt-drawer-enable:true] lg:[--kt-drawer-enable:false]"
    data-kt-drawer="true" data-kt-drawer-class="kt-drawer kt-drawer-start top-0 bottom-0" id="sidebar">
    <div class="flex grow shrink-0" id="sidebar_content">
        <div
            class="kt-scrollable-y-auto grow gap-2.5 shrink-0 flex items-center flex-col max-h-[calc(100dvh-10px)] lg:max-h-[calc(100dvh-70px)]">

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
                class="kt-btn kt-btn-ghost kt-btn-icon rounded-full size-10 border border-transparent text-secondary-foreground
                       hover:bg-background hover:[&_i]:text-primary hover:border-input
                       [.active&]:bg-background [.active&]:[&_i]:text-primary [.active&]:border-input
                       {{ request()->routeIs('dashboard') ? 'bg-background [&_i]:text-primary border-input active' : '' }}" data-kt-tooltip=""
                data-kt-tooltip-placement="right">
                <span class="kt-menu-icon">
                    <i class="ki-filled ki-chart-line-star text-lg"></i>
                </span>
                <span class="kt-tooltip" data-kt-tooltip-content="true">Dashboard</span>
            </a>

            {{-- Profile --}}
            <a href="{{ route('profile') }}"
                class="kt-btn kt-btn-ghost kt-btn-icon rounded-full size-10 border border-transparent text-secondary-foreground
                       hover:bg-background hover:[&_i]:text-primary hover:border-input
                       [.active&]:bg-background [.active&]:[&_i]:text-primary [.active&]:border-input
                       {{ request()->routeIs('profile') ? 'bg-background [&_i]:text-primary border-input active' : '' }}" data-kt-tooltip=""
                data-kt-tooltip-placement="right">
                <span class="kt-menu-icon">
                    <i class="ki-filled ki-profile-circle text-lg"></i>
                </span>
                <span class="kt-tooltip" data-kt-tooltip-content="true">Profil</span>
            </a>

            @auth
                @php $activeRole = auth()->user()->activeRoleName(); @endphp

                {{-- User Management (admin & operator) --}}
                @if(in_array($activeRole, ['admin', 'operator']))
                    <a href="{{ route('users.index') }}"
                        class="kt-btn kt-btn-ghost kt-btn-icon rounded-full size-10 border border-transparent text-secondary-foreground
                                       hover:bg-background hover:[&_i]:text-primary hover:border-input
                                       [.active&]:bg-background [.active&]:[&_i]:text-primary [.active&]:border-input
                                       {{ request()->routeIs('users.*') ? 'bg-background [&_i]:text-primary border-input active' : '' }}" data-kt-tooltip=""
                        data-kt-tooltip-placement="right">
                        <span class="kt-menu-icon">
                            <i class="ki-filled ki-users text-lg"></i>
                        </span>
                        <span class="kt-tooltip" data-kt-tooltip-content="true">Pengguna</span>
                    </a>
                @endif

                {{-- Role Management (admin only) --}}
                @if($activeRole === 'admin')
                    <a href="{{ route('admin.roles') }}"
                        class="kt-btn kt-btn-ghost kt-btn-icon rounded-full size-10 border border-transparent text-secondary-foreground
                                       hover:bg-background hover:[&_i]:text-primary hover:border-input
                                       [.active&]:bg-background [.active&]:[&_i]:text-primary [.active&]:border-input
                                       {{ request()->routeIs('admin.roles') ? 'bg-background [&_i]:text-primary border-input active' : '' }}" data-kt-tooltip=""
                        data-kt-tooltip-placement="right">
                        <span class="kt-menu-icon">
                            <i class="ki-filled ki-security-user text-lg"></i>
                        </span>
                        <span class="kt-tooltip" data-kt-tooltip-content="true">Role & Izin</span>
                    </a>
                @endif
            @endauth

        </div>
    </div>
</div>
<!-- End of Sidebar -->