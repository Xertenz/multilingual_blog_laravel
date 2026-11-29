<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->string('section', 50)->index(); // مثال: article, book, community_case, game, media_summary
            $table->string('label')->unique();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(1)->index(); // ترتيب الفئة ضمن القسم الواحد
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
