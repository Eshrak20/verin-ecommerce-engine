<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_opens_the_admin_panel_first(): void
    {
        $this->get('/')->assertRedirect('/admin');
    }

    public function test_the_homepage_is_available_at_its_own_url(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Ecommerce Engine');
    }
}
