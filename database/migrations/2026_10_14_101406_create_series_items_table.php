<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('series_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('series_id')->constrained('series')->cascadeOnDelete();
            $table->morphs('seriesable'); // ينشئ seriesable_type و seriesable_id مع index
            $table->integer('sort_order')->default(1);
            $table->timestamps();

            $table->unique(['series_id', 'seriesable_id', 'seriesable_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('series_items');
    }
};
