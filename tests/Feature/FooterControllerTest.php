<?php

namespace Tests\Feature;

use App\Models\FooterCategory;
use App\Models\FooterSubcategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FooterControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_index_groups_items_by_category(): void
    {
        $support = FooterCategory::query()->create(['name' => 'Customer Support']);
        $company = FooterCategory::query()->create(['name' => 'Company']);

        FooterSubcategory::query()->create([
            'footer_category_id' => $support->id,
            'title' => 'Contact Us',
            'description' => '<p>Reach our team.</p>',
        ]);
        FooterSubcategory::query()->create([
            'footer_category_id' => $company->id,
            'title' => 'About Us',
            'description' => '<p>Learn about us.</p>',
        ]);

        $response = $this->getJson('/api/v1/footer', [
            'api_token' => config('services.api.token'),
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.categories.0.name', 'Customer Support')
            ->assertJsonPath('data.categories.0.slug', 'customer-support')
            ->assertJsonPath('data.categories.0.items.0.title', 'Contact Us')
            ->assertJsonPath('data.categories.0.items.0.slug', 'contact-us')
            ->assertJsonPath('data.categories.1.name', 'Company')
            ->assertJsonPath('data.categories.1.items.0.title', 'About Us');
    }

    public function test_footer_show_returns_item_by_slug(): void
    {
        $category = FooterCategory::query()->create(['name' => 'Policies']);
        FooterSubcategory::query()->create([
            'footer_category_id' => $category->id,
            'title' => 'Privacy Policy',
            'description' => '<p>Privacy details.</p>',
        ]);

        $response = $this->getJson('/api/v1/footer/privacy-policy', [
            'api_token' => config('services.api.token'),
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'Privacy Policy')
            ->assertJsonPath('data.slug', 'privacy-policy')
            ->assertJsonPath('data.category.name', 'Policies')
            ->assertJsonPath('data.category.slug', 'policies');
    }

    public function test_footer_show_returns_404_when_slug_is_missing(): void
    {
        $response = $this->getJson('/api/v1/footer/missing-item', [
            'api_token' => config('services.api.token'),
        ]);

        $response
            ->assertNotFound()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Footer item not found.');
    }
}
