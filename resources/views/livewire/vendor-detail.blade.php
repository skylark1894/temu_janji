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
                    $gallery = $vendor->gallery ?? [$vendor->image_url];
                    $currentImage = $gallery[$activeImageIndex] ?? $vendor->image_url;
                @endphp
                <img alt="{{ $vendor->name }}" 
                     class="w-full h-[340px] md:h-[480px] object-cover group-hover:scale-[1.02] transition-transform duration-700 ease-out" 
                     src="{{ $currentImage }}"/>
                
                <div class="absolute bottom-4 left-4 bg-surface-container-lowest/90 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-secondary-container shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-xs text-primary fill-1">star</span>
                    <span class="text-xs font-semibold text-primary tracking-wide uppercase">Koleksi Signature Wedding 2026</span>
                </div>
            </div>

            <!-- Thumbnails Grid -->
            <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-3">
                @foreach($gallery as $idx => $img)
                    @if($loop->iteration <= 4)
                        <div wire:click="$set('activeImageIndex', {{ $idx }})" 
                             class="overflow-hidden rounded-2xl border {{ $activeImageIndex === $idx ? 'border-primary ring-2 ring-primary' : 'border-secondary-container' }} relative group h-[162px] md:h-[114px] cursor-pointer">
                            <img alt="{{ $vendor->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" src="{{ $img }}"/>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-2.5">
                                <span class="text-xs text-white font-medium">
                                    {{ $vendor->themes[$idx]['name'] ?? 'Galeri ' . ($idx + 1) }}
                                </span>
                            </div>
                        </div>
                    @endif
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
                        {{ $vendor->category }}
                    </span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-surface-container-lowest text-primary border border-primary">
                        Terverifikasi <span class="material-symbols-outlined text-[13px] fill-1">verified</span>
                    </span>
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
                        Pilihan Paket ({{ $vendor->packages->count() }})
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
                            <span class="material-symbols-outlined text-lg">restaurant_menu</span>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-secondary font-semibold">Konsep Menu</p>
                            <p class="text-sm font-semibold text-primary mt-0.5">Buffet & Food Stalls (Pondokan)</p>
                        </div>
                    </div>
                    <div class="bg-surface-container-lowest border border-secondary-container rounded-xl p-4 flex flex-col items-start gap-2 shadow-sm">
                        <div class="w-9 h-9 rounded-full bg-surface-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-lg">verified_user</span>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-secondary font-semibold">Layanan Khusus</p>
                            <p class="text-sm font-semibold text-primary mt-0.5">Free Food Tasting 6 Pax</p>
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
                    
                    @foreach($vendor->packages as $pkg)
                        <div wire:click="selectPackage({{ $pkg->id }})" 
                             class="p-6 rounded-2xl border-2 transition-all cursor-pointer {{ $selectedPackageId === $pkg->id ? 'border-primary bg-surface-container-low/80 shadow-md ring-2 ring-primary' : 'border-secondary-container bg-surface-container-lowest hover:border-primary/50' }}">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-headline-sm text-lg font-bold text-primary font-serif">{{ $pkg->name }}</h3>
                                        @if($pkg->is_popular)
                                            <span class="px-2.5 py-0.5 rounded-full bg-primary text-on-primary text-[10px] font-semibold uppercase">Paling Populer</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-on-surface-variant mt-1">{{ $pkg->description }}</p>
                                </div>
                                <div class="text-left sm:text-right">
                                    <span class="font-headline-sm text-2xl font-bold text-primary font-serif">{{ $pkg->formatted_price }}</span>
                                    <span class="text-xs text-secondary block font-medium">Kapasitas Dasar: {{ $pkg->pax }} Tamu</span>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-secondary-container/60">
                                <span class="text-[11px] uppercase tracking-wider font-semibold text-secondary block mb-2">Item Termasuk:</span>
                                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-primary">
                                    @foreach($pkg->features as $item)
                                        <li class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-[15px] text-emerald-600">check</span>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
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
                </div>

                <!-- Availability Calendar -->
                <div class="mb-5">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-semibold uppercase tracking-wider text-primary">Cek Ketersediaan Tanggal</label>
                        <span class="text-xs font-semibold text-primary">Oktober 2026</span>
                    </div>
                    
                    <!-- Calendar View -->
                    <div class="bg-surface-container-lowest rounded-xl p-3 border border-[#E8DCC4]">
                        <div class="grid grid-cols-7 text-center text-[10px] text-secondary font-semibold mb-2">
                            <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
                        </div>
                        <div class="grid grid-cols-7 text-center text-xs gap-y-1.5 font-medium">
                            <span class="text-secondary/40 text-[11px]">28</span>
                            <span class="text-secondary/40 text-[11px]">29</span>
                            <span class="text-secondary/40 text-[11px]">30</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">1</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">2</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">3</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">4</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">5</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">6</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">7</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">8</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">9</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">10</span>
                            <span class="line-through text-neutral-400 py-1" title="Sudah Terisi">11</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">12</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">13</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">14</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">15</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">16</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">17</span>
                            <span class="line-through text-neutral-400 py-1" title="Sudah Terisi">18</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">19</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">20</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">21</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">22</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">23</span>
                            <!-- Selected Date 24 -->
                            <div class="relative py-1 bg-primary text-white rounded font-bold cursor-pointer">
                                24
                                <span class="absolute bottom-0.5 left-1/2 -translate-x-1/2 w-1 h-1 bg-white rounded-full"></span>
                            </div>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">25</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">26</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">27</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">28</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">29</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">30</span>
                            <span class="py-1 cursor-pointer hover:bg-[#F3EBDD] rounded">31</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-[11px] text-secondary mt-2 px-1">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-primary inline-block"></span>
                            Tanggal Dipilih (24 Okt)
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="line-through text-neutral-400">11</span>
                            Sudah Terisi
                        </span>
                    </div>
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
</div>
