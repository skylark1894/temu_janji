<div class="w-full flex flex-col">
    <!-- Subtle Ambient Glow -->
    <div class="relative w-full overflow-hidden">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[900px] h-[500px] bg-gradient-to-b from-primary-fixed/25 via-secondary-container/15 to-transparent blur-3xl pointer-events-none -z-10 rounded-full"></div>

        <!-- Editorial Intro Section -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pt-10 pb-12">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-8 border-b border-outline-variant/30">
                <div class="max-w-3xl space-y-4">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="material-symbols-outlined text-[16px] text-primary fill-1">auto_awesome</span>
                        <span class="font-label-sm text-xs uppercase tracking-widest font-semibold text-on-secondary-container">Pipeline Eksklusif Mitra Atelier</span>
                    </div>
                    <h1 class="font-display-lg text-3xl sm:text-4xl lg:text-5xl text-on-surface font-serif tracking-tight leading-[1.1]">
                        Kelola Reservasi Pengantin Tanpa Meleset dalam Satu Alur Kerja Cepat
                    </h1>
                    <p class="font-body-lg text-base sm:text-lg text-on-surface-variant max-w-2xl leading-relaxed">
                        Sistem terintegrasi untuk mengorkestrasi pipeline temu janji &amp; reservasi calon pengantin secara real-time. Dilengkapi konfirmasi instan via WhatsApp, perlindungan dana garansi escrow, dan pencairan terjadwal.
                    </p>
                </div>

                <!-- Quick Live Metrics Pill Group -->
                <div class="flex flex-wrap lg:flex-col gap-3 shrink-0">
                    <div class="flex items-center gap-4 px-5 py-3.5 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm">
                        <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[20px]">bolt</span>
                        </div>
                        <div>
                            <p class="font-label-sm text-xs uppercase tracking-wider text-secondary font-semibold">Rata-rata Respon</p>
                            <p class="font-title-lg text-lg text-on-surface font-serif font-bold">&lt; 4 Menit</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 px-5 py-3.5 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm">
                        <div class="w-10 h-10 rounded-full bg-emerald-600/10 flex items-center justify-center text-emerald-700">
                            <span class="material-symbols-outlined text-[20px]">verified_user</span>
                        </div>
                        <div>
                            <p class="font-label-sm text-xs uppercase tracking-wider text-secondary font-semibold">Akurasi Jadwal</p>
                            <p class="font-title-lg text-lg text-on-surface font-serif font-bold">99.8% Tepat Waktu</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Real-time Status Badges & Quick Filters -->
            <div class="flex flex-wrap items-center justify-between gap-4 pt-6">
                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    <button wire:click="setFilter('all')" type="button" 
                            class="px-4 py-2 rounded-full font-label-md text-xs transition-all flex items-center gap-2 border {{ $activeFilter === 'all' ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm border-primary/20' : 'bg-surface-container-lowest text-on-surface-variant hover:text-on-surface border-outline-variant/30' }}">
                        <span>Semua Pesanan</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] {{ $activeFilter === 'all' ? 'bg-primary text-white' : 'bg-surface-container-high text-on-surface' }} font-bold">{{ $countAll }}</span>
                    </button>

                    <button wire:click="setFilter('menunggu')" type="button" 
                            class="px-4 py-2 rounded-full font-label-md text-xs transition-all flex items-center gap-2 border {{ $activeFilter === 'menunggu' ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm border-primary/20' : 'bg-surface-container-lowest text-on-surface-variant hover:text-on-surface border-outline-variant/30' }}">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        <span>Menunggu Konfirmasi</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] {{ $activeFilter === 'menunggu' ? 'bg-primary text-white' : 'bg-surface-container-high text-on-surface' }} font-bold">{{ $countMenunggu }}</span>
                    </button>

                    <button wire:click="setFilter('escrow')" type="button" 
                            class="px-4 py-2 rounded-full font-label-md text-xs transition-all flex items-center gap-2 border {{ $activeFilter === 'escrow' ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm border-primary/20' : 'bg-surface-container-lowest text-on-surface-variant hover:text-on-surface border-outline-variant/30' }}">
                        <span class="material-symbols-outlined text-[14px] text-emerald-600">verified</span>
                        <span>DP Escrow Terverifikasi</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] {{ $activeFilter === 'escrow' ? 'bg-primary text-white' : 'bg-surface-container-high text-on-surface' }} font-bold">{{ $countEscrow }}</span>
                    </button>

                    <button wire:click="setFilter('selesai')" type="button" 
                            class="px-4 py-2 rounded-full font-label-md text-xs transition-all flex items-center gap-2 border {{ $activeFilter === 'selesai' ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm border-primary/20' : 'bg-surface-container-lowest text-on-surface-variant hover:text-on-surface border-outline-variant/30' }}">
                        <span class="material-symbols-outlined text-[14px] text-primary">check_circle</span>
                        <span>Selesai &amp; Ulasan</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] {{ $activeFilter === 'selesai' ? 'bg-primary text-white' : 'bg-surface-container-high text-on-surface' }} font-bold">{{ $countSelesai }}</span>
                    </button>
                </div>

                <div class="flex items-center gap-2 text-secondary text-xs font-medium">
                    <span class="material-symbols-outlined text-[16px] text-emerald-600">sync</span>
                    <span>Sinkronisasi otomatis ke Google Calendar &amp; WhatsApp Studio</span>
                </div>
            </div>
        </section>

        <!-- Toast Feedback -->
        @if($successMessage)
            <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full mb-6">
                <div class="p-4 rounded-xl bg-emerald-600/10 border border-emerald-600/30 text-emerald-900 flex items-center justify-between text-sm">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-emerald-700">check_circle</span>
                        <span class="font-medium">{{ $successMessage }}</span>
                    </div>
                    <button wire:click="$set('successMessage', null)" class="text-emerald-700 hover:text-emerald-900">
                        <span class="material-symbols-outlined text-base">close</span>
                    </button>
                </div>
            </div>
        @endif

        <!-- Main Interactive Pipeline Section -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pb-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Main Orders Column (8 cols) -->
                <div class="lg:col-span-8 space-y-6">
                    @forelse($orders as $order)
                        <div class="p-6 md:p-8 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-md hover:shadow-lg transition-all relative overflow-hidden">
                            
                            <!-- Card Header -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-outline-variant/20">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-full bg-secondary-container flex items-center justify-center text-primary font-serif font-bold text-lg shadow-sm shrink-0 ring-2 ring-primary/20">
                                        {{ substr($order->couple_name, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2.5">
                                            <h3 class="font-headline-sm text-lg sm:text-xl font-serif text-on-surface font-bold tracking-tight">
                                                {{ $order->couple_name }}
                                            </h3>
                                            @if($order->status === 'pending')
                                                <span class="px-2.5 py-0.5 rounded-full font-label-sm text-[11px] uppercase tracking-wider bg-amber-500/15 text-amber-800 font-bold">Menunggu Konfirmasi</span>
                                            @elseif(in_array($order->status, ['confirmed', 'down_payment_paid']))
                                                <span class="px-2.5 py-0.5 rounded-full font-label-sm text-[11px] uppercase tracking-wider bg-emerald-600/15 text-emerald-800 font-bold">DP Escrow Aktif</span>
                                            @elseif($order->status === 'completed')
                                                <span class="px-2.5 py-0.5 rounded-full font-label-sm text-[11px] uppercase tracking-wider bg-primary/10 text-primary font-bold">Selesai &amp; Lunas</span>
                                            @elseif($order->status === 'cancelled')
                                                <span class="px-2.5 py-0.5 rounded-full font-label-sm text-[11px] uppercase tracking-wider bg-red-600/10 text-red-700 font-bold">Dibatalkan</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-on-surface-variant flex items-center gap-1.5 mt-0.5">
                                            <span class="material-symbols-outlined text-[15px] text-primary">location_on</span>
                                            <span>{{ $order->venue_name ?? 'Ballroom / Outdoor Venue' }} &bull; Order #{{ $order->order_number ?? 'TJ-'.substr($order->id, 0, 6) }}</span>
                                        </p>
                                    </div>
                                </div>

                                <div class="text-left sm:text-right">
                                    <p class="font-label-sm text-xs uppercase tracking-wider text-secondary font-semibold">Estimasi Nilai Kontrak</p>
                                    <p class="font-display-lg text-xl sm:text-2xl text-primary font-serif font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <!-- Card Specs Bento -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 rounded-xl bg-surface-container-low my-5 border border-outline-variant/20 text-xs">
                                <div class="space-y-1">
                                    <p class="font-label-sm text-[11px] uppercase tracking-wider text-secondary font-semibold">Tanggal Hari-H Acara</p>
                                    <div class="flex items-center gap-1.5 text-on-surface font-semibold text-sm">
                                        <span class="material-symbols-outlined text-[16px] text-primary">calendar_month</span>
                                        <span>{{ \Carbon\Carbon::parse($order->wedding_date)->format('d F Y') }}</span>
                                    </div>
                                    <p class="text-on-surface-variant text-[11px]">{{ $order->guest_count ?? 300 }} Tamu Undangan</p>
                                </div>

                                <div class="space-y-1">
                                    <p class="font-label-sm text-[11px] uppercase tracking-wider text-secondary font-semibold">Escrow &amp; Garansi DP</p>
                                    <div class="flex items-center gap-1.5 text-emerald-800 font-semibold text-sm">
                                        <span class="material-symbols-outlined text-[16px]">lock</span>
                                        <span>DP Rp {{ number_format($order->down_payment ?? ($order->total_price * 0.3), 0, ',', '.') }}</span>
                                    </div>
                                    <p class="text-emerald-700 text-[11px]">Terkunci aman di rekening bersama</p>
                                </div>

                                <div class="space-y-1">
                                    <p class="font-label-sm text-[11px] uppercase tracking-wider text-secondary font-semibold">Calon Pengantin &amp; Kontak</p>
                                    <div class="flex items-center gap-1.5 text-on-surface font-semibold text-sm truncate">
                                        <span class="material-symbols-outlined text-[16px] text-primary">person</span>
                                        <span>{{ $order->user?->name ?? $order->couple_name }}</span>
                                    </div>
                                    <p class="text-on-surface-variant text-[11px]">{{ $order->user?->phone ?? '0812-3456-7890' }}</p>
                                </div>
                            </div>

                            <!-- Progress Timeline Indicator -->
                            <div class="space-y-2 mb-6">
                                <div class="flex items-center justify-between text-[11px] text-on-surface-variant font-medium">
                                    <span class="text-primary font-bold">1. Reservasi Masuk</span>
                                    <span class="{{ in_array($order->status, ['confirmed', 'down_payment_paid', 'completed']) ? 'text-primary font-bold' : '' }}">2. DP Escrow</span>
                                    <span class="{{ in_array($order->status, ['confirmed', 'down_payment_paid', 'completed']) ? 'text-primary font-bold' : '' }}">3. Brief &amp; Moodboard</span>
                                    <span class="{{ $order->status === 'completed' ? 'text-primary font-bold' : '' }}">4. Hari-H &amp; Pencairan</span>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-surface-container overflow-hidden">
                                    @php
                                        $progressWidth = '25%';
                                        if (in_array($order->status, ['confirmed', 'down_payment_paid'])) $progressWidth = '75%';
                                        if ($order->status === 'completed') $progressWidth = '100%';
                                        if ($order->status === 'cancelled') $progressWidth = '0%';
                                    @endphp
                                    <div class="h-full bg-primary rounded-full transition-all duration-500" style="width: {{ $progressWidth }}"></div>
                                </div>
                            </div>

                            <!-- Interactive Action Buttons -->
                            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <button wire:click="openBriefModal({{ $order->id }})" type="button" 
                                            class="px-4 py-2 rounded-xl border border-outline-variant/40 bg-surface-container-low hover:bg-surface-container text-xs font-semibold text-on-surface flex items-center gap-1.5 transition-colors">
                                        <span class="material-symbols-outlined text-sm text-primary">description</span>
                                        <span>Lihat Moodboard &amp; Brief</span>
                                    </button>

                                    <a href="https://wa.me/6281234567890?text=Halo%20{{ urlencode($order->couple_name) }},%20kami%20dari%20tim%20vendor%20Temu%20Janji." target="_blank"
                                       class="px-4 py-2 rounded-xl border border-emerald-600/30 bg-emerald-500/10 hover:bg-emerald-500/20 text-xs font-semibold text-emerald-800 flex items-center gap-1.5 transition-colors">
                                        <span class="material-symbols-outlined text-sm text-emerald-700">chat</span>
                                        <span>WhatsApp Klien</span>
                                    </a>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    @if($order->status === 'pending')
                                        <button wire:click="rejectOrder({{ $order->id }})" type="button" 
                                                class="px-3.5 py-2 rounded-xl text-xs font-semibold text-red-700 hover:bg-red-50 transition-colors">
                                            Tolak
                                        </button>
                                        <button wire:click="acceptOrder({{ $order->id }})" type="button" 
                                                class="px-5 py-2 rounded-xl text-xs font-semibold bg-primary text-on-primary hover:bg-neutral-800 shadow-sm transition-all flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-sm">check</span>
                                            <span>Terima &amp; Kunci Jadwal</span>
                                        </button>
                                    @elseif(in_array($order->status, ['confirmed', 'down_payment_paid']))
                                        <button wire:click="markAsCompleted({{ $order->id }})" type="button" 
                                                class="px-5 py-2 rounded-xl text-xs font-semibold bg-emerald-700 text-white hover:bg-emerald-800 shadow-sm transition-all flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-sm">task_alt</span>
                                            <span>Tandai Selesai Acara</span>
                                        </button>
                                    @elseif($order->status === 'completed')
                                        <span class="px-4 py-1.5 rounded-xl bg-emerald-600/15 text-emerald-800 text-xs font-bold flex items-center gap-1">
                                            <span class="material-symbols-outlined text-sm">check_circle</span>
                                            <span>Dana Siap Dicairkan</span>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center rounded-2xl bg-surface-container-lowest border border-outline-variant/30 space-y-3">
                            <span class="material-symbols-outlined text-5xl text-outline-variant block">inbox</span>
                            <h3 class="font-serif font-bold text-lg text-on-surface">Tidak ada pesanan dalam kategori ini</h3>
                            <p class="text-xs text-on-surface-variant max-w-sm mx-auto">Semua pesanan baru yang masuk dari calon pengantin akan muncul di pipeline ini secara real-time.</p>
                            <button wire:click="setFilter('all')" class="mt-2 px-4 py-2 rounded-xl bg-secondary-container text-on-secondary-container text-xs font-semibold">
                                Tampilkan Semua Pesanan
                            </button>
                        </div>
                    @endforelse
                </div>

                <!-- Right Sidebar Widgets (4 cols) -->
                <div class="lg:col-span-4 space-y-6">
                    
                    <!-- WhatsApp Webhook Instant Alert Box -->
                    <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-600/10 flex items-center justify-center text-emerald-700">
                                <span class="material-symbols-outlined text-xl">mark_chat_read</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-on-surface">Notifikasi Kilat Vendor</h4>
                                <p class="text-[11px] text-emerald-700 font-semibold">WhatsApp Concierge Aktif</p>
                            </div>
                        </div>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Setiap calon pengantin mengunci tanggal dengan DP Escrow, tim Anda otomatis menerima pesan WhatsApp berisi nomor kontak pengantin, lokasi pesta, dan opsi paket.
                        </p>
                        <div class="pt-2 border-t border-outline-variant/20 flex items-center justify-between text-xs text-secondary font-medium">
                            <span>Status Gateway:</span>
                            <span class="text-emerald-700 font-semibold flex items-center gap-1">
                                <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                                Terhubung 100%
                            </span>
                        </div>
                    </div>

                    <!-- Digital Wedding Brief Guidelines -->
                    <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-xl">palette</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-on-surface">Digital Wedding Brief</h4>
                                <p class="text-[11px] text-secondary">Moodboard &amp; Kebutuhan Busana</p>
                            </div>
                        </div>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Format moodboard visual terstandardisasi. Klien dapat mengunggah referensi foto warna gaun, tata ruang, dan daftar lagu pengiring langsung di portal Temu Janji.
                        </p>
                        <div class="space-y-2 text-xs text-on-surface-variant">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm text-primary">check</span>
                                <span>Palet warna bunga &amp; dekor</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm text-primary">check</span>
                                <span>Ukuran busana &amp; jadwal fitting</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm text-primary">check</span>
                                <span>Daftar shot list fotografi wajib</span>
                            </div>
                        </div>
                    </div>

                    <!-- Escrow Protection Box -->
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-secondary-container/40 to-surface-container-high border border-secondary-container space-y-3">
                        <div class="flex items-center gap-2 text-primary font-bold text-sm">
                            <span class="material-symbols-outlined text-base">verified_user</span>
                            <span>Garansi Dana Pasti Cair</span>
                        </div>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Tidak ada risiko klien batal mendadak tanpa kompensasi. Jika terjadi pembatalan sepihak di bawah H-30, uang muka (DP) tetap cair ke rekening vendor sesuai klausul kontrak resmi.
                        </p>
                    </div>

                </div>

            </div>
        </section>
    </div>

    <!-- Brief Modal -->
    @if($selectedOrderForBrief)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-surface-container-lowest rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-5 border border-outline-variant/30 shadow-2xl relative">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant/30">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-primary">Digital Wedding Brief</span>
                        <h3 class="font-headline-sm text-xl font-serif font-bold text-on-surface">{{ $selectedOrderForBrief->couple_name }}</h3>
                    </div>
                    <button wire:click="closeBriefModal" class="p-2 text-on-surface-variant hover:text-on-surface rounded-full">
                        <span class="material-symbols-outlined text-xl">close</span>
                    </button>
                </div>

                <div class="space-y-3 text-xs text-on-surface-variant">
                    <div class="p-4 rounded-xl bg-surface-container-low space-y-2 border border-outline-variant/20">
                        <div class="flex justify-between">
                            <span class="font-semibold text-on-surface">Tanggal Acara:</span>
                            <span>{{ \Carbon\Carbon::parse($selectedOrderForBrief->wedding_date)->format('d F Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-semibold text-on-surface">Estimasi Tamu:</span>
                            <span>{{ $selectedOrderForBrief->guest_count ?? 300 }} Orang</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-semibold text-on-surface">Venue Acara:</span>
                            <span>{{ $selectedOrderForBrief->venue_name ?? 'Ballroom / Pavilion' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-semibold text-on-surface">Nilai Kontrak:</span>
                            <span class="font-bold text-primary">Rp {{ number_format($selectedOrderForBrief->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <span class="font-bold text-on-surface block">Catatan Khusus Klien:</span>
                        <p class="p-3 bg-surface-container-low rounded-xl text-on-surface leading-relaxed italic">
                            "Menginginkan tema pernikahan bernuansa puitis elegan dengan sentuhan dedaunan botanical, pencahayaan hangat romantis, dan jamuan prasmanan berstandar bintang lima."
                        </p>
                    </div>

                    <div class="space-y-1">
                        <span class="font-bold text-on-surface block">Moodboard Warna Terpilih:</span>
                        <div class="flex items-center gap-3 pt-1">
                            <div class="flex items-center gap-1.5"><span class="w-5 h-5 rounded-full bg-[#fbf3e5] border border-outline-variant"></span><span>Ivory</span></div>
                            <div class="flex items-center gap-1.5"><span class="w-5 h-5 rounded-full bg-[#ebdec6] border border-outline-variant"></span><span>Champagne</span></div>
                            <div class="flex items-center gap-1.5"><span class="w-5 h-5 rounded-full bg-[#665e4b] border border-outline-variant"></span><span>Warm Earth</span></div>
                            <div class="flex items-center gap-1.5"><span class="w-5 h-5 rounded-full bg-[#725b38] border border-outline-variant"></span><span>Gold Bronze</span></div>
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-outline-variant/30">
                    <button wire:click="closeBriefModal" class="px-5 py-2.5 rounded-xl border border-outline-variant/40 text-xs font-semibold text-on-surface hover:bg-surface-container">
                        Tutup
                    </button>
                    <a href="https://wa.me/6281234567890?text=Halo%20{{ urlencode($selectedOrderForBrief->couple_name) }}" target="_blank"
                       class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 transition-colors flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm">chat</span>
                        <span>Hubungi via WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

