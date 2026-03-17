<div class="flex min-h-full flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-bold tracking-tight text-gray-900">
            {{ config('app.name') }}
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">Silakan masuk ke akun Anda</p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
            <form wire:submit="login" class="space-y-6">

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <div class="mt-1">
                        <input wire:model="email" type="email" autocomplete="email" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm
                                      @error('email') border-red-300 @enderror
                                      px-3 py-2 border">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <div class="mt-1">
                        <input wire:model="password" type="password" autocomplete="current-password" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm
                                      @error('password') border-red-300 @enderror
                                      px-3 py-2 border">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Remember me --}}
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input wire:model="remember" id="remember" type="checkbox"
                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <label for="remember" class="ml-2 block text-sm text-gray-900">Ingat saya</label>
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="flex w-full justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <span wire:loading.remove>Masuk</span>
                        <span wire:loading>Memproses...</span>
                    </button>
                </div>
            </form>

            <div class="mt-6 border-t border-gray-200 pt-4">
                <p class="text-xs text-center text-gray-500">Demo Akun:</p>
                <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-gray-600">
                    <div class="bg-gray-50 p-2 rounded">
                        <strong>Admin:</strong><br>admin@example.com
                    </div>
                    <div class="bg-gray-50 p-2 rounded">
                        <strong>Dosen:</strong><br>dosen@example.com
                    </div>
                    <div class="bg-gray-50 p-2 rounded">
                        <strong>Mahasiswa:</strong><br>mahasiswa@example.com
                    </div>
                    <div class="bg-gray-50 p-2 rounded">
                        <strong>Operator:</strong><br>operator@example.com
                    </div>
                </div>
                <p class="mt-2 text-xs text-center text-gray-400">Password semua akun: <strong>password</strong></p>
            </div>
        </div>
    </div>
</div>