<?php

namespace Database\Factories;

use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProductReview> */
class ProductReviewFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'rating' => fake()->numberBetween(1, 5),
            'review' => fake()->paragraph(),
            'files' => [],
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (): array => ['approved_at' => now()]);
    }
}
