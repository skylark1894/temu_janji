<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Vendor extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'gallery' => 'array',
        'themes' => 'array',
        'features' => 'array',
        'is_featured' => 'boolean',
        'has_used_trial' => 'boolean',
        'rating' => 'float',
        'commission_rate' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categoryRef(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function packages(): HasMany
    {
        return $this->hasMany(ServicePackage::class);
    }

    public function activePackages(): HasMany
    {
        return $this->hasMany(ServicePackage::class)->where('status', 'active');
    }

    public function availabilities(): HasMany
    {
        return $this->hasMany(VendorAvailability::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(Payout::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(VendorSubscription::class);
    }

    public function activeSubscription(): HasOne
    {
        return $this->hasOne(VendorSubscription::class)
            ->ofMany(['id' => 'max'], function (Builder $query) {
                $query->whereIn('status', ['active', 'trialing', 'grace_period']);
            });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function effectivePlan(): ?SubscriptionPlan
    {
        return $this->activeSubscription?->plan
            ?? SubscriptionPlan::where('slug', 'free')->first();
    }

    public function effectiveCommissionRate(): float
    {
        return (float) ($this->effectivePlan()?->commission_rate ?? $this->commission_rate ?? 10.0);
    }

    public function recalculateRating(): void
    {
        $count = $this->reviews()->count();
        $avg = $count > 0 ? round((float) $this->reviews()->avg('rating'), 1) : 5.0;

        $this->update([
            'rating' => $avg,
            'reviews_count' => $count,
        ]);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->starting_price, 0, ',', '.');
    }

    public function isAvailableOn(string $date): bool
    {
        $slot = $this->availabilities()->where('date', $date)->first();
        if (!$slot) {
            return true;
        }
        return $slot->status === 'available';
    }
}
