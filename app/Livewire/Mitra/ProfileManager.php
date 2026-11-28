<?php

namespace App\Livewire\Mitra;

use App\Models\Category;
use App\Models\ServicePackage;
use App\Models\Vendor;
use App\Services\RagService;
use Closure;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfileManager extends Component
{
    use WithFileUploads;

    public $vendorId;
    public $name = '';
    public $categoryId;
    public $city = '';
    public $address = '';
    public $capacity = '';
    public $badge = '';
    public $startingPrice = 0;
    public $priceRange = '';
    public $description = '';
    public $documentNotes = '';
    public $documentUrl = '';
    public $imageUrl = '';

    // Media uploads & gallery
    public $bannerUpload = null;
    public $gallery = [];
    public $galleryUploads = [];
    public $newGalleryUrl = '';
    public $documentUpload = null;

    // Structured catalog content matching dummy data
    public $themes = [];
    public $features = [];

    // Payout bank account
    public $bankName = '';
    public $bankAccountNumber = '';
    public $bankAccountHolder = '';

    public $successMessage = null;

    public function mount(): void
    {
        $vendor = $this->resolveVendor();

        if ($vendor) {
            $this->vendorId = $vendor->id;
            $this->name = $vendor->name;
            $this->categoryId = $vendor->category_id;
            $this->city = $vendor->city;
            $this->address = $vendor->address ?? '';
            $this->capacity = $vendor->capacity ?? '';
            $this->badge = $vendor->badge ?? '';
            $this->startingPrice = (int) ($vendor->starting_price ?? 0);
            $this->priceRange = $vendor->price_range ?? '';
            $this->description = $vendor->description ?? '';
            $this->documentNotes = $vendor->document_notes ?? '';
            $this->documentUrl = $vendor->document_url ?? '';
            $this->imageUrl = $vendor->image_url ?? '';
            $this->gallery = is_array($vendor->gallery) && count($vendor->gallery) > 0
                ? array_values($vendor->gallery)
                : ($vendor->image_url ? [$vendor->image_url] : []);
            $this->themes = is_array($vendor->themes) && count($vendor->themes) > 0
                ? array_values($vendor->themes)
                : [['name' => '', 'desc' => '']];
            $this->features = is_array($vendor->features) && count($vendor->features) > 0
                ? array_values($vendor->features)
                : [''];
            $this->bankName = $vendor->bank_name ?? '';
            $this->bankAccountNumber = $vendor->bank_account_number ?? '';
            $this->bankAccountHolder = $vendor->bank_account_holder ?? '';
        }
    }

    protected function resolveVendor(): ?Vendor
    {
        $user = Auth::user();
        return $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));
    }

    public function updatedBannerUpload(): void
    {
        $this->validate([
            'bannerUpload' => 'image|max:5120',
        ], [
            'bannerUpload.image' => 'File banner harus berupa gambar (JPG, PNG, WEBP).',
            'bannerUpload.max' => 'Ukuran foto banner maksimal 5MB.',
        ]);

        $path = $this->bannerUpload->store('vendors/banners', 'public');
        $this->imageUrl = '/storage/' . $path;

        if (!in_array($this->imageUrl, $this->gallery, true)) {
            array_unshift($this->gallery, $this->imageUrl);
        }

        $this->bannerUpload = null;
    }

    public function updatedGalleryUploads(): void
    {
        if (empty($this->galleryUploads)) {
            return;
        }

        $this->validate([
            'galleryUploads.*' => 'image|max:5120',
        ], [
            'galleryUploads.*.image' => 'Semua file galeri harus berupa gambar (JPG, PNG, WEBP).',
            'galleryUploads.*.max' => 'Ukuran tiap foto galeri maksimal 5MB.',
        ]);

        foreach ($this->galleryUploads as $file) {
            $path = $file->store('vendors/gallery', 'public');
            $this->gallery[] = '/storage/' . $path;
        }

        $this->galleryUploads = [];
    }

    public function addGalleryUrl(): void
    {
        $url = trim((string) $this->newGalleryUrl);
        if ($url === '') {
            return;
        }

        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://') && !str_starts_with($url, '/storage/')) {
            $this->addError('newGalleryUrl', 'Masukkan URL gambar yang valid (https://...).');
            return;
        }

        $this->gallery[] = $url;
        $this->newGalleryUrl = '';
        $this->resetErrorBag('newGalleryUrl');
    }

    public function removeGalleryPhoto(int $index): void
    {
        if (isset($this->gallery[$index])) {
            unset($this->gallery[$index]);
            $this->gallery = array_values($this->gallery);
        }
    }

    public function setGalleryAsBanner(int $index): void
    {
        if (isset($this->gallery[$index])) {
            $this->imageUrl = $this->gallery[$index];
        }
    }

    public function addTheme(): void
    {
        $this->themes[] = ['name' => '', 'desc' => ''];
    }

    public function removeTheme(int $index): void
    {
        if (isset($this->themes[$index])) {
            unset($this->themes[$index]);
            $this->themes = array_values($this->themes);
        }
    }

    public function addFeature(): void
    {
        $this->features[] = '';
    }

    public function removeFeature(int $index): void
    {
        if (isset($this->features[$index])) {
            unset($this->features[$index]);
            $this->features = array_values($this->features);
        }
    }

    public function syncStartingPriceFromPackages(): void
    {
        $vendor = $this->resolveVendor();
        if (!$vendor) {
            return;
        }

        $min = ServicePackage::where('vendor_id', $vendor->id)->where('status', 'active')->min('price');
        $max = ServicePackage::where('vendor_id', $vendor->id)->where('status', 'active')->max('price');

        if ($min) {
            $this->startingPrice = (int) $min;
            $this->priceRange = $max && $max > $min
                ? 'Rp ' . number_format($min, 0, ',', '.') . ' - Rp ' . number_format($max, 0, ',', '.')
                : 'Mulai Rp ' . number_format($min, 0, ',', '.');
        }
    }

    public function saveProfile(): void
    {
        if ($this->bannerUpload) {
            $this->updatedBannerUpload();
        }
        if (!empty($this->galleryUploads)) {
            $this->updatedGalleryUploads();
        }

        $this->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'startingPrice' => 'required|integer|min:0',
            'description' => 'required|string|min:10',
            'documentUpload' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'imageUrl' => [
                'required',
                'string',
                function (string $attribute, mixed $value, Closure $fail) {
                    $v = (string) $value;
                    if (!str_starts_with($v, 'http://') && !str_starts_with($v, 'https://') && !str_starts_with($v, '/storage/')) {
                        $fail('Unggah foto banner atau masukkan URL gambar yang valid.');
                    }
                },
            ],
        ], [
            'name.required' => 'Nama usaha wajib diisi.',
            'city.required' => 'Kota wajib diisi.',
            'startingPrice.required' => 'Harga mulai wajib diisi.',
            'description.required' => 'Deskripsi usaha wajib diisi.',
            'description.min' => 'Deskripsi usaha minimal 10 karakter.',
            'imageUrl.required' => 'Foto banner utama usaha wajib diisi.',
            'documentUpload.mimes' => 'Dokumen harus berformat PDF, JPG, PNG, atau WEBP.',
            'documentUpload.max' => 'Ukuran dokumen maksimal 5MB.',
        ]);

        $vendor = $this->resolveVendor();
        if (!$vendor) {
            return;
        }

        if ($this->documentUpload) {
            $docPath = $this->documentUpload->store('vendors/documents', 'public');
            $this->documentUrl = '/storage/' . $docPath;
            $this->documentUpload = null;
        }

        $cleanThemes = array_values(array_filter(array_map(function ($item) {
            $tName = trim((string) ($item['name'] ?? ''));
            $tDesc = trim((string) ($item['desc'] ?? ''));
            return $tName !== '' ? ['name' => $tName, 'desc' => $tDesc] : null;
        }, $this->themes)));

        $cleanFeatures = array_values(array_filter(array_map(
            fn ($f) => trim((string) $f),
            $this->features
        ), fn ($f) => $f !== ''));

        $cleanGallery = array_values(array_filter(array_map(
            fn ($g) => trim((string) $g),
            $this->gallery
        ), fn ($g) => $g !== ''));

        if (empty($cleanGallery) && $this->imageUrl) {
            $cleanGallery = [$this->imageUrl];
        }

        $cat = $this->categoryId ? Category::find($this->categoryId) : null;

        $vendor->update([
            'name' => $this->name,
            'category_id' => $cat?->id ?? $vendor->category_id,
            'category' => $cat?->name ?? $vendor->category,
            'city' => $this->city,
            'address' => $this->address,
            'capacity' => $this->capacity,
            'badge' => $this->badge ?: null,
            'starting_price' => (int) $this->startingPrice,
            'price_range' => $this->priceRange ?: null,
            'description' => $this->description,
            'document_notes' => $this->documentNotes,
            'document_url' => $this->documentUrl ?: null,
            'image_url' => $this->imageUrl,
            'gallery' => $cleanGallery,
            'themes' => $cleanThemes,
            'features' => $cleanFeatures,
            'bank_name' => $this->bankName,
            'bank_account_number' => $this->bankAccountNumber,
            'bank_account_holder' => $this->bankAccountHolder,
        ]);

        $this->gallery = $cleanGallery;
        $this->themes = count($cleanThemes) > 0 ? $cleanThemes : [['name' => '', 'desc' => '']];
        $this->features = count($cleanFeatures) > 0 ? $cleanFeatures : [''];

        app(RagService::class)->syncKnowledgeBase(false);

        $this->successMessage = 'Konten etalase, banner, galeri, tema & profil usaha berhasil disimpan dan disinkronkan ke katalog publik.';
    }

    public function render()
    {
        $vendor = $this->resolveVendor();
        $categories = Category::all();

        return view('livewire.mitra.profile-manager', [
            'vendor' => $vendor,
            'categories' => $categories,
        ])->layout('components.layouts.mitra', [
            'title' => 'Kelola Konten & Profil Etalase - Mitra Temu Janji'
        ]);
    }
}
