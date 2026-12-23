<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

trait GuardsMemberActions
{
    protected function ensureAuthenticatedMember()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        return null;
    }

    protected function ensureNotBanned(string $errorFlashKey = 'error', ?string $translationKey = null): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if (method_exists($user, 'isBanned') && $user->isBanned()) {
            $reason = $user->activePenalty?->reason ?? '';
            $message = $translationKey
                ? __($translationKey, ['reason' => $reason])
                : ($reason !== '' ? $reason : 'حسابك مقيّد حالياً ولا يمكنك تنفيذ هذا الإجراء.');

            session()->flash($errorFlashKey, $message);

            return false;
        }

        return true;
    }

    protected function hitRateLimit(string $bucket, int $maxAttempts, int $decaySeconds = 60, ?string $message = null): bool
    {
        $userId = Auth::id() ?? 0;
        $key = "lw:{$bucket}:{$userId}";

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            session()->flash(
                'error',
                $message ?? "تم تجاوز الحد المسموح من المحاولات. حاول مجدداً بعد {$seconds} ثانية."
            );

            return false;
        }

        RateLimiter::hit($key, $decaySeconds);

        return true;
    }

    protected function cleanText(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        $cleaned = strip_tags($value);
        $cleaned = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $cleaned) ?? '';

        return trim($cleaned);
    }

    protected function cleanBody(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        $cleaned = strip_tags($value);
        $cleaned = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $cleaned) ?? '';

        return trim($cleaned);
    }
}
