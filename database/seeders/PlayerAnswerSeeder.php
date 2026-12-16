<?php

namespace Database\Seeders;

use App\Models\GamePlayer;
use App\Models\GameSession;
use App\Models\PlayerAnswer;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlayerAnswerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1, 10) as $iteration) {
            $host = User::factory()->create();
            $quiz = Quiz::factory()->for($host)->create();
            $question = Question::factory()->for($quiz)->create();
            $option = QuestionOption::factory()->for($question)->create([
                'is_correct' => true,
            ]);
            $gameSession = GameSession::factory()
                ->for($quiz)
                ->for($host, 'host')
                ->create([
                    'current_question_id' => $question->id,
                ]);
            $gamePlayer = GamePlayer::factory()->for($gameSession)->create();

            PlayerAnswer::factory()
                ->for($gameSession)
                ->for($gamePlayer)
                ->for($question)
                ->for($option, 'selectedOption')
                ->create([
                    'is_correct' => true,
                    'points_awarded' => $question->points,
                ]);
        }
    }
}
