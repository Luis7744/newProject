<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['test', 'true_false'])->default('test');
            $table->text('statement');
            // Para tipo test: 4 opciones, una correcta
            $table->string('option_a')->nullable();
            $table->string('option_b')->nullable();
            $table->string('option_c')->nullable();
            $table->string('option_d')->nullable();
            $table->enum('correct_answer', ['a', 'b', 'c', 'd', 'true', 'false']);
            $table->text('explanation')->nullable(); // Explicación de la respuesta correcta
            $table->unsignedTinyInteger('difficulty')->default(1); // 1-4
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['lesson_id', 'active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
