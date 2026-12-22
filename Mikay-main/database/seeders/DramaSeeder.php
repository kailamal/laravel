<?php

namespace Database\Seeders;

use App\Models\Drama;
use App\Models\User;
use Illuminate\Database\Seeder;

class DramaSeeder extends Seeder
{
    public function run(): void
    {
        $viewer = User::sole();

        $dramas = [
            ['moon-gate.svg', 'The Moon Gate', 'Fantasy', 'watching', 7, 16, 4, 'The gate only opens at low tide. I think Mira already knows who is on the other side.'],
            ['last-train.svg', 'Last Train to Busan Bay', 'Mystery', 'watching', 3, 10, null, null],
            ['paper-cranes.svg', 'A Thousand Paper Cranes', 'Romance', 'completed', 12, 12, 5, 'I loved how the last letter brought us back to the station scene in episode one.'],
            ['after-orbit.svg', 'After Orbit', 'Sci-fi', 'completed', 8, 8, 4, 'The silent spacewalk was stunning. I wish the reunion had lasted longer.'],
            ['lanterns.svg', 'River of Lanterns', 'Fantasy', 'planned', 0, 24, null, null],
            ['summer.svg', 'Our Second Summer', 'Romance', 'planned', 0, 14, null, null],
            ['beacon.svg', 'The Last Beacon', 'Thriller', 'watching', 5, 9, 4, 'Every time the lighthouse goes dark, someone changes their story.'],
            ['noodles.svg', 'Midnight Noodles', 'Comedy', 'completed', 10, 10, 5, 'The rival chefs sharing one tiny kitchen made me laugh every week.'],
            ['echo.svg', 'Echo Protocol', 'Sci-fi', 'planned', 0, 12, null, null],
            ['palace.svg', 'The Hidden Palace', 'Historical', 'paused', 8, 20, 3, 'Beautiful costumes. Taking a break after the royal wedding.'],
        ];

        foreach ($dramas as [$poster, $title, $genre, $status, $watched, $total, $rating, $review]) {
            Drama::firstOrCreate(
                ['user_id' => $viewer->id, 'poster' => $poster],
                [
                    'title' => $title,
                    'genre' => $genre,
                    'status' => $status,
                    'episodes_watched' => $watched,
                    'total_episodes' => $total,
                    'rating' => $rating,
                    'review' => $review,
                ],
            );
        }
    }
}
