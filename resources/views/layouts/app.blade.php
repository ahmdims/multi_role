@php
    // Layout utama aplikasi menggunakan Metronic Demo3 (Components).
    // Semua halaman authenticated menggunakan layout ini.
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full" data-kt-theme="true" data-kt-theme-mode="light" dir="ltr">

<head>
    @include('layouts.partials.head')
    @livewireStyles
</head>

<body
    class="antialiased flex h-full text-base text-foreground bg-background [--header-height:58px] [--sidebar-width:58px] [--navbar-height:56px] lg:overflow-hidden bg-muted">
    <livewire:shared.theme-toggle />

    <!-- Page -->
    <div class="flex grow">
        <livewire:components.header />

        <!-- Wrapper -->
        <div class="flex flex-col lg:flex-row grow pt-(--header-height)">
            <livewire:components.sidebar />

            <!-- Main -->
            <livewire:components.navbar />

            <div
                class="flex grow rounded-b-xl bg-background border-x border-b border-input lg:mt-(--navbar-height) mx-5 lg:ms-(--sidebar-width) mb-5">
                <div class="flex flex-col grow kt-scrollable-y lg:[scrollbar-width:auto] pt-7 lg:[&_.kt-container-fluid]:pe-4"
                    id="scrollable_content">

                    {{-- Flash Messages --}}
                    @if(session('success'))
                        <div class="kt-container-fluid mb-4">
                            <div class="flex items-center gap-3 rounded-lg bg-green-50 border border-green-200 px-4 py-3">
                                <i class="ki-filled ki-check-circle text-green-600 text-lg shrink-0"></i>
                                <p class="text-sm text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="kt-container-fluid mb-4">
                            <div class="flex items-center gap-3 rounded-lg bg-red-50 border border-red-200 px-4 py-3">
                                <i class="ki-filled ki-cross-circle text-red-600 text-lg shrink-0"></i>
                                <p class="text-sm text-red-800">{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Content -->
                    <main class="grow" role="content">
                        {{ $slot }}
                    </main>
                    <!-- End of Content -->
                    <livewire:components.footer />
                </div>
            </div>
            <!-- End of Main -->
        </div>
        <!-- End of Wrapper -->
    </div>
    <!-- End of Page -->

    @include('layouts.partials.scripts')
    @livewireScripts
</body>

</html>