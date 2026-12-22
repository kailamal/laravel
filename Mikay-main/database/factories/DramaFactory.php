<?php

namespace Database\Factories;

use App\Models\Drama;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Drama>
 */
class DramaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'genre' => fake()->randomElement(Drama::GENRES),
            'total_episodes' => fake()->numberBetween(1, 100),
            'episodes_watched' => 0,
            'status' => 'planned',
        ];
    }
}
