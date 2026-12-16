<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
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
            'question_text' => fake()->sentence(),
            'question_type' => 'multiple_choice',
            'time_limit_seconds' => fake()->numberBetween(5, 120),
            'points' => 1000,
            'sort_order' => 1,
        ];
    }
}
