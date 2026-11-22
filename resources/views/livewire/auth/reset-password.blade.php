<div class="min-h-[calc(100vh-5rem)] flex items-center justify-center py-12 px-6 sm:px-12 bg-surface">
    <div class="max-w-md w-full space-y-6 bg-surface-container-lowest p-8 sm:p-10 rounded-3xl border border-secondary-container/80 shadow-xl">
        <div class="text-center space-y-2">
            <h1 class="font-display-lg text-2xl sm:text-3xl font-serif text-on-surface font-bold tracking-tight">
                Buat Kata Sandi Baru
            </h1>
            <p class="text-xs sm:text-sm text-on-surface-variant">
                Masukkan kata sandi baru yang aman untuk akun Anda.
            </p>
        </div>

        @if($errorMessage)
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base text-red-600">error</span>
                <span>{{ $errorMessage }}</span>
            </div>
        @endif

        <form wire:submit="resetPassword" class="space-y-4">
            <div class="space-y-1">
                <label class="text-xs font-semibold text-on-surface block">Alamat Email</label>
                <input wire:model.defer="email" type="email" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                @error('email') <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="text-xs font-semibold text-on-surface block">Kata Sandi Baru</label>
                <input wire:model.defer="password" type="password" placeholder="Min. 6 karakter" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                @error('password') <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="text-xs font-semibold text-on-surface block">Konfirmasi Kata Sandi Baru</label>
                <input wire:model.defer="password_confirmation" type="password" placeholder="Ulangi kata sandi" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-primary text-on-primary font-semibold text-sm hover:bg-neutral-800 transition-colors shadow-sm">
                Simpan Kata Sandi Baru
            </button>
        </form>
    </div>
</div>
