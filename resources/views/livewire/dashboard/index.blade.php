<div class="px-4 sm:px-0">
    {{-- Welcome Banner --}}
    <div class="mb-6 rounded-lg bg-white p-6 shadow">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Selamat Datang, {{ auth()->user()->name }}!
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Login sebagai:
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                        @if($roleName === 'admin') bg-red-100 text-red-800
                        @elseif($roleName === 'dosen') bg-green-100 text-green-800
                        @elseif($roleName === 'mahasiswa') bg-blue-100 text-blue-800
                        @else bg-yellow-100 text-yellow-800
                        @endif capitalize">
                        {{ $roleName }}
                    </span>
                </p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">{{ now()->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($stats as $stat)
            <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
                <dt class="truncate text-sm font-medium text-gray-500">{{ $stat['label'] }}</dt>
                <dd class="mt-1 text-3xl font-semibold tracking-tight
                        @if($stat['color'] === 'blue') text-blue-600
                        @elseif($stat['color'] === 'green') text-green-600
                        @elseif($stat['color'] === 'purple') text-purple-600
                        @elseif($stat['color'] === 'red') text-red-600
                        @else text-yellow-600
                        @endif">
                    {{ $stat['value'] }}
                </dd>
            </div>
        @endforeach
    </div>

    {{-- Role-specific content --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">

        @if($roleName === 'admin')
            {{-- Admin: Quick actions --}}
            <div class="rounded-lg bg-white shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Aksi Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('users.index') }}"
                        class="flex items-center p-3 rounded-md bg-indigo-50 hover:bg-indigo-100 transition">
                        <span class="text-indigo-600 font-medium text-sm">&#x1F464; Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('admin.roles') }}"
                        class="flex items-center p-3 rounded-md bg-green-50 hover:bg-green-100 transition">
                        <span class="text-green-600 font-medium text-sm">&#x1F512; Kelola Role & Izin</span>
                    </a>
                </div>
            </div>
            <div class="rounded-lg bg-white shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-3">Hierarki Role Anda</h3>
                @php
                    $hier = \App\Helpers\RoleHierarchy::getAllSorted();
                    $myRoleName = auth()->user()->getRoleNames()->first() ?? '';
                @endphp
                <ul class="space-y-2">
                    @foreach($hier as $rName => $rLevel)
                        <li class="flex items-center justify-between text-sm px-3 py-2 rounded
                                {{ $rName === $myRoleName ? 'bg-indigo-100 font-semibold' : 'bg-gray-50' }}">
                            <span class="capitalize text-gray-700">
                                @if($rName === $myRoleName) &#9654; @endif {{ $rName }}
                                @if($rName === $myRoleName)<span class="text-indigo-600 text-xs ml-1">(Anda)</span>@endif
                            </span>
                            <span class="text-xs rounded-full px-2 py-0.5 bg-gray-200 text-gray-600">Lv.{{ $rLevel }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-3 text-xs text-gray-500">
                    Sebagai Admin (Lv.{{ \App\Helpers\RoleHierarchy::getLevel($myRoleName) }}),
                    Anda dapat mengelola semua role di bawah Anda tetapi tidak dapat mengelola sesama Admin.
                </p>
            </div>

        @elseif($roleName === 'dosen')
            <div class="rounded-lg bg-white shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Jadwal Mengajar Hari Ini</h3>
                <p class="text-sm text-gray-500">Tidak ada jadwal hari ini.</p>
            </div>
            <div class="rounded-lg bg-white shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Pengumuman</h3>
                <p class="text-sm text-gray-500">Tidak ada pengumuman terbaru.</p>
            </div>

        @elseif($roleName === 'mahasiswa')
            <div class="rounded-lg bg-white shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Jadwal Kuliah</h3>
                <p class="text-sm text-gray-500">Tidak ada jadwal hari ini.</p>
            </div>
            <div class="rounded-lg bg-white shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Info Akademik</h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li class="flex justify-between"><span>Semester Aktif</span><span class="font-medium">Ganjil
                            2025/2026</span></li>
                    <li class="flex justify-between"><span>Batas KRS</span><span class="font-medium">30 Sep 2025</span></li>
                    <li class="flex justify-between"><span>Ujian Tengah Semester</span><span class="font-medium">20 Nov
                            2025</span></li>
                </ul>
            </div>

        @elseif($roleName === 'operator')
            <div class="rounded-lg bg-white shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Aksi Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('users.index') }}"
                        class="flex items-center p-3 rounded-md bg-indigo-50 hover:bg-indigo-100 transition">
                        <span class="text-indigo-600 font-medium text-sm">&#x1F464; Kelola Pengguna</span>
                    </a>
                </div>
            </div>
            <div class="rounded-lg bg-white shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-3">Hierarki Role Anda</h3>
                @php
                    $hier2 = \App\Helpers\RoleHierarchy::getAllSorted();
                    $myRoleName2 = auth()->user()->getRoleNames()->first() ?? '';
                    $myLv2 = \App\Helpers\RoleHierarchy::getLevel($myRoleName2);
                @endphp
                <ul class="space-y-2">
                    @foreach($hier2 as $rName => $rLevel)
                        <li
                            class="flex items-center justify-between text-sm px-3 py-2 rounded
                                {{ $rName === $myRoleName2 ? 'bg-indigo-100 font-semibold' : ($rLevel >= $myLv2 ? 'bg-red-50' : 'bg-gray-50') }}">
                            <span class="capitalize text-gray-700">
                                @if($rName === $myRoleName2) &#9654; @elseif($rLevel > $myLv2) &#128274; @endif
                                {{ $rName }}
                                @if($rName === $myRoleName2)<span class="text-indigo-600 text-xs ml-1">(Anda)</span>
                                @elseif($rLevel > $myLv2)<span class="text-red-500 text-xs ml-1">(tidak dapat dikelola)</span>
                                @endif
                            </span>
                            <span
                                class="text-xs rounded-full px-2 py-0.5 {{ $rLevel >= $myLv2 && $rName !== $myRoleName2 ? 'bg-red-100 text-red-600' : 'bg-gray-200 text-gray-600' }}">Lv.{{ $rLevel }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-3 text-xs text-gray-500">
                    Anda hanya dapat mengelola pengguna dengan role di bawah level Anda (Lv.{{ $myLv2 }}).
                </p>
            </div>
        @endif

    </div>
</div>