<div class="max-w-4xl mx-auto px-6 lg:px-12 py-10 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-secondary-container/60 pb-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-secondary block mb-1">Akun Pengguna (FR-02)</span>
            <h1 class="font-headline-lg text-2xl sm:text-3xl font-serif text-primary font-bold">Pengaturan Profil &amp; Keamanan</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Kelola informasi pribadi akun {{ Auth::user()->role_label }} Anda.</p>
        </div>
        @if(Auth::user()->isVendor())
            <a href="{{ route('mitra.profil') }}" class="px-4 py-2 rounded-xl bg-secondary-container text-on-secondary-container text-xs font-semibold hover:opacity-90 flex items-center gap-1.5 shrink-0">
                <span class="material-symbols-outlined text-sm">storefront</span>
                <span>Edit Profil Usaha Vendor</span>
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Profile Details Form -->
        <form wire:submit="updateProfile" class="bg-surface-container-lowest p-6 sm:p-8 rounded-2xl border border-secondary-container/80 shadow-sm space-y-4">
            <h2 class="font-headline-sm text-lg font-serif font-bold text-primary border-b border-secondary-container/50 pb-3">Informasi Dasar</h2>

            @if($profileMessage)
                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">check_circle</span>
                    <span>{{ $profileMessage }}</span>
                </div>
            @endif

            <div class="space-y-1">
                <label class="text-xs font-semibold text-on-surface block">Nama Lengkap</label>
                <input wire:model.defer="name" type="text" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                @error('name') <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="text-xs font-semibold text-on-surface block">Alamat Email</label>
                <input wire:model.defer="email" type="email" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                @error('email') <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="text-xs font-semibold text-on-surface block">Nomor WhatsApp / Telepon</label>
                <input wire:model.defer="phone" type="text" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                @error('phone') <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 transition-colors">
                Simpan Profil
            </button>
        </form>

        <!-- Change Password Form -->
        <form wire:submit="updatePassword" class="bg-surface-container-lowest p-6 sm:p-8 rounded-2xl border border-secondary-container/80 shadow-sm space-y-4">
            <h2 class="font-headline-sm text-lg font-serif font-bold text-primary border-b border-secondary-container/50 pb-3">Ganti Kata Sandi</h2>

            @if($passwordMessage)
                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">check_circle</span>
                    <span>{{ $passwordMessage }}</span>
                </div>
            @endif

            <div class="space-y-1">
                <label class="text-xs font-semibold text-on-surface block">Kata Sandi Saat Ini</label>
                <input wire:model.defer="currentPassword" type="password" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                @error('currentPassword') <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="text-xs font-semibold text-on-surface block">Kata Sandi Baru</label>
                <input wire:model.defer="newPassword" type="password" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                @error('newPassword') <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="text-xs font-semibold text-on-surface block">Konfirmasi Kata Sandi Baru</label>
                <input wire:model.defer="newPassword_confirmation" type="password" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl border border-primary text-primary text-xs font-semibold hover:bg-surface-container transition-colors">
                Perbarui Kata Sandi
            </button>
        </form>
    </div>
</div>
