<div class="min-h-[calc(100vh-5rem)] flex items-center justify-center py-12 px-6 sm:px-12 bg-surface">
    <div class="max-w-md w-full space-y-6 bg-surface-container-lowest p-8 sm:p-10 rounded-3xl border border-secondary-container/80 shadow-xl">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-full bg-secondary-container/70 flex items-center justify-center text-primary mx-auto">
                <span class="material-symbols-outlined text-2xl">lock_reset</span>
            </div>
            <h1 class="font-display-lg text-2xl sm:text-3xl font-serif text-on-surface font-bold tracking-tight">
                Atur Ulang Kata Sandi
            </h1>
            <p class="text-xs sm:text-sm text-on-surface-variant">
                Masukkan alamat email akun Temu Janji Anda untuk menerima tautan pengaturan ulang kata sandi (FR-04).
            </p>
        </div>

        @if($errorMessage)
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base text-red-600">error</span>
                <span>{{ $errorMessage }}</span>
            </div>
        @endif

        @if($statusMessage)
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs space-y-2">
                <div class="flex items-center gap-2 font-semibold">
                    <span class="material-symbols-outlined text-base text-emerald-700">check_circle</span>
                    <span>{{ $statusMessage }}</span>
                </div>
                @if($sandboxResetUrl)
                    <div class="pt-2 border-t border-emerald-200 space-y-1.5">
                        <span class="block text-[11px] text-emerald-800 font-medium">Mode Demo (Mail Log): Klik tautan berikut untuk langsung mengganti sandi:</span>
                        <a href="{{ $sandboxResetUrl }}" class="inline-flex items-center gap-1 font-bold text-primary underline break-all">
                            <span>Buka Halaman Reset Kata Sandi</span>
                            <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                @endif
            </div>
        @endif

        <form wire:submit="sendResetLink" class="space-y-4">
            <div class="space-y-1">
                <label for="email" class="text-xs font-semibold text-on-surface block">Alamat Email Terdaftar</label>
                <div class="relative">
                    <input wire:model.defer="email" id="email" type="email" placeholder="nama@email.com"
                           class="w-full bg-surface-container-low pl-10 pr-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                    <span class="material-symbols-outlined text-base text-on-surface-variant absolute left-3 top-3">mail</span>
                </div>
                @error('email') <span class="text-[11px] text-red-600 font-medium">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-primary text-on-primary font-semibold text-sm hover:bg-neutral-800 transition-colors shadow-sm">
                Kirim Tautan Atur Ulang
            </button>
        </form>

        <div class="pt-4 text-center border-t border-outline-variant/20 text-xs">
            <a href="{{ route('login') }}" class="font-bold text-primary hover:underline">Kembali ke Halaman Masuk</a>
        </div>
    </div>
</div>
