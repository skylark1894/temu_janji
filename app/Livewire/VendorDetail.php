<?php

namespace App\Livewire;

use App\Models\Vendor;
use App\Models\ServicePackage;
use Livewire\Component;

class VendorDetail extends Component
{
    public Vendor $vendor;
    public $activeTab = 'deskripsi';
    public $selectedPackageId;
    public $bookingDate = '2026-10-24';
    public $guestCount = 300;
    public $notes = '';
    public $activeImageIndex = 0;

    public function mount($slug = 'harmoni-gourmet-banquet')
    {
        $this->vendor = Vendor::with(['packages', 'reviews'])->where('slug', $slug)->firstOrFail();
        
        $popular = $this->vendor->packages->firstWhere('is_popular', true);
        $this->selectedPackageId = $popular ? $popular->id : ($this->vendor->packages->first()->id ?? null);
    }

    public function selectPackage($packageId)
    {
        $this->selectedPackageId = $packageId;
    }

    public function increaseGuests()
    {
        $this->guestCount += 50;
    }

    public function decreaseGuests()
    {
        if ($this->guestCount > 100) {
            $this->guestCount -= 50;
        }
    }

    public function getSelectedPackageProperty()
    {
        return $this->vendor->packages->firstWhere('id', $this->selectedPackageId);
    }

    public function proceedToCheckout()
    {
        return redirect()->route('checkout', [
            'vendor_id' => $this->vendor->id,
            'package_id' => $this->selectedPackageId,
            'event_date' => $this->bookingDate,
            'guests' => $this->guestCount,
            'notes' => $this->notes,
        ]);
    }

    public function render()
    {
        return view('livewire.vendor-detail', [
            'selectedPackage' => $this->selectedPackage,
        ])->layout('components.layouts.app', [
            'title' => $this->vendor->name . ' - Temu Janji Wedding Vendor'
        ]);
    }
}
