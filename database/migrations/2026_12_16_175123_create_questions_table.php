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
        Schema::create('questions', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('quiz_id')->constrained()->restrictOnDelete();
            $table->text('question_text');
            $table->string('question_type', 30);
            $table->unsignedSmallInteger('time_limit_seconds');
            $table->unsignedSmallInteger('points')->default(1000);
            $table->unsignedInteger('sort_order');
            $table->timestamps();
            $table->index(['quiz_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
