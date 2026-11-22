<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Panel Admin - Temu Janji' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#725b38",
                        "on-primary": "#ffffff",
                        "primary-container": "#c5a880",
                        "secondary": "#665e4b",
                        "secondary-container": "#ebdec6",
                        "on-secondary-container": "#6a624f",
                        "surface": "#fcf9f2",
                        "on-surface": "#1c1c18",
                        "on-surface-variant": "#4d463c",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f6f3ec",
                        "surface-container": "#f0eee7",
                        "surface-container-high": "#ebe8e1",
                        "outline-variant": "#d1c5b8"
                    },
                    fontFamily: {
                        serif: ["Playfair Display", "serif"],
                        sans: ["Plus Jakarta Sans", "sans-serif"]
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
    </style>
    @livewireStyles
</head>
<body class="bg-surface text-on-surface antialiased selection:bg-secondary-container" x-data="{ mobileMenuOpen: false }">

    <!-- Mobile Top Bar -->
    <header class="lg:hidden fixed top-0 left-0 right-0 h-16 bg-[#1c1c18] text-white flex items-center justify-between px-4 z-40">
        <div class="flex items-center gap-3">
            <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="p-2 text-amber-200">
                <span class="material-symbols-outlined text-2xl">menu</span>
            </button>
            <span class="font-serif font-bold text-lg text-amber-100">Temu Janji Admin</span>
        </div>
        <div class="flex items-center gap-2">
            @auth <livewire:notification-bell /> @endauth
        </div>
    </header>

    <div x-show="mobileMenuOpen" @click="mobileMenuOpen = false" class="lg:hidden fixed inset-0 bg-black/50 z-50" x-cloak></div>

    @php
        $pendingVendorCount = \App\Models\Vendor::where('status', 'pending')->count();
        $pendingPayoutCount = \App\Models\Payout::where('status', 'pending')->count();
    @endphp

    <!-- Deep Charcoal Luxury Sidebar -->
    <aside :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed top-0 bottom-0 left-0 w-72 bg-[#1c1c18] text-stone-200 flex flex-col justify-between p-6 z-50 overflow-y-auto transition-transform duration-300 shadow-xl">
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#c5a880]/20 border border-[#c5a880]/40 flex items-center justify-center text-[#c5a880]">
                        <span class="material-symbols-outlined text-xl">admin_panel_settings</span>
                    </div>
                    <div>
                        <span class="font-serif text-lg font-bold text-white block leading-none">Temu Janji</span>
                        <span class="text-[10px] uppercase tracking-widest text-[#c5a880] font-bold">Panel Admin SaaS</span>
                    </div>
                </a>
                <div class="hidden lg:block">
                    @auth <livewire:notification-bell /> @endauth
                </div>
            </div>

            <nav class="flex flex-col gap-1.5 pt-2 text-xs">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#c5a880] text-[#1c1c18] font-bold' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <span class="material-symbols-outlined text-lg">monitoring</span>
                    <span>Dashboard &amp; KPI</span>
                </a>

                <a href="{{ route('admin.vendors') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.vendors') ? 'bg-[#c5a880] text-[#1c1c18] font-bold' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-lg">verified_user</span>
                        <span>Verifikasi Vendor</span>
                    </div>
                    @if($pendingVendorCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-amber-500 text-black font-bold">{{ $pendingVendorCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.categories') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.categories') ? 'bg-[#c5a880] text-[#1c1c18] font-bold' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <span class="material-symbols-outlined text-lg">category</span>
                    <span>Kategori Layanan</span>
                </a>

                <a href="{{ route('admin.plans') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.plans') ? 'bg-[#c5a880] text-[#1c1c18] font-bold' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <span class="material-symbols-outlined text-lg">loyalty</span>
                    <span>Paket Langganan</span>
                </a>

                <a href="{{ route('admin.transactions') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.transactions') ? 'bg-[#c5a880] text-[#1c1c18] font-bold' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-lg">payments</span>
                        <span>Transaksi &amp; Payout</span>
                    </div>
                    @if($pendingPayoutCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-emerald-500 text-black font-bold">{{ $pendingPayoutCount }}</span>
                    @endif
                </a>

                <a href="{{ route('profile.settings') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('profile.settings') ? 'bg-[#c5a880] text-[#1c1c18] font-bold' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <span class="material-symbols-outlined text-lg">manage_accounts</span>
                    <span>Pengaturan Akun</span>
                </a>
            </nav>
        </div>

        <div class="space-y-3 pt-6 border-t border-white/10 text-xs">
            <div class="px-3 py-2 rounded-xl bg-white/5 border border-white/10">
                <p class="font-bold text-white truncate">{{ Auth::user()?->name }}</p>
                <span class="text-[11px] text-[#c5a880]">Administrator Platform</span>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('home') }}" class="flex-1 py-2 px-3 rounded-lg bg-white/10 hover:bg-white/20 text-center font-semibold text-white transition-colors">
                    Beranda Publik
                </a>
                <a href="{{ route('logout') }}" class="p-2 rounded-lg bg-red-500/20 hover:bg-red-500/30 text-red-200 transition-colors" title="Keluar">
                    <span class="material-symbols-outlined text-base">logout</span>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Surface -->
    <main class="w-full min-h-screen lg:pl-72 pt-16 lg:pt-0">
        @if(session('error'))
            <div class="max-w-7xl mx-auto px-6 lg:px-10 pt-6">
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-xs font-medium">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
