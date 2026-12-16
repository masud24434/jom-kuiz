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
        Schema::create('game_players', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('game_session_id')->constrained()->restrictOnDelete();
            $table->string('nickname', 40);
            $table->string('nickname_normalized', 40);
            $table->string('reconnect_token_hash', 255);
            $table->unsignedInteger('total_score')->default(0);
            $table->unsignedSmallInteger('total_correct')->default(0);
            $table->string('connection_status', 20)->default('connected');
            $table->dateTime('last_seen_at')->nullable();
            $table->dateTime('joined_at');
            $table->timestamps();
            $table->unique(['game_session_id', 'nickname_normalized']);
            $table->index(['game_session_id', 'total_score']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_players');
    }
};
