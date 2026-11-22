<?php

namespace App\Livewire;

use App\Models\Review;
use App\Models\Vendor;
use Livewire\Component;

class Home extends Component
{
    public $quickBudget = 80000000;
    public $quickGuests = 300;
    public $quickCity = 'Jakarta Selatan';

    public function startAiPlanner()
    {
        return redirect()->route('ai-planner', [
            'budget' => $this->quickBudget,
            'guests' => $this->quickGuests,
            'city' => $this->quickCity,
        ]);
    }

    public function render()
    {
        // FR-06 & BM Sec 3: Only active vendors, sorted by subscription priority -> rating
        $featuredVendors = Vendor::active()
            ->with(['activePackages', 'reviews', 'activeSubscription.plan'])
            ->orderByRaw("COALESCE((SELECT sp.catalog_priority FROM vendor_subscriptions vs JOIN subscription_plans sp ON vs.subscription_plan_id = sp.id WHERE vs.vendor_id = vendors.id AND vs.status IN ('active','trialing','grace_period') ORDER BY vs.id DESC LIMIT 1), 1) DESC")
            ->orderByDesc('is_featured')
            ->orderByDesc('rating')
            ->take(6)
            ->get();

        $reviews = Review::with('vendor')->latest()->take(3)->get();

        return view('livewire.home', [
            'featuredVendors' => $featuredVendors,
            'reviews' => $reviews,
        ])->layout('components.layouts.app', [
            'title' => 'Temu Janji - Rancang Hari Bahagiamu, Sesuai Anggaran'
        ]);
    }
}
