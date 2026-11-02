<?php

namespace App\Livewire;

use App\Models\Vendor;
use Livewire\Component;

class AiPlanner extends Component
{
    public $targetBudget = 80000000;
    public $guestCount = 300;
    public $city = 'jkt';
    public $eventDate = '2026-10-24';
    public $conceptNotes = 'Tema rustic outdoor dengan sentuhan botanical hangat. Katering nusantara fusion untuk 300 porsi, live acoustic intimate, dan pencahayaan fairy lights romantis.';
    
    public $selectedTheme = 'Rustic';
    public $selectedVenueType = 'Outdoor Garden';
    public $selectedPackage = 'rekomendasi';

    public $aiQuestion = '';
    public $aiAnswers = [];

    protected $queryString = [
        'targetBudget' => ['as' => 'budget'],
        'guestCount' => ['as' => 'guests'],
        'city' => ['as' => 'city'],
    ];

    public function mount()
    {
        if (request()->has('budget') && is_numeric(request('budget'))) {
            $this->targetBudget = (int) request('budget');
        }
        if (request()->has('guests') && is_numeric(request('guests'))) {
            $this->guestCount = (int) request('guests');
        }
    }

    public function setBudget($amount)
    {
        $this->targetBudget = (int) $amount;
    }

    public function toggleTheme($theme)
    {
        $this->selectedTheme = $theme;
    }

    public function toggleVenueType($type)
    {
        $this->selectedVenueType = $type;
    }

    public function selectPackageAndCheckout($packageType, $totalPrice)
    {
        return redirect()->route('checkout', [
            'package_type' => $packageType,
            'budget' => $totalPrice,
            'guests' => $this->guestCount,
            'city' => $this->city,
            'theme' => $this->selectedTheme,
        ]);
    }

    public function askAiPlanner()
    {
        if (empty(trim($this->aiQuestion))) return;

        $q = strtolower(trim($this->aiQuestion));
        $reply = '';

        if (str_contains($q, 'katering') || str_contains($q, 'makan') || str_contains($q, 'menu')) {
            $reply = "Untuk {$this->guestCount} tamu dengan budget Rp " . number_format($this->targetBudget, 0, ',', '.') . ", kami merekomendasikan porsi prasmanan 100% ditambah 3-4 macam gubukan (stall) @ 50-60% dari jumlah undangan. Mitra kami Harmoni Gourmet Banquet menyediakan paket buffet lengkap + free tasting 6 orang keluarga!";
        } elseif (str_contains($q, 'venue') || str_contains($q, 'gedung') || str_contains($q, 'tempat')) {
            $reply = "Kebutuhan venue untuk konsep {$this->selectedTheme} paling ideal berada di rasio 30-35% total budget (sekitar Rp " . number_format($this->targetBudget * 0.33, 0, ',', '.') . "). The Glass House Pavilion atau Kemang Garden Terrace menawarkan sirkulasi udara optimal dan fasilitas ruang rias VIP.";
        } elseif (str_contains($q, 'hemat') || str_contains($q, 'tips') || str_contains($q, 'kurang')) {
            $reply = "Tips penghematan cerdas dari AI Planner: 1) Gabungkan vendor dekorasi dengan florist lokal, 2) Manfaatkan digital invitation interaktif untuk menghemat cetak fisik, 3) Pilih paket bundling Harmoni Gourmet yang sudah mengcover meja VIP dan gratis food tasting!";
        } else {
            $reply = "Analisis AI: Rencana pernikahan {$this->selectedTheme} di {$this->getCityName()} untuk {$this->guestCount} tamu dengan estimasi Rp " . number_format($this->targetBudget, 0, ',', '.') . " memiliki indeks kelayakan 96%. Seluruh slot vendor rekanan terverifikasi Temu Janji berstatus 'Tersedia' untuk tanggal tersebut.";
        }

        $this->aiAnswers[] = [
            'question' => $this->aiQuestion,
            'answer' => $reply,
            'time' => date('H:i')
        ];

        $this->aiQuestion = '';
    }

    public function getCityName(): string
    {
        return match($this->city) {
            'bdg' => 'Bandung & Lembang',
            'bali' => 'Bali Sanctuary',
            'jog' => 'Yogyakarta Heritage',
            default => 'Jakarta Selatan & Sekitar'
        };
    }

