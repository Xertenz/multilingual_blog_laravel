<?php

namespace App\Http\Controllers;

use App\Enums\ReportReason;
use App\Enums\ReportStatus;
use App\Models\Article;
use App\Models\Book;
use App\Models\Comment;
use App\Models\CommunityCase;
use App\Models\Game;
use App\Models\MediaSummary;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Enum;

class UserReportController extends Controller
{
    private const REPORTABLE_MAP = [
        'comment'        => Comment::class,
        'community_case' => CommunityCase::class,
        'article'        => Article::class,
        'book'           => Book::class,
        'game'           => Game::class,
        'media_summary'  => MediaSummary::class,
        'user'           => User::class,
    ];

    public function store(Request $request)
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        if (method_exists($user, 'isBanned') && $user->isBanned()) {
            return back()->with('error', 'حسابك مقيّد حالياً ولا يمكنك إرسال بلاغات.');
        }

        $validated = $request->validate([
            'reportable_type' => ['required', 'string', 'max:100'],
            'reportable_id'   => ['required', 'integer', 'min:1'],
            'reason_type'     => ['required', new Enum(ReportReason::class)],
            'details'         => ['nullable', 'string', 'max:500'],
        ]);

        [$morphAlias, $modelClass] = $this->resolveReportable($validated['reportable_type']);

        if (! $morphAlias || ! $modelClass) {
            return back()->with('error', 'نوع العنصر المُبلَغ عنه غير صالح.');
        }

        $target = $modelClass::find($validated['reportable_id']);

        if (! $target) {
            return back()->with('error', 'العنصر المطلوب الإبلاغ عنه غير موجود.');
        }

        if ($morphAlias === 'user' && (int) $target->id === (int) $user->id) {
            return back()->with('error', 'لا يمكنك الإبلاغ عن حسابك الشخصي.');
        }

        if (isset($target->user_id) && (int) $target->user_id === (int) $user->id) {
            return back()->with('error', 'لا يمكنك الإبلاغ عن محتوى خاص بك.');
        }

        $exists = Report::where('reporter_id', $user->id)
            ->where('reportable_type', $morphAlias)
            ->where('reportable_id', $target->id)
            ->where('status', ReportStatus::PENDING->value)
            ->exists();

        if ($exists) {
            return back()->with('error', 'لقد قمت بالإبلاغ عن هذا العنصر مسبقاً وهو قيد المراجعة.');
        }

        $cleanDetails = $this->cleanDetails($validated['details'] ?? null);

        Report::create([
            'reporter_id'     => $user->id,
            'reportable_type' => $morphAlias,
            'reportable_id'   => $target->id,
            'reason_type'     => $validated['reason_type'],
            'details'         => $cleanDetails !== '' ? $cleanDetails : null,
            'status'          => ReportStatus::PENDING->value,
        ]);

        return back()->with('success', 'تم إرسال البلاغ بنجاح، شكراً لمساعدتنا في الحفاظ على أمان المنصة.');
    }

    private function cleanDetails(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        $cleaned = strip_tags($value);
        $cleaned = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $cleaned) ?? '';

        return trim($cleaned);
    }

    private function resolveReportable(string $input): array
    {
        $normalized = strtolower(trim($input));

        if (isset(self::REPORTABLE_MAP[$normalized])) {
            return [$normalized, self::REPORTABLE_MAP[$normalized]];
        }

        $cleanedClass = match ($input) {
            'AppModelsComment'       => Comment::class,
            'AppModelsCommunityCase' => CommunityCase::class,
            default                  => ltrim($input, '\\'),
        };

        foreach (self::REPORTABLE_MAP as $alias => $class) {
            if ($cleanedClass === $class) {
                return [$alias, $class];
            }
        }

        return [null, null];
    }
}
