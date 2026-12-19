<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('story_chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('story_id')->constrained('stories')->cascadeOnDelete();

            $table->unsignedInteger('chapter_number')->default(1);
            $table->string('title');
            $table->string('slug');
            $table->longText('content');

            // draft | pending | published | rejected
            $table->string('status', 20)->default('draft')->index();
            $table->text('rejection_reason')->nullable();

            $table->unsignedBigInteger('views')->default(0);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['story_id', 'chapter_number']);
            $table->index(['story_id', 'slug']);
            $table->index(['story_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_chapters');
    }
};
