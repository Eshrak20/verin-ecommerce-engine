<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class CloudinaryService
{
    public function upload(UploadedFile $file, ?string $folder = null): string
    {
        $timestamp = now()->timestamp;
        $parameters = ['timestamp' => $timestamp];

        if (filled($folder)) {
            $parameters['folder'] = trim($folder, '/');
        }

        $stream = fopen($file->getRealPath(), 'r');

        if ($stream === false) {
            throw new RuntimeException('The uploaded file could not be opened.');
        }

        try {
            $response = Http::timeout(120)
                ->asMultipart()
                ->attach('file', $stream, $file->getClientOriginalName())
                ->post($this->uploadEndpoint(), [
                    ...$parameters,
                    'api_key' => $this->apiKey(),
                    'signature' => $this->signature($parameters),
                ]);
        } finally {
            fclose($stream);
        }

        if ($response->failed() || ! is_string($response->json('secure_url'))) {
            $message = $response->json('error.message')
                ?? $response->body()
                ?: 'Unknown Cloudinary error.';

            Log::error('Cloudinary upload failed.', [
                'status' => $response->status(),
                'response' => $response->json() ?? $response->body(),
            ]);

            throw new RuntimeException("Cloudinary upload failed: {$message}");
        }

        return $response->json('secure_url');
    }

    public function store(UploadedFile $file, string $folder): string
    {
        if (app()->environment('testing')) {
            return $file->store($folder, 'public');
        }

        return $this->upload($file, $folder);
    }

    /**
     * @param  string|array<int, string>  $files
     */
    public function delete(string|array $files): void
    {
        foreach (array_filter((array) $files) as $file) {
            if (! Str::startsWith($file, ['http://', 'https://'])) {
                Storage::disk('public')->delete($file);

                continue;
            }

            $this->deleteRemoteFile($file);
        }
    }

    public function url(string $path): string
    {
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    public function deleteUploadedFile(string $file): void
    {
        $this->delete($file);
    }

    private function deleteRemoteFile(string $url): void
    {
        $parts = parse_url($url);
        $path = $parts['path'] ?? '';
        $uploadPosition = strpos($path, '/upload/');

        if ($uploadPosition === false) {
            return;
        }

        $publicId = ltrim(substr($path, $uploadPosition + 8), '/');
        $publicId = preg_replace('#^v\d+/#', '', $publicId) ?? $publicId;
        $publicId = pathinfo($publicId, PATHINFO_DIRNAME).'/'.pathinfo($publicId, PATHINFO_FILENAME);
        $publicId = ltrim($publicId, './');
        $timestamp = now()->timestamp;
        $parameters = ['public_id' => $publicId, 'timestamp' => $timestamp];

        $response = Http::asForm()->post($this->resourceEndpoint($url), [
            ...$parameters,
            'api_key' => $this->apiKey(),
            'signature' => $this->signature($parameters),
        ]);

        if ($response->failed()) {
            $message = $response->json('error.message')
                ?? $response->body()
                ?: 'Unknown Cloudinary deletion error.';

            Log::error('Cloudinary deletion failed.', [
                'status' => $response->status(),
                'response' => $response->json() ?? $response->body(),
            ]);

            throw new RuntimeException("Cloudinary deletion failed: {$message}");
        }
    }

    private function uploadEndpoint(): string
    {
        return sprintf(
            'https://api.cloudinary.com/v1_1/%s/auto/upload',
            $this->cloudName(),
        );
    }

    private function resourceEndpoint(string $url): string
    {
        $resourceType = str_contains($url, '/video/upload/') ? 'video' : 'image';

        return sprintf(
            'https://api.cloudinary.com/v1_1/%s/%s/destroy',
            $this->cloudName(),
            $resourceType,
        );
    }

    /** @param array<string, int|string> $parameters */
    private function signature(array $parameters): string
    {
        ksort($parameters);

        $stringToSign = collect($parameters)
            ->map(
                fn (int|string $value, string $key): string => $key.'='.str_replace('&', '%26', (string) $value),
            )
            ->implode('&');

        return sha1($stringToSign.$this->apiSecret());
    }

    private function cloudName(): string
    {
        return $this->requiredConfig('cloud_name');
    }

    private function apiKey(): string
    {
        return $this->requiredConfig('api_key');
    }

    private function apiSecret(): string
    {
        return $this->requiredConfig('api_secret');
    }

    private function requiredConfig(string $key): string
    {
        $value = config("cloudinary.{$key}");

        if (! is_string($value) || $value === '') {
            throw new RuntimeException("Cloudinary {$key} is not configured.");
        }

        return $value;
    }
}
