<div class="w-full flex flex-col">
    <!-- Subtle Ambient Glow -->
    <div class="relative w-full overflow-hidden">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[900px] h-[500px] bg-secondary-container/20 blur-3xl pointer-events-none -z-10 rounded-full"></div>

        <!-- Editorial Intro Section -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pt-10 pb-12">
            <div class="flex flex-col items-center text-center max-w-3xl mx-auto space-y-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-container text-on-secondary-container">
                    <span class="material-symbols-outlined text-[16px] text-primary fill-1">loyalty</span>
                    <span class="font-label-sm text-xs uppercase tracking-widest font-semibold text-on-secondary-container">Skalabilitas Bisnis Pernikahan</span>
                </div>
                <h1 class="font-display-lg text-3xl sm:text-4xl lg:text-5xl text-on-surface font-serif tracking-tight leading-tight">
                    Pilihan Paket Kemitraan yang Menyesuaikan Skala Usaha Anda
                </h1>
                <p class="font-body-lg text-base sm:text-lg text-on-surface-variant leading-relaxed">
                    Transparansi penuh, tanpa komitmen tersembunyi. Tingkatkan eksposur brand pernikahan Anda dan raih lebih banyak pasangan ideal dengan komisi hemat hingga 5%.
                </p>

                <!-- Billing Cycle Switcher -->
                <div class="pt-4 flex items-center justify-center">
                    <div class="p-1 rounded-2xl bg-surface-container-high border border-outline-variant/30 flex items-center gap-1 shadow-sm">
                        <button wire:click="toggleBilling('monthly')" type="button" 
                                class="px-5 py-2 rounded-xl text-xs font-semibold transition-all flex items-center gap-2 {{ $billingCycle === 'monthly' ? 'bg-surface-container-lowest text-primary shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                            <span class="material-symbols-outlined text-sm">calendar_month</span>
                            <span>Penagihan Bulanan</span>
                        </button>
                        <button wire:click="toggleBilling('yearly')" type="button" 
                                class="px-5 py-2 rounded-xl text-xs font-semibold transition-all flex items-center gap-2 {{ $billingCycle === 'yearly' ? 'bg-surface-container-lowest text-primary shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                            <span class="material-symbols-outlined text-sm text-emerald-700">verified</span>
                            <span>Tahunan</span>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-600/15 text-emerald-800 text-[10px] font-bold">Hemat 20%</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Feedback Alert -->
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

        <!-- 3 Tier Pricing Cards Grid -->
        <section class="max-w-7xl mx-auto px-6 lg:px-12 pb-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
                
                <!-- 1. Starter Tier -->
                <div class="p-8 rounded-3xl bg-surface-container-lowest border {{ $activePlanSlug === 'free' ? 'border-primary ring-2 ring-primary/20' : 'border-outline-variant/30' }} shadow-md flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="font-label-sm text-xs uppercase tracking-wider text-secondary font-bold">Paket Starter</span>
                            @if($activePlanSlug === 'free')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] bg-primary/10 text-primary font-bold">Paket Aktif</span>
                            @endif
                        </div>
                        <h3 class="font-headline-sm text-2xl font-serif font-bold text-on-surface">Gratis Selamanya</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Cocok untuk vendor rintisan yang baru memulai menerima reservasi pernikahan online.
                        </p>
                        <div class="pt-2">
                            <span class="font-display-lg text-3xl font-serif font-bold text-on-surface">Rp 0</span>
                            <span class="text-xs text-on-surface-variant">/bulan</span>
                        </div>
                        
                        <div class="p-3 rounded-xl bg-surface-container-low text-xs space-y-1">
                            <div class="flex justify-between">
                                <span class="text-on-surface-variant">Komisi Platform:</span>
                                <span class="font-bold text-on-surface">15% / pesanan</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-on-surface-variant">Kapasitas Layanan:</span>
                                <span class="font-semibold text-on-surface">Maks 3 Paket</span>
                            </div>
                        </div>

                        <!-- Feature Checklist -->
                        <div class="space-y-2.5 text-xs text-on-surface-variant pt-2">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">check</span>
                                <span>Katalog layanan dasar (3 paket)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">check</span>
                                <span>Kalender manual studio</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">check</span>
                                <span>Proteksi escrow DP standar</span>
                            </div>
                            <div class="flex items-center gap-2 text-outline-variant line-through">
                                <span class="material-symbols-outlined text-base">close</span>
                                <span>Badge Verified Mitra</span>
                            </div>
                            <div class="flex items-center gap-2 text-outline-variant line-through">
                                <span class="material-symbols-outlined text-base">close</span>
                                <span>Prioritas kurasi AI Planner</span>
                            </div>
                        </div>
                    </div>

                    <button wire:click="choosePlan('free')" type="button" 
                            class="w-full py-3 rounded-xl border {{ $activePlanSlug === 'free' ? 'bg-surface-container text-on-surface cursor-default font-bold' : 'border-primary text-primary hover:bg-surface-container font-semibold' }} text-xs transition-colors">
                        {{ $activePlanSlug === 'free' ? 'Paket Aktif Saat Ini' : 'Pilih Starter' }}
                    </button>
                </div>

                <!-- 2. Pro Mitra (Most Popular) -->
                <div class="p-8 rounded-3xl bg-surface-container-lowest border-2 border-primary shadow-xl flex flex-col justify-between space-y-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 bg-primary text-on-primary px-4 py-1 rounded-bl-2xl text-[10px] font-bold uppercase tracking-wider">
                        Pilihan Terpopuler
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="font-label-sm text-xs uppercase tracking-wider text-primary font-bold">Pro Mitra Atelier</span>
                            @if($activePlanSlug === 'pro')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] bg-emerald-600/15 text-emerald-800 font-bold">Paket Aktif</span>
                            @endif
                        </div>
                        <h3 class="font-headline-sm text-2xl font-serif font-bold text-on-surface">Tumbuh Akseleratif</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Pilihan utama studio &amp; vendor profesional yang ingin memaksimalkan pemesanan dengan komisi hemat 7%.
                        </p>
                        <div class="pt-2">
                            @if($billingCycle === 'yearly')
                                <span class="font-display-lg text-3xl font-serif font-bold text-primary">Rp 239.000</span>
                                <span class="text-xs text-on-surface-variant">/bln (ditagih tahunan Rp 2.87jt)</span>
                            @else
                                <span class="font-display-lg text-3xl font-serif font-bold text-primary">Rp 299.000</span>
                                <span class="text-xs text-on-surface-variant">/bulan</span>
                            @endif
                        </div>

                        <div class="p-3 rounded-xl bg-secondary-container/40 border border-secondary-container text-xs space-y-1">
                            <div class="flex justify-between">
                                <span class="text-on-surface-variant">Komisi Platform:</span>
                                <span class="font-bold text-emerald-800">7% (Hemat 8%!)</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-on-surface-variant">Kapasitas Layanan:</span>
                                <span class="font-semibold text-on-surface">Maks 10 Paket + Add-on</span>
                            </div>
                        </div>

                        <!-- Feature Checklist -->
                        <div class="space-y-2.5 text-xs text-on-surface-variant pt-2">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base fill-1">verified</span>
                                <span class="font-bold text-on-surface">Badge Resmi "Mitra Terverifikasi"</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">check</span>
                                <span class="font-bold text-on-surface">Prioritas Rekomendasi AI Wedding Planner</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">check</span>
                                <span>Sinkronisasi Google Calendar &amp; Apple iCal</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">check</span>
                                <span>Notifikasi Webhook WhatsApp otomatis</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">check</span>
                                <span>Pencairan dana escrow prioritas (H+1)</span>
                            </div>
                        </div>
                    </div>

                    <button wire:click="choosePlan('pro')" type="button" 
                            class="w-full py-3.5 rounded-xl bg-primary text-on-primary hover:bg-neutral-800 font-bold text-xs transition-all shadow-md">
                        {{ $activePlanSlug === 'pro' ? 'Paket Aktif Saat Ini' : 'Tingkatkan ke Pro Mitra' }}
                    </button>
                </div>

                <!-- 3. Royal Studio Tier -->
                <div class="p-8 rounded-3xl bg-surface-container-lowest border {{ $activePlanSlug === 'premium' ? 'border-primary ring-2 ring-primary/20' : 'border-outline-variant/30' }} shadow-md flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="font-label-sm text-xs uppercase tracking-wider text-secondary font-bold">Royal Studio Elite</span>
                            @if($activePlanSlug === 'premium')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] bg-primary/10 text-primary font-bold">Paket Aktif</span>
                            @endif
                        </div>
                        <h3 class="font-headline-sm text-2xl font-serif font-bold text-on-surface">Skala Tanpa Batas</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Solusi terlengkap untuk studio besar dengan komisi terendah 5% dan dedicated account manager.
                        </p>
                        <div class="pt-2">
                            @if($billingCycle === 'yearly')
                                <span class="font-display-lg text-3xl font-serif font-bold text-on-surface">Rp 639.000</span>
                                <span class="text-xs text-on-surface-variant">/bln (ditagih tahunan Rp 7.67jt)</span>
                            @else
                                <span class="font-display-lg text-3xl font-serif font-bold text-on-surface">Rp 799.000</span>
                                <span class="text-xs text-on-surface-variant">/bulan</span>
                            @endif
                        </div>

                        <div class="p-3 rounded-xl bg-surface-container-low text-xs space-y-1">
                            <div class="flex justify-between">
                                <span class="text-on-surface-variant">Komisi Platform:</span>
                                <span class="font-bold text-emerald-800">5% (Terendah)</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-on-surface-variant">Kapasitas Layanan:</span>
                                <span class="font-semibold text-on-surface">Unlimited Layanan</span>
                            </div>
                        </div>

                        <!-- Feature Checklist -->
                        <div class="space-y-2.5 text-xs text-on-surface-variant pt-2">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">check</span>
                                <span class="font-bold text-on-surface">Layanan &amp; Galeri Portofolio Unlimited</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">check</span>
                                <span class="font-bold text-on-surface">Dedicated Concierge &amp; Account Manager</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">check</span>
                                <span>Banner Utama Featured di Beranda Klien</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">check</span>
                                <span>Laporan Analitik Pasar &amp; Benchmark Harga</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">check</span>
                                <span>Faktur Digital Custom dengan Kop Brand Anda</span>
                            </div>
                        </div>
                    </div>

                    <button wire:click="choosePlan('premium')" type="button" 
                            class="w-full py-3 rounded-xl border {{ $activePlanSlug === 'premium' ? 'bg-surface-container text-on-surface cursor-default font-bold' : 'border-primary text-primary hover:bg-surface-container font-semibold' }} text-xs transition-colors">
                        {{ $activePlanSlug === 'premium' ? 'Paket Aktif Saat Ini' : 'Pilih Royal Studio' }}
                    </button>
                </div>

            </div>
        </section>

        <!-- Interactive FAQ Accordion -->
        <section class="max-w-4xl mx-auto px-6 lg:px-12 pb-20">
            <div class="p-8 sm:p-10 rounded-3xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-6">
                <div class="text-center space-y-2">
                    <span class="font-label-sm text-xs uppercase tracking-widest text-primary font-semibold">Tanya Jawab Kemitraan</span>
                    <h2 class="font-headline-sm text-2xl font-serif font-bold text-on-surface">Pertanyaan Seputar Kemitraan Temu Janji</h2>
                </div>

                <div class="divide-y divide-outline-variant/20 pt-4">
                    <!-- FAQ 1 -->
                    <div class="py-4">
                        <button wire:click="toggleFaq(1)" class="w-full flex items-center justify-between text-left text-sm font-serif font-bold text-on-surface hover:text-primary transition-colors">
                            <span>Bisakah saya mengubah atau membatalkan paket langganan kapan saja?</span>
                            <span class="material-symbols-outlined text-base {{ $activeFaq === 1 ? 'rotate-180' : '' }} transition-transform">expand_more</span>
                        </button>
                        @if($activeFaq === 1)
                            <p class="text-xs text-on-surface-variant mt-2 leading-relaxed">
                                Tentu saja. Anda dapat beralih antara paket bulanan atau tahunan, atau menaikkan level paket kapan saja tanpa penalti. Sisa periode aktif akan diperhitungkan secara prorata.
                            </p>
                        @endif
                    </div>

                    <!-- FAQ 2 -->
                    <div class="py-4">
                        <button wire:click="toggleFaq(2)" class="w-full flex items-center justify-between text-left text-sm font-serif font-bold text-on-surface hover:text-primary transition-colors">
                            <span>Metode pembayaran apa saja yang didukung untuk biaya langganan?</span>
                            <span class="material-symbols-outlined text-base {{ $activeFaq === 2 ? 'rotate-180' : '' }} transition-transform">expand_more</span>
                        </button>
                        @if($activeFaq === 2)
                            <p class="text-xs text-on-surface-variant mt-2 leading-relaxed">
                                Kami mendukung Transfer Bank Virtual Account (BCA, Mandiri, BNI, BRI), QRIS instan, kartu kredit berlogo Visa/Mastercard, serta pemotongan saldo dari penarikan escrow yang tersedia.
                            </p>
                        @endif
                    </div>

                    <!-- FAQ 3 -->
                    <div class="py-4">
                        <button wire:click="toggleFaq(3)" class="w-full flex items-center justify-between text-left text-sm font-serif font-bold text-on-surface hover:text-primary transition-colors">
                            <span>Bagaimana mekanisme jaminan kepuasan 30 hari bekerja?</span>
                            <span class="material-symbols-outlined text-base {{ $activeFaq === 3 ? 'rotate-180' : '' }} transition-transform">expand_more</span>
                        </button>
                        @if($activeFaq === 3)
                            <p class="text-xs text-on-surface-variant mt-2 leading-relaxed">
                                Jika dalam 30 hari pertama berlangganan Pro Mitra atau Royal Studio Anda merasa tidak mendapatkan manfaat eksposur yang dijanjikan, tim kami siap mengembalikan 100% biaya langganan Anda tanpa pertanyaan rumit.
                            </p>
                        @endif
                    </div>

                    <!-- FAQ 4 -->
                    <div class="py-4">
                        <button wire:click="toggleFaq(4)" class="w-full flex items-center justify-between text-left text-sm font-serif font-bold text-on-surface hover:text-primary transition-colors">
                            <span>Kapan potongan komisi ditarik dari pembayaran klien?</span>
                            <span class="material-symbols-outlined text-base {{ $activeFaq === 4 ? 'rotate-180' : '' }} transition-transform">expand_more</span>
                        </button>
                        @if($activeFaq === 4)
                            <p class="text-xs text-on-surface-variant mt-2 leading-relaxed">
                                Komisi platform dipotong otomatis hanya saat dana dicairkan dari rekening escrow ke rekening bank vendor Anda. Tidak ada komisi yang ditarik sebelum transaksi selesai dengan sukses.
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

