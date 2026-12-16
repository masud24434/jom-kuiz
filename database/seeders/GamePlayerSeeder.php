<?php

namespace Database\Seeders;

use App\Models\GamePlayer;
use Illuminate\Database\Seeder;

class GamePlayerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GamePlayer::factory()->count(10)->create();
    }
}
