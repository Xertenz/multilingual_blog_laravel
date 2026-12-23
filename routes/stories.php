<?php

use App\Http\Controllers\Front\StoryController as FrontStoryController;
use App\Http\Controllers\Member\StoryChapterController;
use App\Http\Controllers\Member\StoryController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix'     => LaravelLocalization::setLocale(),
    'middleware' => [
        'localeSessionRedirect',
        'localizationRedirect',
        'localeViewPath',
        \App\Http\Middleware\UpdateUserLocale::class,
    ],
], function () {

    // =========================================================================
    // 1. الواجهة العامة للقصص والروايات (Public Visitors)
    // =========================================================================
    Route::get('/stories', [FrontStoryController::class, 'index'])->name('stories.index');
    Route::get('/stories/category/{id}/{slug?}', [FrontStoryController::class, 'category'])
        ->where('id', '[0-9]+')
        ->name('stories.categories.show');
    Route::get('/stories/tag/{id}/{slug?}', [FrontStoryController::class, 'tag'])
        ->where('id', '[0-9]+')
        ->name('stories.tags.show');
    Route::get('/stories/{id}/{slug?}', [FrontStoryController::class, 'show'])
        ->where('id', '[0-9]+')
        ->name('stories.show');
    Route::get('/stories/{id}/{slug}/chapters/{chapterNumber}', [FrontStoryController::class, 'readChapter'])
        ->where(['id' => '[0-9]+', 'chapterNumber' => '[0-9]+'])
        ->name('stories.chapters.show');

    // =========================================================================
    // 2. إدارة قصص وفصول العضو (Authenticated Members)
    // =========================================================================
    Route::middleware(['auth', 'verified'])->prefix('dashboard/stories')->name('member.stories.')->group(function () {
        // مسارات القراءة (بدون تقييد صارم)
        Route::get('/', [StoryController::class, 'index'])->name('index');
        Route::get('/create', [StoryController::class, 'create'])->name('create');
        Route::get('/{story}/edit', [StoryController::class, 'edit'])->name('edit');

        // مسارات الكتابة والتعديل والحذف والإرسال للمراجعة (مع throttle:20,1)
        Route::middleware('throttle:20,1')->group(function () {
            Route::post('/', [StoryController::class, 'store'])->name('store');
            Route::put('/{story}', [StoryController::class, 'update'])->name('update');
            Route::delete('/{story}', [StoryController::class, 'destroy'])->name('destroy');
            Route::post('/{story}/submit', [StoryController::class, 'submitForReview'])->name('submit');
        });

        // إدارة فصول الرواية أو القصة
        Route::prefix('/{story}/chapters')->name('chapters.')->group(function () {
            Route::get('/', [StoryChapterController::class, 'index'])->name('index');
            Route::get('/create', [StoryChapterController::class, 'create'])->name('create');
            Route::get('/{chapter}/edit', [StoryChapterController::class, 'edit'])->name('edit');

            Route::middleware('throttle:20,1')->group(function () {
                Route::post('/', [StoryChapterController::class, 'store'])->name('store');
                Route::put('/{chapter}', [StoryChapterController::class, 'update'])->name('update');
                Route::delete('/{chapter}', [StoryChapterController::class, 'destroy'])->name('destroy');
                Route::post('/{chapter}/submit', [StoryChapterController::class, 'submitForReview'])->name('submit');
            });
        });
    });
});
