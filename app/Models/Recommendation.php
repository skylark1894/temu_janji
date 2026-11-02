<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recommendation extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'score' => 'float',
    ];

    public function request(): BelongsTo
    {
        return $this->belongsTo(RecommendationRequest::class, 'recommendation_request_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(RecommendationItem::class);
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }
}

