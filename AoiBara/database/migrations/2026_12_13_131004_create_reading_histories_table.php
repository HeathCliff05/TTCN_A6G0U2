<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('story_id')->constrained('stories');
            $table->foreignId('chapter_id');
            $table->dateTime('last_read_at');

            $table->unique(['user_id', 'story_id']);
            $table->foreign(['story_id', 'chapter_id'])
                ->references(['story_id', 'id'])
                ->on('chapters');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_histories');
    }
};
