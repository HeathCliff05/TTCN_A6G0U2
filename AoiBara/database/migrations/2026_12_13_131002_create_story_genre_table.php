<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('story_genre', function (Blueprint $table) {
            $table->foreignId('story_id')->constrained('stories');
            $table->foreignId('genre_id')->constrained('genres');
            $table->primary(['story_id', 'genre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_genre');
    }
};
