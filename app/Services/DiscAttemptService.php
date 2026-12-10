<?php

namespace App\Services;

use App\Enums\AttemptStatus;
use App\Models\DiscAnswer;
use App\Models\DiscAttempt;
use App\Models\DiscItem;
use App\Models\DiscQuestionGroup;
use App\Models\DiscResult;
use App\Models\DiscTest;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DiscAttemptService
{
    public function __construct(
        private DiscScoringService $scoringService
    ) {}

    /**
     * @param  array{participant_name: string, participant_email?: string|null}  $data
     */
    public function startAttempt(DiscTest $test, array $data, Request $request): DiscAttempt
    {
        if (! $test->is_active) {
            throw ValidationException::withMessages([
                'disc_test_id' => 'Instrumen tes ini sedang tidak aktif.',
            ]);
        }

        $version = $test->resolveActiveVersion();

        if (! $version) {
            throw ValidationException::withMessages([
                'disc_test_id' => 'Instrumen tes belum memiliki versi yang dipublikasikan.',
            ]);
        }

        $activeGroupCount = $version->questionGroups()->where('is_active', true)->count();

        if ($activeGroupCount === 0) {
            throw ValidationException::withMessages([
                'disc_test_id' => 'Instrumen tes belum memiliki kelompok pertanyaan aktif.',
            ]);
        }

        $attempt = DiscAttempt::create([
            'attempt_token' => Str::random(48),
            'disc_test_id' => $test->id,
            'disc_test_version_id' => $version->id,
            'participant_name' => trim($data['participant_name']),
            'participant_email' => isset($data['participant_email']) && $data['participant_email'] !== ''
                ? trim((string) $data['participant_email'])
                : null,
            'session_id' => $request->session()->getId(),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500),
            'status' => AttemptStatus::InProgress,
            'current_group_number' => 1,
            'instrument_version_snapshot' => $version->version_number,
            'algorithm_version_snapshot' => $version->algorithm_version,
            'version_snapshot_json' => [
                'test_title' => $test->title,
                'version_number' => $version->version_number,
                'algorithm_version' => $version->algorithm_version,
                'scoring_method' => $version->scoring_method,
                'expected_group_count' => $activeGroupCount,
                'items_per_group' => $version->items_per_group,
                'has_official_norms' => $version->has_official_norms,
                'instrument_source' => $version->instrument_source,
            ],
            'started_at' => now(),
        ]);

        $tokens = $request->session()->get('disc_attempt_tokens', []);
        if (! is_array($tokens)) {
            $tokens = [];
        }
        $tokens[] = $attempt->attempt_token;
        $request->session()->put('disc_attempt_tokens', array_values(array_unique($tokens)));

        return $attempt;
    }

    public function saveAnswer(
        DiscAttempt $attempt,
        DiscQuestionGroup $group,
        int $mostItemId,
        int $leastItemId,
        ?int $nextGroupNumber = null
    ): DiscAnswer {
        if (! $attempt->isInProgress()) {
            throw ValidationException::withMessages([
                'attempt' => 'Sesi tes ini sudah dikirim dan tidak dapat diubah lagi.',
            ]);
        }

        if ($group->disc_test_version_id !== $attempt->disc_test_version_id || ! $group->is_active) {
            throw ValidationException::withMessages([
                'group_id' => 'Kelompok pertanyaan tidak valid untuk sesi tes ini.',
            ]);
        }

        if ($mostItemId === $leastItemId) {
            throw ValidationException::withMessages([
                'least_item_id' => 'Pilihan MOST (P) dan LEAST (K) tidak boleh sama.',
            ]);
        }

        $validItemIds = DiscItem::query()
            ->where('disc_question_group_id', $group->id)
            ->where('is_active', true)
            ->whereIn('id', [$mostItemId, $leastItemId])
            ->pluck('id')
            ->all();

        if (! in_array($mostItemId, $validItemIds, true) || ! in_array($leastItemId, $validItemIds, true)) {
            throw ValidationException::withMessages([
                'items' => 'Pernyataan yang dipilih tidak termasuk dalam kelompok pertanyaan ini.',
            ]);
        }

        return DB::transaction(function () use ($attempt, $group, $mostItemId, $leastItemId, $nextGroupNumber): DiscAnswer {
            $answer = DiscAnswer::updateOrCreate(
                [
                    'disc_attempt_id' => $attempt->id,
                    'disc_question_group_id' => $group->id,
                ],
                [
                    'most_item_id' => $mostItemId,
                    'least_item_id' => $leastItemId,
                    'answered_at' => now(),
                ]
            );

            if ($nextGroupNumber !== null && $nextGroupNumber >= 1) {
                $attempt->update(['current_group_number' => $nextGroupNumber]);
            }

            return $answer;
        });
    }

    /**
     * @return array{
     *     groups: Collection<int, array<string, mixed>>,
     *     total_groups: int,
     *     answered_count: int,
     *     missing_groups: array<int, int>,
     *     is_ready_to_submit: bool
     * }
     */
    public function getReviewSummary(DiscAttempt $attempt): array
    {
        $groups = DiscQuestionGroup::query()
            ->where('disc_test_version_id', $attempt->disc_test_version_id)
            ->where('is_active', true)
            ->with(['items' => function ($query): void {
                $query->where('is_active', true)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->orderBy('group_number')
            ->get();

        $answers = $attempt->answers()
            ->with(['mostItem', 'leastItem'])
            ->get()
            ->keyBy('disc_question_group_id');

        $missing = [];
        $summaryGroups = $groups->map(function (DiscQuestionGroup $group, int $idx) use ($answers, &$missing): array {
            /** @var DiscAnswer|null $answer */
            $answer = $answers->get($group->id);
            $isAnswered = $answer !== null && $answer->most_item_id !== $answer->least_item_id;

            if (! $isAnswered) {
                $missing[] = $idx + 1;
            }

            return [
                'step_number' => $idx + 1,
                'group_id' => $group->id,
                'group_number' => $group->group_number,
                'is_answered' => $isAnswered,
                'most_statement' => $answer?->mostItem?->statement_text,
                'least_statement' => $answer?->leastItem?->statement_text,
            ];
        });

        $total = $groups->count();
        $answeredCount = $total - count($missing);

        return [
            'groups' => $summaryGroups,
            'total_groups' => $total,
            'answered_count' => $answeredCount,
            'missing_groups' => $missing,
            'is_ready_to_submit' => $total > 0 && $missing === [],
        ];
    }

    public function submitAttempt(DiscAttempt $attempt): DiscResult
    {
        return DB::transaction(function () use ($attempt): DiscResult {
            /** @var DiscAttempt $lockedAttempt */
            $lockedAttempt = DiscAttempt::query()
                ->whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedAttempt->status !== AttemptStatus::InProgress) {
                $existingResult = $lockedAttempt->result()->first();

                if ($existingResult) {
                    return $existingResult;
                }
            }

            $lockedAttempt->update([
                'status' => AttemptStatus::Submitted,
                'submitted_at' => now(),
            ]);

            $result = $this->scoringService->scoreAndPersist($lockedAttempt);

            $lockedAttempt->update([
                'status' => AttemptStatus::Completed,
                'completed_at' => now(),
            ]);

            return $result;
        });
    }
}
