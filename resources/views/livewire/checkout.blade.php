<div class="flex flex-col w-full text-on-surface">
    <!-- Top Breadcrumb & Step Navigation Strip -->
    <section class="w-full bg-surface-container-lowest border-b border-secondary-container/70 py-6 px-6 lg:px-12">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <!-- Breadcrumb -->
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface-variant">
                <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
                <span class="text-secondary-fixed-dim">/</span>
                <a class="hover:text-primary transition-colors" href="{{ route('ai-planner') }}">AI Planner</a>
                <span class="text-secondary-fixed-dim">/</span>
                <span class="text-primary font-medium">Konfirmasi Pesanan</span>
            </nav>

            <!-- Stepper Indicator -->
            <div class="flex items-center gap-2 sm:gap-4 overflow-x-auto pb-1 sm:pb-0">
                <!-- Step 1: Complete -->
                <div class="flex items-center gap-2 shrink-0">
                    <span class="w-6 h-6 rounded-full bg-secondary-container text-on-secondary-fixed flex items-center justify-center text-[13px] font-medium">
                        <span class="material-symbols-outlined text-[15px]">check</span>
                    </span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant line-through decoration-secondary/50">1. Pilih Paket</span>
                </div>
                <div class="w-6 sm:w-10 h-px bg-secondary-container shrink-0"></div>

                <!-- Step 2: Active -->
                <div class="flex items-center gap-2 shrink-0">
                    <span class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center text-[12px] font-semibold">2</span>
                    <span class="font-label-sm text-label-sm text-primary font-bold">2. Detail & Pembayaran</span>
                </div>
                <div class="w-6 sm:w-10 h-px bg-secondary-container/60 shrink-0"></div>

                <!-- Step 3: Upcoming -->
                <div class="flex items-center gap-2 shrink-0 opacity-60">
                    <span class="w-6 h-6 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center text-[12px] font-medium">3</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">3. Escrow</span>
                </div>
                <div class="w-6 sm:w-10 h-px bg-secondary-container/60 shrink-0"></div>

                <!-- Step 4: Upcoming -->
                <div class="flex items-center gap-2 shrink-0 opacity-60">
                    <span class="w-6 h-6 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center text-[12px] font-medium">4</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">4. Kunci Jadwal</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Layout Canvas -->
    <div class="w-full max-w-7xl mx-auto px-6 lg:px-12 py-10 lg:py-14">
        <!-- Header Title & Escrow Guarantee Ribbon -->
        <header class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-10 border-b border-secondary-container/60">
            <div class="max-w-3xl">
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-semibold">
                        <span class="material-symbols-outlined text-[15px] fill-1">verified</span>
                        Sistem Kurasi Terverifikasi
                    </span>
                    <span class="text-secondary-fixed-dim text-xs">•</span>
                    <span class="font-label-sm text-label-sm text-secondary font-medium">Slot Tanggal Ditahan Sementara (23:59:40)</span>
                </div>
                <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight font-serif font-medium">
                    Konfirmasi Pesanan & Penguncian Tanggal
                </h1>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-2xl leading-relaxed">
                    Satu langkah untuk mengamankan vendor impian Anda pada {{ date('d F Y', strtotime($eventDate)) }} dengan garansi proteksi penuh Temu Janji.
                </p>
            </div>
            <!-- Trust Badge -->
            <div class="shrink-0 flex items-center gap-3.5 bg-surface-container-low px-5 py-3.5 rounded-xl border border-secondary-container/70 shadow-sm">
                <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-primary text-[22px]">shield_lock</span>
                </div>
                <div>
                    <div class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-semibold">Proteksi Escrow 100%</div>
                    <div class="font-body-sm text-body-sm text-secondary">Bebas Biaya Layanan AI Planner</div>
                </div>
            </div>
        </header>

        <!-- Content Columns -->
        @if($checkoutError)
            <div class="mt-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm font-medium flex items-center gap-2.5">
                <span class="material-symbols-outlined text-red-600">error</span>
                <span>{{ $checkoutError }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 mt-10 items-start">
            
            <!-- LEFT COLUMN: Input Details & Options -->
            <div class="lg:col-span-7 flex flex-col space-y-8">
                
                <!-- CARD 1: Data Pemesan & Pasangan -->
                <article class="bg-surface-container-lowest rounded-2xl p-7 lg:p-9 border border-secondary-container/80 shadow-sm">
                    <div class="flex items-center justify-between pb-5 border-b border-secondary-container/50 mb-7">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-surface-container-low flex items-center justify-center text-primary font-semibold text-xs border border-secondary-container">1</span>
                            <div>
                                <h2 class="font-headline-sm text-headline-sm text-primary font-serif">Data Pemesan & Pasangan</h2>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Informasi ini akan tercantum pada kontrak digital resmi vendor.</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-secondary">favorite</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block font-label-sm text-label-sm text-primary mb-2 font-semibold" for="client-name">Nama Pengantin Pria / Pemesan *</label>
                            <input wire:model="groomName" class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest border border-secondary-container font-body-md text-body-md text-primary focus:outline-none focus:border-primary transition-colors" id="client-name" type="text"/>
                            @error('groomName') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-primary mb-2 font-semibold" for="partner-name">Nama Pengantin Wanita / Pasangan *</label>
                            <input wire:model="brideName" class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest border border-secondary-container font-body-md text-body-md text-primary focus:outline-none focus:border-primary transition-colors" id="partner-name" type="text"/>
                            @error('brideName') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-primary mb-2 font-semibold" for="client-email">Email Aktif (Kirim Invoice & Kontrak) *</label>
                            <input wire:model="email" class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest border border-secondary-container font-body-md text-body-md text-primary focus:outline-none focus:border-primary transition-colors" id="client-email" type="email"/>
                            @error('email') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-primary mb-2 font-semibold" for="client-whatsapp">Nomor WhatsApp Koordinasi *</label>
                            <input wire:model="phone" class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest border border-secondary-container font-body-md text-body-md text-primary focus:outline-none focus:border-primary transition-colors" id="client-whatsapp" type="tel"/>
                            @error('phone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block font-label-sm text-label-sm text-primary mb-2 font-semibold" for="client-notes">Catatan Khusus untuk Seluruh Vendor (Opsional)</label>
                            <textarea wire:model="notes" class="w-full p-4 rounded-lg bg-surface-container-lowest border border-secondary-container font-body-sm text-body-sm text-primary focus:outline-none focus:border-primary transition-colors placeholder:text-on-surface-variant/60" id="client-notes" rows="3"></textarea>
                        </div>
                    </div>

                    <div class="mt-6 flex items-start gap-3 p-4 rounded-xl bg-surface-container-low border border-secondary-container/60 text-secondary">
                        <span class="material-symbols-outlined text-[19px] shrink-0 mt-0.5">group_add</span>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            <span class="font-semibold text-primary">Notice Sinkronisasi:</span> Kontak di atas akan otomatis diundang ke ruang koordinasi bersama Concierge Temu Janji pada H-30 acara.
                        </p>
                    </div>
                </article>

                <!-- CARD 2: Detail Acara -->
                <article class="bg-surface-container-low rounded-2xl p-7 lg:p-8 border border-secondary-container shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-secondary-container/60 gap-3 mb-6">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-primary font-semibold text-xs">2</span>
                            <div>
                                <h2 class="font-headline-sm text-headline-sm text-primary font-serif">Detail Acara Pernikahan</h2>
                                <p class="font-body-sm text-body-sm text-secondary">Data tersinkronisasi langsung dari AI Planner Anda</p>
                            </div>
                        </div>
                        <a href="{{ route('ai-planner') }}" class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-primary underline underline-offset-4 hover:opacity-75 transition-opacity font-medium">
                            <span>Ubah di AI Planner</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <div class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-1 flex items-center gap-1.5 font-semibold">
                                <span class="material-symbols-outlined text-[15px]">calendar_today</span>
                                Tanggal Bahagia
                            </div>
                            <input type="date" wire:model.live="eventDate" class="w-full bg-surface-container-low px-2.5 py-1.5 rounded-lg border border-secondary-container text-xs font-semibold text-primary">
                            @error('eventDate') <span class="text-[11px] text-red-600 block mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="bg-surface-container-lowest p-4 rounded-xl border border-secondary-container/60">
                            <div class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-1 flex items-center gap-1.5 font-semibold">
                                <span class="material-symbols-outlined text-[15px]">location_on</span>
                                Kota & Wilayah
                            </div>
                            <div class="font-body-md text-body-md font-semibold text-primary font-serif">{{ $location }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">Indonesia</div>
                        </div>
                        <div class="bg-surface-container-lowest p-4 rounded-xl border border-secondary-container/60">
                            <div class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-1 flex items-center gap-1.5 font-semibold">
                                <span class="material-symbols-outlined text-[15px]">groups</span>
                                Estimasi Tamu
                            </div>
                            <div class="font-body-md text-body-md font-semibold text-primary font-serif">{{ $guestCount }} Undangan</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant">Kapasitas Sesuai Vendor</div>
                        </div>
                    </div>
                </article>

                <!-- CARD 3: Pilih Metode Pembayaran DP -->
                <article class="bg-surface-container-lowest rounded-2xl p-7 lg:p-9 border border-secondary-container/80 shadow-sm">
                    <div class="flex items-center justify-between pb-5 border-b border-secondary-container/50 mb-7">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-surface-container-low flex items-center justify-center text-primary font-semibold text-xs border border-secondary-container">3</span>
                            <div>
                                <h2 class="font-headline-sm text-headline-sm text-primary font-serif">Metode Pembayaran Down Payment (DP)</h2>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Pilih jalur transaksi resmi yang terlindungi sistem Escrow Temu Janji.</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-secondary">payments</span>
                    </div>

                    <!-- Options Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Option 1: Virtual Account -->
                        <div wire:click="$set('paymentMethod', 'va')" 
                             class="relative flex flex-col p-5 rounded-xl border-2 cursor-pointer transition-all {{ $paymentMethod === 'va' ? 'border-primary bg-surface-container-low ring-1 ring-primary' : 'border-secondary-container bg-surface-container-lowest hover:border-primary/50' }}">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-4 h-4 rounded-full border-2 border-primary flex items-center justify-center">
                                        @if($paymentMethod === 'va') <span class="w-2 h-2 rounded-full bg-primary"></span> @endif
                                    </span>
                                    <span class="font-label-md text-label-md text-primary font-semibold">Virtual Account Bank</span>
                                </div>
                                <span class="text-[11px] font-semibold tracking-wider uppercase px-2 py-0.5 rounded bg-primary text-on-primary">Otomatis</span>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mb-3">BCA, Mandiri, BNI, BRI dengan verifikasi instan 24 jam tanpa upload bukti transfer.</p>
                            <div class="mt-auto flex items-center gap-2 pt-2 border-t border-secondary-container/60">
                                <span class="text-[11px] font-bold text-secondary tracking-widest">BCA • MANDIRI • BNI • BRI</span>
                            </div>
                        </div>

                        <!-- Option 2: QRIS -->
                        <div wire:click="$set('paymentMethod', 'qris')" 
                             class="relative flex flex-col p-5 rounded-xl border-2 cursor-pointer transition-all {{ $paymentMethod === 'qris' ? 'border-primary bg-surface-container-low ring-1 ring-primary' : 'border-secondary-container bg-surface-container-lowest hover:border-primary/50' }}">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-4 h-4 rounded-full border-2 border-primary flex items-center justify-center">
                                        @if($paymentMethod === 'qris') <span class="w-2 h-2 rounded-full bg-primary"></span> @endif
                                    </span>
                                    <span class="font-label-md text-label-md text-primary font-semibold">QRIS Instant</span>
                                </div>
                                <span class="text-[11px] font-semibold text-secondary uppercase tracking-wider">Gratis Biaya</span>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mb-3">Scan cepat via GoPay, BCA Mobile, OVO, ShopeePay, Livin', atau AstraPay.</p>
                            <div class="mt-auto flex items-center gap-2 pt-2 border-t border-secondary-container/40">
                                <span class="text-[11px] font-bold text-secondary tracking-widest">QRIS • GOPAY • OVO</span>
                            </div>
                        </div>

                        <!-- Option 3: Transfer Manual -->
                        <div wire:click="$set('paymentMethod', 'transfer')" 
                             class="relative flex flex-col p-5 rounded-xl border-2 cursor-pointer transition-all {{ $paymentMethod === 'transfer' ? 'border-primary bg-surface-container-low ring-1 ring-primary' : 'border-secondary-container bg-surface-container-lowest hover:border-primary/50' }}">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-4 h-4 rounded-full border-2 border-primary flex items-center justify-center">
                                        @if($paymentMethod === 'transfer') <span class="w-2 h-2 rounded-full bg-primary"></span> @endif
                                    </span>
                                    <span class="font-label-md text-label-md text-primary font-semibold">Transfer Bank Manual</span>
                                </div>
                                <span class="text-[11px] font-semibold text-secondary uppercase tracking-wider">Verifikasi 15 Mnt</span>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mb-3">Rekening Giro PT Temu Janji Harmoni Indonesia. Verifikasi finance via WhatsApp.</p>
                            <div class="mt-auto flex items-center gap-2 pt-2 border-t border-secondary-container/40">
                                <span class="text-[11px] font-bold text-secondary tracking-widest">BCA GIRO ESCROW</span>
                            </div>
                        </div>

                        <!-- Option 4: Kartu Kredit -->
                        <div wire:click="$set('paymentMethod', 'cc')" 
                             class="relative flex flex-col p-5 rounded-xl border-2 cursor-pointer transition-all {{ $paymentMethod === 'cc' ? 'border-primary bg-surface-container-low ring-1 ring-primary' : 'border-secondary-container bg-surface-container-lowest hover:border-primary/50' }}">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-4 h-4 rounded-full border-2 border-primary flex items-center justify-center">
                                        @if($paymentMethod === 'cc') <span class="w-2 h-2 rounded-full bg-primary"></span> @endif
                                    </span>
                                    <span class="font-label-md text-label-md text-primary font-semibold">Kartu Kredit & Cicilan</span>
                                </div>
                                <span class="text-[11px] font-semibold text-secondary uppercase tracking-wider">Cicilan 0%</span>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mb-3">Visa, Mastercard, JCB dengan opsi cicilan 3, 6, atau 12 bulan dari bank rekanan.</p>
                            <div class="mt-auto flex items-center gap-2 pt-2 border-t border-secondary-container/40">
                                <span class="text-[11px] font-bold text-secondary tracking-widest">VISA • MASTERCARD • JCB</span>
                            </div>
                        </div>
                    </div>

                    <!-- Bank Encryption Note -->
                    <div class="mt-7 flex items-center gap-3 p-4 rounded-xl bg-surface-container-lowest border border-secondary-container/80 text-secondary">
                        <span class="material-symbols-outlined text-[20px] text-primary">lock</span>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Setiap transaksi dilindungi enkripsi 256-bit bank-grade melalui gerbang pembayaran berlisensi resmi <span class="font-semibold text-primary">Bank Indonesia</span>.
                        </p>
                    </div>

                    <!-- Agreement Checkbox -->
                    <div class="mt-6 pt-6 border-t border-secondary-container/60">
                        <label class="flex items-start gap-3.5 cursor-pointer select-none">
                            <input type="checkbox" wire:model="agreed" class="mt-1 w-4 h-4 text-primary rounded border-secondary-container accent-primary focus:ring-0"/>
                            <span class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                                Saya menyetujui <a class="text-primary underline underline-offset-2 hover:opacity-80" href="#">Syarat & Ketentuan Layanan Temu Janji</a>, <a class="text-primary underline underline-offset-2 hover:opacity-80" href="#">Kebijakan Perlindungan Escrow & Penggantian Vendor</a>, serta menyatakan data pasangan di atas sudah sesuai.
                            </span>
                        </label>
                        @error('agreed') <span class="text-xs text-red-600 block mt-1">{{ $message }}</span> @enderror
                    </div>
                </article>

            </div>

            <!-- RIGHT COLUMN: Sticky Order Summary & Vendor Breakdown -->
            <aside class="lg:col-span-5 lg:sticky lg:top-28">
                <div class="bg-surface-container rounded-2xl p-7 lg:p-8 border border-secondary-container shadow-sm">
                    <!-- Package Header -->
                    <div class="flex items-center justify-between pb-4 border-b border-secondary-container/80">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-semibold">
                            <span class="material-symbols-outlined text-[14px]">auto_awesome</span>
                            {{ $packageName }}
                        </span>
                        <span class="font-label-sm text-label-sm text-secondary font-mono">
                            {{ !empty($bundleItems) ? 'Bundle AI (' . count($bundleItems) . ' Vendor)' : 'Mitra Terpilih' }}
                        </span>
                    </div>

                    <h2 class="font-headline-md text-xl lg:text-2xl text-primary mt-4 mb-5 font-serif font-semibold">
                        Ringkasan Alokasi Vendor
                    </h2>

                    <!-- Vendor List Breakdown -->
                    <div class="space-y-4 mb-6">
                        @foreach($breakdownVendors as $v)
                            <div class="flex items-start justify-between gap-3 text-sm pb-3 border-b border-secondary-container/40">
                                <div class="flex items-start gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-surface-container-lowest border border-secondary-container/60 flex items-center justify-center shrink-0 mt-0.5">
                                        <span class="material-symbols-outlined text-secondary text-[17px]">{{ $v['icon'] }}</span>
                                    </div>
                                    <div>
                                        <div class="font-body-md text-body-md font-medium text-primary leading-tight">{{ $v['name'] }}</div>
                                        <div class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-2 mt-0.5">
                                            <span>{{ $v['category'] }}</span>
                                            <span class="text-secondary">•</span>
                                            <span class="flex items-center text-primary font-medium text-xs">
                                                <span class="material-symbols-outlined text-[13px] text-primary mr-0.5 fill-1">star</span>
                                                {{ $v['rating'] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="font-body-md text-body-md font-semibold text-primary text-right shrink-0 font-serif">
                                    Rp {{ number_format($v['price'], 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Promo Code Form -->
                    <div class="mb-6 p-4 rounded-xl bg-surface-container-lowest border border-secondary-container">
                        <label class="block text-xs font-semibold text-primary uppercase tracking-wider mb-1.5">Kupon / Kode Promo</label>
                        <div class="flex gap-2">
                            <input type="text" 
                                   wire:model="promoCode" 
                                   placeholder="Coba: TEMUJANJI" 
                                   class="flex-1 bg-surface-container-low px-3 py-2 rounded-lg text-xs text-primary uppercase font-mono tracking-wider focus:outline-none border border-secondary-container">
                            <button type="button" 
                                    wire:click="applyPromo" 
                                    class="px-4 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 transition-colors">
                                Gunakan
                            </button>
                        </div>
                        @if($promoMessage)
                            <p class="text-xs mt-1.5 {{ $promoApplied ? 'text-emerald-700 font-semibold' : 'text-red-600' }}">
                                {{ $promoMessage }}
                            </p>
                        @endif
                    </div>

                    <!-- Complimentary Bonus Pill -->
                    <div class="p-3.5 rounded-xl bg-surface-container-lowest border border-secondary-container flex items-center gap-3 mb-6">
                        <span class="w-7 h-7 rounded-full bg-secondary-container text-on-secondary-fixed flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[16px]">redeem</span>
                        </span>
                        <div class="font-body-sm text-body-sm text-primary">
                            <span class="font-semibold">Bonus Temu Janji:</span> Food Tasting 6 Pax & Wedding Assistant Hari-H (Senilai Rp 3.500.000).
                        </div>
                    </div>

                    <!-- Total Calculation Breakdown -->
                    <div class="space-y-3 pt-5 border-t border-secondary-container/80 text-on-surface">
                        <div class="flex justify-between items-center font-body-sm text-body-sm text-on-surface-variant">
                            <span>Total Nilai Paket Vendor</span>
                            <span class="font-semibold text-primary font-serif">Rp {{ number_format($packagePrice, 0, ',', '.') }}</span>
                        </div>
                        @if($discount > 0)
                            <div class="flex justify-between items-center font-body-sm text-body-sm text-emerald-800 font-medium">
                                <span>Diskon Promo Temu Janji</span>
                                <span>- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between items-center font-body-sm text-body-sm text-on-surface-variant">
                            <span>Biaya Layanan & Escrow Temu Janji</span>
                            <span class="text-emerald-700 font-semibold">Rp 0 (Gratis)</span>
                        </div>
                        
                        <!-- DP Highlight Box -->
                        <div class="p-4 rounded-xl bg-surface-container-lowest border border-secondary-container flex items-center justify-between shadow-sm">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Uang Muka (DP 30%)</span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-primary text-on-primary">Terkunci</span>
                                </div>
                                <div class="font-body-sm text-body-sm text-secondary">Jumlah yang dibayar hari ini</div>
                            </div>
                            <div class="text-right">
                                <span class="font-headline-sm text-xl md:text-2xl text-primary font-bold font-serif">
                                    Rp {{ number_format($this->dpAmount, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center font-body-sm text-body-sm text-on-surface-variant pt-1 px-1">
                            <span>Sisa Pelunasan (70%)</span>
                            <span class="font-medium text-primary font-serif">Rp {{ number_format($this->sisaAmount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Sisa Pelunasan Notes -->
                    <p class="font-body-sm text-body-sm text-secondary mt-3 leading-relaxed">
                        Sisa pelunasan dapat dicicil hingga 4x atau dilunasi selambat-lambatnya <span class="font-semibold text-primary">H-7 acara ({{ date('d F Y', strtotime($eventDate . ' -7 days')) }})</span> setelah review kelengkapan berkas vendor.
                    </p>

                    <!-- Primary CTA Button -->
                    <div class="mt-7">
                        <button type="button" 
                                wire:click="submitOrder"
                                class="w-full py-4 px-6 rounded-xl bg-primary text-on-primary font-label-md text-label-md tracking-wider uppercase font-semibold hover:bg-neutral-800 transition-all duration-200 shadow-md flex items-center justify-center gap-2 group">
                            <span>Bayar DP Rp {{ number_format($this->dpAmount, 0, ',', '.') }} Sekarang</span>
                            <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </button>
                        <a href="{{ route('ai-planner') }}" class="block text-center mt-3.5 font-body-sm text-body-sm text-secondary hover:text-primary transition-colors underline underline-offset-4">
                            ← Kembali ke AI Planner untuk Sesuaikan Paket
                        </a>
                    </div>

                    <!-- Escrow Guarantee Footer Strip -->
                    <div class="mt-7 pt-5 border-t border-secondary-container/60 grid grid-cols-3 gap-2 text-center">
                        <div class="flex flex-col items-center">
                            <span class="material-symbols-outlined text-secondary text-[20px] mb-1">lock</span>
                            <span class="text-[11px] font-medium text-primary">Escrow 100% Aman</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <span class="material-symbols-outlined text-secondary text-[20px] mb-1">event_available</span>
                            <span class="text-[11px] font-medium text-primary">Slot Terkunci Sah</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <span class="material-symbols-outlined text-secondary text-[20px] mb-1">published_with_changes</span>
                            <span class="text-[11px] font-medium text-primary">Garansi Siaga</span>
                        </div>
                    </div>
                </div>
            </aside>

        </div>
    </div>

    <!-- Editorial Section: Garansi Proteksi Temu Janji -->
    <section class="w-full bg-surface-container-low border-t border-secondary-container/70 py-16 px-6 lg:px-12 mt-12">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <!-- Text Column -->
                <div class="lg:col-span-6 flex flex-col justify-center">
                    <span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-3 font-semibold">Garansi Ketenangan Pasangan</span>
                    <h2 class="font-headline-lg text-headline-lg text-primary mb-4 font-serif font-medium leading-tight">
                        Bagaimana Rekening Escrow Temu Janji Melindungi Hari Istimewa Anda?
                    </h2>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-6">
                        Dana DP Anda tidak langsung ditransfer ke vendor, melainkan disimpan aman dalam rekening perwalian resmi berlisensi. Dana hanya dirilis bertahap sesuai progres milestone yang Anda setujui.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0 mt-0.5 text-xs font-bold">1</div>
                            <div>
                                <h3 class="font-label-md text-label-md text-primary font-semibold">Slot Vendor Terikat Kontrak Digital</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">Jadwal tanggal pernikahan terkunci ganda dan dilindungi sanksi penalti otomatis jika terjadi pembatalan sepihak.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <div class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0 mt-0.5 text-xs font-bold">2</div>
                            <div>
                                <h3 class="font-label-md text-label-md text-primary font-semibold">Garansi Penggantian Siaga (Standby Replacement)</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">Jika timbul keadaan force majeure pada salah satu vendor, kurator Temu Janji menyiapkan vendor pengganti setara tanpa biaya tambahan.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <div class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0 mt-0.5 text-xs font-bold">3</div>
                            <div>
                                <h3 class="font-label-md text-label-md text-primary font-semibold">Pencairan Berbasis Milestone Hari H</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">Pelunasan akhir hanya diteruskan kepada vendor setelah acara selesai dengan konfirmasi kepuasan pasangan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Arch Visual Card -->
                <div class="lg:col-span-6 flex justify-center lg:justify-end">
                    <div class="w-full max-w-md bg-surface-container-lowest p-6 rounded-3xl border border-secondary-container shadow-sm relative overflow-hidden">
                        <div class="w-full h-80 rounded-t-[140px] rounded-b-2xl overflow-hidden bg-surface-container relative">
                            <img class="w-full h-full object-cover" src="{{ asset('images/hero-wedding.png') }}" onerror="this.src='https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80'"/>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <span class="text-xs uppercase tracking-widest font-semibold text-secondary-container">Jakarta • The Glass House</span>
                                <p class="font-headline-sm text-headline-sm font-medium leading-snug font-serif">Rancangan Hari Bahagia Anda</p>
                            </div>
                        </div>
                        <div class="pt-5 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-[20px]">assignment_turned_in</span>
                                </div>
                                <div>
                                    <div class="font-label-sm text-label-sm text-primary font-bold">Kontrak Digital Terproteksi</div>
                                    <div class="font-body-sm text-body-sm text-secondary">Nomor Registrasi: #TJ-2026-88219</div>
                                </div>
                            </div>
                            <div class="w-8 h-8 rounded-full border border-secondary-container flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[16px] text-emerald-600 font-bold">check</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Midtrans Sandbox Payment & Confirmation Modal Overlay -->
    @if($isSuccessModalOpen)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-surface rounded-2xl max-w-lg w-full p-8 lg:p-10 border border-secondary-container shadow-2xl relative animate-in fade-in zoom-in-95 duration-200">
                <button type="button" 
                        wire:click="closeModal" 
                        class="absolute top-6 right-6 w-9 h-9 rounded-full bg-surface-container-lowest border border-secondary-container/60 flex items-center justify-center text-primary hover:bg-surface-container transition-colors">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>

                <div class="flex flex-col items-center text-center">
                    @if($paymentSimulationStatus === 'success')
                        <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center mb-5 shadow-sm">
                            <span class="material-symbols-outlined text-[32px]">check_circle</span>
                        </div>
                        <span class="font-label-sm text-label-sm text-emerald-700 uppercase tracking-widest mb-1 font-semibold">Webhook Midtrans Terverifikasi</span>
                        <h3 class="font-headline-md text-headline-sm lg:text-headline-md text-primary font-medium font-serif">
                            DP Berhasil Diterima & Slot Vendor Terkunci
                        </h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed max-w-sm">
                            Selamat, <strong>{{ $groomName }} &amp; {{ $brideName }}</strong>! Tanggal <strong>{{ date('d F Y', strtotime($eventDate)) }}</strong> telah dikunci otomatis (BR-08).
                        </p>
                    @elseif($paymentSimulationStatus === 'failed')
                        <div class="w-16 h-16 rounded-full bg-red-100 text-red-700 flex items-center justify-center mb-5 shadow-sm">
                            <span class="material-symbols-outlined text-[32px]">error</span>
                        </div>
                        <span class="font-label-sm text-label-sm text-red-700 uppercase tracking-widest mb-1 font-semibold">Pembayaran Kedaluwarsa / Gagal</span>
                        <h3 class="font-headline-md text-headline-sm text-primary font-medium font-serif">
                            Transaksi Belum Terselesaikan
                        </h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed max-w-sm">
                            Sesuai FR-28, Anda dapat mengulangi transaksi pembayaran untuk pesanan yang sama tanpa membuat ulang pesanan.
                        </p>
                    @else
                        <div class="w-16 h-16 rounded-full bg-secondary-container text-on-secondary-fixed flex items-center justify-center mb-5 shadow-sm">
                            <span class="material-symbols-outlined text-[32px] text-primary">payments</span>
                        </div>
                        <span class="font-label-sm text-label-sm text-secondary uppercase tracking-widest mb-1 font-semibold">Midtrans Snap Sandbox</span>
                        <h3 class="font-headline-md text-headline-sm text-primary font-medium font-serif">
                            Selesaikan Pembayaran DP 30%
                        </h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed max-w-sm">
                            Pesanan tercatat dalam masa tunggu 24 jam (BR-07). Gunakan tombol simulasi webhook di bawah untuk menyelesaikan pembayaran sandbox.
                        </p>
                    @endif

                    <!-- Order Summary Card -->
                    <div class="w-full bg-surface-container-lowest rounded-xl p-5 border border-secondary-container/80 text-left my-5 space-y-2 text-xs">
                        <div class="flex justify-between items-center">
                            <span class="text-secondary">Nomor Pesanan</span>
                            <span class="font-mono font-bold text-primary">{{ $confirmedOrder?->order_number }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-secondary">Snap Token Sandbox</span>
                            <span class="font-mono text-[11px] text-on-surface-variant truncate max-w-[200px]">{{ $snapToken }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-secondary">Total DP 30%</span>
                            <span class="font-bold text-primary font-serif">Rp {{ number_format($this->dpAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-secondary-container/50">
                            <span class="text-secondary">Status Pesanan</span>
                            <span class="font-bold text-primary">{{ $confirmedOrder?->status_label }}</span>
                        </div>
                    </div>

                    <!-- Sandbox Actions -->
                    <div class="w-full flex flex-col gap-2.5">
                        @if($paymentSimulationStatus === 'pending')
                            <button type="button" wire:click="simulatePaymentSuccess" class="w-full py-3.5 px-5 rounded-xl bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800 transition-colors shadow-sm">
                                Simulasi Pembayaran DP Sukses (Webhook Settlement)
                            </button>
                            <button type="button" wire:click="simulatePaymentFailed" class="w-full py-2.5 px-5 rounded-xl border border-red-300 text-red-700 text-xs font-semibold hover:bg-red-50 transition-colors">
                                Simulasi Pembayaran Kedaluwarsa / Gagal
                            </button>
                        @elseif($paymentSimulationStatus === 'failed')
                            <button type="button" wire:click="retryDpPayment" class="w-full py-3.5 px-5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 transition-colors shadow-sm">
                                Ulangi Pembayaran DP (Buat Snap Token Baru)
                            </button>
                        @endif

                        <a href="{{ route('customer.orders') }}" class="w-full py-3 px-5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 transition-colors text-center">
                            Lihat Pesanan Saya &amp; Riwayat
                        </a>
                        <a href="{{ route('home') }}" class="w-full py-2.5 px-5 rounded-xl border border-primary/40 text-primary text-xs font-medium hover:bg-surface-container transition-colors text-center">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
