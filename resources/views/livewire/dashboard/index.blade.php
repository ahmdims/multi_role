<div class="kt-container-fluid pb-7.5">
    {{-- Page Title --}}
    <div class="mb-7">
        <h1 class="text-xl font-semibold text-mono">Dashboard</h1>
        <p class="text-sm text-muted-foreground mt-1">
            Selamat datang, <span class="font-medium text-foreground">{{ auth()->user()->name }}</span>
            &mdash;
            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                @if($roleName === 'admin') bg-red-100 text-red-800
                @elseif($roleName === 'dosen') bg-green-100 text-green-800
                @elseif($roleName === 'mahasiswa') bg-blue-100 text-blue-800
                @else bg-yellow-100 text-yellow-800
                @endif capitalize">
                {{ $roleName }}
            </span>
            &nbsp;|&nbsp; {{ now()->isoFormat('dddd, D MMMM Y') }}
        </p>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-7">
        @foreach($stats as $stat)
            <div class="kt-card">
                <div class="kt-card-content py-5 px-5">
                    <span class="text-sm font-medium text-muted-foreground">{{ $stat['label'] }}</span>
                    <div class="text-3xl font-bold mt-1
                            @if($stat['color'] === 'blue') text-blue-600
                            @elseif($stat['color'] === 'green') text-green-600
                            @elseif($stat['color'] === 'purple') text-purple-600
                            @elseif($stat['color'] === 'red') text-red-600
                            @else text-yellow-600
                            @endif">
                        {{ $stat['value'] }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Role-specific content --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        @if($roleName === 'admin')
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Aksi Cepat</h3>
                </div>
                <div class="kt-card-content pt-4 space-y-3">
                    <a href="{{ route('users.index') }}"
                        class="flex items-center gap-3 p-3 rounded-lg border border-input hover:bg-muted transition">
                        <span class="size-9 flex items-center justify-center rounded-full bg-primary/10">
                            <i class="ki-filled ki-users text-primary"></i>
                        </span>
                        <span class="text-sm font-medium text-foreground">Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('admin.roles') }}"
                        class="flex items-center gap-3 p-3 rounded-lg border border-input hover:bg-muted transition">
                        <span class="size-9 flex items-center justify-center rounded-full bg-green-500/10">
                            <i class="ki-filled ki-security-user text-green-600"></i>
                        </span>
                        <span class="text-sm font-medium text-foreground">Kelola Role & Izin</span>
                    </a>
                </div>
            </div>
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Hierarki Role</h3>
                </div>
                <div class="kt-card-content pt-2">
                    @php
                        $hier = \App\Helpers\RoleHierarchy::getAllSorted();
                        $myRoleName = auth()->user()->getRoleNames()->first() ?? '';
                    @endphp
                    <ul class="space-y-1.5">
                        @foreach($hier as $rName => $rLevel)
                            <li class="flex items-center justify-between text-sm px-3 py-2 rounded-lg
                                            {{ $rName === $myRoleName ? 'bg-primary/10 font-semibold' : 'bg-muted' }}">
                                <span class="capitalize text-foreground flex items-center gap-1.5">
                                    @if($rName === $myRoleName)
                                        <i class="ki-filled ki-right text-primary text-xs"></i>
                                    @endif
                                    {{ $rName }}
                                    @if($rName === $myRoleName)
                                        <span class="text-primary text-xs">(Anda)</span>
                                    @endif
                                </span>
                                <span class="kt-badge kt-badge-sm kt-badge-outline kt-badge-secondary">Lv.{{ $rLevel }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

        @elseif($roleName === 'dosen')
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Jadwal Mengajar Hari Ini</h3>
                </div>
                <div class="kt-card-content py-8 text-center">
                    <p class="text-sm text-muted-foreground">Tidak ada jadwal hari ini.</p>
                </div>
            </div>
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Pengumuman</h3>
                </div>
                <div class="kt-card-content py-8 text-center">
                    <p class="text-sm text-muted-foreground">Tidak ada pengumuman terbaru.</p>
                </div>
            </div>

        @elseif($roleName === 'mahasiswa')
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Jadwal Kuliah</h3>
                </div>
                <div class="kt-card-content py-8 text-center">
                    <p class="text-sm text-muted-foreground">Tidak ada jadwal hari ini.</p>
                </div>
            </div>
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Info Akademik</h3>
                </div>
                <div class="kt-card-content pt-2">
                    <ul class="space-y-2 text-sm">
                        <li class="flex justify-between py-2 border-b border-border">
                            <span class="text-muted-foreground">Semester Aktif</span>
                            <span class="font-medium text-foreground">Ganjil 2025/2026</span>
                        </li>
                        <li class="flex justify-between py-2 border-b border-border">
                            <span class="text-muted-foreground">Batas KRS</span>
                            <span class="font-medium text-foreground">30 Sep 2025</span>
                        </li>
                        <li class="flex justify-between py-2">
                            <span class="text-muted-foreground">Ujian Tengah Semester</span>
                            <span class="font-medium text-foreground">20 Nov 2025</span>
                        </li>
                    </ul>
                </div>
            </div>

        @elseif($roleName === 'operator')
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Aksi Cepat</h3>
                </div>
                <div class="kt-card-content pt-4">
                    <a href="{{ route('users.index') }}"
                        class="flex items-center gap-3 p-3 rounded-lg border border-input hover:bg-muted transition">
                        <span class="size-9 flex items-center justify-center rounded-full bg-primary/10">
                            <i class="ki-filled ki-users text-primary"></i>
                        </span>
                        <span class="text-sm font-medium text-foreground">Kelola Pengguna</span>
                    </a>
                </div>
            </div>
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Hierarki Role</h3>
                </div>
                <div class="kt-card-content pt-2">
                    @php
                        $hier2 = \App\Helpers\RoleHierarchy::getAllSorted();
                        $myRoleName2 = auth()->user()->getRoleNames()->first() ?? '';
                        $myLv2 = \App\Helpers\RoleHierarchy::getLevel($myRoleName2);
                    @endphp
                    <ul class="space-y-1.5">
                        @foreach($hier2 as $rName => $rLevel)
                            <li
                                class="flex items-center justify-between text-sm px-3 py-2 rounded-lg
                                        {{ $rName === $myRoleName2 ? 'bg-primary/10 font-semibold' : ($rLevel >= $myLv2 ? 'bg-red-50' : 'bg-muted') }}">
                                <span class="capitalize text-foreground">
                                    @if($rName === $myRoleName2)
                                        <i class="ki-filled ki-right text-primary text-xs"></i>
                                    @elseif($rLevel > $myLv2)
                                        <i class="ki-filled ki-lock text-red-400 text-xs"></i>
                                    @endif
                                    {{ $rName }}
                                    @if($rName === $myRoleName2)<span class="text-primary text-xs ml-1">(Anda)</span>@endif
                                </span>
                                <span
                                    class="kt-badge kt-badge-sm {{ $rLevel >= $myLv2 && $rName !== $myRoleName2 ? 'kt-badge-danger kt-badge-outline' : 'kt-badge-secondary kt-badge-outline' }}">
                                    Lv.{{ $rLevel }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

    </div>
</div>