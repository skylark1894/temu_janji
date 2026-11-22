<?php

namespace App\Livewire\Mitra;

use App\Models\Category;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProfileManager extends Component
{
    public $vendorId;
    public $name = '';
    public $categoryId;
    public $city = '';
    public $address = '';
    public $capacity = '';
    public $description = '';
    public $documentNotes = '';
    public $imageUrl = '';
    public $bankName = '';
    public $bankAccountNumber = '';
    public $bankAccountHolder = '';
    public $successMessage = null;

    public function mount()
    {
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($user?->isAdmin() ? Vendor::first() : null);

        if ($vendor) {
            $this->vendorId = $vendor->id;
            $this->name = $vendor->name;
            $this->categoryId = $vendor->category_id;
            $this->city = $vendor->city;
            $this->address = $vendor->address ?? '';
            $this->capacity = $vendor->capacity ?? '';
            $this->description = $vendor->description ?? '';
            $this->documentNotes = $vendor->document_notes ?? '';
            $this->imageUrl = $vendor->image_url ?? '';
            $this->bankName = $vendor->bank_name ?? '';
            $this->bankAccountNumber = $vendor->bank_account_number ?? '';
            $this->bankAccountHolder = $vendor->bank_account_holder ?? '';
        }
    }

    public function saveProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'imageUrl' => 'required|url',
        ], [
            'name.required' => 'Nama usaha wajib diisi.',
            'city.required' => 'Kota wajib diisi.',
            'description.required' => 'Deskripsi usaha wajib diisi.',
            'imageUrl.required' => 'URL gambar utama wajib diisi.',
            'imageUrl.url' => 'Format URL gambar tidak valid.',
        ]);

        $user = Auth::user();
        $vendor = $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : null);

        if ($vendor) {
            $cat = $this->categoryId ? Category::find($this->categoryId) : null;

            $vendor->update([
                'name' => $this->name,
                'category_id' => $cat?->id ?? $vendor->category_id,
                'category' => $cat?->name ?? $vendor->category,
                'city' => $this->city,
                'address' => $this->address,
                'capacity' => $this->capacity,
                'description' => $this->description,
                'document_notes' => $this->documentNotes,
                'image_url' => $this->imageUrl,
                'bank_name' => $this->bankName,
                'bank_account_number' => $this->bankAccountNumber,
                'bank_account_holder' => $this->bankAccountHolder,
            ]);

            $this->successMessage = 'Profil usaha vendor berhasil diperbarui dan disinkronkan ke halaman publik.';
        }
    }

    public function render()
    {
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));
        $categories = Category::all();

        return view('livewire.mitra.profile-manager', [
            'vendor' => $vendor,
            'categories' => $categories,
        ])->layout('components.layouts.mitra', [
            'title' => 'Profil Usaha Vendor - Mitra Temu Janji'
        ]);
    }
}
