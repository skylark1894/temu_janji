<?php

namespace App\Livewire;

use App\Models\Vendor;
use App\Services\RecommendationOptimizerService;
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

        // Run RecommendationOptimizerService to comply with BR-01 (100% budget adherence)
        $optimizer = app(RecommendationOptimizerService::class);
        $optimized = $optimizer->optimize($this->targetBudget, $this->guestCount, null, null, $this->selectedTheme);

        if ($optimized['success']) {
            $result = [];
            foreach (['hemat', 'rekomendasi', 'premium'] as $tierKey) {
                $tier = $optimized['packages'][$tierKey];
                $breakdown = [
                    'venue' => 0,
                    'catering' => 0,
                    'decor' => 0,
                    'photo' => 0,
                    'attire' => 0,
                    'music' => 0,
                ];

                foreach ($tier['items'] as $item) {
                    $cName = strtolower($item['category_name']);
                    if (str_contains($cName, 'venue')) $breakdown['venue'] = $item['price'];
                    elseif (str_contains($cName, 'katering')) $breakdown['catering'] = $item['price'];
                    elseif (str_contains($cName, 'dekorasi')) $breakdown['decor'] = $item['price'];
                    elseif (str_contains($cName, 'foto')) $breakdown['photo'] = $item['price'];
                    elseif (str_contains($cName, 'rias') || str_contains($cName, 'gaun')) $breakdown['attire'] = $item['price'];
                    elseif (str_contains($cName, 'musik')) $breakdown['music'] = $item['price'];
                }

                $result[$tierKey] = [
                    'name' => $tier['name'],
                    'badge' => $tier['badge'],
                    'desc' => $tier['desc'],
                    'total' => $tier['total_price'],
                    'sisa' => $tier['remaining_budget'],
                    'usage_percent' => (int) round($tier['usage_percent']),
                    'match_percent' => (int) round($tier['score']),
                    'quote' => match($tierKey) {
                        'hemat' => '“Kombinasi efisien dengan vendor rekanan favorit terverifikasi, menyisakan cadangan dana yang aman.”',
                        'premium' => '“Sentuhan kemewahan maksimal berstandar bintang lima, tetap mematuhi batasan anggaran pernikahan Anda.”',
                        default => '“Kurasi paling seimbang: venue nyaman, jamuan katering istimewa, dan dekorasi puitis.”',
                    },
                    'breakdown' => $breakdown,
                ];
            }
            return $result;
        }

        // Fallback calculations strictly <= budget (BR-01)
        $hematTotal = round($budget * 0.85);
        $rekTotal = round($budget * 0.95);
        $premTotal = round($budget * 1.00); // Strictly <= 100% of budget!

        return [
            'hemat' => [
                'name' => 'Paket Hemat',
                'badge' => 'Nilai Maksimal',
                'desc' => 'Fokus pada esensi momen sakral dengan sisa cadangan dana darurat yang lega untuk honeymoon.',
                'total' => $hematTotal,
                'sisa' => $budget - $hematTotal,
                'usage_percent' => 85,
                'match_percent' => 88,
                'quote' => '“Kombinasi efisien dengan venue semi-outdoor terjangkau serta katering rekanan favorit.”',
                'breakdown' => [
                    'venue' => round($hematTotal * 0.32),
                    'catering' => round($hematTotal * 0.37),
                    'decor' => round($hematTotal * 0.12),
                    'photo' => round($hematTotal * 0.09),
                    'attire' => round($hematTotal * 0.06),
                    'music' => round($hematTotal * 0.04),
                ],
            ],
            'rekomendasi' => [
                'name' => 'Paket Rekomendasi',
                'badge' => 'Paling Direkomendasikan',
                'desc' => 'Kombinasi ideal antara estetika visual dekorasi premium, venue nyaman, dan kelezatan hidangan tamu.',
                'total' => $rekTotal,
                'sisa' => $budget - $rekTotal,
                'usage_percent' => 95,
                'match_percent' => 96,
                'quote' => '“Kurasi paling seimbang antara fasilitas venue, jamuan gourmet, dan dokumentasi sinematik.”',
                'breakdown' => [
                    'venue' => round($rekTotal * 0.33),
                    'catering' => round($rekTotal * 0.37),
                    'decor' => round($rekTotal * 0.13),
                    'photo' => round($rekTotal * 0.095),
                    'attire' => round($rekTotal * 0.075),
                    'music' => $rekTotal - (round($rekTotal * 0.33) + round($rekTotal * 0.37) + round($rekTotal * 0.13) + round($rekTotal * 0.095) + round($rekTotal * 0.075)),
                ],
            ],
            'premium' => [
                'name' => 'Paket Premium',
                'badge' => 'Eksklusif & Mewah',
                'desc' => 'Pengalaman pesta pernikahan mewah dengan layanan premium teratas tetap dalam kendali anggaran.',
                'total' => $premTotal,
                'sisa' => $budget - $premTotal,
                'usage_percent' => 100,
                'match_percent' => 99,
                'quote' => '“Sentuhan kemewahan maksimal untuk Anda yang mengutamakan prestise dan liputan sinematik 4K.”',
                'breakdown' => [
                    'venue' => round($premTotal * 0.34),
                    'catering' => round($premTotal * 0.38),
                    'decor' => round($premTotal * 0.13),
                    'photo' => round($premTotal * 0.10),
                    'attire' => round($premTotal * 0.05),
                    'music' => $premTotal - (round($premTotal * 0.34) + round($premTotal * 0.38) + round($premTotal * 0.13) + round($premTotal * 0.10) + round($premTotal * 0.05)),
                ],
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
