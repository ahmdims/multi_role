<!DOCTYPE html>
<html lang="id" class="h-full light" data-kt-theme="true" data-kt-theme-mode="light" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - {{ $title ?? 'Login' }}</title>
    <link href="{{ asset('assets/media/app/favicon.ico') }}" rel="shortcut icon" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="{{ asset('assets/vendors/keenicons/styles.bundle.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet" />
    @vite(['resources/css/app.css'])
    @livewireStyles

    <style>
        .branded-bg {
            background-image: url('{{ asset('assets/media/images/2600x1600/bg-3.png') }}');
        }

        .dark .branded-bg {
            background-image: url('{{ asset('assets/media/images/2600x1600/bg-3.png') }}');
        }
    </style>
</head>

<body class="antialiased flex h-full text-base text-foreground bg-background">
    {{ $slot }}
    <script src="{{ asset('assets/js/core.bundle.js') }}"></script>
    <script src="{{ asset('assets/vendors/ktui/ktui.min.js') }}"></script>
    @vite(['resources/js/app.js'])
    @livewireScripts
</body>

</html>