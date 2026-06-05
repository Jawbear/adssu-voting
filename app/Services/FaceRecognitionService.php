<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class FaceRecognitionService
{
    public function compareEmbeddings(?string $storedJson, array $currentEmbedding, float $threshold = 0.92): bool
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

    public function generateEmbedding(string $imageBase64, int $size = 32): array
    {
        if (!extension_loaded('gd') || $size < 8 || $size > 64) {
            return [];
        }

        $decoded = base64_decode(substr($imageBase64, strpos($imageBase64, ',') + 1));
        if ($decoded === false) return [];

        $src = @imagecreatefromstring($decoded);
        if (!$src) return [];

        $thumb = imagecreatetruecolor($size, $size);
        imagecopyresampled($thumb, $src, 0, 0, 0, 0, $size, $size, imagesx($src), imagesy($src));

        $embedding = [];
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                $rgb = imagecolorat($thumb, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $embedding[] = $r * 0.299 + $g * 0.587 + $b * 0.114;
            }
        }

        imagedestroy($src);
        imagedestroy($thumb);

        return $embedding;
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
