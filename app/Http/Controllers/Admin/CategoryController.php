<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class CategoryController extends Controller
{
    /**
     * الأقسام المعتمدة في النظام الموحد
     */
    private function sections(): array
    {
        return [
            'article'        => 'Articles',
            'book'           => 'Books',
            'community_case' => 'Community Cases',
            'game'           => 'Games',
            'media_summary'  => 'Media Summaries',

            'story'          => 'Stories & Novels'
        ];
    }

    public function index(Request $request)
    {
        $sections = $this->sections();
        $selectedSection = $request->query('section');

        $query = Category::with(['translations', 'currentTranslation', 'author'])
            ->orderBy('section')
            ->orderBy('sort_order')
            ->orderByDesc('id');

        if ($selectedSection && array_key_exists($selectedSection, $sections)) {
            $query->where('section', $selectedSection);
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->query('search'));
            $query->where(function ($q) use ($term) {
                $q->where('label', 'LIKE', "%{$term}%")
                    ->orWhereHas('translations', function ($tQuery) use ($term) {
                        $tQuery->where('name', 'LIKE', "%{$term}%");
                    });
            });
        }

        $categories = $query->paginate(15)->withQueryString();
        $locales = LaravelLocalization::getSupportedLocales();

        return view('admin.categories.index', compact(
            'categories',
            'sections',
            'selectedSection',
            'locales'
        ));
    }

    public function create()
    {
        $sections = $this->sections();
        $locales = LaravelLocalization::getSupportedLocales();

        return view('admin.categories.create', compact('sections', 'locales'));
    }

    public function store(Request $request)
    {
        $sections = $this->sections();
        $validLocales = LaravelLocalization::getSupportedLanguagesKeys();

        $validated = $request->validate([
            'section'             => ['required', 'string', Rule::in(array_keys($sections))],
            'label'               => ['required', 'string', 'max:255', 'unique:categories,label'],
            'sort_order'          => ['nullable', 'integer', 'min:0'],
            'is_active'           => ['nullable', 'boolean'],
            'translations'        => ['required', 'array'],
            'translations.*.name' => ['nullable', 'string', 'max:255'],
        ]);

        $hasAtLeastOneName = collect($validated['translations'] ?? [])
            ->pluck('name')
            ->filter(fn($name) => filled(trim((string) $name)))
            ->isNotEmpty();

        if (! $hasAtLeastOneName) {
            return back()
                ->withInput()
                ->withErrors(['translations' => __('Please provide a category name in at least one language.')]);
        }

        DB::transaction(function () use ($request, $validated, $validLocales) {
            $category = Category::create([
                'section'    => $validated['section'],
                'user_id'    => Auth::id(),
                'label'      => trim($validated['label']),
                'sort_order' => (int) ($validated['sort_order'] ?? 0),
                'is_active'  => $request->boolean('is_active', true),
            ]);

            foreach ($validated['translations'] as $localeCode => $data) {
                if (! in_array($localeCode, $validLocales, true)) {
                    continue;
                }

                $name = trim((string) ($data['name'] ?? ''));
                if ($name === '') {
                    continue;
                }

                $category->translations()->create([
                    'locale' => $localeCode,
                    'name'   => $name,
                ]);
            }
        });

        return redirect()
            ->route('admin.categories.index', ['section' => $validated['section']])
            ->with('success', __('Category created successfully.'));
    }

    public function edit(Category $category)
    {
        $category->load('translations');
        $sections = $this->sections();
        $locales = LaravelLocalization::getSupportedLocales();
        $translations = $category->translations->keyBy('locale');

        return view('admin.categories.edit', compact(
            'category',
            'sections',
            'locales',
            'translations'
        ));
    }

    public function update(Request $request, Category $category)
    {
        $sections = $this->sections();
        $validLocales = LaravelLocalization::getSupportedLanguagesKeys();

        $validated = $request->validate([
            'section'             => ['required', 'string', Rule::in(array_keys($sections))],
            'label'               => ['required', 'string', 'max:255', Rule::unique('categories', 'label')->ignore($category->id)],
            'sort_order'          => ['nullable', 'integer', 'min:0'],
            'is_active'           => ['nullable', 'boolean'],
            'translations'        => ['required', 'array'],
            'translations.*.name' => ['nullable', 'string', 'max:255'],
        ]);

        $hasAtLeastOneName = collect($validated['translations'] ?? [])
            ->pluck('name')
            ->filter(fn($name) => filled(trim((string) $name)))
            ->isNotEmpty();

        if (! $hasAtLeastOneName) {
            return back()
                ->withInput()
                ->withErrors(['translations' => __('Please provide a category name in at least one language.')]);
        }

        DB::transaction(function () use ($request, $validated, $validLocales, $category) {
            $category->update([
                'section'    => $validated['section'],
                'label'      => trim($validated['label']),
                'sort_order' => (int) ($validated['sort_order'] ?? 0),
                'is_active'  => $request->boolean('is_active', false),
            ]);

            foreach ($validated['translations'] as $localeCode => $data) {
                if (! in_array($localeCode, $validLocales, true)) {
                    continue;
                }

                $name = trim((string) ($data['name'] ?? ''));

                if ($name === '') {
                    $category->translations()->where('locale', $localeCode)->delete();
                    continue;
                }

                $category->translations()->updateOrCreate(
                    ['locale' => $localeCode],
                    ['name' => $name]
                );
            }
        });

        return redirect()
            ->route('admin.categories.index', ['section' => $validated['section']])
            ->with('success', __('Category updated successfully.'));
    }

    public function destroy(Category $category)
    {
        $section = $category->section;

        DB::transaction(function () use ($category) {
            $category->translations()->delete();
            $category->delete();
        });

        return redirect()
            ->route('admin.categories.index', ['section' => $section])
            ->with('success', __('Category deleted successfully.'));
    }
}
