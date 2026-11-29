<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('community_cases', function (Blueprint $table) {
            $table->id();

            // صاحب القضية (المستخدم) والفئة الموحدة
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();

            // لغة القضية (ar, en, de, etc)
            $table->string('locale', 5)->default('en');

            // عنوان القضية والرابط الصديق (Slug)
            $table->string('title');
            $table->string('slug')->unique();

            // تفاصيل القضية والأدلة المطروحة
            $table->longText('body');

            // نظام الاعتماد والرقابة (pending, approved, rejected)
            $table->string('moderation_status')->default('pending');

            // حالة القضية بالنسبة للنقاش (open, closed, solved)
            $table->string('case_status')->default('open');

            // سبب الرفض في حال رفضت الإدارة القضية
            $table->text('rejection_reason')->nullable();

            // عدادات خفيفة الأداء للزيارات والتعليقات
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('comments_count')->default(0);
            $table->timestamp('notification_sent_at')->nullable();

            $table->timestamps();

            // الفهارس لتسريع استعلامات القوائم والفلترة
            $table->index(['locale', 'moderation_status', 'category_id'], 'cc_locale_status_cat_idx');
            $table->index(['moderation_status', 'case_status'], 'cc_mod_case_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_cases');
    }
};
