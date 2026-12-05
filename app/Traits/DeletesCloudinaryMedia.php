<?php

namespace App\Traits;

use App\Services\CloudinaryService;
use Illuminate\Support\Arr;

trait DeletesCloudinaryMedia
{
    protected static function bootDeletesCloudinaryMedia(): void
    {
        static::deleting(function (object $model): void {
            if (method_exists($model, 'isForceDeleting') && ! $model->isForceDeleting()) {
                return;
            }

            $files = [];

            foreach ($model->imageFields ?? [] as $field) {
                $segments = explode('.', $field);
                $root = array_shift($segments);
                $value = $model->getAttribute($root);

                if ($segments !== []) {
                    $value = data_get([$root => $value], $field);
                }

                $files = [
                    ...$files,
                    ...Arr::flatten(Arr::wrap($value)),
                ];
            }

            app(CloudinaryService::class)->delete(
                array_values(array_filter($files, 'is_string')),
            );
        });
    }
}
