<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductView;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePersonalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_details_are_recorded_as_recently_viewed(): void
    {
        $user = User::factory()->create();
        $product = $this->product('viewed-product');
        Variant::query()->create([
            'product_id' => $product->id,
            'sku' => 'VIEWED-001',
            'price' => 100,
        ]);

        $this->actingAs($user)
            ->getJson("/api/v1/products/{$product->slug}")
            ->assertOk();

        $this->assertDatabaseHas('product_views', [
            'product_id' => $product->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_home_returns_best_sale_fallback_when_there_are_no_sales(): void
    {
        $product = $this->product('fallback-product');
        Variant::query()->create([
            'product_id' => $product->id,
            'sku' => 'FALLBACK-001',
            'price' => 100,
        ]);

        $this->getJson('/api/v1/home')
            ->assertOk()
            ->assertJsonStructure(['data' => [
                'recently_viewed',
                'recommendations',
                'best_sale',
            ]])
            ->assertJsonPath('data.best_sale.0.id', $product->id);
    }

    public function test_guest_history_is_merged_when_the_guest_logs_in(): void
    {
        $user = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'password',
        ]);
        $product = $this->product('merged-product');
        $visitorId = 'visitor-to-merge';

        ProductView::query()->create([
            'product_id' => $product->id,
            'visitor_id' => $visitorId,
            'viewed_at' => now()->subMinute(),
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ], [
            'X-Visitor-ID' => $visitorId,
        ])->assertOk();

        $this->assertDatabaseHas('product_views', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'visitor_id' => null,
        ]);

        $this->assertDatabaseMissing('product_views', [
            'product_id' => $product->id,
            'visitor_id' => $visitorId,
        ]);
    }

    private function product(string $slug): Product
    {
        $category = Category::query()->create([
            'name' => fake()->unique()->words(2, true),
            'slug' => fake()->unique()->slug(),
        ]);

        return Product::query()->create([
            'name' => 'Viewed product',
            'slug' => $slug,
            'category_id' => $category->id,
            'is_active' => true,
        ]);
    }
}
