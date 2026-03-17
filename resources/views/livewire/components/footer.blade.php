<!-- Footer -->
<footer class="py-3">
    <!-- Container -->
    <div class="kt-container-fluid">
        <div class="flex flex-col md:flex-row justify-center md:justify-between items-center gap-3 py-2">
            <div class="flex order-2 md:order-1 gap-2 font-normal text-sm">
                <span class="text-muted-foreground">
                    {{ date('Y') }}©
                </span>
                <a class="text-secondary-foreground hover:text-primary" href="{{ config('app.url') }}">
                    {{ config('app.name') }}
                </a>
            </div>
            <nav class="flex order-1 md:order-2 gap-4 font-normal text-sm text-secondary-foreground">
                <a class="hover:text-primary" href="{{ route('dashboard') }}">
                    Dashboard
                </a>
                <a class="hover:text-primary" href="{{ route('profile') }}">
                    Profil
                </a>
            </nav>
        </div>
    </div>
    <!-- End of Container -->
</footer>
<!-- End of Footer -->