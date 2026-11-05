<div class="flex flex-col w-full text-primary selection:bg-secondary-container selection:text-on-secondary-fixed">
    <!-- 1. HERO SECTION -->
    <section class="w-full bg-surface-container-lowest py-16 lg:py-24 px-6 lg:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <!-- Left Column: Copy & Interactivity -->
            <div class="lg:col-span-7 flex flex-col items-start space-y-6">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-surface-container-low text-primary text-label-sm font-label-sm border border-secondary-container/80 shadow-sm">
                    <span class="material-symbols-outlined text-[15px] text-secondary">auto_awesome</span>
                    <span>Platform Rekomendasi Vendor Berbasis AI</span>
                </div>

                <!-- Headline -->
                <h1 class="font-headline-lg text-headline-lg lg:text-display-lg text-primary tracking-tight leading-[1.15] font-serif">
                    Rancang Hari Bahagiamu, <span class="italic font-normal">Sesuai Anggaran.</span>
                </h1>

                <!-- Subtext -->
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl leading-relaxed">
                    Masukkan budget dan impianmu. AI kami menyusun paket pernikahan terbaik dari vendor pilihan, tanpa melampaui batas realitas.
                </p>

                <!-- Quick Budget Interactive Teaser -->
                <form wire:submit="startAiPlanner" class="w-full max-w-xl p-4 sm:p-5 rounded-2xl bg-surface-container-low border border-secondary-container/70 shadow-sm mt-2">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
                        <div class="flex-1">
                            <label class="block font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-1" for="budget-quick">
                                Perkiraan Anggaran Pernikahan
                            </label>
                            <div class="flex items-center gap-2 text-primary font-headline-sm text-headline-sm font-medium">
                                <span class="text-secondary font-body-md text-body-md">Rp</span>
                                <input wire:model.live.debounce.300ms="quickBudget" 
                                       class="w-full bg-transparent focus:outline-none font-headline-sm text-headline-sm text-primary tracking-wide placeholder-secondary font-serif" 
                                       id="budget-quick" 
                                       type="number" 
                                       step="1000000">
                            </div>
                            <span class="text-xs text-secondary">
                                Terbaca: Rp {{ number_format((float)$quickBudget, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 shrink-0 border-t sm:border-t-0 sm:border-l border-secondary-container/80 pt-3 sm:pt-0 sm:pl-4">
                            <button type="button" wire:click="$set('quickBudget', 50000000)" class="px-2.5 py-1 text-label-sm font-label-sm rounded-lg {{ $quickBudget == 50000000 ? 'bg-primary text-on-primary' : 'bg-surface-container hover:bg-secondary-container text-primary' }} transition-colors">50 Jt</button>
                            <button type="button" wire:click="$set('quickBudget', 80000000)" class="px-2.5 py-1 text-label-sm font-label-sm rounded-lg {{ $quickBudget == 80000000 ? 'bg-primary text-on-primary' : 'bg-surface-container hover:bg-secondary-container text-primary' }} transition-colors">80 Jt</button>
                            <button type="button" wire:click="$set('quickBudget', 150000000)" class="px-2.5 py-1 text-label-sm font-label-sm rounded-lg {{ $quickBudget == 150000000 ? 'bg-primary text-on-primary' : 'bg-surface-container hover:bg-secondary-container text-primary' }} transition-colors">150 Jt</button>
                        </div>
                    </div>
                </form>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <button wire:click="startAiPlanner" class="inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full bg-primary text-on-primary font-label-md text-label-md hover:bg-neutral-800 transition-all shadow-md group">
                        <span>Coba AI Planner</span>
                        <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                    </button>
                    <a class="inline-flex items-center justify-center px-7 py-4 rounded-full border border-primary text-primary font-label-md text-label-md hover:bg-surface-container-low transition-colors" href="#cara-kerja">
                        Lihat Cara Kerja
                    </a>
                </div>

                <!-- Social Proof -->
                <div class="flex items-center gap-3 pt-3 text-on-surface-variant font-body-sm text-body-sm">
                    <div class="flex -space-x-2">
                        <div class="w-7 h-7 rounded-full bg-secondary-container border-2 border-surface-container-lowest flex items-center justify-center text-[10px] font-bold text-on-secondary-container">TJ</div>
                        <div class="w-7 h-7 rounded-full bg-surface-container-high border-2 border-surface-container-lowest flex items-center justify-center text-[10px] font-bold text-primary">AN</div>
                        <div class="w-7 h-7 rounded-full bg-primary border-2 border-surface-container-lowest flex items-center justify-center text-[10px] font-bold text-on-primary">RA</div>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="flex text-amber-600">
                            <span class="material-symbols-outlined text-[16px] fill-1">star</span>
                        </div>
                        <span>Dipercaya lebih dari <strong>1.200+ calon pengantin</strong> di Indonesia</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Visual Arch with Overlaid Metric -->
            <div class="lg:col-span-5 relative flex justify-center lg:justify-end">
                <!-- Architectural Arch Frame -->
                <div class="relative w-full max-w-md aspect-[4/5] rounded-t-full rounded-b-2xl overflow-hidden shadow-2xl bg-surface-container-low p-2 border border-secondary-container/90">
                    <div class="w-full h-full rounded-t-full rounded-b-xl overflow-hidden relative group">
                        <img alt="Serene Wedding Floral Arch in Tuscany" 
                             class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700" 
                             src="{{ asset('images/hero-wedding.png') }}"
                             onerror="this.src='https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=80'">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                        
                        <!-- Floating Badge on Arch -->
                        <div class="absolute bottom-6 left-6 right-6 p-4 rounded-xl bg-surface-container-lowest/90 backdrop-blur-md border border-white/60 shadow-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-secondary">Paket Rekomendasi Hari Ini</span>
                                    <p class="font-headline-sm text-sm md:text-base font-semibold text-primary font-serif">Harmoni Fine Dining & Garden</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container text-xs font-semibold">
                                    Hemat 18%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. TRUST STRIP -->
    <section class="w-full bg-surface-container-low border-y border-secondary-container/70 py-10 px-6 lg:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-secondary-container/80 gap-6 md:gap-0">
            <!-- Metric 1 -->
            <div class="flex flex-col items-start md:items-center text-left md:text-center px-4 sm:px-8 py-3">
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="material-symbols-outlined text-primary text-[22px]">verified</span>
                    <h2 class="font-headline-sm text-headline-sm font-semibold text-primary font-serif">100+ Vendor Terverifikasi</h2>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant max-w-xs">
                    Melewati uji portofolio, legalitas, dan standar kualitas kurasi editorial ketat.
                </p>
            </div>
            <!-- Metric 2 -->
            <div class="flex flex-col items-start md:items-center text-left md:text-center px-4 sm:px-8 py-3">
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="material-symbols-outlined text-primary text-[22px]">account_balance_wallet</span>
                    <h2 class="font-headline-sm text-headline-sm font-semibold text-primary font-serif">100% Sesuai Budget</h2>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant max-w-xs">
                    Rekomendasi terstruktur transparan tanpa inflasi harga tersembunyi.
                </p>
            </div>
            <!-- Metric 3 -->
            <div class="flex flex-col items-start md:items-center text-left md:text-center px-4 sm:px-8 py-3">
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="material-symbols-outlined text-primary text-[22px]">shield</span>
                    <h2 class="font-headline-sm text-headline-sm font-semibold text-primary font-serif">Pembayaran Aman</h2>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant max-w-xs">
                    Sistem proteksi escrow dan kepastian garansi jadwal pernikahan Anda.
                </p>
            </div>
        </div>
    </section>

    <!-- 3. CARA KERJA SECTION -->
    <section class="w-full bg-surface-container-lowest py-20 lg:py-28 px-6 lg:px-12" id="cara-kerja">
        <div class="max-w-7xl mx-auto flex flex-col items-center">
            <!-- Section Header -->
            <div class="text-center max-w-2xl mb-16">
                <span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary block mb-2 font-semibold">LANGKAH MUDAH</span>
                <h2 class="font-headline-lg text-headline-lg text-primary tracking-tight mb-4 font-serif">
                    Tiga Langkah Menuju Hari Impian
                </h2>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    Dirancang untuk menghilangkan kebingungan dalam menyeleksi ratusan penawaran secara manual.
                </p>
            </div>

            <!-- 3 Steps Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full">
                <!-- Step 1 -->
                <div class="relative bg-surface-container-low/70 border border-secondary-container/80 rounded-2xl p-8 hover:shadow-lg transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="flex items-center justify-between mb-8">
                            <span class="font-headline-sm text-headline-sm font-bold text-secondary font-serif">01</span>
                            <div class="w-12 h-12 rounded-full bg-surface-container-lowest border border-secondary-container flex items-center justify-center text-primary shadow-sm group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[24px]">tune</span>
                            </div>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-3 font-serif">Masukkan Budget & Preferensi</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Tentukan batas anggaran total, perkiraan jumlah tamu, lokasi impian, serta konsep pernikahan (Modern Minimalist, Tradisional, Rustic, atau Classic Elegance).
                        </p>
                    </div>
                    <div class="mt-8 pt-4 border-t border-secondary-container/50 flex items-center text-label-sm font-label-sm text-secondary">
                        <span>Estimasi input: 90 detik</span>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative bg-surface-container-low/70 border border-secondary-container/80 rounded-2xl p-8 hover:shadow-lg transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="flex items-center justify-between mb-8">
                            <span class="font-headline-sm text-headline-sm font-bold text-secondary font-serif">02</span>
                            <div class="w-12 h-12 rounded-full bg-surface-container-lowest border border-secondary-container flex items-center justify-center text-primary shadow-sm group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[24px]">psychology</span>
                            </div>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-3 font-serif">AI Menyusun Paket Terbaik</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Algoritma cerdas kami memadukan vendor terverifikasi secara harmonis, membagi alokasi biaya per kategori secara proporsional, dan menyajikan opsi alternatif.
                        </p>
                    </div>
                    <div class="mt-8 pt-4 border-t border-secondary-container/50 flex items-center text-label-sm font-label-sm text-secondary">
                        <span>Hasil instan & terperinci</span>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative bg-surface-container-low/70 border border-secondary-container/80 rounded-2xl p-8 hover:shadow-lg transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="flex items-center justify-between mb-8">
                            <span class="font-headline-sm text-headline-sm font-bold text-secondary font-serif">03</span>
                            <div class="w-12 h-12 rounded-full bg-surface-container-lowest border border-secondary-container flex items-center justify-center text-primary shadow-sm group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[24px]">verified_user</span>
                            </div>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-3 font-serif">Pesan & Kunci Tanggal Aman</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Konsultasikan jadwal langsung dengan tim vendor, konfirmasi paket akhir, dan selesaikan transaksi dengan garansi proteksi dana hingga hari H terlaksana.
                        </p>
                    </div>
                    <div class="mt-8 pt-4 border-t border-secondary-container/50 flex items-center text-label-sm font-label-sm text-secondary">
                        <span>Garansi resmi Temu Janji</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CURATED VENDOR SHOWCASE -->
    <section class="w-full bg-surface-container-lowest py-16 px-6 lg:px-12 border-t border-secondary-container/60">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div>
                    <span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary block mb-2 font-semibold">KURASI PILIHAN</span>
                    <h2 class="font-headline-lg text-headline-lg text-primary tracking-tight font-serif">
                        Vendor Unggulan Minggu Ini
                    </h2>
                </div>
                <a href="{{ route('vendor.catalog') }}" class="inline-flex items-center gap-2 text-primary font-label-md text-label-md hover:underline underline-offset-4">
                    <span>Lihat Semua Vendor</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredVendors as $vendor)
                    <div class="bg-surface-container-low/70 border border-secondary-container/80 rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <div class="relative aspect-[16/10] overflow-hidden">
                                <img src="{{ $vendor->image_url }}" alt="{{ $vendor->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-xs font-semibold text-primary">
                                    {{ $vendor->category }}
                                </span>
                                @if($vendor->badge)
                                    <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-primary text-on-primary text-xs font-semibold">
                                        {{ $vendor->badge }}
                                    </span>
                                @endif
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-1.5 text-xs text-secondary mb-2">
                                    <span class="material-symbols-outlined text-[16px] text-amber-600 fill-1">star</span>
                                    <span class="font-semibold text-primary">{{ number_format($vendor->rating, 1) }}</span>
                                    <span>({{ $vendor->reviews_count }} Ulasan)</span>
                                    <span>•</span>
                                    <span>{{ $vendor->city }}</span>
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-primary mb-2 font-serif group-hover:text-secondary transition-colors">
                                    {{ $vendor->name }}
                                </h3>
                                <p class="text-xs text-on-surface-variant line-clamp-2 leading-relaxed mb-4">
                                    {{ $vendor->description }}
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-3 border-t border-secondary-container/40 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] uppercase tracking-wider text-secondary block font-medium">Mulai Dari</span>
                                <span class="font-headline-sm text-lg font-bold text-primary font-serif">{{ $vendor->formatted_price }}</span>
                            </div>
                            <a href="{{ route('vendor.detail', $vendor->slug) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 transition-colors">
                                Detail Layanan
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. KATEGORI LAYANAN SECTION -->
    <section class="w-full bg-surface-container-low py-20 lg:py-28 px-6 lg:px-12 border-t border-secondary-container/60">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16">
                <div>
                    <span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary block mb-2 font-semibold">PILIHAN VENDOR</span>
                    <h2 class="font-headline-lg text-headline-lg text-primary tracking-tight font-serif">
                        Eksplorasi Kategori Layanan
                    </h2>
                </div>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-md">
                    Kurasi vendor unggulan dari berbagai bidang profesional yang siap mewujudkan momen sakral Anda secara paripurna.
                </p>
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Category 1: Venue -->
                <a href="{{ route('vendor.catalog', ['category' => 'Venue']) }}" class="group bg-surface-container-lowest rounded-2xl p-7 border border-secondary-container/80 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-11 h-11 rounded-xl bg-surface-container-low flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[22px]">apartment</span>
                            </div>
                            <span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-surface-container text-secondary font-medium">80+ Pilihan</span>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-2 font-serif">Venue & Gedung</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Ballroom mewah, taman outdoor estetik, villa privat di Bali hingga heritage pavilion di Yogyakarta.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-secondary-container/40 flex items-center justify-between">
                        <span class="font-label-md text-label-md text-primary group-hover:underline underline-offset-4">Lihat Vendor</span>
                        <span class="material-symbols-outlined text-primary text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </div>
                </a>

                <!-- Category 2: Catering -->
                <a href="{{ route('vendor.catalog', ['category' => 'Katering']) }}" class="group bg-surface-container-lowest rounded-2xl p-7 border border-secondary-container/80 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-11 h-11 rounded-xl bg-surface-container-low flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[22px]">restaurant</span>
                            </div>
                            <span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-surface-container text-secondary font-medium">45+ Dapur</span>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-2 font-serif">Katering & Perjamuan</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Sajian prasmanan nusantara autentik, hidangan fusi internasional, food stall modern, hingga pastry eksklusif.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-secondary-container/40 flex items-center justify-between">
                        <span class="font-label-md text-label-md text-primary group-hover:underline underline-offset-4">Lihat Vendor</span>
                        <span class="material-symbols-outlined text-primary text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </div>
                </a>

                <!-- Category 3: Decor -->
                <a href="{{ route('vendor.catalog', ['category' => 'Dekorasi']) }}" class="group bg-surface-container-lowest rounded-2xl p-7 border border-secondary-container/80 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-11 h-11 rounded-xl bg-surface-container-low flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[22px]">local_florist</span>
                            </div>
                            <span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-surface-container text-secondary font-medium">60+ Desainer</span>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-2 font-serif">Dekorasi & Florist</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Instalasi pelaminan memukau, lorong bunga segar, tata pencahayaan hangat, dan konsep tematik personal.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-secondary-container/40 flex items-center justify-between">
                        <span class="font-label-md text-label-md text-primary group-hover:underline underline-offset-4">Lihat Vendor</span>
                        <span class="material-symbols-outlined text-primary text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </div>
                </a>

                <!-- Category 4: Documentation -->
                <a href="{{ route('vendor.catalog', ['category' => 'Fotografi']) }}" class="group bg-surface-container-lowest rounded-2xl p-7 border border-secondary-container/80 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-11 h-11 rounded-xl bg-surface-container-low flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[22px]">photo_camera</span>
                            </div>
                            <span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-surface-container text-secondary font-medium">50+ Studio</span>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-2 font-serif">Foto & Sinematografi</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Pengabadi momen dengan gaya dokumenter emosional, editorial high-fashion, drone capture, dan album cetak premium.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-secondary-container/40 flex items-center justify-between">
                        <span class="font-label-md text-label-md text-primary group-hover:underline underline-offset-4">Lihat Vendor</span>
                        <span class="material-symbols-outlined text-primary text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </div>
                </a>

                <!-- Category 5: Makeup & Attire -->
                <a href="{{ route('vendor.catalog', ['category' => 'Gaun & Rias']) }}" class="group bg-surface-container-lowest rounded-2xl p-7 border border-secondary-container/80 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-11 h-11 rounded-xl bg-surface-container-low flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[22px]">styler</span>
                            </div>
                            <span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-surface-container text-secondary font-medium">70+ MUA & Desainer</span>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-2 font-serif">Rias & Busana Pengantin</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            MUA profesional bertalenta, kebaya adat nusantara penuh detail, gaun bridal modern, dan setelan jas groom.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-secondary-container/40 flex items-center justify-between">
                        <span class="font-label-md text-label-md text-primary group-hover:underline underline-offset-4">Lihat Vendor</span>
                        <span class="material-symbols-outlined text-primary text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </div>
                </a>

                <!-- Category 6: Entertainment & MC -->
                <a href="{{ route('vendor.catalog', ['category' => 'Musik & MC']) }}" class="group bg-surface-container-lowest rounded-2xl p-7 border border-secondary-container/80 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-11 h-11 rounded-xl bg-surface-container-low flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[22px]">music_note</span>
                            </div>
                            <span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-surface-container text-secondary font-medium">35+ Penampil</span>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-2 font-serif">Musik & Pemandu Acara</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Ensemble akustik romantis, orkestra pernikahan, sound engineer berpengalaman, dan Master of Ceremony berkarisma.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-secondary-container/40 flex items-center justify-between">
                        <span class="font-label-md text-label-md text-primary group-hover:underline underline-offset-4">Lihat Vendor</span>
                        <span class="material-symbols-outlined text-primary text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- 5. BRAND STATEMENT SECTION -->
    <section class="w-full bg-surface-container-high py-24 lg:py-32 px-6 lg:px-12 relative overflow-hidden border-t border-secondary-container/80 text-center">
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-secondary-container/30 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-secondary-container/30 blur-3xl pointer-events-none"></div>
        <div class="max-w-4xl mx-auto flex flex-col items-center relative z-10">
            <!-- Monogram Emblem -->
            <div class="w-14 h-14 mb-8 flex items-center justify-center">
                <img alt="Temu Janji Monogram" class="w-full h-full object-contain filter drop-shadow-sm" src="{{ asset('images/logo.png') }}" onerror="this.src='https://lh3.googleusercontent.com/aida-public/AB6AXuBIRXiDwkl_QP2sH8frQ9bEIT3aaHZL_c4TVvk0OjdNxKmYChgPmtfuSd_ZAKNYqZDzcNoxVpgvnBnMW0R40q8puDkJmmxtUVPyyR6hn4NAOCgZuzrEGr3JsH6YQf178um6wgLSBpI_EV3PQ3VchpQEtH1NcyKeZPRYQFMlsyq3K6hZbuM2XBhIZKk2PwD9ALqN35BeqkwQzstINQr9yCN17XL1oVUI8edfLwB7V3sDzxTfXGL8eaI44A'">
            </div>
            <!-- Pull Quote -->
            <blockquote class="font-headline-lg text-headline-lg lg:text-3xl text-primary font-normal italic leading-relaxed md:leading-[1.4] mb-8 font-serif">
                “Sebuah janji sakral berhak dirayakan dengan penuh ketenangan. Kami hadir menjaga keharmonisan mimpi dan realitas anggaranmu.”
            </blockquote>
            <!-- Divider line -->
            <div class="w-16 h-px bg-secondary-container/90 mb-6"></div>
            <!-- Attribution -->
            <p class="font-label-md text-label-md tracking-widest uppercase text-secondary font-semibold">
                Temu Janji — Menyatukan Hati, Menjaga Janji
            </p>
        </div>
    </section>

    <!-- 6. FINAL CTA BANNER SECTION -->
    <section class="w-full bg-surface-container-lowest py-20 lg:py-28 px-6 lg:px-12">
        <div class="max-w-5xl mx-auto bg-surface-container-low border border-secondary-container/90 rounded-3xl p-10 sm:p-14 lg:p-20 text-center shadow-lg relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-surface-container-lowest/40 via-transparent to-surface-container-high/30 pointer-events-none"></div>
            <div class="relative z-10 flex flex-col items-center">
                <span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-3 font-semibold">MULAI HARI INI</span>
                <h2 class="font-headline-lg text-headline-lg text-primary tracking-tight max-w-2xl mb-4 font-serif">
                    Mulai Rencanakan Pernikahanmu Sekarang
                </h2>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-xl leading-relaxed mb-8">
                    Dapatkan simulasi paket vendor lengkap gratis dalam waktu kurang dari 2 menit. Wujudkan hari bahagiamu tanpa rasa cemas berlebih.
                </p>
                <!-- CTA Button -->
                <a href="{{ route('ai-planner') }}" class="inline-flex items-center gap-3 px-10 py-4 rounded-full bg-primary text-on-primary font-label-md text-label-md hover:bg-neutral-800 transition-all shadow-md hover:shadow-lg group">
                    <span>Coba AI Planner Gratis</span>
                    <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
                <!-- Reassurance list -->
                <div class="mt-8 flex flex-wrap items-center justify-center gap-4 sm:gap-8 text-on-surface-variant font-body-sm text-body-sm">
                    <div class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-primary text-[16px]">check</span>
                        <span>Tanpa Biaya Pendaftaran</span>
                    </div>
                    <span class="hidden sm:inline text-secondary-container">•</span>
                    <div class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-primary text-[16px]">check</span>
                        <span>Rekomendasi Instan</span>
                    </div>
                    <span class="hidden sm:inline text-secondary-container">•</span>
                    <div class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-primary text-[16px]">check</span>
                        <span>100% Transparan</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. MITRA & VENDOR PARTNERSHIP CTA BANNER -->
    <section class="w-full bg-[#fcf9f2] py-16 px-6 lg:px-12 border-t border-secondary-container/60">
        <div class="max-w-7xl mx-auto rounded-3xl p-8 sm:p-12 lg:p-16 bg-surface-container-low border border-outline-variant/30 relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-10 shadow-sm">
            <div class="max-w-2xl space-y-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-container text-on-secondary-container">
                    <span class="material-symbols-outlined text-sm text-primary">handshake</span>
                    <span class="font-label-sm text-xs uppercase tracking-widest font-semibold">Kemitraan Vendor Terpercaya</span>
                </div>
                <h2 class="font-display-lg text-2xl sm:text-3xl lg:text-4xl text-on-surface font-serif tracking-tight">
                    Tumbuhkan Usaha Pernikahan Anda Bersama Mitra Temu Janji
                </h2>
                <p class="font-body-md text-on-surface-variant leading-relaxed">
                    Dapatkan calon pengantin terverifikasi setiap hari. Atur katalog layanan, proteksi pembayaran uang muka dengan sistem Escrow otomatis, dan kelola ketersediaan jadwal tanpa resiko bentrok jadwal.
                </p>
                <div class="flex flex-wrap items-center gap-6 pt-2 text-sm text-on-surface-variant font-medium">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-emerald-600 text-lg">verified</span>
                        <span>Garansi Escrow Resmi</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-emerald-600 text-lg">calendar_month</span>
                        <span>Kalender Anti Double-Booking</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-emerald-600 text-lg">receipt_long</span>
                        <span>Faktur & Pencairan Cepat</span>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row lg:flex-col gap-3 shrink-0 w-full lg:w-auto">
                <a href="{{ route('mitra.dashboard') }}" class="px-8 py-3.5 rounded-xl bg-primary text-on-primary font-semibold text-center hover:bg-neutral-800 transition-all shadow-md flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-sm">storefront</span>
                    <span>Masuk Portal Mitra</span>
                </a>
                <a href="{{ route('mitra.langganan') }}" class="px-8 py-3.5 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-on-surface font-semibold text-center hover:bg-surface-container transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-sm">loyalty</span>
                    <span>Lihat Paket Kemitraan</span>
                </a>
            </div>
        </div>
    </section>
</div>
