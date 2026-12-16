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
        Schema::create('game_sessions', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('quiz_id')->constrained()->restrictOnDelete();
            $table->foreignId('host_id')->constrained('users')->restrictOnDelete();
            $table->char('game_pin', 6);
            $table->string('status', 20)->default('waiting');
            $table->unsignedSmallInteger('max_players')->default(100);
            $table->foreignId('current_question_id')->nullable()->constrained('questions')->restrictOnDelete();
            $table->dateTime('question_started_at')->nullable();
            $table->dateTime('question_ends_at')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('ended_at')->nullable();
            $table->timestamps();
            $table->index('game_pin');
            $table->index(['host_id', 'created_at']);
            $table->index(['status', 'game_pin']);
            $table->index(['quiz_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_sessions');
    }
};
