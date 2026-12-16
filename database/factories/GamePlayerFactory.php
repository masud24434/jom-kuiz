<?php

namespace Database\Factories;

use App\Models\GamePlayer;
use App\Models\GameSession;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<GamePlayer>
 */
class GamePlayerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'game_session_id' => GameSession::factory(),
            'nickname' => fake()->firstName(),
            'nickname_normalized' => fn (array $attributes): string => Str::lower($attributes['nickname']),
            'reconnect_token_hash' => hash('sha256', fake()->uuid()),
            'total_score' => 0,
            'total_correct' => 0,
            'connection_status' => 'connected',
            'last_seen_at' => null,
            'joined_at' => now(),
        ];
    }
}
