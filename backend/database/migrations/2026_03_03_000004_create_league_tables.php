<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ranking semanal por XP acumulado en la semana
        Schema::create('weekly_league_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('week_key', 10);  // formato "2026-W09"
            $table->unsignedBigInteger('xp_weekly')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'week_key']);
            $table->index(['week_key', 'xp_weekly']); // Para ranking rápido
        });

        // Registro de vidas consumidas (para debugging y estadísticas)
        Schema::create('user_life_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['lost', 'recovered']); // perdida o recuperada
            $table->string('reason')->nullable();  // e.g. "session_failed", "daily_reset"
            $table->unsignedTinyInteger('lives_after');
            $table->date('date');
            $table->timestamps();

            $table->index(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_life_events');
        Schema::dropIfExists('weekly_league_entries');
    }
};
