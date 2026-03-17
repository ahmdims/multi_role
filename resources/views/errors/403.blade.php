<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center">
    <div class="text-center">
        <p class="text-6xl font-bold text-indigo-600">403</p>
        <h1 class="mt-4 text-3xl font-bold tracking-tight text-gray-900">Akses Ditolak</h1>
        <p class="mt-4 text-base text-gray-600">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
        <div class="mt-6 flex items-center justify-center gap-4">
            <a href="{{ route('dashboard') }}"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</body>

</html>