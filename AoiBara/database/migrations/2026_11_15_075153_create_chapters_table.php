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
        Schema::create('chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('story_id')->constrained('stories');
            $table->string('title',255);
            $table->unsignedInteger('chapter_number');
            $table->longText('content');
            $table->longText('pending_content')->nullable();
            $table->boolean('is_vip')->default(false);
            $table->bigInteger('coin_price')->default(0);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->string('approval_status',20)->default('pending');
            $table->string('edit_status',20)->default('none');
            $table->unique(['story_id', 'chapter_number']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chapters');
    }
};
