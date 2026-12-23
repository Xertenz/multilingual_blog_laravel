<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // إدارة النظام والمستخدمين
            'manage-users',
            'manage-penalties',
            'manage-contact-messages',

            // الهيكل المشترك
            'manage-categories',
            'manage-tags',
            'manage-series',
            'manage-timelines',
            'manage-locations',

            // 1. المقالات (Articles)
            'view-articles',
            'create-articles',
            'edit-articles',
            'delete-articles',
            'publish-articles',
            'view-article-translations',
            'create-article-translations',
            'edit-article-translations',
            'delete-article-translations',
            'manage-article-media',

            // 2. الكتب (Books)
            'view-books',
            'create-books',
            'edit-books',
            'delete-books',
            'publish-books',

            // 3. الألعاب (Games)
            'view-games',
            'create-games',
            'edit-games',
            'delete-games',
            'publish-games',
            'view-game-translations',
            'create-game-translations',
            'edit-game-translations',
            'delete-game-translations',
            'manage-game-media',

            // 4. ملخصات الوسائط (Media Summaries)
            'view-media-summaries',
            'create-media-summaries',
            'edit-media-summaries',
            'delete-media-summaries',
            'publish-media-summaries',
            'view-media-summary-translations',
            'create-media-summary-translations',
            'edit-media-summary-translations',
            'delete-media-summary-translations',
            'manage-media-summary-media',

            // قسما المستخدمين (Community Cases & Stories)
            'moderate-community-cases',
            'moderate-stories',

            // الاقتراحات والبلاغات
            'manage-suggestions',
            'manage-reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // أ. المشرف العام (Super Admin)
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $superAdmin->syncPermissions(Permission::all());

        // ب. المحرر (Editor) - يطابق المجموعة (ب) في routes/web.php
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $editor->syncPermissions([
            'manage-categories',
            'manage-tags',
            'manage-series',
            'manage-timelines',
            'manage-locations',

            'view-articles',
            'create-articles',
            'edit-articles',
            'delete-articles',
            'publish-articles',
            'view-article-translations',
            'create-article-translations',
            'edit-article-translations',
            'delete-article-translations',
            'manage-article-media',

            'view-books',
            'create-books',
            'edit-books',
            'delete-books',
            'publish-books',

            'view-games',
            'create-games',
            'edit-games',
            'delete-games',
            'publish-games',
            'view-game-translations',
            'create-game-translations',
            'edit-game-translations',
            'delete-game-translations',
            'manage-game-media',

            'view-media-summaries',
            'create-media-summaries',
            'edit-media-summaries',
            'delete-media-summaries',
            'publish-media-summaries',
            'view-media-summary-translations',
            'create-media-summary-translations',
            'edit-media-summary-translations',
            'delete-media-summary-translations',
            'manage-media-summary-media',

            'moderate-community-cases',
            'moderate-stories',

            'manage-suggestions',
            'manage-reports',
            'manage-penalties',
            'manage-contact-messages',
        ]);

        // ج. الكاتب (Writer) - إنتاج وترجمة الأقسام الأربعة دون حذف أو اعتماد
        $writer = Role::firstOrCreate(['name' => 'writer']);
        $writer->syncPermissions([
            'view-articles',
            'view-article-translations',
            'create-article-translations',
            'edit-article-translations',
            'manage-article-media',

            'view-books',
            'create-books',
            'edit-books',

            'view-games',
            'create-games',
            'edit-games',
            'view-game-translations',
            'create-game-translations',
            'edit-game-translations',
            'manage-game-media',

            'view-media-summaries',
            'create-media-summaries',
            'edit-media-summaries',
            'view-media-summary-translations',
            'create-media-summary-translations',
            'edit-media-summary-translations',
            'manage-media-summary-media',
        ]);

        // د. مشرف المجتمع (Moderator) - جاهز للاستخدام عند فصله عن المحرر
        $moderator = Role::firstOrCreate(['name' => 'moderator']);
        $moderator->syncPermissions([
            'moderate-community-cases',
            'moderate-stories',
            'manage-suggestions',
            'manage-reports',
            'manage-penalties',
        ]);

        // تعيين super-admin لحساب الأدمن الأساسي
        $adminUser = User::where('email', 'admin@admin.com')->first();
        if ($adminUser && ! $adminUser->hasRole('super-admin')) {
            $adminUser->assignRole('super-admin');
        }
    }
}
