<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Database\Seeder;

class ProductReviewSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->each(function (Product $product): void {
            ProductReview::factory()->count(3)->for($product)->approved()->create();
        });
    }
}
