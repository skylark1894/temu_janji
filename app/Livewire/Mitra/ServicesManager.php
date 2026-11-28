<?php

namespace App\Livewire\Mitra;

use App\Models\Category;
use App\Models\ServicePackage;
use App\Models\Vendor;
use App\Services\RagService;
use App\Services\SubscriptionService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class ServicesManager extends Component
{
    use WithFileUploads;

    public $vendorId;
    public $selectedPackageId = null;

    // Form inputs for editing selected package (aligned with ServicePackage schema & dummy data)
    public $packageName = 'Royal Heritage Couture & Fine Photography';
    public $packageCategory = 'Fine Art Wedding Photography';
    public $packageCategoryId = null;
    public $packageTier = 'standard';
    public $packageDuration = 'Pemberkatan & Resepsi (12 Jam)';
    public $packagePrice = 48000000;
    public $packagePax = 300;
    public $packageUnit = 'paket';
    public $packageIsPopular = false;
    public $packageFeatures = [];
    public $packageImages = [];
    public $packagePhotoUploads = [];
    public $newPackageImageUrl = '';
    public $previewImageIndex = 0;
    public $detailModalOpen = false;
    public $dpRate = 30;
    public $settlementTime = 'H-7';

    // New Service Modal (FR-10, FR-12)
    public $showAddModal = false;
    public $newName = '';
    public $newCategoryId = null;
    public $newTier = 'standard';
    public $newPrice = 15000000;
    public $newPax = 300;
    public $newUnit = 'paket';
    public $newIsPopular = false;
    public $newDescription = '';
    public $newFeaturesText = '';
    public $newImagesText = '';
    public $newPackagePhotos = [];

    // Addons preview state
    public $addons = [
        'drone' => ['name' => 'Drone 4K Cinematic Master', 'price' => 4500000, 'active' => true, 'icon' => 'videocam', 'desc' => 'Pilot berlisensi & kompilasi 60 detik teaser reels'],
        'album' => ['name' => 'Fine-Art Linen Heirloom Album', 'price' => 3800000, 'active' => true, 'icon' => 'menu_book', 'desc' => '30x30 cm custom hand-stitched linen cover (40 halaman)'],
        'crew' => ['name' => 'Extra Visual Artist Crew', 'price' => 2500000, 'active' => false, 'icon' => 'group', 'desc' => '1 Additional fine-art photographer + 1 lighting assistant'],
        'sde' => ['name' => 'Same Day Edit (SDE) Teaser', 'price' => 3500000, 'active' => false, 'icon' => 'movie_filter', 'desc' => 'Video teaser 3 menit siap tayang saat resepsi malam']
    ];

    public $successMessage = null;
    public $limitError = null;

    public function mount(): void
    {
        $vendor = $this->resolveVendor();
        if ($vendor) {
            $this->vendorId = $vendor->id;
            $this->newCategoryId = $vendor->category_id ?? Category::first()?->id;
            $firstPkg = ServicePackage::where('vendor_id', $vendor->id)->first();
            if ($firstPkg) {
                $this->selectPackage($firstPkg->id);
            }
        }
    }

    protected function resolveVendor(): ?Vendor
    {
        $user = Auth::user();
        return $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));
    }

    public function selectPackage($packageId): void
    {
        $vendor = $this->resolveVendor();
        $this->selectedPackageId = $packageId;
        $pkg = ServicePackage::where('vendor_id', $vendor?->id)->find($packageId);
        if ($pkg) {
            $this->packageName = $pkg->name;
            $this->packageCategoryId = $pkg->category_id ?? $vendor?->category_id;
            $this->packageCategory = $pkg->category?->name ?? ($vendor?->category ?? 'Layanan Pernikahan');
            $this->packageTier = $pkg->tier ?? 'standard';
            $this->packagePrice = (int) $pkg->price;
            $this->packagePax = (int) ($pkg->pax ?? 300);
            $this->packageUnit = $pkg->unit ?? 'paket';
            $this->packageIsPopular = (bool) $pkg->is_popular;
            $this->packageDuration = $pkg->description ?? 'Paket Lengkap';
            $this->packageFeatures = is_array($pkg->features) && count($pkg->features) > 0
                ? array_values($pkg->features)
                : [''];
            $this->packageImages = is_array($pkg->images) && count($pkg->images) > 0
                ? array_values($pkg->images)
                : ($vendor?->image_url ? [$vendor->image_url] : []);
            $this->previewImageIndex = 0;
        }
    }

    public function openDetailModal(int $packageId): void
    {
        $this->selectPackage($packageId);
        $this->detailModalOpen = true;
    }

    public function updatedPackageCategoryId(): void
    {
        $cat = $this->packageCategoryId ? Category::find($this->packageCategoryId) : null;
        if ($cat) {
            $this->packageCategory = $cat->name;
        }
    }

    public function updatedPackagePhotoUploads(SubscriptionService $subService): void
    {
        $this->resetErrorBag('packagePhotoUploads');
        $vendor = $this->resolveVendor();
        if (!$vendor || empty($this->packagePhotoUploads)) {
            return;
        }

        $this->validate([
            'packagePhotoUploads.*' => 'image|max:5120',
        ], [
            'packagePhotoUploads.*.image' => 'File foto layanan harus berupa gambar (JPG, PNG, WEBP).',
            'packagePhotoUploads.*.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        $totalAfter = count($this->packageImages) + count($this->packagePhotoUploads);
        $imgCheck = $subService->canUseImages($vendor, $totalAfter);
        if (!$imgCheck['allowed']) {
            $this->packagePhotoUploads = [];
            $this->limitError = $imgCheck['message'];
            $this->addError('packagePhotoUploads', $imgCheck['message']);
            return;
        }

        foreach ($this->packagePhotoUploads as $file) {
            $path = $file->store('packages', 'public');
            $this->packageImages[] = '/storage/' . $path;
        }

        $this->packagePhotoUploads = [];
    }

    public function addPackageImageUrl(SubscriptionService $subService): void
    {
        $url = trim((string) $this->newPackageImageUrl);
        if ($url === '') {
            return;
        }

        $vendor = $this->resolveVendor();
        if (!$vendor) {
            return;
        }

        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://') && !str_starts_with($url, '/storage/')) {
            $this->addError('newPackageImageUrl', 'Masukkan URL gambar yang valid (https://...).');
            return;
        }

        $imgCheck = $subService->canUseImages($vendor, count($this->packageImages) + 1);
        if (!$imgCheck['allowed']) {
            $this->limitError = $imgCheck['message'];
            $this->addError('newPackageImageUrl', $imgCheck['message']);
            return;
        }

        $this->packageImages[] = $url;
        $this->newPackageImageUrl = '';
        $this->resetErrorBag('newPackageImageUrl');
    }

    public function removePackageImage(int $index): void
    {
        if (isset($this->packageImages[$index])) {
            unset($this->packageImages[$index]);
            $this->packageImages = array_values($this->packageImages);
        }
    }

    public function addPackageFeature(): void
    {
        $this->packageFeatures[] = '';
    }

    public function removePackageFeature(int $index): void
    {
        if (isset($this->packageFeatures[$index])) {
            unset($this->packageFeatures[$index]);
            $this->packageFeatures = array_values($this->packageFeatures);
        }
    }

    public function openAddModal(SubscriptionService $subService): void
    {
        $this->limitError = null;
        $this->successMessage = null;
        $vendor = $this->resolveVendor();
        if (!$vendor) {
            return;
        }

        $check = $subService->canActivateService($vendor);
        if (!$check['allowed']) {
            $this->limitError = $check['message'];
            return;
        }

        $this->reset(['newName', 'newDescription', 'newFeaturesText', 'newImagesText', 'newPackagePhotos', 'newIsPopular']);
        $this->newTier = 'standard';
        $this->newPrice = 15000000;
        $this->newPax = 300;
        $this->newUnit = 'paket';
        $this->newCategoryId = $vendor->category_id ?? Category::first()?->id;
        $this->showAddModal = true;
    }

    public function createPackage(SubscriptionService $subService): void
    {
        $this->limitError = null;
        $vendor = $this->resolveVendor();
        if (!$vendor) {
            return;
        }

        $this->validate([
            'newName' => 'required|string|max:255',
            'newPrice' => 'required|integer|min:100000',
            'newPax' => 'required|integer|min:1',
            'newDescription' => 'required|string|min:5',
            'newPackagePhotos.*' => 'image|max:5120',
        ], [
            'newName.required' => 'Nama layanan wajib diisi.',
            'newPrice.min' => 'Harga minimal Rp 100.000.',
            'newDescription.required' => 'Deskripsi layanan wajib diisi.',
            'newPackagePhotos.*.image' => 'File foto layanan harus berupa gambar.',
            'newPackagePhotos.*.max' => 'Ukuran tiap foto maksimal 5MB.',
        ]);

        // FR-12: Enforce service count limit
        $serviceCheck = $subService->canActivateService($vendor);
        if (!$serviceCheck['allowed']) {
            $this->limitError = $serviceCheck['message'];
            $this->showAddModal = false;
            return;
        }

        $urlImages = array_values(array_filter(array_map('trim', explode(',', (string) $this->newImagesText))));
        $totalImageCount = count($urlImages) + count($this->newPackagePhotos);

        // Enforce image count limit per plan (Free 3, Pro 10, Premium 20)
        $imgCheck = $subService->canUseImages($vendor, $totalImageCount);
        if (!$imgCheck['allowed']) {
            $this->addError('newImagesText', $imgCheck['message']);
            return;
        }

        $uploadedImages = [];
        foreach ($this->newPackagePhotos as $photo) {
            $path = $photo->store('packages', 'public');
            $uploadedImages[] = '/storage/' . $path;
        }
        $allImages = array_merge($uploadedImages, $urlImages);

        $parsedFeatures = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->newFeaturesText))));
        if (empty($parsedFeatures)) {
            $parsedFeatures = ['Konsultasi Konsep & Persiapan', 'Tim Profesional Berpengalaman', 'Proteksi Kontrak Digital & Escrow'];
        }

        if ($this->newIsPopular) {
            ServicePackage::where('vendor_id', $vendor->id)->update(['is_popular' => false]);
        }

        $pkg = ServicePackage::create([
            'vendor_id' => $vendor->id,
            'category_id' => $this->newCategoryId ?: $vendor->category_id,
            'name' => $this->newName,
            'tier' => in_array($this->newTier, ['bronze', 'silver', 'gold', 'platinum', 'standard'], true) ? $this->newTier : 'standard',
            'price' => (int) $this->newPrice,
            'pax' => (int) $this->newPax,
            'unit' => $this->newUnit ?: 'paket',
            'city' => $vendor->city,
            'description' => $this->newDescription,
            'features' => $parsedFeatures,
            'images' => $allImages ?: ($vendor->image_url ? [$vendor->image_url] : []),
            'is_popular' => (bool) $this->newIsPopular,
            'status' => 'active',
        ]);

        $this->syncVendorStartingPrice($vendor);
        app(RagService::class)->syncKnowledgeBase(false);

        $this->showAddModal = false;
        $this->selectPackage($pkg->id);
        $this->successMessage = "Layanan baru \"{$pkg->name}\" berhasil ditambahkan dan aktif.";
        $this->dispatch('toast', message: $this->successMessage);
    }

    public function toggleStatus(int $packageId, SubscriptionService $subService): void
    {
        $this->limitError = null;
        $this->successMessage = null;
        $vendor = $this->resolveVendor();
        if (!$vendor) {
            return;
        }

        $pkg = ServicePackage::where('vendor_id', $vendor->id)->findOrFail($packageId);

        if ($pkg->status === 'active') {
            $pkg->update(['status' => 'inactive']);
            $this->successMessage = "Layanan \"{$pkg->name}\" dinonaktifkan. Layanan nonaktif tidak tampil di katalog & rekomendasi (FR-10).";
        } else {
            // FR-12: Enforce plan limit before re-activating
            $check = $subService->canActivateService($vendor, $pkg->id);
            if (!$check['allowed']) {
                $this->limitError = $check['message'];
                return;
            }
            $pkg->update(['status' => 'active']);
            $this->successMessage = "Layanan \"{$pkg->name}\" kembali diaktifkan.";
        }

        $this->syncVendorStartingPrice($vendor);
        app(RagService::class)->syncKnowledgeBase(false);
    }

    public function deletePackage(int $packageId): void
    {
        $this->limitError = null;
        $vendor = $this->resolveVendor();
        if (!$vendor) {
            return;
        }

        $pkg = ServicePackage::where('vendor_id', $vendor->id)->findOrFail($packageId);

        if ($pkg->orderItems()->exists()) {
            $this->limitError = "Paket \"{$pkg->name}\" sudah memiliki riwayat transaksi pesanan. Silakan klik Nonaktifkan agar histori kontrak tetap aman.";
            return;
        }

        $deletedName = $pkg->name;
        $pkg->delete();

        $nextPkg = ServicePackage::where('vendor_id', $vendor->id)->first();
        if ($nextPkg) {
            $this->selectPackage($nextPkg->id);
        } else {
            $this->selectedPackageId = null;
        }

        $this->syncVendorStartingPrice($vendor);
        app(RagService::class)->syncKnowledgeBase(false);

        $this->successMessage = "Paket layanan \"{$deletedName}\" berhasil dihapus dari katalog.";
    }

    public function toggleAddon($key): void
    {
        if (isset($this->addons[$key])) {
            $this->addons[$key]['active'] = !$this->addons[$key]['active'];
        }
    }

    public function saveChanges(SubscriptionService $subService): void
    {
        $this->limitError = null;
        $vendor = $this->resolveVendor();

        if (!empty($this->packagePhotoUploads)) {
            $this->updatedPackagePhotoUploads($subService);
            if ($this->getErrorBag()->isNotEmpty()) {
                return;
            }
        }

        if ($this->selectedPackageId && $vendor) {
            $this->validate([
                'packageName' => 'required|string|max:255',
                'packagePrice' => 'required|integer|min:100000',
                'packagePax' => 'required|integer|min:1',
            ], [
                'packageName.required' => 'Nama paket wajib diisi.',
                'packagePrice.min' => 'Harga minimal Rp 100.000.',
            ]);

            $cleanImages = array_values(array_filter(array_map('trim', $this->packageImages)));
            $imgCheck = $subService->canUseImages($vendor, count($cleanImages));
            if (!$imgCheck['allowed']) {
                $this->limitError = $imgCheck['message'];
                return;
            }

            $cleanFeatures = array_values(array_filter(array_map(
                fn ($f) => trim((string) $f),
                $this->packageFeatures
            ), fn ($f) => $f !== ''));

            $pkg = ServicePackage::where('vendor_id', $vendor->id)->find($this->selectedPackageId);
            if ($pkg) {
                if ($this->packageIsPopular) {
                    ServicePackage::where('vendor_id', $vendor->id)->where('id', '!=', $pkg->id)->update(['is_popular' => false]);
                }

                $pkg->update([
                    'name' => $this->packageName,
                    'category_id' => $this->packageCategoryId ?: $pkg->category_id,
                    'tier' => in_array($this->packageTier, ['bronze', 'silver', 'gold', 'platinum', 'standard'], true) ? $this->packageTier : 'standard',
                    'price' => (int) $this->packagePrice,
                    'pax' => (int) $this->packagePax,
                    'unit' => $this->packageUnit ?: 'paket',
                    'is_popular' => (bool) $this->packageIsPopular,
                    'description' => $this->packageDuration,
                    'features' => $cleanFeatures,
                    'images' => $cleanImages ?: ($vendor->image_url ? [$vendor->image_url] : []),
                ]);

                $this->packageFeatures = count($cleanFeatures) > 0 ? $cleanFeatures : [''];
                $this->packageImages = $pkg->images;

                $this->syncVendorStartingPrice($vendor);
                app(RagService::class)->syncKnowledgeBase(false);
            }
        }

        $this->successMessage = 'Perubahan paket layanan, rincian fasilitas & foto berhasil disimpan ke katalog publik!';
        $this->dispatch('toast', message: $this->successMessage);
    }

    protected function syncVendorStartingPrice(Vendor $vendor): void
    {
        $minPrice = ServicePackage::where('vendor_id', $vendor->id)->where('status', 'active')->min('price');
        if ($minPrice) {
            $vendor->update(['starting_price' => (int) $minPrice]);
        }
    }

    public function resetValues(): void
    {
        if ($this->selectedPackageId) {
            $this->selectPackage($this->selectedPackageId);
        } else {
            $this->packageName = 'Royal Heritage Couture & Fine Photography';
            $this->packagePrice = 48000000;
            $this->dpRate = 30;
            $this->settlementTime = 'H-7';
        }
        $this->successMessage = null;
        $this->limitError = null;
    }

    public function render()
    {
        $vendor = $this->resolveVendor();
        $packages = ServicePackage::where('vendor_id', $vendor?->id)->with('category')->get();
        $categories = Category::all();

        $activePlan = $vendor?->effectivePlan();
        $activeCount = $packages->where('status', 'active')->count();
        $limitLabel = ($activePlan && !$activePlan->isUnlimitedServices()) ? $activePlan->max_services : 'Tanpa Batas';
        $maxImagesPerService = $activePlan?->max_images_per_service ?? 3;

        $addonsTotal = 0;
        foreach ($this->addons as $item) {
            if ($item['active']) {
                $addonsTotal += $item['price'];
            }
        }

        $grandTotal = (int) $this->packagePrice + $addonsTotal;
        $calculatedDp = (int) round($grandTotal * ($this->dpRate / 100));
        $calculatedRemaining = $grandTotal - $calculatedDp;

        return view('livewire.mitra.services-manager', [
            'vendor' => $vendor,
            'packages' => $packages,
            'categories' => $categories,
            'activePlan' => $activePlan,
            'activeCount' => $activeCount,
            'limitLabel' => $limitLabel,
            'maxImagesPerService' => $maxImagesPerService,
            'addonsTotal' => $addonsTotal,
            'grandTotal' => $grandTotal,
            'calculatedDp' => $calculatedDp,
            'calculatedRemaining' => $calculatedRemaining,
        ])->layout('components.layouts.mitra', [
            'title' => 'Kelola Layanan & Harga - Mitra Temu Janji'
        ]);
    }
}
