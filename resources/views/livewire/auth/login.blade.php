<div class="grid lg:grid-cols-2 grow">

    <div class="flex justify-center items-center p-8 lg:p-10 order-2 lg:order-1">
        <div class="kt-card max-w-[370px] w-full">
            <form wire:submit="login" class="kt-card-content flex flex-col gap-5 p-10">

                <div class="text-center mb-2.5">
                    <img class="hidden dark:block min-h-[44px] mx-auto mb-3.5" src="{{ asset('assets/media/app/mini-logo-primary.svg') }}" />
                    <h3 class="text-lg font-medium text-mono leading-none mb-2.5">
                        Sign in
                    </h3>
                    <div class="flex items-center justify-center font-medium">
                        <span class="text-sm text-secondary-foreground me-1.5">
                            Need an account?
                        </span>
                        <a class="text-sm link" href="#">
                            Sign up
                        </a>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <a class="kt-btn kt-btn-outline justify-center" href="#">
                        <img alt="" class="size-3.5 shrink-0"
                            src="/metronic/tailwind/dist/assets/media/brand-logos/google.svg" />
                        Use Google
                    </a>
                    <a class="kt-btn kt-btn-outline justify-center" href="#">
                        <img alt="" class="size-3.5 shrink-0 dark:hidden"
                            src="/metronic/tailwind/dist/assets/media/brand-logos/apple-black.svg" />
                        <img alt="" class="size-3.5 shrink-0 light:hidden"
                            src="/metronic/tailwind/dist/assets/media/brand-logos/apple-white.svg" />
                        Use Apple
                    </a>
                </div>
                <div class="flex items-center gap-2">
                    <span class="border-t border-border w-full">
                    </span>
                    <span class="text-xs text-muted-foreground font-medium uppercase">
                        Or
                    </span>
                    <span class="border-t border-border w-full">
                    </span>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="kt-form-label font-normal text-mono">Email</label>
                    <input wire:model="email" type="email" autocomplete="email"
                        class="kt-input @error('email') border-red-400 @enderror" placeholder="email@contoh.com" />
                    @error('email')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1">
                    <div class="flex items-center justify-between gap-1">
                        <label class="kt-form-label font-normal text-mono">
                            Password
                        </label>
                        <a class="text-sm kt-link shrink-0" href="#">
                            Forgot Password?
                        </a>
                    </div>
                    <div class="kt-input @error('password') border-red-400 @enderror" data-kt-toggle-password="true">
                        <input wire:model="password" name="user_password" placeholder="Enter Password" type="password"
                            autocomplete="current-password" />
                        <button class="kt-btn kt-btn-sm kt-btn-ghost kt-btn-icon bg-transparent! -me-1.5"
                            data-kt-toggle-password-trigger="true" type="button">
                            <span class="kt-toggle-password-active:hidden">
                                <i class="ki-filled ki-eye text-muted-foreground"></i>
                            </span>
                            <span class="hidden kt-toggle-password-active:block">
                                <i class="ki-filled ki-eye-slash text-muted-foreground"></i>
                            </span>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <label class="kt-label">
                    <input wire:model="remember" class="kt-checkbox kt-checkbox-sm" type="checkbox" value="1" />
                    <span class="kt-checkbox-label">Remember me</span>
                </label>

                <button type="submit" class="kt-btn kt-btn-primary flex justify-center grow">
                    <span wire:loading.remove wire:target="login">Sign in</span>
                    <span wire:loading wire:target="login">Processing...</span>
                </button>

                <!-- <div class="pt-4 border-t border-border">
                    <p class="text-xs text-center text-muted-foreground mb-3">Demo Akun (password:
                        <strong>password</strong>)
                    </p>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div class="bg-muted rounded-lg p-2.5">
                            <span class="font-semibold text-foreground">Admin</span><br>
                            <span class="text-muted-foreground">admin@example.com</span>
                        </div>
                        <div class="bg-muted rounded-lg p-2.5">
                            <span class="font-semibold text-foreground">Dosen</span><br>
                            <span class="text-muted-foreground">dosen@example.com</span>
                        </div>
                        <div class="bg-muted rounded-lg p-2.5">
                            <span class="font-semibold text-foreground">Mahasiswa</span><br>
                            <span class="text-muted-foreground">mahasiswa@example.com</span>
                        </div>
                        <div class="bg-muted rounded-lg p-2.5">
                            <span class="font-semibold text-foreground">Operator</span><br>
                            <span class="text-muted-foreground">operator@example.com</span>
                        </div>
                    </div>
                </div> -->

            </form>
        </div>
    </div>

    <div
        class="lg:rounded-xl lg:border lg:border-border lg:m-5 order-1 lg:order-2 bg-top xl:bg-cover bg-no-repeat branded-bg">
        <div class="flex flex-col p-8 lg:p-16 gap-4">
            <div class="flex flex-col gap-3">
                <h3 class="text-2xl font-semibold text-mono">
                    Portal Akses Aman
                </h3>
                <div class="text-base font-medium text-secondary-foreground">
                    Gerbang autentikasi yang andal untuk memastikan
                    <br />
                    akses pengguna yang
                    <span class="text-mono font-semibold">aman dan efisien</span>
                    <br />
                    ke antarmuka dashboard.
                </div>
            </div>
        </div>
    </div>

</div>