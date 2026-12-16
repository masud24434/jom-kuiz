<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('player_answers', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('game_session_id')->constrained()->restrictOnDelete();
            $table->foreignId('game_player_id')->constrained()->restrictOnDelete();
            $table->foreignId('question_id')->constrained()->restrictOnDelete();
            $table->foreignId('selected_option_id')->constrained('question_options')->restrictOnDelete();
            $table->boolean('is_correct');
            $table->unsignedInteger('response_time_ms')->nullable();
            $table->unsignedInteger('points_awarded');
            $table->dateTime('submitted_at');
            $table->timestamps();
            $table->unique(['game_player_id', 'question_id']);
            $table->index(['game_session_id', 'question_id']);
            $table->index(['game_player_id', 'submitted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('player_answers');
    }
};
