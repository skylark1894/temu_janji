<div class="flex flex-col w-full text-on-surface">
    <!-- Editorial Top Space & Header Section -->
    <section class="w-full max-w-7xl mx-auto px-6 lg:px-12 pt-10 pb-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-8">
            <div>
                <!-- Breadcrumb -->
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-3">
                    <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
                    <span class="text-secondary/60">/</span>
                    <span class="text-primary font-medium">AI Planner</span>
                </nav>
                <!-- Large Editorial Headline -->
                <h1 class="font-headline-lg text-headline-lg tracking-tight text-primary font-serif">
                    AI Wedding Planner
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant mt-2 max-w-xl">
                    Ceritakan impianmu, kami susun paket terbaik sesuai anggaran dengan presisi kurasi editorial.
                </p>
            </div>
            <!-- Real-time Verification Badge -->
            <div class="inline-flex items-center gap-2 self-start md:self-auto px-4 py-2 rounded-full bg-surface-container-low text-primary shadow-sm border border-secondary-container/80">
                <span class="material-symbols-outlined text-base text-amber-600 fill-1">bolt</span>
                <span class="font-label-sm text-label-sm tracking-wide font-medium">Rekomendasi Terverifikasi Real-Time</span>
            </div>
        </div>
    </section>

    <!-- Main Planner Two-Column Grid -->
    <section class="w-full max-w-7xl mx-auto px-6 lg:px-12 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            <!-- KOLOM KIRI: Form Input Planner -->
            <div class="lg:col-span-5 bg-surface-container rounded-2xl p-6 lg:p-8 shadow-sm flex flex-col gap-6 border border-secondary-container/70">
                <!-- Card Header -->
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-primary inline-block"></span>
                            <h2 class="font-headline-sm text-headline-sm text-primary font-serif">Parameter Anggaran & Impian</h2>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                            Atur preferensi Anda untuk kalkulasi vendor yang terkurasi presisi.
                        </p>
                    </div>
                    <img alt="Temu Janji Monogram" class="w-9 h-auto object-contain opacity-40 shrink-0" src="{{ asset('images/logo.png') }}" onerror="this.src='https://lh3.googleusercontent.com/aida-public/AB6AXuBIRXiDwkl_QP2sH8frQ9bEIT3aaHZL_c4TVvk0OjdNxKmYChgPmtfuSd_ZAKNYqZDzcNoxVpgvnBnMW0R40q8puDkJmmxtUVPyyR6hn4NAOCgZuzrEGr3JsH6YQf178um6wgLSBpI_EV3PQ3VchpQEtH1NcyKeZPRYQFMlsyq3K6hZbuM2XBhIZKk2PwD9ALqN35BeqkwQzstINQr9yCN17XL1oVUI8edfLwB7V3sDzxTfXGL8eaI44A'">
                </div>

                <!-- Budget Pernikahan Input & Interactive Slider -->
                <div class="bg-surface-container-lowest p-5 rounded-xl shadow-sm border border-secondary-container/60">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-label-md text-label-md text-primary font-medium">Target Anggaran Total</span>
                        <span class="font-label-sm text-label-sm text-secondary">Fleksibel ± 5%</span>
                    </div>
                    <div class="flex items-baseline gap-2 my-2">
                        <span class="font-headline-md text-headline-md text-primary font-bold">Rp</span>
                        <span class="font-display-lg text-3xl md:text-4xl font-headline-lg text-primary tracking-tight font-serif">
                            {{ number_format((float)$targetBudget, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Slider Tracker Container -->
                    <div class="relative w-full py-4">
                        <input type="range" 
                               wire:model.live.debounce.150ms="targetBudget"
                               min="40000000" 
                               max="250000000" 
                               step="5000000"
                               class="w-full accent-primary bg-surface-container-high h-2 rounded-full cursor-pointer appearance-none focus:outline-none">
                        <div class="flex justify-between items-center text-secondary font-label-sm text-label-sm mt-2">
                            <span>Rp 40 Jt</span>
                            <span class="text-primary font-semibold">Paling Populer: Rp 80 - 150 Jt</span>
                            <span>Rp 250 Jt+</span>
                        </div>
                    </div>

                    <!-- Quick Preset Chips -->
                    <div class="flex flex-wrap gap-2 pt-2">
                        <button type="button" wire:click="setBudget(50000000)" class="px-3 py-1.5 rounded-lg {{ $targetBudget == 50000000 ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container text-primary hover:bg-surface-container-high' }} font-label-sm text-label-sm transition-colors">
                            50 Jt
                        </button>
                        <button type="button" wire:click="setBudget(80000000)" class="px-3 py-1.5 rounded-lg {{ $targetBudget == 80000000 ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container text-primary hover:bg-surface-container-high' }} font-label-sm text-label-sm transition-colors">
                            80 Jt
                        </button>
                        <button type="button" wire:click="setBudget(120000000)" class="px-3 py-1.5 rounded-lg {{ $targetBudget == 120000000 ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container text-primary hover:bg-surface-container-high' }} font-label-sm text-label-sm transition-colors">
                            120 Jt
                        </button>
                        <button type="button" wire:click="setBudget(200000000)" class="px-3 py-1.5 rounded-lg {{ $targetBudget == 200000000 ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container text-primary hover:bg-surface-container-high' }} font-label-sm text-label-sm transition-colors">
                            200 Jt+
                        </button>
                    </div>
                </div>

                <!-- 2-Column Row: Tamu & Kota -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Jumlah Tamu -->
                    <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-secondary-container/60">
                        <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2 font-semibold">Jumlah Tamu</label>
                        <div class="flex items-center justify-between">
                            <input type="number" wire:model.live.debounce.300ms="guestCount" class="w-24 bg-transparent font-headline-sm text-headline-sm text-primary font-serif border-b border-secondary/40 focus:outline-none focus:border-primary">
                            <span class="font-body-sm text-body-sm text-secondary">Tamu Undangan</span>
                        </div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant mt-1.5">± {{ round($guestCount / 2) }} kartu undangan</p>
                    </div>

                    <!-- Kota Acara -->
                    <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-secondary-container/60">
                        <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2 font-semibold">Kota Lokasi</label>
                        <div class="relative">
                            <select wire:model.live="city" class="w-full bg-transparent font-headline-sm text-body-md text-primary appearance-none focus:outline-none cursor-pointer pr-6">
                                <option value="jkt">Jakarta Selatan & Sekitar</option>
                                <option value="bdg">Bandung & Lembang</option>
                                <option value="bali">Bali Sanctuary</option>
                                <option value="jog">Yogyakarta Heritage</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-0 top-1/2 -translate-y-1/2 text-primary pointer-events-none text-xl">expand_more</span>
                        </div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant mt-1.5">Venue & vendor lokal siap</p>
                    </div>
                </div>

                <!-- Tanggal Acara -->
                <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-secondary-container/60">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-semibold">Perkiraan Tanggal Pernikahan</label>
                        <span class="material-symbols-outlined text-primary text-lg">calendar_today</span>
                    </div>
                    <div class="flex items-center justify-between py-1">
                        <input type="date" wire:model.live="eventDate" class="bg-transparent font-headline-sm text-headline-sm text-primary font-serif focus:outline-none">
                        <span class="px-2.5 py-1 bg-surface-container rounded font-label-sm text-label-sm text-primary">Slot Tersedia</span>
                    </div>
                </div>

                <!-- Nuansa & Karakter Acara -->
                <div>
                    <label class="block font-label-sm text-label-sm text-primary uppercase tracking-wider mb-2.5 font-semibold">Nuansa & Konsep Acara</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['Rustic', 'Outdoor Garden', 'Modern Minimalist', 'Tradisional Elegan', 'Classic Ballroom'] as $theme)
                            <button type="button" 
                                    wire:click="toggleTheme('{{ $theme }}')" 
                                    class="px-4 py-2 rounded-full font-label-sm text-label-sm transition-all shadow-sm {{ $selectedTheme === $theme ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container-lowest text-on-surface hover:bg-surface-container-high' }}">
                                {{ $theme }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Story / Concept Textarea -->
                <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-secondary-container/60">
                    <div class="flex items-center justify-between mb-2">
                        <label class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-semibold">Ceritakan Pernikahan Impianmu</label>
                        <span class="font-label-sm text-label-sm text-secondary font-medium">AI Custom Prompt</span>
                    </div>
                    <textarea wire:model="conceptNotes" 
                              rows="3" 
                              class="w-full bg-surface-container/40 p-3 rounded-lg font-body-sm text-body-sm text-primary placeholder:text-on-surface-variant/70 focus:outline-none focus:bg-surface-container/70 resize-none transition-colors border border-secondary-container/40" 
                              placeholder="Contoh: tema rustic outdoor yang asri, katering prasmanan nusantara modern, alunan live acoustic music..."></textarea>
                </div>

                <!-- AI Consultant Chat Widget in Planner -->
                <div class="bg-surface-container-lowest p-5 rounded-xl shadow-sm border border-secondary-container/60">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="material-symbols-outlined text-primary text-xl">smart_toy</span>
                        <h3 class="font-label-md text-label-md text-primary font-semibold">Tanya AI Planner Langsung</h3>
                    </div>

                    @if(count($aiAnswers) > 0)
                        <div class="space-y-3 mb-4 max-h-48 overflow-y-auto pr-1">
                            @foreach($aiAnswers as $ans)
                                <div class="bg-surface-container-low p-3 rounded-lg text-xs space-y-1">
                                    <p class="font-semibold text-primary">Anda: "{{ $ans['question'] }}"</p>
                                    <p class="text-on-surface-variant leading-relaxed">AI: {{ $ans['answer'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <form wire:submit="askAiPlanner" class="flex items-center gap-2">
                        <input type="text" 
                               wire:model="aiQuestion" 
                               placeholder="Tanya tips hemat, menu katering, venue..." 
                               class="flex-1 bg-surface-container/50 px-3 py-2 rounded-lg text-xs text-primary focus:outline-none focus:ring-1 focus:ring-primary border border-secondary-container/50">
                        <button type="submit" class="px-3 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 transition-colors shrink-0">
                            Kirim
                        </button>
                    </form>
                </div>
            </div>

            <!-- KOLOM KANAN: 3 Skenario Paket Terkurasi -->
            <div class="lg:col-span-7 flex flex-col gap-6">

                <!-- Real-Time Sync Status Banner -->
                <div class="bg-surface-container-low border border-secondary-container/80 rounded-xl px-5 py-3.5 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-secondary text-lg">sync</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">
                            AI menyinkronkan slot tanggal dengan <strong>{{ $this->getCityName() }}</strong> untuk {{ $guestCount }} tamu...
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-secondary font-medium">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                        <span>Slot Siap</span>
                    </div>
                </div>

                <!-- 1. PAKET HEMAT -->
                <div class="bg-surface-container-lowest rounded-2xl p-6 lg:p-7 shadow-sm border border-secondary-container/80 transition-all hover:shadow-md">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-4">
                        <div>
                            <span class="px-3 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-primary font-medium uppercase tracking-wider inline-block mb-2">
                                {{ $packages['hemat']['badge'] }}
                            </span>
                            <h3 class="font-headline-md text-headline-md text-primary font-serif">{{ $packages['hemat']['name'] }}</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">{{ $packages['hemat']['desc'] }}</p>
                        </div>
                        <div class="text-left sm:text-right">
                            <span class="font-headline-lg text-2xl md:text-3xl font-semibold text-primary block font-serif">
                                Rp {{ number_format($packages['hemat']['total'], 0, ',', '.') }}
                            </span>
                            <span class="font-label-sm text-label-sm text-secondary bg-surface-container-low px-2 py-0.5 rounded font-medium">
                                Sisa Cadangan: Rp {{ number_format($packages['hemat']['sisa'], 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Usage Bar -->
                    <div class="py-2">
                        <div class="flex justify-between items-center font-label-sm text-label-sm mb-1.5 text-secondary">
                            <span>Penggunaan Anggaran: 85% terpakai</span>
                            <span class="text-primary font-semibold">88% Sesuai Impian</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
                            <div class="bg-secondary h-full rounded-full" style="width: 85%"></div>
                        </div>
                    </div>

                    <!-- Quote -->
                    <p class="font-body-sm text-body-sm text-primary/80 bg-surface-container-low/60 p-3 rounded-xl my-4 italic border border-secondary-container/40">
                        {{ $packages['hemat']['quote'] }}
                    </p>

                    <!-- Breakdown Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 pb-4">
                        <div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between text-body-sm">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary block">Venue Acara</span>
                                <span class="font-medium text-primary">Kemang Garden Hall</span>
                            </div>
                            <span class="font-label-sm text-label-sm text-primary font-medium">Rp {{ number_format($packages['hemat']['breakdown']['venue'], 0, ',', '.') }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between text-body-sm">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary block">Katering ({{ $guestCount }} Pax)</span>
                                <span class="font-medium text-primary">Harmoni Buffet Silver</span>
                            </div>
                            <span class="font-label-sm text-label-sm text-primary font-medium">Rp {{ number_format($packages['hemat']['breakdown']['catering'], 0, ',', '.') }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between text-body-sm">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary block">Dekorasi Pelaminan</span>
                                <span class="font-medium text-primary">Larasati Minimal Florist</span>
                            </div>
                            <span class="font-label-sm text-label-sm text-primary font-medium">Rp {{ number_format($packages['hemat']['breakdown']['decor'], 0, ',', '.') }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between text-body-sm">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary block">Dokumentasi Foto/Video</span>
                                <span class="font-medium text-primary">Cerita Hari H Studio</span>
                            </div>
                            <span class="font-label-sm text-label-sm text-primary font-medium">Rp {{ number_format($packages['hemat']['breakdown']['photo'], 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Card CTA -->
                    <div class="flex items-center gap-3 pt-2">
                        <button type="button" 
                                wire:click="selectPackageAndCheckout('hemat', {{ $packages['hemat']['total'] }})"
                                class="flex-1 py-3 px-5 rounded-xl bg-surface-container text-primary font-label-md text-label-md hover:bg-surface-container-high transition-colors text-center font-semibold border border-secondary-container">
                            Pesan Paket Hemat & Checkout
                        </button>
                    </div>
                </div>

                <!-- 2. PAKET SEIMBANG (HIGHLIGHTED / REKOMENDASI UTAMA) -->
                <div class="bg-surface-container-lowest rounded-2xl p-6 lg:p-8 shadow-xl relative overflow-hidden ring-2 ring-primary">
                    <div class="flex items-center justify-between pb-4">
                        <div class="flex items-center gap-2">
                            <span class="px-3.5 py-1 rounded-full bg-primary text-on-primary font-label-sm text-label-sm font-semibold uppercase tracking-wider flex items-center gap-1 shadow-sm">
                                <span class="material-symbols-outlined text-xs fill-1">verified</span>
                                Paling Direkomendasikan
                            </span>
                            <span class="font-label-sm text-label-sm text-secondary font-medium hidden sm:inline-block">Harmoni Terbaik</span>
                        </div>
                        <div class="text-right">
                            <span class="font-headline-lg text-3xl md:text-4xl font-bold text-primary block font-serif">
                                Rp {{ number_format($packages['rekomendasi']['total'], 0, ',', '.') }}
                            </span>
                            <span class="font-label-sm text-label-sm text-secondary">
                                Sisa Cadangan: <strong>Rp {{ number_format($packages['rekomendasi']['sisa'], 0, ',', '.') }}</strong>
                            </span>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-headline-md text-headline-md text-primary font-serif">{{ $packages['rekomendasi']['name'] }}</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-relaxed">
                            {{ $packages['rekomendasi']['desc'] }}
                        </p>
                    </div>

                    <!-- Usage Bar -->
                    <div class="py-3">
                        <div class="flex justify-between items-center font-label-sm text-label-sm mb-1.5">
                            <span class="text-primary font-semibold">Alokasi Anggaran: 98% Optimal Presisi</span>
                            <span class="text-primary font-bold px-2 py-0.5 bg-surface-container rounded-full">96% Kecocokan Sempurna</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
                            <div class="bg-primary h-full rounded-full" style="width: 98%"></div>
                        </div>
                    </div>

                    <!-- Highlighted Vendor Breakdown Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 my-4">
                        <!-- Venue -->
                        <div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between border border-secondary-container/50">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary block">Venue Acara</span>
                                <span class="font-medium text-primary">The Glass House Pavilion</span>
                                <div class="flex items-center gap-1 text-[11px] text-secondary mt-0.5">
                                    <span class="material-symbols-outlined text-[13px] text-primary fill-1">star</span>
                                    <span>4.9 (142 ulasan)</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-label-md text-label-md text-primary font-semibold block">Rp {{ number_format($packages['rekomendasi']['breakdown']['venue'], 0, ',', '.') }}</span>
                                <a href="{{ route('vendor.catalog', ['category' => 'Venue']) }}" class="text-xs underline text-secondary hover:text-primary">Ganti Vendor</a>
                            </div>
                        </div>

                        <!-- Catering -->
                        <div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between border border-secondary-container/50">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary block">Katering ({{ $guestCount }} Tamu)</span>
                                <span class="font-medium text-primary">Harmoni Gourmet Banquet</span>
                                <div class="flex items-center gap-1 text-[11px] text-secondary mt-0.5">
                                    <span class="material-symbols-outlined text-[13px] text-primary fill-1">star</span>
                                    <span>5.0 (142 ulasan)</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-label-md text-label-md text-primary font-semibold block">Rp {{ number_format($packages['rekomendasi']['breakdown']['catering'], 0, ',', '.') }}</span>
                                <a href="{{ route('vendor.detail', 'harmoni-gourmet-banquet') }}" class="text-xs underline text-secondary hover:text-primary">Detail Menu</a>
                            </div>
                        </div>

                        <!-- Decor -->
                        <div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between border border-secondary-container/50">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary block">Dekorasi {{ $selectedTheme }}</span>
                                <span class="font-medium text-primary">Bloom & Birch Studio</span>
                                <span class="font-label-sm text-label-sm text-secondary block text-[11px]">Bunga Segar + Lorong Rustic</span>
                            </div>
                            <div class="text-right">
                                <span class="font-label-md text-label-md text-primary font-semibold block">Rp {{ number_format($packages['rekomendasi']['breakdown']['decor'], 0, ',', '.') }}</span>
                                <a href="{{ route('vendor.catalog', ['category' => 'Dekorasi']) }}" class="text-xs underline text-secondary hover:text-primary">Ganti Vendor</a>
                            </div>
                        </div>

                        <!-- Photo -->
                        <div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between border border-secondary-container/50">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary block">Sinematografi & Foto</span>
                                <span class="font-medium text-primary">Kencana Cinematography</span>
                                <span class="font-label-sm text-label-sm text-secondary block text-[11px]">2 Fotografer + Teaser Drone</span>
                            </div>
                            <div class="text-right">
                                <span class="font-label-md text-label-md text-primary font-semibold block">Rp {{ number_format($packages['rekomendasi']['breakdown']['photo'], 0, ',', '.') }}</span>
                                <a href="{{ route('vendor.catalog', ['category' => 'Fotografi']) }}" class="text-xs underline text-secondary hover:text-primary">Ganti Vendor</a>
                            </div>
                        </div>

                        <!-- Attire & MUA -->
                        <div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between border border-secondary-container/50">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary block">Rias & Busana</span>
                                <span class="font-medium text-primary">Griya MUA & Bridal Atelier</span>
                                <span class="font-label-sm text-label-sm text-secondary block text-[11px]">Rias Pengantin + 2 Orang Tua</span>
                            </div>
                            <div class="text-right">
                                <span class="font-label-md text-label-md text-primary font-semibold block">Rp {{ number_format($packages['rekomendasi']['breakdown']['attire'], 0, ',', '.') }}</span>
                                <a href="{{ route('vendor.catalog', ['category' => 'Gaun & Rias']) }}" class="text-xs underline text-secondary hover:text-primary">Ganti Vendor</a>
                            </div>
                        </div>

                        <!-- Music -->
                        <div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between border border-secondary-container/50">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary block">Hiburan & MC</span>
                                <span class="font-medium text-primary">Melodi Cinta Quintet</span>
                                <span class="font-label-sm text-label-sm text-secondary block text-[11px]">Acoustic Ensemble + Sound</span>
                            </div>
                            <div class="text-right">
                                <span class="font-label-md text-label-md text-primary font-semibold block">Rp {{ number_format($packages['rekomendasi']['breakdown']['music'], 0, ',', '.') }}</span>
                                <a href="{{ route('vendor.catalog', ['category' => 'Musik & MC']) }}" class="text-xs underline text-secondary hover:text-primary">Ganti Vendor</a>
                            </div>
                        </div>
                    </div>

                    <!-- Exclusive Bonus Inclusions -->
                    <div class="bg-surface-container p-4 rounded-xl mb-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 border border-secondary-container">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-xl">redeem</span>
                            <span class="font-body-sm text-body-sm text-primary font-medium">Bonus Temu Janji: Free Food Tasting 6 Pax & Wedding Assistant Hari H</span>
                        </div>
                        <span class="font-label-sm text-label-sm bg-surface-container-lowest text-primary px-3 py-1 rounded-full shrink-0 shadow-sm font-semibold">Senilai Rp 3.500.000</span>
                    </div>

                    <!-- Primary CTAs -->
                    <div class="flex flex-col sm:flex-row items-center gap-3">
                        <button type="button" 
                                wire:click="selectPackageAndCheckout('rekomendasi', {{ $packages['rekomendasi']['total'] }})"
                                class="w-full sm:flex-1 py-3.5 px-6 rounded-xl bg-primary text-on-primary font-label-md text-label-md hover:bg-neutral-800 transition-colors shadow-md flex items-center justify-center gap-2 font-semibold">
                            <span>Pilih Paket Rekomendasi & Kunci Tanggal</span>
                            <span class="material-symbols-outlined text-base">check_circle</span>
                        </button>
                    </div>
                </div>

                <!-- 3. PAKET PREMIUM -->
                <div class="bg-surface-container-lowest rounded-2xl p-6 lg:p-7 shadow-sm border border-secondary-container/80 transition-all hover:shadow-md">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-4">
                        <div>
                            <span class="px-3 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-primary font-medium uppercase tracking-wider inline-block mb-2">
                                {{ $packages['premium']['badge'] }}
                            </span>
                            <h3 class="font-headline-md text-headline-md text-primary font-serif">{{ $packages['premium']['name'] }}</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">{{ $packages['premium']['desc'] }}</p>
                        </div>
                        <div class="text-left sm:text-right">
                            <span class="font-headline-lg text-2xl md:text-3xl font-semibold text-primary block font-serif">
                                Rp {{ number_format($packages['premium']['total'], 0, ',', '.') }}
                            </span>
                            <span class="font-label-sm text-label-sm text-primary bg-secondary-container/40 px-2.5 py-0.5 rounded font-medium">
                                + Rp {{ number_format($packages['premium']['over'], 0, ',', '.') }} upgrade ekstra
                            </span>
                        </div>
                    </div>

                    <!-- Usage Bar -->
                    <div class="py-2">
                        <div class="flex justify-between items-center font-label-sm text-label-sm mb-1.5 text-secondary">
                            <span>Penggunaan: 106% (Toleransi Upgrade)</span>
                            <span class="text-primary font-semibold">99% Sentuhan Mewah</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
                            <div class="bg-primary h-full rounded-full" style="width: 100%"></div>
                        </div>
                    </div>

                    <p class="font-body-sm text-body-sm text-primary/80 bg-surface-container-low/60 p-3 rounded-xl my-4 italic border border-secondary-container/40">
                        {{ $packages['premium']['quote'] }}
                    </p>

                    <!-- Breakdown Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 pb-4">
                        <div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between text-body-sm">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary block">Grand Venue</span>
                                <span class="font-medium text-primary">Plataran Sky Ballroom</span>
                            </div>
                            <span class="font-label-sm text-label-sm text-primary font-medium">Rp {{ number_format($packages['premium']['breakdown']['venue'], 0, ',', '.') }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between text-body-sm">
                            <div>
                                <span class="font-label-sm text-label-sm text-secondary block">Katering Platinum</span>
                                <span class="font-medium text-primary">Harmoni Royal Gourmet</span>
                            </div>
                            <span class="font-label-sm text-label-sm text-primary font-medium">Rp {{ number_format($packages['premium']['breakdown']['catering'], 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Card CTA -->
                    <div class="flex items-center gap-3 pt-2">
                        <button type="button" 
                                wire:click="selectPackageAndCheckout('premium', {{ $packages['premium']['total'] }})"
                                class="flex-1 py-3 px-5 rounded-xl bg-surface-container text-primary font-label-md text-label-md hover:bg-surface-container-high transition-colors text-center font-semibold border border-secondary-container">
                            Pesan Paket Premium & Checkout
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section Komparasi Tabel Bawah: Matriks Perbandingan Rinci -->
    <section class="w-full max-w-7xl mx-auto px-6 lg:px-12 py-16 border-t border-secondary-container/60">
        <div class="bg-surface-container-lowest rounded-2xl p-6 lg:p-10 shadow-sm border border-secondary-container/80">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary block mb-1 font-semibold">Analisis Berdampingan</span>
                    <h2 class="font-headline-lg text-headline-lg tracking-tight text-primary font-serif">Matriks Perbandingan Rinci</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-1">Evaluasi transparansi komponen layanan, kebijakan garansi, dan benefit ekstra antar paket.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-label-sm text-label-sm text-secondary">Semua harga bersih termasuk PPN & layanan</span>
                </div>
            </div>

            <!-- Comparison Matrix Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left font-body-sm text-body-sm text-primary border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-primary">
                            <th class="py-4 px-5 rounded-l-xl font-label-md text-label-md font-semibold">Fitur & Elemen Paket</th>
                            <th class="py-4 px-5 font-label-md text-label-md font-semibold">Paket Hemat</th>
                            <th class="py-4 px-5 bg-surface-container font-label-md text-label-md text-primary font-bold">Paket Rekomendasi (Unggulan)</th>
                            <th class="py-4 px-5 rounded-r-xl font-label-md text-label-md font-semibold">Paket Premium</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-secondary-container/50">
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-4 px-5 font-semibold text-primary">Total Biaya Final</td>
                            <td class="py-4 px-5 font-semibold text-primary">Rp {{ number_format($packages['hemat']['total'], 0, ',', '.') }}</td>
                            <td class="py-4 px-5 bg-surface-container/30 font-bold text-primary">Rp {{ number_format($packages['rekomendasi']['total'], 0, ',', '.') }}</td>
                            <td class="py-4 px-5 font-semibold text-primary">Rp {{ number_format($packages['premium']['total'], 0, ',', '.') }}</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-4 px-5 font-medium text-primary">Tipe Venue & Suasana</td>
                            <td class="py-4 px-5 text-on-surface-variant">Semi-Outdoor Hall (4 Jam)</td>
                            <td class="py-4 px-5 bg-surface-container/30 font-medium text-primary">The Glass House Pavilion (6 Jam)</td>
                            <td class="py-4 px-5 text-on-surface-variant">Sky Ballroom + Rooftop Garden (8 Jam)</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-4 px-5 font-medium text-primary">Kapasitas Sajian Katering</td>
                            <td class="py-4 px-5 text-on-surface-variant">Prasmanan Nusantara 5 Menu Utama</td>
                            <td class="py-4 px-5 bg-surface-container/30 font-medium text-primary">Gourmet Fusion 6 Menu + 3 Dessert Stalls</td>
                            <td class="py-4 px-5 text-on-surface-variant">International Fine Dining + 5 Premium Stalls</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-4 px-5 font-medium text-primary">Karakter Bunga & Dekorasi</td>
                            <td class="py-4 px-5 text-on-surface-variant">Bunga Segar Standar & Dry Flowers</td>
                            <td class="py-4 px-5 bg-surface-container/30 font-medium text-primary">Full Botanical Fresh Flowers & Rustic Canopy</td>
                            <td class="py-4 px-5 text-on-surface-variant">Grand Architectural Floral Cascade + Chandelier</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-4 px-5 font-medium text-primary">Cakupan Dokumentasi</td>
                            <td class="py-4 px-5 text-on-surface-variant">1 Foto & 1 Video Editor</td>
                            <td class="py-4 px-5 bg-surface-container/30 font-medium text-primary">2 Fotografer, 1 Sinematografer, Drone Teaser</td>
                            <td class="py-4 px-5 text-on-surface-variant">3 Fotografer, 2 Sinematografer, Full Aerial 4K Drone</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-4 px-5 font-medium text-primary">Sistem Pembayaran (Fleksibilitas DP)</td>
                            <td class="py-4 px-5 text-on-surface-variant">DP 30%, Termin 3x</td>
                            <td class="py-4 px-5 bg-surface-container/30 font-medium text-primary">DP 30%, Termin 4x (Bebas Biaya Admin)</td>
                            <td class="py-4 px-5 text-on-surface-variant">DP 30%, Cicilan Fleksibel 6x</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-4 px-5 font-medium text-primary">Bonus Tambahan Ekstra</td>
                            <td class="py-4 px-5 text-on-surface-variant">Buku Tamu Digital QR</td>
                            <td class="py-4 px-5 bg-surface-container/30 font-semibold text-primary">Food Tasting 6 Pax & Free 100 Porsi Ice Cream</td>
                            <td class="py-4 px-5 text-on-surface-variant">Photobooth 360 Unlimited & Hotel Suite 2 Malam</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Bottom Assistance Note -->
            <div class="mt-8 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 bg-surface-container-low p-6 rounded-xl border border-secondary-container/60">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-2xl">support_agent</span>
                    <div>
                        <h4 class="font-headline-sm text-body-lg font-semibold text-primary font-serif">Butuh penyesuaian khusus di luar kalkulasi?</h4>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Konsultan pernikahan kami siap mendiskusikan kurasi kustom via WhatsApp atau pertemuan tatap muka.</p>
                    </div>
                </div>
                <a href="https://wa.me/6281234567890?text=Halo%20Temu%20Janji,%20saya%20ingin%20konsultasi%20paket%20pernikahan" target="_blank" class="shrink-0 px-6 py-2.5 rounded-full bg-primary text-on-primary font-label-md text-label-md hover:bg-neutral-800 transition-colors shadow-sm font-semibold">
                    Konsultasi Gratis
                </a>
            </div>
        </div>
    </section>
</div>
