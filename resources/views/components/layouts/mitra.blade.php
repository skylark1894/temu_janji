<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portal Mitra & Vendor - Temu Janji' }}</title>

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <!-- Tailwind CSS with Stitch Mitra Theme Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#725b38",
                        "on-primary": "#ffffff",
                        "primary-container": "#c5a880",
                        "on-primary-container": "#513d1d",
                        "primary-fixed": "#fedeb2",
                        "primary-fixed-dim": "#e0c298",

                        "secondary": "#665e4b",
                        "on-secondary": "#ffffff",
                        "secondary-container": "#ebdec6",
                        "on-secondary-container": "#6a624f",
                        "secondary-fixed": "#ede1c9",
                        "secondary-fixed-dim": "#d1c5ae",

                        "tertiary": "#635e53",
                        "on-tertiary": "#ffffff",
                        "tertiary-container": "#b2ac9f",
                        "on-tertiary-container": "#444036",

                        "background": "#fcf9f2",
                        "on-background": "#1c1c18",
                        "surface": "#fcf9f2",
                        "on-surface": "#1c1c18",
                        "surface-dim": "#dcdad3",
                        "surface-bright": "#fcf9f2",
                        "surface-variant": "#e5e2db",
                        "on-surface-variant": "#4d463c",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f6f3ec",
                        "surface-container": "#f0eee7",
                        "surface-container-high": "#ebe8e1",
                        "surface-container-highest": "#e5e2db",

                        "outline": "#7f766a",
                        "outline-variant": "#d1c5b8",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "on-error": "#ffffff",
                        "on-error-container": "#93000a"
                    },
                    fontFamily: {
                        "display-lg": ["Playfair Display", "serif"],
                        "headline-lg": ["Playfair Display", "serif"],
                        "headline-md": ["Playfair Display", "serif"],
                        "headline-sm": ["Playfair Display", "serif"],
                        "body-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "body-md": ["Plus Jakarta Sans", "sans-serif"],
                        "title-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "label-md": ["Plus Jakarta Sans", "sans-serif"],
                        "label-sm": ["Plus Jakarta Sans", "sans-serif"],
                        serif: ["Playfair Display", "serif"],
                        sans: ["Plus Jakarta Sans", "sans-serif"]
                    },
                    spacing: {
                        gutter: "2rem",
                        "space-xs": "0.5rem",
                        "space-sm": "0.75rem",
                        "space-md": "1.25rem",
                        "space-lg": "2rem",
                        "space-xl": "3rem"
                    }
                }
            }
        };
    </script>
    <style>
        body {
            background-color: #fcf9f2;
            color: #1c1c18;
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .material-symbols-outlined.fill-1 {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background: #d1c5b8;
            border-radius: 9999px;
        }
    </style>
    @livewireStyles
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface antialiased selection:bg-secondary-container selection:text-on-secondary-container" x-data="{ mobileMenuOpen: false }">

    <!-- Mobile Top Navigation Bar -->
    <header class="lg:hidden fixed top-0 left-0 right-0 h-16 bg-surface-container-low/95 backdrop-blur-md border-b border-outline-variant/30 flex items-center justify-between px-4 z-40">
        <div class="flex items-center gap-3">
            <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="p-2 text-on-surface-variant hover:text-on-surface rounded-lg">
                <span class="material-symbols-outlined text-2xl">menu</span>
            </button>
            <div class="flex items-center gap-2">
                <img alt="Temu Janji Logo" class="w-8 h-8 object-contain" src="{{ asset('images/logo.png') }}" onerror="this.src='https://lh3.googleusercontent.com/aida-public/AB6AXuDtEFaAAbHQYjIgpz4Nr39H-g-7-Ele11OFaZB-zaZu5d-vNw6lnNZgrZfE6f2CCc95zan1RzaUm8-LR8mdhDurRJi8R6rrnRhTCpFV_9fNvNL8XodVl4kcmGSdqsqjqqWajJKBxR9Z55VQFxshDMgFnB0DdLxkblt3jDBWVY7AeOWRUr21kvuJKwQEEIdRrh0Iw-eV4MVRnordaVCFz6XlxBIvzDtKgOR_9NYmuaeeNxfXKbaCveR8kw'">
                <span class="font-headline-sm text-lg font-serif font-semibold text-on-surface">Temu Janji Mitra</span>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @auth
                <livewire:notification-bell />
            @endauth
            <a href="{{ route('home') }}" class="text-xs font-semibold px-3 py-1.5 rounded-full bg-secondary-container text-on-secondary-container flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">home</span>
                <span>Klien</span>
            </a>
        </div>
    </header>

    <!-- Sidebar Backdrop for Mobile -->
    <div x-show="mobileMenuOpen" 
         @click="mobileMenuOpen = false" 
         class="lg:hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 transition-opacity"
         x-cloak></div>

    <!-- Desktop & Mobile Sidebar -->
    <aside :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" 
           class="fixed top-0 bottom-0 left-0 w-72 bg-surface-container-low border-r border-outline-variant/30 flex flex-col justify-between p-6 z-50 overflow-y-auto transition-transform duration-300 ease-in-out shadow-sm">
        
        <div class="flex flex-col space-y-6">
            <!-- Brand & Notification Bell -->
            <div class="flex items-center justify-between gap-2">
                <a href="{{ route('mitra.dashboard') }}" class="flex items-center gap-3">
                    <img alt="Logo Temu Janji" class="w-10 h-10 object-contain shadow-sm rounded-lg" src="{{ asset('images/logo.png') }}" onerror="this.src='https://lh3.googleusercontent.com/aida-public/AB6AXuDtEFaAAbHQYjIgpz4Nr39H-g-7-Ele11OFaZB-zaZu5d-vNw6lnNZgrZfE6f2CCc95zan1RzaUm8-LR8mdhDurRJi8R6rrnRhTCpFV_9fNvNL8XodVl4kcmGSdqsqjqqWajJKBxR9Z55VQFxshDMgFnB0DdLxkblt3jDBWVY7AeOWRUr21kvuJKwQEEIdRrh0Iw-eV4MVRnordaVCFz6XlxBIvzDtKgOR_9NYmuaeeNxfXKbaCveR8kw'">
                    <div class="flex flex-col">
                        <span class="font-headline-sm text-xl text-on-surface tracking-tight font-serif font-semibold leading-tight">Temu Janji</span>
                        <span class="font-label-sm text-[10px] uppercase tracking-widest text-primary font-bold">Mitra &amp; Vendor</span>
                    </div>
                </a>
                <div class="hidden lg:block">
                    @auth
                        <livewire:notification-bell />
                    @endauth
                </div>
            </div>

            @php
                $activeVendor = Auth::user()?->vendor ?? (Auth::user()?->isAdmin() ? \App\Models\Vendor::first() : null);
                $pendingItemsCount = $activeVendor ? \App\Models\OrderItem::where('vendor_id', $activeVendor->id)->where('status', 'pending')->count() : 0;
            @endphp

            <!-- Navigation Links -->
            <nav class="flex flex-col gap-1.5 pt-2">
                <a href="{{ route('mitra.dashboard') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-body-md transition-colors {{ request()->routeIs('mitra.dashboard') ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-lg {{ request()->routeIs('mitra.dashboard') ? 'text-primary fill-1' : '' }}">dashboard</span>
                    <span>Beranda Mitra</span>
                </a>

                <a href="{{ route('mitra.layanan') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-body-md transition-colors {{ request()->routeIs('mitra.layanan') ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-lg {{ request()->routeIs('mitra.layanan') ? 'text-primary fill-1' : '' }}">sell</span>
                    <span>Kelola Layanan &amp; Harga</span>
                </a>

                <a href="{{ route('mitra.pesanan') }}" 
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-body-md transition-colors {{ request()->routeIs('mitra.pesanan') ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-lg {{ request()->routeIs('mitra.pesanan') ? 'text-primary fill-1' : '' }}">inbox</span>
                        <span>Pesanan Masuk</span>
                    </div>
                    @if($pendingItemsCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-primary text-white font-bold">{{ $pendingItemsCount }}</span>
                    @endif
                </a>

                <a href="{{ route('mitra.jadwal') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-body-md transition-colors {{ request()->routeIs('mitra.jadwal') ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-lg {{ request()->routeIs('mitra.jadwal') ? 'text-primary fill-1' : '' }}">calendar_month</span>
                    <span>Ketersediaan Jadwal</span>
                </a>

                <a href="{{ route('mitra.pendapatan') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-body-md transition-colors {{ request()->routeIs('mitra.pendapatan') ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-lg {{ request()->routeIs('mitra.pendapatan') ? 'text-primary fill-1' : '' }}">account_balance_wallet</span>
                    <span>Pendapatan &amp; Escrow</span>
                </a>

                <a href="{{ route('mitra.langganan') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-body-md transition-colors {{ request()->routeIs('mitra.langganan') ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-lg {{ request()->routeIs('mitra.langganan') ? 'text-primary fill-1' : '' }}">loyalty</span>
                    <span>Paket Langganan</span>
                </a>

                <a href="{{ route('mitra.profil') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-body-md transition-colors {{ request()->routeIs('mitra.profil') ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-lg {{ request()->routeIs('mitra.profil') ? 'text-primary fill-1' : '' }}">photo_library</span>
                    <span>Konten &amp; Galeri Etalase</span>
                </a>

                <a href="{{ route('profile.settings') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-body-md transition-colors {{ request()->routeIs('profile.settings') ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-lg {{ request()->routeIs('profile.settings') ? 'text-primary fill-1' : '' }}">manage_accounts</span>
                    <span>Pengaturan Akun</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer & Switcher -->
        <div class="flex flex-col space-y-4 pt-6 border-t border-outline-variant/30">
            <div class="flex items-center gap-3 p-2 rounded-xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm">
                <img alt="Vendor Avatar" class="w-10 h-10 rounded-full object-cover ring-1 ring-primary/20" 
                     src="{{ $activeVendor?->image_url ?? 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=400&q=80' }}">
                <div class="flex flex-col overflow-hidden min-w-0">
                    <span class="font-title-lg text-sm text-on-surface font-semibold truncate">{{ $activeVendor?->name ?? 'Mitra Studio Atelier' }}</span>
                    <span class="font-label-sm text-[11px] text-primary flex items-center gap-1 font-medium">
                        <span class="w-1.5 h-1.5 rounded-full {{ $activeVendor?->status === 'active' ? 'bg-emerald-600' : 'bg-amber-500' }}"></span>
                        {{ $activeVendor?->effectivePlan()?->name ?? 'Free' }} ({{ $activeVendor?->effectiveCommissionRate() ?? 10 }}%)
                    </span>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                @if(Auth::user()?->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" 
                       class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-lg font-body-md text-xs font-semibold bg-neutral-900 text-amber-200 hover:bg-neutral-800 transition-all shadow-sm">
                        <span class="material-symbols-outlined text-sm">admin_panel_settings</span>
                        <span>Panel Admin</span>
                    </a>
                @endif
                <a href="{{ route('home') }}" 
                   class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-lg font-body-md text-xs font-semibold bg-primary text-on-primary hover:bg-neutral-800 transition-all shadow-sm">
                    <span class="material-symbols-outlined text-sm">home</span>
                    <span>Halaman Klien / Beranda</span>
                </a>
                <div class="flex items-center gap-2">
                    <a href="{{ route('vendor.detail', ['slug' => $activeVendor?->slug ?? 'harmoni-gourmet-banquet']) }}" 
                       class="flex-1 flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg font-body-md text-xs text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors">
                        <span class="material-symbols-outlined text-sm">visibility</span>
                        <span>Lihat Toko</span>
                    </a>
                    @auth
                        <a href="{{ route('logout') }}" 
                           class="flex items-center justify-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 hover:text-red-800 transition-colors" 
                           title="Keluar dari Portal">
                            <span class="material-symbols-outlined text-base">logout</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="w-full bg-surface min-h-screen lg:pl-72 pt-16 lg:pt-0">
        @if(session('error'))
            <div class="max-w-7xl mx-auto px-6 lg:px-12 pt-6">
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-amber-700 text-base">warning</span>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @if($activeVendor && $activeVendor->status === 'pending')
            <div class="max-w-7xl mx-auto px-6 lg:px-12 pt-6">
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 text-xs sm:text-sm flex items-start gap-3">
                    <span class="material-symbols-outlined text-amber-700 text-xl shrink-0">hourglass_top</span>
                    <div>
                        <strong class="block">Akun Vendor Anda Berstatus Menunggu Verifikasi Admin (FR-05 / FR-06)</strong>
                        <span class="text-xs text-amber-800">Anda dapat mulai melengkapi profil usaha dan daftar layanan sekarang. Toko Anda akan otomatis tampil di katalog publik setelah disetujui Admin.</span>
                    </div>
                </div>
            </div>
        @elseif($activeVendor && in_array($activeVendor->status, ['suspended', 'rejected']))
            <div class="max-w-7xl mx-auto px-6 lg:px-12 pt-6">
                <div class="p-4 rounded-2xl bg-red-50 border border-red-300 text-red-900 text-xs sm:text-sm flex items-start gap-3">
                    <span class="material-symbols-outlined text-red-700 text-xl shrink-0">block</span>
                    <div>
                        <strong class="block">Status Toko Vendor: {{ strtoupper($activeVendor->status) }}</strong>
                        <span class="text-xs text-red-800">{{ $activeVendor->rejection_reason ?: 'Etalase Anda sementara tidak ditampilkan pada katalog publik. Hubungi Admin untuk peninjauan ulang.' }}</span>
                    </div>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>

