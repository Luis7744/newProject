<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Oposición (e.g. "TAI - Técnico en Administración e Informática")
        Schema::create('oppositions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Bloque temático (e.g. "Bloque 1: Fundamentos de Programación")
        Schema::create('blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opposition_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();

            $table->unique(['opposition_id', 'slug']);
        });

        // Tema (e.g. "Tema 1: Lenguajes de Programación")
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('block_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();

            $table->unique(['block_id', 'slug']);
        });

        // Lección (unidad mínima de estudio)
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('difficulty')->default(1); // 1-4
            $table->unsignedSmallInteger('order')->default(0);
            $table->unsignedTinyInteger('min_pass_percentage')->default(70); // % mínimo para superar
            $table->unsignedSmallInteger('estimated_minutes')->default(20);
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->unique(['topic_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('topics');
        Schema::dropIfExists('blocks');
        Schema::dropIfExists('oppositions');
    }
};
