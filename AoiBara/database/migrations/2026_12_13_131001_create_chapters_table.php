<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('story_id')->constrained('stories');
            $table->string('title', 255);
            $table->unsignedInteger('chapter_number');
            $table->longText('content');
            $table->boolean('is_vip');
            $table->unsignedBigInteger('coin_price');
            $table->unsignedBigInteger('views_count');
            $table->string('status', 20);
            $table->timestamps();

            $table->unique(['story_id', 'chapter_number']);
            $table->unique(['story_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chapters');
    }
};
