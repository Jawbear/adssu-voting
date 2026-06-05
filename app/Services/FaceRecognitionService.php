<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FaceRecognitionService
{
    protected ?string $apiKey;
    protected string $model;

    public function __construct()
    {
        $this->apiKey = config('services.huggingface.api_key');
        $this->model = config('services.huggingface.model', 'openai/clip-vit-base-patch32');
    }

    public function getEmbedding(string $base64Image): ?array
    {
        if (!$this->apiKey) {
            Log::error('HF_API_KEY not set in environment');
            return null;
        }

        try {
            $url = "https://api-inference.huggingface.co/models/{$this->model}";
            $payload = ['inputs' => $base64Image];

            $response = Http::timeout(30)->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($url, $payload);

            if ($response->status() === 503) {
                Log::info('HF model loading, retrying...');
                sleep(3);
                $response = Http::timeout(30)->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->post($url, $payload);
            }

            if (!$response->successful()) {
                Log::error('HF API Error: status=' . $response->status() . ' body=' . $response->body());
                return null;
            }

            $data = $response->json();

            if (!is_array($data) || empty($data)) {
                Log::error('HF API returned empty response');
                return null;
            }

            $embeddings = $data;
            if (isset($data[0]) && is_array($data[0]) && is_numeric($data[0][0] ?? null)) {
                $embeddings = $data;
            } elseif (isset($data[0][0]) && is_array($data[0][0]) && isset($data[0][0][0]) && is_numeric($data[0][0][0])) {
                $embeddings = $data[0];
            } elseif (isset($data['embedding']) && is_array($data['embedding'])) {
                $embeddings = $data['embedding'];
            }

            $pooled = $this->meanPool($embeddings);
            return $pooled;
        } catch (\Exception $e) {
            Log::error('HF API Exception: ' . $e->getMessage());
            return null;
        }
    }

    public function compareEmbeddings(?string $storedJson, array $currentEmbedding, float $threshold = 0.5): bool
    {
        if (!$storedJson || empty($currentEmbedding)) {
            return false;
        }

        $stored = json_decode($storedJson, true);
        if (!is_array($stored) || empty($stored)) {
            return false;
        }

        $similarity = $this->cosineSimilarity($stored, $currentEmbedding);
        Log::info('Face similarity: ' . round($similarity, 4));
        return $similarity >= $threshold;
    }

    protected function meanPool(array $embeddings): array
    {
        if (empty($embeddings)) {
            return [];
        }

        if (!is_array($embeddings[0])) {
            return array_values($embeddings);
        }

        $dim = count($embeddings[0]);
        $pooled = array_fill(0, $dim, 0.0);
        $count = count($embeddings);

        foreach ($embeddings as $vector) {
            for ($i = 0; $i < $dim; $i++) {
                $pooled[$i] += $vector[$i] ?? 0;
            }
        }

        for ($i = 0; $i < $dim; $i++) {
            $pooled[$i] /= $count;
        }

        return $pooled;
    }

    protected function cosineSimilarity(array $a, array $b): float
    {
        $dot = 0;
        $normA = 0;
        $normB = 0;

        $len = min(count($a), count($b));
        for ($i = 0; $i < $len; $i++) {
            $dot += $a[$i] * $b[$i];
            $normA += $a[$i] ** 2;
            $normB += $b[$i] ** 2;
        }

        $denom = sqrt($normA) * sqrt($normB);
        return $denom === 0.0 ? 0.0 : $dot / $denom;
    }
}
