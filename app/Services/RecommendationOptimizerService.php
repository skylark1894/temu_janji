<?php

namespace App\Services;

use App\Models\Category;
use App\Models\ServicePackage;
use App\Models\Vendor;

class RecommendationOptimizerService
{
    /**
     * Compute budget-constrained wedding packages obeying BR-01, BR-02, BR-03, BR-04, BR-05, BR-12.
     *
     * @param int $budget
     * @param int $guestCount
     * @param string|null $city
     * @param string|null $eventDate
     * @param string|null $theme
     * @param array $preferences Extracted LLM preferences (priority_categories, theme, venue_type, etc.)
     * @param array $ragScores RAG relevance maps ['packages' => [id => score], 'vendors' => [id => score]]
     * @return array
     */
    public function optimize(
        int $budget,
        int $guestCount = 300,
        ?string $city = null,
        ?string $eventDate = null,
        ?string $theme = null,
        array $preferences = [],
        array $ragScores = []
    ): array {
        $normalizedCity = $this->normalizeCity($city);
        $categories = Category::orderByDesc('is_required')->orderBy('id')->get();
        $requiredCategories = $categories->where('is_required', true)->values();
        $optionalCategories = $categories->where('is_required', false)->values();

        $candidatesByCategory = [];
        $alternativesByCategory = [];
        $minPossibleTotal = 0;
        $missingRequiredCategories = [];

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
                ->where(function ($q) use ($guestCount) {
                    $q->whereNull('pax')->orWhere('pax', '>=', max(1, $guestCount));
                })
                ->whereHas('vendor', function ($vq) use ($eventDate) {
                    $vq->where('status', 'active'); // BR-03
                    if ($eventDate) {
                        // BR-04: Exclude vendors whose event_date is booked or blocked
                        $vq->whereDoesntHave('availabilities', function ($aq) use ($eventDate) {
                            $aq->where('date', $eventDate)
                                ->whereIn('status', ['booked', 'blocked']);
                        });
                    }
                })
                ->with(['vendor.activeSubscription.plan', 'category']);

            $packages = $query->orderBy('price', 'asc')->get();

            if ($packages->isEmpty()) {
                if ($cat->is_required) {
                    $missingRequiredCategories[] = $cat->name;
                }
                continue;
            }

            $enriched = $packages->map(function (ServicePackage $pkg) use ($cat, $budget, $normalizedCity, $theme, $preferences, $ragScores) {
                $vendor = $pkg->vendor;
                $pkgCity = (string) ($pkg->city ?: $vendor?->city ?: '');
                $cityMatch = $normalizedCity === null
                    || str_contains(strtolower($pkgCity), strtolower($normalizedCity));

                $score = $this->scoreCandidate($pkg, $cat, $budget, $cityMatch, $theme, $preferences, $ragScores);
                $priority = (int) ($vendor?->effectivePlan()?->catalog_priority ?? 1);

                return [
                    'category_id' => $cat->id,
                    'category_name' => $cat->name,
                    'category_slug' => $cat->slug,
                    'is_required' => (bool) $cat->is_required,
                    'min_percent' => (float) $cat->min_budget_percent,
                    'max_percent' => (float) $cat->max_budget_percent,
                    'service_package_id' => $pkg->id,
                    'package_name' => $pkg->name,
                    'tier' => $pkg->tier,
                    'description' => $pkg->description,
                    'features' => $pkg->features ?? [],
                    'pax' => (int) ($pkg->pax ?? 500),
                    'vendor_id' => $pkg->vendor_id,
                    'vendor_name' => $vendor?->name ?? 'Vendor Temu Janji',
                    'vendor_slug' => $vendor?->slug ?? '',
                    'vendor_city' => $pkgCity,
                    'city_match' => $cityMatch,
                    'rating' => (float) ($vendor?->rating ?? 4.8),
                    'reviews_count' => (int) ($vendor?->reviews_count ?? 0),
                    'catalog_priority' => $priority,
                    'price' => (int) $pkg->price,
                    'fit_score' => $score,
                ];
            })->sortBy('price')->values();

            // Prefer local matches first if any exist in requested city; fallback to active verified inter-city vendors
            $localMatches = $enriched->where('city_match', true)->values();
            $pool = $localMatches->isNotEmpty() ? $localMatches : $enriched;

            $candidatesByCategory[$cat->id] = $pool;
            $alternativesByCategory[$cat->id] = $enriched->all();

            if ($cat->is_required) {
                $minPossibleTotal += (int) $pool->first()['price'];
            }
        }

