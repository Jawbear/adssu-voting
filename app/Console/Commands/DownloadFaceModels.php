<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DownloadFaceModels extends Command
{
    protected $signature = 'face:download-models';
    protected $description = 'Download face-api.js library and model files';

    protected array $files = [
        'js/face-api.js' => 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1/dist/face-api.js',
        'models/tiny_face_detector_model-weights_manifest.json' => 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1/model/tiny_face_detector_model-weights_manifest.json',
        'models/tiny_face_detector_model.bin' => 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1/model/tiny_face_detector_model.bin',
        'models/face_landmark_68_model-weights_manifest.json' => 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1/model/face_landmark_68_model-weights_manifest.json',
        'models/face_landmark_68_model.bin' => 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1/model/face_landmark_68_model.bin',
        'models/face_recognition_model-weights_manifest.json' => 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1/model/face_recognition_model-weights_manifest.json',
        'models/face_recognition_model.bin' => 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1/model/face_recognition_model.bin',
    ];

    public function handle()
    {
        $publicPath = public_path();

        foreach ($this->files as $relative => $url) {
            $target = $publicPath . '/' . $relative;
            $dir = dirname($target);

            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            if (file_exists($target) && filesize($target) > 100) {
                $this->info("SKIP {$relative} (already exists)");
                continue;
            }

            $this->info("Downloading {$relative}...");
            try {
                $ctx = stream_context_create([
                    'http' => [
                        'timeout' => 120,
                        'user_agent' => 'ADSSU-Voting/1.0',
                        'follow_location' => true,
                    ],
                    'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
                ]);
                $content = file_get_contents($url, false, $ctx);
                if ($content === false) {
                    $this->error("Failed to download {$url}");
                    continue;
                }
                file_put_contents($target, $content);
                $size = round(filesize($target) / 1024);
                $this->info("OK {$relative} ({$size} KB)");
            } catch (\Exception $e) {
                $this->error("Error downloading {$relative}: {$e->getMessage()}");
            }
        }

        $this->info('Done!');
    }
}
