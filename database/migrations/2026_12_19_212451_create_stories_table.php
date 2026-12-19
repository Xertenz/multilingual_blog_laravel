<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();

            // short_story | novel
            $table->string('type', 20)->default('short_story')->index();
            $table->string('locale', 10)->default('ar')->index();

            $table->string('title');
            $table->string('slug');
            $table->text('synopsis')->nullable();

            // draft | pending | published | rejected
            $table->string('status', 20)->default('draft')->index();
            $table->text('rejection_reason')->nullable();

            $table->boolean('is_completed')->default(false);
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('notification_sent_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['locale', 'slug']);
            $table->index(['type', 'status', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
