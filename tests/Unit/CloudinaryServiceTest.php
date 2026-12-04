<?php

namespace Tests\Unit;

use App\Services\CloudinaryService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CloudinaryServiceTest extends TestCase
{
    public function test_it_uploads_files_to_cloudinary_and_returns_the_secure_url(): void
    {
        config([
            'cloudinary.cloud_name' => 'demo-cloud',
            'cloudinary.api_key' => 'demo-key',
            'cloudinary.api_secret' => 'demo-secret',
        ]);

        Http::fake([
            'https://api.cloudinary.com/*' => Http::response([
                'secure_url' => 'https://res.cloudinary.com/demo/image/upload/v1/catalog/photo.jpg',
            ]),
        ]);

        $url = app(CloudinaryService::class)->upload(
            UploadedFile::fake()->image('photo.jpg'),
            'catalog',
        );

        $this->assertSame(
            'https://res.cloudinary.com/demo/image/upload/v1/catalog/photo.jpg',
            $url,
        );

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://api.cloudinary.com/v1_1/demo-cloud/auto/upload'
                && $request->method() === 'POST';
        });
    }

    public function test_it_keeps_existing_cloudinary_urls_unchanged(): void
    {
        $url = 'https://res.cloudinary.com/demo/image/upload/photo.jpg';

        $this->assertSame($url, (new CloudinaryService)->url($url));
    }

    public function test_it_reports_cloudinarys_actual_upload_error(): void
    {
        config([
            'cloudinary.cloud_name' => 'demo-cloud',
            'cloudinary.api_key' => 'demo-key',
            'cloudinary.api_secret' => 'demo-secret',
        ]);

        Http::fake([
            'https://api.cloudinary.com/*' => Http::response([
                'error' => ['message' => 'Invalid Signature'],
            ], 401),
        ]);

        $this->expectExceptionMessage('Cloudinary upload failed: Invalid Signature');

        (new CloudinaryService)->upload(UploadedFile::fake()->image('photo.jpg'));
    }
}
