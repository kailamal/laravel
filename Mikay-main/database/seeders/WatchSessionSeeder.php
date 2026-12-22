<?php

namespace Database\Seeders;

use App\Models\Drama;
use App\Models\WatchSession;
use Illuminate\Database\Seeder;

class WatchSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Drama::whereNotNull('poster')->where('episodes_watched', '>', 0)
            ->whereDoesntHave('watchSessions')->each(function (Drama $drama): void {
                WatchSession::factory()->for($drama)->create(['watched_on' => today()]);
            });
    }
}