    public function calculatePackages(): array
    {
        $budget = (float) $this->targetBudget;

        // 1. Paket Hemat (~85% of budget)
        $hematTotal = round($budget * 0.85);
        $hematSisa = $budget - $hematTotal;
        $hematBreakdown = [
            'venue' => round($hematTotal * 0.32),
            'catering' => round($hematTotal * 0.37),
            'decor' => round($hematTotal * 0.12),
            'photo' => round($hematTotal * 0.09),
            'attire' => round($hematTotal * 0.06),
            'music' => round($hematTotal * 0.04),
        ];

        // 2. Paket Rekomendasi (~98.5% of budget)
        $rekTotal = round($budget * 0.985);
        $rekSisa = $budget - $rekTotal;
        $rekBreakdown = [
            'venue' => round($rekTotal * 0.33),
            'catering' => round($rekTotal * 0.37),
            'decor' => round($rekTotal * 0.13),
            'photo' => round($rekTotal * 0.095),
            'attire' => round($rekTotal * 0.075),
            'music' => $rekTotal - (round($rekTotal * 0.33) + round($rekTotal * 0.37) + round($rekTotal * 0.13) + round($rekTotal * 0.095) + round($rekTotal * 0.075)),
        ];

        // 3. Paket Premium (~106% of budget)
        $premTotal = round($budget * 1.06);
        $premOver = $premTotal - $budget;
        $premBreakdown = [
            'venue' => round($premTotal * 0.35),
            'catering' => round($premTotal * 0.38),
            'decor' => round($premTotal * 0.14),
            'photo' => round($premTotal * 0.11),
            'attire' => round($premTotal * 0.08),
            'music' => $premTotal - (round($premTotal * 0.35) + round($premTotal * 0.38) + round($premTotal * 0.14) + round($premTotal * 0.11) + round($premTotal * 0.08)),
        ];

        return [
            'hemat' => [
                'name' => 'Paket Hemat',
                'badge' => 'Nilai Maksimal',
                'desc' => 'Fokus pada esensi momen sakral dengan sisa cadangan dana darurat yang lega untuk honeymoon.',
                'total' => $hematTotal,
                'sisa' => $hematSisa,
                'usage_percent' => 85,
                'match_percent' => 88,
                'quote' => '“Kombinasi efisien dengan venue semi-outdoor terjangkau serta katering rekanan favorit, menyisakan dana darurat yang lega.”',
                'breakdown' => $hematBreakdown,
            ],
            'rekomendasi' => [
                'name' => 'Paket Rekomendasi',
                'badge' => 'Paling Direkomendasikan',
                'desc' => 'Kombinasi ideal antara estetika visual dekorasi premium, venue nyaman ber-AC, dan kelezatan hidangan tamu dengan rata-rata rating vendor 4.9.',
                'total' => $rekTotal,
                'sisa' => $rekSisa,
                'usage_percent' => 98,
                'match_percent' => 96,
                'quote' => '“Kurasi paling seimbang: Harmoni Gourmet Banquet + The Glass House Pavilion dengan estetika pelaminan bunga segar.”',
                'breakdown' => $rekBreakdown,
            ],
            'premium' => [
                'name' => 'Paket Premium',
                'badge' => 'Eksklusif & Mewah',
                'desc' => 'Pengalaman pesta pernikahan mewah dengan penambahan live carving station, liputan drone 4K, dan ensambel chamber.',
                'total' => $premTotal,
                'over' => $premOver,
                'usage_percent' => 106,
                'match_percent' => 99,
                'quote' => '“Sentuhan kemewahan maksimal untuk Anda yang mengutamakan prestise, kenyamanan VIP tamu, dan dokumentasi sinematik.”',
                'breakdown' => $premBreakdown,
            ],
        ];
    }

    public function render()
    {
        $packages = $this->calculatePackages();
        $sampleVendors = Vendor::all();

        return view('livewire.ai-planner', [
            'packages' => $packages,
            'sampleVendors' => $sampleVendors,
        ])->layout('components.layouts.app', [
            'title' => 'AI Wedding Planner - Kurasi Paket Pernikahan Sesuai Anggaran'
        ]);
    }
}
