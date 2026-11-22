<?php

namespace App\Services;

use App\Models\Category;
use App\Models\RagDocument;
use App\Models\Review;
use App\Models\ServicePackage;
use App\Models\Vendor;
use Illuminate\Support\Facades\Cache;

class RagService
{
    public const STOPWORDS = [
        'yang', 'dan', 'atau', 'untuk', 'dengan', 'dari', 'pada', 'dalam', 'bisa', 'dapat',
        'apa', 'bagaimana', 'berapa', 'saya', 'kami', 'anda', 'kamu', 'akan', 'ada', 'ini',
        'itu', 'agar', 'karena', 'jika', 'kalau', 'mohon', 'tolong', 'buat', 'ingin', 'mau',
        'tema', 'acara', 'pernikahan', 'wedding', 'nikah', 'paket', 'yang', 'lebih', 'juga',
    ];

    public function __construct(
        protected LlmService $llm
    ) {}

    /**
     * Build / refresh RAG documents from live DB (active vendors/packages, categories, reviews, wedding guides).
     * Strictly enforces BR-03 (never indexes pending/suspended vendors or inactive services).
     */
    public function syncKnowledgeBase(bool $withEmbeddings = true): array
    {
        $chunks = $this->collectChunks();
        $activeKeys = [];

        $indexed = 0;
        $embedded = 0;
        $skippedCached = 0;

        foreach ($chunks as $chunk) {
            $sourceType = $chunk['source_type'];
            $sourceId = $chunk['source_id'];
            $title = $chunk['title'];
            $content = $chunk['content'];
            $metadata = $chunk['metadata'];
            $contentHash = hash('sha256', $title . '|' . $content . '|' . json_encode($metadata));

            $activeKeys[] = $sourceType . ':' . ($sourceId ?? '0');

            $existing = RagDocument::where('source_type', $sourceType)
                ->where('source_id', $sourceId)
                ->first();

            $embedding = $existing?->embedding;
            $embeddingModel = $existing?->embedding_model;
            $embeddingDims = $existing?->embedding_dimensions;

            $hasValidVector = is_array($embedding) && count($embedding) > 0;
            $hashMatches = $existing && $existing->content_hash === $contentHash;

            if ($withEmbeddings && (!$hashMatches || !$hasValidVector)) {
                $vec = $this->llm->embedText($title . "\n" . $content, 'RETRIEVAL_DOCUMENT');
                if (is_array($vec) && count($vec) > 0) {
                    $embedding = $vec;
                    $embeddingModel = (string) config('services.llm.embedding_model', 'gemini-embedding-001');
                    $embeddingDims = count($vec);
                    $embedded++;
                }
            } elseif ($hashMatches && $hasValidVector) {
                $skippedCached++;
            }

            RagDocument::updateOrCreate(
                [
                    'source_type' => $sourceType,
                    'source_id' => $sourceId,
                ],
                [
                    'title' => $title,
                    'content' => $content,
                    'metadata' => $metadata,
                    'content_hash' => $contentHash,
                    'embedding' => $embedding,
                    'embedding_model' => $embeddingModel,
                    'embedding_dimensions' => $embeddingDims,
                    'is_active' => true,
                ]
            );

            $indexed++;
        }

        // Deactivate stale documents or vendors/packages that became inactive (BR-03)
        $deactivated = 0;
        foreach (RagDocument::where('is_active', true)->get(['id', 'source_type', 'source_id']) as $doc) {
            $key = $doc->source_type . ':' . ($doc->source_id ?? '0');
            if (!in_array($key, $activeKeys, true)) {
                $doc->update(['is_active' => false]);
                $deactivated++;
            }
        }

        return [
            'indexed' => $indexed,
            'embedded' => $embedded,
            'skipped_cached' => $skippedCached,
            'deactivated' => $deactivated,
            'total_active' => RagDocument::active()->count(),
        ];
    }

    public function ensureIndexed(): void
    {
        if (RagDocument::active()->count() === 0) {
            $this->syncKnowledgeBase(false);
        }
    }

    /**
     * Retrieve top-K RAG chunks ranked by Gemini embedding cosine similarity + lexical overlap + metadata boosts.
     *
     * @return array<int, array<string, mixed>>
     */
    public function retrieve(string $query, array $filters = [], int $topK = 6): array
    {
        $this->ensureIndexed();

        $docQuery = RagDocument::active();
        if (!empty($filters['source_types']) && is_array($filters['source_types'])) {
            $docQuery->whereIn('source_type', $filters['source_types']);
        }

        $docs = $docQuery->get();
        if ($docs->isEmpty()) {
            return [];
        }

        $queryClean = trim($query);
        $queryTokens = $this->extractTokens($queryClean);

        // Cache query embedding for 10 minutes so repeat slider adjustments are fast
        $queryVector = null;
        if ($queryClean !== '') {
            $cacheKey = 'rag_q_emb_' . md5($queryClean . '|' . config('services.llm.embedding_model', 'gemini-embedding-001'));
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && count($cached) > 0) {
                $queryVector = $cached;
            } else {
                $vec = $this->llm->embedText($queryClean, 'RETRIEVAL_QUERY');
                if (is_array($vec) && count($vec) > 0) {
                    $queryVector = $vec;
                    Cache::put($cacheKey, $vec, now()->addMinutes(10));
                }
            }
        }

