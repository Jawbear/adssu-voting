<?php

namespace App\Services;

use GuzzleHttp\Client;

class HuggingFaceService
{
    protected Client $client;
    protected ?string $apiKey;
    protected string $model;

    public function __construct()
    {
        $this->client = new Client(['timeout' => 15]);
        $this->apiKey = config('services.huggingface.api_key');
        $this->model = 'deepinsight/insightface';
    }

    public function getEmbedding(string $imageBase64): ?array
    {
        $decoded = base64_decode(substr($imageBase64, strpos($imageBase64, ',') + 1));
        if ($decoded === false) return null;

        $headers = ['Content-Type' => 'application/octet-stream'];
        if ($this->apiKey) {
            $headers['Authorization'] = 'Bearer ' . $this->apiKey;
        }

        try {
            $response = $this->client->post(
                "https://api-inference.huggingface.co/models/{$this->model}",
                ['headers' => $headers, 'body' => $decoded]
            );

            $result = json_decode($response->getBody(), true);

            if (is_array($result) && isset($result[0]['embedding'])) {
                return $result[0]['embedding'];
            }

            if (is_array($result) && isset($result['error']) && str_contains($result['error'], 'loading')) {
                $wait = isset($result['estimated_time']) ? (int) ceil($result['estimated_time']) : 20;
                sleep(min($wait, 20));
                return $this->getEmbedding($imageBase64);
            }

            return null;
        } catch (\Exception $e) {
            \Log::warning('HuggingFace API error: ' . $e->getMessage());
            return null;
        }
    }
}
