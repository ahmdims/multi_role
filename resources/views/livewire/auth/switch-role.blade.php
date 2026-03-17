@if(count($availableRoles) > 1)
    <li data-kt-dropdown="true" data-kt-dropdown-placement="right-start" data-kt-dropdown-trigger="hover">
        <button class="kt-dropdown-menu-toggle" data-kt-dropdown-toggle="true">
            <i class="ki-filled ki-shield-tick">
            </i>
            Ganti Role
            <span class="kt-dropdown-menu-indicator">
                <i class="ki-filled ki-right text-xs">
                </i>
            </span>
        </button>
        <div class="kt-dropdown-menu w-[200px]" data-kt-dropdown-menu="true">
            <ul class="kt-dropdown-menu-sub">
                @foreach($availableRoles as $role)
                    <li class="{{ $role['is_active'] ? 'active' : '' }}">
                        <button wire:click="switchRole('{{ $role['name'] }}')" class="kt-dropdown-menu-link w-full text-left">
                            @if($role['is_active'])
                                <i class="ki-filled ki-check-circle text-primary">
                                </i>
                            @else
                                <i class="ki-outline ki-circle">
                                </i>
                            @endif
                            <span class="capitalize">{{ $role['label'] }}</span>
                            <span class="kt-badge kt-badge-xs kt-badge-outline ms-auto">Lv.{{ $role['level'] }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>
    </li>
@else
    <li>
        <div class="kt-dropdown-menu-link pointer-events-none">
            <i class="ki-filled ki-shield-tick">
            </i>
            <span class="capitalize">{{ $activeRole }}</span>
        </div>
    </li>
@endif