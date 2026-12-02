<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Internship extends Model
{
    protected $fillable = [
        'organisation_id', 'title', 'field', 'description', 'location',
        'eligible_courses', 'slots_total', 'duration_weeks', 'closes_at', 'status',
        'responsibilities', 'required_qualifications', 'payment_information', 'application_requirements',
    ];

    protected function casts(): array
    {
        return [
            'eligible_courses' => 'array',
            'closes_at' => 'date',
        ];
    }

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organisation_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(InternshipApplication::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'open')->whereDate('closes_at', '>=', today());
    }

    public function getSlotsLeftAttribute(): int
    {
        return max(0, $this->slots_total - $this->applications()->whereIn('status', ['offered', 'placed'])->count());
    }

    public function matchScore(?User $student = null, ?string $course = null, ?string $academicInterests = null): int
    {
        $studentCourse = trim($course ?? $student?->course ?? '');
        $eligibleCourses = collect($this->eligible_courses ?? [])
            ->filter(fn (mixed $eligibleCourse): bool => filled($eligibleCourse))
            ->map(fn (mixed $eligibleCourse): string => trim((string) $eligibleCourse));

        if ($studentCourse === '') {
            return 20;
        }

        $normalizedStudentCourse = $this->normalizeMatchText($studentCourse);

        foreach ($eligibleCourses as $eligibleCourse) {
            $normalizedEligibleCourse = $this->normalizeMatchText($eligibleCourse);

            if ($normalizedEligibleCourse !== '' && $normalizedStudentCourse === $normalizedEligibleCourse) {
                return 100;
            }

            if ($normalizedEligibleCourse !== ''
                && (Str::contains($normalizedStudentCourse, $normalizedEligibleCourse)
                    || Str::contains($normalizedEligibleCourse, $normalizedStudentCourse))) {
                return 90;
            }
        }

        $requirements = $this->normalizeMatchText(collect([
            $this->field,
            $this->required_qualifications,
            $this->application_requirements,
            $this->description,
            $academicInterests,
        ])->filter()->implode(' '));

        if ($requirements !== '' && $requirements === $normalizedStudentCourse) {
            return 100;
        }

        if ($requirements !== '' && Str::contains($requirements, $normalizedStudentCourse)) {
            return 100;
        }

        $studentTokens = collect(preg_split('/\s+/', $normalizedStudentCourse, -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn (string $token): bool => strlen($token) >= 3);

        $matchedRequirementTokens = $studentTokens->filter(
            fn (string $token): bool => Str::contains($requirements, $token),
        )->count();

        if ($matchedRequirementTokens > 0) {
            return min(80, 55 + ($matchedRequirementTokens * 10));
        }

        return 20;
    }

    private function normalizeMatchText(?string $text): string
    {
        $text = mb_strtolower(trim((string) $text));
        $text = preg_replace('/[^a-z0-9]+/', ' ', $text) ?? '';

        return trim(preg_replace('/\s+/', ' ', $text) ?? '');
    }
}
