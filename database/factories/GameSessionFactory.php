<?php

namespace Database\Factories;

use App\Models\GameSession;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameSession>
 */
class GameSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quiz_id' => Quiz::factory(),
            'host_id' => User::factory(),
            'game_pin' => fake()->unique()->numerify('######'),
            'status' => 'waiting',
            'max_players' => 100,
            'current_question_id' => null,
            'question_started_at' => null,
            'question_ends_at' => null,
            'started_at' => null,
            'ended_at' => null,
        ];
    }
}
