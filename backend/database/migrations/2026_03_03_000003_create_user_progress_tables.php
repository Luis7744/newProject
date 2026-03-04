<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Progreso del usuario por lección
        Schema::create('user_lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['locked', 'pending', 'in_progress', 'passed'])->default('locked');
            $table->unsignedTinyInteger('best_score')->default(0);    // % de aciertos (0-100)
            $table->unsignedSmallInteger('attempts')->default(0);     // Número de sesiones
            $table->unsignedSmallInteger('xp_earned')->default(0);
            $table->timestamp('passed_at')->nullable();
            $table->timestamp('last_attempted_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'lesson_id']);
            $table->index(['user_id', 'status']);
        });

        // Intentos de preguntas individuales (para modo repaso de fallos)
        Schema::create('user_question_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_correct');
            $table->string('given_answer', 10); // a, b, c, d, true, false
            $table->unsignedSmallInteger('time_seconds')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'question_id']);
            $table->index(['user_id', 'is_correct']); // Para filtrar fallos rápidamente
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_question_attempts');
        Schema::dropIfExists('user_lesson_progress');
    }
};
