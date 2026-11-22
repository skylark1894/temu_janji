<div class="min-h-[calc(100vh-5rem)] flex items-center justify-center py-12 px-6 sm:px-12 bg-surface">
    <!-- Ambient Blur Glows -->
    <div class="fixed top-20 left-1/4 w-96 h-96 bg-primary-container/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed bottom-20 right-1/4 w-96 h-96 bg-secondary-container/20 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="max-w-lg w-full space-y-6 bg-surface-container-lowest p-8 sm:p-10 rounded-3xl border border-secondary-container/80 shadow-xl relative">
        
        <!-- Header & Logo -->
        <div class="text-center space-y-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 group">
                <img alt="Temu Janji Logo" class="h-10 w-auto object-contain transition-transform group-hover:scale-105" 
                     src="{{ asset('images/logo.png') }}" 
                     onerror="this.src='https://lh3.googleusercontent.com/aida-public/AB6AXuBIRXiDwkl_QP2sH8frQ9bEIT3aaHZL_c4TVvk0OjdNxKmYChgPmtfuSd_ZAKNYqZDzcNoxVpgvnBnMW0R40q8puDkJmmxtUVPyyR6hn4NAOCgZuzrEGr3JsH6YQf178um6wgLSBpI_EV3PQ3VchpQEtH1NcyKeZPRYQFMlsyq3K6hZbuM2XBhIZKk2PwD9ALqN35BeqkwQzstINQr9yCN17XL1oVUI8edfLwB7V3sDzxTfXGL8eaI44A'">
                <span class="font-headline-sm text-2xl font-serif text-primary">Temu Janji</span>
            </a>
            <h1 class="font-display-lg text-2xl sm:text-3xl font-serif text-on-surface font-bold tracking-tight">
                Buat Akun Baru
            </h1>
            <p class="font-body-md text-xs sm:text-sm text-on-surface-variant">
                Mulai perencanaan pernikahan bebas cemas atau daftarkan atelier/studio Anda.
            </p>
        </div>

        <!-- Role Selector Pill -->
        <div class="p-1.5 rounded-2xl bg-surface-container-low border border-secondary-container flex items-center gap-1">
            <button wire:click="$set('role', 'customer')" type="button" 
                    class="flex-1 py-2.5 rounded-xl text-xs font-semibold transition-all flex items-center justify-center gap-1.5 {{ $role === 'customer' ? 'bg-surface-container-lowest text-primary shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base text-primary">favorite</span>
                <span>Calon Pengantin</span>
            </button>
            <button wire:click="$set('role', 'vendor')" type="button" 
                    class="flex-1 py-2.5 rounded-xl text-xs font-semibold transition-all flex items-center justify-center gap-1.5 {{ $role === 'vendor' ? 'bg-surface-container-lowest text-primary shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base text-primary">storefront</span>
                <span>Mitra / Vendor</span>
            </button>
        </div>

        <!-- Form Registration -->
        <form wire:submit="register" class="space-y-4 pt-1">
            
            <!-- Nama Lengkap / Penanggung Jawab -->
            <div class="space-y-1">
                <label for="name" class="font-label-sm text-xs font-semibold text-on-surface block">
                    {{ $role === 'vendor' ? 'Nama Pemilik / Penanggung Jawab' : 'Nama Lengkap Pasangan' }}
                </label>
                <div class="relative">
                    <input wire:model.defer="name" id="name" type="text" placeholder="{{ $role === 'vendor' ? 'Contoh: Jessica Hartono' : 'Contoh: Raditya & Anindya' }}"
                           class="w-full bg-surface-container-low pl-10 pr-4 py-2 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary focus:bg-surface-container-lowest transition-all">
                    <span class="material-symbols-outlined text-base text-on-surface-variant absolute left-3 top-2.5">person</span>
                </div>
                @error('name') <span class="text-[11px] text-red-600 font-medium">{{ $message }}</span> @enderror
            </div>

            <!-- If Vendor: Vendor Name, Category, City, Description & Verification Document (FR-05) -->
            @if($role === 'vendor')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 rounded-2xl bg-secondary-container/20 border border-secondary-container/60">
                    <div class="space-y-1 sm:col-span-2">
                        <label for="vendorName" class="font-label-sm text-xs font-semibold text-on-surface block">Nama Brand / Studio Vendor</label>
                        <input wire:model.defer="vendorName" id="vendorName" type="text" placeholder="Contoh: The Royal Atelier Photography"
                               class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                        @error('vendorName') <span class="text-[11px] text-red-600 font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label for="categoryId" class="font-label-sm text-xs font-semibold text-on-surface block">Kategori Layanan</label>
                        <select wire:model.defer="categoryId" id="categoryId" class="w-full bg-surface-container-lowest px-3 py-2 rounded-xl border border-outline-variant/40 text-xs text-on-surface outline-none focus:border-primary">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label for="city" class="font-label-sm text-xs font-semibold text-on-surface block">Kota Domisili</label>
                        <input wire:model.defer="city" id="city" type="text" placeholder="Contoh: Jakarta Selatan"
                               class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-xl border border-outline-variant/40 text-xs text-on-surface outline-none focus:border-primary">
                    </div>

                    <div class="space-y-1 sm:col-span-2">
                        <label for="description" class="font-label-sm text-xs font-semibold text-on-surface block">Deskripsi Singkat Usaha</label>
                        <textarea wire:model.defer="description" id="description" rows="2" placeholder="Ceritakan keunggulan dan spesialisasi layanan pernikahan Anda..."
                                  class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-xl border border-outline-variant/40 text-xs text-on-surface outline-none focus:border-primary resize-none"></textarea>
                        @error('description') <span class="text-[11px] text-red-600 font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1 sm:col-span-2">
                        <label for="documentNotes" class="font-label-sm text-xs font-semibold text-on-surface block">Dokumen Pendukung / NIB / Tautan Portofolio *</label>
                        <input wire:model.defer="documentNotes" id="documentNotes" type="text" placeholder="Contoh: NIB 2026008192 • instagram.com/atelier_nikah"
                               class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-xl border border-outline-variant/40 text-xs text-on-surface outline-none focus:border-primary">
                        <p class="text-[10px] text-on-surface-variant">Pendaftaran vendor berstatus <strong>Pending</strong> hingga diverifikasi oleh Admin.</p>
                        @error('documentNotes') <span class="text-[11px] text-red-600 font-medium">{{ $message }}</span> @enderror
                    </div>
                </div>
            @endif

            <!-- Email & WhatsApp Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label for="email" class="font-label-sm text-xs font-semibold text-on-surface block">Email Aktif</label>
                    <div class="relative">
                        <input wire:model.defer="email" id="email" type="email" placeholder="nama@email.com"
                               class="w-full bg-surface-container-low pl-9 pr-3 py-2 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary focus:bg-surface-container-lowest transition-all">
                        <span class="material-symbols-outlined text-base text-on-surface-variant absolute left-2.5 top-2.5">mail</span>
                    </div>
                    @error('email') <span class="text-[11px] text-red-600 font-medium">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1">
                    <label for="phone" class="font-label-sm text-xs font-semibold text-on-surface block">No. WhatsApp</label>
                    <div class="relative">
                        <input wire:model.defer="phone" id="phone" type="text" placeholder="081234567890"
                               class="w-full bg-surface-container-low pl-9 pr-3 py-2 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary focus:bg-surface-container-lowest transition-all">
                        <span class="material-symbols-outlined text-base text-on-surface-variant absolute left-2.5 top-2.5">call</span>
                    </div>
                    @error('phone') <span class="text-[11px] text-red-600 font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Password & Confirmation -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label for="password" class="font-label-sm text-xs font-semibold text-on-surface block">Kata Sandi</label>
                    <div class="relative">
                        <input wire:model.defer="password" id="password" type="password" placeholder="Min. 6 karakter"
                               class="w-full bg-surface-container-low pl-9 pr-3 py-2 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary focus:bg-surface-container-lowest transition-all">
                        <span class="material-symbols-outlined text-base text-on-surface-variant absolute left-2.5 top-2.5">lock</span>
                    </div>
                    @error('password') <span class="text-[11px] text-red-600 font-medium">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1">
                    <label for="password_confirmation" class="font-label-sm text-xs font-semibold text-on-surface block">Konfirmasi Sandi</label>
                    <div class="relative">
                        <input wire:model.defer="password_confirmation" id="password_confirmation" type="password" placeholder="Ulangi sandi"
                               class="w-full bg-surface-container-low pl-9 pr-3 py-2 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary focus:bg-surface-container-lowest transition-all">
                        <span class="material-symbols-outlined text-base text-on-surface-variant absolute left-2.5 top-2.5">lock_reset</span>
                    </div>
                </div>
            </div>

            <!-- Terms & Conditions Checkbox -->
            <div class="pt-1">
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input wire:model="terms" type="checkbox" class="w-4 h-4 mt-0.5 rounded text-primary focus:ring-primary border-outline-variant/50">
                    <span class="text-xs text-on-surface-variant leading-relaxed">
                        Saya menyetujui <a href="#" class="text-primary font-bold hover:underline">Syarat &amp; Ketentuan</a> serta <a href="#" class="text-primary font-bold hover:underline">Kebijakan Privasi &amp; Escrow</a> Temu Janji.
                    </span>
                </label>
                @error('terms') <span class="text-[11px] text-red-600 font-medium block mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                    class="w-full py-3.5 rounded-xl bg-primary text-on-primary font-semibold text-sm hover:bg-neutral-800 transition-all shadow-md flex items-center justify-center gap-2 group">
                <span wire:loading.remove>{{ $role === 'vendor' ? 'Daftar Sebagai Mitra Vendor' : 'Daftar Akun Pengantin' }}</span>
                <span wire:loading class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-base animate-spin">progress_activity</span>
                    <span>Mendaftarkan...</span>
                </span>
                <span class="material-symbols-outlined text-base group-hover:translate-x-1 transition-transform" wire:loading.remove>arrow_forward</span>
            </button>
        </form>

        <!-- Login Link -->
        <div class="pt-4 text-center border-t border-outline-variant/20 text-xs text-on-surface-variant">
            <span>Sudah memiliki akun?</span>
            <a href="{{ route('login') }}" class="font-bold text-primary hover:underline ml-1">Masuk ke Akun</a>
        </div>
    </div>
</div>

