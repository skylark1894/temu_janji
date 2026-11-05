<?php

namespace App\Livewire\Mitra;

use App\Models\Order;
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

        $totalPackages = ServicePackage::where('vendor_id', $vendor?->id)->count();

        // Orders specifically for this vendor
        $vendorOrdersQuery = Order::where(function($q) use ($vendor) {
            if ($vendor) {
                $q->where('vendor_id', $vendor->id)
                  ->orWhereHas('items', fn($itemQ) => $itemQ->where('vendor_id', $vendor->id));
            }
        });

        $pendingOrders = (clone $vendorOrdersQuery)->where('status', 'pending')->count();
        $confirmedOrders = (clone $vendorOrdersQuery)->whereIn('status', ['confirmed', 'dp_paid', 'down_payment_paid'])->count();
        $completedOrders = (clone $vendorOrdersQuery)->where('status', 'completed')->count();
        $totalOrders = (clone $vendorOrdersQuery)->count();

        $totalEarnings = (clone $vendorOrdersQuery)->whereIn('status', ['confirmed', 'completed', 'dp_paid', 'down_payment_paid'])->sum('total_amount');
        $escrowBalance = (clone $vendorOrdersQuery)->whereIn('status', ['confirmed', 'dp_paid', 'down_payment_paid'])->sum('dp_amount');

        $recentOrders = (clone $vendorOrdersQuery)->latest()->take(5)->get();
        $upcomingAvailabilities = VendorAvailability::where('vendor_id', $vendor?->id)
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date', 'asc')
            ->take(4)
            ->get();

        return view('livewire.mitra.dashboard', [
            'vendor' => $vendor,
            'totalPackages' => $totalPackages,
            'pendingOrders' => $pendingOrders,
            'confirmedOrders' => $confirmedOrders,
            'completedOrders' => $completedOrders,
            'totalOrders' => $totalOrders,
            'totalEarnings' => $totalEarnings,
            'escrowBalance' => $escrowBalance,
            'recentOrders' => $recentOrders,
            'upcomingAvailabilities' => $upcomingAvailabilities,
        ])->layout('components.layouts.mitra', [
            'title' => 'Beranda Mitra - Temu Janji'
        ]);
    }
}