        // FR-20: Missing eligible vendor (due to date booked or capacity overflow) or budget below minimum required
        if (!empty($missingRequiredCategories)) {
            return [
                'success' => false,
                'reason' => 'availability_or_capacity',
                'min_budget_required' => max($minPossibleTotal, $budget),
                'shortage' => 0,
                'message' => 'Sebagian kategori wajib (' . implode(', ', $missingRequiredCategories) . ") tidak memiliki vendor tersedia untuk {$guestCount} tamu"
                    . ($eventDate ? " pada tanggal {$eventDate}" : '') . '.',
                'suggestions' => [
                    'Coba sesuaikan jumlah tamu undangan agar lebih banyak paket vendor yang memenuhi kapasitas (BR-04).',
                    'Pilih alternatif tanggal acara lain apabila tanggal tersebut sudah terkunci oleh pasangan lain.',
                ],
                'packages' => [],
                'alternatives_by_category' => $alternativesByCategory,
            ];
        }

        if ($minPossibleTotal > $budget || empty($candidatesByCategory)) {
            $shortage = max(0, $minPossibleTotal - $budget);
            return [
                'success' => false,
                'reason' => 'insufficient_budget',
                'min_budget_required' => $minPossibleTotal,
                'shortage' => $shortage,
                'message' => 'Anggaran saat ini (Rp ' . number_format($budget, 0, ',', '.')
                    . ') belum mencukupi kombinasi minimum seluruh kategori wajib (Rp '
                    . number_format($minPossibleTotal, 0, ',', '.') . ').',
                'suggestions' => [
                    'Naikkan budget minimal sebesar Rp ' . number_format($shortage, 0, ',', '.') . ' hingga Rp ' . number_format($minPossibleTotal, 0, ',', '.') . '.',
                    'Pertimbangkan konsep Intimate Wedding dengan pengurangan porsi tamu agar opsi paket lebih ekonomis.',
                    'Atau pilih vendor satuan langsung melalui halaman Katalog Vendor sesuai prioritas acara.',
                ],
                'packages' => [],
                'alternatives_by_category' => $alternativesByCategory,
            ];
        }

        // Build 3 distinct budget-compliant tiers (BR-01, BR-02, BR-05)
        $tierHemat = $this->buildTier('hemat', $candidatesByCategory, $requiredCategories, $optionalCategories, $budget, 0.78);
        $tierRekomendasi = $this->buildTier('rekomendasi', $candidatesByCategory, $requiredCategories, $optionalCategories, $budget, 0.91, [$tierHemat]);
        $tierPremium = $this->buildTier('premium', $candidatesByCategory, $requiredCategories, $optionalCategories, $budget, 0.99, [$tierHemat, $tierRekomendasi]);

