<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-8 text-on-surface">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-body-sm text-secondary mb-6 font-body-sm">
        <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
        <span class="text-outline-variant font-light">/</span>
        <a class="hover:text-primary transition-colors" href="{{ route('vendor.catalog') }}">Katalog Vendor</a>
        <span class="text-outline-variant font-light">/</span>
        <a class="hover:text-primary transition-colors" href="{{ route('vendor.catalog', ['category' => $vendor->category]) }}">{{ $vendor->category }}</a>
        <span class="text-outline-variant font-light">/</span>
        <span class="text-primary font-medium tracking-tight">{{ $vendor->name }}</span>
    </nav>

    <!-- Editorial Gallery Layout -->
    <section class="mb-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3">
            <!-- Main Hero Photo -->
            <div class="lg:col-span-8 overflow-hidden rounded-2xl border border-secondary-container relative group">
                @php
                    $gallery = !empty($vendor->gallery) ? array_values($vendor->gallery) : [$vendor->image_url];
                    $currentImage = $gallery[$activeImageIndex] ?? $vendor->image_url;
                @endphp
                <img alt="{{ $vendor->name }}" 
                     class="w-full h-[340px] md:h-[480px] object-cover group-hover:scale-[1.02] transition-transform duration-700 ease-out" 
                     src="{{ $currentImage }}"/>
                
                <div class="absolute bottom-4 left-4 bg-surface-container-lowest/90 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-secondary-container shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-xs text-primary fill-1">star</span>
                    <span class="text-xs font-semibold text-primary tracking-wide uppercase">{{ $vendor->badge ?? 'Koleksi Signature Wedding 2026' }}</span>
                </div>
            </div>

            <!-- Thumbnails Grid -->
            <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-3 lg:max-h-[480px] lg:overflow-y-auto lg:pr-1">
                @foreach($gallery as $idx => $img)
                    <div wire:click="$set('activeImageIndex', {{ $idx }})" 
                         class="overflow-hidden rounded-2xl border {{ $activeImageIndex === $idx ? 'border-primary ring-2 ring-primary' : 'border-secondary-container' }} relative group h-[162px] md:h-[114px] shrink-0 cursor-pointer">
                        <img alt="{{ $vendor->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" src="{{ $img }}"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-2.5">
                            <span class="text-xs text-white font-medium">
                                {{ $vendor->themes[$idx]['name'] ?? 'Galeri ' . ($idx + 1) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Two Column Main Body -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- LEFT COLUMN (8 cols) -->
        <div class="lg:col-span-8 flex flex-col space-y-8">
            <!-- Header Info -->
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-surface-container text-on-surface border border-secondary-container">
                        {{ $vendor->categoryRef?->name ?? $vendor->category }}
                    </span>
                    @if($planBadge === 'Premium')
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-900 text-amber-100">
                            <span class="material-symbols-outlined text-[13px] fill-1">crown</span> Badge Premium
                        </span>
                    @elseif($planBadge === 'Pro')
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-primary text-on-primary">
                            <span class="material-symbols-outlined text-[13px] fill-1">verified</span> Badge Pro
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-surface-container-lowest text-primary border border-primary">
                            Terverifikasi <span class="material-symbols-outlined text-[13px] fill-1">verified</span>
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1 text-xs font-medium text-secondary ml-1">
                        <span class="material-symbols-outlined text-amber-500 text-sm fill-1">star</span>
                        <strong class="text-primary font-semibold">{{ number_format($vendor->rating, 1) }}</strong> ({{ $vendor->reviews_count }} Ulasan)
                    </span>
                    <span class="text-xs text-secondary flex items-center gap-0.5">
                        <span class="material-symbols-outlined text-xs">location_on</span>
                        {{ $vendor->city }} & Sekitarnya
                    </span>
                </div>
                <h1 class="font-headline-lg text-primary text-3xl md:text-4xl lg:text-5xl font-normal tracking-tight leading-tight mb-2 font-serif">
                    {{ $vendor->name }}
                </h1>
                <p class="text-secondary text-sm md:text-base leading-relaxed">
                    {{ $vendor->description }}
                </p>
            </div>

            <!-- Interactive Tabs Navigation -->
            <div class="border-b border-surface-container-highest">
                <div class="flex items-center gap-8 -mb-px">
                    <button type="button" 
                            wire:click="$set('activeTab', 'deskripsi')" 
                            class="pb-3 text-sm md:text-base font-semibold tracking-wide transition-colors {{ $activeTab === 'deskripsi' ? 'border-b-2 border-primary text-primary' : 'border-b-2 border-transparent text-secondary hover:text-primary' }}">
                        Deskripsi & Tema
                    </button>
                    <button type="button" 
                            wire:click="$set('activeTab', 'paket')" 
                            class="pb-3 text-sm md:text-base font-semibold tracking-wide transition-colors {{ $activeTab === 'paket' ? 'border-b-2 border-primary text-primary' : 'border-b-2 border-transparent text-secondary hover:text-primary' }}">
                        Pilihan Paket ({{ $activePackages->count() }})
                    </button>
                    <button type="button" 
                            wire:click="$set('activeTab', 'ulasan')" 
                            class="pb-3 text-sm md:text-base font-semibold tracking-wide transition-colors {{ $activeTab === 'ulasan' ? 'border-b-2 border-primary text-primary' : 'border-b-2 border-transparent text-secondary hover:text-primary' }}">
                        Ulasan Pengantin ({{ $vendor->reviews->count() }})
                    </button>
                </div>
            </div>

            @if($activeTab === 'deskripsi')
                <!-- Highlight Spec Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-surface-container-lowest border border-secondary-container rounded-xl p-4 flex flex-col items-start gap-2 shadow-sm">
                        <div class="w-9 h-9 rounded-full bg-surface-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-lg">group</span>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-secondary font-semibold">Kapasitas Tamu</p>
                            <p class="text-sm font-semibold text-primary mt-0.5">{{ $vendor->capacity ?? 'Untuk 100 - 500 Tamu' }}</p>
                        </div>
                    </div>
                    <div class="bg-surface-container-lowest border border-secondary-container rounded-xl p-4 flex flex-col items-start gap-2 shadow-sm">
                        <div class="w-9 h-9 rounded-full bg-surface-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-lg">payments</span>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-secondary font-semibold">Rentang Harga</p>
                            <p class="text-sm font-semibold text-primary mt-0.5">{{ $vendor->price_range ?? ('Mulai ' . $vendor->formatted_price) }}</p>
                        </div>
                    </div>
                    <div class="bg-surface-container-lowest border border-secondary-container rounded-xl p-4 flex flex-col items-start gap-2 shadow-sm">
                        <div class="w-9 h-9 rounded-full bg-surface-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-lg">verified_user</span>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-secondary font-semibold">Konsep Unggulan</p>
                            <p class="text-sm font-semibold text-primary mt-0.5">{{ $vendor->themes[0]['name'] ?? ($vendor->badge ?? 'Proteksi Kontrak & Escrow') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Tema Presentasi Meja -->
                @if($vendor->themes)
                    <div class="pt-4">
                        <h2 class="font-headline-sm text-xl text-primary font-semibold mb-4 font-serif">
                            Tema & Presentasi Khusus yang Tersedia
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($vendor->themes as $theme)
                                <div class="bg-surface-container-low/60 border border-secondary-container rounded-xl p-4">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="material-symbols-outlined text-primary text-base">check</span>
                                        <h3 class="text-sm font-semibold text-primary font-serif">{{ $theme['name'] }}</h3>
                                    </div>
                                    <p class="text-xs text-on-surface-variant leading-relaxed pl-6">{{ $theme['desc'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Inclusions Checklist -->
                <div class="pt-4">
                    <h2 class="font-headline-sm text-xl text-primary font-semibold mb-4 font-serif">
                        Termasuk dalam Standar Layanan
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($vendor->features ?? [] as $feat)
                            <div class="flex items-start gap-2.5 text-xs text-primary bg-surface-container-lowest p-3 rounded-xl border border-secondary-container/60 shadow-sm">
                                <span class="material-symbols-outlined text-primary text-base mt-0.5 shrink-0 fill-1">check_circle</span>
                                <span class="leading-relaxed">{{ $feat }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

            @elseif($activeTab === 'paket')
                <!-- Package Tiers -->
                <div class="space-y-4">
                    <h2 class="font-headline-sm text-xl text-primary font-semibold mb-2 font-serif">
                        Pilihan Paket Pernikahan
                    </h2>
                    <p class="text-xs text-secondary mb-4">Klik paket untuk memilih dan memperbarui rincian kalkulasi di samping.</p>
                    
                    @forelse($activePackages as $pkg)
                        @php
                            $pkgPhotos = !empty($pkg->images) ? array_values($pkg->images) : [$vendor->image_url];
                        @endphp
                        <div wire:click="selectPackage({{ $pkg->id }})" 
                             class="p-6 rounded-2xl border-2 transition-all cursor-pointer {{ $selectedPackageId === $pkg->id ? 'border-primary bg-surface-container-low/80 shadow-md ring-2 ring-primary' : 'border-secondary-container bg-surface-container-lowest hover:border-primary/50' }}">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-3">
                                <div class="flex items-start gap-3.5">
                                    <div wire:click.stop="openPackageDetail({{ $pkg->id }})" class="relative w-20 h-20 rounded-xl overflow-hidden border border-secondary-container shrink-0 group/thumb">
                                        <img src="{{ $pkgPhotos[0] }}" alt="{{ $pkg->name }}" class="w-full h-full object-cover group-hover/thumb:scale-105 transition-transform">
                                        @if(count($pkgPhotos) > 1)
                                            <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-black/75 text-white text-[9px] font-bold">
                                                +{{ count($pkgPhotos) }} Foto
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 wire:click.stop="openPackageDetail({{ $pkg->id }})" class="font-headline-sm text-lg font-bold text-primary font-serif hover:underline">{{ $pkg->name }}</h3>
                                            <span class="px-2 py-0.5 rounded-full bg-surface-container border border-secondary-container text-[10px] font-semibold uppercase">{{ $pkg->tier ?? 'standard' }}</span>
                                            @if($pkg->is_popular)
                                                <span class="px-2.5 py-0.5 rounded-full bg-primary text-on-primary text-[10px] font-semibold uppercase">Paling Populer</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-on-surface-variant mt-1 line-clamp-2">{{ $pkg->description }}</p>
                                    </div>
                                </div>
                                <div class="text-left sm:text-right shrink-0">
                                    <span class="font-headline-sm text-2xl font-bold text-primary font-serif">{{ $pkg->formatted_price }}</span>
                                    <span class="text-xs text-secondary block font-medium">Kapasitas Dasar: {{ $pkg->pax }} {{ ucfirst($pkg->unit ?? 'Tamu') }}</span>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-secondary-container/60 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                                <div class="flex-1">
                                    <span class="text-[11px] uppercase tracking-wider font-semibold text-secondary block mb-2">Item Termasuk:</span>
                                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-primary">
                                        @foreach($pkg->features ?? [] as $item)
                                            <li class="flex items-center gap-2">
                                                <span class="material-symbols-outlined text-[15px] text-emerald-600">check</span>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="flex items-center gap-2 shrink-0" wire:click.stop>
                                    <button type="button" wire:click="openPackageDetail({{ $pkg->id }})" class="px-4 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 transition-colors flex items-center gap-1.5 shadow-sm">
                                        <span class="material-symbols-outlined text-sm">visibility</span>
                                        <span>Lihat Detail Paket</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 rounded-2xl bg-surface-container-low border border-secondary-container text-center text-xs text-on-surface-variant">
                            Saat ini belum ada paket aktif untuk vendor ini.
                        </div>
                    @endforelse
                </div>

            @elseif($activeTab === 'ulasan')
                <!-- Reviews Tab -->
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="font-headline-sm text-xl text-primary font-semibold font-serif">Ulasan Pasangan Pengantin</h2>
                            <p class="text-xs text-secondary mt-0.5">Cerita pengalaman langsung dari pasangan yang telah mempercayakan harinya.</p>
                        </div>
                        <div class="flex items-center gap-2 bg-surface-container p-2.5 rounded-xl border border-secondary-container">
                            <span class="material-symbols-outlined text-amber-500 fill-1">star</span>
                            <span class="font-bold text-base text-primary">{{ number_format($vendor->rating, 1) }}</span>
                            <span class="text-xs text-secondary">/ 5.0</span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach($vendor->reviews as $rev)
                            <article class="bg-surface-container-lowest border border-secondary-container rounded-2xl p-6 shadow-sm">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $rev->avatar_url }}" alt="{{ $rev->author_name }}" class="w-10 h-10 rounded-full object-cover border border-secondary-container">
                                        <div>
                                            <h4 class="text-sm font-bold text-primary font-serif">{{ $rev->couple_names ?? $rev->author_name }}</h4>
                                            <p class="text-[11px] text-secondary">{{ $rev->role_label }}</p>
                                        </div>
                                    </div>
                                    <div class="flex text-amber-500">
                                        @for($i = 0; $i < (int)$rev->rating; $i++)
                                            <span class="material-symbols-outlined text-sm fill-1">star</span>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-xs md:text-sm text-primary leading-relaxed italic bg-surface-container-low/40 p-4 rounded-xl border border-secondary-container/30">
                                    "{{ $rev->content }}"
                                </p>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- RIGHT COLUMN (Sticky Booking & Inquiry Card -> 4 cols) -->
        <aside class="lg:col-span-4 sticky top-28">
            <div class="bg-[#F3EBDD] rounded-2xl border border-[#E8DCC4] p-6 shadow-sm">
                <!-- Price Tag -->
                <div class="mb-5 pb-5 border-b border-[#E0D3BC]">
                    <p class="text-xs uppercase tracking-wider text-secondary font-semibold">Harga Paket Terpilih</p>
                    <div class="flex items-baseline gap-2 mt-1">
                        <span class="font-headline-lg font-normal text-3xl md:text-4xl text-primary tracking-tight font-serif">
                            {{ $selectedPackage ? $selectedPackage->formatted_price : $vendor->formatted_price }}
                        </span>
                    </div>
                    <p class="text-xs text-secondary mt-1 font-medium">
                        {{ $selectedPackage ? $selectedPackage->name : 'Paket Standar' }} (Kapasitas {{ $guestCount }} Tamu)
                    </p>
                    @if($selectedPackage)
                        <button type="button" wire:click="openPackageDetail({{ $selectedPackage->id }})" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                            <span class="material-symbols-outlined text-sm">open_in_new</span>
                            <span>Lihat Detail &amp; Foto Paket Ini</span>
                        </button>
                    @endif
                </div>

                <!-- Dynamic Availability Calendar (FR-11, BR-04) -->
                <div class="mb-5">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-semibold uppercase tracking-wider text-primary">Cek Ketersediaan Tanggal</label>
                        <div class="flex items-center gap-1.5">
                            <button type="button" wire:click="prevMonth" class="p-1 rounded hover:bg-[#E8DCC4] text-primary">
                                <span class="material-symbols-outlined text-base">chevron_left</span>
                            </button>
                            <span class="text-xs font-semibold text-primary capitalize">{{ $monthLabel }}</span>
                            <button type="button" wire:click="nextMonth" class="p-1 rounded hover:bg-[#E8DCC4] text-primary">
                                <span class="material-symbols-outlined text-base">chevron_right</span>
                            </button>
                        </div>
                    </div>
                    
                    <div class="bg-surface-container-lowest rounded-xl p-3 border border-[#E8DCC4]">
                        <div class="grid grid-cols-7 text-center text-[10px] text-secondary font-semibold mb-2">
                            <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                        </div>
                        <div class="grid grid-cols-7 text-center text-xs gap-1 font-medium">
                            @foreach($calendarDays as $cell)
                                @if(is_null($cell))
                                    <span></span>
                                @elseif($cell['unavailable'])
                                    <span class="line-through text-neutral-400 py-1 cursor-not-allowed" title="Tidak tersedia">{{ $cell['day'] }}</span>
                                @elseif($cell['selected'])
                                    <button type="button" wire:click="selectDate('{{ $cell['date'] }}')" class="relative py-1 bg-primary text-white rounded font-bold cursor-pointer">
                                        {{ $cell['day'] }}
                                        <span class="absolute bottom-0.5 left-1/2 -translate-x-1/2 w-1 h-1 bg-white rounded-full"></span>
                                    </button>
                                @else
                                    <button type="button" wire:click="selectDate('{{ $cell['date'] }}')" class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded text-primary">
                                        {{ $cell['day'] }}
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-[11px] text-secondary mt-2 px-1">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-primary inline-block"></span>
                            Dipilih ({{ \Carbon\Carbon::parse($bookingDate)->format('d M Y') }})
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="line-through text-neutral-400">11</span>
                            Terpesan/Blokir
                        </span>
                    </div>

                    @if($bookingError)
                        <div class="mt-2 p-2.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-[11px] font-medium">
                            {{ $bookingError }}
                        </div>
                    @endif
                </div>

                <!-- Form Fields -->
                <div class="space-y-4 mb-6">
                    <!-- Guest Stepper -->
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-primary mb-1.5">Jumlah Tamu</label>
                        <div class="flex items-center bg-surface-container-lowest rounded-xl border border-[#E8DCC4] p-1">
                            <button type="button" wire:click="decreaseGuests" class="w-10 h-9 rounded-lg flex items-center justify-center text-primary hover:bg-[#F3EBDD] transition-colors">
                                <span class="material-symbols-outlined text-base">remove</span>
                            </button>
                            <div class="flex-1 text-center font-semibold text-sm text-primary">
                                <span>{{ $guestCount }}</span> Tamu Undangan
                            </div>
                            <button type="button" wire:click="increaseGuests" class="w-10 h-9 rounded-lg flex items-center justify-center text-primary hover:bg-[#F3EBDD] transition-colors">
                                <span class="material-symbols-outlined text-base">add</span>
                            </button>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-primary mb-1.5">Catatan Khusus</label>
                        <textarea wire:model="notes" 
                                  rows="2" 
                                  class="w-full text-xs rounded-xl border border-[#E8DCC4] bg-surface-container-lowest text-primary placeholder:text-neutral-400 focus:outline-none focus:ring-1 focus:ring-primary p-2.5 resize-none leading-relaxed" 
                                  placeholder="Preferensi menu, alergi, atau request food tasting..."></textarea>
                    </div>
                </div>

                <!-- Action CTAs -->
                <div class="space-y-2.5">
                    <button type="button" 
                            wire:click="proceedToCheckout" 
                            class="w-full bg-primary hover:bg-neutral-800 text-on-primary font-semibold text-sm py-3.5 px-4 rounded-xl transition-all shadow-md flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-base">shopping_cart_checkout</span>
                        <span>Lanjut ke Checkout Pesanan</span>
                    </button>
                    <a href="https://wa.me/6281234567890?text=Halo%20Temu%20Janji,%20saya%20tertarik%20dengan%20vendor%20{{ urlencode($vendor->name) }}" 
                       target="_blank" 
                       class="w-full bg-transparent hover:bg-white text-primary border border-primary font-medium text-sm py-3 px-4 rounded-xl transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-base">chat</span>
                        <span>Tanya Vendor (WhatsApp)</span>
                    </a>
                </div>

                <!-- Escrow & Guarantee Note -->
                <div class="mt-5 pt-4 border-t border-[#E0D3BC] flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-primary text-base mt-0.5 fill-1">shield_with_heart</span>
                    <p class="text-[11px] leading-relaxed text-secondary">
                        Pembayaran aman terlindungi sistem <strong class="text-primary font-semibold">Escrow Temu Janji</strong>. DP diteruskan ke vendor hanya setelah konfirmasi tanggal disetujui.
                    </p>
                </div>
            </div>
        </aside>

    </div>

    <!-- Package Detail & Gallery Lightbox Modal -->
    @if($detailPackage)
        @php
            $modalPhotos = !empty($detailPackage->images) ? array_values($detailPackage->images) : [$vendor->image_url];
            $activeModalPhoto = $modalPhotos[$detailPackageImageIndex] ?? $modalPhotos[0];
            $dpAmount = (int) round($detailPackage->price * 0.30);
            $remainingAmount = (int) $detailPackage->price - $dpAmount;
        @endphp
        <div class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" wire:click.self="closePackageDetail">
            <div class="bg-surface-container-lowest rounded-3xl max-w-3xl w-full overflow-hidden border border-secondary-container shadow-2xl my-8">
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-secondary-container/60 flex items-center justify-between gap-4 bg-surface-container-low/60">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-surface-container border border-secondary-container text-[10px] font-bold uppercase text-primary">
                                Tier {{ strtoupper($detailPackage->tier ?? 'standard') }}
                            </span>
                            @if($detailPackage->is_popular)
                                <span class="px-2.5 py-0.5 rounded-full bg-primary text-on-primary text-[10px] font-bold uppercase">Paling Populer</span>
                            @endif
                            <span class="text-xs text-secondary">{{ $vendor->name }} &bull; {{ $detailPackage->city ?? $vendor->city }}</span>
                        </div>
                        <h3 class="font-headline-sm text-xl sm:text-2xl font-bold text-primary font-serif mt-1">{{ $detailPackage->name }}</h3>
                    </div>
                    <button type="button" wire:click="closePackageDetail" class="w-9 h-9 rounded-full bg-surface-container hover:bg-surface-container-high flex items-center justify-center text-primary shrink-0">
                        <span class="material-symbols-outlined text-lg">close</span>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6 max-h-[78vh] overflow-y-auto space-y-6">
                    <!-- Package Photo Viewer -->
                    <div class="space-y-3">
                        <div class="relative aspect-[16/9] rounded-2xl overflow-hidden bg-surface-container border border-secondary-container">
                            <img src="{{ $activeModalPhoto }}" alt="{{ $detailPackage->name }}" class="w-full h-full object-cover">
                            <span class="absolute bottom-3 right-3 px-3 py-1 rounded-full bg-black/70 text-white text-xs font-semibold">
                                Foto {{ $detailPackageImageIndex + 1 }} / {{ count($modalPhotos) }}
                            </span>
                        </div>

                        @if(count($modalPhotos) > 1)
                            <div class="flex items-center gap-2.5 overflow-x-auto pb-1">
                                @foreach($modalPhotos as $mIdx => $mImg)
                                    <button type="button" wire:click="$set('detailPackageImageIndex', {{ $mIdx }})"
                                            class="relative w-20 h-16 rounded-xl overflow-hidden shrink-0 border-2 transition-all {{ $detailPackageImageIndex === $mIdx ? 'border-primary ring-2 ring-primary' : 'border-secondary-container opacity-75 hover:opacity-100' }}">
                                        <img src="{{ $mImg }}" alt="Thumbnail {{ $mIdx + 1 }}" class="w-full h-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Pricing & Specs Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="p-4 rounded-2xl bg-surface-container-low border border-secondary-container/70">
                            <span class="text-[11px] uppercase tracking-wider text-secondary font-semibold block">Harga Paket</span>
                            <span class="font-serif font-bold text-xl text-primary mt-0.5 block">{{ $detailPackage->formatted_price }}</span>
                            <span class="text-[11px] text-secondary">Kapasitas: {{ $detailPackage->pax }} {{ $detailPackage->unit ?? 'pax' }}</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
                            <span class="text-[11px] uppercase tracking-wider text-emerald-800 font-semibold block">Uang Muka (DP 30%)</span>
                            <span class="font-serif font-bold text-xl text-emerald-900 mt-0.5 block">Rp {{ number_format($dpAmount, 0, ',', '.') }}</span>
                            <span class="text-[11px] text-emerald-800">Kunci tanggal di Escrow</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-surface-container-low border border-secondary-container/70">
                            <span class="text-[11px] uppercase tracking-wider text-secondary font-semibold block">Sisa Pelunasan (H-7)</span>
                            <span class="font-serif font-bold text-xl text-primary mt-0.5 block">Rp {{ number_format($remainingAmount, 0, ',', '.') }}</span>
                            <span class="text-[11px] text-secondary">70% sebelum hari acara</span>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-1.5">
                        <h4 class="text-xs uppercase tracking-wider font-bold text-secondary">Deskripsi Paket Layanan</h4>
                        <p class="text-sm text-primary leading-relaxed">{{ $detailPackage->description ?: 'Paket layanan pernikahan lengkap terkurasi.' }}</p>
                    </div>

                    <!-- Inclusions -->
                    <div class="space-y-2.5">
                        <h4 class="text-xs uppercase tracking-wider font-bold text-secondary">Rincian Item &amp; Fasilitas Termasuk</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @forelse($detailPackage->features ?? [] as $feat)
                                <div class="flex items-start gap-2 p-3 rounded-xl bg-surface-container-low/70 border border-secondary-container/60 text-xs text-primary">
                                    <span class="material-symbols-outlined text-emerald-600 text-base shrink-0">check_circle</span>
                                    <span>{{ $feat }}</span>
                                </div>
                            @empty
                                <p class="text-xs text-secondary italic">Hubungi vendor untuk detail penyesuaian item.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-secondary-container/60 bg-surface-container-low/60 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <span class="text-xs text-secondary">Tanggal dipilih: <strong class="text-primary">{{ \Carbon\Carbon::parse($bookingDate)->format('d M Y') }}</strong></span>
                    <div class="flex items-center gap-2.5 w-full sm:w-auto">
                        <button type="button" wire:click="closePackageDetail" class="flex-1 sm:flex-initial px-4 py-2.5 rounded-xl border border-secondary-container text-xs font-semibold text-primary hover:bg-surface-container">
                            Tutup
                        </button>
                        <button type="button" wire:click="proceedToCheckout" class="flex-1 sm:flex-initial px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 flex items-center justify-center gap-1.5 shadow-sm">
                            <span class="material-symbols-outlined text-sm">shopping_cart_checkout</span>
                            <span>Pilih &amp; Lanjut Checkout</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
