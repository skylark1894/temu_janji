<?php

namespace App\Livewire\Mitra;

use App\Models\OrderItem;
use App\Models\Payout;
use App\Models\ServicePackage;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public $vendorId;

    public function mount()
    {
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($user?->isAdmin() ? Vendor::first() : null);
        $this->vendorId = $vendor ? $vendor->id : null;
    }

    public function render()
    {
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));

        $activePackages = ServicePackage::where('vendor_id', $vendor?->id)->where('status', 'active')->count();
        $totalPackages = ServicePackage::where('vendor_id', $vendor?->id)->count();
        $activePlan = $vendor?->effectivePlan();

        $vendorItemsQuery = OrderItem::with(['order', 'package'])
            ->where('vendor_id', $vendor?->id);

        $pendingItems = (clone $vendorItemsQuery)->where('status', 'pending')->count();
        $confirmedItems = (clone $vendorItemsQuery)->where('status', 'confirmed')->count();
        $completedItems = (clone $vendorItemsQuery)->where('status', 'completed')->count();
        $totalItems = (clone $vendorItemsQuery)->count();

        $netPaidEarnings = Payout::where('vendor_id', $vendor?->id)->where('status', 'paid')->sum('net_amount');
        $pendingPayoutEarnings = Payout::where('vendor_id', $vendor?->id)->where('status', 'pending')->sum('net_amount');
        $escrowInProgress = (clone $vendorItemsQuery)
            ->whereNotIn('status', ['rejected', 'cancelled'])
            ->whereHas('order', fn ($oq) => $oq->whereIn('status', ['dp_paid', 'confirmed']))
            ->sum('price');

        $recentItems = (clone $vendorItemsQuery)->latest()->take(5)->get();
        $upcomingAvailabilities = VendorAvailability::where('vendor_id', $vendor?->id)
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date', 'asc')
            ->take(4)
            ->get();

        return view('livewire.mitra.dashboard', [
            'vendor' => $vendor,
            'activePlan' => $activePlan,
            'activePackages' => $activePackages,
            'totalPackages' => $totalPackages,
            'pendingOrders' => $pendingItems,
            'confirmedOrders' => $confirmedItems,
            'completedOrders' => $completedItems,
            'totalOrders' => $totalItems,
            'totalEarnings' => $netPaidEarnings + $pendingPayoutEarnings,
            'escrowBalance' => $escrowInProgress + $pendingPayoutEarnings,
            'recentItems' => $recentItems,
            'upcomingAvailabilities' => $upcomingAvailabilities,
        ])->layout('components.layouts.mitra', [
            'title' => 'Beranda Mitra - Temu Janji'
        ]);
    }
}