        $cityFilter = isset($filters['city']) ? strtolower(trim((string) $filters['city'])) : '';
        $budgetFilter = isset($filters['budget']) ? (int) $filters['budget'] : 0;
        $guestFilter = isset($filters['guest_count']) ? (int) $filters['guest_count'] : 0;

        $scored = [];
        foreach ($docs as $doc) {
            $meta = is_array($doc->metadata) ? $doc->metadata : [];
            $docText = $doc->title . ' ' . $doc->content;
            $docTokens = $this->extractTokens($docText);

            $lexScore = $this->lexicalScore($queryTokens, $docTokens, $docText, $queryClean);

            $docVector = is_array($doc->embedding) ? $doc->embedding : null;
            $hasVectorPair = is_array($queryVector)
                && is_array($docVector)
                && count($queryVector) > 0
                && count($queryVector) === count($docVector);

            $vecScore = $hasVectorPair ? max(0.0, $this->cosineSimilarity($queryVector, $docVector)) : 0.0;

            $boost = 0.0;
            if ($cityFilter !== '' && !empty($meta['city']) && str_contains(strtolower((string) $meta['city']), $cityFilter)) {
                $boost += 0.08;
            }
            if ($budgetFilter > 0 && !empty($meta['price']) && (int) $meta['price'] <= $budgetFilter) {
                $boost += 0.05;
            }
            if ($guestFilter > 0 && !empty($meta['pax']) && (int) $meta['pax'] >= $guestFilter) {
                $boost += 0.05;
            }
            if (!empty($meta['rating']) && (float) $meta['rating'] >= 4.8) {
                $boost += 0.03;
            }

            $finalScore = $hasVectorPair
                ? (0.72 * $vecScore) + (0.28 * $lexScore) + $boost
                : ($lexScore + $boost);

            $scored[] = [
                'id' => $doc->id,
                'source_type' => $doc->source_type,
                'source_id' => $doc->source_id,
                'title' => $doc->title,
                'content' => $doc->content,
                'metadata' => $meta,
                'score' => round($finalScore, 3),
                'vector_score' => round($vecScore, 3),
                'lexical_score' => round($lexScore, 3),
                'match_mode' => $hasVectorPair ? 'vector+lexical' : 'lexical',
            ];
        }

        usort($scored, static fn ($a, $b) => $b['score'] <=> $a['score']);

