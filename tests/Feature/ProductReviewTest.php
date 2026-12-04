<?php

namespace Tests\Feature;

use App\Filament\Resources\ProductReviews\Pages\ManageProductReviews;
use App\Filament\Resources\ProductReviews\ProductReviewResource;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ProductReviewTest extends TestCase
{
    use DatabaseMigrations;

    public function test_guest_cannot_submit_a_review(): void
    {
        $this->postJson('/api/v1/products/example/reviews', ['rating' => 5, 'review' => 'Great'])
            ->assertUnauthorized()->assertJsonPath('message', 'Unauthenticated.');

        $this->assertDatabaseCount('product_reviews', 0);
    }

    public function test_user_can_submit_multiple_images_with_server_owned_identity_and_pending_status(): void
    {
        Storage::fake('public');
        $product = $this->product();
        $user = User::factory()->create(['name' => 'Actual Customer']);
        $this->withToken($user->createToken('review-test')->plainTextToken);

        $response = $this->post("/api/v1/products/{$product->slug}/reviews", [
            'rating' => 5, 'review' => 'Excellent product',
            'files' => [UploadedFile::fake()->image('one.jpg'), UploadedFile::fake()->image('two.png')],
            'user_id' => 999, 'user_name' => 'Fake Name', 'product_id' => 999,
            'approved_at' => now()->toISOString(), 'approved_by' => $user->id,
        ]);

        $response->assertCreated()->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.review.user_name', 'Actual Customer')
            ->assertJsonPath('data.product.name', $product->name)
            ->assertJsonCount(2, 'data.review.files');
        $review = ProductReview::query()->sole();
        $this->assertDatabaseHas('product_reviews', [
            'id' => $review->id, 'user_id' => $user->id, 'product_id' => $product->id,
            'rating' => 5, 'review' => 'Excellent product', 'approved_at' => null, 'approved_by' => null,
        ]);
        Storage::disk('public')->assertExists($review->files);
        $this->getJson("/api/v1/products/{$product->slug}/reviews")
            ->assertJsonCount(0, 'data.reviews');
    }

    public function test_review_can_be_submitted_without_images(): void
    {
        $product = $this->product();
        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/v1/products/{$product->slug}/reviews", ['rating' => 1, 'review' => 'Could be better'])
            ->assertCreated()->assertJsonPath('data.review.files', []);

        $this->assertDatabaseHas('product_reviews', ['product_id' => $product->id, 'rating' => 1]);
    }

    #[DataProvider('invalidInputs')]
    public function test_invalid_input_returns_clear_422_errors(array $input, string $field, string $message): void
    {
        Storage::fake('public');
        $product = $this->product();
        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/v1/products/{$product->slug}/reviews", $input)
            ->assertUnprocessable()->assertJsonPath("data.errors.{$field}.0", $message);

        $this->assertDatabaseCount('product_reviews', 0);
        Storage::disk('public')->assertEmpty();
    }

    public static function invalidInputs(): array
    {
        return [
            'required rating' => [['review' => 'Good'], 'rating', 'Please select a rating from 1 to 5 stars.'],
            'low rating' => [['rating' => 0, 'review' => 'Good'], 'rating', 'The rating must be between 1 and 5 stars.'],
            'high rating' => [['rating' => 6, 'review' => 'Good'], 'rating', 'The rating must be between 1 and 5 stars.'],
            'fractional rating' => [['rating' => 2.5, 'review' => 'Good'], 'rating', 'The rating must be a whole number from 1 to 5.'],
            'required review' => [['rating' => 4], 'review', 'Please write your review.'],
            'blank review' => [['rating' => 4, 'review' => '   '], 'review', 'Please write your review.'],
            'non text review' => [['rating' => 4, 'review' => ['x']], 'review', 'The review must be text.'],
            'long review' => [['rating' => 4, 'review' => str_repeat('a', 5001)], 'review', 'The review may not exceed 5000 characters.'],
            'non array files' => [['rating' => 4, 'review' => 'Good', 'files' => 'image.jpg'], 'files', 'Please upload images as a files array.'],
        ];
    }

    public function test_invalid_image_and_oversized_image_are_rejected(): void
    {
        $product = $this->product();
        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/v1/products/{$product->slug}/reviews", [
            'rating' => 5, 'review' => 'Good',
            'files' => [UploadedFile::fake()->create('document.pdf', 10, 'application/pdf'), UploadedFile::fake()->image('large.jpg')->size(5121)],
        ])->assertUnprocessable()
            ->assertJsonPath('data.errors', fn (array $errors): bool => in_array('Each file must be an image.', $errors['files.0']))
            ->assertJsonPath('data.errors', fn (array $errors): bool => in_array('Each review image must be 5 MB or smaller.', $errors['files.1']));

        $this->assertDatabaseCount('product_reviews', 0);
    }

    public function test_more_than_five_images_are_rejected(): void
    {
        $product = $this->product();
        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/v1/products/{$product->slug}/reviews", [
            'rating' => 5, 'review' => 'Good',
            'files' => array_map(fn (int $i): UploadedFile => UploadedFile::fake()->image("photo{$i}.jpg"), range(1, 6)),
        ])->assertUnprocessable()->assertJsonPath('data.errors.files.0', 'You may upload a maximum of 5 images.');

        $this->assertDatabaseCount('product_reviews', 0);
    }

    public function test_public_list_only_returns_approved_reviews_for_requested_product_with_pagination(): void
    {
        $product = $this->product();
        $other = $this->product();
        $customer = User::factory()->create(['name' => 'Reviewer']);
        $published = ProductReview::factory()->for($product)->for($customer)->approved()->create(['files' => ['product-reviews/example.jpg']]);
        ProductReview::factory()->for($product)->create();
        ProductReview::factory()->for($other)->approved()->create();

        $this->getJson("/api/v1/products/{$product->slug}/reviews?per_page=1")
            ->assertOk()->assertJsonCount(1, 'data.reviews')
            ->assertJsonPath('data.reviews.0.id', $published->id)
            ->assertJsonPath('data.reviews.0.user_name', 'Reviewer')
            ->assertJsonPath('data.reviews.0.files.0', Storage::disk('public')->url('product-reviews/example.jpg'))
            ->assertJsonPath('data.pagination.total', 1);

        $this->getJson("/api/v1/products/{$product->slug}/reviews?page=2&per_page=1")
            ->assertOk()->assertJsonCount(0, 'data.reviews');
    }

    public function test_missing_and_inactive_products_return_404(): void
    {
        $product = $this->product(false);
        Sanctum::actingAs(User::factory()->create());

        foreach (['missing', $product->slug] as $slug) {
            $this->getJson("/api/v1/products/{$slug}/reviews")->assertNotFound()->assertJsonPath('message', 'Product not found.');
            $this->postJson("/api/v1/products/{$slug}/reviews", ['rating' => 4, 'review' => 'Good'])
                ->assertNotFound()->assertJsonPath('message', 'Product not found.');
        }

        $this->assertDatabaseCount('product_reviews', 0);
    }

    public function test_viewer_cannot_approve_or_delete_reviews(): void
    {
        $review = ProductReview::factory()->for($this->product())->create();
        $this->admin(['product_reviews.view']);

        Livewire::test(ManageProductReviews::class)->assertCanSeeTableRecords([$review])
            ->assertActionHidden(TestAction::make('approve')->table($review))
            ->assertActionHidden(TestAction::make('delete')->table($review))
            ->mountAction(TestAction::make('approve')->table($review))
            ->callMountedAction()
            ->mountAction(TestAction::make('delete')->table($review))
            ->callMountedAction();

        $this->assertNull($review->refresh()->approved_at);
        $this->assertModelExists($review);
    }

    public function test_moderator_can_approve_and_delete_any_users_review(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('product-reviews/test.jpg', 'image');
        $review = ProductReview::factory()->for($this->product())->create(['files' => ['product-reviews/test.jpg']]);
        $moderator = $this->admin(['product_reviews.view', 'product_reviews.approve', 'product_reviews.delete']);

        Livewire::test(ManageProductReviews::class)
            ->callAction(TestAction::make('approve')->table($review));

        $this->assertNotNull($review->refresh()->approved_at);
        $this->assertSame($moderator->id, $review->approved_by);
        $this->getJson("/api/v1/products/{$review->product->slug}/reviews")
            ->assertJsonPath('data.reviews.0.id', $review->id);

        Livewire::test(ManageProductReviews::class)->callAction(TestAction::make('delete')->table($review));

        $this->assertModelMissing($review);
        Storage::disk('public')->assertMissing('product-reviews/test.jpg');
    }

    public function test_viewer_can_open_review_details_and_images(): void
    {
        $review = ProductReview::factory()->for($this->product())->create(['review' => 'Detailed customer feedback', 'files' => ['product-reviews/example.jpg']]);
        $this->admin(['product_reviews.view']);

        Livewire::test(ManageProductReviews::class)
            ->mountAction(TestAction::make('view')->table($review))
            ->assertActionMounted(TestAction::make('view')->table($review))
            ->assertSchemaComponentStateSet('review', 'Detailed customer feedback')
            ->assertSchemaComponentStateSet('files', ['product-reviews/example.jpg']);
    }

    public function test_admin_without_module_permission_cannot_access_reviews(): void
    {
        $this->admin([]);

        $this->get(ProductReviewResource::getUrl())->assertForbidden();
    }

    public function test_failed_persistence_cleans_up_uploaded_images_and_returns_a_safe_error(): void
    {
        Storage::fake('public');
        $product = $this->product();
        Sanctum::actingAs(User::factory()->create());
        ProductReview::creating(function (): void {
            throw new \RuntimeException('Simulated database failure');
        });

        try {
            $this->postJson("/api/v1/products/{$product->slug}/reviews", [
                'rating' => 5, 'review' => 'Good', 'files' => [UploadedFile::fake()->image('photo.jpg')],
            ])->assertInternalServerError()->assertJsonPath('message', 'Unable to submit your review. Please try again.');

            $this->assertDatabaseCount('product_reviews', 0);
            Storage::disk('public')->assertEmpty();
        } finally {
            ProductReview::flushEventListeners();
        }
    }

    public function test_public_list_rejects_invalid_pagination(): void
    {
        $product = $this->product();

        $this->getJson("/api/v1/products/{$product->slug}/reviews?page=0&per_page=101")
            ->assertUnprocessable()->assertJsonStructure(['data' => ['errors' => ['page', 'per_page']]]);
    }

    /**
     * Migrate this feature's dependencies because the legacy footer cleanup is incompatible with SQLite.
     *
     * @return array<string, mixed>
     */
    protected function migrateFreshUsing(): array
    {
        return [
            '--path' => [
                'database/migrations/0001_01_01_000000_create_users_table.php',
                'database/migrations/2026_09_28_164138_create_categories_table.php',
                'database/migrations/2026_09_28_164142_create_sub_categories_table.php',
                'database/migrations/2026_09_28_164145_create_brands_table.php',
                'database/migrations/2026_10_05_035000_create_products_table.php',
                'database/migrations/2026_10_06_003047_add_category_subcategory_brand_to_products_table.php',
                'database/migrations/2026_10_08_110428_add_is_active_to_users_table.php',
                'database/migrations/2026_10_06_093626_create_personal_access_tokens_table.php',
                'database/migrations/2026_10_06_093647_create_user_profiles_table.php',
                'database/migrations/2026_10_11_000001_create_permission_tables.php',
                'database/migrations/2026_10_17_200014_create_product_reviews_table.php',
            ],
        ];
    }

    public function test_invalid_bearer_token_returns_401_for_form_data(): void
    {
        $this->withToken('invalid-token')->post('/api/v1/products/onek-valo-chal/reviews', [
            'rating' => '5', 'review' => 'Good product',
        ])->assertUnauthorized()->assertExactJson([
            'success' => false, 'message' => 'Unauthenticated.', 'code' => 401, 'data' => null,
        ]);

        $this->assertDatabaseCount('product_reviews', 0);
    }

    public function test_plural_reviews_field_returns_a_validation_error_with_form_data(): void
    {
        $product = $this->product();
        Sanctum::actingAs(User::factory()->create());

        $this->post("/api/v1/products/{$product->slug}/reviews", [
            'rating' => '5', 'reviews' => 'Good product',
        ])->assertUnprocessable()->assertJsonPath('success', false)
            ->assertJsonPath('data.errors.review.0', 'Please write your review.');

        $this->assertDatabaseCount('product_reviews', 0);
    }

    public function test_rating_summary_uses_all_approved_product_reviews_independently_of_pagination(): void
    {
        $product = $this->product();
        ProductReview::factory()->for($product)->approved()->count(2)->create(['rating' => 5]);
        ProductReview::factory()->for($product)->approved()->create(['rating' => 3]);
        ProductReview::factory()->for($product)->create(['rating' => 1]);
        ProductReview::factory()->for($this->product())->approved()->create(['rating' => 1]);

        $this->getJson("/api/v1/products/{$product->slug}/reviews?per_page=1&page=2")
            ->assertOk()->assertJsonCount(1, 'data.reviews')
            ->assertJsonPath('data.product.total_review', 3)
            ->assertJsonPath('data.product.avg_rating', 4.33)
            ->assertJsonPath('data.product.rating_breakdown', [
                ['rating' => 5, 'count' => 2, 'percentage' => 66.67],
                ['rating' => 4, 'count' => 0, 'percentage' => 0],
                ['rating' => 3, 'count' => 1, 'percentage' => 33.33],
                ['rating' => 2, 'count' => 0, 'percentage' => 0],
                ['rating' => 1, 'count' => 0, 'percentage' => 0],
            ]);
    }

    public function test_product_without_published_reviews_returns_zero_summary_and_all_five_rating_buckets(): void
    {
        $product = $this->product();
        ProductReview::factory()->for($product)->create(['rating' => 5]);

        $this->getJson("/api/v1/products/{$product->slug}/reviews")
            ->assertOk()->assertJsonCount(0, 'data.reviews')
            ->assertJsonPath('data.product.total_review', 0)
            ->assertJsonPath('data.product.avg_rating', 0)
            ->assertJsonPath('data.product.rating_breakdown', [
                ['rating' => 5, 'count' => 0, 'percentage' => 0],
                ['rating' => 4, 'count' => 0, 'percentage' => 0],
                ['rating' => 3, 'count' => 0, 'percentage' => 0],
                ['rating' => 2, 'count' => 0, 'percentage' => 0],
                ['rating' => 1, 'count' => 0, 'percentage' => 0],
            ]);
    }

    #[TestWith(['avatars/customer.jpg'])]
    #[TestWith(['https://images.example.com/customer.jpg'])]
    #[TestWith([null])]
    #[TestWith([''])]
    public function test_reviewer_profile_photo_uses_avatar_url_or_null(?string $avatar): void
    {
        $product = $this->product();
        $user = User::factory()->create();
        $user->profile()->create(['avatar' => $avatar]);
        ProductReview::factory()->for($product)->for($user)->approved()->create();
        $expected = match ($avatar) {
            'avatars/customer.jpg' => Storage::disk('public')->url('avatars/customer.jpg'),
            'https://images.example.com/customer.jpg' => 'https://images.example.com/customer.jpg',
            default => null,
        };

        $this->getJson("/api/v1/products/{$product->slug}/reviews")
            ->assertOk()->assertJsonPath('data.reviews.0.user_profile_photo', $expected);
    }

    public function test_deleted_reviewer_returns_a_null_profile_photo(): void
    {
        $product = $this->product();
        ProductReview::factory()->for($product)->approved()->create(['user_id' => null]);

        $this->getJson("/api/v1/products/{$product->slug}/reviews")
            ->assertOk()->assertJsonPath('data.reviews.0.user_name', 'Deleted user')
            ->assertJsonPath('data.reviews.0.user_profile_photo', null);
    }

    private function product(bool $active = true): Product
    {
        $category = Category::query()->create(['name' => fake()->unique()->words(3, true), 'slug' => fake()->unique()->slug()]);

        return Product::query()->create([
            'name' => 'Test Product', 'slug' => fake()->unique()->slug(),
            'category_id' => $category->id, 'is_active' => $active,
        ]);
    }

    /** @param list<string> $permissions */
    private function admin(array $permissions): User
    {
        $user = User::factory()->create()->refresh();
        foreach (['admin.access', ...$permissions] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }
        $user->givePermissionTo(['admin.access', ...$permissions]);
        $this->actingAs($user);
        filament()->setCurrentPanel(filament()->getPanel('admin'));

        return $user;
    }
}