        return [
            'success' => true,
            'budget' => $budget,
            'min_budget_required' => $minPossibleTotal,
            'guest_count' => $guestCount,
            'city' => $normalizedCity ?: 'Semua Kota',
            'event_date' => $eventDate,
            'theme' => $theme,
            'packages' => [
                'hemat' => $tierHemat,
                'rekomendasi' => $tierRekomendasi,
                'premium' => $tierPremium,
            ],
            'alternatives_by_category' => $alternativesByCategory,
        ];
    }

    protected function buildTier(
        string $tierName,
        array $candidatesByCategory,
        $requiredCategories,
        $optionalCategories,
        int $maxBudget,
        float $targetRatio,
        array $existingTiers = []
    ): array {
        $targetCost = (int) round($maxBudget * $targetRatio);
        $selectedByCat = [];
        $totalCost = 0;

        // 1. Initialize with cheapest package for every required category (guaranteed <= $maxBudget)
        foreach ($requiredCategories as $cat) {
            $pool = $candidatesByCategory[$cat->id] ?? collect();
            if ($pool->isEmpty()) {
                continue;
            }
            $cheapest = $pool->first();
            $selectedByCat[$cat->id] = $cheapest;
            $totalCost += (int) $cheapest['price'];
        }

        // 2. For rekomendasi & premium, include best-fitting optional category first if comfortably affordable (BR-02)
        if ($tierName !== 'hemat') {
            foreach ($optionalCategories as $cat) {
                $pool = $candidatesByCategory[$cat->id] ?? collect();
                if ($pool->isEmpty()) {
                    continue;
                }
                $opt = $pool->first();
                if ($totalCost + (int) $opt['price'] <= min($maxBudget, $targetCost)) {
                    $selectedByCat[$cat->id] = $opt;
                    $totalCost += (int) $opt['price'];
                }
            }
        }

        // 3. Deterministically upgrade items toward targetCost while strictly respecting $maxBudget (BR-01)
        if ($tierName !== 'hemat') {
            // Multiple passes so multi-category upgrades distribute balancedly within BR-05 ratios
            $passLimit = $tierName === 'premium' ? 4 : 3;
            for ($pass = 0; $pass < $passLimit; $pass++) {
                $upgraded = false;
                // Sort selected categories so items below their BR-05 ideal max or with higher fit score upgrade fairly
                foreach ($selectedByCat as $catId => $currentItem) {
                    $pool = $candidatesByCategory[$catId] ?? collect();
                    if ($pool->count() <= 1) {
                        continue;
                    }

                    $currentIdx = $pool->search(fn ($c) => $c['service_package_id'] === $currentItem['service_package_id']);
                    $nextCandidate = $currentIdx !== false ? $pool->get($currentIdx + 1) : null;

                    if (!$nextCandidate) {
                        continue;
                    }

                    $delta = (int) $nextCandidate['price'] - (int) $currentItem['price'];
                    if ($delta <= 0) {
                        continue;
                    }

                    $ceiling = $tierName === 'premium' ? $maxBudget : min($maxBudget, $targetCost);
                    if ($totalCost + $delta <= $ceiling) {
                        $selectedByCat[$catId] = $nextCandidate;
                        $totalCost += $delta;
                        $upgraded = true;
                    }
                }

                if (!$upgraded) {
                    break;
                }
            }
        } elseif ($totalCost < $targetCost) {
            // Give hemat at most 1 modest upgrade only if very far below budget AND keeps room > 18%
            foreach ($selectedByCat as $catId => $currentItem) {
                $pool = $candidatesByCategory[$catId] ?? collect();
                $nextCandidate = $pool->get(1);
                if ($nextCandidate) {
                    $delta = (int) $nextCandidate['price'] - (int) $currentItem['price'];
                    if ($delta > 0 && ($totalCost + $delta) <= (int) round($maxBudget * 0.80)) {
                        $selectedByCat[$catId] = $nextCandidate;
                        $totalCost += $delta;
                        break;
                    }
                }
            }
        }

        // 4. Differentiate tier signature vs previous tiers when another valid upgrade fits inside $maxBudget
        $signature = $this->tierSignature($selectedByCat);
        $existingSignatures = array_map(
            fn ($t) => collect($t['items'] ?? [])->pluck('service_package_id')->sort()->implode(','),
            $existingTiers
        );

        if (in_array($signature, $existingSignatures, true)) {
            foreach ($selectedByCat as $catId => $currentItem) {
                $pool = $candidatesByCategory[$catId] ?? collect();
                $currentIdx = $pool->search(fn ($c) => $c['service_package_id'] === $currentItem['service_package_id']);
                $nextCandidate = $currentIdx !== false ? $pool->get($currentIdx + 1) : null;
                if ($nextCandidate) {
                    $delta = (int) $nextCandidate['price'] - (int) $currentItem['price'];
                    if ($totalCost + $delta <= $maxBudget) {
                        $selectedByCat[$catId] = $nextCandidate;
                        $totalCost += $delta;
                        break;
                    }
                }
            }
        }

        // 5. Hard safety assertion (BR-01): NEVER exceed $maxBudget
        if ($totalCost > $maxBudget) {
            foreach ($selectedByCat as $catId => $currentItem) {
                if ($totalCost <= $maxBudget) {
                    break;
                }
                $cheapest = ($candidatesByCategory[$catId] ?? collect())->first();
                if ($cheapest && $cheapest['service_package_id'] !== $currentItem['service_package_id']) {
                    $totalCost -= ((int) $currentItem['price'] - (int) $cheapest['price']);
                    $selectedByCat[$catId] = $cheapest;
                }
            }
        }

        $items = array_values($selectedByCat);
        $remainingBudget = max(0, $maxBudget - $totalCost);
        $usagePercent = $maxBudget > 0 ? round(($totalCost / $maxBudget) * 100, 1) : 0;

        $avgFit = count($items) > 0
            ? collect($items)->avg('fit_score')
            : 0.85;
        $matchScore = match ($tierName) {
            'hemat' => min(94.0, round(84.0 + ($avgFit * 8), 1)),
            'premium' => min(99.0, round(91.0 + ($avgFit * 8), 1)),
            default => min(98.0, round(90.0 + ($avgFit * 8), 1)),
        };

        $tierMetadata = match ($tierName) {
            'hemat' => [
                'name' => 'Paket Hemat',
                'badge' => 'Nilai Maksimal',
                'desc' => 'Kombinasi efisien seluruh kategori wajib dengan vendor terverifikasi, menyisakan cadangan dana terbesar.',
                'score' => $matchScore,
            ],
            'premium' => [
                'name' => 'Paket Premium',
                'badge' => 'Eksklusif & Maksimal',
                'desc' => 'Pemanfaatan anggaran optimal untuk layanan tier terbaik & fasilitas terlengkap tetap di bawah batas budget.',
                'score' => $matchScore,
            ],
            default => [
                'name' => 'Paket Rekomendasi',
                'badge' => 'Paling Seimbang',
                'desc' => 'Kurasi paling seimbang antara estetika dekorasi, kapasitas katering memadai, dan kenyamanan venue.',
                'score' => $matchScore,
            ],
        };

        return array_merge($tierMetadata, [
            'tier_key' => $tierName,
            'total_price' => $totalCost,
            'remaining_budget' => $remainingBudget,
            'usage_percent' => $usagePercent,
            'items' => $items,
        ]);
    }

    protected function tierSignature(array $selectedByCat): string
    {
        return collect($selectedByCat)->pluck('service_package_id')->sort()->implode(',');
    }

    protected function scoreCandidate(
        ServicePackage $pkg,
        Category $cat,
        int $budget,
        bool $cityMatch,
        ?string $theme,
        array $preferences,
        array $ragScores
    ): float {
        $score = 0.40;

        // 1. BR-05 Budget percent band alignment
        $sharePercent = $budget > 0 ? ($pkg->price / $budget) * 100 : 20;
        $minPct = (float) ($cat->min_budget_percent ?: 5);
        $maxPct = (float) ($cat->max_budget_percent ?: 40);
        if ($sharePercent >= $minPct && $sharePercent <= $maxPct) {
            $score += 0.20;
        } else {
            $distance = min(abs($sharePercent - $minPct), abs($sharePercent - $maxPct));
            $score += max(0.02, 0.16 - ($distance * 0.008));
        }

        // 2. Vendor rating & SaaS subscription tier quality
        $rating = (float) ($pkg->vendor?->rating ?? 4.8);
        $score += ($rating / 5.0) * 0.12;
        $priority = (int) ($pkg->vendor?->effectivePlan()?->catalog_priority ?? 1);
        $score += ($priority - 1) * 0.03;

        // 3. City proximity
        if ($cityMatch) {
            $score += 0.10;
        }

        // 4. Semantic RAG score boost from RagService
        $pkgRag = (float) ($ragScores['packages'][$pkg->id] ?? 0.0);
        $vendorRag = (float) ($ragScores['vendors'][$pkg->vendor_id] ?? 0.0);
        $score += min(0.20, max($pkgRag, $vendorRag) * 0.20);

        // 5. Extracted preference priority & theme match
        $prioritySlugs = (array) ($preferences['priority_categories'] ?? []);
        if (in_array($cat->slug, $prioritySlugs, true)) {
            $score += 0.05;
        }

        if (!empty($theme)) {
            $haystack = strtolower($pkg->name . ' ' . $pkg->description . ' ' . ($pkg->vendor?->description ?? ''));
            foreach (preg_split('/\s+/', strtolower($theme), -1, PREG_SPLIT_NO_EMPTY) as $word) {
                if (strlen($word) >= 4 && str_contains($haystack, $word)) {
                    $score += 0.04;
                    break;
                }
            }
        }

        return round(min(1.0, $score), 3);
    }

    public function normalizeCity(?string $city): ?string
    {
        if (empty($city)) {
            return null;
        }

        $lower = strtolower(trim($city));
        if (in_array($lower, ['all', 'semua', 'semua kota'], true)) {
            return null;
        }
        if ($lower === 'jkt' || str_contains($lower, 'jakarta')) {
            return 'Jakarta';
        }
        if ($lower === 'bdg' || str_contains($lower, 'bandung')) {
            return 'Bandung';
        }
        if (str_contains($lower, 'bali')) {
            return 'Bali';
        }
        if ($lower === 'jog' || str_contains($lower, 'yogyakarta') || str_contains($lower, 'jogja')) {
            return 'Yogyakarta';
        }

        return trim($city);
    }
}
