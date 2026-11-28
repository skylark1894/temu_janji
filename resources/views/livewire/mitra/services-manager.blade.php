<div class="w-full flex flex-col">
    <!-- Top Editorial Header & Hero Section -->
    <section class="relative w-full px-6 lg:px-12 max-w-7xl mx-auto pt-10 pb-12">
        <div class="absolute -top-12 right-1/4 w-96 h-96 bg-primary-container/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-1/2 left-0 w-80 h-80 bg-secondary-container/30 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div class="flex flex-col max-w-3xl space-y-4">
                <div class="inline-flex items-center gap-2 self-start bg-surface-container px-3.5 py-1.5 rounded-full shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                    <span class="font-label-md text-xs uppercase tracking-widest text-on-surface-variant font-semibold">Modul Mitra Atelier 2.0</span>
                </div>

                <h1 class="font-display-lg text-3xl sm:text-4xl lg:text-5xl text-on-surface font-serif tracking-tight leading-tight">
                    Tampilkan Karya Terbaik, Atur Harga &amp; DP dengan <span class="italic font-display-lg text-primary">Transparansi Total</span>.
                </h1>

                <p class="font-body-lg text-base sm:text-lg text-on-surface-variant max-w-2xl leading-relaxed">
                    Kelola paket multi-tier (Bronze, Silver, Gold), foto layanan, daftar fasilitas paket, serta simulasi uang muka (DP) dan jadwal pelunasan otomatis.
                </p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('mitra.profil') }}" class="px-4 py-2.5 rounded-xl bg-surface-container-lowest border border-primary/40 text-xs font-semibold text-primary hover:bg-surface-container flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-base">photo_library</span>
                    <span>Kelola Banner &amp; Galeri Etalase</span>
                </a>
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
                                    <th class="p-3 font-semibold uppercase tracking-wider text-on-surface-variant">Tier &amp; Pax</th>
                                    <th class="p-3 font-semibold uppercase tracking-wider text-on-surface-variant">Harga Dasar</th>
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
                                                @if($pkg->is_popular)
                                                    <span class="px-1.5 py-0.5 rounded bg-primary text-on-primary text-[9px] font-bold uppercase">Populer</span>
                                                @endif
                                            </div>
                                            <span class="text-[11px] text-on-surface-variant block truncate max-w-[220px]">{{ $pkg->description }}</span>
                                        </td>
                                        <td class="p-3 text-on-surface-variant">
                                            <span class="uppercase font-bold text-[10px] px-2 py-0.5 rounded-full bg-surface-container border border-outline-variant/30">{{ $pkg->tier ?? 'standard' }}</span>
                                            <span class="block text-[11px] mt-0.5">{{ $pkg->pax }} {{ $pkg->unit ?? 'pax' }}</span>
                                        </td>
                                        <td class="p-3 font-semibold text-on-surface">Rp {{ number_format($pkg->price, 0, ',', '.') }}</td>
                                        <td class="p-3 text-right space-x-2 whitespace-nowrap" wire:click.stop>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $pkg->status === 'active' ? 'bg-emerald-600/10 text-emerald-700' : 'bg-neutral-200 text-neutral-600' }}">
                                                {{ $pkg->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                            <button wire:click="openDetailModal({{ $pkg->id }})" type="button" class="text-[11px] font-semibold text-primary hover:underline">
                                                Detail
                                            </button>
                                            <button wire:click="toggleStatus({{ $pkg->id }})" type="button" class="text-[11px] font-semibold text-secondary hover:underline">
                                                {{ $pkg->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                            <button wire:click="deletePackage({{ $pkg->id }})" wire:confirm="Hapus paket layanan ini dari katalog?" type="button" class="text-[11px] font-semibold text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-4 text-center text-on-surface-variant">Tidak ada paket ditemukan. Klik "Tambah Layanan" untuk membuat paket pertama.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Edit Form for Selected Package -->
                    <div class="bg-surface-container-low p-5 rounded-xl space-y-5 border border-outline-variant/30">
                        <div class="flex items-center justify-between">
                            <span class="font-label-md text-xs text-on-surface font-semibold uppercase tracking-wider flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-sm text-primary">edit_note</span>
                                Edit Konten &amp; Nilai Paket Terpilih
                            </span>
                            <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-primary">
                                <input wire:model.live="packageIsPopular" type="checkbox" class="rounded accent-primary w-4 h-4">
                                <span>Tandai Paket Paling Populer</span>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="space-y-1 sm:col-span-2">
                                <label class="text-xs text-on-surface-variant font-medium block">Nama Paket *</label>
                                <input wire:model.live="packageName" type="text" class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-lg text-sm text-on-surface border border-outline-variant/40 outline-none focus:border-primary">
                                @error('packageName') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs text-on-surface-variant font-medium block">Kategori Layanan</label>
                                <select wire:model.live="packageCategoryId" class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-lg text-sm text-on-surface border border-outline-variant/40 outline-none focus:border-primary">
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs text-on-surface-variant font-medium block">Tier Katalog &amp; AI Planner</label>
                                <select wire:model.live="packageTier" class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-lg text-sm text-on-surface border border-outline-variant/40 outline-none focus:border-primary">
                                    <option value="bronze">Bronze (Hemat / Intimate)</option>
                                    <option value="silver">Silver (Menengah / Seimbang)</option>
                                    <option value="gold">Gold (Signature / Unggulan)</option>
                                    <option value="platinum">Platinum (Luxury)</option>
                                    <option value="standard">Standard</option>
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs text-on-surface-variant font-medium block">Harga Pokok (IDR) *</label>
                                <input wire:model.live="packagePrice" type="number" step="500000" class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-lg text-sm font-semibold text-on-surface border border-outline-variant/40 outline-none focus:border-primary">
                                @error('packagePrice') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="space-y-1">
                                    <label class="text-xs text-on-surface-variant font-medium block">Kapasitas (Pax)</label>
                                    <input wire:model.live="packagePax" type="number" class="w-full bg-surface-container-lowest px-3 py-2 rounded-lg text-sm text-on-surface border border-outline-variant/40 outline-none focus:border-primary">
                                </div>
                                <div class="space-y-1">
                                    <label class="text-xs text-on-surface-variant font-medium block">Satuan</label>
                                    <input wire:model.live="packageUnit" type="text" placeholder="paket / pax" class="w-full bg-surface-container-lowest px-3 py-2 rounded-lg text-sm text-on-surface border border-outline-variant/40 outline-none focus:border-primary">
                                </div>
                            </div>

                            <div class="space-y-1 sm:col-span-2">
                                <label class="text-xs text-on-surface-variant font-medium block">Deskripsi Paket</label>
                                <textarea wire:model.live="packageDuration" rows="2" class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-lg text-xs text-on-surface border border-outline-variant/40 outline-none focus:border-primary"></textarea>
                            </div>

                            <!-- Package Features / Inclusions -->
                            <div class="space-y-2 sm:col-span-2 pt-2 border-t border-outline-variant/20">
                                <div class="flex items-center justify-between">
                                    <label class="text-xs text-on-surface font-semibold">Item &amp; Fasilitas Termasuk dalam Paket</label>
                                    <button type="button" wire:click="addPackageFeature" class="text-[11px] font-semibold text-primary hover:underline">+ Tambah Item</button>
                                </div>
                                <div class="space-y-1.5">
                                    @foreach($packageFeatures as $fIdx => $feat)
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-emerald-700 text-sm">check</span>
                                            <input wire:model.live="packageFeatures.{{ $fIdx }}" type="text" placeholder="Contoh: Prasmanan Utama 600 Porsi" class="flex-1 bg-surface-container-lowest px-3 py-1.5 rounded-lg border border-outline-variant/40 text-xs outline-none focus:border-primary">
                                            <button type="button" wire:click="removePackageFeature({{ $fIdx }})" class="p-1 text-red-600 hover:bg-red-50 rounded">
                                                <span class="material-symbols-outlined text-sm">close</span>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Package Photos Upload & Gallery -->
                            <div class="space-y-2.5 sm:col-span-2 pt-2 border-t border-outline-variant/20">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div>
                                        <label class="text-xs text-on-surface font-semibold block">Foto Paket Layanan ({{ count($packageImages) }} / {{ $maxImagesPerService }} foto)</label>
                                        <span class="text-[11px] text-on-surface-variant">Sesuai kuota paket {{ $activePlan?->name ?? 'Free' }}</span>
                                    </div>
                                    <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold cursor-pointer hover:bg-neutral-800 self-start">
                                        <span class="material-symbols-outlined text-sm">upload</span>
                                        <span>Upload Foto Paket</span>
                                        <input wire:model="packagePhotoUploads" type="file" accept="image/*" multiple class="hidden">
                                    </label>
                                </div>
                                <div wire:loading wire:target="packagePhotoUploads" class="text-[11px] text-primary font-medium">Mengunggah foto paket...</div>
                                @error('packagePhotoUploads') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror
                                @error('packagePhotoUploads.*') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror

                                @if(count($packageImages) > 0)
                                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-2.5">
                                        @foreach($packageImages as $imgIdx => $pImg)
                                            <div class="relative aspect-[4/3] rounded-lg overflow-hidden border border-outline-variant/40 bg-surface-container group">
                                                <img src="{{ $pImg }}" alt="Foto Paket" class="w-full h-full object-cover">
                                                @if($imgIdx === 0)
                                                    <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded bg-black/70 text-white text-[9px] font-bold">Utama</span>
                                                @endif
                                                <button type="button" wire:click="removePackageImage({{ $imgIdx }})" class="absolute top-1 right-1 p-1 rounded bg-red-600 text-white opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity" title="Hapus foto">
                                                    <span class="material-symbols-outlined text-xs">close</span>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="flex gap-2">
                                    <input wire:model="newPackageImageUrl" type="text" placeholder="Atau tambah URL foto paket (https://...)" class="flex-1 bg-surface-container-lowest px-3 py-1.5 rounded-lg border border-outline-variant/40 text-xs outline-none focus:border-primary">
                                    <button type="button" wire:click="addPackageImageUrl" class="px-3 py-1.5 rounded-lg bg-secondary-container text-on-secondary-container text-xs font-semibold hover:bg-secondary-fixed">
                                        + URL
                                    </button>
                                </div>
                                @error('newPackageImageUrl') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-1 pt-2 border-t border-outline-variant/20">
                                <label class="text-xs text-on-surface-variant font-medium block">Simulasi Uang Muka (DP)</label>
                                <select wire:model.live="dpRate" class="w-full bg-surface-container-lowest px-3.5 py-2 rounded-lg text-sm text-on-surface border border-outline-variant/40 outline-none focus:border-primary">
                                    <option value="20">20% dari total nilai</option>
                                    <option value="30">30% (Rekomendasi Standar)</option>
                                    <option value="40">40% dari total nilai</option>
                                </select>
                            </div>

                            <div class="space-y-1 pt-2 border-t border-outline-variant/20">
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
                            <span>Tersinkronisasi ke Katalog Publik &amp; AI Planner</span>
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
                        Simulasikan opsi pelengkap yang dapat ditambahkan calon pengantin saat berkonsultasi dengan tim Anda.
                    </p>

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
                    @php
                        $previewCover = $packageImages[$previewImageIndex] ?? $packageImages[0] ?? $vendor?->image_url ?? 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=800&q=80';
                        $liveFeatures = array_values(array_filter($packageFeatures, fn ($f) => trim((string) $f) !== ''));
                    @endphp
                    <div class="relative aspect-[16/10] overflow-hidden bg-surface-container">
                        <img src="{{ $previewCover }}" alt="Package Cover" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-xs font-bold text-primary">
                            {{ $packageCategory }} &bull; {{ strtoupper($packageTier) }}
                        </span>
                        @if($packageIsPopular)
                            <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-primary text-on-primary text-xs font-bold">
                                Paling Populer
                            </span>
                        @endif
                    </div>

                    @if(count($packageImages) > 1)
                        <div class="px-6 pt-3 flex items-center gap-2 overflow-x-auto">
                            @foreach($packageImages as $pIdx => $pImgUrl)
                                <button type="button" wire:click="$set('previewImageIndex', {{ $pIdx }})"
                                        class="w-14 h-11 rounded-lg overflow-hidden shrink-0 border-2 transition-all {{ $previewImageIndex === $pIdx ? 'border-primary ring-1 ring-primary' : 'border-outline-variant/40 opacity-70 hover:opacity-100' }}">
                                    <img src="{{ $pImgUrl }}" alt="Preview {{ $pIdx + 1 }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="p-6 space-y-5">
                        <div>
                            <div class="flex items-center justify-between text-xs text-on-surface-variant mb-1">
                                <span class="font-medium">{{ $vendor?->name }} &bull; {{ $packagePax }} {{ $packageUnit }}</span>
                                <div class="flex items-center gap-1 text-primary font-bold">
                                    <span class="material-symbols-outlined text-sm fill-1">star</span>
                                    <span>{{ number_format((float) ($vendor?->rating ?? 5.0), 1) }} ({{ $vendor?->reviews_count ?? 0 }} ulasan)</span>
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
                                <span class="font-semibold text-on-surface">Rp {{ number_format((int) $packagePrice, 0, ',', '.') }}</span>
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

                        <!-- Dynamic Feature Checklist -->
                        <div class="space-y-2 text-xs">
                            <span class="font-bold uppercase tracking-wider text-[11px] text-secondary block">Item Termasuk dalam Paket:</span>
                            <div class="space-y-1.5 text-on-surface-variant">
                                @forelse($liveFeatures as $featItem)
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-primary text-base">check</span>
                                        <span>{{ $featItem }}</span>
                                    </div>
                                @empty
                                    <span class="text-[11px] italic">Tambahkan rincian item paket di form sebelah kiri.</span>
                                @endforelse
                            </div>
                        </div>

                        <!-- Preview Public CTA -->
                        <a href="{{ route('vendor.detail', ['slug' => $vendor?->slug ?? 'harmoni-gourmet-banquet']) }}" target="_blank"
                           class="w-full py-2.5 rounded-xl border border-primary text-primary font-semibold text-xs flex items-center justify-center gap-2 hover:bg-surface-container transition-colors">
                            <span class="material-symbols-outlined text-sm">visibility</span>
                            <span>Pratinjau Tampilan Pengantin</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Add New Service Modal (FR-10, FR-12) -->
    @if($showAddModal)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
            <form wire:submit="createPackage" class="bg-surface-container-lowest rounded-3xl max-w-xl w-full p-6 sm:p-8 border border-outline-variant/30 shadow-2xl space-y-4 my-8">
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
                        <input wire:model="newName" type="text" placeholder="Contoh: Paket Intimate Royal Garden (350 Pax)" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-sm">
                        @error('newName') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold block">Kategori</label>
                        <select wire:model="newCategoryId" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/40 text-xs">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold block">Tier Paket</label>
                        <select wire:model="newTier" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/40 text-xs">
                            <option value="bronze">Bronze (Hemat)</option>
                            <option value="silver">Silver (Menengah)</option>
                            <option value="gold">Gold (Signature)</option>
                            <option value="platinum">Platinum (Luxury)</option>
                            <option value="standard">Standard</option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold block">Harga Tetap (IDR) *</label>
                        <input wire:model="newPrice" type="number" step="500000" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-sm font-semibold">
                        @error('newPrice') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div class="space-y-1">
                            <label class="font-semibold block">Kapasitas (Pax)</label>
                            <input wire:model="newPax" type="number" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/40 text-sm">
                        </div>
                        <div class="space-y-1">
                            <label class="font-semibold block">Satuan</label>
                            <input wire:model="newUnit" type="text" placeholder="paket / pax" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/40 text-sm">
                        </div>
                    </div>

                    <div class="sm:col-span-2 space-y-1">
                        <label class="font-semibold block">Deskripsi Layanan *</label>
                        <textarea wire:model="newDescription" rows="2" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-xs"></textarea>
                        @error('newDescription') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="sm:col-span-2 space-y-1">
                        <label class="font-semibold block">Rincian Item Termasuk (1 baris per fasilitas)</label>
                        <textarea wire:model="newFeaturesText" rows="3" placeholder="Prasmanan Utama 400 Porsi&#10;2 Food Stalls Pilihan&#10;Free Food Tasting 4 Pax" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-xs"></textarea>
                    </div>

                    <div class="sm:col-span-2 space-y-1.5">
                        <label class="font-semibold block">Upload Foto Paket (Maks {{ $maxImagesPerService }} foto)</label>
                        <input wire:model="newPackagePhotos" type="file" accept="image/*" multiple class="w-full bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/40 text-xs">
                        @error('newPackagePhotos.*') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror
                        <input wire:model="newImagesText" type="text" placeholder="Atau URL foto pisah koma (https://...)" class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-xs">
                        @error('newImagesText') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror
                    </div>

                    <div class="sm:col-span-2 pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer font-semibold text-primary">
                            <input wire:model="newIsPopular" type="checkbox" class="rounded accent-primary w-4 h-4">
                            <span>Tandai sebagai Paket Paling Populer</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-outline-variant/20">
                    <button wire:click="$set('showAddModal', false)" type="button" class="px-4 py-2 rounded-xl border border-outline-variant/40 text-xs font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800">Simpan &amp; Aktifkan</button>
                </div>
            </form>
        </div>
    @endif

    <!-- Package Detail Preview Modal (Mitra Workbench) -->
    @if($detailModalOpen)
        @php
            $mitraModalPhotos = !empty($packageImages) ? array_values($packageImages) : [$vendor?->image_url];
            $activeMitraPhoto = $mitraModalPhotos[$previewImageIndex] ?? $mitraModalPhotos[0];
            $mitraLiveFeatures = array_values(array_filter($packageFeatures, fn ($f) => trim((string) $f) !== ''));
        @endphp
        <div class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" wire:click.self="$set('detailModalOpen', false)">
            <div class="bg-surface-container-lowest rounded-3xl max-w-2xl w-full overflow-hidden border border-outline-variant/40 shadow-2xl my-8">
                <div class="px-6 py-4 border-b border-outline-variant/30 flex items-center justify-between gap-4 bg-surface-container-low">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-primary">{{ $packageCategory }} &bull; Tier {{ strtoupper($packageTier) }}</span>
                        <h3 class="font-serif font-bold text-xl text-on-surface">{{ $packageName }}</h3>
                    </div>
                    <button type="button" wire:click="$set('detailModalOpen', false)" class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-base">close</span>
                    </button>
                </div>
                <div class="p-6 max-h-[75vh] overflow-y-auto space-y-5 text-xs">
                    <div class="space-y-2.5">
                        <div class="relative aspect-[16/9] rounded-2xl overflow-hidden bg-surface-container border border-outline-variant/30">
                            <img src="{{ $activeMitraPhoto }}" alt="{{ $packageName }}" class="w-full h-full object-cover">
                            <span class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-full bg-black/70 text-white text-[11px] font-semibold">
                                Foto {{ $previewImageIndex + 1 }} / {{ count($mitraModalPhotos) }}
                            </span>
                        </div>
                        @if(count($mitraModalPhotos) > 1)
                            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                                @foreach($mitraModalPhotos as $mIdx => $mUrl)
                                    <button type="button" wire:click="$set('previewImageIndex', {{ $mIdx }})"
                                            class="w-16 h-12 rounded-lg overflow-hidden shrink-0 border-2 {{ $previewImageIndex === $mIdx ? 'border-primary' : 'border-outline-variant/40 opacity-70' }}">
                                        <img src="{{ $mUrl }}" alt="Foto {{ $mIdx + 1 }}" class="w-full h-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/30">
                            <span class="text-[10px] uppercase text-secondary font-semibold block">Harga Pokok</span>
                            <span class="font-serif font-bold text-base text-primary">Rp {{ number_format((int) $packagePrice, 0, ',', '.') }}</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/30">
                            <span class="text-[10px] uppercase text-secondary font-semibold block">Kapasitas</span>
                            <span class="font-serif font-bold text-base text-on-surface">{{ $packagePax }} {{ $packageUnit }}</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-emerald-600/10 border border-emerald-600/20">
                            <span class="text-[10px] uppercase text-emerald-800 font-semibold block">DP ({{ $dpRate }}%)</span>
                            <span class="font-serif font-bold text-base text-emerald-900">Rp {{ number_format($calculatedDp, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div>
                        <span class="font-bold uppercase tracking-wider text-[10px] text-secondary block mb-1">Deskripsi Paket</span>
                        <p class="text-on-surface leading-relaxed">{{ $packageDuration }}</p>
                    </div>

                    <div>
                        <span class="font-bold uppercase tracking-wider text-[10px] text-secondary block mb-2">Item &amp; Fasilitas Termasuk</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach($mitraLiveFeatures as $f)
                                <div class="flex items-center gap-2 p-2.5 rounded-xl bg-surface-container-low border border-outline-variant/20">
                                    <span class="material-symbols-outlined text-emerald-700 text-sm">check_circle</span>
                                    <span>{{ $f }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="px-6 py-3.5 border-t border-outline-variant/30 bg-surface-container-low flex justify-end gap-2">
                    <button type="button" wire:click="$set('detailModalOpen', false)" class="px-4 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold">Tutup &amp; Edit di Form</button>
                </div>
            </div>
        </div>
    @endif
</div>
