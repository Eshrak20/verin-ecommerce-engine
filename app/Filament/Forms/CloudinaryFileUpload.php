<?php

namespace App\Filament\Forms;

use App\Services\CloudinaryService;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CloudinaryFileUpload
{
    public static function make(string $name): FileUpload
    {
        return FileUpload::make($name)
            ->fetchFileInformation(false)
            ->getUploadedFileUsing(static function (BaseFileUpload $component, string $file, string|array|null $storedFileNames): ?array {
                if (Str::startsWith($file, ['http://', 'https://'])) {
                    return [
                        'name' => is_array($storedFileNames) ? ($storedFileNames[$file] ?? basename($file)) : ($storedFileNames ?? basename($file)),
                        'size' => 0,
                        'type' => null,
                        'url' => $file,
                    ];
                }

                return $component->getUploadedFile($file, $storedFileNames);
            })
            ->saveUploadedFileUsing(static function (BaseFileUpload $component, TemporaryUploadedFile $file): ?string {
                return app(CloudinaryService::class)->upload($file, $component->getDirectory());
            })
            ->deleteUploadedFileUsing(static function (string $file): void {
                app(CloudinaryService::class)->deleteUploadedFile($file);
            });
    }
}
