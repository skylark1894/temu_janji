<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Payout;
use App\Models\Vendor;
use App\Models\VendorSubscription;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $gmv = (int) Order::whereIn('status', ['dp_paid', 'confirmed', 'fully_paid', 'completed'])->sum('total_amount');
        $totalCommission = (int) Payout::where('status', '!=', 'cancelled')->sum('commission_amount');
        $subscriptionRevenue = (int) VendorSubscription::sum('price_paid');
        $platformRevenue = $totalCommission + $subscriptionRevenue;
        $effectiveTakeRate = $gmv > 0 ? round(($platformRevenue / $gmv) * 100, 2) : 0;

        $activeVendorsCount = Vendor::where('status', 'active')->count();
        $pendingVendorsCount = Vendor::where('status', 'pending')->count();

        $paidPlanVendorsCount = Vendor::whereHas('activeSubscription.plan', fn ($q) => $q->where('price_monthly', '>', 0))->count();
        $paidConversionRate = $activeVendorsCount > 0 ? round(($paidPlanVendorsCount / $activeVendorsCount) * 100, 1) : 0;

        $pendingVendors = Vendor::with('user', 'categoryRef')->where('status', 'pending')->latest()->take(5)->get();
        $pendingPayouts = Payout::with('vendor', 'orderItem.order')->where('status', 'pending')->latest()->take(5)->get();
        $pendingRefundOrders = Order::where('status', 'cancelled')->where('refund_status', 'pending_manual_refund')->latest()->take(5)->get();

        return view('livewire.admin.dashboard', [
            'gmv' => $gmv,
            'totalCommission' => $totalCommission,
            'subscriptionRevenue' => $subscriptionRevenue,
            'platformRevenue' => $platformRevenue,
            'effectiveTakeRate' => $effectiveTakeRate,
            'activeVendorsCount' => $activeVendorsCount,
            'pendingVendorsCount' => $pendingVendorsCount,
            'paidConversionRate' => $paidConversionRate,
            'pendingVendors' => $pendingVendors,
            'pendingPayouts' => $pendingPayouts,
            'pendingRefundOrders' => $pendingRefundOrders,
        ])->layout('components.layouts.admin', [
            'title' => 'Dashboard Admin & KPI - Temu Janji'
        ]);
    }
}
