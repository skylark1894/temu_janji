<div class="min-h-[calc(100vh-5rem)] flex items-center justify-center py-12 px-6 sm:px-12 bg-surface">
    <!-- Ambient Blur Glows -->
    <div class="fixed top-20 left-1/4 w-96 h-96 bg-primary-container/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed bottom-20 right-1/4 w-96 h-96 bg-secondary-container/20 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="max-w-md w-full space-y-8 bg-surface-container-lowest p-8 sm:p-10 rounded-3xl border border-secondary-container/80 shadow-xl relative">
        
        <!-- Header & Logo -->
        <div class="text-center space-y-3">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 group">
                <img alt="Temu Janji Logo" class="h-10 w-auto object-contain transition-transform group-hover:scale-105" 
                     src="{{ asset('images/logo.png') }}" 
                     onerror="this.src='https://lh3.googleusercontent.com/aida-public/AB6AXuBIRXiDwkl_QP2sH8frQ9bEIT3aaHZL_c4TVvk0OjdNxKmYChgPmtfuSd_ZAKNYqZDzcNoxVpgvnBnMW0R40q8puDkJmmxtUVPyyR6hn4NAOCgZuzrEGr3JsH6YQf178um6wgLSBpI_EV3PQ3VchpQEtH1NcyKeZPRYQFMlsyq3K6hZbuM2XBhIZKk2PwD9ALqN35BeqkwQzstINQr9yCN17XL1oVUI8edfLwB7V3sDzxTfXGL8eaI44A'">
                <span class="font-headline-sm text-2xl font-serif text-primary">Temu Janji</span>
            </a>
            <h1 class="font-display-lg text-2xl sm:text-3xl font-serif text-on-surface font-bold tracking-tight">
                Selamat Datang Kembali
            </h1>
            <p class="font-body-md text-xs sm:text-sm text-on-surface-variant">
                Masuk untuk mengelola rencana pernikahan impian Anda atau mengakses portal manajemen mitra.
            </p>
        </div>

        <!-- Error Message Alert -->
        @if($errorMessage)
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs flex items-center gap-2.5">
                <span class="material-symbols-outlined text-base text-red-600">error</span>
                <span>{{ $errorMessage }}</span>
            </div>
        @endif

        <!-- Quick 1-Click Demo Login Box -->
        <div class="p-4 rounded-2xl bg-surface-container-low border border-secondary-container/80 space-y-2.5">
            <span class="font-label-sm text-[11px] uppercase tracking-wider text-secondary font-bold block flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm text-primary">bolt</span>
                <span>Akses Cepat Mode Uji Coba:</span>
            </span>
            <div class="grid grid-cols-3 gap-2">
                <button wire:click="quickLogin('vendor')"
                        onclick="const e=document.getElementById('email'),p=document.getElementById('password');if(e&&p){e.value='vendor.harmoni@temujanji.com';p.value='password';e.dispatchEvent(new Event('input'));p.dispatchEvent(new Event('input'));}"
                        type="button" 
                        class="p-2 rounded-xl bg-surface-container-lowest border border-outline-variant/30 hover:border-primary text-xs font-semibold text-on-surface hover:text-primary transition-colors flex flex-col items-center gap-1 shadow-2xs">
                    <span class="material-symbols-outlined text-base text-primary">storefront</span>
                    <span>Mitra Vendor</span>
                </button>
                <button wire:click="quickLogin('customer')"
                        onclick="const e=document.getElementById('email'),p=document.getElementById('password');if(e&&p){e.value='customer@temujanji.com';p.value='password';e.dispatchEvent(new Event('input'));p.dispatchEvent(new Event('input'));}"
                        type="button" 
                        class="p-2 rounded-xl bg-surface-container-lowest border border-outline-variant/30 hover:border-primary text-xs font-semibold text-on-surface hover:text-primary transition-colors flex flex-col items-center gap-1 shadow-2xs">
                    <span class="material-symbols-outlined text-base text-primary">favorite</span>
                    <span>Pengantin</span>
                </button>
                <button wire:click="quickLogin('admin')"
                        onclick="const e=document.getElementById('email'),p=document.getElementById('password');if(e&&p){e.value='admin@temujanji.com';p.value='password';e.dispatchEvent(new Event('input'));p.dispatchEvent(new Event('input'));}"
                        type="button" 
                        class="p-2 rounded-xl bg-surface-container-lowest border border-outline-variant/30 hover:border-primary text-xs font-semibold text-on-surface hover:text-primary transition-colors flex flex-col items-center gap-1 shadow-2xs">
                    <span class="material-symbols-outlined text-base text-primary">shield_person</span>
                    <span>Admin</span>
                </button>
            </div>
        </div>

        <!-- Form Login -->
        <form wire:submit="authenticate" class="space-y-4 pt-1">
            <!-- Email -->
            <div class="space-y-1">
                <label for="email" class="font-label-sm text-xs font-semibold text-on-surface block">Alamat Email</label>
                <div class="relative">
                    <input wire:model.defer="email" id="email" type="email" autocomplete="email" placeholder="nama@email.com"
                           class="w-full bg-surface-container-low pl-10 pr-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary focus:bg-surface-container-lowest transition-all">
                    <span class="material-symbols-outlined text-base text-on-surface-variant absolute left-3 top-3">mail</span>
                </div>
                @error('email') <span class="text-[11px] text-red-600 font-medium">{{ $message }}</span> @enderror
            </div>

            <!-- Password -->
            <div class="space-y-1">
                <div class="flex items-center justify-between">
                    <label for="password" class="font-label-sm text-xs font-semibold text-on-surface block">Kata Sandi</label>
                    <a href="{{ route('password.request') }}" class="text-xs text-primary font-semibold hover:underline">Lupa sandi?</a>
                </div>
                <div class="relative">
                    <input wire:model.defer="password" id="password" type="password" autocomplete="current-password" placeholder="••••••••"
                           class="w-full bg-surface-container-low pl-10 pr-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary focus:bg-surface-container-lowest transition-all">
                    <span class="material-symbols-outlined text-base text-on-surface-variant absolute left-3 top-3">lock</span>
                </div>
                @error('password') <span class="text-[11px] text-red-600 font-medium">{{ $message }}</span> @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input wire:model="remember" type="checkbox" class="w-4 h-4 rounded text-primary focus:ring-primary border-outline-variant/50">
                    <span class="text-xs text-on-surface-variant">Ingat saya di perangkat ini</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                    class="w-full py-3.5 rounded-xl bg-primary text-on-primary font-semibold text-sm hover:bg-neutral-800 transition-all shadow-md flex items-center justify-center gap-2 group">
                <span wire:loading.remove>Masuk ke Akun</span>
                <span wire:loading class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-base animate-spin">progress_activity</span>
                    <span>Memproses...</span>
                </span>
                <span class="material-symbols-outlined text-base group-hover:translate-x-1 transition-transform" wire:loading.remove>arrow_forward</span>
            </button>
        </form>

        <!-- Register Link -->
        <div class="pt-4 text-center border-t border-outline-variant/20 text-xs text-on-surface-variant">
            <span>Belum memiliki akun Temu Janji?</span>
            <a href="{{ route('register') }}" class="font-bold text-primary hover:underline ml-1">Daftar Sekarang</a>
        </div>
    </div>
</div>

