<?php

namespace Database\Seeders;

use App\Models\Drama;
use App\Models\DramaNote;
use Illuminate\Database\Seeder;

class DramaNoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Drama::whereNotNull('poster')->where('episodes_watched', '>', 0)
            ->whereDoesntHave('notes')->each(function (Drama $drama): void {
                DramaNote::factory()->for($drama)->create(['title' => 'First impressions', 'body' => 'I want to revisit the opening scene.']);
            });
    }
}
