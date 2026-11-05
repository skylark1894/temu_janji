<?php

namespace App\Livewire\Mitra;

use App\Models\Order;
use App\Models\ServicePackage;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use Livewire\Component;

class Dashboard extends Component
{
    public $vendorId;

    public function mount()
    {
        $vendor = Vendor::first();
        $this->vendorId = $vendor ? $vendor->id : null;
    }

    public function render()
    {
        $vendor = Vendor::find($this->vendorId) ?? Vendor::first();

        $totalPackages = ServicePackage::where('vendor_id', $vendor?->id)->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $confirmedOrders = Order::whereIn('status', ['confirmed', 'down_payment_paid'])->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $totalOrders = Order::count();

        $totalEarnings = Order::whereIn('status', ['confirmed', 'completed', 'dp_paid', 'down_payment_paid'])->sum('total_amount');
        $escrowBalance = Order::whereIn('status', ['confirmed', 'dp_paid', 'down_payment_paid'])->sum('dp_amount');

        $recentOrders = Order::latest()->take(5)->get();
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
