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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->string('label')->unique();
            $table->integer('published_year')->nullable(); // سنة النشر
            $table->integer('pages_count')->nullable(); // عدد الصفحات
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamps();
        });


        Schema::create('book_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->string('locale', 5); // ar, en, de...

            // البيانات النصية
            $table->string('title'); // عنوان الكتاب
            $table->string('book_author'); // اسم المؤلف حسب اللغة
            $table->string('slug'); // الرابط الصديق
            $table->text('summary')->nullable(); // ملخص الكتاب
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedBigInteger('views')->default(0);

            // البيانات المالية والتسويقية حسب اللغة
            $table->string('affiliate_url')->nullable(); // رابط الأفلييت المخصص لكل منطقة/لغة
            $table->decimal('price', 8, 2)->nullable(); // السعر
            $table->string('currency', 10)->default('USD'); // رمز العملة (USD, SAR, EUR, EGP...)
            $table->json('faqs')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('notification_sent_at')->nullable();

            $table->timestamps();

            // قيود الفرادة
            $table->unique(['book_id', 'locale']);
            $table->unique(['locale', 'slug']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_translations');
        Schema::dropIfExists('books');
    }
};
