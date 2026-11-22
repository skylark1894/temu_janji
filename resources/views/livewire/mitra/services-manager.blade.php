<div class="w-full flex flex-col">
    <!-- Top Editorial Header & Hero Section -->
    <section class="relative w-full px-6 lg:px-12 max-w-7xl mx-auto pt-10 pb-16">
        <!-- Ambient Blur Ornament -->
        <div class="absolute -top-12 right-1/4 w-96 h-96 bg-primary-container/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-1/2 left-0 w-80 h-80 bg-secondary-container/30 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="flex flex-col max-w-4xl space-y-4">
            <div class="inline-flex items-center gap-2 self-start bg-surface-container px-3.5 py-1.5 rounded-full shadow-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                <span class="font-label-md text-xs uppercase tracking-widest text-on-surface-variant font-semibold">Modul Mitra Atelier 2.0</span>
            </div>
            
            <h1 class="font-display-lg text-3xl sm:text-4xl lg:text-5xl text-on-surface font-serif tracking-tight leading-tight">
                Tampilkan Karya Terbaik, Atur Harga &amp; DP dengan <span class="italic font-display-lg text-primary">Transparansi Total</span>.
            </h1>
            
            <p class="font-body-lg text-base sm:text-lg text-on-surface-variant max-w-2xl leading-relaxed">
                Kemudahan tak tertandingi dalam menyusun katalog eksklusif wedding &amp; pre-wedding, opsi multi-tier bundling, serta penentuan nominal uang muka (DP) dan jadwal pelunasan otomatis yang terpercaya.
            </p>

            <div class="pt-2 flex flex-wrap items-center gap-4 text-on-surface-variant text-sm">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-xl">verified</span>
                    <span class="font-label-md font-medium">Perjanjian Kerja Digital Otomatis</span>
                </div>
                <div class="w-1 h-1 rounded-full bg-outline-variant"></div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-xl">lock</span>
                    <span class="font-label-md font-medium">Escrow Rekening Aman Berlisensi</span>
                </div>
                <div class="w-1 h-1 rounded-full bg-outline-variant"></div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-xl">insights</span>
                    <span class="font-label-md font-medium">Rekomendasi Tarif Berbasis AI</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Success & Limit Error Alerts -->
    @if($successMessage)
        <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full mb-6">
            <div class="p-4 rounded-xl bg-emerald-600/10 border border-emerald-600/30 text-emerald-800 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-emerald-700">check_circle</span>
                    <span class="font-medium text-sm">{{ $successMessage }}</span>
                </div>
                <button wire:click="$set('successMessage', null)" class="text-emerald-700 hover:text-emerald-900">
                    <span class="material-symbols-outlined text-base">close</span>
                </button>
            </div>
        </div>
    @endif

    @if($limitError)
        <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full mb-6">
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-amber-700">workspace_premium</span>
                    <span class="font-medium text-xs sm:text-sm">{{ $limitError }}</span>
                </div>
                <a href="{{ route('mitra.langganan') }}" class="px-4 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold shrink-0 text-center hover:bg-neutral-800">
                    Upgrade Paket Sekarang
                </a>
            </div>
        </div>
    @endif

    <!-- Interactive Studio Workbench: Form + Live Preview Card -->
    <section class="w-full px-6 lg:px-12 max-w-7xl mx-auto pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- LEFT WORKBENCH: Package Editor & Add-ons Configurator (7 Cols) -->
            <div class="lg:col-span-7 flex flex-col space-y-6">
                
                <!-- 1. Interactive Service Package Editor Table & Form -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 shadow-sm space-y-5 relative overflow-hidden">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-outline-variant/30 pb-4">
                        <div>
                            <span class="font-label-sm text-xs uppercase tracking-widest text-primary block font-semibold">
                                Kuota Paket {{ $activePlan?->name ?? 'Free' }}: {{ $activeCount }} / {{ $limitLabel }} Layanan Aktif
                            </span>
                            <h2 class="font-headline-sm text-xl font-serif font-bold text-on-surface">Tabel Paket Layanan Atelier</h2>
                        </div>
                        <div class="flex items-center gap-2">
                            <button wire:click="openAddModal" type="button" class="px-4 py-2 rounded-xl font-semibold bg-secondary-container text-on-secondary-container hover:bg-secondary-fixed transition-all shadow-sm flex items-center gap-1.5 text-xs">
                                <span class="material-symbols-outlined text-sm">add_circle</span>
                                <span>Tambah Layanan</span>
                            </button>
                            <button wire:click="saveChanges" type="button" class="px-4 py-2 rounded-xl font-semibold bg-primary text-on-primary hover:bg-neutral-800 transition-all shadow-sm flex items-center gap-2 text-xs">
                                <span class="material-symbols-outlined text-sm">save</span>
                                <span>Simpan</span>
                            </button>
                        </div>
                    </div>

                    <!-- Packages Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-surface-container-low border-b border-outline-variant/30 text-xs">
                                <tr>
                                    <th class="p-3 font-semibold uppercase tracking-wider text-on-surface-variant">Nama Paket</th>
                                    <th class="p-3 font-semibold uppercase tracking-wider text-on-surface-variant">Kategori</th>
                                    <th class="p-3 font-semibold uppercase tracking-wider text-on-surface-variant">Harga Dasar</th>
                                    <th class="p-3 font-semibold uppercase tracking-wider text-on-surface-variant">DP Min</th>
                                    <th class="p-3 font-semibold uppercase tracking-wider text-on-surface-variant text-right">Status &amp; Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/20 text-xs">
                                @forelse($packages as $pkg)
                                    <tr wire:click="selectPackage({{ $pkg->id }})" 
                                        class="cursor-pointer transition-colors {{ $selectedPackageId == $pkg->id ? 'bg-secondary-container/30 border-l-4 border-primary font-medium' : 'hover:bg-surface-container-low' }}">
                                        <td class="p-3">
                                            <div class="font-semibold text-on-surface flex items-center gap-1.5">
                                                @if($selectedPackageId == $pkg->id)
                                                    <span class="material-symbols-outlined text-sm text-primary fill-1">check_circle</span>
                                                @endif
                                                <span>{{ $pkg->name }}</span>
                                            </div>
                                            <span class="text-[11px] text-on-surface-variant block truncate max-w-[200px]">{{ $pkg->description }}</span>
                                        </td>
                                        <td class="p-3 text-on-surface-variant">{{ $pkg->category?->name ?? 'Katalog' }}</td>
                                        <td class="p-3 font-semibold text-on-surface">Rp {{ number_format($pkg->price, 0, ',', '.') }}</td>
                                        <td class="p-3 text-primary font-semibold">30%</td>
                                        <td class="p-3 text-right space-x-2" wire:click.stop>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $pkg->status === 'active' ? 'bg-emerald-600/10 text-emerald-700' : 'bg-neutral-200 text-neutral-600' }}">
                                                {{ $pkg->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                            <button wire:click="toggleStatus({{ $pkg->id }})" type="button" class="text-[11px] font-semibold text-primary hover:underline">
                                                {{ $pkg->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-4 text-center text-on-surface-variant">Tidak ada paket ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Edit Form -->
                    <div class="bg-surface-container-low p-5 rounded-xl space-y-4 border border-outline-variant/30">
                        <div class="flex items-center justify-between">
                            <span class="font-label-md text-xs text-on-surface font-semibold uppercase tracking-wider flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-sm text-primary">edit_note</span>
                                Sesuaikan Nilai Paket Terpilih
                            </span>
                            <span class="text-[11px] text-on-surface-variant">Update simulasi real-time</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="space-y-1">
                                <label class="text-xs text-on-surface-variant font-medium block">Nama Paket</label>
                                <input wire:model.live="packageName" type="text" class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-lg text-sm text-on-surface border border-outline-variant/40 outline-none focus:border-primary">
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs text-on-surface-variant font-medium block">Kategori Layanan</label>
                                <input wire:model.live="packageCategory" type="text" class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-lg text-sm text-on-surface border border-outline-variant/40 outline-none focus:border-primary">
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs text-on-surface-variant font-medium block">Cakupan Acara</label>
                                <input wire:model.live="packageDuration" type="text" class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-lg text-sm text-on-surface border border-outline-variant/40 outline-none focus:border-primary">
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs text-on-surface-variant font-medium block">Harga Pokok (IDR)</label>
                                <input wire:model.live="packagePrice" type="number" step="500000" class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-lg text-sm font-semibold text-on-surface border border-outline-variant/40 outline-none focus:border-primary">
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs text-on-surface-variant font-medium block">Ketentuan Uang Muka (DP)</label>
                                <select wire:model.live="dpRate" class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-lg text-sm text-on-surface border border-outline-variant/40 outline-none focus:border-primary">
                                    <option value="20">20% dari total nilai</option>
                                    <option value="30">30% (Rekomendasi Standar)</option>
                                    <option value="40">40% dari total nilai</option>
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs text-on-surface-variant font-medium block">Jadwal Pelunasan Final</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <label class="cursor-pointer">
                                        <input wire:model.live="settlementTime" class="peer sr-only" name="settlement_time" type="radio" value="H-14">
                                        <div class="p-2 text-center rounded-lg border border-outline-variant/40 bg-surface-container-lowest peer-checked:bg-secondary-container peer-checked:text-on-secondary-container peer-checked:font-bold text-xs">H-14</div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input wire:model.live="settlementTime" class="peer sr-only" name="settlement_time" type="radio" value="H-7">
                                        <div class="p-2 text-center rounded-lg border border-outline-variant/40 bg-surface-container-lowest peer-checked:bg-secondary-container peer-checked:text-on-secondary-container peer-checked:font-bold text-xs">H-7</div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input wire:model.live="settlementTime" class="peer sr-only" name="settlement_time" type="radio" value="H-3">
                                        <div class="p-2 text-center rounded-lg border border-outline-variant/40 bg-surface-container-lowest peer-checked:bg-secondary-container peer-checked:text-on-secondary-container peer-checked:font-bold text-xs">H-3</div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Live Calculation Pill -->
                    <div class="bg-surface-container p-4 rounded-xl flex items-center justify-between border border-outline-variant/20">
                        <div class="space-y-0.5">
                            <span class="font-label-sm text-[11px] text-on-surface-variant uppercase tracking-wider font-semibold">Perhitungan DP Terkunci ({{ $dpRate }}%)</span>
                            <p class="font-title-lg text-lg text-primary font-bold">Rp {{ number_format($calculatedDp, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-right space-y-0.5">
                            <span class="font-label-sm text-[11px] text-on-surface-variant uppercase tracking-wider font-semibold">Sisa Pelunasan ({{ $settlementTime }})</span>
                            <p class="font-title-lg text-lg text-on-surface font-bold">Rp {{ number_format($calculatedRemaining, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-outline-variant/30">
                        <div class="flex items-center gap-2 text-on-surface-variant text-xs">
                            <span class="material-symbols-outlined text-sm text-primary fill-1">verified</span>
                            <span>Tersimpan otomatis ke katalog atelier publik</span>
                        </div>
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button wire:click="resetValues" type="button" class="flex-1 sm:flex-initial px-4 py-2 rounded-lg border border-outline-variant/40 text-xs font-semibold text-on-surface bg-surface-container-low hover:bg-surface-container transition-colors">
                                Reset
                            </button>
                            <button wire:click="saveChanges" type="button" class="flex-1 sm:flex-initial px-5 py-2 rounded-lg text-xs font-semibold bg-primary text-on-primary hover:bg-neutral-800 transition-all shadow-sm flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-sm">save</span>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 2. Add-on & Extra Services Configurator -->
                <div class="bg-surface-container-lowest p-6 sm:p-8 rounded-2xl border border-outline-variant/30 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="space-y-1">
                            <span class="font-label-sm text-xs uppercase tracking-widest text-primary font-semibold">Kustomisasi Pesanan</span>
                            <h3 class="font-headline-sm text-xl font-serif font-bold text-on-surface">Add-on &amp; Extra Services</h3>
                        </div>
                        <button wire:click="saveChanges" type="button" class="px-4 py-2 rounded-xl text-xs font-semibold bg-primary text-on-primary hover:bg-neutral-800 transition-all shadow-sm flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">save</span>
                            <span>Simpan</span>
                        </button>
                    </div>

                    <p class="text-xs text-on-surface-variant leading-relaxed">
                        Aktifkan opsi pelengkap yang dapat dipilih calon pengantin saat melakukan reservasi online di halaman publik Anda.
                    </p>

                    <!-- Add-on Items -->
                    <div class="space-y-2.5 pt-2">
                        @foreach($addons as $key => $addon)
                            <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-xl border border-outline-variant/20 transition-colors hover:bg-surface-container">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container shrink-0">
                                        <span class="material-symbols-outlined text-lg">{{ $addon['icon'] }}</span>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-on-surface text-sm">{{ $addon['name'] }}</h4>
                                        <p class="text-xs text-on-surface-variant">{{ $addon['desc'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4 shrink-0">
                                    <span class="text-xs font-semibold text-on-surface">+ Rp {{ number_format($addon['price'], 0, ',', '.') }}</span>
                                    <button wire:click="toggleAddon('{{ $key }}')" type="button" 
                                            class="w-12 h-6 rounded-full transition-colors flex items-center px-1 cursor-pointer {{ $addon['active'] ? 'bg-primary justify-end' : 'bg-outline-variant/60 justify-start' }}">
                                        <span class="w-4 h-4 rounded-full bg-white shadow-sm"></span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <!-- RIGHT WORKBENCH: Live Preview Card of the Selected Package (5 Cols) -->
            <div class="lg:col-span-5 flex flex-col space-y-6">
                
                <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-md overflow-hidden sticky top-6">
                    <!-- Image with Badge -->
                    <div class="relative aspect-[16/10] overflow-hidden">
                        <img src="{{ $vendor?->image_url ?? 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=800&q=80' }}" 
                             alt="Package Cover" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-xs font-bold text-primary">
                            {{ $packageCategory }}
                        </span>
                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-primary text-on-primary text-xs font-bold">
                            Pilihan Terpopuler
                        </span>
                    </div>

                    <div class="p-6 space-y-5">
                        <div>
                            <div class="flex items-center justify-between text-xs text-on-surface-variant mb-1">
                                <span class="font-medium">{{ $vendor?->name }}</span>
                                <div class="flex items-center gap-1 text-primary font-bold">
                                    <span class="material-symbols-outlined text-sm fill-1">star</span>
                                    <span>5.0 (142 ulasan)</span>
                                </div>
                            </div>
                            <h3 class="font-display-lg text-xl font-serif font-bold text-on-surface leading-tight">
                                {{ $packageName }}
                            </h3>
                            <p class="text-xs text-on-surface-variant mt-1">{{ $packageDuration }}</p>
                        </div>

                        <!-- Price Breakdown Matrix -->
                        <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/30 space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="text-on-surface-variant">Harga Paket Pokok:</span>
                                <span class="font-semibold text-on-surface">Rp {{ number_format($packagePrice, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-on-surface-variant">Add-on Terpilih:</span>
                                <span class="font-semibold text-on-surface">+ Rp {{ number_format($addonsTotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="h-px bg-outline-variant/30 my-1"></div>
                            <div class="flex justify-between font-bold text-sm">
                                <span class="text-on-surface">Total Nilai Kontrak:</span>
                                <span class="text-primary font-serif">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-emerald-800 font-semibold pt-1">
                                <span>DP Terkunci Escrow ({{ $dpRate }}%):</span>
                                <span>Rp {{ number_format($calculatedDp, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-on-surface-variant text-[11px]">
                                <span>Sisa Pelunasan ({{ $settlementTime }}):</span>
                                <span>Rp {{ number_format($calculatedRemaining, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Feature Checklist -->
                        <div class="space-y-2 text-xs">
                            <span class="font-bold uppercase tracking-wider text-[11px] text-secondary block">Benefit &amp; Ketentuan Paket:</span>
                            <div class="space-y-1.5 text-on-surface-variant">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary text-base">check</span>
                                    <span>Kontrak digital mengikat ditandatangani online</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary text-base">check</span>
                                    <span>DP tersimpan aman dalam escrow rekening bersama</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary text-base">check</span>
                                    <span>Sinkronisasi otomatis ke kalender studio</span>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Public CTA -->
                        <a href="{{ route('vendor.detail', ['slug' => $vendor?->slug ?? 'harmoni-gourmet-banquet']) }}" 
                           class="w-full py-2.5 rounded-xl border border-primary text-primary font-semibold text-xs flex items-center justify-center gap-2 hover:bg-surface-container transition-colors">
                            <span class="material-symbols-outlined text-sm">visibility</span>
                            <span>Pratinjau Tampilan Pengantin</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- 4 Feature Highlights Section -->
    <section class="w-full bg-surface-container-low py-16 px-6 lg:px-12 border-t border-outline-variant/30">
        <div class="max-w-7xl mx-auto space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="font-label-sm text-xs uppercase tracking-widest text-primary font-semibold">Keunggulan Sistem Atelier</span>
                <h2 class="font-display-lg text-2xl sm:text-3xl font-serif text-on-surface">Fitur Unggulan Pengelolaan Tarif Mitra</h2>
                <p class="text-xs sm:text-sm text-on-surface-variant">Dirancang khusus untuk vendor premium agar bisnis berjalan transparan, tertib administratif, dan terlindungi penuh.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-secondary-container flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-xl">payments</span>
                    </div>
                    <h3 class="font-bold text-base font-serif text-on-surface">Dynamic Pricing</h3>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Atur tarif berdasarkan peak season dan hari pernikahan (weekend vs weekday) secara fleksibel.</p>
                </div>

                <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-secondary-container flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-xl">calculate</span>
                    </div>
                    <h3 class="font-bold text-base font-serif text-on-surface">Instant Quote Builder</h3>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Klien mendapatkan kalkulasi penawaran resmi detik itu juga dengan transparansi DP &amp; add-on.</p>
                </div>

                <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-secondary-container flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-xl">layers</span>
                    </div>
                    <h3 class="font-bold text-base font-serif text-on-surface">Multi-tier Bundling</h3>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Gabungkan beberapa layanan sekaligus (misal foto + video drone) menjadi paket diskon menarik.</p>
                </div>

                <div class="p-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-sm space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-secondary-container flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-xl">receipt_long</span>
                    </div>
                    <h3 class="font-bold text-base font-serif text-on-surface">Custom Invoicing</h3>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Faktur digital resmi ber-QR code sah untuk pembukuan vendor dan kwitansi tanda terima pengantin.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Add New Service Modal (FR-10, FR-12) -->
    @if($showAddModal)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
            <form wire:submit="createPackage" class="bg-surface-container-lowest rounded-3xl max-w-lg w-full p-6 sm:p-8 border border-outline-variant/30 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-outline-variant/30 pb-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-primary">Katalog Layanan (FR-10)</span>
                        <h3 class="font-serif font-bold text-xl text-on-surface">Tambah Paket Layanan Baru</h3>
                    </div>
                    <button wire:click="$set('showAddModal', false)" type="button" class="p-1.5 rounded-full hover:bg-surface-container">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="sm:col-span-2 space-y-1">
                        <label class="font-semibold block">Nama Paket Layanan *</label>
                        <input wire:model.defer="newName" type="text" placeholder="Contoh: Paket Intimate Royal Garden" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-sm">
                        @error('newName') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold block">Kategori</label>
                        <select wire:model.defer="newCategoryId" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/40 text-xs">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold block">Harga Tetap (IDR) *</label>
                        <input wire:model.defer="newPrice" type="number" step="500000" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-sm font-semibold">
                        @error('newPrice') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold block">Kapasitas Tamu (Pax)</label>
                        <input wire:model.defer="newPax" type="number" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-sm">
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold block">Satuan</label>
                        <input wire:model.defer="newUnit" type="text" placeholder="paket / pax" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-sm">
                    </div>

                    <div class="sm:col-span-2 space-y-1">
                        <label class="font-semibold block">Deskripsi Layanan *</label>
                        <textarea wire:model.defer="newDescription" rows="2" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-xs"></textarea>
                        @error('newDescription') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="sm:col-span-2 space-y-1">
                        <label class="font-semibold block">URL Foto Layanan (pisah dengan koma, maks {{ $activePlan?->max_images_per_service ?? 3 }} foto)</label>
                        <input wire:model.defer="newImagesText" type="text" placeholder="https://..." class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-xs">
                        @error('newImagesText') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-outline-variant/20">
                    <button wire:click="$set('showAddModal', false)" type="button" class="px-4 py-2 rounded-xl border border-outline-variant/40 text-xs font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800">Simpan &amp; Aktifkan</button>
                </div>
            </form>
        </div>
    @endif
</div>

