<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LlmService
{
    public const VALID_CATEGORY_SLUGS = ['venue', 'katering', 'dekorasi', 'fotografi', 'gaun-rias', 'musik-mc'];

    protected string $apiKey;
    protected string $baseUrl;
    protected string $model;
    protected array $fallbackModels;
    protected string $embeddingModel;
    protected string $provider;
    protected int $timeout;

    public function __construct()
    {
        $this->provider = (string) config('services.llm.provider', 'gemini');
        $this->apiKey = (string) config('services.llm.api_key', '');
        $this->baseUrl = rtrim((string) config('services.llm.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $this->model = (string) config('services.llm.model', 'gemini-3.5-flash-lite');
        $this->fallbackModels = (array) config('services.llm.fallback_models', ['gemini-3.1-flash-lite', 'gemini-3-flash-preview', 'gemini-3.8-flash']);
        $this->embeddingModel = (string) config('services.llm.embedding_model', 'gemini-embedding-001');
        $this->timeout = (int) config('services.llm.timeout', 15);
    }

    public function isConfigured(): bool
    {
        return !empty($this->currentApiKey());
    }

    protected function currentApiKey(): string
    {
        return (string) (config('services.llm.api_key') ?: $this->apiKey);
    }

    protected function shouldCallExternalApi(): bool
    {
        if (empty($this->currentApiKey())) {
            return false;
        }

        if (app()->environment('testing') && !config('services.llm.enable_in_testing', false)) {
            return false;
        }

        return true;
    }

    /**
     * NFR-06: Mask sensitive PII (email & phone numbers) before sending text to external LLM API.
     */
    public function sanitizeInput(string $text): string
    {
        $clean = trim($text);
        $clean = preg_replace('/\b[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}\b/i', '[email disamarkan]', $clean);
        $clean = preg_replace('/(?:\+?62|0)[-\s]?8[0-9\-\s]{6,14}/', '[nomor disamarkan]', $clean);
        return mb_substr((string) $clean, 0, 1200);
    }

    /**
     * Call Gemini generateContent endpoint with ordered model fallbacks (handles 404/429/503).
     */
    public function callGemini(
        string $prompt,
        ?string $systemInstruction = null,
        bool $jsonMode = false,
        float $temperature = 0.4,
        int $maxOutputTokens = 800
    ): array {
        if (!$this->shouldCallExternalApi()) {
            return [
                'success' => false,
                'text' => '',
                'model' => null,
                'error' => 'Gemini API disabled or unconfigured in current environment.',
            ];
        }

        $apiKey = $this->currentApiKey();
        $baseUrl = rtrim((string) (config('services.llm.base_url') ?: $this->baseUrl), '/');
        $primaryModel = (string) (config('services.llm.model') ?: $this->model);
        $fallbacks = (array) (config('services.llm.fallback_models') ?: $this->fallbackModels);
        $models = array_values(array_unique(array_filter(array_merge([$primaryModel], $fallbacks))));

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => $temperature,
                'maxOutputTokens' => $maxOutputTokens,
            ],
        ];

        if (!empty($systemInstruction)) {
            $payload['systemInstruction'] = [
                'parts' => [
                    ['text' => $systemInstruction],
                ],
            ];
        }

        if ($jsonMode) {
            $payload['generationConfig']['responseMimeType'] = 'application/json';
        }

        $lastError = 'No Gemini models available';

        foreach ($models as $modelName) {
            $endpoint = "{$baseUrl}/models/{$modelName}:generateContent?key={$apiKey}";

            try {
                $response = Http::timeout($this->timeout)
                    ->acceptJson()
                    ->withHeaders(['Content-Type' => 'application/json'])
                    ->post($endpoint, $payload);

                if ($response->successful()) {
                    $json = $response->json();
                    $text = $this->extractTextFromCandidates($json);
                    if ($text !== '') {
                        return [
                            'success' => true,
                            'text' => $text,
                            'model' => $modelName,
                        ];
                    }
                    $lastError = "Empty text from {$modelName}";
                    continue;
                }

                $status = $response->status();
                $bodyErr = $response->json('error.message') ?? $response->body();
                $lastError = "HTTP {$status} ({$modelName}): " . mb_substr((string) $bodyErr, 0, 200);
                Log::warning('Gemini API model attempt failed: ' . $lastError);

                // Stop fallback loop only on auth/bad request errors (400/401/403)
                if (in_array($status, [400, 401, 403], true)) {
                    break;
                }
            } catch (\Throwable $e) {
                $lastError = "{$modelName}: " . $e->getMessage();
                Log::warning('Gemini API connection error: ' . $lastError);
            }
        }

        return [
            'success' => false,
            'text' => '',
            'model' => null,
            'error' => $lastError,
        ];
    }

    protected function extractTextFromCandidates(mixed $json): string
    {
        if (!is_array($json)) {
            return '';
        }

        $parts = $json['candidates'][0]['content']['parts'] ?? [];
        if (!is_array($parts)) {
            return '';
        }

        $buffer = '';
        foreach ($parts as $part) {
            if (!empty($part['thought'])) {
                continue;
            }
            if (!empty($part['text']) && is_string($part['text'])) {
                $buffer .= $part['text'];
            }
        }

        return trim($buffer);
    }

    /**
     * Generate dense embedding vector using Gemini gemini-embedding-001.
     *
     * @return array<int, float>|null
     */
    public function embedText(string $text, string $taskType = 'RETRIEVAL_DOCUMENT'): ?array
    {
        $clean = trim($text);
        if ($clean === '' || !$this->shouldCallExternalApi()) {
            return null;
        }

        $apiKey = $this->currentApiKey();
        $baseUrl = rtrim((string) (config('services.llm.base_url') ?: $this->baseUrl), '/');
        $embedModel = (string) (config('services.llm.embedding_model') ?: $this->embeddingModel);
        $endpoint = "{$baseUrl}/models/{$embedModel}:embedContent?key={$apiKey}";

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($endpoint, [
                    'taskType' => $taskType,
                    'content' => [
                        'parts' => [
                            ['text' => mb_substr($clean, 0, 2000)],
                        ],
                    ],
                ]);

            if ($response->successful()) {
                $values = $response->json('embedding.values');
                if (is_array($values) && count($values) > 0) {
                    return array_map(static fn ($v) => (float) $v, $values);
                }
            } else {
                Log::warning('Gemini Embedding HTTP ' . $response->status() . ': ' . mb_substr($response->body(), 0, 200));
            }
        } catch (\Throwable $e) {
            Log::warning('Gemini Embedding Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Extract structured preferences from free text using Gemini + RAG context (FR-14, FR-15).
     */
    public function extractPreferences(string $rawText, array $fallbackData = [], array $ragContext = []): array
    {
        $sanitized = $this->sanitizeInput($rawText);
        if ($sanitized === '' || !$this->shouldCallExternalApi()) {
            return $this->fallbackExtraction($sanitized, $fallbackData);
        }

        $ragSummary = $this->formatRagSummary($ragContext, 4);

        $systemInstruction = <<<'SYS'
Kamu adalah Wedding Planner AI Temu Janji. Tugasmu HANYA mengekstrak preferensi pernikahan menjadi JSON valid tanpa markdown. Jangan pernah menentukan harga final atau memalsukan nama vendor di luar katalog.
SYS;

        $prompt = <<<EOT
Ekstrak preferensi pernikahan dari permintaan calon pengantin berikut ke skema JSON persis ini:
{
  "theme": "string singkat misal Rustic / Outdoor Garden / Modern Minimalist / Tradisional Elegan / Classic Ballroom",
  "venue_type": "string singkat misal Outdoor Garden / Ballroom / Semi-outdoor / Pavilion Kaca",
  "tone": "string misal intimate / hangat / megah / elegan",
  "special_requests": ["maksimal 4 poin kebutuhan khusus"],
  "priority_categories": ["pilih dari: venue, katering, dekorasi, fotografi, gaun-rias, musik-mc"],
  "summary": "1 kalimat ringkasan kebutuhan acara dalam Bahasa Indonesia"
}

Konteks Katalog & Panduan RAG:
{$ragSummary}

Teks Calon Pengantin: "{$sanitized}"
EOT;

        $res = $this->callGemini($prompt, $systemInstruction, true, 0.2, 500);
        if ($res['success']) {
            $parsed = json_decode($this->stripCodeFences($res['text']), true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($parsed) && $this->isValidExtractedSchema($parsed)) {
                $priorities = array_values(array_intersect(
                    array_map('strtolower', (array) ($parsed['priority_categories'] ?? [])),
                    self::VALID_CATEGORY_SLUGS
                ));

                if (empty($priorities)) {
                    $priorities = ['venue', 'katering', 'dekorasi'];
                }

                $requests = array_values(array_slice(
                    array_filter(array_map('strval', (array) ($parsed['special_requests'] ?? []))),
                    0,
                    5
                ));

                return [
                    'theme' => trim((string) $parsed['theme']),
                    'venue_type' => trim((string) $parsed['venue_type']),
                    'tone' => trim((string) ($parsed['tone'] ?? 'elegan')),
                    'special_requests' => $requests,
                    'priority_categories' => $priorities,
                    'summary' => trim((string) ($parsed['summary'] ?? '')),
                    'source' => 'gemini',
                    'model' => $res['model'],
                ];
            }

            Log::warning('Gemini extractPreferences returned invalid JSON schema.');
        }

        return $this->fallbackExtraction($sanitized, $fallbackData);
    }

    protected function isValidExtractedSchema(array $parsed): bool
    {
        return !empty($parsed['theme'])
            && is_string($parsed['theme'])
            && !empty($parsed['venue_type'])
            && is_string($parsed['venue_type']);
    }

    /**
     * Generate grounded explanations for all 3 optimizer tiers in 1 batched Gemini call (FR-19, BR-12).
     *
     * @return array{explanations: array<string, string>, source: string, model: ?string}
     */
    public function generatePackageExplanationsBatch(
        array $packages,
        int $budget,
        array $preferences = [],
        array $ragChunks = []
    ): array {
        $fallbackExplanations = [];
        foreach (['hemat', 'rekomendasi', 'premium'] as $key) {
            if (!empty($packages[$key])) {
                $fallbackExplanations[$key] = $this->deterministicExplanation($packages[$key], $budget);
            }
        }

        if (!$this->shouldCallExternalApi() || empty($packages)) {
            return [
                'explanations' => $fallbackExplanations,
                'source' => 'fallback',
                'model' => null,
            ];
        }

        $tierLines = [];
        foreach (['hemat', 'rekomendasi', 'premium'] as $tierKey) {
            if (empty($packages[$tierKey])) {
                continue;
            }
            $t = $packages[$tierKey];
            $itemLabels = collect($t['items'] ?? [])
                ->map(fn ($i) => ($i['category_name'] ?? '') . ': ' . ($i['vendor_name'] ?? '') . ' (' . ($i['package_name'] ?? '') . ', Rp ' . number_format((int) ($i['price'] ?? 0), 0, ',', '.') . ')')
                ->implode('; ');
            $tierLines[] = strtoupper($tierKey)
                . " | Total: Rp " . number_format((int) ($t['total_price'] ?? 0), 0, ',', '.')
                . " | Sisa Budget: Rp " . number_format((int) ($t['remaining_budget'] ?? 0), 0, ',', '.')
                . " | Pemakaian: " . ($t['usage_percent'] ?? 0) . "%"
                . " | Item: " . $itemLabels;
        }

        $tiersText = implode("\n", $tierLines);
        $themeText = $preferences['theme'] ?? 'Elegan';
        $ragSummary = $this->formatRagSummary($ragChunks, 4);

        $systemInstruction = <<<'SYS'
Kamu adalah Wedding Advisor Temu Janji. Jelaskan trade-off tiap paket dalam Bahasa Indonesia editorial yang hangat.
ATURAN KERAS (BR-12): Dilarang mengubah angka harga atau mengganti nama vendor. Gunakan angka total & sisa budget persis seperti yang tertulis pada data optimizer. Output harus JSON valid murni {"hemat":"...","rekomendasi":"...","premium":"..."}.
SYS;

        $prompt = <<<EOT
Budget Pelanggan: Rp {number_format($budget, 0, ',', '.')}
Tema Pilihan: {$themeText}

Data Paket Hasil Optimizer (Gunakan angka ini secara eksak):
{$tiersText}

Konteks RAG Terkait:
{$ragSummary}

Buat penjelasan 2 kalimat padat untuk setiap key JSON: "hemat", "rekomendasi", dan "premium". Soroti nilai vendor nyata di dalamnya dan trade-off antara sisa anggaran vs kelengkapan fasilitas.
EOT;

        // Fix number_format inside heredoc properly
        $budgetFormatted = number_format($budget, 0, ',', '.');
        $prompt = str_replace('{number_format($budget, 0, \',\', \'.\')}', $budgetFormatted, $prompt);

        $res = $this->callGemini($prompt, $systemInstruction, true, 0.45, 700);
        if ($res['success']) {
            $parsed = json_decode($this->stripCodeFences($res['text']), true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($parsed)) {
                $final = [];
                $usedGemini = false;
                foreach (['hemat', 'rekomendasi', 'premium'] as $key) {
                    if (!empty($packages[$key])) {
                        $text = trim((string) ($parsed[$key] ?? ''));
                        if ($text !== '') {
                            $final[$key] = $text;
                            $usedGemini = true;
                        } else {
                            $final[$key] = $fallbackExplanations[$key] ?? '';
                        }
                    }
                }

                if ($usedGemini) {
                    return [
                        'explanations' => $final,
                        'source' => 'gemini',
                        'model' => $res['model'],
                    ];
                }
            }
        }

        return [
            'explanations' => $fallbackExplanations,
            'source' => 'fallback',
            'model' => null,
        ];
    }

    /**
     * Generate narrative explanation for a single optimized package (FR-19).
     */
    public function generatePackageExplanation(array $tierData, int $budget, array $preferences = []): string
    {
        $tierKey = $tierData['tier_key'] ?? 'rekomendasi';
        $batch = $this->generatePackageExplanationsBatch([$tierKey => $tierData], $budget, $preferences);
        return $batch['explanations'][$tierKey] ?? $this->deterministicExplanation($tierData, $budget);
    }

    /**
     * Answer interactive user question grounded strictly in retrieved RAG chunks (FR-19, BR-12).
     *
     * @return array{answer: string, sources: array, source: string, model: ?string}
     */
    public function answerWeddingQuestion(string $question, array $plannerContext, array $ragChunks): array
    {
        $sanitizedQuestion = $this->sanitizeInput($question);
        $sources = $this->extractCitationSources($ragChunks);

        $budgetFmt = number_format((int) ($plannerContext['budget'] ?? 0), 0, ',', '.');
        $guests = (int) ($plannerContext['guest_count'] ?? 300);
        $city = $plannerContext['city_name'] ?? ($plannerContext['city'] ?? 'Semua Kota');
        $theme = $plannerContext['theme'] ?? 'Elegan';
        $eventDate = $plannerContext['event_date'] ?? '-';

        $ragContextText = $this->formatRagSummary($ragChunks, 6);

        if ($this->shouldCallExternalApi() && $sanitizedQuestion !== '') {
            $systemInstruction = <<<'SYS'
Kamu adalah Asisten Konsultan Pernikahan Temu Janji berbasis RAG (Retrieval-Augmented Generation).
ATURAN KERAS:
1. Jawab HANYA berdasarkan KONTEKS RAG TERVERIFIKASI dan PARAMETER RENCANA PELANGGAN yang diberikan.
2. JANGAN mengarang vendor, paket, maupun harga di luar konteks RAG. Jika informasi detail belum tersedia di katalog RAG, katakan dengan jujur.
3. Jawab dalam Bahasa Indonesia yang hangat, terstruktur singkat (maksimal 4 kalimat), dan sebutkan nama vendor atau kebijakan relevan dari konteks RAG bila cocok.
SYS;

            $activePackageSummary = $plannerContext['active_package_summary'] ?? '-';

            $prompt = <<<EOT
PARAMETER RENCANA PELANGGAN:
- Budget: Rp {$budgetFmt}
- Jumlah Tamu: {$guests} orang
- Lokasi: {$city}
- Tanggal Acara: {$eventDate}
- Tema Pilihan: {$theme}
- Ringkasan Paket Rekomendasi Aktif: {$activePackageSummary}

KONTEKS RAG TERVERIFIKASI:
{$ragContextText}

PERTANYAAN PENGGUNA:
"{$sanitizedQuestion}"
EOT;

            $res = $this->callGemini($prompt, $systemInstruction, false, 0.35, 600);
            if ($res['success'] && trim($res['text']) !== '') {
                return [
                    'answer' => trim($res['text']),
                    'sources' => $sources,
                    'source' => 'gemini',
                    'model' => $res['model'],
                ];
            }
        }

        return [
            'answer' => $this->deterministicRagAnswer($sanitizedQuestion, $plannerContext, $ragChunks),
            'sources' => $sources,
            'source' => 'fallback',
            'model' => null,
        ];
    }

    protected function extractCitationSources(array $ragChunks): array
    {
        $sources = [];
        $seen = [];

        foreach (array_slice($ragChunks, 0, 4) as $chunk) {
            $title = (string) ($chunk['title'] ?? 'Referensi Katalog');
            if (in_array($title, $seen, true)) {
                continue;
            }
            $seen[] = $title;
            $sources[] = [
                'title' => $title,
                'source_type' => $chunk['source_type'] ?? 'vendor',
                'score' => $chunk['score'] ?? 0,
                'match_mode' => $chunk['match_mode'] ?? 'lexical',
                'vendor_slug' => $chunk['metadata']['vendor_slug'] ?? null,
            ];
        }

        return $sources;
    }

    protected function formatRagSummary(array $ragChunks, int $limit = 5): string
    {
        if (empty($ragChunks)) {
            return 'Belum ada dokumen RAG tambahan.';
        }

        $lines = [];
        foreach (array_slice($ragChunks, 0, $limit) as $idx => $chunk) {
            $num = $idx + 1;
            $type = strtoupper((string) ($chunk['source_type'] ?? 'DOC'));
            $title = (string) ($chunk['title'] ?? 'Dokumen');
            $content = mb_substr(preg_replace('/\s+/', ' ', (string) ($chunk['content'] ?? '')), 0, 320);
            $lines[] = "[#{$num} {$type}: {$title}] {$content}";
        }

        return implode("\n", $lines);
    }

    protected function stripCodeFences(string $text): string
    {
        $clean = trim($text);
        $clean = preg_replace('/^```(?:json)?\s*/i', '', $clean);
        $clean = preg_replace('/\s*```$/', '', (string) $clean);
        return trim((string) $clean);
    }

    protected function deterministicExplanation(array $tierData, int $budget): string
    {
        $totalPrice = number_format((int) ($tierData['total_price'] ?? 0), 0, ',', '.');
        $remaining = number_format((int) ($tierData['remaining_budget'] ?? max(0, $budget - (int) ($tierData['total_price'] ?? 0))), 0, ',', '.');
        $usage = $tierData['usage_percent'] ?? 0;

        return match ($tierData['tier_key'] ?? '') {
            'hemat' => "Kombinasi efisien senilai Rp {$totalPrice} ({$usage}% anggaran) yang menyisakan cadangan dana Rp {$remaining}. Seluruh kategori wajib terpenuhi oleh vendor aktif terverifikasi tanpa melampaui batas budget.",
            'premium' => "Kurasi kelas atas senilai Rp {$totalPrice} ({$usage}% anggaran) dengan vendor dan paket unggulan serta sisa anggaran Rp {$remaining}. Memberikan pengalaman VIP optimal dengan patuh pada batas dana.",
            default => "Pilihan paling seimbang dengan total Rp {$totalPrice} ({$usage}% anggaran) dan sisa Rp {$remaining}. Mengombinasikan kualitas visual, kapasitas katering memadai, dan proteksi jadwal DP 30%.",
        };
    }

    protected function deterministicRagAnswer(string $question, array $plannerContext, array $ragChunks): string
    {
        $budgetFmt = number_format((int) ($plannerContext['budget'] ?? 0), 0, ',', '.');
        $guests = (int) ($plannerContext['guest_count'] ?? 300);
        $theme = $plannerContext['theme'] ?? 'Elegan';

        if (!empty($ragChunks)) {
            $top1 = $ragChunks[0];
            $snippet1 = mb_substr((string) ($top1['content'] ?? ''), 0, 220);
            $secondNote = !empty($ragChunks[1])
                ? ' Referensi pendukung: ' . $ragChunks[1]['title'] . ' (' . mb_substr((string) ($ragChunks[1]['content'] ?? ''), 0, 120) . ').'
                : '';

            return "Berdasarkan data RAG Temu Janji untuk rencana {$theme} ({$guests} tamu, budget Rp {$budgetFmt}), rujukan teratas kami adalah \"{$top1['title']}\": {$snippet1}.{$secondNote}";
        }

        return "Untuk rencana {$theme} dengan {$guests} tamu dan anggaran Rp {$budgetFmt}, sistem optimizer memastikan seluruh rekomendasi vendor terverifikasi tidak melebihi batas anggaran dan memiliki slot tanggal tersedia.";
    }

    protected function fallbackExtraction(string $rawText, array $fallbackData): array
    {
        $lower = strtolower($rawText);
        $theme = $fallbackData['theme'] ?? 'Rustic';
        if (str_contains($lower, 'modern') || str_contains($lower, 'minimalis')) {
            $theme = 'Modern Minimalist';
        } elseif (str_contains($lower, 'adat') || str_contains($lower, 'tradisional') || str_contains($lower, 'jawa') || str_contains($lower, 'sunda')) {
            $theme = 'Tradisional Elegan';
        } elseif (str_contains($lower, 'classic') || str_contains($lower, 'ballroom') || str_contains($lower, 'mewah')) {
            $theme = 'Classic Ballroom';
        } elseif (str_contains($lower, 'garden') || str_contains($lower, 'outdoor') || str_contains($lower, 'taman')) {
            $theme = 'Outdoor Garden';
        }

        $priorities = [];
        if (str_contains($lower, 'venue') || str_contains($lower, 'gedung') || str_contains($lower, 'outdoor') || str_contains($lower, 'ballroom')) {
            $priorities[] = 'venue';
        }
        if (str_contains($lower, 'katering') || str_contains($lower, 'catering') || str_contains($lower, 'makan') || str_contains($lower, 'buffet') || str_contains($lower, 'prasmanan')) {
            $priorities[] = 'katering';
        }
        if (str_contains($lower, 'dekor') || str_contains($lower, 'bunga') || str_contains($lower, 'pelaminan')) {
            $priorities[] = 'dekorasi';
        }
        if (str_contains($lower, 'foto') || str_contains($lower, 'video') || str_contains($lower, 'drone') || str_contains($lower, 'sinema')) {
            $priorities[] = 'fotografi';
        }
        if (str_contains($lower, 'rias') || str_contains($lower, 'mua') || str_contains($lower, 'gaun') || str_contains($lower, 'kebaya')) {
            $priorities[] = 'gaun-rias';
        }
        if (str_contains($lower, 'musik') || str_contains($lower, 'akustik') || str_contains($lower, 'acoustic') || str_contains($lower, 'mc')) {
            $priorities[] = 'musik-mc';
        }

        if (empty($priorities)) {
            $priorities = ['venue', 'katering', 'dekorasi'];
        }

        return [
            'theme' => $theme,
            'venue_type' => (str_contains($lower, 'indoor') || str_contains($lower, 'ballroom')) ? 'Ballroom' : 'Outdoor Garden',
            'tone' => str_contains($lower, 'intimate') ? 'intimate' : (str_contains($lower, 'megah') ? 'megah' : 'elegan'),
            'special_requests' => array_values(array_filter([
                str_contains($lower, 'live') || str_contains($lower, 'acoustic') ? 'Live acoustic music' : null,
                str_contains($lower, 'drone') ? 'Drone cinematic' : null,
                str_contains($lower, 'botanical') || str_contains($lower, 'bunga') ? 'Dekorasi botanical segar' : null,
                str_contains($lower, 'fairy light') || str_contains($lower, 'lampu') ? 'Pencahayaan fairy lights' : null,
            ])),
            'priority_categories' => $priorities,
            'summary' => "Rencana pernikahan bertema {$theme} dengan penyesuaian otomatis ke katalog vendor aktif.",
            'source' => 'fallback',
            'model' => null,
        ];
    }
}
