<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'event_date' => 'date',
        'custom_bundle' => 'array',
        'expires_at' => 'datetime',
        'final_payment_due_at' => 'date',
        'cancelled_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(ServicePackage::class, 'service_package_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isExpired(): bool
    {
        if ($this->status === 'expired') {
            return true;
        }
        return $this->status === 'pending' && $this->expires_at && $this->expires_at->isPast();
    }

    public function canPayDp(): bool
    {
        return $this->status === 'pending' && !$this->isExpired();
    }

    public function canPayFinal(): bool
    {
        return in_array($this->status, ['dp_paid', 'confirmed']);
    }

    public function canCancel(): bool
    {
        return in_array($this->status, ['pending', 'dp_paid', 'confirmed']);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Pembayaran DP',
            'dp_paid', 'down_payment_paid' => 'DP Terbayar (Tanggal Terkunci)',
            'confirmed' => 'Dikonfirmasi Vendor',
            'fully_paid' => 'Lunas',
            'completed' => 'Acara Selesai',
            'cancelled' => 'Dibatalkan',
            'expired' => 'Kedaluwarsa',
            default => ucfirst($this->status),
        };
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public function getFormattedDpAttribute(): string
    {
        return 'Rp ' . number_format($this->dp_amount, 0, ',', '.');
    }

    public function getFormattedRemainingAttribute(): string
    {
        return 'Rp ' . number_format($this->remaining_amount ?: ($this->total_amount - $this->dp_amount), 0, ',', '.');
    }

    public function getCoupleNameAttribute(): string
    {
        return trim($this->groom_name . ' & ' . $this->bride_name) ?: 'Pasangan Pengantin';
    }

    public function getWeddingDateAttribute()
    {
        return $this->event_date;
    }

    public function getVenueNameAttribute(): string
    {
        return $this->event_location ?? 'Ballroom';
    }

    public function getTotalPriceAttribute()
    {
        return $this->total_amount;
    }

    public function getDownPaymentAttribute()
    {
        return $this->dp_amount;
    }
}
