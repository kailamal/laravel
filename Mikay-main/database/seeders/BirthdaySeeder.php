<?php

namespace Database\Seeders;

use App\Models\Birthday;
use Illuminate\Database\Seeder;

class BirthdaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Birthday::factory()->create(['birth_date' => now('Asia/Manila')->format('2000-m-d')]);
    }
}
