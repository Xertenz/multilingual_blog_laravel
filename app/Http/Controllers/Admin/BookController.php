<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Tag;
use App\Services\ContentNotificationDispatcher;
use App\Traits\SanitizesFaqs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class BookController extends Controller
{
    use SanitizesFaqs;
    /**
     * عرض قائمة الكتب في لوحة التحكم
     */
    public function index()
    {
        $books = Book::with([
            'translations',
            'media',
            'category.translations',
            'category.currentTranslation',
            'tags.translations',
            'tags.currentTranslation',
        ])->latest()->paginate(10);

        $supportedLocales = LaravelLocalization::getSupportedLocales();

        return view('admin.books.index', compact('books', 'supportedLocales'));
    }

    /**
     * عرض صفحة إنشاء كتاب جديد
     */
    public function create()
    {
        $locales = LaravelLocalization::getSupportedLocales();

        $bookCategories = Category::forSection('book')
            ->active()
            ->ordered()
            ->with(['currentTranslation', 'translations'])
            ->get();

        $tags = Tag::forSection('book')
            ->active()
            ->with(['currentTranslation', 'translations'])
            ->get();

        return view('admin.books.create', compact('locales', 'bookCategories', 'tags'));
    }

    /**
     * حفظ الكتاب الجديد في قاعدة البيانات
     */
    public function store(Request $request)
    {
        $validLocales = LaravelLocalization::getSupportedLanguagesKeys();

        // 1. قواعد التحقق العامة والفرعية (جعل حقول الترجمة اختيارية nullable)
        $rules = [
            'label'            => 'required|string|max:255|unique:books,label',
            'category_id'      => 'required|integer|exists:categories,id',
            'tags'             => 'nullable|array',
            'tags.*'           => 'integer|exists:tags,id',
            'published_year'   => 'nullable|integer|min:1500|max:' . (date('Y') + 1),
            'pages_count'      => 'nullable|integer|min:1',
            'cover_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'           => ['sometimes', new Enum(ContentStatus::class)],

            'translations.*.title'         => 'nullable|string|max:255',
            'translations.*.author'        => 'nullable|string|max:255',
            'translations.*.summary'       => 'nullable|string',
            'translations.*.affiliate_url' => 'nullable|url',
            'translations.*.price'         => 'nullable|numeric|min:0',
            'translations.*.currency'      => 'nullable|string|max:10',
            //'translations.*.slug'          => 'nullable|string|max:255|unique:book_translations,slug',
            'translations.*.status'        => ['sometimes', new Enum(ContentStatus::class)],

            'translations.*.faqs'            => 'nullable|array',
            'translations.*.faqs.*.question' => 'nullable|string|max:500|required_with:translations.*.faqs.*.answer',
            'translations.*.faqs.*.answer'   => 'nullable|string|max:5000|required_with:translations.*.faqs.*.question',
            'translations.*.rejection_reason' => 'nullable|string|max:1000',
        ];

        $request->validate($rules);

        // التحقق الديناميكي من عدم تكرار الـ slug لكل لغة أثناء الإنشاء
        if ($request->has('translations')) {
            foreach ($request->translations as $localeCode => $transData) {
                if (in_array($localeCode, $validLocales, true) && !empty($transData['slug'])) {
                    $request->validate([
                        "translations.{$localeCode}.slug" => [
                            'nullable',
                            'string',
                            'max:255',
                            Rule::unique('book_translations', 'slug')->where('locale', $localeCode),
                        ],
                    ]);
                }
            }
        }

        // 2. إنشاء السجل العام للكتاب
        $book = Book::create([
            'user_id'        => Auth::id(),
            'category_id'    => (int) $request->category_id,
            'label'          => $request->label,
            'published_year' => $request->published_year,
            'pages_count'    => (int) $request->pages_count,
            //'status'         => $request->input('status', ContentStatus::DRAFT->value),
            'status' => $this->sanitizeStatusForUser(
                $request,
                $request->input('status'),
                ContentStatus::DRAFT->value
            ),
        ]);

        // ربط الوسوم بوليمورفياً عبر جدول taggables
        if ($request->has('tags')) {
            $book->tags()->sync($request->input('tags', []));
        }

        // 3. رفع غلاف الكتاب باستخدام Spatie Media Library
        if ($request->hasFile('cover_image')) {
            $book->addMediaFromRequest('cover_image')
                ->toMediaCollection('cover_imgs');
        }

        // 4. حفظ الترجمات للغات التي أدخلها المشرف فقط
        if ($request->has('translations')) {
            foreach ($request->translations as $localeCode => $transData) {
                if (!in_array($localeCode, $validLocales) || empty($transData['title'])) {
                    continue;
                }

                $slugSource = !empty($transData['slug']) ? $transData['slug'] : $transData['title'];
                $slug = (string) Str::of($slugSource)->slug('-');

                $cleanFaqs = $this->sanitizeFaqs($transData['faqs'] ?? []);

                $translation = $book->translations()->create([
                    'user_id'       => Auth::id(),
                    'locale'        => $localeCode,
                    'title'         => trim($transData['title']),
                    'book_author'   => trim($transData['author'] ?? ''),
                    'slug'          => trim($slug),
                    'summary'       => $transData['summary'] ?? null,
                    'affiliate_url' => $transData['affiliate_url'] ?? null,
                    'price'         => $transData['price'] ?? null,
                    'currency'      => $transData['currency'] ?? 'USD',
                    //'status'        => $transData['status'] ?? ContentStatus::DRAFT->value,
                    'status' => $this->sanitizeStatusForUser(
                        $request,
                        $transData['status'] ?? null,
                        ContentStatus::DRAFT->value
                    ),
                    'faqs'          => $cleanFaqs ?: null,
                ]);

                // رفع غلاف خاص لهذه الترجمة
                if ($request->hasFile("translations.{$localeCode}.cover_image")) {
                    $translation->clearMediaCollection('cover_imgs');
                    $translation->addMediaFromRequest("translations.{$localeCode}.cover_image")
                        ->toMediaCollection('cover_imgs');
                }
            }
        }

        // ✅ إرسال إشعارات الترجمات الجاهزة إذا كان الكتاب منشوراً
        $this->dispatchReadyTranslationsForBook($book);

        return redirect()->route('admin.books.index')
            ->with('success', __('Book created successfully.'));
    }

    /**
     * عرض صفحة تعديل الكتاب
     */
    public function edit(Book $book)
    {
        $book->load([
            'translations',
            'media',
            'category.currentTranslation',
            'tags.currentTranslation'
        ]);
        $locales = LaravelLocalization::getSupportedLocales();

        $bookCategories = Category::forSection('book')
            ->active()
            ->ordered()
            ->with(['currentTranslation', 'translations'])
            ->get();

        $tags = Tag::forSection('book')
            ->active()
            ->with(['currentTranslation', 'translations'])
            ->get();

        $translations = $book->translations->keyBy('locale');

        return view('admin.books.edit', compact('book', 'locales', 'translations', 'bookCategories', 'tags'));
    }

    /**
     * تحديث بيانات الكتاب والترجمات
     */
    public function update(Request $request, Book $book)
    {
        $validLocales = LaravelLocalization::getSupportedLanguagesKeys();

        $rules = [
            'label'            => ['required', 'string', 'max:255', Rule::unique('books', 'label')->ignore($book->id)],
            'category_id'      => 'required|integer|exists:categories,id',
            'tags'             => 'nullable|array',
            'tags.*'           => 'integer|exists:tags,id',
            'published_year'   => 'nullable|integer|min:1500|max:' . (date('Y') + 1),
            'pages_count'      => 'nullable|integer|min:1',
            'cover_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'           => ['sometimes', new Enum(ContentStatus::class)],

            'translations.*.title'            => 'nullable|string|max:255',
            'translations.*.author'           => 'nullable|string|max:255',
            'translations.*.summary'          => 'nullable|string',
            'translations.*.affiliate_url'    => 'nullable|url',
            'translations.*.price'            => 'nullable|numeric|min:0',
            'translations.*.currency'         => 'nullable|string|max:10',
            'translations.*.status'           => ['sometimes', new Enum(ContentStatus::class)],

            'translations.*.faqs'             => 'nullable|array',
            'translations.*.faqs.*.question'  => 'nullable|string|max:500|required_with:translations.*.faqs.*.answer',
            'translations.*.faqs.*.answer'    => 'nullable|string|max:5000|required_with:translations.*.faqs.*.question',
            'translations.*.rejection_reason' => 'nullable|string|max:1000',
        ];

        $request->validate($rules);

        // التحقق الديناميكي من عدم تكرار الـ slug لكل لغة أثناء التعديل
        if ($request->has('translations')) {
            foreach ($request->translations as $localeCode => $transData) {
                if (!empty($transData['slug'])) {
                    $currentTransId = $book->translations()->where('locale', $localeCode)->value('id');
                    $request->validate([
                        "translations.{$localeCode}.slug" => Rule::unique('book_translations', 'slug')
                            ->where('locale', $localeCode)
                            ->ignore($currentTransId),
                    ]);
                }
            }
        }

        // 1. تحديث البيانات العامة
        $canModerate = $request->user()?->hasRole(['super-admin', 'editor']) ?? false;
        $currentBookStatus = $book->status?->value ?? ContentStatus::DRAFT->value;
        $writerCanToggleBookStatus = in_array($currentBookStatus, [
            ContentStatus::DRAFT->value,
            ContentStatus::PENDING->value,
        ], true);

        $nextBookStatus = ($canModerate || $writerCanToggleBookStatus)
            ? $this->sanitizeStatusForUser($request, $request->input('status'), $currentBookStatus)
            : $currentBookStatus;

        $book->update([
            'category_id'    => (int) $request->category_id,
            'label'          => $request->label,
            'published_year' => $request->published_year,
            'pages_count'    => (int) $request->pages_count,
            'status'         => $nextBookStatus,
        ]);

        // تحديث الوسوم بوليمورفياً عبر جدول taggables
        $book->tags()->sync($request->input('tags', []));

        // 2. تحديث صورة الغلاف إن وُجدت
        if ($request->hasFile('cover_image')) {
            $book->clearMediaCollection('cover_imgs');
            $book->addMediaFromRequest('cover_image')
                ->toMediaCollection('cover_imgs');
        }

        // 3. تحديث أو إنشاء أو حذف الترجمات بناءً على إدخال المشرف
        if ($request->has('translations')) {
            $existingStatuses = $book->translations()
                ->pluck('status', 'locale')
                ->map(fn($status) => $status instanceof \BackedEnum ? $status->value : $status);

            foreach ($request->translations as $localeCode => $transData) {
                if (!in_array($localeCode, $validLocales)) {
                    continue;
                }

                if (empty($transData['title'])) {
                    $book->translations()->where('locale', $localeCode)->delete();
                    continue;
                }

                $slugSource = !empty($transData['slug']) ? $transData['slug'] : $transData['title'];
                $slug = (string) Str::of($slugSource)->slug('-');

                $cleanFaqs = $this->sanitizeFaqs($transData['faqs'] ?? []);

                $existingStatus = $existingStatuses[$localeCode] ?? ContentStatus::DRAFT->value;
                $rawStatus = $transData['status'] ?? $existingStatus;
                $writerCanToggleTransStatus = in_array($existingStatus, [
                    ContentStatus::DRAFT->value,
                    ContentStatus::PENDING->value,
                ], true);

                $newStatus = ($canModerate || $writerCanToggleTransStatus)
                    ? $this->sanitizeStatusForUser($request, $rawStatus, $existingStatus)
                    : $existingStatus;

                $rejectionReason = ($canModerate && $newStatus === ContentStatus::REJECTED->value)
                    ? (isset($transData['rejection_reason']) ? trim($transData['rejection_reason']) : null)
                    : null;

                $translation = $book->translations()->updateOrCreate(
                    ['locale' => $localeCode],
                    [
                        'title'            => trim($transData['title']),
                        'book_author'      => trim($transData['author'] ?? ''),
                        'slug'             => trim($slug),
                        'summary'          => $transData['summary'] ?? null,
                        'affiliate_url'    => $transData['affiliate_url'] ?? null,
                        'price'            => $transData['price'] ?? null,
                        'currency'         => $transData['currency'] ?? 'USD',
                        'status'           => $newStatus,
                        'faqs'             => $cleanFaqs ?: null,
                        'rejection_reason' => $rejectionReason,
                    ]
                );

                // 🖼️ معالجة رفع أو تحديث صورة الغلاف الخاصة بهذه الترجمة أثناء التعديل
                if ($request->hasFile("translations.{$localeCode}.cover_image")) {
                    $translation->clearMediaCollection('cover_imgs');
                    $translation->addMediaFromRequest("translations.{$localeCode}.cover_image")
                        ->toMediaCollection('cover_imgs');
                }
            }
        }

        $book->refresh();

        // ✅ إرسال إشعارات الترجمات الجاهزة بعد التحقق من حالة الكتاب والترجمة و notification_sent_at
        $this->dispatchReadyTranslationsForBook($book);

        return redirect()->route('admin.books.index')
            ->with('success', __('Book updated successfully.'));
    }

    /**
     * حذف الكتاب مع صوره وترجماته
     */
    public function destroy(Book $book)
    {
        $book->tags()->detach();
        $book->clearMediaCollection('cover_imgs');
        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', __('Book deleted successfully.'));
    }

    // ✅ فحص حالة الكتاب وحالة الترجمة و notification_sent_at قبل تمريرها للمُرسِل
    private function dispatchReadyTranslationsForBook(Book $book): void
    {
        $bookStatus = $book->status instanceof ContentStatus
            ? $book->status
            : ContentStatus::tryFrom((string) $book->status);

        if ($bookStatus !== ContentStatus::PUBLISHED) {
            return;
        }

        $book->load('translations');

        foreach ($book->translations as $translation) {
            $translationStatus = $translation->status instanceof ContentStatus
                ? $translation->status
                : ContentStatus::tryFrom((string) $translation->status);

            if ($translationStatus === ContentStatus::PUBLISHED && is_null($translation->notification_sent_at)) {
                app(ContentNotificationDispatcher::class)->dispatchIfReady(
                    translation: $translation,
                    contentType: 'book',
                    translationTable: 'book_translations',
                    parentRelation: 'book',
                    parentTable: 'books',
                    parentForeignKey: 'book_id',
                );
            }
        }
    }

    public function pendingTranslations(Request $request)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك بمراجعة ترجمات الكتب.');
        }

        $translations = \App\Models\BookTranslation::with(['book', 'author'])
            ->whereIn('status', [
                ContentStatus::PENDING->value,
                ContentStatus::REJECTED->value,
            ])
            ->latest()
            ->paginate(15);

        return view('admin.books.pending-translations', compact('translations'));
    }

    public function approveTranslation(Request $request, int $translation_id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك باعتماد ترجمات الكتب.');
        }

        $translation = \App\Models\BookTranslation::with('book')->findOrFail($translation_id);
        $translation->update([
            'status' => ContentStatus::PUBLISHED->value,
            'rejection_reason' => null,
        ]);

        app(ContentNotificationDispatcher::class)->dispatchIfReady(
            translation: $translation,
            contentType: 'book',
            translationTable: 'book_translations',
            parentRelation: 'book',
            parentTable: 'books',
            parentForeignKey: 'book_id',
        );

        return back()->with('success', 'تم اعتماد ونشر ترجمة الكتاب بنجاح.');
    }

    public function rejectTranslation(Request $request, int $translation_id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك برفض ترجمات الكتب.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $translation = \App\Models\BookTranslation::findOrFail($translation_id);
        $translation->update([
            'status' => ContentStatus::REJECTED->value,
            'rejection_reason' => isset($validated['rejection_reason'])
                ? trim($validated['rejection_reason'])
                : null,
        ]);

        return back()->with('success', 'تم رفض ترجمة الكتاب وحفظ السبب.');
    }

    public function pending(Request $request)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك بمراجعة الكتب المعلقة.');
        }

        $books = Book::with([
            'translations',
            'media',
            'category.translations',
            'category.currentTranslation',
            'tags.translations',
            'tags.currentTranslation',
        ])
            ->where('status', ContentStatus::PENDING->value)
            ->latest()
            ->paginate(10);

        $supportedLocales = LaravelLocalization::getSupportedLocales();

        return view('admin.books.index', compact('books', 'supportedLocales'));
    }

    private function sanitizeStatusForUser(Request $request, ?string $status, string $fallback): string
    {
        $canModerate = $request->user()?->hasRole(['super-admin', 'editor']) ?? false;
        $value = $status ?: $fallback;

        if ($canModerate) {
            return $value;
        }

        return in_array($value, [ContentStatus::DRAFT->value, ContentStatus::PENDING->value], true)
            ? $value
            : ContentStatus::PENDING->value;
    }
}
