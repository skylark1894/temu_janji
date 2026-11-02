<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LlmService
{
    protected string $apiKey;
    protected string $model;
    protected string $provider;

    public function __construct()
    {
        $this->apiKey = config('services.llm.api_key', '');
        $this->model = config('services.llm.model', 'gemini-1.5-flash');
        $this->provider = config('services.llm.provider', 'gemini');
    }

    /**
     * Extract structured preferences from free text (FR-14, FR-15).
     */
    public function extractPreferences(string $rawText, array $fallbackData = []): array
    {
        if (empty(trim($rawText)) || empty($this->apiKey)) {
            return $this->fallbackExtraction($rawText, $fallbackData);
        }

        try {
            $prompt = <<<EOT
Kamu adalah Wedding Planner AI untuk platform Temu Janji.
Tugas: Ekstrak preferensi pernikahan dari teks berikut menjadi format JSON valid murni tanpa markdown fence.
Skema JSON:
{
  "theme": "string (misal Rustic, Modern, Tradisional, Minimalist)",
  "venue_type": "string (misal Outdoor Garden, Ballroom, Semi-outdoor)",
  "tone": "string (misal intimate, megah, hangat, elegan)",
  "special_requests": ["string"],
  "priority_categories": ["venue", "catering", "decor", "photo", "attire", "music"]
}

Teks Pengguna: "{$rawText}"
EOT;

            $response = $this->callLlm($prompt);
            $parsed = json_decode($response, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($parsed)) {
                return $parsed;
            }
        } catch (\Throwable $e) {
            Log::warning('LLM Preference Extraction Error: ' . $e->getMessage());
        }

        return $this->fallbackExtraction($rawText, $fallbackData);
    }

    /**
     * Generate narrative explanation for optimized package (FR-19).
     */
    public function generatePackageExplanation(array $tierData, int $budget, array $preferences = []): string
    {
        $tierName = $tierData['name'] ?? 'Paket Pilihan';
        $totalPrice = number_format($tierData['total_price'] ?? 0, 0, ',', '.');
        $remaining = number_format($tierData['remaining_budget'] ?? 0, 0, ',', '.');
        $usage = $tierData['usage_percent'] ?? 0;

        if (!empty($this->apiKey)) {
            try {
                $prompt = "Buat narasi profesional 2 kalimat mengapa {$tierName} (Total: Rp {$totalPrice}, Sisa Budget: Rp {$remaining}, {$usage}% budget) ideal untuk calon pengantin. Tekankan kepatuhan anggaran dan kualitas vendor.";
                $res = $this->callLlm($prompt);
                if (!empty(trim($res))) {
                    return trim($res);
                }
            } catch (\Throwable $e) {
                Log::warning('LLM Explanation Error: ' . $e->getMessage());
            }
        }

        return match ($tierData['tier_key'] ?? '') {
            'hemat' => "Kombinasi cerdas dengan total Rp {$totalPrice} yang menyisakan cadangan dana Rp {$remaining} (penggunaan {$usage}%). Cocok untuk Anda yang mengutamakan esensi momen dan dana darurat.",
            'premium' => "Kurasi eksklusif berstandar bintang lima dengan total Rp {$totalPrice} (penggunaan {$usage}%). Memaksimalkan kenyamanan VIP tamu Anda tanpa melampaui batasan anggaran.",
            default => "Kurasi paling seimbang dengan total Rp {$totalPrice} dan sisa anggaran Rp {$remaining}. Harmoni sempurna antara kemewahan hidangan, estetika dekorasi, dan kenyamanan venue.",
        };
    }

    protected function fallbackExtraction(string $rawText, array $fallbackData): array
    {
        $lower = strtolower($rawText);
        $theme = 'Rustic';
        if (str_contains($lower, 'modern')) $theme = 'Modern';
        elseif (str_contains($lower, 'adat') || str_contains($lower, 'tradisional')) $theme = 'Tradisional';
        elseif (str_contains($lower, 'garden') || str_contains($lower, 'outdoor')) $theme = 'Outdoor Garden';

        return [
            'theme' => $theme,
            'venue_type' => str_contains($lower, 'indoor') || str_contains($lower, 'ballroom') ? 'Ballroom' : 'Outdoor Garden',
            'tone' => str_contains($lower, 'intimate') ? 'intimate' : 'elegan',
            'special_requests' => array_filter([
                str_contains($lower, 'live') ? 'Live music' : null,
                str_contains($lower, 'drone') ? 'Drone cinematic' : null,
            ]),
            'priority_categories' => ['venue', 'katering', 'dekorasi'],
        ];
    }

    protected function callLlm(string $prompt): string
    {
        // Placeholder for Gemini / OpenAI HTTP call
        return '';
    }
}

