<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ServicePackage;
use App\Models\Vendor;
use App\Services\MidtransService;
use Livewire\Component;

class Checkout extends Component
{
    // Client Info
    public $groomName = 'Raditya Wicaksono';
    public $brideName = 'Anindya Larasati';
    public $email = 'raditya.w@example.com';
    public $phone = '+62 812-3456-7890';
    public $notes = 'Preferensi palet dekorasi botanical minimalist dengan sentuhan champagne gold. Akad nikah intimate pagi pukul 08:30 WIB.';

    // Event Info
    public $eventDate = '2026-10-24';
    public $location = 'Jakarta Selatan';
    public $guestCount = 300;

    // Package & Vendor references
    public $vendorId = null;
    public $packageId = null;
    public $packageType = 'rekomendasi';
    public $packageName = 'Paket Rekomendasi (6 Vendor)';
    
    // Financials
    public $packagePrice = 78800000;
    public $discount = 0;
    public $promoCode = '';
    public $promoApplied = false;
    public $promoMessage = '';
    public $serviceFee = 0; // Free for Temu Janji escrow
    
    // Payment
    public $paymentMethod = 'midtrans'; // midtrans, va, qris
    public $agreed = true;

    // Modal State
    public $isSuccessModalOpen = false;
    public $confirmedOrder = null;
    public $snapToken = null;
    public $snapRedirectUrl = null;

    protected $rules = [
        'groomName' => 'required|min:3',
        'brideName' => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'required|min:9',
        'eventDate' => 'required',
        'agreed' => 'accepted',
    ];

    public function mount()
    {
        if (request()->has('vendor_id')) {
            $this->vendorId = (int) request('vendor_id');
            $vendor = Vendor::find($this->vendorId);
            
            if (request()->has('package_id')) {
                $this->packageId = (int) request('package_id');
                $pkg = ServicePackage::find($this->packageId);
                if ($pkg) {
                    $this->packagePrice = $pkg->price;
                    $this->packageName = $vendor ? "{$vendor->name} - {$pkg->name}" : $pkg->name;
                }
            } elseif ($vendor) {
                $this->packagePrice = $vendor->starting_price;
                $this->packageName = $vendor->name . ' - Paket Standar';
            }
        } elseif (request()->has('package_type')) {
            $this->packageType = request('package_type');
            $this->packagePrice = (int) request('budget', 78800000);
            $this->packageName = match($this->packageType) {
                'hemat' => 'Paket Hemat (Nilai Maksimal)',
                'premium' => 'Paket Premium (Eksklusif)',
                default => 'Paket Rekomendasi (Best Value)'
            };
        }

        if (request()->has('guests')) {
            $this->guestCount = (int) request('guests');
        }
        if (request()->has('city')) {
            $this->location = match(request('city')) {
                'bdg' => 'Bandung & Lembang',
                'bali' => 'Bali Sanctuary',
                'jog' => 'Yogyakarta Heritage',
                default => 'Jakarta Selatan'
            };
        }
        if (request()->has('event_date')) {
            $this->eventDate = request('event_date');
        }
    }

    public function applyPromo()
    {
        $code = strtoupper(trim($this->promoCode));
        if ($code === 'TEMUJANJI' || $code === 'NIKAH2026') {
            $this->discount = 2500000;
            $this->promoApplied = true;
            $this->promoMessage = 'Voucher Diskon Rp 2.500.000 berhasil digunakan!';
        } else {
            $this->promoApplied = false;
            $this->promoMessage = 'Kode promo tidak valid atau telah kadaluarsa.';
        }
    }

    public function getTotalAmountProperty()
    {
        return max(0, $this->packagePrice - $this->discount + $this->serviceFee);
    }

    public function getDpAmountProperty()
    {
        return round($this->totalAmount * 0.30);
    }

    public function getSisaAmountProperty()
    {
        return $this->totalAmount - $this->dpAmount;
    }

    public function submitOrder(MidtransService $midtrans)
    {
        $this->validate();

        $orderNumber = 'TJ-' . date('Ymd') . '-' . rand(1000, 9999);

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => auth()->id(),
            'groom_name' => $this->groomName,
            'bride_name' => $this->brideName,
            'email' => $this->email,
            'phone' => $this->phone,
            'event_date' => $this->eventDate,
            'event_location' => $this->location,
            'guest_count' => $this->guestCount,
            'vendor_id' => $this->vendorId,
            'service_package_id' => $this->packageId,
            'custom_bundle' => [
                'package_name' => $this->packageName,
                'package_type' => $this->packageType,
            ],
            'package_price' => $this->packagePrice,
            'discount' => $this->discount,
            'service_fee' => $this->serviceFee,
            'total_amount' => $this->totalAmount,
            'dp_amount' => $this->dpAmount,
            'remaining_amount' => $this->sisaAmount,
            'payment_method' => $this->paymentMethod,
            'status' => 'pending',
            'notes' => $this->notes,
        ]);

        // If this order is linked to a single vendor package
        if ($this->vendorId && $this->packageId) {
            $pkg = ServicePackage::find($this->packageId);
            OrderItem::create([
                'order_id' => $order->id,
                'vendor_id' => $this->vendorId,
                'service_package_id' => $this->packageId,
                'category_id' => $pkg?->category_id,
                'price' => $pkg?->price ?? $this->packagePrice,
                'status' => 'pending',
            ]);
        }

        // Generate Midtrans Snap Token
        $snapResult = $midtrans->createSnapToken($order, 'dp');
        $this->snapToken = $snapResult['token'] ?? null;
        $this->snapRedirectUrl = $snapResult['redirect_url'] ?? null;

        $this->confirmedOrder = $order;
        $this->isSuccessModalOpen = true;
    }

    public function closeModal()
    {
        $this->isSuccessModalOpen = false;
    }

    public function render()
    {
        $breakdownVendors = [
            [
                'icon' => 'apartment',
                'name' => 'The Glass House Pavilion',
                'category' => 'Venue & Hall (6 Jam)',
                'rating' => '4.9',
                'price' => round($this->packagePrice * 0.33),
            ],
            [
                'icon' => 'restaurant',
                'name' => 'Harmoni Gourmet Banquet',
                'category' => "Katering Prasmanan ({$this->guestCount} Pax)",
                'rating' => '5.0',
                'price' => round($this->packagePrice * 0.37),
            ],
            [
                'icon' => 'local_florist',
                'name' => 'Bloom & Birch Studio',
                'category' => 'Botanical Rustic & Pelaminan',
                'rating' => '4.9',
                'price' => round($this->packagePrice * 0.13),
            ],
            [
                'icon' => 'photo_camera',
                'name' => 'Kencana Cinematography',
                'category' => '2 Foto, 1 Sinema + Drone',
                'rating' => '4.9',
                'price' => round($this->packagePrice * 0.095),
            ],
            [
                'icon' => 'brush',
                'name' => 'Griya MUA & Bridal Atelier',
                'category' => 'Akad + Resepsi & 2 Ibu',
                'rating' => '4.9',
                'price' => round($this->packagePrice * 0.075),
            ],
        ];

        return view('livewire.checkout', [
            'breakdownVendors' => $breakdownVendors,
            'snapToken' => $this->snapToken,
            'snapRedirectUrl' => $this->snapRedirectUrl,
        ])->layout('components.layouts.app', [
            'title' => 'Konfirmasi Pesanan & Checkout - Temu Janji'
        ]);
    }
}
