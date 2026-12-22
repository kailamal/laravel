<?php

namespace Database\Factories;

use App\Models\Drama;
use App\Models\WatchSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WatchSession>
 */
class WatchSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'drama_id' => Drama::factory(),
            'watched_on' => fake()->date(),
            'minutes' => fake()->numberBetween(10, 90),
            'platform' => 'YouTube',
        ];
    }
}
