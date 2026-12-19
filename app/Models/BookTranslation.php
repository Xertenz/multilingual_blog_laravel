<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Image\Enums\Fit;

class BookTranslation extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $guarded = [];

    protected $casts = [
        'status' => \App\Enums\ContentStatus::class,
        'faqs' => 'array'
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /*
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(100)
            ->height(150)
            ->optimize()
            ->sharpen(5)
            ->quality(80)
            ->format('webp')
            ->queued(); // لتعمل في الخلفية إذا كان نظام Queues مفعلاً (اختياري)




        $this->addMediaConversion('medium')
            ->width(300)
            ->height(450)
            ->optimize()
            ->sharpen(5)
            ->quality(80)
            ->format('webp')
            ->queued(); // لتعمل في الخلفية إذا كان نظام Queues مفعلاً (اختياري)

        $this->addMediaConversion('large')
            ->width(600)
            ->height(900)
            ->optimize()
            ->sharpen(5)
            ->quality(80)
            ->format('webp')
            ->queued(); // لتعمل في الخلفية إذا كان نظام Queues مفعلاً (اختياري)
    }
    */
    public function registerMediaConversions(?Media $media = null): void
    {
        // 1. الحجم المصغر (Thumb)
        $this->addMediaConversion('thumb')
            ->fit(Fit::Contain, 150, 225) // استخدام Contain يحافظ على الأبعاد الأصلية بدون تشويش
            ->quality(90)
            ->format('webp')
            ->nonQueued();

        // 2. الحجم المتوسط (Medium) - لصفحة القائمة الرئيسية index
        $this->addMediaConversion('medium')
            ->fit(Fit::Contain, 400, 600) // يحافظ على النسبة والتفاصيل الحادة
            ->quality(92)
            ->format('webp')
            ->nonQueued();

        // 3. الحجم الكبير (Large) - لصفحة التفاصيل show
        $this->addMediaConversion('large')
            ->fit(Fit::Contain, 800, 1200) // يعطي مساحة كافية لتفاصيل الغلاف على الشاشات الكبيرة
            ->quality(95)                  // جودة عالية جداً تمنع أي ضغط مرئي أو تشويش
            ->format('webp')
            ->nonQueued();
    }
}
