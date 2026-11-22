<div class="max-w-5xl mx-auto px-6 lg:px-12 py-10 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-outline-variant/30 pb-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary block mb-1">Identitas Etalase (FR-07)</span>
            <h1 class="font-display-lg text-2xl sm:text-3xl font-serif font-bold text-on-surface">Profil Usaha &amp; Rekening Vendor</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Perubahan informasi usaha akan tampil langsung pada halaman etalase vendor publik Anda.</p>
        </div>
        @if($vendor)
            <a href="{{ route('vendor.detail', $vendor->slug) }}" class="px-4 py-2 rounded-xl border border-primary/40 text-xs font-semibold text-primary hover:bg-surface-container flex items-center gap-1.5 shrink-0">
                <span class="material-symbols-outlined text-sm">visibility</span>
                <span>Lihat Halaman Publik</span>
            </a>
        @endif
    </div>

    @if($successMessage)
        <div class="p-4 rounded-xl bg-emerald-600/10 border border-emerald-600/30 text-emerald-900 text-xs sm:text-sm flex items-center justify-between">
            <div class="flex items-center gap-2.5 font-medium">
                <span class="material-symbols-outlined text-emerald-700">check_circle</span>
                <span>{{ $successMessage }}</span>
            </div>
            <button wire:click="$set('successMessage', null)"><span class="material-symbols-outlined text-base">close</span></button>
        </div>
    @endif

    <form wire:submit="saveProfile" class="bg-surface-container-lowest p-6 sm:p-8 rounded-3xl border border-outline-variant/30 shadow-sm space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs">
            <div class="space-y-1">
                <label class="font-semibold text-on-surface block">Nama Brand / Usaha Vendor *</label>
                <input wire:model.defer="name" type="text" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                @error('name') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-on-surface block">Kategori Utama</label>
                <select wire:model.defer="categoryId" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-on-surface block">Kota Operasional *</label>
                <input wire:model.defer="city" type="text" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                @error('city') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-on-surface block">Kapasitas Layanan</label>
                <input wire:model.defer="capacity" type="text" placeholder="Contoh: 100 - 500 Tamu" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
            </div>

            <div class="space-y-1 md:col-span-2">
                <label class="font-semibold text-on-surface block">Alamat Studio / Kantor</label>
                <input wire:model.defer="address" type="text" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
            </div>

            <div class="space-y-1 md:col-span-2">
                <label class="font-semibold text-on-surface block">Deskripsi &amp; Nilai Keunggulan *</label>
                <textarea wire:model.defer="description" rows="4" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary"></textarea>
                @error('description') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1 md:col-span-2">
                <label class="font-semibold text-on-surface block">URL Foto Cover Usaha *</label>
                <input wire:model.defer="imageUrl" type="url" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                @error('imageUrl') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1 md:col-span-2">
                <label class="font-semibold text-on-surface block">Dokumen Verifikasi / NIB / Portofolio</label>
                <input wire:model.defer="documentNotes" type="text" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
            </div>
        </div>

        <div class="pt-4 border-t border-outline-variant/30 space-y-4 text-xs">
            <h3 class="font-serif font-bold text-base text-on-surface">Rekening Pencairan Dana (Payout Admin)</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="space-y-1">
                    <label class="font-semibold block">Nama Bank</label>
                    <input wire:model.defer="bankName" type="text" placeholder="BCA / Mandiri" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="font-semibold block">Nomor Rekening</label>
                    <input wire:model.defer="bankAccountNumber" type="text" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="font-semibold block">Atas Nama Pemilik Rekening</label>
                    <input wire:model.defer="bankAccountHolder" type="text" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm">
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-6 py-3 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 shadow-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-base">save</span>
                <span>Simpan Profil Usaha</span>
            </button>
        </div>
    </form>
</div>
