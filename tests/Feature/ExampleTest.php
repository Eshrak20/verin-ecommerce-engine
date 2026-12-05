<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_marketing_homepage_opens_first(): void
    {
        $this->get('/')->assertOk()->assertSee('VELTRIX');
    }

    public function test_the_homepage_is_available_at_its_own_url(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Powerful commerce infrastructure');
    }
}
