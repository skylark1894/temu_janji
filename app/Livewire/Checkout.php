<?php

namespace App\Livewire;

use App\Models\Payment;
use App\Models\ServicePackage;
use App\Models\Vendor;
use App\Services\MidtransService;
use App\Services\OrderService;
use Illuminate\Support\Facades\Auth;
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
    public $eventDate;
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
    public $serviceFee = 0; // Business Model Sec 2: 0 fee for customer
    public array $bundleItems = [];

    // Payment & Modal State
    public $paymentMethod = 'midtrans';
    public $agreed = true;
    public $isSuccessModalOpen = false;
    public $confirmedOrder = null;
    public $activePaymentId = null;
    public $snapToken = null;
    public $snapRedirectUrl = null;
    public $paymentSimulationStatus = 'pending'; // pending, success, failed
    public $checkoutError = null;

    protected $rules = [
        'groomName' => 'required|min:3',
        'brideName' => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'required|min:9',
        'eventDate' => 'required|date|after:today',
        'agreed' => 'accepted',
    ];

    protected $messages = [
        'eventDate.after' => 'Tanggal acara harus di masa depan (minimal besok).',
        'agreed.accepted' => 'Anda harus menyetujui syarat & ketentuan layanan.',
    ];

    public function mount()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $this->groomName = $user->name;
            $this->email = $user->email;
            $this->phone = $user->phone ?: $this->phone;
        }

        $this->eventDate = request('event_date', now()->addMonths(2)->format('Y-m-d'));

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

            if ($vendor) {
                $this->location = $vendor->city;
            }
        } elseif (request()->boolean('from_ai') && session()->has('ai_planner_bundle')) {
            $bundle = session('ai_planner_bundle');
            $this->bundleItems = array_values((array) ($bundle['items'] ?? []));
            $this->packageType = $bundle['tier_key'] ?? 'rekomendasi';
            $this->packageName = $bundle['package_name'] ?? 'Paket Rekomendasi AI';
            $this->packagePrice = !empty($this->bundleItems)
                ? (int) collect($this->bundleItems)->sum('price')
                : (int) ($bundle['total_price'] ?? 78800000);
            $this->guestCount = (int) ($bundle['guest_count'] ?? $this->guestCount);
            if (!empty($bundle['event_date'])) {
                $this->eventDate = $bundle['event_date'];
            }
            if (!empty($bundle['city_name']) && !str_contains($bundle['city_name'], 'Semua')) {
                $this->location = $bundle['city_name'];
            }
            if (!empty($bundle['notes'])) {
                $this->notes = $bundle['notes'];
            }
        } elseif (request()->has('package_type')) {
            $this->packageType = request('package_type');
            $this->packagePrice = (int) request('budget', 78800000);
            $this->packageName = match ($this->packageType) {
                'hemat' => 'Paket Hemat (Nilai Maksimal)',
                'premium' => 'Paket Premium (Eksklusif)',
                default => 'Paket Rekomendasi (Best Value)'
            };
        }

        if (request()->has('event_date') && empty($this->bundleItems)) {
            $this->eventDate = (string) request('event_date');
        }

        if (request()->has('guests')) {
            $this->guestCount = (int) request('guests');
        }
        if (request()->has('city')) {
            $this->location = match (request('city')) {
                'bdg' => 'Bandung & Lembang',
                'bali' => 'Bali Sanctuary',
                'jog' => 'Yogyakarta Heritage',
                default => 'Jakarta Selatan'
            };
        }
        if (request()->filled('notes')) {
            $this->notes = request('notes');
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
        return max(0, $this->packagePrice - $this->discount);
    }

    public function getDpAmountProperty()
    {
        return (int) round($this->totalAmount * 0.30);
    }

    public function getSisaAmountProperty()
    {
        return $this->totalAmount - $this->dpAmount;
    }

    public function submitOrder(OrderService $orderService, MidtransService $midtrans)
    {
        $this->checkoutError = null;

        if (!Auth::check()) {
            session()->put('url.intended', request()->fullUrl());
            return redirect()->route('login')
                ->with('error', 'Silakan masuk ke akun Anda terlebih dahulu untuk melanjutkan pemesanan.');
        }

        $this->validate();

        $items = [];
        if ($this->vendorId) {
            $vendor = Vendor::find($this->vendorId);
            if (!$vendor || $vendor->status !== 'active') {
                $this->checkoutError = 'Vendor yang dipilih sedang tidak aktif atau belum terverifikasi.';
                return;
            }
            if (!$vendor->isAvailableOn($this->eventDate)) {
                $this->checkoutError = "Slot tanggal {$this->eventDate} untuk {$vendor->name} sudah terpesan atau diblokir.";
                return;
            }

            $pkg = $this->packageId
                ? ServicePackage::where('vendor_id', $vendor->id)->where('status', 'active')->find($this->packageId)
                : $vendor->activePackages()->first();

            if (!$pkg) {
                $this->checkoutError = 'Paket layanan yang dipilih tidak tersedia atau sudah dinonaktifkan.';
                return;
            }

            $this->packageId = $pkg->id;
            $items[] = [
                'vendor_id' => $vendor->id,
                'service_package_id' => $pkg->id,
                'category_id' => $pkg->category_id ?? $vendor->category_id,
                'price' => $pkg->price,
            ];
        } elseif (!empty($this->bundleItems)) {
            foreach ($this->bundleItems as $bItem) {
                $v = Vendor::find($bItem['vendor_id'] ?? null);
                $pkg = ServicePackage::where('status', 'active')->find($bItem['service_package_id'] ?? null);

                if (!$v || $v->status !== 'active') {
                    $this->checkoutError = "Vendor \"{$bItem['vendor_name']}\" saat ini tidak aktif di katalog.";
                    return;
                }
                if (!$v->isAvailableOn($this->eventDate)) {
                    $this->checkoutError = "Slot tanggal {$this->eventDate} untuk {$v->name} sudah terpesan atau diblokir.";
                    return;
                }
                if (!$pkg) {
                    $this->checkoutError = "Paket \"{$bItem['package_name']}\" milik {$v->name} sudah dinonaktifkan.";
                    return;
                }

                $items[] = [
                    'vendor_id' => $v->id,
                    'service_package_id' => $pkg->id,
                    'category_id' => $pkg->category_id ?? $v->category_id,
                    'price' => $pkg->price,
                ];
            }
            $this->packagePrice = (int) collect($items)->sum('price');
        } else {
            // Build multi-vendor items from active curated vendors
            $selectedVendors = Vendor::active()->with('activePackages')->take(5)->get();
            foreach ($selectedVendors as $v) {
                $pkg = $v->activePackages->first();
                if ($pkg) {
                    $items[] = [
                        'vendor_id' => $v->id,
                        'service_package_id' => $pkg->id,
                        'category_id' => $pkg->category_id ?? $v->category_id,
                        'price' => $pkg->price,
                    ];
                }
            }
        }

        $order = $orderService->createOrder([
            'user_id' => Auth::id(),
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
            'payment_method' => $this->paymentMethod,
            'notes' => $this->notes,
        ], $items);

        session()->forget('ai_planner_bundle');

        $snapResult = $midtrans->createSnapToken($order, 'dp');
        $this->snapToken = $snapResult['token'] ?? null;
        $this->snapRedirectUrl = $snapResult['redirect_url'] ?? null;
        $this->activePaymentId = $snapResult['payment_id'] ?? null;
        $this->paymentSimulationStatus = 'pending';
        $this->confirmedOrder = $order;
        $this->isSuccessModalOpen = true;
    }

    public function simulatePaymentSuccess(MidtransService $midtrans)
    {
        if (!$this->activePaymentId) {
            return;
        }
        $payment = Payment::find($this->activePaymentId);
        if ($payment) {
            $midtrans->simulateSandboxWebhook($payment, 'settlement');
            $this->confirmedOrder = $payment->order()->first();
            $this->paymentSimulationStatus = 'success';
        }
    }

    public function simulatePaymentFailed(MidtransService $midtrans)
    {
        if (!$this->activePaymentId) {
            return;
        }
        $payment = Payment::find($this->activePaymentId);
        if ($payment) {
            $midtrans->simulateSandboxWebhook($payment, 'expire');
            $this->confirmedOrder = $payment->order()->first();
            $this->paymentSimulationStatus = 'failed';
        }
    }

    public function retryDpPayment(MidtransService $midtrans)
    {
        if (!$this->confirmedOrder) {
            return;
        }
        $snapResult = $midtrans->createSnapToken($this->confirmedOrder, 'dp');
        $this->snapToken = $snapResult['token'] ?? null;
        $this->snapRedirectUrl = $snapResult['redirect_url'] ?? null;
        $this->activePaymentId = $snapResult['payment_id'] ?? null;
        $this->paymentSimulationStatus = 'pending';
    }

    public function closeModal()
    {
        $this->isSuccessModalOpen = false;
    }

    public function render()
    {
        if ($this->vendorId) {
            $vendor = Vendor::find($this->vendorId);
            $pkg = $this->packageId ? ServicePackage::find($this->packageId) : null;
            $breakdownVendors = [[
                'icon' => 'verified',
                'name' => $vendor?->name ?? 'Vendor Terpilih',
                'category' => ($pkg?->name ?? $vendor?->category) . " ({$this->guestCount} Tamu)",
                'rating' => number_format($vendor?->rating ?? 5.0, 1),
                'price' => $this->packagePrice,
            ]];
        } elseif (!empty($this->bundleItems)) {
            $breakdownVendors = collect($this->bundleItems)->map(function ($item) {
                $catSlug = strtolower((string) ($item['category_slug'] ?? ''));
                $icon = match ($catSlug) {
                    'venue' => 'apartment',
                    'katering' => 'restaurant',
                    'dekorasi' => 'local_florist',
                    'fotografi' => 'photo_camera',
                    'gaun-rias' => 'brush',
                    'musik-mc' => 'music_note',
                    default => 'verified',
                };
                return [
                    'icon' => $icon,
                    'name' => $item['vendor_name'] ?? 'Vendor Terkurasi',
                    'category' => ($item['category_name'] ?? 'Layanan') . ' — ' . ($item['package_name'] ?? ''),
                    'rating' => number_format((float) ($item['rating'] ?? 4.9), 1),
                    'price' => (int) ($item['price'] ?? 0),
                ];
            })->all();
        } else {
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
        }

        return view('livewire.checkout', [
            'breakdownVendors' => $breakdownVendors,
            'snapToken' => $this->snapToken,
            'snapRedirectUrl' => $this->snapRedirectUrl,
        ])->layout('components.layouts.app', [
            'title' => 'Konfirmasi Pesanan & Checkout - Temu Janji'
        ]);
    }
}
