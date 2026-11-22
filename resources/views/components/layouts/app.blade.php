<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Temu Janji - Wedding Planner Sesuai Anggaran' }}</title>

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <!-- Tailwind CSS with Stitch Theme Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#000000",
                        "on-primary": "#ffffff",
                        "primary-container": "#1c1b1b",
                        "on-primary-container": "#858383",
                        "primary-fixed": "#e5e2e1",
                        "primary-fixed-dim": "#c8c6c5",
                        "on-primary-fixed": "#1c1b1b",
                        "on-primary-fixed-variant": "#474646",

                        "secondary": "#665e4b",
                        "on-secondary": "#ffffff",
                        "secondary-container": "#ebdec6",
                        "on-secondary-container": "#6a624f",
                        "secondary-fixed": "#ede1c9",
                        "secondary-fixed-dim": "#d1c5ae",
                        "on-secondary-fixed": "#211b0c",
                        "on-secondary-fixed-variant": "#4d4634",

                        "tertiary": "#000000",
                        "on-tertiary": "#ffffff",
                        "tertiary-container": "#1c1c18",
                        "on-tertiary-container": "#85847e",
                        "tertiary-fixed": "#e5e2db",
                        "tertiary-fixed-dim": "#c9c6c0",
                        "on-tertiary-fixed": "#1c1c18",
                        "on-tertiary-fixed-variant": "#474742",

                        "background": "#fff8f0",
                        "on-background": "#1e1b13",
                        "surface": "#fff8f0",
                        "on-surface": "#1e1b13",
                        "surface-dim": "#e1d9cb",
                        "surface-bright": "#fff8f0",
                        "surface-variant": "#e9e2d4",
                        "on-surface-variant": "#444748",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#fbf3e5",
                        "surface-container": "#f5eddf",
                        "surface-container-high": "#efe7d9",
                        "surface-container-highest": "#e9e2d4",

                        "outline": "#747878",
                        "outline-variant": "#c4c7c7",
                        "error": "#ba1a1a",
                        "on-error": "#ffffff",
                        "error-container": "#ffdad6",
                        "on-error-container": "#93000a",
                        "surface-tint": "#5f5e5e"
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        'headline-sm': ['Playfair Display', 'serif'],
                        'headline-md': ['Playfair Display', 'serif'],
                        'headline-lg': ['Playfair Display', 'serif'],
                        'display-lg': ['Playfair Display', 'serif'],
                        'body-sm': ['Plus Jakarta Sans', 'sans-serif'],
                        'body-md': ['Plus Jakarta Sans', 'sans-serif'],
                        'body-lg': ['Plus Jakarta Sans', 'sans-serif'],
                        'label-sm': ['Plus Jakarta Sans', 'sans-serif'],
                        'label-md': ['Plus Jakarta Sans', 'sans-serif']
                    },
                    fontSize: {
                        'headline-sm': ['1.375rem', { lineHeight: '1.75rem', fontWeight: '500' }],
                        'headline-md': ['2rem', { lineHeight: '2.5rem', fontWeight: '500' }],
                        'headline-lg': ['2.5rem', { lineHeight: '3rem', fontWeight: '400' }],
                        'display-lg': ['3.5rem', { lineHeight: '4rem', letterSpacing: '-0.02em', fontWeight: '400' }],
                        'body-sm': ['0.875rem', { lineHeight: '1.25rem', fontWeight: '400' }],
                        'body-md': ['1rem', { lineHeight: '1.5rem', fontWeight: '400' }],
                        'body-lg': ['1.125rem', { lineHeight: '1.75rem', fontWeight: '400' }],
                        'label-sm': ['0.75rem', { lineHeight: '1rem', letterSpacing: '0.06em', fontWeight: '600' }],
                        'label-md': ['0.875rem', { lineHeight: '1.25rem', letterSpacing: '0.04em', fontWeight: '600' }]
                    }
                }
            }
        };
    </script>
    <style>
        body {
            background-color: #fff8f0;
            color: #1e1b13;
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
    </style>
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-secondary-container selection:text-primary">

    <!-- Header Navigation -->
    <header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.03)] border-b border-secondary-container/60 transition-all duration-200">
        <div class="h-20 max-w-7xl mx-auto px-6 lg:px-12 flex items-center justify-between gap-6">
            <!-- Brand Logo -->
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img alt="Temu Janji Logo" class="h-9 w-auto object-contain transition-transform group-hover:scale-105" src="{{ asset('images/logo.png') }}" onerror="this.src='https://lh3.googleusercontent.com/aida-public/AB6AXuBIRXiDwkl_QP2sH8frQ9bEIT3aaHZL_c4TVvk0OjdNxKmYChgPmtfuSd_ZAKNYqZDzcNoxVpgvnBnMW0R40q8puDkJmmxtUVPyyR6hn4NAOCgZuzrEGr3JsH6YQf178um6wgLSBpI_EV3PQ3VchpQEtH1NcyKeZPRYQFMlsyq3K6hZbuM2XBhIZKk2PwD9ALqN35BeqkwQzstINQr9yCN17XL1oVUI8edfLwB7V3sDzxTfXGL8eaI44A'">
                    <span class="font-headline-sm text-headline-sm tracking-tight text-primary font-serif">Temu Janji</span>
                </a>
            </div>

            <!-- Main Nav Links -->
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" 
                   class="font-body-md text-body-md transition-all underline-offset-8 {{ request()->routeIs('home') ? 'text-primary font-semibold underline decoration-secondary' : 'text-on-surface-variant hover:text-primary hover:underline decoration-secondary-container' }}">
                    Beranda
                </a>
                <a href="{{ route('ai-planner') }}" 
                   class="font-body-md text-body-md transition-all underline-offset-8 {{ request()->routeIs('ai-planner') ? 'text-primary font-semibold underline decoration-secondary' : 'text-on-surface-variant hover:text-primary hover:underline decoration-secondary-container' }}">
                    AI Planner
                </a>
                <a href="{{ route('vendor.catalog') }}" 
                   class="font-body-md text-body-md transition-all underline-offset-8 {{ request()->routeIs('vendor.*') ? 'text-primary font-semibold underline decoration-secondary' : 'text-on-surface-variant hover:text-primary hover:underline decoration-secondary-container' }}">
                    Katalog Vendor
                </a>
                <a href="{{ route('checkout') }}" 
                   class="font-body-md text-body-md transition-all underline-offset-8 {{ request()->routeIs('checkout') ? 'text-primary font-semibold underline decoration-secondary' : 'text-on-surface-variant hover:text-primary hover:underline decoration-secondary-container' }}">
                    Checkout
                </a>
                @auth
                    @if(Auth::user()->role === 'customer')
                        <a href="{{ route('customer.orders') }}" 
                           class="font-body-md text-body-md transition-all underline-offset-8 {{ request()->routeIs('customer.orders') ? 'text-primary font-semibold underline decoration-secondary' : 'text-on-surface-variant hover:text-primary hover:underline decoration-secondary-container' }}">
                            Pesanan Saya
                        </a>
                    @endif
                @endauth
            </nav>

            <!-- Right CTAs & Auth Controls -->
            <div class="flex items-center gap-3 shrink-0" x-data="{ userMenuOpen: false }">
                @guest
                    <a href="{{ route('mitra.dashboard') }}" class="hidden lg:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-secondary-container/80 text-on-secondary-container font-label-md text-xs font-semibold hover:bg-secondary-container transition-colors duration-200" title="Akses Dashboard Mitra & Vendor">
                        <span class="material-symbols-outlined text-[16px] text-primary">storefront</span>
                        <span>Portal Mitra</span>
                    </a>
                @else
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="hidden lg:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-primary text-on-primary font-label-md text-xs font-semibold hover:bg-neutral-800 transition-colors duration-200" title="Akses Panel Admin">
                            <span class="material-symbols-outlined text-[16px]">shield_person</span>
                            <span>Panel Admin</span>
                        </a>
                    @elseif(Auth::user()->role === 'vendor')
                        <a href="{{ route('mitra.dashboard') }}" class="hidden lg:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-secondary-container/80 text-on-secondary-container font-label-md text-xs font-semibold hover:bg-secondary-container transition-colors duration-200" title="Akses Dashboard Mitra & Vendor">
                            <span class="material-symbols-outlined text-[16px] text-primary">storefront</span>
                            <span>Portal Mitra</span>
                        </a>
                    @else
                        <a href="{{ route('customer.orders') }}" class="hidden lg:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-secondary-container/80 text-on-secondary-container font-label-md text-xs font-semibold hover:bg-secondary-container transition-colors duration-200" title="Pantau Status & Pembayaran Pesanan">
                            <span class="material-symbols-outlined text-[16px] text-primary">receipt_long</span>
                            <span>Pesanan Saya</span>
                        </a>
                    @endif
                @endguest

                @auth
                    <!-- Notification Bell -->
                    <livewire:notification-bell />

                    <!-- Authenticated User Menu Dropdown -->
                    <div class="relative">
                        <button @click="userMenuOpen = !userMenuOpen" type="button" 
                                class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full bg-surface-container-high border border-secondary-container hover:bg-surface-container transition-colors">
                            <div class="w-7 h-7 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="hidden sm:inline font-semibold text-xs text-on-surface max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                            <span class="material-symbols-outlined text-sm text-on-surface-variant">expand_more</span>
                        </button>

                        <div x-show="userMenuOpen" @click.away="userMenuOpen = false" 
                             class="absolute right-0 mt-2 w-56 bg-surface-container-lowest rounded-2xl border border-secondary-container shadow-xl py-2 z-50 text-xs" 
                             x-cloak>
                            <div class="px-4 py-2 border-b border-outline-variant/20">
                                <p class="font-bold text-on-surface truncate">{{ Auth::user()->name }}</p>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-primary/10 text-primary uppercase tracking-wider">
                                    {{ Auth::user()->role_label }}
                                </span>
                            </div>

                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-surface-container transition-colors text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-base text-primary">shield_person</span>
                                    <span>Panel Admin</span>
                                </a>
                                <a href="{{ route('admin.vendors') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-surface-container transition-colors text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-base text-primary">verified_user</span>
                                    <span>Verifikasi Vendor</span>
                                </a>
                                <a href="{{ route('mitra.dashboard') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-surface-container transition-colors text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-base text-primary">storefront</span>
                                    <span>Portal Mitra</span>
                                </a>
                            @elseif(Auth::user()->role === 'vendor')
                                <a href="{{ route('mitra.dashboard') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-surface-container transition-colors text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-base text-primary">dashboard</span>
                                    <span>Dashboard Mitra</span>
                                </a>
                                <a href="{{ route('mitra.layanan') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-surface-container transition-colors text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-base text-primary">sell</span>
                                    <span>Kelola Layanan</span>
                                </a>
                                <a href="{{ route('mitra.profil') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-surface-container transition-colors text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-base text-primary">store</span>
                                    <span>Profil Bisnis</span>
                                </a>
                            @else
                                <a href="{{ route('customer.orders') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-surface-container transition-colors text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-base text-primary">receipt_long</span>
                                    <span>Pesanan Saya</span>
                                </a>
                                <a href="{{ route('checkout') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-surface-container transition-colors text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-base text-primary">shopping_bag</span>
                                    <span>Checkout</span>
                                </a>
                            @endif

                            <a href="{{ route('profile.settings') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-surface-container transition-colors text-on-surface font-medium">
                                <span class="material-symbols-outlined text-base text-primary">manage_accounts</span>
                                <span>Pengaturan Profil</span>
                            </a>

                            <div class="border-t border-outline-variant/20 mt-1 pt-1">
                                <a href="{{ route('logout') }}" class="flex items-center gap-2 px-4 py-2 hover:bg-red-50 text-red-700 transition-colors font-semibold">
                                    <span class="material-symbols-outlined text-base">logout</span>
                                    <span>Keluar (Logout)</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Guest Login & Register Buttons -->
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-full border border-primary text-primary font-label-md text-xs font-semibold hover:bg-surface-container-low transition-colors duration-200">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded-full bg-primary text-on-primary font-label-md text-xs font-semibold hover:bg-neutral-800 transition-colors shadow-sm duration-200">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content Container with Top Spacing for Fixed Nav -->
    <main class="flex-grow pt-20">
        @if(session('error'))
            <div class="max-w-7xl mx-auto px-6 lg:px-12 pt-4">
                <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-900 text-xs sm:text-sm font-medium flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-amber-700">warning</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-amber-700 hover:text-amber-900">
                        <span class="material-symbols-outlined text-base">close</span>
                    </button>
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="max-w-7xl mx-auto px-6 lg:px-12 pt-4">
                <div class="p-4 rounded-2xl bg-emerald-600/10 border border-emerald-600/30 text-emerald-900 text-xs sm:text-sm font-medium flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-emerald-700">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900">
                        <span class="material-symbols-outlined text-base">close</span>
                    </button>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="w-full bg-surface-container-low border-t border-secondary-container/60 mt-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-12">
                <div class="lg:col-span-2 flex flex-col pr-0 lg:pr-8">
                    <div class="flex items-center gap-3 mb-4">
                        <img alt="Temu Janji Logo" class="h-8 w-auto object-contain" src="{{ asset('images/logo.png') }}" onerror="this.src='https://lh3.googleusercontent.com/aida-public/AB6AXuBIRXiDwkl_QP2sH8frQ9bEIT3aaHZL_c4TVvk0OjdNxKmYChgPmtfuSd_ZAKNYqZDzcNoxVpgvnBnMW0R40q8puDkJmmxtUVPyyR6hn4NAOCgZuzrEGr3JsH6YQf178um6wgLSBpI_EV3PQ3VchpQEtH1NcyKeZPRYQFMlsyq3K6hZbuM2XBhIZKk2PwD9ALqN35BeqkwQzstINQr9yCN17XL1oVUI8edfLwB7V3sDzxTfXGL8eaI44A'">
                        <span class="font-headline-sm text-headline-sm tracking-tight text-primary font-serif">Temu Janji</span>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant max-w-sm leading-relaxed mb-6">
                        Platform cerdas kurasi vendor pernikahan terpercaya sesuai budget impian Anda. Menghadirkan ketenangan dalam mewujudkan hari istimewa dengan proteksi transaksi escrow resmi.
                    </p>
                    <div class="flex items-center gap-3 text-primary">
                        <a aria-label="Instagram" class="w-9 h-9 rounded-full bg-surface-container-lowest flex items-center justify-center border border-secondary-container/60 hover:bg-surface-container transition-colors" href="#">
                            <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                        </a>
                        <a aria-label="Email" class="w-9 h-9 rounded-full bg-surface-container-lowest flex items-center justify-center border border-secondary-container/60 hover:bg-surface-container transition-colors" href="#">
                            <span class="material-symbols-outlined text-[18px]">mail</span>
                        </a>
                        <a aria-label="Lokasi Kantor" class="w-9 h-9 rounded-full bg-surface-container-lowest flex items-center justify-center border border-secondary-container/60 hover:bg-surface-container transition-colors" href="#">
                            <span class="material-symbols-outlined text-[18px]">distance</span>
                        </a>
                    </div>
                </div>
                <div>
                    <p class="font-label-md text-label-md text-primary uppercase tracking-wider mb-4 font-semibold">Layanan Cerdas</p>
                    <ul class="flex flex-col space-y-3 font-body-sm text-body-sm text-on-surface-variant">
                        <li class="hover:text-primary transition-colors"><a href="{{ route('ai-planner') }}">AI Wedding Planner</a></li>
                        <li class="hover:text-primary transition-colors"><a href="{{ route('vendor.catalog') }}">Katalog Vendor Terkurasi</a></li>
                        <li class="hover:text-primary transition-colors"><a href="{{ route('ai-planner') }}">Simulasi Paket Hemat</a></li>
                        <li class="hover:text-primary transition-colors"><a href="{{ route('checkout') }}">Penguncian Slot Tanggal</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-label-md text-label-md text-primary uppercase tracking-wider mb-4 font-semibold">Vendor Rekomendasi</p>
                    <ul class="flex flex-col space-y-3 font-body-sm text-body-sm text-on-surface-variant">
                        <li class="hover:text-primary transition-colors"><a href="{{ route('vendor.detail', 'harmoni-gourmet-banquet') }}">Harmoni Gourmet Banquet</a></li>
                        <li class="hover:text-primary transition-colors"><a href="{{ route('vendor.catalog') }}?category=Venue">The Glass House Bandung</a></li>
                        <li class="hover:text-primary transition-colors"><a href="{{ route('vendor.catalog') }}?category=Dekorasi">Bloom & Birch Studio</a></li>
                        <li class="hover:text-primary transition-colors"><a href="{{ route('vendor.catalog') }}?category=Fotografi">Kencana Cinematography</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-label-md text-label-md text-primary uppercase tracking-wider mb-4 font-semibold">Keamanan & Legal</p>
                    <ul class="flex flex-col space-y-3 font-body-sm text-body-sm text-on-surface-variant">
                        <li class="hover:text-primary transition-colors"><a href="#">Garansi Escrow 100%</a></li>
                        <li class="hover:text-primary transition-colors"><a href="#">Kontrak Digital Vendor</a></li>
                        <li class="hover:text-primary transition-colors"><a href="#">Kebijakan Privasi</a></li>
                        <li class="hover:text-primary transition-colors"><a href="#">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-secondary-container/40 flex flex-col sm:flex-row items-center justify-between gap-4 font-body-sm text-body-sm text-on-surface-variant">
                <p>© 2026 Temu Janji. Seluruh hak cipta dilindungi.</p>
                <p class="font-label-sm text-label-sm tracking-wide text-secondary">Jakarta • Bandung • Bali • Yogyakarta • Surabaya</p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>

