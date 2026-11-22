<?php

namespace App\Livewire\Admin;

use App\Models\SubscriptionPlan;
use Livewire\Component;

class PlanManager extends Component
{
    public $editingPlanId = null;
    public $name = '';
    public $priceMonthly = 0;
    public $priceYearly = 0;
    public $commissionRate = 10.0;
    public $maxServices = 5;
    public $maxImagesPerService = 3;
    public $maxStaff = 1;
    public $catalogPriority = 1;
    public $trialDays = 0;
    public $hasCsvExport = false;
    public $isActive = true;
    public $successMessage = null;

    public function editPlan(int $id)
    {
        $plan = SubscriptionPlan::findOrFail($id);
        $this->editingPlanId = $plan->id;
        $this->name = $plan->name;
        $this->priceMonthly = $plan->price_monthly;
        $this->priceYearly = $plan->price_yearly;
        $this->commissionRate = $plan->commission_rate;
        $this->maxServices = $plan->max_services;
        $this->maxImagesPerService = $plan->max_images_per_service;
        $this->maxStaff = $plan->max_staff;
        $this->catalogPriority = $plan->catalog_priority;
        $this->trialDays = $plan->trial_days;
        $this->hasCsvExport = (bool) $plan->has_csv_export;
        $this->isActive = (bool) $plan->is_active;
    }

    public function savePlan()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'priceMonthly' => 'required|integer|min:0',
            'priceYearly' => 'required|integer|min:0',
            'commissionRate' => 'required|numeric|min:0|max:50',
            'maxImagesPerService' => 'required|integer|min:1',
            'maxStaff' => 'required|integer|min:1',
        ]);

        $plan = SubscriptionPlan::findOrFail($this->editingPlanId);
        $maxServicesClean = ($this->maxServices === '' || is_null($this->maxServices)) ? null : (int) $this->maxServices;

        $plan->update([
            'name' => $this->name,
            'price' => (int) $this->priceMonthly,
            'price_monthly' => (int) $this->priceMonthly,
            'price_yearly' => (int) $this->priceYearly,
            'commission_rate' => (float) $this->commissionRate,
            'max_services' => $maxServicesClean,
            'service_limit' => $maxServicesClean ?? 9999,
            'max_images_per_service' => (int) $this->maxImagesPerService,
            'max_staff' => (int) $this->maxStaff,
            'catalog_priority' => (int) $this->catalogPriority,
            'trial_days' => (int) $this->trialDays,
            'has_csv_export' => (bool) $this->hasCsvExport,
            'is_active' => (bool) $this->isActive,
        ]);

        $this->editingPlanId = null;
        $this->successMessage = "Konfigurasi paket {$plan->name} berhasil diperbarui (FR-32).";
    }

    public function render()
    {
        return view('livewire.admin.plan-manager', [
            'plans' => SubscriptionPlan::orderBy('catalog_priority')->get(),
        ])->layout('components.layouts.admin', [
            'title' => 'Kelola Paket Langganan SaaS - Admin Temu Janji'
        ]);
    }
}
