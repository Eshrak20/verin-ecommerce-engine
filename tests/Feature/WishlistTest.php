<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use DatabaseMigrations;

    #[DataProvider('wishlistEndpoints')]
    public function test_guest_cannot_access_wishlist(string $method, string $path): void
    {
        $this->call($method, $path, [], [], [], ['HTTP_API_TOKEN' => config('services.api.token')])
            ->assertUnauthorized()->assertJsonPath('message', 'Unauthenticated.');

        $this->assertDatabaseCount('wishlists', 0);
    }

    public static function wishlistEndpoints(): array
    {
        return [
            'list' => ['GET', '/api/v1/wishlist'],
            'count' => ['GET', '/api/v1/wishlist/count'],
            'status' => ['GET', '/api/v1/products/example/wishlist'],
            'add' => ['POST', '/api/v1/products/example/wishlist'],
            'remove' => ['DELETE', '/api/v1/products/example/wishlist'],
            'clear' => ['DELETE', '/api/v1/wishlist'],
        ];
    }

    public function test_user_can_add_product_and_duplicate_add_is_idempotent(): void
    {
        $product = $this->product();
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->withToken($user->createToken('customer')->plainTextToken);

        $this->postJson("/api/v1/products/{$product->slug}/wishlist", ['user_id' => $other->id], $this->headers())
            ->assertCreated()->assertJsonPath('data.is_wishlisted', true)->assertJsonPath('data.total_wishlist', 1);
        $originalTimestamp = $user->wishlistProducts()->sole()->pivot->created_at->toISOString();
        $this->postJson("/api/v1/products/{$product->slug}/wishlist", [], $this->headers())
            ->assertOk()->assertJsonPath('message', 'Product is already in your wishlist.')
            ->assertJsonPath('data.total_wishlist', 1);

        $this->assertDatabaseCount('wishlists', 1);
        $this->assertDatabaseHas('wishlists', ['user_id' => $user->id, 'product_id' => $product->id]);
        $this->assertSame($originalTimestamp, $user->wishlistProducts()->sole()->pivot->created_at->toISOString());
    }

    public function test_wishlist_unique_constraint_prevents_duplicate_entries(): void
    {
        $product = $this->product();
        $user = User::factory()->create();
        $user->wishlistProducts()->attach($product->id);

        $this->expectException(UniqueConstraintViolationException::class);

        $user->wishlistProducts()->attach($product->id);
    }

    public function test_wishlist_list_is_paginated_newest_first_and_only_contains_current_users_products(): void
    {
        $this->travelTo('2026-10-18 12:00:00');
        $user = User::factory()->create();
        $other = User::factory()->create();
        $first = $this->product();
        $second = $this->product();
        $hidden = $this->product();
        $user->wishlistProducts()->attach([$first->id, $second->id]);
        $other->wishlistProducts()->attach($hidden->id);
        $second->variants()->create([
            'sku' => 'DISABLED-SKU', 'price' => 10, 'status' => false,
        ]);
        $second->variants()->create([
            'sku' => 'WISHLIST-SKU', 'price' => 1200, 'sale_price' => 1000,
            'images' => ['products/laptop.jpg', 'https://images.example.com/laptop.jpg'],
        ]);
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/wishlist?per_page=1', $this->headers())
            ->assertOk()->assertJsonCount(1, 'data.products')
            ->assertJsonPath('data.products.0.id', $second->id)
            ->assertJsonPath('data.products.0.variant.sale_price', 1000)
            ->assertJsonPath('data.products.0.variant.images.0', Storage::disk('public')->url('products/laptop.jpg'))
            ->assertJsonPath('data.products.0.variant.images.1', 'https://images.example.com/laptop.jpg')
            ->assertJsonPath('data.products.0.is_wishlisted', true)
            ->assertJsonPath('data.products.0.is_available', true)
            ->assertJsonPath('data.products.0.wishlisted_at', now()->toISOString())
            ->assertJsonPath('data.total_wishlist', 2)
            ->assertJsonPath('data.pagination.total', 2)
            ->assertJsonPath('data.pagination.last_page', 2);
        $this->getJson('/api/v1/wishlist?per_page=1&page=2', $this->headers())
            ->assertJsonPath('data.products.0.id', $first->id)
            ->assertJsonPath('data.products.0.is_available', false);
        $this->getJson('/api/v1/wishlist/count', $this->headers())->assertOk()->assertJsonPath('data.total_wishlist', 2)->assertJsonPath('message', 'You have 2 products in your wishlist.');
    }

    public function test_status_is_scoped_to_current_user_and_changes_after_add_and_remove(): void
    {
        $product = $this->product();
        $user = User::factory()->create();
        $other = User::factory()->create();
        $other->wishlistProducts()->attach($product->id);
        Sanctum::actingAs($user);

        $this->getJson("/api/v1/products/{$product->slug}/wishlist", $this->headers())
            ->assertOk()->assertJsonPath('data.is_wishlisted', false);
        $this->postJson("/api/v1/products/{$product->slug}/wishlist", [], $this->headers())->assertCreated();
        $this->getJson("/api/v1/products/{$product->slug}/wishlist", $this->headers())
            ->assertJsonPath('data.is_wishlisted', true);
        $this->deleteJson("/api/v1/products/{$product->slug}/wishlist", [], $this->headers())
            ->assertOk()->assertJsonPath('data.is_wishlisted', false)->assertJsonPath('data.total_wishlist', 0);
        $this->deleteJson("/api/v1/products/{$product->slug}/wishlist", [], $this->headers())
            ->assertOk()->assertJsonPath('data.is_wishlisted', false);
        $this->getJson("/api/v1/products/{$product->slug}/wishlist", $this->headers())
            ->assertJsonPath('data.is_wishlisted', false);

        $this->assertDatabaseMissing('wishlists', ['user_id' => $user->id, 'product_id' => $product->id]);
        $this->assertDatabaseHas('wishlists', ['user_id' => $other->id, 'product_id' => $product->id]);
    }

    public function test_clear_wishlist_only_removes_current_users_entries_and_can_be_repeated(): void
    {
        $product = $this->product();
        $user = User::factory()->create();
        $other = User::factory()->create();
        $user->wishlistProducts()->attach($product->id);
        $other->wishlistProducts()->attach($product->id);
        Sanctum::actingAs($user);

        $this->deleteJson('/api/v1/wishlist', [], $this->headers())
            ->assertOk()->assertJsonPath('data.removed_count', 1)->assertJsonPath('data.total_wishlist', 0);
        $this->deleteJson('/api/v1/wishlist', [], $this->headers())
            ->assertOk()->assertJsonPath('data.removed_count', 0);

        $this->assertDatabaseCount('wishlists', 1);
        $this->assertDatabaseHas('wishlists', ['user_id' => $other->id, 'product_id' => $product->id]);
    }

    public function test_inactive_product_cannot_be_added_but_saved_inactive_products_can_be_removed(): void
    {
        $product = $this->product();
        $user = User::factory()->create();
        $user->wishlistProducts()->attach($product->id);
        $product->update(['is_active' => false]);
        Sanctum::actingAs($user);

        $this->postJson("/api/v1/products/{$product->slug}/wishlist", [], $this->headers())
            ->assertNotFound()->assertJsonPath('message', 'Product not found.');
        $this->getJson('/api/v1/wishlist', $this->headers())
            ->assertOk()->assertJsonPath('data.products.0.is_active', false)
            ->assertJsonPath('data.products.0.is_available', false);
        $this->deleteJson("/api/v1/products/{$product->slug}/wishlist", [], $this->headers())->assertOk();

        $this->assertDatabaseCount('wishlists', 0);
    }

    public function test_missing_product_returns_clear_404_for_add_status_and_remove(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/products/missing/wishlist', [], $this->headers())
            ->assertNotFound()->assertJsonPath('message', 'Product not found.');
        $this->getJson('/api/v1/products/missing/wishlist', $this->headers())
            ->assertNotFound()->assertJsonPath('message', 'Product not found.');
        $this->deleteJson('/api/v1/products/missing/wishlist', [], $this->headers())
            ->assertNotFound()->assertJsonPath('message', 'Product not found.');

        $this->assertDatabaseCount('wishlists', 0);
    }

    public function test_empty_wishlist_and_count_are_returned_without_errors(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/wishlist', $this->headers())
            ->assertOk()->assertJsonPath('data.products', [])->assertJsonPath('data.total_wishlist', 0);
        $this->getJson('/api/v1/wishlist/count', $this->headers())
            ->assertOk()->assertJsonPath('data.total_wishlist', 0);
    }

    public function test_invalid_pagination_returns_formatted_422_errors(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/wishlist?page=0&per_page=101', $this->headers())
            ->assertUnprocessable()->assertJsonPath('success', false)
            ->assertJsonStructure(['data' => ['errors' => ['page', 'per_page']]]);
    }

    public function test_deleting_a_product_removes_it_from_wishlists(): void
    {
        $product = $this->product();
        $user = User::factory()->create();
        $user->wishlistProducts()->attach($product->id);

        $product->delete();
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/wishlist/count', $this->headers())->assertJsonPath('data.total_wishlist', 0);
        $this->assertDatabaseCount('wishlists', 0);
    }

    public function test_invalid_token_is_rejected(): void
    {
        $this->withToken('invalid-token')->getJson('/api/v1/wishlist', $this->headers())
            ->assertUnauthorized()->assertJsonPath('code', 401);
    }

    public function test_api_token_is_required(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/wishlist')->assertUnauthorized();
    }

    public function test_messages_describe_wishlist_status_and_modification_outcomes(): void
    {
        $product = $this->product();
        Sanctum::actingAs(User::factory()->create());
        $path = "/api/v1/products/{$product->slug}/wishlist";

        $this->getJson($path, $this->headers())
            ->assertJsonPath('message', 'Product is not in your wishlist.');
        $this->postJson($path, [], $this->headers())
            ->assertJsonPath('message', 'Product added to your wishlist.');
        $this->postJson($path, [], $this->headers())
            ->assertJsonPath('message', 'Product is already in your wishlist.');
        $this->getJson($path, $this->headers())
            ->assertJsonPath('message', 'Product is in your wishlist.');
        $this->getJson('/api/v1/wishlist/count', $this->headers())
            ->assertJsonPath('message', 'You have 1 product in your wishlist.');
        $this->deleteJson($path, [], $this->headers())
            ->assertJsonPath('message', 'Product removed from your wishlist.');
        $this->deleteJson($path, [], $this->headers())
            ->assertJsonPath('message', 'Product is not in your wishlist.');
        $this->deleteJson('/api/v1/wishlist', [], $this->headers())
            ->assertJsonPath('message', 'Your wishlist is already empty.');
        $this->getJson('/api/v1/wishlist', $this->headers())
            ->assertJsonPath('message', 'Your wishlist is empty.');
        $this->getJson('/api/v1/wishlist/count', $this->headers())
            ->assertJsonPath('message', 'Your wishlist is empty.');
        $this->postJson($path, [], $this->headers())->assertCreated();
        $this->deleteJson('/api/v1/wishlist', [], $this->headers())
            ->assertJsonPath('message', 'Your wishlist has been cleared.');
    }

    public function test_empty_page_message_does_not_claim_the_whole_wishlist_is_empty(): void
    {
        $user = User::factory()->create();
        $user->wishlistProducts()->attach($this->product()->id);
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/wishlist?page=2&per_page=1', $this->headers())
            ->assertOk()->assertJsonPath('message', 'No wishlist products found on this page.')
            ->assertJsonPath('data.total_wishlist', 1)->assertJsonCount(0, 'data.products');
    }

    public function test_pagination_errors_include_actionable_messages(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/wishlist?page=0&per_page=101', $this->headers())
            ->assertUnprocessable()->assertJsonPath('message', 'The page number must be at least 1.')
            ->assertJsonPath('data.errors.per_page.0', 'You can request between 1 and 100 wishlist products per page.');
        $this->getJson('/api/v1/wishlist?page=invalid&per_page=invalid', $this->headers())
            ->assertUnprocessable()->assertJsonPath('data.errors.page.0', 'The page number must be a whole number.')
            ->assertJsonPath('data.errors.per_page.0', 'The number of products per page must be a whole number.');
    }

    private function product(): Product
    {
        $category = Category::query()->create(['name' => 'Wishlist Category', 'slug' => fake()->unique()->slug()]);

        return Product::query()->create([
            'name' => 'Wishlist Product', 'slug' => fake()->unique()->slug(), 'category_id' => $category->id,
        ]);
    }

    /** @return array<string, string> */
    private function headers(): array
    {
        return ['api_token' => config('services.api.token')];
    }

    /** @return array<string, mixed> */
    protected function migrateFreshUsing(): array
    {
        return ['--path' => [
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_09_28_164138_create_categories_table.php',
            'database/migrations/2026_09_28_164142_create_sub_categories_table.php',
            'database/migrations/2026_09_28_164145_create_brands_table.php',
            'database/migrations/2026_10_05_035000_create_products_table.php',
            'database/migrations/2026_10_05_035001_create_variants_table.php',
            'database/migrations/2026_10_06_003047_add_category_subcategory_brand_to_products_table.php',
            'database/migrations/2026_10_06_055304_add_images_to_variants_table.php',
            'database/migrations/2026_10_06_093626_create_personal_access_tokens_table.php',
            'database/migrations/2026_10_08_110428_add_is_active_to_users_table.php',
            'database/migrations/2026_10_18_223750_create_wishlists_table.php',
        ]];
    }
}
