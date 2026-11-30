<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Recommendation;
use App\Models\RecommendationItem;
use App\Models\RecommendationRequest;
use App\Models\ServicePackage;
use App\Models\Vendor;
use App\Services\LlmService;
use App\Services\RagService;
use App\Services\RecommendationOptimizerService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AiPlanner extends Component
{
    public $targetBudget = 80000000;
    public $guestCount = 300;
    public $city = 'all';
    public $eventDate;
    public $conceptNotes = '';

    public $selectedTheme = 'Rustic';
    public $selectedVenueType = 'Outdoor Garden';
    public $selectedPackage = 'rekomendasi';

    // Results only appear after explicit form submit (or loading saved history)
    public bool $hasSubmitted = false;

    // AI & RAG State
    public array $extractedPreferences = [];
    public string $llmSource = 'local'; // local, gemini, fallback
    public string $llmModel = '';
    public ?string $fallbackNotice = null;
    public ?string $validationError = null;
    public array $ragSources = [];
    public array $optimizationResult = [];
    public ?int $savedRequestId = null;

    // FR-21 Swap Alternative Modal State
    public array $customOverrides = []; // [tierKey => [categoryId => servicePackageId]]
    public bool $swapModalOpen = false;
    public string $swapTierKey = 'rekomendasi';
    public ?int $swapCategoryId = null;

    // RAG Consultant Chat State
    public $aiQuestion = '';
    public $aiAnswers = [];

    protected $queryString = [
        'targetBudget' => ['as' => 'budget', 'except' => 80000000],
        'guestCount' => ['as' => 'guests', 'except' => 300],
        'city' => ['as' => 'city', 'except' => 'all'],
    ];

    public function mount(): void
    {
        $this->eventDate = now()->addMonths(2)->toDateString();

        if (request()->has('budget') && is_numeric(request('budget'))) {
            $this->targetBudget = max(10000000, (int) request('budget'));
        }
        if (request()->has('guests') && is_numeric(request('guests'))) {
            $this->guestCount = max(20, (int) request('guests'));
        }
        if (request()->filled('city')) {
            $this->city = $this->mapCityInput((string) request('city'));
        }
        if (request()->filled('event_date')) {
            $this->eventDate = (string) request('event_date');
        }
    }

    protected function mapCityInput(string $input): string
    {
        $trimmed = trim($input);
        $lower = strtolower($trimmed);
        if ($trimmed === '' || in_array($lower, ['all', 'semua', 'semua kota'], true)) {
            return 'all';
        }
        if ($lower === 'jkt') {
            return 'Jakarta';
        }
        if ($lower === 'bdg') {
            return 'Bandung';
        }
        if ($lower === 'jog') {
            return 'Yogyakarta';
        }
        return $trimmed;
    }

    public function setBudget($amount): void
    {
        $this->targetBudget = max(10000000, (int) $amount);
    }

    public function toggleTheme($theme): void
    {
        $this->selectedTheme = $theme;
    }

    public function toggleVenueType($type): void
    {
        $this->selectedVenueType = $type;
    }

    public function applyMinimumBudget(
        int $minBudget,
        LlmService $llm,
        RagService $rag,
        RecommendationOptimizerService $optimizer
    ): void {
        $this->targetBudget = max(10000000, $minBudget);
        $this->generateRecommendations($llm, $rag, $optimizer);
    }

    public function resetPlanner(): void
    {
        $this->hasSubmitted = false;
        $this->optimizationResult = [];
        $this->ragSources = [];
        $this->extractedPreferences = [];
        $this->customOverrides = [];
        $this->validationError = null;
        $this->fallbackNotice = null;
        $this->savedRequestId = null;
    }

    public function refreshLocalPlan(
        ?RagService $rag = null,
        ?RecommendationOptimizerService $optimizer = null,
        array $preferences = [],
        array $ragScores = []
    ): void {
        $rag = $rag ?: app(RagService::class);
        $optimizer = $optimizer ?: app(RecommendationOptimizerService::class);

        $rag->syncKnowledgeBase(false);

        $semanticQuery = trim("{$this->selectedTheme} {$this->selectedVenueType} {$this->conceptNotes}");
        $cityName = $this->city === 'all' ? null : $this->getCityName();

        $filters = [
            'city' => $optimizer->normalizeCity($this->city),
            'budget' => (int) $this->targetBudget,
            'guest_count' => (int) $this->guestCount,
        ];

        if (empty($this->ragSources) || empty($ragScores)) {
            $this->ragSources = $rag->retrieve($semanticQuery, $filters, 5);
        }

        if (empty($ragScores)) {
            $ragScores = $rag->getPackageRelevanceMap($semanticQuery, $filters);
        }

        $this->optimizationResult = $optimizer->optimize(
            (int) $this->targetBudget,
            max(20, (int) $this->guestCount),
            $cityName,
            $this->eventDate,
            $this->selectedTheme,
            $preferences,
            $ragScores
        );
    }

    /**
     * Full RAG + Gemini AI Pipeline triggered ONLY when user submits the form (FR-13..FR-20, FR-23, BR-01..BR-05, BR-12).
     */
    public function generateRecommendations(
        LlmService $llm,
        RagService $rag,
        RecommendationOptimizerService $optimizer
    ): void {
        $this->validationError = null;
        $this->fallbackNotice = null;
        $this->customOverrides = [];

        $budget = (int) $this->targetBudget;
        $guests = (int) $this->guestCount;

        if ($budget < 10000000) {
            $this->validationError = 'Target anggaran minimal Rp 10.000.000 agar dapat disusun menjadi kombinasi vendor (FR-13).';
            return;
        }
        if ($guests < 20) {
            $this->validationError = 'Jumlah tamu minimal 20 orang (FR-13).';
            return;
        }

        try {
            $parsedDate = Carbon::parse($this->eventDate);
            if ($parsedDate->isPast() || $parsedDate->isToday()) {
                $this->validationError = 'Tanggal acara harus di masa depan (minimal besok) sesuai FR-13.';
                return;
            }
        } catch (\Throwable $e) {
            $this->validationError = 'Format tanggal acara tidak valid.';
            return;
        }

        // Sync active vendors & service packages from DB so recommendations always match live catalog data
        $rag->syncKnowledgeBase(false);

        $effectivePromptText = trim((string) $this->conceptNotes) !== ''
            ? trim((string) $this->conceptNotes)
            : "Pernikahan konsep {$this->selectedTheme} ({$this->selectedVenueType}) untuk {$guests} tamu di " . $this->getCityName();

        $semanticQuery = trim("{$this->selectedTheme} {$this->selectedVenueType} {$effectivePromptText}");
        $normalizedCity = $optimizer->normalizeCity($this->city);
        $filters = [
            'city' => $normalizedCity,
            'budget' => $budget,
            'guest_count' => $guests,
        ];

        // 1. Retrieve RAG knowledge chunks & relevance scores
        $this->ragSources = $rag->retrieve($semanticQuery, $filters, 6);
        $ragScores = $rag->getPackageRelevanceMap($semanticQuery, $filters);

        // 2. Gemini preference extraction (FR-14) with graceful fallback (FR-15)
        $prefs = $llm->extractPreferences(
            $effectivePromptText,
            ['theme' => $this->selectedTheme, 'venue_type' => $this->selectedVenueType],
            $this->ragSources
        );

        $this->extractedPreferences = $prefs;

        // 3. Constraint Optimizer building 3 distinct tiers from live DB (BR-01..BR-05, BR-12)
        $opt = $optimizer->optimize(
            $budget,
            $guests,
            $this->city === 'all' ? null : $this->getCityName(),
            $this->eventDate,
            $prefs['theme'] ?? $this->selectedTheme,
            $prefs,
            $ragScores
        );

        if ($opt['success']) {
            // 4. Batched Gemini explanations grounded on exact optimizer numbers (FR-19)
            $expBatch = $llm->generatePackageExplanationsBatch(
                $opt['packages'],
                $budget,
                $prefs,
                $this->ragSources
            );

            foreach ($opt['packages'] as $tierKey => &$tier) {
                $tier['ai_explanation'] = $expBatch['explanations'][$tierKey] ?? $tier['desc'];
            }
            unset($tier);

            $usedGemini = ($prefs['source'] ?? 'fallback') === 'gemini' || $expBatch['source'] === 'gemini';
            $this->llmSource = $usedGemini ? 'gemini' : 'fallback';
            $this->llmModel = $expBatch['model'] ?: ($prefs['model'] ?? '');

            if (!$usedGemini) {
                $this->fallbackNotice = 'Layanan AI Gemini sedang tidak tersedia atau melebihi batas kuota; 3 paket rekomendasi tetap dihitung akurat berdasarkan data katalog aktif (FR-15).';
            }

            // 5. Persist recommendation history (FR-23)
            $this->persistRecommendationHistory($opt, $prefs, $effectivePromptText);
        } else {
            $this->llmSource = ($prefs['source'] ?? 'fallback') === 'gemini' ? 'gemini' : 'fallback';
            $this->llmModel = $prefs['model'] ?? '';
        }

        $this->optimizationResult = $opt;
        $this->hasSubmitted = true;
    }

    protected function persistRecommendationHistory(array $opt, array $prefs, string $promptText): void
    {
        $reqRecord = RecommendationRequest::create([
            'user_id' => Auth::id(),
            'budget' => (int) $this->targetBudget,
            'guest_count' => (int) $this->guestCount,
            'event_date' => $this->eventDate,
            'city' => $this->getCityName(),
            'raw_text' => $promptText,
            'extracted_params' => $prefs,
        ]);

        foreach ($opt['packages'] as $tierKey => $tierData) {
            $rec = Recommendation::create([
                'recommendation_request_id' => $reqRecord->id,
                'tier' => $tierKey,
                'rank' => match ($tierKey) {
                    'rekomendasi' => 1,
                    'hemat' => 2,
                    default => 3,
                },
                'total_price' => (int) $tierData['total_price'],
                'remaining_budget' => (int) $tierData['remaining_budget'],
                'score' => (float) ($tierData['score'] ?? 95.0),
                'llm_explanation' => $tierData['ai_explanation'] ?? ($tierData['desc'] ?? ''),
            ]);

            foreach ($tierData['items'] ?? [] as $item) {
                if (empty($item['vendor_id']) || empty($item['service_package_id'])) {
                    continue;
                }
                RecommendationItem::create([
                    'recommendation_id' => $rec->id,
                    'vendor_id' => $item['vendor_id'],
                    'service_package_id' => $item['service_package_id'],
                    'category_id' => $item['category_id'] ?? null,
                    'price' => (int) $item['price'],
                ]);
            }
        }

        $this->savedRequestId = $reqRecord->id;
    }

    /**
     * FR-21: Open Swap modal to pick alternative active package in the same category.
     */
    public function openSwapModal(string $tierKey, int $categoryId): void
    {
        $this->swapTierKey = $tierKey;
        $this->swapCategoryId = $categoryId;
        $this->swapModalOpen = true;
    }

    public function closeSwapModal(): void
    {
        $this->swapModalOpen = false;
    }

    /**
     * FR-21: Swap service in tier and recalculate totals + budget warning.
     */
    public function applySwap(int $servicePackageId): void
    {
        if (!$this->swapCategoryId || !$this->swapTierKey) {
            return;
        }

        $alts = $this->optimizationResult['alternatives_by_category'][$this->swapCategoryId] ?? [];
        $valid = collect($alts)->contains(fn ($item) => (int) $item['service_package_id'] === $servicePackageId);

        if ($valid) {
            $this->customOverrides[$this->swapTierKey][$this->swapCategoryId] = $servicePackageId;
        }

        $this->swapModalOpen = false;
    }

    public function resetSwaps(string $tierKey): void
    {
        unset($this->customOverrides[$tierKey]);
    }

    /**
     * FR-23: Restore saved recommendation request belonging to authenticated user.
     */
    public function loadHistory(int $requestId, RagService $rag, RecommendationOptimizerService $optimizer): void
    {
        $req = RecommendationRequest::with('recommendations')
            ->where('user_id', Auth::id())
            ->findOrFail($requestId);

        $this->targetBudget = (int) $req->budget;
        $this->guestCount = (int) $req->guest_count;
        $this->city = $this->mapCityInput((string) $req->city);
        $this->eventDate = $req->event_date?->toDateString() ?: now()->addMonths(2)->toDateString();
        $this->conceptNotes = (string) ($req->raw_text ?: '');

        $prefs = is_array($req->extracted_params) ? $req->extracted_params : [];
        $this->extractedPreferences = $prefs;
        if (!empty($prefs['theme'])) {
            $this->selectedTheme = $prefs['theme'];
        }

        $this->customOverrides = [];
        $this->savedRequestId = $req->id;
        $this->refreshLocalPlan($rag, $optimizer, $prefs);

        if (!empty($this->optimizationResult['packages'])) {
            foreach ($req->recommendations as $rec) {
                if (isset($this->optimizationResult['packages'][$rec->tier]) && !empty($rec->llm_explanation)) {
                    $this->optimizationResult['packages'][$rec->tier]['ai_explanation'] = $rec->llm_explanation;
                }
            }
        }

        $this->hasSubmitted = true;
    }

    /**
     * Computed tiers with FR-21 custom swaps applied. Returns empty array until user submits form.
     */
    public function getComputedPackagesProperty(): array
    {
        if (!$this->hasSubmitted) {
            return [];
        }

        $basePackages = $this->optimizationResult['packages'] ?? [];
        $altsByCat = $this->optimizationResult['alternatives_by_category'] ?? [];
        $budget = (int) $this->targetBudget;
        $result = [];

        foreach (['hemat', 'rekomendasi', 'premium'] as $tierKey) {
            if (empty($basePackages[$tierKey])) {
                continue;
            }

            $tier = $basePackages[$tierKey];
            $overrides = $this->customOverrides[$tierKey] ?? [];
            $items = $tier['items'] ?? [];
            $hasCustomSwap = false;

            foreach ($items as $idx => $item) {
                $catId = $item['category_id'];
                if (isset($overrides[$catId])) {
                    $targetPkgId = (int) $overrides[$catId];
                    $replacement = collect($altsByCat[$catId] ?? [])->firstWhere('service_package_id', $targetPkgId);
                    if ($replacement) {
                        $items[$idx] = $replacement;
                        $hasCustomSwap = true;
                    }
                }
            }

            $totalPrice = (int) collect($items)->sum('price');
            $remaining = $budget - $totalPrice;
            $exceedsBudget = $totalPrice > $budget;
            $usagePercent = $budget > 0 ? round(($totalPrice / $budget) * 100, 1) : 0;

            $result[$tierKey] = array_merge($tier, [
                'items' => $items,
                'total_price' => $totalPrice,
                'remaining_budget' => max(0, $remaining),
                'over_budget_amount' => $exceedsBudget ? abs($remaining) : 0,
                'exceeds_budget' => $exceedsBudget,
                'usage_percent' => $usagePercent,
                'has_custom_swap' => $hasCustomSwap,
                'ai_explanation' => $tier['ai_explanation'] ?? ($tier['desc'] ?? ''),
            ]);
        }

        return $result;
    }

    /**
     * Interactive RAG-grounded Gemini Q&A consultant.
     */
    public function askAiPlanner(LlmService $llm, RagService $rag): void
    {
        $q = trim((string) $this->aiQuestion);
        if ($q === '') {
            return;
        }

        $rag->syncKnowledgeBase(false);

        $queryWithContext = $q . ' ' . $this->selectedTheme . ' ' . $this->getCityName();
        $chunks = $rag->retrieve($queryWithContext, [
            'city' => app(RecommendationOptimizerService::class)->normalizeCity($this->city),
            'budget' => (int) $this->targetBudget,
            'guest_count' => (int) $this->guestCount,
        ], 6);

        $recPkg = $this->computedPackages['rekomendasi'] ?? null;
        $activeSummary = $recPkg
            ? 'Paket Rekomendasi Rp ' . number_format((int) $recPkg['total_price'], 0, ',', '.')
                . ' (' . collect($recPkg['items'] ?? [])->map(fn ($i) => $i['vendor_name'])->implode(', ') . ')'
            : 'Pengguna sedang menyusun parameter rencana pernikahan';

        $res = $llm->answerWeddingQuestion($q, [
            'budget' => (int) $this->targetBudget,
            'guest_count' => (int) $this->guestCount,
            'city' => $this->city,
            'city_name' => $this->getCityName(),
            'event_date' => $this->eventDate,
            'theme' => $this->selectedTheme,
            'active_package_summary' => $activeSummary,
        ], $chunks);

        $this->aiAnswers[] = [
            'question' => $q,
            'answer' => $res['answer'],
            'sources' => $res['sources'] ?? [],
            'source_engine' => $res['source'] ?? 'fallback',
            'model' => $res['model'] ?? null,
            'time' => date('H:i'),
        ];

        $this->aiQuestion = '';
    }

    /**
     * Hand exact selected tier bundle (including FR-21 swaps) to Checkout (FR-24).
     */
    public function selectPackageAndCheckout(string $tierKey)
    {
        $packages = $this->computedPackages;
        $tier = $packages[$tierKey] ?? reset($packages);

        if (!$tier || empty($tier['items'])) {
            $this->validationError = 'Silakan klik Susun Rekomendasi terlebih dahulu sebelum melanjutkan ke checkout.';
            return null;
        }

        session()->put('ai_planner_bundle', [
            'tier_key' => $tierKey,
            'package_name' => $tier['name'] ?? 'Paket Rekomendasi AI',
            'total_price' => (int) $tier['total_price'],
            'guest_count' => (int) $this->guestCount,
            'city' => $this->city,
            'city_name' => $this->getCityName(),
            'event_date' => $this->eventDate,
            'theme' => $this->selectedTheme,
            'notes' => trim((string) $this->conceptNotes),
            'items' => array_values($tier['items']),
        ]);

        return redirect()->route('checkout', [
            'package_type' => $tierKey,
            'budget' => (int) $tier['total_price'],
            'guests' => (int) $this->guestCount,
            'city' => $this->city,
            'event_date' => $this->eventDate,
            'from_ai' => 1,
        ]);
    }

    public function getCityName(): string
    {
        if (empty($this->city) || $this->city === 'all') {
            return 'Semua Kota';
        }
        return match ($this->city) {
            'bdg' => 'Bandung',
            'bali' => 'Bali',
            'jog' => 'Yogyakarta',
            'jkt' => 'Jakarta',
            default => (string) $this->city,
        };
    }

    public function getSwapAlternativesProperty(): array
    {
        if (!$this->swapCategoryId) {
            return [];
        }
        return $this->optimizationResult['alternatives_by_category'][$this->swapCategoryId] ?? [];
    }

    public function render()
    {
        $histories = Auth::check()
            ? RecommendationRequest::with('recommendations')
                ->where('user_id', Auth::id())
                ->latest()
                ->take(5)
                ->get()
            : collect();

        $availableCities = Vendor::active()
            ->distinct()
            ->pluck('city')
            ->filter()
            ->values()
            ->all();

        $catalogStats = [
            'vendors' => Vendor::active()->count(),
            'packages' => ServicePackage::active()->whereHas('vendor', fn ($q) => $q->where('status', 'active'))->count(),
            'categories' => Category::count(),
        ];

        return view('livewire.ai-planner', [
            'packages' => $this->computedPackages,
            'alternatives' => $this->swapAlternatives,
            'histories' => $histories,
            'availableCities' => $availableCities,
            'catalogStats' => $catalogStats,
        ])->layout('components.layouts.app', [
            'title' => 'AI Wedding Planner - Kurasi Paket Pernikahan RAG & Gemini'
        ]);
    }
}
