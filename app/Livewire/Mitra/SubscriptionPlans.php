<?php

namespace App\Livewire\Mitra;

use App\Models\SubscriptionPlan;
use App\Models\Vendor;
use App\Models\VendorSubscription;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SubscriptionPlans extends Component
{
    public $vendorId;
    public $billingCycle = 'monthly'; // monthly, yearly
    public $activePlanSlug = 'pro'; // current active tier
    public $successMessage = null;

    // FAQ state
    public $activeFaq = null;

    public function mount()
    {
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($user?->isAdmin() ? Vendor::first() : null);
        $this->vendorId = $vendor ? $vendor->id : null;

        if ($vendor) {
            $sub = VendorSubscription::where('vendor_id', $vendor->id)
                ->where('status', 'active')
                ->latest()
                ->first();
            if ($sub && $sub->plan) {
                $this->activePlanSlug = $sub->plan->slug;
            }
        }
    }

    public function toggleBilling($cycle)
    {
        $this->billingCycle = $cycle;
    }

    public function toggleFaq($index)
    {
        $this->activeFaq = ($this->activeFaq === $index) ? null : $index;
    }

    public function choosePlan($slug)
    {
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));
        $plan = SubscriptionPlan::where('slug', $slug)->first();

        if ($vendor && $plan) {
            $price = $plan->price;
            if ($this->billingCycle === 'yearly') {
                $price = (int)round($plan->price * 12 * 0.8);
            }

            // Update or create subscription
            VendorSubscription::create([
                'vendor_id' => $vendor->id,
                'subscription_plan_id' => $plan->id,
                'start_date' => now(),
                'end_date' => $this->billingCycle === 'yearly' ? now()->addYear() : now()->addMonth(),
                'status' => 'active',
                'price_paid' => $price,
            ]);

            // Update vendor commission rate according to plan
            $vendor->update([
                'commission_rate' => $plan->commission_rate,
            ]);

            $this->activePlanSlug = $slug;
            $this->successMessage = "Selamat! Paket langganan Anda berhasil diperbarui menjadi {$plan->name}. Komisi baru: {$plan->commission_rate}%.";
            $this->dispatch('toast', message: $this->successMessage);
        }
    }

    public function render()
    {
        $user = Auth::user();
        $vendor = $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));
        $plans = SubscriptionPlan::all();

        return view('livewire.mitra.subscription-plans', [
            'vendor' => $vendor,
            'plans' => $plans,
        ])->layout('components.layouts.mitra', [
            'title' => 'Paket Langganan Mitra - Temu Janji'
        ]);
    }
}
