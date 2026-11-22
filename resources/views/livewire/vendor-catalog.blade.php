<div class="flex flex-col w-full text-on-surface">
    <!-- Top Banner / Atmospheric Micro-Header -->
    <section class="relative w-full bg-surface-container-low/70 py-12 px-6 lg:px-12 border-b border-secondary-container/60">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-end justify-between gap-8">
            <div class="space-y-3 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container text-secondary text-label-sm font-label-sm uppercase tracking-wider border border-secondary-container/80">
                    <span class="material-symbols-outlined text-[15px] text-amber-600 fill-1">verified</span>
                    Direktori Eksklusif Temu Janji
                </div>
                <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight font-serif">
                    Temukan Vendor Terbaik
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
                    Vendor pernikahan terverifikasi di kotamu dengan kurasi rasa, standar kualitas tanpa kompromi, dan integritas harga.
                </p>
            </div>

            <!-- Search Bar Module -->
            <div class="w-full md:w-auto min-w-[320px] lg:min-w-[440px]">
                <div class="relative flex items-center bg-surface-container-lowest rounded-full p-1.5 shadow-[0_8px_24px_-6px_rgba(74,60,49,0.06)] border border-secondary-container/70">
                    <span class="material-symbols-outlined text-secondary ml-4 mr-2 text-[22px]">search</span>
                    <input wire:model.live.debounce.300ms="search" 
                           class="w-full bg-transparent text-primary placeholder-on-surface-variant font-body-md text-body-md outline-none pr-3" 
                           placeholder="Cari vendor, menu, atau kota..." 
                           type="text"/>
                    <button class="shrink-0 bg-primary hover:bg-neutral-800 text-on-primary font-label-md text-label-md px-6 py-3 rounded-full transition-colors duration-200">
                        Cari
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Control Sub-bar (Counter & Sort) -->
    <div class="w-full bg-surface border-b border-secondary-container/50">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Menampilkan <span class="font-label-md text-label-md text-primary font-semibold">{{ $vendors->count() }} Vendor Terverifikasi</span>
                    @if($selectedCategory)
                        dalam kategori <span class="text-primary font-semibold">"{{ $selectedCategory }}"</span>
                    @endif
                    @if($selectedCity)
                        di <span class="text-primary font-semibold">"{{ $selectedCity }}"</span>
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-3">
                <label class="font-label-sm text-label-sm text-secondary uppercase tracking-wider font-semibold" for="sort-select">Urutan:</label>
                <div class="relative">
                    <select wire:model.live="sortBy" class="appearance-none bg-surface-container-lowest text-primary font-body-sm text-body-sm pl-4 pr-10 py-2 rounded-lg cursor-pointer outline-none hover:bg-surface-container-low transition-colors shadow-sm border border-secondary-container/60" id="sort-select">
                        <option value="relevan">Paling Relevan</option>
                        <option value="rating">Rating Tertinggi</option>
                        <option value="harga-rendah">Harga Terendah</option>
                        <option value="harga-tinggi">Harga Tertinggi</option>
                    </select>
                    <span class="material-symbols-outlined pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-secondary text-[18px]">
                        expand_more
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Layout (Sidebar + Cards Grid) -->
    <div class="max-w-7xl mx-auto px-6 lg:px-12 py-12 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- LEFT FILTER SIDEBAR -->
            <aside class="lg:col-span-4 xl:col-span-3 sticky top-28 bg-[#FAF7F0] rounded-2xl p-6 shadow-sm border border-secondary-container/70">
                <div class="flex items-center justify-between pb-4 border-b border-secondary-container/60">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">tune</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-serif">Filter Pencarian</h2>
                    </div>
                    <button wire:click="resetFilters" class="font-label-sm text-label-sm text-secondary hover:text-primary transition-colors underline underline-offset-4">
                        Reset
                    </button>
                </div>

                <div class="space-y-6 pt-5">
                    <!-- Kategori -->
                    <div>
                        <h3 class="font-label-md text-label-md text-primary mb-3 uppercase tracking-wider font-semibold">Kategori Layanan</h3>
                        <div class="space-y-2">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="radio" wire:model.live="selectedCategory" value="" class="w-4 h-4 text-primary focus:ring-0 accent-primary cursor-pointer"/>
                                <span class="font-body-sm text-body-sm {{ empty($selectedCategory) ? 'text-primary font-semibold' : 'text-on-surface-variant' }} group-hover:text-primary transition-colors">
                                    Semua Kategori
                                </span>
                            </label>
                            @foreach($categories as $cat)
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" wire:model.live="selectedCategory" value="{{ $cat->slug }}" class="w-4 h-4 text-primary focus:ring-0 accent-primary cursor-pointer"/>
                                    <span class="font-body-sm text-body-sm {{ $selectedCategory === $cat->slug ? 'text-primary font-semibold' : 'text-on-surface-variant' }} group-hover:text-primary transition-colors">
                                        {{ $cat->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Rentang Anggaran -->
                    <div class="pt-4 border-t border-secondary-container/60">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-label-md text-label-md text-primary uppercase tracking-wider font-semibold">Batas Anggaran</h3>
                            <span class="font-label-sm text-label-sm text-primary font-bold">
                                Rp {{ number_format($maxPrice, 0, ',', '.') }}
                            </span>
                        </div>
                        <input type="range" 
                               wire:model.live.debounce.150ms="maxPrice" 
                               min="10000000" 
                               max="100000000" 
                               step="5000000" 
                               class="w-full accent-primary bg-surface-container-high h-2 rounded-full cursor-pointer appearance-none focus:outline-none"/>
                        <div class="flex justify-between items-center text-secondary font-label-sm text-label-sm mt-1.5">
                            <span>10 Jt</span>
                            <span>50 Jt</span>
                            <span>100 Jt+</span>
                        </div>
                    </div>

                    <!-- Kota -->
                    <div class="pt-4 border-t border-secondary-container/60">
                        <h3 class="font-label-md text-label-md text-primary mb-3 uppercase tracking-wider font-semibold">Kota Lokasi</h3>
                        <select wire:model.live="selectedCity" class="w-full bg-surface-container-lowest text-on-surface font-body-sm text-body-sm px-3.5 py-2.5 rounded-lg outline-none shadow-sm border border-secondary-container/60">
                            <option value="">Semua Kota</option>
                            @foreach($cities as $c)
                                <option value="{{ $c }}">{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Rating Minimum -->
                    <div class="pt-4 border-t border-secondary-container/60">
                        <h3 class="font-label-md text-label-md text-primary mb-3 uppercase tracking-wider font-semibold">Rating Minimum</h3>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" wire:click="$set('minRating', 0)" class="py-2 px-3 rounded-lg text-body-sm font-body-sm {{ $minRating == 0 ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container-lowest text-on-surface hover:bg-secondary-container' }} text-center transition-colors">
                                Semua
                            </button>
                            <button type="button" wire:click="$set('minRating', 4.5)" class="py-2 px-3 rounded-lg text-body-sm font-body-sm {{ $minRating == 4.5 ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container-lowest text-on-surface hover:bg-secondary-container' }} text-center transition-colors">
                                ★ 4.5+
                            </button>
                            <button type="button" wire:click="$set('minRating', 4.8)" class="py-2 px-3 rounded-lg text-body-sm font-body-sm {{ $minRating == 4.8 ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container-lowest text-on-surface hover:bg-secondary-container' }} text-center transition-colors">
                                ★ 4.8+
                            </button>
                            <button type="button" wire:click="$set('minRating', 5.0)" class="py-2 px-3 rounded-lg text-body-sm font-body-sm {{ $minRating == 5.0 ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container-lowest text-on-surface hover:bg-secondary-container' }} text-center transition-colors">
                                ★ 5.0
                            </button>
                        </div>
                    </div>

                    <!-- Reset CTA -->
                    <div class="pt-4">
                        <button type="button" wire:click="resetFilters" class="w-full text-center font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors py-2 border border-secondary-container/60 rounded-xl hover:bg-surface-container-low">
                            Reset Semua Kriteria
                        </button>
                    </div>
                </div>
            </aside>

            <!-- RIGHT MAIN CARDS GRID -->
            <section class="lg:col-span-8 xl:col-span-9">
                @if($vendors->isEmpty())
                    <div class="bg-surface-container-lowest rounded-2xl p-12 text-center border border-secondary-container/70 shadow-sm">
                        <span class="material-symbols-outlined text-4xl text-secondary mb-3">search_off</span>
                        <h3 class="font-headline-sm text-headline-sm text-primary font-serif mb-2">Tidak Ada Vendor Ditemukan</h3>
                        <p class="font-body-md text-on-surface-variant max-w-md mx-auto mb-6">
                            Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh kurasi vendor Temu Janji.
                        </p>
                        <button wire:click="resetFilters" class="px-6 py-2.5 rounded-full bg-primary text-on-primary text-xs font-semibold">
                            Reset Filter
                        </button>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($vendors as $vendor)
                            <article class="group flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-[0_12px_36px_-8px_rgba(74,60,49,0.06)] hover:shadow-xl transition-all duration-300 border border-secondary-container/50">
                                <div class="relative h-60 w-full overflow-hidden bg-surface-container">
                                    <img src="{{ $vendor->image_url }}" alt="{{ $vendor->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"/>
                                    
                                    <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                        @php
                                            $planBadge = $vendor->effectivePlan()?->badge_label;
                                        @endphp
                                        @if($planBadge === 'Premium')
                                            <span class="bg-amber-900 text-amber-100 font-label-sm text-label-sm px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm font-bold">
                                                <span class="material-symbols-outlined text-[13px] fill-1">crown</span>
                                                Badge Premium
                                            </span>
                                        @elseif($planBadge === 'Pro')
                                            <span class="bg-primary text-on-primary font-label-sm text-label-sm px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm font-bold">
                                                <span class="material-symbols-outlined text-[13px] fill-1">verified</span>
                                                Badge Pro
                                            </span>
                                        @elseif($vendor->badge)
                                            <span class="bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm font-semibold">
                                                <span class="material-symbols-outlined text-[13px] fill-1">workspace_premium</span>
                                                {{ $vendor->badge }}
                                            </span>
                                        @endif
                                        <span class="bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm text-label-sm px-2.5 py-1 rounded-full shadow-sm">
                                            {{ $vendor->categoryRef?->name ?? $vendor->category }}
                                        </span>
                                    </div>

                                    <button type="button" 
                                            wire:click="toggleBookmark({{ $vendor->id }})" 
                                            class="absolute top-3 right-3 w-9 h-9 rounded-full bg-surface-container-lowest/90 backdrop-blur-sm flex items-center justify-center text-primary hover:text-red-600 transition-colors shadow-sm">
                                        <span class="material-symbols-outlined text-[18px] {{ in_array($vendor->id, $bookmarked) ? 'text-red-600 fill-1' : '' }}">
                                            favorite
                                        </span>
                                    </button>
                                </div>

                                <div class="p-5 flex flex-col flex-1 justify-between">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-1.5">
                                            <h3 class="font-headline-sm text-[1.2rem] text-primary tracking-tight truncate font-serif">
                                                {{ $vendor->name }}
                                            </h3>
                                            <div class="flex items-center gap-1 shrink-0 text-primary font-label-sm text-label-sm">
                                                <span class="material-symbols-outlined text-[15px] text-amber-600 fill-1">star</span>
                                                <span class="font-bold">{{ number_format($vendor->rating, 1) }}</span>
                                                <span class="text-on-surface-variant">({{ $vendor->reviews_count }})</span>
                                            </div>
                                        </div>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mb-3 leading-relaxed">
                                            {{ $vendor->description }}
                                        </p>
                                        <div class="flex items-center gap-1.5 text-secondary font-body-sm text-[0.8125rem] mb-4">
                                            <span class="material-symbols-outlined text-[16px]">location_on</span>
                                            <span>{{ $vendor->city }}</span>
                                            @if($vendor->capacity)
                                                <span>•</span>
                                                <span>{{ $vendor->capacity }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="pt-4 bg-surface-container-low/40 -mx-5 -mb-5 px-5 py-4 flex items-center justify-between border-t border-secondary-container/40">
                                        <div>
                                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider block text-[0.7rem] font-medium">Harga Mulai</span>
                                            <span class="font-label-md text-label-md text-primary font-bold font-serif">{{ $vendor->formatted_price }}</span>
                                        </div>
                                        <a href="{{ route('vendor.detail', $vendor->slug) }}" class="px-4 py-2 rounded-lg bg-primary hover:bg-neutral-800 text-on-primary font-label-sm text-label-sm transition-colors font-semibold">
                                            Detail
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</div>
