<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FaceRecognitionService
{
    protected ?string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.huggingface.api_key');
    }

    public function getEmbedding(string $base64Image): ?array
    {
        if (!$this->apiKey) {
            Log::error('HF_API_KEY not set');
            return null;
        }

        $imageBinary = base64_decode($base64Image);
        $url = 'https://api-inference.huggingface.co/models/openai/clip-vit-base-patch32';

        try {
            $response = Http::timeout(60)->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
            ])->withBody($imageBinary, 'application/octet-stream')
              ->post($url . '?wait_for_model=true');

            if ($response->status() === 503) {
                Log::info('HF model loading, retrying with wait...');
                $response = Http::timeout(60)->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                ])->withBody($imageBinary, 'application/octet-stream')
                  ->post($url . '?wait_for_model=true');
            }

            if (!$response->successful()) {
                Log::error('HF API failed', ['status' => $response->status(), 'body' => substr($response->body(), 0, 500)]);
                return null;
            }

            $data = $response->json();
            Log::info('HF response type: ' . gettype($data) . ' ' . (is_array($data) ? 'count=' . count($data) : ''));

            if (!is_array($data) || empty($data)) {
                return null;
            }

            if (isset($data[0]) && is_array($data[0]) && isset($data[0][0]) && is_array($data[0][0])) {
                return $this->meanPool($data[0]);
            }

            if (isset($data[0]) && is_array($data[0]) && is_numeric($data[0][0] ?? null)) {
                if (isset($data[1]) && is_array($data[1])) {
                    return $this->meanPool($data);
                }
                return $data[0];
            }

            if (is_numeric($data[0] ?? null)) {
                return $data;
            }

            return $data;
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
        if (empty($embeddings) || !is_array($embeddings[0])) {
            return $embeddings;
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
