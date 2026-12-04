<?php

namespace App\Traits;

use App\Services\CloudinaryService;
use Illuminate\Support\Str;

trait HasImageUrls
{
    use DeletesCloudinaryMedia;

    public function toArray(): array
    {
        $attributes = parent::toArray();

        // Only convert image paths when returning API responses.
        if (! request()->is('api/*')) {
            return $attributes;
        }

        foreach ($this->imageFields ?? [] as $field) {
            $attributes = $this->convertImageFieldToUrl(
                $attributes,
                $field
            );
        }

        return $attributes;
    }

    // private function convertImageFieldToUrl(
    //     array $attributes,
    //     string $field
    // ): array {
    //     // Simple field:
    //     // image => products/image.jpg
    //     if (! Str::contains($field, '.')) {
    //         if (! empty($attributes[$field])) {
    //             $attributes[$field] = $this->imageUrl(
    //                 $attributes[$field]
    //             );
    //         }

    //         return $attributes;
    //     }

    //     // Nested array field:
    //     // variants.*.image
    //     if (Str::contains($field, '.*.')) {
    //         [$parent, $nestedField] = explode('.', $field, 3);

    //         $items = data_get($attributes, $parent, []);

    //         foreach ($items as $index => $item) {
    //             $path = data_get($item, $nestedField);

    //             if (! filled($path)) {
    //                 continue;
    //             }

    //             data_set(
    //                 $items[$index],
    //                 $nestedField,
    //                 $this->imageUrl($path)
    //             );
    //         }

    //         data_set($attributes, $parent, $items);

    //         return $attributes;
    //     }

    //     // Normal nested field:
    //     // something.image
    //     $path = data_get($attributes, $field);

    //     if (filled($path)) {
    //         data_set(
    //             $attributes,
    //             $field,
    //             $this->imageUrl($path)
    //         );
    //     }

    //     return $attributes;
    // }

    private function convertImageFieldToUrl(
        array $attributes,
        string $field
    ): array {
        // Simple field: image or images
        if (! Str::contains($field, '.')) {
            $value = $attributes[$field] ?? null;

            if (is_array($value)) {
                $attributes[$field] = array_map(
                    fn ($path) => is_string($path) && filled($path)
                        ? $this->imageUrl($path)
                        : $path,
                    $value
                );

                return $attributes;
            }

            if (is_string($value) && filled($value)) {
                $attributes[$field] = $this->imageUrl($value);
            }

            return $attributes;
        }

        // Nested array field: variants.*.image
        if (Str::contains($field, '.*.')) {
            [$parent, $nestedField] = explode('.', $field, 3);

            $items = data_get($attributes, $parent, []);

            foreach ($items as $index => $item) {
                $path = data_get($item, $nestedField);

                if (is_array($path)) {
                    data_set(
                        $items[$index],
                        $nestedField,
                        array_map(
                            fn ($image) => is_string($image) && filled($image)
                                ? $this->imageUrl($image)
                                : $image,
                            $path
                        )
                    );

                    continue;
                }

                if (is_string($path) && filled($path)) {
                    data_set(
                        $items[$index],
                        $nestedField,
                        $this->imageUrl($path)
                    );
                }
            }

            data_set($attributes, $parent, $items);

            return $attributes;
        }

        // Normal nested field: something.image
        $path = data_get($attributes, $field);

        if (is_array($path)) {
            data_set(
                $attributes,
                $field,
                array_map(
                    fn ($image) => is_string($image) && filled($image)
                        ? $this->imageUrl($image)
                        : $image,
                    $path
                )
            );

            return $attributes;
        }

        if (is_string($path) && filled($path)) {
            data_set(
                $attributes,
                $field,
                $this->imageUrl($path)
            );
        }

        return $attributes;
    }

    private function imageUrl(string $path): string
    {
        // Don't convert an already complete URL.
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return app(CloudinaryService::class)->url($path);
    }
}
