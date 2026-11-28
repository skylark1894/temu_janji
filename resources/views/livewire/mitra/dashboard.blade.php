<div class="w-full flex flex-col">
    <!-- Hero / Header Section -->
    <section class="relative w-full px-6 lg:px-12 max-w-7xl mx-auto pt-10 pb-12">
        <!-- Ambient Glow -->
        <div class="absolute -top-12 right-1/4 w-96 h-96 bg-primary-container/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-1/2 left-0 w-80 h-80 bg-secondary-container/30 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-8 border-b border-outline-variant/30">
            <div class="max-w-3xl space-y-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-surface-container-high text-on-surface">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                    <span class="font-label-sm text-xs uppercase tracking-widest font-semibold text-primary">Portal Mitra Atelier &bull; Aktif</span>
                </div>
                <h1 class="font-display-lg text-3xl sm:text-4xl lg:text-5xl text-on-surface font-serif tracking-tight leading-tight">
                    Selamat Datang Kembali, <span class="italic text-primary">{{ $vendor?->name ?? 'Mitra Studio' }}</span>
                </h1>
                <p class="font-body-md text-on-surface-variant max-w-2xl leading-relaxed">
                    Kelola seluruh alur kerja operasional studio pernikahan Anda — dari penyesuaian tarif, konfirmasi reservasi pengantin, sinkronisasi kalender anti double-booking, hingga pencairan dana escrow bergaransi.
                </p>
            </div>

            <!-- Quick Profile Pill -->
            <div class="flex flex-col sm:flex-row items-center gap-4 bg-surface-container-lowest p-4 rounded-2xl border border-outline-variant/30 shadow-sm shrink-0">
                <img src="{{ $vendor?->image_url ?? 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=400&q=80' }}" 
                     alt="{{ $vendor?->name }}" class="w-14 h-14 rounded-full object-cover ring-2 ring-primary/20">
                <div>
                    <span class="font-label-sm text-xs uppercase tracking-wider text-secondary block font-semibold">{{ $vendor?->category ?? 'Vendor Mitra' }} &bull; {{ $vendor?->city ?? 'Jakarta' }}</span>
                    <h3 class="font-headline-sm text-lg font-serif font-bold text-on-surface">{{ $vendor?->name }}</h3>
                    <div class="flex items-center gap-2 text-xs text-primary font-medium mt-0.5">
                        <span class="material-symbols-outlined text-sm fill-1">verified</span>
                        <span>Verified Mitra Atelier 2.0</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Key Metric Bento Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 pt-8">
            <!-- Metric 1: Pending Orders -->
            <a href="{{ route('mitra.pesanan') }}" class="group bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <span class="font-label-sm text-xs uppercase tracking-wider text-secondary font-semibold">Pesanan Masuk</span>
                    <div class="w-10 h-10 rounded-full bg-amber-500/10 flex items-center justify-center text-amber-700">
                        <span class="material-symbols-outlined text-xl">inbox</span>
                    </div>
                </div>
                <div>
                    <div class="flex items-baseline gap-2">
                        <span class="font-display-lg text-3xl font-serif font-bold text-on-surface">{{ $pendingOrders }}</span>
                        <span class="text-xs text-amber-700 font-semibold bg-amber-500/10 px-2 py-0.5 rounded-full">Menunggu</span>
                    </div>
                    <p class="font-body-md text-xs text-on-surface-variant mt-1.5 flex items-center gap-1 group-hover:text-primary transition-colors">
                        <span>Buka antrean reservasi</span>
                        <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </p>
                </div>
            </a>

            <!-- Metric 2: Escrow Locked -->
            <a href="{{ route('mitra.pendapatan') }}" class="group bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <span class="font-label-sm text-xs uppercase tracking-wider text-secondary font-semibold">Dana Escrow Terkunci</span>
                    <div class="w-10 h-10 rounded-full bg-emerald-600/10 flex items-center justify-center text-emerald-700">
                        <span class="material-symbols-outlined text-xl">lock</span>
                    </div>
                </div>
                <div>
                    <div class="flex items-baseline gap-1">
                        <span class="font-display-lg text-2xl font-serif font-bold text-emerald-800">Rp {{ number_format($escrowBalance, 0, ',', '.') }}</span>
                    </div>
                    <p class="font-body-md text-xs text-on-surface-variant mt-1.5 flex items-center gap-1 group-hover:text-primary transition-colors">
                        <span>Aman dalam rekening bersama</span>
                        <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </p>
                </div>
            </a>

            <!-- Metric 3: Active Packages -->
            <a href="{{ route('mitra.layanan') }}" class="group bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <span class="font-label-sm text-xs uppercase tracking-wider text-secondary font-semibold">Paket Layanan</span>
                    <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-xl">sell</span>
                    </div>
                </div>
                <div>
                    <div class="flex items-baseline gap-2">
                        <span class="font-display-lg text-3xl font-serif font-bold text-on-surface">{{ $activePackages }}</span>
                        <span class="text-xs text-primary font-semibold bg-secondary-container px-2 py-0.5 rounded-full">
                            / {{ ($activePlan && !$activePlan->isUnlimitedServices()) ? $activePlan->max_services : '∞' }} ({{ $activePlan?->name ?? 'Free' }})
                        </span>
                    </div>
                    <p class="font-body-md text-xs text-on-surface-variant mt-1.5 flex items-center gap-1 group-hover:text-primary transition-colors">
                        <span>Atur tarif &amp; status layanan</span>
                        <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </p>
                </div>
            </a>

            <!-- Metric 4: Schedule / Quota -->
            <a href="{{ route('mitra.jadwal') }}" class="group bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <span class="font-label-sm text-xs uppercase tracking-wider text-secondary font-semibold">Slot Kalender</span>
                    <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-xl">calendar_month</span>
                    </div>
                </div>
                <div>
                    <div class="flex items-baseline gap-2">
                        <span class="font-display-lg text-3xl font-serif font-bold text-on-surface">{{ $confirmedOrders }}</span>
                        <span class="text-xs text-on-surface-variant">Tanggal Terkunci</span>
                    </div>
                    <p class="font-body-md text-xs text-on-surface-variant mt-1.5 flex items-center gap-1 group-hover:text-primary transition-colors">
                        <span>Cek jadwal & buffer time</span>
                        <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </p>
                </div>
            </a>
        </div>
    </section>

    <!-- Main Operational Workspace Grid -->
    <section class="max-w-7xl mx-auto px-6 lg:px-12 pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Column: Quick Pipeline & Recent Orders (8 cols) -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Header with Action -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-outline-variant/20">
                        <div>
                            <span class="font-label-sm text-xs uppercase tracking-widest text-primary font-semibold block">Reservasi Terbaru</span>
                            <h2 class="font-headline-sm text-xl font-serif font-bold text-on-surface">Antrean Booking Calon Pengantin</h2>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('mitra.pesanan') }}" class="px-4 py-2 rounded-xl bg-secondary-container text-on-secondary-container text-xs font-semibold hover:bg-secondary-container/80 transition-colors flex items-center gap-1.5">
                                <span>Lihat Semua ({{ $totalOrders }})</span>
                                <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <!-- Orders Table / List -->
                    <div class="divide-y divide-outline-variant/20 pt-2">
                        @forelse($recentItems as $item)
                            @php $order = $item->order; @endphp
                            <div class="py-4.5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-surface-container-low/60 p-3 rounded-xl transition-colors">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-11 h-11 rounded-full bg-secondary-container/80 flex items-center justify-center text-primary font-serif font-bold text-sm shrink-0">
                                        {{ substr($order?->couple_name ?? 'TJ', 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h4 class="font-semibold text-on-surface text-sm sm:text-base">{{ $order?->couple_name }}</h4>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $item->status === 'pending' ? 'bg-amber-500/10 text-amber-700' : ($item->status === 'completed' ? 'bg-emerald-600/10 text-emerald-700' : 'bg-primary/10 text-primary') }}">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-on-surface-variant flex items-center gap-1 mt-0.5">
                                            <span class="material-symbols-outlined text-[14px] text-primary">calendar_month</span>
                                            <span>{{ $order?->event_date?->format('d M Y') }}</span>
                                            <span>&bull;</span>
                                            <span>{{ $item->package?->name }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between sm:justify-end gap-4">
                                    <div class="text-left sm:text-right">
                                        <p class="text-xs text-on-surface-variant">Nilai Item (Komisi {{ $item->commission_rate }}%)</p>
                                        <p class="font-serif font-bold text-primary text-sm sm:text-base">{{ $item->formatted_price }}</p>
                                    </div>
                                    <a href="{{ route('mitra.pesanan') }}" class="p-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors" title="Lihat Detail">
                                        <span class="material-symbols-outlined text-base">chevron_right</span>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-4xl text-outline-variant mb-2 block">inbox</span>
                                <p class="text-sm font-medium">Belum ada pesanan masuk saat ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Quick Module Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Card A: Konten, Banner & Galeri -->
                    <a href="{{ route('mitra.profil') }}" class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 hover:border-primary/40 hover:shadow-md transition-all group flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="w-10 h-10 rounded-xl bg-secondary-container flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-xl">photo_library</span>
                            </div>
                            <h3 class="font-headline-sm text-lg font-serif font-bold text-on-surface group-hover:text-primary transition-colors">
                                Banner &amp; Galeri Etalase
                            </h3>
                            <p class="text-xs text-on-surface-variant leading-relaxed">
                                Upload foto banner utama, galeri portofolio karya, tema presentasi, fasilitas standar, dan profil brand.
                            </p>
                        </div>
                        <div class="pt-4 flex items-center text-xs font-semibold text-primary gap-1">
                            <span>Kelola Konten Toko</span>
                            <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </div>
                    </a>

                    <!-- Card B: Kelola Layanan -->
                    <a href="{{ route('mitra.layanan') }}" class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 hover:border-primary/40 hover:shadow-md transition-all group flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="w-10 h-10 rounded-xl bg-secondary-container flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-xl">sell</span>
                            </div>
                            <h3 class="font-headline-sm text-lg font-serif font-bold text-on-surface group-hover:text-primary transition-colors">
                                Kelola Layanan &amp; Harga
                            </h3>
                            <p class="text-xs text-on-surface-variant leading-relaxed">
                                Atur paket multi-tier (Bronze/Silver/Gold), upload foto layanan, rincian item paket, DP &amp; pelunasan.
                            </p>
                        </div>
                        <div class="pt-4 flex items-center text-xs font-semibold text-primary gap-1">
                            <span>Buka Katalog Layanan</span>
                            <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </div>
                    </a>

                    <!-- Card C: Ketersediaan Jadwal -->
                    <a href="{{ route('mitra.jadwal') }}" class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 hover:border-primary/40 hover:shadow-md transition-all group flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="w-10 h-10 rounded-xl bg-secondary-container flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-xl">calendar_month</span>
                            </div>
                            <h3 class="font-headline-sm text-lg font-serif font-bold text-on-surface group-hover:text-primary transition-colors">
                                Ketersediaan Jadwal
                            </h3>
                            <p class="text-xs text-on-surface-variant leading-relaxed">
                                Kalender pintar anti double-booking, blokir tanggal libur, dan pantau jadwal terkunci.
                            </p>
                        </div>
                        <div class="pt-4 flex items-center text-xs font-semibold text-primary gap-1">
                            <span>Buka Kalender Studio</span>
                            <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Right Column: Escrow Widget, Concierge & Subscription (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Escrow & Payout Widget -->
                <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                        <span class="font-label-sm text-xs uppercase tracking-wider text-secondary font-semibold">Dompet & Escrow</span>
                        <span class="material-symbols-outlined text-emerald-700 text-lg">verified_user</span>
                    </div>
                    
                    <div class="space-y-1">
                        <span class="text-xs text-on-surface-variant">Saldo Escrow &amp; Menunggu Pencairan Admin</span>
                        <p class="font-serif font-bold text-2xl text-on-surface">Rp {{ number_format($escrowBalance, 0, ',', '.') }}</p>
                    </div>

                    <div class="p-3 rounded-xl bg-surface-container-low text-xs text-on-surface-variant space-y-1.5 border border-outline-variant/20">
                        <div class="flex justify-between">
                            <span>Total Pendapatan Bersih:</span>
                            <span class="font-semibold text-on-surface">Rp {{ number_format($totalEarnings, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Tarif Komisi Saat Ini:</span>
                            <span class="font-semibold text-emerald-700">{{ $activePlan?->commission_rate ?? $vendor?->commission_rate ?? 10 }}% ({{ $activePlan?->name ?? 'Free' }})</span>
                        </div>
                    </div>

                    <a href="{{ route('mitra.pendapatan') }}" class="w-full py-2.5 rounded-xl bg-primary text-on-primary font-semibold text-xs flex items-center justify-center gap-2 hover:bg-neutral-800 transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-sm">account_balance_wallet</span>
                        <span>Buka Laporan Pendapatan &amp; Payout</span>
                    </a>
                </div>

                <!-- WhatsApp Webhook Notification Status -->
                <div class="p-5 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-900 space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 animate-pulse"></span>
                        <h4 class="font-semibold text-sm">Notifikasi WhatsApp Aktif</h4>
                    </div>
                    <p class="text-xs leading-relaxed text-emerald-800">
                        Setiap reservasi baru dan konfirmasi DP dari calon pengantin akan otomatis dikirimkan ke nomor WhatsApp Concierge Studio Anda.
                    </p>
                </div>

                <!-- Subscription Tier Status -->
                <div class="p-6 rounded-2xl bg-gradient-to-br from-secondary-container/40 to-surface-container-high border border-secondary-container space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-primary text-white uppercase">{{ $activePlan?->name ?? 'Free' }}</span>
                        <span class="text-xs text-on-surface-variant font-semibold">Komisi {{ $activePlan?->commission_rate ?? 10 }}%</span>
                    </div>
                    <div>
                        <h4 class="font-serif font-bold text-lg text-on-surface">Paket {{ $activePlan?->name ?? 'Free' }}</h4>
                        <p class="text-xs text-on-surface-variant mt-1 leading-relaxed">
                            Kapasitas layanan aktif: {{ $activePackages }} / {{ ($activePlan && !$activePlan->isUnlimitedServices()) ? $activePlan->max_services : 'Tanpa Batas' }} layanan.
                        </p>
                    </div>
                    <a href="{{ route('mitra.langganan') }}" class="w-full py-2 px-4 rounded-xl border border-primary/30 text-on-surface text-xs font-semibold hover:bg-surface-container-lowest transition-colors flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-sm">loyalty</span>
                        <span>Kelola Paket Langganan</span>
                    </a>
                </div>
            </div>

        </div>
    </section>
</div>

