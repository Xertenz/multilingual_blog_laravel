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
        Schema::create('article_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained('articles')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->string('locale', 5); // en-US
            $table->unique(['article_id', 'locale']);
            $table->string("slug"); //->unique();
            $table->unique(['locale', 'slug']);
            $table->unsignedInteger('views')->default(0);
            $table->string('status', 20)->default('draft')->index();
            $table->string('title');
            $table->longText('description');
            $table->string('meta_title');
            $table->text('meta_description');
            $table->json('faqs')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('notification_sent_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_translations');
    }
};
