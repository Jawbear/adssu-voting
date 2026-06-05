<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class FaceRecognitionService
{
    public function compareEmbeddings(?string $storedJson, array $currentEmbedding, float $threshold = 0.85): bool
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
