<?php

namespace Tests\Feature;

use App\Livewire\AiPlanner;
use App\Livewire\Checkout;
use App\Models\Category;
use App\Models\Order;
use App\Models\RagDocument;
use App\Models\RecommendationRequest;
use App\Models\ServicePackage;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use App\Services\LlmService;
use App\Services\RagService;
use App\Services\RecommendationOptimizerService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class AiPlannerRagTest extends TestCase
{
    use DatabaseTransactions;

    public function test_rag_sync_indexes_active_entities_only_and_excludes_pending_vendors_br03(): void
    {
        $rag = app(RagService::class);
        $stats = $rag->syncKnowledgeBase(false);

        $this->assertGreaterThan(10, $stats['total_active']);

        $pendingVendor = Vendor::where('status', 'pending')->firstOrFail();
        $this->assertDatabaseMissing('rag_documents', [
            'source_type' => 'vendor',
            'source_id' => $pendingVendor->id,
            'is_active' => true,
        ]);

        // Deactivating a service package marks its RAG document inactive on next sync (BR-03)
        $pkg = ServicePackage::where('status', 'active')->firstOrFail();
        $pkg->update(['status' => 'inactive']);

        $rag->syncKnowledgeBase(false);

        $this->assertDatabaseHas('rag_documents', [
            'source_type' => 'service_package',
            'source_id' => $pkg->id,
            'is_active' => false,
        ]);
    }

    public function test_rag_retrieve_ranks_by_cosine_similarity_and_lexical_match(): void
    {
        config([
            'services.llm.api_key' => 'test-gemini-key',
            'services.llm.enable_in_testing' => true,
            'services.llm.embedding_model' => 'gemini-embedding-001',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => function ($request) {
                $body = json_encode($request->data());
                $isCatering = str_contains(strtolower((string) $body), 'katering')
                    || str_contains(strtolower((string) $body), 'harmoni')
                    || str_contains(strtolower((string) $body), 'prasmanan');

                return Http::response([
                    'embedding' => [
                        'values' => $isCatering ? [0.95, 0.1, 0.0] : [0.0, 0.2, 0.95],
                    ],
                ], 200);
            },
        ]);

        // Clear pre-existing cached vectors inside transaction so fake 3-dim embeddings run cleanly
        RagDocument::query()->delete();

        $rag = app(RagService::class);
        $stats = $rag->syncKnowledgeBase(true);
        $this->assertGreaterThan(0, $stats['embedded']);

        $results = $rag->retrieve('rekomendasi katering prasmanan nikah', ['guest_count' => 300], 5);

        $this->assertNotEmpty($results);
        $this->assertEquals('vector+lexical', $results[0]['match_mode']);
        $topTitles = strtolower(implode(' | ', array_column($results, 'title')));
        $this->assertTrue(str_contains($topTitles, 'harmoni') || str_contains($topTitles, 'katering'));
    }

    public function test_llm_service_gemini_json_extraction_model_fallback_pii_masking_and_resilience(): void
    {
        $llm = app(LlmService::class);

        // NFR-06: Mask PII before external calls
        $sanitized = $llm->sanitizeInput('Saya Anindya email anindya@mail.com wa 081234567890 ingin tema rustic.');
        $this->assertStringNotContainsString('anindya@mail.com', $sanitized);
        $this->assertStringNotContainsString('081234567890', $sanitized);
        $this->assertStringContainsString('[email disamarkan]', $sanitized);
        $this->assertStringContainsString('[nomor disamarkan]', $sanitized);

        config([
            'services.llm.api_key' => 'test-gemini-key',
            'services.llm.enable_in_testing' => true,
            'services.llm.model' => 'gemini-3.5-flash-lite',
            'services.llm.fallback_models' => ['gemini-3.1-flash-lite'],
        ]);

        // Simulate calls: 1 -> primary 503, 2 -> fallback 200 success (FR-14), >=3 -> total 500 outage (FR-15)
        $calls = 0;
        Http::fake([
            'generativelanguage.googleapis.com/*' => function () use (&$calls) {
                $calls++;
                if ($calls === 1) {
                    return Http::response(['error' => ['code' => 503, 'message' => 'Overloaded']], 503);
                }
                if ($calls === 2) {
                    return Http::response([
                        'candidates' => [[
                            'content' => [
                                'parts' => [[
                                    'text' => json_encode([
                                        'theme' => 'Outdoor Botanical Garden',
                                        'venue_type' => 'Outdoor Garden',
                                        'tone' => 'intimate hangat',
                                        'special_requests' => ['Live acoustic music', 'Fairy lights'],
                                        'priority_categories' => ['venue', 'dekorasi', 'katering'],
                                        'summary' => 'Konsep intimate botanical outdoor dengan pencahayaan hangat.',
                                    ]),
                                ]],
                            ],
                        ]],
                    ], 200);
                }

                return Http::response(['error' => ['code' => 500, 'message' => 'Down']], 500);
            },
        ]);

        $extracted = $llm->extractPreferences('Konsep garden outdoor intimate dengan live acoustic dan lampu hangat');
        $this->assertEquals('gemini', $extracted['source']);
        $this->assertEquals('gemini-3.1-flash-lite', $extracted['model']);
        $this->assertEquals('Outdoor Botanical Garden', $extracted['theme']);
        $this->assertContains('dekorasi', $extracted['priority_categories']);

        // Subsequent outage across primary & fallback -> graceful fallback (FR-15)
        $fallbackExtracted = $llm->extractPreferences('Konsep adat jawa di ballroom mewah');
        $this->assertEquals('fallback', $fallbackExtracted['source']);
        $this->assertEquals('Tradisional Elegan', $fallbackExtracted['theme']);

        $ragAnswer = $llm->answerWeddingQuestion('Bagaimana aturan DP?', ['budget' => 80000000, 'guest_count' => 300], [
            ['title' => 'Kebijakan DP 30%', 'source_type' => 'wedding_guide', 'content' => 'DP 30% dibayar dalam 24 jam untuk kunci jadwal.', 'score' => 0.9],
        ]);
        $this->assertEquals('fallback', $ragAnswer['source']);
        $this->assertStringContainsString('DP 30%', $ragAnswer['answer']);
    }

    public function test_optimizer_enforces_budget_active_only_availability_capacity_and_three_tiers(): void
    {
        $optimizer = app(RecommendationOptimizerService::class);

        // BR-01: 100% adherence across varied budgets
        foreach ([50000000, 80000000, 120000000, 150000000] as $budget) {
            $res = $optimizer->optimize($budget, 300);
            $this->assertTrue($res['success'], "Expected optimization success for budget {$budget}");
            foreach (['hemat', 'rekomendasi', 'premium'] as $tierKey) {
                $tier = $res['packages'][$tierKey];
                $this->assertLessThanOrEqual($budget, $tier['total_price'], "Tier {$tierKey} exceeded {$budget}");
                foreach ($tier['items'] as $item) {
                    $vendor = Vendor::findOrFail($item['vendor_id']);
                    $this->assertEquals('active', $vendor->status);
                }
            }
        }

        // Different budgets/tiers differentiate all 3 selections when higher tiers fit
        $res80 = $optimizer->optimize(80000000, 300);
        $sigHemat = collect($res80['packages']['hemat']['items'])->pluck('service_package_id')->sort()->values()->all();
        $sigRekom = collect($res80['packages']['rekomendasi']['items'])->pluck('service_package_id')->sort()->values()->all();
        $sigPrem = collect($res80['packages']['premium']['items'])->pluck('service_package_id')->sort()->values()->all();
        $this->assertNotEquals($sigHemat, $sigRekom);
        $this->assertNotEquals($sigRekom, $sigPrem);
        $this->assertNotEquals($sigHemat, $sigPrem);

        // FR-20: Too low budget returns min_budget_required & suggestions
        $low = $optimizer->optimize(20000000, 300);
        $this->assertFalse($low['success']);
        $this->assertGreaterThan(20000000, $low['min_budget_required']);
        $this->assertNotEmpty($low['suggestions']);

        // BR-04: Capacity overflow (> max pax of all packages in required category)
        $tooManyGuests = $optimizer->optimize(150000000, 1500);
        $this->assertFalse($tooManyGuests['success']);
        $this->assertEquals('availability_or_capacity', $tooManyGuests['reason']);

        // BR-04: Booked event_date excludes booked vendor
        $glassHouse = Vendor::where('slug', 'the-glass-house-pavilion')->firstOrFail();
        $lockedDate = now()->addMonths(5)->toDateString();
        VendorAvailability::create([
            'vendor_id' => $glassHouse->id,
            'date' => $lockedDate,
            'status' => 'booked',
            'notes' => 'Locked test date',
        ]);
        $bookedRes = $optimizer->optimize(150000000, 300, null, $lockedDate);
        $this->assertFalse($bookedRes['success']);
        $this->assertEquals('availability_or_capacity', $bookedRes['reason']);
    }

    public function test_ai_planner_livewire_generate_swap_history_chat_and_checkout_handoff(): void
    {
        $this->get('/ai-planner')->assertStatus(200);

        config([
            'services.llm.api_key' => 'test-gemini-key',
            'services.llm.enable_in_testing' => true,
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => function ($request) {
                $body = json_encode($request->data());
                if (str_contains((string) $body, 'embedContent') || str_contains($request->url(), 'embedContent')) {
                    return Http::response(['embedding' => ['values' => [0.5, 0.5, 0.5]]], 200);
                }
                if (str_contains((string) $body, 'Ekstrak preferensi')) {
                    return Http::response([
                        'candidates' => [[
                            'content' => [
                                'parts' => [[
                                    'text' => json_encode([
                                        'theme' => 'Rustic Botanical',
                                        'venue_type' => 'Outdoor Garden',
                                        'tone' => 'hangat',
                                        'special_requests' => ['Botanical flowers'],
                                        'priority_categories' => ['venue', 'katering', 'dekorasi'],
                                        'summary' => 'Pernikahan rustic hangat sesuai budget.',
                                    ]),
                                ]],
                            ],
                        ]],
                    ], 200);
                }
                if (str_contains((string) $body, 'Buat penjelasan 2 kalimat padat')) {
                    return Http::response([
                        'candidates' => [[
                            'content' => [
                                'parts' => [[
                                    'text' => json_encode([
                                        'hemat' => 'Penjelasan Gemini Paket Hemat akurat sesuai total.',
                                        'rekomendasi' => 'Penjelasan Gemini Paket Rekomendasi paling seimbang.',
                                        'premium' => 'Penjelasan Gemini Paket Premium terbaik.',
                                    ]),
                                ]],
                            ],
                        ]],
                    ], 200);
                }

                return Http::response([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => 'Berdasarkan katalog RAG Temu Janji, Harmoni Gourmet Banquet siap melayani 300 tamu dengan DP 30%.',
                            ]],
                        ],
                    ]],
                ], 200);
            },
        ]);

        $customer = User::where('role', 'customer')->firstOrFail();

        // Results MUST NOT appear before user explicitly submits the AI Planner form
        $component = Livewire::actingAs($customer)
            ->test(AiPlanner::class)
            ->assertSet('hasSubmitted', false)
            ->assertSet('computedPackages', [])
            ->assertSee('Isi Form di Samping')
            ->assertDontSee('Matriks Perbandingan Paket Real-Time')
            ->set('targetBudget', 70000000)
            ->set('guestCount', 300)
            ->assertSet('hasSubmitted', false)
            ->assertSet('computedPackages', [])
            ->call('generateRecommendations')
            ->assertSet('hasSubmitted', true)
            ->assertSet('llmSource', 'gemini')
            ->assertSee('Penjelasan Gemini Paket Rekomendasi paling seimbang.');

        $generatedPackages = $component->get('computedPackages');
        $this->assertCount(3, $generatedPackages);
        $this->assertArrayHasKey('hemat', $generatedPackages);
        $this->assertArrayHasKey('rekomendasi', $generatedPackages);
        $this->assertArrayHasKey('premium', $generatedPackages);

        $savedId = $component->get('savedRequestId');
        $this->assertNotNull($savedId);
        $this->assertDatabaseHas('recommendation_requests', [
            'id' => $savedId,
            'user_id' => $customer->id,
            'budget' => 70000000,
        ]);

        // FR-21: Swap Venue inside 'rekomendasi' to most expensive package -> verify recalculation & over-budget warning
        $venueCat = Category::where('slug', 'venue')->firstOrFail();
        $luxuryVenuePkg = ServicePackage::where('category_id', $venueCat->id)->orderByDesc('price')->firstOrFail();

        $component->call('openSwapModal', 'rekomendasi', $venueCat->id)
            ->assertSet('swapModalOpen', true)
            ->call('applySwap', $luxuryVenuePkg->id)
            ->assertSet('swapModalOpen', false);

        $rekomAfterSwap = $component->get('computedPackages')['rekomendasi'];
        $venueItemAfterSwap = collect($rekomAfterSwap['items'])->firstWhere('category_id', $venueCat->id);
        $this->assertEquals($luxuryVenuePkg->id, $venueItemAfterSwap['service_package_id']);

        // Reset swap so total fits nicely again, test RAG chat, then checkout handoff
        $component->call('resetSwaps', 'rekomendasi')
            ->set('aiQuestion', 'Bagaimana layanan Harmoni Gourmet?')
            ->call('askAiPlanner');

        $answers = $component->get('aiAnswers');
        $this->assertCount(1, $answers);
        $this->assertEquals('gemini', $answers[0]['source_engine']);
        $this->assertNotEmpty($answers[0]['sources']);

        $component->call('selectPackageAndCheckout', 'rekomendasi')
            ->assertRedirect();

        $this->assertTrue(session()->has('ai_planner_bundle'));
        $bundle = session('ai_planner_bundle');
        $this->assertNotEmpty($bundle['items']);

        // Handoff into Checkout (FR-24)
        $checkoutResponse = $this->actingAs($customer)->get('/checkout?from_ai=1');
        $checkoutResponse->assertStatus(200);

        $beforeOrders = Order::count();
        Livewire::actingAs($customer)
            ->withQueryParams(['from_ai' => 1])
            ->test(Checkout::class)
            ->assertSet('packagePrice', $bundle['total_price'])
            ->set('groomName', 'Rama')
            ->set('brideName', 'Sinta')
            ->call('submitOrder')
            ->assertSet('isSuccessModalOpen', true);

        $this->assertEquals($beforeOrders + 1, Order::count());
        $latestOrder = Order::latest('id')->firstOrFail();
        $this->assertEquals(count($bundle['items']), $latestOrder->items()->count());
        $this->assertEquals($bundle['total_price'], $latestOrder->total_amount);
    }

    public function test_api_recommendations_chat_returns_rag_grounded_answer(): void
    {
        $response = $this->postJson('/api/v1/recommendations/chat', [
            'question' => 'Bagaimana kebijakan DP 30% dan pelunasan di Temu Janji?',
            'budget' => 80000000,
            'guest_count' => 300,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => ['answer', 'sources', 'source'],
            ]);
    }
}
