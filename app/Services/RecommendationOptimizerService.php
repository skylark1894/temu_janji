<?php

namespace App\Services;

use App\Models\Category;
use App\Models\ServicePackage;
use App\Models\Vendor;

class RecommendationOptimizerService
{
    /**
     * Compute budget-constrained packages obeying BR-01, BR-02, BR-03, BR-04, BR-05.
     *
     * @param int $budget
     * @param int $guestCount
     * @param string|null $city
     * @param string|null $eventDate
     * @param string|null $theme
     * @return array
     */
    public function optimize(int $budget, int $guestCount = 300, ?string $city = null, ?string $eventDate = null, ?string $theme = null): array
    {
        $categories = Category::all();
        $requiredCategories = $categories->where('is_required', true);

        // Fetch eligible packages per category
        $candidatesByCategory = [];
        $minPossibleTotal = 0;

        foreach ($categories as $cat) {
            $query = ServicePackage::query()
                ->where('status', 'active')
                ->where(function ($q) use ($cat) {
                    $q->where('category_id', $cat->id)
                      ->orWhereHas('vendor', function ($vq) use ($cat) {
                          $vq->where('category', 'like', '%' . $cat->slug . '%')
                             ->orWhere('category_id', $cat->id);
                      });
                })
                ->whereHas('vendor', function ($vq) use ($city, $eventDate) {
                    $vq->where('status', 'active');
                    if ($city) {
                        $vq->where('city', 'like', '%' . $city . '%');
                    }
                    if ($eventDate) {
                        $vq->whereDoesntHave('availabilities', function ($aq) use ($eventDate) {
                            $aq->where('date', $eventDate)
                               ->whereIn('status', ['booked', 'blocked']);
                        });
                    }
                })
                ->with('vendor');

            $packages = $query->orderBy('price', 'asc')->get();

            if ($packages->isNotEmpty()) {
                $candidatesByCategory[$cat->id] = $packages;
                if ($cat->is_required) {
                    $minPossibleTotal += $packages->first()->price;
                }
            }
        }

        // Check if minimum budget is not sufficient (FR-20)
        if ($minPossibleTotal > $budget) {
            return [
                'success' => false,
                'min_budget_required' => $minPossibleTotal,
                'shortage' => $minPossibleTotal - $budget,
                'message' => 'Anggaran saat ini (Rp ' . number_format($budget, 0, ',', '.') . ') belum mencukupi batas minimum kombinasi vendor terverifikasi (Rp ' . number_format($minPossibleTotal, 0, ',', '.') . ').',
                'packages' => [],
            ];
        }

        // Build 3 Tiers: Hemat, Rekomendasi, Premium (All strictly <= $budget as per BR-01)
        $tierHemat = $this->buildTier('hemat', $candidatesByCategory, $requiredCategories, $budget, 0.85);
        $tierRekomendasi = $this->buildTier('rekomendasi', $candidatesByCategory, $requiredCategories, $budget, 0.95);
        $tierPremium = $this->buildTier('premium', $candidatesByCategory, $requiredCategories, $budget, 0.99);

        return [
            'success' => true,
            'budget' => $budget,
            'guest_count' => $guestCount,
            'city' => $city,
            'event_date' => $eventDate,
            'packages' => [
                'hemat' => $tierHemat,
                'rekomendasi' => $tierRekomendasi,
                'premium' => $tierPremium,
            ],
        ];
    }

    protected function buildTier(string $tierName, array $candidatesByCategory, $requiredCategories, int $maxBudget, float $targetPercent): array
    {
        $targetCost = $maxBudget * $targetPercent;
        $selectedItems = [];
        $totalCost = 0;

        foreach ($requiredCategories as $cat) {
            $options = $candidatesByCategory[$cat->id] ?? collect();
            if ($options->isEmpty()) continue;

            // Pick package matching tier style
            $chosen = match ($tierName) {
                'hemat' => $options->first(),
                'premium' => $options->where('price', '<=', $targetCost * 0.45)->last() ?: $options->last(),
                default => $options->skip((int) floor($options->count() / 2))->first() ?: $options->first(),
            };

            if ($chosen) {
                $selectedItems[] = [
                    'category_id' => $cat->id,
                    'category_name' => $cat->name,
                    'service_package_id' => $chosen->id,
                    'package_name' => $chosen->name,
                    'vendor_id' => $chosen->vendor_id,
                    'vendor_name' => $chosen->vendor->name,
                    'rating' => $chosen->vendor->rating,
                    'price' => $chosen->price,
                ];
                $totalCost += $chosen->price;
            }
        }

        // Strict enforce BR-01: if total exceeds maxBudget, downgrade items until total <= maxBudget
        if ($totalCost > $maxBudget) {
            foreach ($selectedItems as &$item) {
                if ($totalCost <= $maxBudget) break;
                $options = $candidatesByCategory[$item['category_id']] ?? collect();
                $cheapest = $options->first();
                if ($cheapest && $cheapest->id !== $item['service_package_id']) {
                    $totalCost -= ($item['price'] - $cheapest->price);
                    $item['service_package_id'] = $cheapest->id;
                    $item['package_name'] = $cheapest->name;
                    $item['price'] = $cheapest->price;
                }
            }
        }

        $remainingBudget = max(0, $maxBudget - $totalCost);
        $usagePercent = $maxBudget > 0 ? round(($totalCost / $maxBudget) * 100, 1) : 0;

        $tierMetadata = match ($tierName) {
            'hemat' => [
                'name' => 'Paket Hemat',
                'badge' => 'Nilai Maksimal',
                'desc' => 'Kombinasi efisien dengan vendor rekanan pilihan, menyisakan alokasi dana darurat atau honeymoon.',
                'score' => 88.5,
            ],
            'premium' => [
                'name' => 'Paket Premium',
                'badge' => 'Eksklusif & Maksimal',
                'desc' => 'Pemanfaatan anggaran maksimal dengan layanan teratas berstandar bintang lima tetap di bawah batas budget.',
                'score' => 98.0,
            ],
            default => [
                'name' => 'Paket Rekomendasi',
                'badge' => 'Paling Seimbang',
                'desc' => 'Kombinasi paling ideal antara venue nyaman, cita rasa katering istimewa, dan estetika visual dekorasi.',
                'score' => 96.0,
            ],
        };

        return array_merge($tierMetadata, [
            'tier_key' => $tierName,
            'total_price' => $totalCost,
            'remaining_budget' => $remainingBudget,
            'usage_percent' => $usagePercent,
            'items' => $selectedItems,
        ]);
    }
}

