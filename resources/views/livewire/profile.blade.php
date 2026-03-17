<div class="kt-container-fluid pb-7.5 max-w-2xl">
    <div class="mb-7">
        <h1 class="text-xl font-semibold text-mono">Profil Saya</h1>
        <p class="text-sm text-muted-foreground mt-1">Kelola informasi profil dan keamanan akun Anda</p>
    </div>

    {{-- Profile Info --}}
    <div class="kt-card mb-6">
        <div class="kt-card-header">
            <h2 class="kt-card-title">Informasi Profil</h2>
        </div>
        <div class="kt-card-content py-5">
            @if(session()->has('profile_updated'))
                <div
                    class="flex items-center gap-2 bg-green-50 border border-green-200 rounded-lg px-4 py-3 mb-4 text-sm text-green-700">
                    <i class="ki-filled ki-check-circle"></i> Profil berhasil diperbarui.
                </div>
            @endif
            <form wire:submit="updateProfile" class="space-y-4">
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-foreground">Nama Lengkap</label>
                    <input wire:model="name" type="text" class="kt-input" />
                    @error('name') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-foreground">Email</label>
                    <input wire:model="email" type="email" class="kt-input" />
                    @error('email') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-foreground">Role Aktif</label>
                    <span class="kt-badge kt-badge-primary kt-badge-outline w-fit capitalize">
                        {{ auth()->user()->activeRoleName() ?? '-' }}
                    </span>
                </div>
                <div class="pt-3 border-t border-border">
                    <button type="submit" class="kt-btn kt-btn-primary">
                        <span wire:loading.remove>Simpan Perubahan</span>
                        <span wire:loading>Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Change Password --}}
    <div class="kt-card">
        <div class="kt-card-header">
            <h2 class="kt-card-title">Ubah Password</h2>
        </div>
        <div class="kt-card-content py-5">
            @if(session()->has('password_updated'))
                <div
                    class="flex items-center gap-2 bg-green-50 border border-green-200 rounded-lg px-4 py-3 mb-4 text-sm text-green-700">
                    <i class="ki-filled ki-check-circle"></i> Password berhasil diubah.
                </div>
            @endif
            <form wire:submit="updatePassword" class="space-y-4">
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-foreground">Password Saat Ini</label>
                    <input wire:model="currentPassword" type="password" class="kt-input" />
                    @error('currentPassword') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-foreground">Password Baru</label>
                    <input wire:model="newPassword" type="password" class="kt-input" />
                    @error('newPassword') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-foreground">Konfirmasi Password Baru</label>
                    <input wire:model="newPasswordConfirmation" type="password" class="kt-input" />
                </div>
                <div class="pt-3 border-t border-border">
                    <button type="submit" class="kt-btn kt-btn-danger">
                        <span wire:loading.remove>Ubah Password</span>
                        <span wire:loading>Memproses...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>