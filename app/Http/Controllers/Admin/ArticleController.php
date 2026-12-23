<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CaseStatus;
use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Services\ContentNotificationDispatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with([
            'translations',
            'author',
            'category.translations',
            'category.currentTranslation',
            'tags.translations',
            'tags.currentTranslation'
        ])
            ->withCount([
                'media as content_imgs_count' => function ($q) {
                    $q->where('collection_name', 'content_imgs');
                },
                'locations',
                'timelines'
            ])
            ->latest()
            ->paginate(10);
        $supportedLocales = \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getSupportedLocales();
        return view("admin.articles.index", compact('articles', 'supportedLocales'));
    }

    public function create(Request $request)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك بإنشاء المقالات الأساسية.');
        }

        $cats = Category::forSection('article')->active()->ordered()->with(['currentTranslation', 'translations'])->get();
        $tags = Tag::forSection('article')->active()->with(['currentTranslation', 'translations'])->get();

        return view('admin.articles.create', compact('cats', 'tags'));
    }

    public function store(Request $request)
    {
        // 🔒 التحقق الأمني
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك بإنشاء المقالات الأساسية.');
        }

        $status = $request->input('status', 'draft');

        $request->validate([
            'category_id' => 'required|integer|exists:categories,id',

            'tags' => 'nullable|array',
            'tags.*' => 'integer|exists:tags,id',

            'featured_img' => "required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120",
            'label' => 'required|string|unique:articles,label',
            //'status' => 'required|in:draft,pending,published',
            'status' => ['required', new Enum(ContentStatus::class)],
            'case_status' => ['required', new Enum(CaseStatus::class)],
        ]);

        $article = Article::create([
            'category_id' => (int)$request->category_id,
            'user_id' => Auth::id(),
            'label' => trim($request->label),
            'views' => 0,
            'status' => $status,
            'case_status' => $request->input('case_status', CaseStatus::UNSOLVED->value),
        ]);


        // حفظ المواقع الجغرافية المتعددة
        if ($request->has('locations') && is_array($request->locations)) {
            foreach ($request->locations as $locData) {
                if (!empty($locData['latitude']) && !empty($locData['longitude'])) {
                    $location = $article->locations()->create([
                        'latitude' => $locData['latitude'],
                        'longitude' => $locData['longitude'],
                    ]);

                    // حفظ الترجمة الأساسية للموقع (حسب لغة التطبيق الحالية)
                    $location->translations()->create([
                        'locale' => app()->getLocale(),
                        'title' => $locData['title'] ?? 'Crime Location',
                        'description' => $locData['description'] ?? null,
                    ]);
                }
            }
        }


        if ($request->has('tags')) {
            $article->tags()->sync($request->tags);
        }

        $file = $request->file('featured_img');
        $file_ext = strtolower($file->getClientOriginalExtension());
        $fileName = uniqid() . '.' . $file_ext;

        $article->addMedia($file)
            ->usingFileName($fileName)
            ->withResponsiveImages()
            ->toMediaCollection("featured_imgs");

        if ($article->status === ContentStatus::PUBLISHED) {
            $this->dispatchReadyTranslationsForArticle($article);
        }

        return to_route('admin.articles.index')->with('success', 'Article Created Successfully.');
    }

    public function edit(Request $request, int $article_id)
    {
        $user = $request->user();

        if (!$user->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك بتعديل المقالات.');
        }

        $article = Article::with(['category', 'tags'])->findOrFail($article_id);

        $cats = Category::forSection('article')
            ->active()
            ->ordered()
            ->with(['currentTranslation', 'translations'])
            ->get();

        $tags = Tag::forSection('article')
            ->active()
            ->with(['currentTranslation', 'translations'])
            ->get();

        return view('admin.articles.edit', compact('article', 'cats', 'tags'));
    }

    public function update(Request $request, int $article_id)
    {
        $user = $request->user();

        if (!$user->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك بتحديث المقالات الأساسية.');
        }

        $article = Article::findOrFail($article_id);

        $status = $request->input('status', $article->status?->value ?? $article->status);

        $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'featured_img' => "nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120",
            'label' => [
                'required',
                'string',
                Rule::unique('articles', 'label')->ignore($article_id),
            ],
            'tags' => 'nullable|array',
            'tags.*' => 'integer|exists:tags,id',
            'status' => ['required', new Enum(ContentStatus::class)],
            'case_status' => ['required', new Enum(CaseStatus::class)],
        ]);

        try {
            // ✅ 1. تحديث الحقول الأساسية عبر Mass Update
            Article::where('id', $article_id)->update([
                'category_id' => (int) $request->category_id,
                'label'       => trim($request->label),
                'status'      => $status,
                'case_status' => $request->input('case_status', $article->case_status?->value ?? CaseStatus::UNSOLVED->value),
            ]);

            $article->refresh();

            // ✅ 2. تحديث الصورة (إن وُجدت) — يبقى على طريقة الكائن لأن MediaLibrary يحتاج instance
            if ($request->hasFile('featured_img')) {
                if ($article->hasMedia('featured_imgs')) {
                    $article->clearMediaCollection('featured_imgs');
                }

                $file = $request->file('featured_img');
                $file_ext = strtolower($file->getClientOriginalExtension());
                $fileName = uniqid() . '.' . $file_ext;

                $article->addMedia($file)
                    ->usingFileName($fileName)
                    ->withResponsiveImages()
                    ->toMediaCollection("featured_imgs");
            }

            // ✅ 3. تحديث المواقع (حذف القديم + إضافة الجديد)
            $article->locations()->each(function ($location) {
                $location->translations()->delete();
                $location->delete();
            });

            if ($request->has('locations') && is_array($request->locations)) {
                foreach ($request->locations as $locData) {
                    if (!empty($locData['latitude']) && !empty($locData['longitude'])) {
                        $location = $article->locations()->create([
                            'latitude' => $locData['latitude'],
                            'longitude' => $locData['longitude'],
                        ]);

                        $location->translations()->create([
                            'locale' => app()->getLocale(),
                            'title' => $locData['title'] ?? 'موقع الجريمة',
                            'description' => $locData['description'] ?? null,
                        ]);
                    }
                }
            }

            // ✅ 4. تحديث الوسوم
            $article->tags()->sync($request->input('tags', []));

            if ($article->status === ContentStatus::PUBLISHED) {
                $this->dispatchReadyTranslationsForArticle($article);
            }

            return to_route('admin.articles.index')->with('success', 'Article Updated Successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update article: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, int $article_id)
    {
        // 🔒 حصر الحذف حصراً بالمشرف والمحرر
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك بحذف المقالات.');
        }

        try {
            $article = Article::with('locations.translations', 'timelines.translations')->findOrFail($article_id);

            DB::transaction(function () use ($article) {
                foreach ($article->locations as $location) {
                    $location->translations()->delete();
                    $location->delete();
                }

                foreach ($article->timelines as $timeline) {
                    $timeline->translations()->delete();
                    $timeline->delete();
                }

                $article->tags()->detach();
                $article->clearMediaCollection('featured_imgs');
                $article->clearMediaCollection('content_imgs');

                $article->delete();
            });

            return to_route('admin.articles.index')->with('success', 'Article Deleted Successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete article. Please try again.');
        }
    }

    public function uploadContentImg(Request $request)
    {
        // 🔒 حماية رفع صور المحتوى لتكون مخصصة للكاتب/المحرر/الأدمن فقط
        if (!$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403, 'غير مسموح لك برفع صور للمحتوى.');
        }

        $request->validate([
            'article_id' => 'required|numeric|exists:articles,id',
            'content_img' => "required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048"
        ]);

        $article = Article::findOrFail($request->article_id);
        if ($request->hasFile('content_img')) {
            $file = $request->file('content_img');
            $file_ext = strtolower($file->getClientOriginalExtension());
            $fileName = uniqid() . '.' . $file_ext;

            $article->addMedia($file)
                ->usingFileName($fileName)
                ->withResponsiveImages()
                ->toMediaCollection("content_imgs");
        }

        //$article_media = Article::findOrFail($request->article_id)->getMedia('content_imgs');
        $article_media = $article->getMedia('content_imgs');

        return response()->json(['content_imgs' => $article_media]);
    }

    public function getArticleContentImgs(Request $request)
    {
        $article_content_imgs = Article::findOrFail($request->article_id)->getMedia('content_imgs')->all();
        return response()->json($article_content_imgs);
    }

    public function deleteContentImg(Request $request)
    {
        $content_img_id = $request->content_img_id;
        $content_img = Media::find($content_img_id);
        if ($content_img) {
            $content_img->delete();
            return response()->json(['message' => 'media deleted successfully']);
        } else {
            return response()->json(['error' => 'error in delete media']);
        }
    }

    public function get_content_img_info(Request $request)
    {
        $content_img_id = (int)$request->content_img_id;
        $media = Media::find($content_img_id);
        return response()->json($media);
    }

    public function pending(Request $request)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك بمراجعة المقالات.');
        }

        $articles = Article::with(['translations', 'author'])
            ->where('status', ContentStatus::PENDING->value)
            ->latest()
            ->paginate(10);

        return view('admin.articles.pending', compact('articles'));
    }

    public function approve(Request $request, int $article_id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك بالموافقة على المقالات.');
        }

        $article = Article::findOrFail($article_id);
        $article->update(['status' => ContentStatus::PUBLISHED->value]);

        $this->dispatchReadyTranslationsForArticle($article);

        return redirect()->route('admin.articles.pending')->with('success', 'Article approved and published successfully.');
    }

    public function reject(Request $request, int $article_id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك برفض المقالات.');
        }

        $article = Article::findOrFail($article_id);
        $article->update(['status' => ContentStatus::DRAFT->value]);

        return redirect()->route('admin.articles.pending')->with('success', 'Article rejected and moved back to draft.');
    }

    private function dispatchReadyTranslationsForArticle(Article $article): void
    {
        $article->loadMissing('translations');

        foreach ($article->translations as $translation) {
            if ($translation->status === ContentStatus::PUBLISHED && is_null($translation->notification_sent_at)) {
                app(ContentNotificationDispatcher::class)->dispatchIfReady(
                    translation: $translation,
                    contentType: 'article',
                    translationTable: 'article_translations',
                    parentRelation: 'article',
                    parentTable: 'articles',
                    parentForeignKey: 'article_id',
                );
            }
        }
    }














    public function pendingTranslations(Request $request)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك بمراجعة الترجمات.');
        }

        $translations = \App\Models\ArticleTranslation::with(['article', 'author'])
            ->whereIn('status', [
                ContentStatus::PENDING->value,
                ContentStatus::REJECTED->value, // اختياري: لإظهار المرفوضة للمراجعة أيضاً
            ])
            ->latest()
            ->paginate(15);

        return view('admin.articles.pending-translations', compact('translations'));
    }

    public function approveTranslation(Request $request, int $translation_id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك باعتماد الترجمات.');
        }

        $translation = \App\Models\ArticleTranslation::with('article')->findOrFail($translation_id);
        $translation->update([
            'status' => ContentStatus::PUBLISHED->value,
            'rejection_reason' => null,
        ]);

        app(ContentNotificationDispatcher::class)->dispatchIfReady(
            translation: $translation,
            contentType: 'article',
            translationTable: 'article_translations',
            parentRelation: 'article',
            parentTable: 'articles',
            parentForeignKey: 'article_id',
        );

        return back()->with('success', 'تم اعتماد ونشر الترجمة بنجاح.');
    }

    public function rejectTranslation(Request $request, int $translation_id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك برفض الترجمات.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $translation = \App\Models\ArticleTranslation::findOrFail($translation_id);
        $translation->update([
            'status' => ContentStatus::REJECTED->value,
            'rejection_reason' => isset($validated['rejection_reason'])
                ? trim($validated['rejection_reason'])
                : null,
        ]);

        return back()->with('success', 'تم رفض الترجمة وحفظ السبب.');
    }
}
