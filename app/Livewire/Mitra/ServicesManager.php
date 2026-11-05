<?php

namespace App\Livewire\Mitra;

use App\Models\Category;
use App\Models\ServicePackage;
use App\Models\Vendor;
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
    public $dpRate = 30; // percentage: 20, 30, 40
    public $settlementTime = 'H-7'; // H-14, H-7, H-3

    // Addons state
    public $addons = [
        'drone' => ['name' => 'Drone 4K Cinematic Master', 'price' => 4500000, 'active' => true, 'icon' => 'videocam', 'desc' => 'Pilot berlisensi & kompilasi 60 detik teaser reels'],
        'album' => ['name' => 'Fine-Art Linen Heirloom Album', 'price' => 3800000, 'active' => true, 'icon' => 'menu_book', 'desc' => '30x30 cm custom hand-stitched linen cover (40 halaman)'],
        'crew' => ['name' => 'Extra Visual Artist Crew', 'price' => 2500000, 'active' => false, 'icon' => 'group', 'desc' => '1 Additional fine-art photographer + 1 lighting assistant'],
        'sde' => ['name' => 'Same Day Edit (SDE) Teaser', 'price' => 3500000, 'active' => false, 'icon' => 'movie_filter', 'desc' => 'Video teaser 3 menit siap tayang saat resepsi malam']
    ];

    public $successMessage = null;

    public function mount()
    {
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($user?->isAdmin() ? Vendor::first() : null);

        if ($vendor) {
            $this->vendorId = $vendor->id;
            $firstPkg = ServicePackage::where('vendor_id', $vendor->id)->first();
            if ($firstPkg) {
                $this->selectPackage($firstPkg->id);
            }
        }
    }

    public function selectPackage($packageId)
    {
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));

        $this->selectedPackageId = $packageId;
        $pkg = ServicePackage::where('vendor_id', $vendor?->id)->find($packageId);
        if ($pkg) {
            $this->packageName = $pkg->name;
            $this->packageCategory = $pkg->category?->name ?? 'Layanan Pernikahan';
            $this->packagePrice = (int)$pkg->price;
            $this->packageDuration = $pkg->description ?? 'Paket Lengkap';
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
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));

        if ($this->selectedPackageId && $vendor) {
            $pkg = ServicePackage::where('vendor_id', $vendor->id)->find($this->selectedPackageId);
            if ($pkg) {
                $pkg->update([
                    'name' => $this->packageName,
                    'price' => $this->packagePrice,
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
    }

    public function render()
    {
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));
        $packages = ServicePackage::where('vendor_id', $vendor?->id)->get();
        $categories = Category::all();

        // Calculate dynamic values
        $addonsTotal = 0;
        foreach ($this->addons as $item) {
            if ($item['active']) {
                $addonsTotal += $item['price'];
            }
        }

        $grandTotal = (int)$this->packagePrice + $addonsTotal;
        $calculatedDp = (int)round($grandTotal * ($this->dpRate / 100));
        $calculatedRemaining = $grandTotal - $calculatedDp;

        return view('livewire.mitra.services-manager', [
            'vendor' => $vendor,
            'packages' => $packages,
            'categories' => $categories,
            'addonsTotal' => $addonsTotal,
            'grandTotal' => $grandTotal,
            'calculatedDp' => $calculatedDp,
            'calculatedRemaining' => $calculatedRemaining,
        ])->layout('components.layouts.mitra', [
            'title' => 'Kelola Layanan & Harga - Mitra Temu Janji'
        ]);
    }
}
