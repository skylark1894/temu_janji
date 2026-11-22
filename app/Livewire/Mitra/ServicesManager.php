<?php

namespace App\Livewire\Mitra;

use App\Models\Category;
use App\Models\ServicePackage;
use App\Models\Vendor;
use App\Services\SubscriptionService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ServicesManager extends Component
{
    public $vendorId;
    public $selectedPackageId = null;

    // Form inputs for editing selected package
    public $packageName = 'Royal Heritage Couture & Fine Photography';
    public $packageCategory = 'Fine Art Wedding Photography';
    public $packageDuration = 'Pemberkatan & Resepsi (12 Jam)';
    public $packagePrice = 48000000;
    public $dpRate = 30;
    public $settlementTime = 'H-7';

    // New Service Modal (FR-10, FR-12)
    public $showAddModal = false;
    public $newName = '';
    public $newCategoryId = null;
    public $newPrice = 15000000;
    public $newPax = 300;
    public $newUnit = 'paket';
    public $newDescription = '';
    public $newImagesText = '';

    // Addons preview state
    public $addons = [
        'drone' => ['name' => 'Drone 4K Cinematic Master', 'price' => 4500000, 'active' => true, 'icon' => 'videocam', 'desc' => 'Pilot berlisensi & kompilasi 60 detik teaser reels'],
        'album' => ['name' => 'Fine-Art Linen Heirloom Album', 'price' => 3800000, 'active' => true, 'icon' => 'menu_book', 'desc' => '30x30 cm custom hand-stitched linen cover (40 halaman)'],
        'crew' => ['name' => 'Extra Visual Artist Crew', 'price' => 2500000, 'active' => false, 'icon' => 'group', 'desc' => '1 Additional fine-art photographer + 1 lighting assistant'],
        'sde' => ['name' => 'Same Day Edit (SDE) Teaser', 'price' => 3500000, 'active' => false, 'icon' => 'movie_filter', 'desc' => 'Video teaser 3 menit siap tayang saat resepsi malam']
    ];

    public $successMessage = null;
    public $limitError = null;

    public function mount()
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

    public function selectPackage($packageId)
    {
        $vendor = $this->resolveVendor();
        $this->selectedPackageId = $packageId;
        $pkg = ServicePackage::where('vendor_id', $vendor?->id)->find($packageId);
        if ($pkg) {
            $this->packageName = $pkg->name;
            $this->packageCategory = $pkg->category?->name ?? ($vendor?->category ?? 'Layanan Pernikahan');
            $this->packagePrice = (int) $pkg->price;
            $this->packageDuration = $pkg->description ?? 'Paket Lengkap';
        }
    }

    public function openAddModal(SubscriptionService $subService)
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

        $this->reset(['newName', 'newDescription', 'newImagesText']);
        $this->newPrice = 15000000;
        $this->newPax = 300;
        $this->newUnit = 'paket';
        $this->newCategoryId = $vendor->category_id ?? Category::first()?->id;
        $this->showAddModal = true;
    }

    public function createPackage(SubscriptionService $subService)
    {
        $this->limitError = null;
        $vendor = $this->resolveVendor();
        if (!$vendor) {
            return;
        }

        $this->validate([
            'newName' => 'required|string|max:255',
            'newPrice' => 'required|integer|min:100000',
            'newPax' => 'required|integer|min:10',
            'newDescription' => 'required|string|min:5',
        ], [
            'newName.required' => 'Nama layanan wajib diisi.',
            'newPrice.min' => 'Harga minimal Rp 100.000.',
            'newDescription.required' => 'Deskripsi layanan wajib diisi.',
        ]);

        // FR-12: Enforce service count limit
        $serviceCheck = $subService->canActivateService($vendor);
        if (!$serviceCheck['allowed']) {
            $this->limitError = $serviceCheck['message'];
            $this->showAddModal = false;
            return;
        }

        // Enforce image count limit per plan (Free 3, Pro 10, Premium 20)
        $images = array_values(array_filter(array_map('trim', explode(',', (string) $this->newImagesText))));
        $imgCheck = $subService->canUseImages($vendor, count($images));
        if (!$imgCheck['allowed']) {
            $this->addError('newImagesText', $imgCheck['message']);
            return;
        }

        $pkg = ServicePackage::create([
            'vendor_id' => $vendor->id,
            'category_id' => $this->newCategoryId ?: $vendor->category_id,
            'name' => $this->newName,
            'tier' => 'standard',
            'price' => (int) $this->newPrice,
            'pax' => (int) $this->newPax,
            'unit' => $this->newUnit ?: 'paket',
            'city' => $vendor->city,
            'description' => $this->newDescription,
            'features' => ['Konsultasi Konsep & Persiapan', 'Tim Profesional Berpengalaman', 'Proteksi Kontrak Digital & Escrow'],
            'images' => $images ?: [$vendor->image_url],
            'status' => 'active',
        ]);

        $this->showAddModal = false;
        $this->selectPackage($pkg->id);
        $this->successMessage = "Layanan baru \"{$pkg->name}\" berhasil ditambahkan dan aktif.";
        $this->dispatch('toast', message: $this->successMessage);
    }

    public function toggleStatus(int $packageId, SubscriptionService $subService)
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
    }

    public function toggleAddon($key)
    {
        if (isset($this->addons[$key])) {
            $this->addons[$key]['active'] = !$this->addons[$key]['active'];
        }
    }

    public function saveChanges()
    {
        $this->limitError = null;
        $vendor = $this->resolveVendor();

        if ($this->selectedPackageId && $vendor) {
            $pkg = ServicePackage::where('vendor_id', $vendor->id)->find($this->selectedPackageId);
            if ($pkg) {
                $pkg->update([
                    'name' => $this->packageName,
                    'price' => (int) $this->packagePrice,
                    'description' => $this->packageDuration,
                ]);
            }
        }

        $this->successMessage = 'Perubahan konfigurasi paket berhasil disimpan ke draf atelier publik!';
        $this->dispatch('toast', message: $this->successMessage);
    }

    public function resetValues()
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
            'addonsTotal' => $addonsTotal,
            'grandTotal' => $grandTotal,
            'calculatedDp' => $calculatedDp,
            'calculatedRemaining' => $calculatedRemaining,
        ])->layout('components.layouts.mitra', [
            'title' => 'Kelola Layanan & Harga - Mitra Temu Janji'
        ]);
    }
}
