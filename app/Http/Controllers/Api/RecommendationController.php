<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recommendation;
use App\Models\RecommendationItem;
use App\Models\RecommendationRequest;
use App\Services\LlmService;
use App\Services\RagService;
use App\Services\RecommendationOptimizerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    public function extractPreferences(Request $request, LlmService $llmService, RagService $rag): JsonResponse
    {
        $validated = $request->validate([
            'raw_text' => 'required|string|max:1200',
            'budget' => 'nullable|numeric',
            'guest_count' => 'nullable|integer',
            'city' => 'nullable|string',
        ]);

        $ragContext = $rag->retrieve($validated['raw_text'], [
            'city' => $validated['city'] ?? null,
            'budget' => isset($validated['budget']) ? (int) $validated['budget'] : 0,
            'guest_count' => isset($validated['guest_count']) ? (int) $validated['guest_count'] : 0,
        ], 4);

        $extracted = $llmService->extractPreferences($validated['raw_text'], $validated, $ragContext);

        return response()->json([
            'status' => 'success',
            'data' => $extracted,
            'rag_sources' => $ragContext,
        ]);
    }

    public function generate(
        Request $request,
        RecommendationOptimizerService $optimizer,
        LlmService $llmService,
        RagService $rag
    ): JsonResponse {
        $validated = $request->validate([
            'budget' => 'required|numeric|min:10000000',
            'guest_count' => 'nullable|integer|min:20',
            'city' => 'nullable|string',
            'event_date' => 'nullable|date',
            'theme' => 'nullable|string',
            'raw_text' => 'nullable|string|max:1200',
            'save' => 'nullable|boolean',
        ]);

        $budget = (int) $validated['budget'];
        $guestCount = (int) ($validated['guest_count'] ?? 300);
        $city = $validated['city'] ?? null;
        $eventDate = $validated['event_date'] ?? null;
        $theme = $validated['theme'] ?? null;
        $rawText = trim((string) ($validated['raw_text'] ?? ''));

        $ragQuery = $rawText !== '' ? $rawText : trim(($theme ?: 'Rustic') . ' ' . ($city ?: ''));
        $ragFilters = [
            'city' => $optimizer->normalizeCity($city),
            'budget' => $budget,
            'guest_count' => $guestCount,
        ];

        $ragSources = $rag->retrieve($ragQuery, $ragFilters, 6);
        $ragScores = $rag->getPackageRelevanceMap($ragQuery, $ragFilters);

        $extractedPrefs = $rawText !== ''
            ? $llmService->extractPreferences($rawText, ['theme' => $theme], $ragSources)
            : [];

        $result = $optimizer->optimize(
            $budget,
            $guestCount,
            $city,
            $eventDate,
            $extractedPrefs['theme'] ?? $theme,
            $extractedPrefs,
            $ragScores
        );

        if (!$result['success']) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
                'min_budget_required' => $result['min_budget_required'],
                'shortage' => $result['shortage'],
                'suggestions' => $result['suggestions'] ?? [],
            ], 422);
        }

        // Batched grounded LLM explanations for all tiers (FR-19)
        $expBatch = $llmService->generatePackageExplanationsBatch($result['packages'], $budget, $extractedPrefs, $ragSources);
        foreach ($result['packages'] as $tierKey => &$tierData) {
            $tierData['explanation'] = $expBatch['explanations'][$tierKey] ?? $llmService->generatePackageExplanation($tierData, $budget);
        }
        unset($tierData);

        $result['extracted_preferences'] = $extractedPrefs;
        $result['rag_sources'] = $ragSources;
        $result['llm_source'] = $expBatch['source'];
        $result['llm_model'] = $expBatch['model'];

        // Optionally persist recommendation history (FR-23)
        if ($request->boolean('save')) {
            $reqRecord = RecommendationRequest::create([
                'user_id' => $request->user()?->id,
                'budget' => $budget,
                'guest_count' => $guestCount,
                'event_date' => $eventDate,
                'city' => $city ?: 'Jakarta',
                'raw_text' => $rawText ?: null,
                'extracted_params' => $extractedPrefs ?: $result,
            ]);

            foreach ($result['packages'] as $tierKey => $tierData) {
                $rec = Recommendation::create([
                    'recommendation_request_id' => $reqRecord->id,
                    'tier' => $tierKey,
                    'rank' => match ($tierKey) { 'rekomendasi' => 1, 'hemat' => 2, default => 3 },
                    'total_price' => $tierData['total_price'],
                    'remaining_budget' => $tierData['remaining_budget'],
                    'score' => $tierData['score'] ?? 95.0,
                    'llm_explanation' => $tierData['explanation'],
                ]);

                foreach ($tierData['items'] as $item) {
                    RecommendationItem::create([
                        'recommendation_id' => $rec->id,
                        'vendor_id' => $item['vendor_id'],
                        'service_package_id' => $item['service_package_id'],
                        'category_id' => $item['category_id'],
                        'price' => $item['price'],
                    ]);
                }
            }

            $result['recommendation_request_id'] = $reqRecord->id;
        }

        return response()->json([
            'status' => 'success',
            'data' => $result,
        ]);
    }

    /**
     * RAG-grounded Wedding Planner Chat endpoint.
     */
    public function chat(Request $request, RagService $rag, LlmService $llmService): JsonResponse
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'budget' => 'nullable|numeric|min:10000000',
            'guest_count' => 'nullable|integer|min:20',
            'city' => 'nullable|string',
            'theme' => 'nullable|string',
        ]);

        $chunks = $rag->retrieve($validated['question'], [
            'city' => $validated['city'] ?? null,
            'budget' => isset($validated['budget']) ? (int) $validated['budget'] : 0,
            'guest_count' => isset($validated['guest_count']) ? (int) $validated['guest_count'] : 0,
        ], 6);

        $res = $llmService->answerWeddingQuestion($validated['question'], [
            'budget' => (int) ($validated['budget'] ?? 80000000),
            'guest_count' => (int) ($validated['guest_count'] ?? 300),
            'city' => $validated['city'] ?? 'Semua Kota',
            'city_name' => $validated['city'] ?? 'Semua Kota',
            'theme' => $validated['theme'] ?? 'Rustic',
        ], $chunks);

        return response()->json([
            'status' => 'success',
            'data' => $res,
        ]);
    }
}
