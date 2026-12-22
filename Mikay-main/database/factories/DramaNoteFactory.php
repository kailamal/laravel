<?php

namespace Database\Factories;

use App\Models\Drama;
use App\Models\DramaNote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DramaNote>
 */
class DramaNoteFactory extends Factory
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
            'title' => fake()->sentence(3),
            'body' => fake()->paragraph(),
            'is_spoiler' => false,
        ];
    }
}
