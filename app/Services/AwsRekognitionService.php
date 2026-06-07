<?php

namespace App\Services;

use Aws\Rekognition\RekognitionClient;
use Illuminate\Support\Facades\Log;

class AwsRekognitionService
{
    protected RekognitionClient $client;
    protected string $collectionId;

    public function __construct()
    {
        $this->client = new RekognitionClient([
            'version' => 'latest',
            'region' => config('services.aws.region', 'ap-southeast-1'),
            'credentials' => [
                'key' => config('services.aws.key'),
                'secret' => config('services.aws.secret'),
            ],
        ]);
        $this->collectionId = config('services.aws.rekognition_collection', 'adssu-faces');
    }

    public function ensureCollection(): void
    {
        try {
            $this->client->createCollection([
                'CollectionId' => $this->collectionId,
            ]);
            Log::info('AWS Rekognition: Created collection ' . $this->collectionId);
        } catch (\Aws\Exception\AwsException $e) {
            if ($e->getAwsErrorCode() !== 'ResourceAlreadyExistsException') {
                Log::error('AWS Rekognition: Failed to create collection: ' . $e->getMessage());
                throw $e;
            }
        }
    }

    public function indexFace(string $imageBase64): ?string
    {
        $imageBytes = base64_decode($this->stripBase64Prefix($imageBase64));
        if ($imageBytes === false) {
            Log::error('AWS Rekognition: Failed to decode base64 image');
            return null;
        }

        try {
            $result = $this->client->indexFaces([
                'CollectionId' => $this->collectionId,
                'Image' => ['Bytes' => $imageBytes],
                'ExternalImageId' => 'user_' . uniqid(),
                'DetectionAttributes' => ['DEFAULT'],
            ]);

            $faceRecords = $result->get('FaceRecords');
            if (!empty($faceRecords)) {
                $faceId = $faceRecords[0]['Face']['FaceId'];
                Log::info('AWS Rekognition: Indexed face: ' . $faceId);
                return $faceId;
            }

            $unindexed = $result->get('UnindexedFaces');
            if (!empty($unindexed)) {
                $reason = $unindexed[0]['Reasons'][0] ?? 'Unknown';
                Log::warning('AWS Rekognition: Face not indexed. Reason: ' . $reason);
            }

            return null;
        } catch (\Aws\Exception\AwsException $e) {
            Log::error('AWS Rekognition: IndexFaces error: ' . $e->getMessage());
            return null;
        }
    }

    public function indexFaces(array $imagesBase64): array
    {
        $faceIds = [];
        foreach ($imagesBase64 as $image) {
            $faceId = $this->indexFace($image);
            if ($faceId) {
                $faceIds[] = $faceId;
            }
        }
        return $faceIds;
    }

    public function searchFace(string $imageBase64, float $threshold = 90.0): ?array
    {
        $imageBytes = base64_decode($this->stripBase64Prefix($imageBase64));
        if ($imageBytes === false) {
            Log::error('AWS Rekognition: Failed to decode base64 image');
            return null;
        }

        try {
            $result = $this->client->searchFacesByImage([
                'CollectionId' => $this->collectionId,
                'Image' => ['Bytes' => $imageBytes],
                'FaceMatchThreshold' => $threshold,
                'MaxFaces' => 1,
            ]);

            $matches = $result->get('FaceMatches');
            if (!empty($matches)) {
                $match = $matches[0];
                return [
                    'face_id' => $match['Face']['FaceId'],
                    'similarity' => $match['Similarity'],
                    'external_image_id' => $match['Face']['ExternalImageId'] ?? null,
                ];
            }

            return null;
        } catch (\Aws\Exception\AwsException $e) {
            Log::error('AWS Rekognition: SearchFacesByImage error: ' . $e->getMessage());
            return null;
        }
    }

    public function deleteFace(string $faceId): bool
    {
        try {
            $this->client->deleteFaces([
                'CollectionId' => $this->collectionId,
                'FaceIds' => [$faceId],
            ]);
            Log::info('AWS Rekognition: Deleted face: ' . $faceId);
            return true;
        } catch (\Aws\Exception\AwsException $e) {
            Log::error('AWS Rekognition: DeleteFaces error: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteFaces(array $faceIds): bool
    {
        if (empty($faceIds)) {
            return true;
        }
        try {
            $this->client->deleteFaces([
                'CollectionId' => $this->collectionId,
                'FaceIds' => $faceIds,
            ]);
            Log::info('AWS Rekognition: Deleted faces: ' . implode(', ', $faceIds));
            return true;
        } catch (\Aws\Exception\AwsException $e) {
            Log::error('AWS Rekognition: DeleteFaces error: ' . $e->getMessage());
            return false;
        }
    }

    protected function stripBase64Prefix(string $data): string
    {
        $pos = strpos($data, ',');
        return $pos !== false ? substr($data, $pos + 1) : $data;
    }
}
