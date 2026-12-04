<?php

namespace Database\Factories;

use App\Models\AdvertisementPopup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdvertisementPopup>
 */
class AdvertisementPopupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'image' => 'advertisement-popups/example.jpg',
            'url' => fake()->url(),
            'start_delay' => 3,
            'stay_delay' => 10,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
