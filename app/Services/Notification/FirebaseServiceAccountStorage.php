<?php

namespace App\Services\Notification;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class FirebaseServiceAccountStorage
{
    public function encryptUploadedFile(string $path): void
    {
        $disk = Storage::disk('local');
        $contents = $disk->get($path);
        $decoded = json_decode($contents, true);

        if (! is_array($decoded) || ! filled($decoded['client_email'] ?? null) || ! filled($decoded['private_key'] ?? null)) {
            throw new RuntimeException('The Firebase service-account JSON is invalid.');
        }

        $disk->put($path, Crypt::encryptString($contents));
    }

    public function read(string $path): string
    {
        $contents = Storage::disk('local')->get($path);

        if (! is_string($contents)) {
            throw new RuntimeException("Firebase service-account file [{$path}] could not be read from storage.");
        }

        try {
            return Crypt::decryptString($contents);
        } catch (DecryptException) {
            // Files uploaded before encryption was added are still valid JSON.
            return $contents;
        }
    }
}
