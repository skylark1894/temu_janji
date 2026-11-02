<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recommendation;
use App\Models\RecommendationItem;
use App\Models\RecommendationRequest;
use App\Services\LlmService;
use App\Services\RecommendationOptimizerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    public function extractPreferences(Request $request, LlmService $llmService): JsonResponse
    {
        $validated = $request->validate([
            'raw_text' => 'required|string',
            'budget' => 'nullable|numeric',
            'guest_count' => 'nullable|integer',
            'city' => 'nullable|string',
        ]);

        $extracted = $llmService->extractPreferences($validated['raw_text'], $validated);

        return response()->json([
            'status' => 'success',
            'data' => $extracted,
        ]);
    }

    public function generate(Request $request, RecommendationOptimizerService $optimizer, LlmService $llmService): JsonResponse
    {
        $validated = $request->validate([
            'budget' => 'required|numeric|min:10000000',
            'guest_count' => 'nullable|integer|min:20',
            'city' => 'nullable|string',
            'event_date' => 'nullable|date',
            'raw_text' => 'nullable|string',
            'save' => 'nullable|boolean',
        ]);

        $budget = (int) $validated['budget'];
        $guestCount = (int) ($validated['guest_count'] ?? 300);
        $city = $validated['city'] ?? null;
        $eventDate = $validated['event_date'] ?? null;

        $result = $optimizer->optimize($budget, $guestCount, $city, $eventDate);

        if (!$result['success']) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
                'min_budget_required' => $result['min_budget_required'],
                'shortage' => $result['shortage'],
            ], 422);
        }

        // Add LLM Explanations for each tier (FR-19)
        foreach ($result['packages'] as $tierKey => &$tierData) {
            $tierData['explanation'] = $llmService->generatePackageExplanation($tierData, $budget);
        }

        // Optionally persist recommendation history (FR-23)
        if ($request->boolean('save')) {
            $reqRecord = RecommendationRequest::create([
                'user_id' => $request->user()?->id,
                'budget' => $budget,
                'guest_count' => $guestCount,
                'event_date' => $eventDate,
                'city' => $city ?: 'Jakarta',
                'raw_text' => $validated['raw_text'] ?? null,
                'extracted_params' => $result,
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
}

