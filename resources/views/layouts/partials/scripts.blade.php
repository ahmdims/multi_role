@include('layouts.partials.global-drawers')

<!-- Scripts -->
<script src="{{ asset('assets/js/core.bundle.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/vendors/ktui/ktui.min.js') }}" data-navigate-once></script>
<!-- App Scripts -->
@vite(['resources/js/app.js'])
<!-- End of Scripts -->