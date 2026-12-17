<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->string('readable_type');
            $table->unsignedBigInteger('readable_id');

            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->boolean('is_completed')->default(false);
            $table->string('last_position')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['user_id', 'readable_type', 'readable_id'],
                'reading_progress_user_readable_unique'
            );

            $table->index(
                ['readable_type', 'readable_id'],
                'reading_progress_readable_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_progress');
    }
};
