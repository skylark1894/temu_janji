<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
        'commission_rate' => 'float',
        'price_monthly' => 'integer',
        'price_yearly' => 'integer',
        'max_services' => 'integer',
        'max_images_per_service' => 'integer',
        'max_staff' => 'integer',
        'catalog_priority' => 'integer',
        'trial_days' => 'integer',
        'has_csv_export' => 'boolean',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(VendorSubscription::class);
    }

    public function isUnlimitedServices(): bool
    {
        return is_null($this->max_services) || $this->max_services === 0;
    }
}