        return array_slice($scored, 0, $topK);
    }

    /**
     * Build relevance boost maps keyed by service_package_id and vendor_id for Optimizer ranking.
     *
     * @return array{packages: array<int, float>, vendors: array<int, float>}
     */
    public function getPackageRelevanceMap(string $query, array $filters = []): array
    {
        $chunks = $this->retrieve($query, array_merge($filters, [
            'source_types' => ['service_package', 'vendor'],
        ]), 30);

        $packageScores = [];
        $vendorScores = [];

        foreach ($chunks as $chunk) {
            $meta = $chunk['metadata'] ?? [];
            $score = (float) ($chunk['score'] ?? 0);

            if ($chunk['source_type'] === 'service_package' && !empty($meta['package_id'])) {
                $packageScores[(int) $meta['package_id']] = $score;
            }
            if (!empty($meta['vendor_id'])) {
                $vid = (int) $meta['vendor_id'];
                $vendorScores[$vid] = max($vendorScores[$vid] ?? 0.0, $score);
            }
        }

        return [
            'packages' => $packageScores,
            'vendors' => $vendorScores,
        ];
    }

    protected function collectChunks(): array
    {
        $chunks = [];

        // 1. Active Vendors (BR-03 strictly enforced)
        $vendors = Vendor::active()
            ->with(['categoryRef', 'activePackages', 'activeSubscription.plan'])
            ->get();

        foreach ($vendors as $v) {
            $planName = $v->effectivePlan()?->name ?? 'Free';
            $features = is_array($v->features) ? implode(', ', $v->features) : '';
            $themes = is_array($v->themes)
                ? implode(', ', array_filter(array_map(fn ($t) => is_array($t) ? ($t['name'] ?? '') : (string) $t, $v->themes)))
                : '';

            $content = "Vendor terverifikasi {$v->name} kategori {$v->category} di kota {$v->city}. "
                . "Rating {$v->rating}/5 dari {$v->reviews_count} ulasan. Paket berlangganan {$planName}. "
                . "Kisaran harga {$v->price_range}, kapasitas {$v->capacity}. "
                . "Deskripsi: {$v->description}. "
                . ($themes ? "Nuansa/Tema: {$themes}. " : '')
                . ($features ? "Keunggulan: {$features}." : '');

            $chunks[] = [
                'source_type' => 'vendor',
                'source_id' => $v->id,
                'title' => "{$v->name} ({$v->category} - {$v->city})",
                'content' => trim($content),
                'metadata' => [
                    'vendor_id' => $v->id,
                    'vendor_slug' => $v->slug,
                    'category_id' => $v->category_id,
                    'category_slug' => $v->categoryRef?->slug,
                    'city' => $v->city,
                    'rating' => (float) $v->rating,
                    'starting_price' => (int) $v->starting_price,
                ],
            ];
        }

        // 2. Active Service Packages belonging ONLY to Active Vendors (BR-03)
        $packages = ServicePackage::where('status', 'active')
            ->whereHas('vendor', fn ($q) => $q->where('status', 'active'))
            ->with(['vendor', 'category'])
            ->get();

        foreach ($packages as $pkg) {
            $v = $pkg->vendor;
            $cat = $pkg->category;
            $features = is_array($pkg->features) ? implode(', ', $pkg->features) : '';
            $priceFmt = 'Rp ' . number_format((int) $pkg->price, 0, ',', '.');
            $paxInfo = $pkg->pax ? "kapasitas hingga {$pkg->pax} tamu" : 'kapasitas fleksibel';

            $content = "Layanan {$pkg->name} dari {$v->name} ({$v->category}) lokasi {$pkg->city}. "
                . "Harga resmi {$priceFmt}, tier {$pkg->tier}, {$paxInfo}. "
                . "Deskripsi: {$pkg->description}. "
                . ($features ? "Fasilitas: {$features}." : '');

            $chunks[] = [
                'source_type' => 'service_package',
                'source_id' => $pkg->id,
                'title' => "{$v->name} — {$pkg->name} ({$priceFmt})",
                'content' => trim($content),
                'metadata' => [
                    'package_id' => $pkg->id,
                    'vendor_id' => $v->id,
                    'vendor_slug' => $v->slug,
                    'category_id' => $pkg->category_id ?? $v->category_id,
                    'category_slug' => $cat?->slug,
                    'city' => $pkg->city ?: $v->city,
                    'price' => (int) $pkg->price,
                    'pax' => (int) ($pkg->pax ?? 500),
                    'tier' => $pkg->tier,
                    'rating' => (float) $v->rating,
                ],
            ];
        }

        // 3. Categories & BR-05 budget bounds
        foreach (Category::all() as $cat) {
            $reqText = $cat->is_required ? 'Kategori wajib' : 'Kategori opsional';
            $content = "{$cat->name} ({$reqText}). Alokasi budget standar {$cat->min_budget_percent}% hingga {$cat->max_budget_percent}% dari total anggaran pernikahan. {$cat->description}";

            $chunks[] = [
                'source_type' => 'category',
                'source_id' => $cat->id,
                'title' => "Kategori {$cat->name} (Alokasi {$cat->min_budget_percent}%-{$cat->max_budget_percent}%)",
                'content' => trim($content),
                'metadata' => [
                    'category_id' => $cat->id,
                    'category_slug' => $cat->slug,
                    'is_required' => (bool) $cat->is_required,
                    'min_percent' => (float) $cat->min_budget_percent,
                    'max_percent' => (float) $cat->max_budget_percent,
                ],
            ];
        }

        // 4. Verified Reviews of Active Vendors
        $reviews = Review::with('vendor')
            ->whereHas('vendor', fn ($q) => $q->where('status', 'active'))
            ->latest()
            ->take(20)
            ->get();

        foreach ($reviews as $rev) {
            $vName = $rev->vendor?->name ?? 'Vendor';
            $content = "Ulasan pengantin ({$rev->couple_names}, rating {$rev->rating}/5) untuk {$vName}: \"{$rev->content}\"";

            $chunks[] = [
                'source_type' => 'review',
                'source_id' => $rev->id,
                'title' => "Ulasan Terverifikasi: {$vName} ({$rev->rating}/5)",
                'content' => trim($content),
                'metadata' => [
                    'vendor_id' => $rev->vendor_id,
                    'vendor_slug' => $rev->vendor?->slug,
                    'rating' => (float) $rev->rating,
                ],
            ];
        }

        // 5. Curated Temu Janji Wedding Planning & SRS Policy Guides
        $guides = [
            [
                'id' => 1,
                'title' => 'Panduan Alokasi Budget Pernikahan Standar Temu Janji (BR-05)',
                'content' => 'Komposisi ideal anggaran pernikahan Temu Janji: Venue & Lokasi 25-40%, Katering & Jamuan 30-45%, Dekorasi & Florist 10-20%, Foto & Sinematografi 8-15%, Gaun & Rias 5-12%, Musik & MC 3-8%. Total biaya rekomendasi dijamin 100% tidak melebihi target budget (BR-01).',
            ],
            [
                'id' => 2,
                'title' => 'Panduan Menghitung Porsi Katering & Food Stall',
                'content' => 'Untuk jumlah tamu X, siapkan prasmanan utama minimal 100% dari jumlah tamu dan kombinasikan 2-4 gubukan (food stalls) dengan kapasitas masing-masing 40-60% undangan agar antrean lancar. Selalu manfaatkan sesi food tasting gratis H-14 hingga H-30 sebelum hari H.',
            ],
            [
                'id' => 3,
                'title' => 'Strategi Menghemat Biaya Pernikahan Tanpa Mengurangi Kualitas',
                'content' => 'Cara paling efektif menekan biaya pernikahan: pilih venue semi-outdoor atau paket courtyard berpanorama alami untuk mengurangi kebutuhan bunga impor, pilih hari Jumat malam atau Minggu siang, prioritaskan paket bundling 5 kategori wajib terlebih dahulu sebelum menambah hiburan tambahan.',
            ],
            [
                'id' => 4,
                'title' => 'Pemilihan Konsep Rustic, Outdoor Garden, & Ballroom',
                'content' => 'Konsep Rustic & Outdoor Garden ideal dipadukan dengan dekorasi botanical eucalyptus, fairy lights hangat, dan ensemble musik akustik. Untuk musim hujan atau tamu >500 pax, pilih glass conservatory/pavilion berkaca penuh atau ballroom ber-AC dengan backup genset minimal 40 KVA.',
            ],
            [
                'id' => 5,
                'title' => 'Kebijakan DP 30%, Escrow, Pelunasan H-7 & Perlindungan Pesanan',
                'content' => 'Biaya layanan platform untuk calon pengantin adalah Rp 0. Pembayaran DP 30% melalui Midtrans harus diselesaikan dalam 24 jam dan otomatis mengunci tanggal vendor. Pelunasan wajib dilakukan paling lambat H-7 acara. Bila vendor menolak item setelah DP (BR-09), Admin membantu mencari pengganti setara tanpa kehilangan DP.',
            ],
            [
                'id' => 6,
                'title' => 'Checklist Persiapan Pernikahan H-6 Bulan hingga Hari H',
                'content' => 'H-6 bulan: Kunci venue & katering prioritas agar tanggal tidak bentrok. H-3 bulan: Finalisasi dekorasi floral, busana/MUA, dan tim dokumentasi. H-1 bulan: Food tasting & technical meeting seluruh vendor. H-7: Pelunasan invoice & verifikasi rundown acara.',
            ],
        ];

        foreach ($guides as $g) {
            $chunks[] = [
                'source_type' => 'wedding_guide',
                'source_id' => $g['id'],
                'title' => $g['title'],
                'content' => $g['content'],
                'metadata' => ['guide_id' => $g['id']],
            ];
        }

        return $chunks;
    }

    protected function extractTokens(string $text): array
    {
        $clean = preg_replace('/[^a-z0-9\s]/', ' ', strtolower($text));
        $parts = preg_split('/\s+/', (string) $clean, -1, PREG_SPLIT_NO_EMPTY);
        $tokens = [];

        foreach ($parts as $p) {
            if (strlen($p) < 3 || in_array($p, self::STOPWORDS, true)) {
                continue;
            }
            $tokens[] = $p;
        }

        return array_values(array_unique($tokens));
    }

    protected function lexicalScore(array $queryTokens, array $docTokens, string $docText, string $rawQuery): float
    {
        if (empty($queryTokens)) {
            return 0.05;
        }

        $matches = count(array_intersect($queryTokens, $docTokens));
        $base = $matches / max(1, count($queryTokens));

        $phraseBonus = ($rawQuery !== '' && str_contains(strtolower($docText), strtolower($rawQuery))) ? 0.20 : 0.0;

        return min(1.0, $base + $phraseBonus);
    }

    public function cosineSimilarity(array $a, array $b): float
    {
        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;
        $len = min(count($a), count($b));

        for ($i = 0; $i < $len; $i++) {
            $va = (float) $a[$i];
            $vb = (float) $b[$i];
            $dot += $va * $vb;
            $normA += $va * $va;
            $normB += $vb * $vb;
        }

        if ($normA <= 0.0 || $normB <= 0.0) {
            return 0.0;
        }

        return $dot / (sqrt($normA) * sqrt($normB));
    }
}
