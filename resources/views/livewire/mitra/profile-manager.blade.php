<div class="max-w-5xl mx-auto px-6 lg:px-12 py-10 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-outline-variant/30 pb-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary block mb-1">Manajemen Konten &amp; Etalase (FR-07)</span>
            <h1 class="font-display-lg text-2xl sm:text-3xl font-serif font-bold text-on-surface">Profil, Banner, Galeri &amp; Konten Katalog</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Kelola seluruh informasi etalase publik Anda: foto banner, galeri karya, tema presentasi, standar layanan, hingga rekening pencairan.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('mitra.layanan') }}" class="px-4 py-2 rounded-xl bg-secondary-container text-on-secondary-container text-xs font-semibold hover:bg-secondary-fixed flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm">sell</span>
                <span>Kelola Paket Layanan</span>
            </a>
            @if($vendor)
                <a href="{{ route('vendor.detail', $vendor->slug) }}" target="_blank" class="px-4 py-2 rounded-xl border border-primary/40 text-xs font-semibold text-primary hover:bg-surface-container flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">visibility</span>
                    <span>Lihat Halaman Publik</span>
                </a>
            @endif
        </div>
    </div>

    @if($successMessage)
        <div class="p-4 rounded-xl bg-emerald-600/10 border border-emerald-600/30 text-emerald-900 text-xs sm:text-sm flex items-center justify-between">
            <div class="flex items-center gap-2.5 font-medium">
                <span class="material-symbols-outlined text-emerald-700">check_circle</span>
                <span>{{ $successMessage }}</span>
            </div>
            <button type="button" wire:click="$set('successMessage', null)"><span class="material-symbols-outlined text-base">close</span></button>
        </div>
    @endif

    <form wire:submit="saveProfile" class="space-y-8">
        <!-- 1. Banner Utama & Galeri Foto Portofolio -->
        <div class="bg-surface-container-lowest p-6 sm:p-8 rounded-3xl border border-outline-variant/30 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b border-outline-variant/20 pb-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-primary block">Visual Etalase</span>
                    <h2 class="font-serif font-bold text-lg sm:text-xl text-on-surface">Foto Banner Utama &amp; Galeri Portofolio</h2>
                </div>
                <span class="text-xs text-on-surface-variant">{{ count($gallery) }} Foto di Galeri</span>
            </div>

            <!-- Banner Cover Section -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-5">
                    <div class="relative aspect-[16/10] rounded-2xl overflow-hidden bg-surface-container border border-outline-variant/30">
                        @if($imageUrl)
                            <img src="{{ $imageUrl }}" alt="Banner Vendor" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-on-surface-variant text-xs gap-1">
                                <span class="material-symbols-outlined text-3xl">image</span>
                                <span>Belum ada foto banner</span>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-black/70 text-white text-[10px] font-semibold uppercase tracking-wider">
                            Banner / Cover Utama
                        </span>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-4 text-xs">
                    <div class="space-y-1.5">
                        <label class="font-semibold text-on-surface block">Upload Foto Banner Baru (JPG, PNG, WEBP — Maks 5MB)</label>
                        <label class="flex items-center justify-center gap-2 w-full px-4 py-3 rounded-xl border-2 border-dashed border-primary/40 bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors">
                            <span class="material-symbols-outlined text-primary text-lg">cloud_upload</span>
                            <span class="font-semibold text-primary">Pilih File Foto Banner dari Perangkat</span>
                            <input wire:model="bannerUpload" type="file" accept="image/*" class="hidden">
                        </label>
                        <div wire:loading wire:target="bannerUpload" class="text-[11px] text-primary font-medium">Mengunggah foto banner...</div>
                        @error('bannerUpload') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-on-surface-variant block">Atau Gunakan URL Foto Banner *</label>
                        <input wire:model="imageUrl" type="text" placeholder="https://... atau /storage/..." class="w-full bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-xs text-on-surface outline-none focus:border-primary">
                        @error('imageUrl') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Gallery Portfolio Grid -->
            <div class="pt-5 border-t border-outline-variant/20 space-y-4 text-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="font-semibold text-sm text-on-surface">Galeri Foto Karya &amp; Suasana</h3>
                        <p class="text-on-surface-variant text-[11px]">Tampil sebagai thumbnail interaktif di halaman detail vendor publik.</p>
                    </div>
                    <label class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-primary text-on-primary font-semibold cursor-pointer hover:bg-neutral-800 transition-colors shrink-0">
                        <span class="material-symbols-outlined text-sm">add_photo_alternate</span>
                        <span>Upload Foto Galeri (Bisa Banyak)</span>
                        <input wire:model="galleryUploads" type="file" accept="image/*" multiple class="hidden">
                    </label>
                </div>

                <div wire:loading wire:target="galleryUploads" class="text-xs text-primary font-medium">Mengunggah foto ke galeri...</div>
                @error('galleryUploads.*') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror

                @if(count($gallery) > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3.5">
                        @foreach($gallery as $idx => $img)
                            <div class="group relative aspect-[4/3] rounded-xl overflow-hidden border {{ $img === $imageUrl ? 'border-primary ring-2 ring-primary' : 'border-outline-variant/40' }} bg-surface-container">
                                <img src="{{ $img }}" alt="Galeri {{ $idx + 1 }}" class="w-full h-full object-cover">
                                @if($img === $imageUrl)
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-primary text-on-primary text-[10px] font-bold">Cover</span>
                                @endif
                                <div class="absolute inset-x-0 bottom-0 p-2 bg-gradient-to-t from-black/80 via-black/40 to-transparent flex items-center justify-between gap-1 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                                    @if($img !== $imageUrl)
                                        <button type="button" wire:click="setGalleryAsBanner({{ $idx }})" class="px-2 py-1 rounded-lg bg-white/90 text-neutral-900 text-[10px] font-semibold hover:bg-white">
                                            Jadikan Cover
                                        </button>
                                    @else
                                        <span class="text-[10px] text-white/90 font-medium px-1">Utama</span>
                                    @endif
                                    <button type="button" wire:click="removeGalleryPhoto({{ $idx }})" class="p-1 rounded-lg bg-red-600 text-white hover:bg-red-700" title="Hapus dari galeri">
                                        <span class="material-symbols-outlined text-xs">delete</span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-6 rounded-2xl bg-surface-container-low border border-outline-variant/30 text-center text-on-surface-variant">
                        Belum ada foto di galeri. Unggah foto karya terbaik studio Anda di atas.
                    </div>
                @endif

                <!-- Optional URL Input for Gallery -->
                <div class="flex flex-col sm:flex-row gap-2 pt-1">
                    <input wire:model="newGalleryUrl" type="text" placeholder="Atau tempel URL gambar galeri (https://...) lalu klik Tambah" class="flex-1 bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-xs outline-none focus:border-primary">
                    <button type="button" wire:click="addGalleryUrl" class="px-4 py-2 rounded-xl bg-secondary-container text-on-secondary-container font-semibold hover:bg-secondary-fixed shrink-0">
                        + Tambah URL Galeri
                    </button>
                </div>
                @error('newGalleryUrl') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- 2. Identitas Brand, Lokasi & Informasi Harga Katalog -->
        <div class="bg-surface-container-lowest p-6 sm:p-8 rounded-3xl border border-outline-variant/30 shadow-sm space-y-5 text-xs">
            <div class="border-b border-outline-variant/20 pb-3">
                <span class="text-[11px] font-bold uppercase tracking-widest text-primary block">Informasi Utama</span>
                <h2 class="font-serif font-bold text-lg sm:text-xl text-on-surface">Identitas Brand, Kapasitas &amp; Rentang Harga</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-1">
                    <label class="font-semibold text-on-surface block">Nama Brand / Usaha Vendor *</label>
                    <input wire:model="name" type="text" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                    @error('name') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-on-surface block">Kategori Utama</label>
                    <select wire:model="categoryId" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-on-surface block">Kota Operasional *</label>
                    <input wire:model="city" type="text" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                    @error('city') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-on-surface block">Kapasitas Layanan</label>
                    <input wire:model="capacity" type="text" placeholder="Contoh: 100 - 500 Tamu / Full Day Coverage" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                </div>

                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <label class="font-semibold text-on-surface">Harga Mulai di Katalog (IDR) *</label>
                        <button type="button" wire:click="syncStartingPriceFromPackages" class="text-[11px] font-semibold text-primary hover:underline">
                            Ambil dari Paket Termurah
                        </button>
                    </div>
                    <input wire:model="startingPrice" type="number" step="500000" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm font-semibold text-on-surface outline-none focus:border-primary">
                    @error('startingPrice') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-on-surface block">Label Rentang Harga</label>
                    <input wire:model="priceRange" type="text" placeholder="Contoh: Rp 18.000.000 - Rp 45.000.000" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-on-surface block">Label / Tagline Etalase (Badge)</label>
                    <input wire:model="badge" type="text" placeholder="Contoh: Artisan Floral / Top Pick Venue" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-on-surface block">Alamat Studio / Kantor</label>
                    <input wire:model="address" type="text" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                </div>

                <div class="space-y-1 md:col-span-2">
                    <label class="font-semibold text-on-surface block">Deskripsi &amp; Nilai Keunggulan *</label>
                    <textarea wire:model="description" rows="4" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary"></textarea>
                    @error('description') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- 3. Tema Presentasi Khusus & Standar Layanan (Sesuai Data Katalog Detail) -->
        <div class="bg-surface-container-lowest p-6 sm:p-8 rounded-3xl border border-outline-variant/30 shadow-sm space-y-6 text-xs">
            <!-- Themes -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-primary block">Konten Halaman Detail</span>
                        <h2 class="font-serif font-bold text-lg text-on-surface">Tema &amp; Presentasi Khusus</h2>
                        <p class="text-[11px] text-on-surface-variant">Ditampilkan pada kartu konsep &amp; caption galeri di halaman publik vendor.</p>
                    </div>
                    <button type="button" wire:click="addTheme" class="px-3.5 py-2 rounded-xl bg-secondary-container text-on-secondary-container font-semibold hover:bg-secondary-fixed flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">add</span>
                        <span>Tambah Tema</span>
                    </button>
                </div>

                <div class="space-y-2.5">
                    @foreach($themes as $tIdx => $theme)
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-start bg-surface-container-low p-3 rounded-xl border border-outline-variant/30">
                            <div class="sm:col-span-4">
                                <input wire:model="themes.{{ $tIdx }}.name" type="text" placeholder="Nama Tema (mis: Live Carving Station)" class="w-full bg-surface-container-lowest px-3 py-2 rounded-lg border border-outline-variant/40 text-xs font-semibold outline-none focus:border-primary">
                            </div>
                            <div class="sm:col-span-7">
                                <input wire:model="themes.{{ $tIdx }}.desc" type="text" placeholder="Deskripsi singkat konsep / presentasi..." class="w-full bg-surface-container-lowest px-3 py-2 rounded-lg border border-outline-variant/40 text-xs outline-none focus:border-primary">
                            </div>
                            <div class="sm:col-span-1 flex justify-end">
                                <button type="button" wire:click="removeTheme({{ $tIdx }})" class="p-2 rounded-lg text-red-600 hover:bg-red-50" title="Hapus tema">
                                    <span class="material-symbols-outlined text-base">delete</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Standard Inclusions / Features -->
            <div class="pt-5 border-t border-outline-variant/20 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-serif font-bold text-lg text-on-surface">Standar Layanan &amp; Fasilitas Termasuk</h3>
                        <p class="text-[11px] text-on-surface-variant">Daftar keunggulan standar yang selalu didapat pasangan pengantin.</p>
                    </div>
                    <button type="button" wire:click="addFeature" class="px-3.5 py-2 rounded-xl bg-secondary-container text-on-secondary-container font-semibold hover:bg-secondary-fixed flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">add</span>
                        <span>Tambah Fasilitas</span>
                    </button>
                </div>

                <div class="space-y-2">
                    @foreach($features as $fIdx => $feat)
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-base shrink-0">check_circle</span>
                            <input wire:model="features.{{ $fIdx }}" type="text" placeholder="Contoh: Gratis Sesi Food Tasting untuk 6 Orang Keluarga Inti" class="flex-1 bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/40 text-xs outline-none focus:border-primary">
                            <button type="button" wire:click="removeFeature({{ $fIdx }})" class="p-2 rounded-lg text-red-600 hover:bg-red-50 shrink-0" title="Hapus item">
                                <span class="material-symbols-outlined text-base">delete</span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 4. Dokumen Verifikasi & Rekening Pencairan Dana -->
        <div class="bg-surface-container-lowest p-6 sm:p-8 rounded-3xl border border-outline-variant/30 shadow-sm space-y-6 text-xs">
            <div class="space-y-4">
                <h3 class="font-serif font-bold text-lg text-on-surface">Dokumen Legalitas &amp; Verifikasi</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="font-semibold text-on-surface block">Catatan NIB / SIUP / Sertifikasi</label>
                        <input wire:model="documentNotes" type="text" placeholder="Contoh: NIB #812039481029 • Sertifikat Halal" class="w-full bg-surface-container-low px-4 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface outline-none focus:border-primary">
                    </div>
                    <div class="space-y-1">
                        <label class="font-semibold text-on-surface block">Upload Dokumen Pendukung (PDF/ Gambar, Maks 5MB)</label>
                        <input wire:model="documentUpload" type="file" accept=".pdf,image/*" class="w-full bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/40 text-xs">
                        @if($documentUrl)
                            <a href="{{ $documentUrl }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] text-primary font-semibold hover:underline mt-1">
                                <span class="material-symbols-outlined text-xs">description</span>
                                <span>Lihat Dokumen Saat Ini</span>
                            </a>
                        @endif
                        @error('documentUpload') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="pt-5 border-t border-outline-variant/20 space-y-4">
                <h3 class="font-serif font-bold text-lg text-on-surface">Rekening Pencairan Dana (Payout Escrow)</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-1">
                        <label class="font-semibold block">Nama Bank</label>
                        <input wire:model="bankName" type="text" placeholder="BCA / Mandiri" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="font-semibold block">Nomor Rekening</label>
                        <input wire:model="bankAccountNumber" type="text" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="font-semibold block">Atas Nama Pemilik Rekening</label>
                        <input wire:model="bankAccountHolder" type="text" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm">
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-3 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-neutral-800 shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">save</span>
                    <span>Simpan Profil &amp; Konten Etalase</span>
                </button>
            </div>
        </div>
    </form>
</div>
