<?php

namespace App\Http\Controllers\PublicSite;

use App\Enums\VersionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Public\SaveDiscAnswerRequest;
use App\Http\Requests\Public\StartDiscAttemptRequest;
use App\Models\DiscAttempt;
use App\Models\DiscQuestionGroup;
use App\Models\DiscTest;
use App\Services\DiscAttemptService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PublicTestController extends Controller
{
    public function __construct(
        private DiscAttemptService $attemptService
    ) {}

    public function instructions(Request $request): View
    {
        $test = $this->resolveSelectedTest($request->query('test'));

        return view('public.instructions', [
            'test' => $test,
        ]);
    }

    public function identity(Request $request): View
    {
        $activeTests = DiscTest::query()
            ->active()
            ->whereHas('versions', fn ($q) => $q->where('status', VersionStatus::Published->value))
            ->with('currentVersion')
            ->orderByDesc('is_public_default')
            ->orderBy('id')
            ->get();

        $selectedTest = $this->resolveSelectedTest($request->query('test')) ?? $activeTests->first();

        return view('public.identity', [
            'selectedTest' => $selectedTest,
            'activeTests' => $activeTests,
        ]);
    }

    public function start(StartDiscAttemptRequest $request): RedirectResponse
    {
        $test = DiscTest::query()->findOrFail($request->validated('disc_test_id'));

        $attempt = $this->attemptService->startAttempt($test, $request->validated(), $request);

        return redirect()->route('test.take', $attempt);
    }

    public function take(Request $request, DiscAttempt $attempt): View|RedirectResponse
    {
        Gate::authorize('participate', $attempt);

        if ($attempt->isCompleted()) {
            return redirect()->route('result.show', $attempt);
        }

        $attempt->load(['test', 'version']);

        $groups = DiscQuestionGroup::query()
            ->where('disc_test_version_id', $attempt->disc_test_version_id)
            ->where('is_active', true)
            ->with(['items' => function ($query): void {
                $query->where('is_active', true)
                    ->select(['id', 'disc_question_group_id', 'statement_text', 'sort_order'])
                    ->orderBy('sort_order')
                    ->orderBy('id');
            }])
            ->orderBy('sort_order')
            ->orderBy('group_number')
            ->get();

        $savedAnswers = $attempt->answers()
            ->get(['disc_question_group_id', 'most_item_id', 'least_item_id'])
            ->keyBy('disc_question_group_id')
            ->map(fn ($answer): array => [
                'most_item_id' => $answer->most_item_id,
                'least_item_id' => $answer->least_item_id,
            ]);

        $requestedStep = (int) $request->query('kelompok', $attempt->current_group_number ?: 1);
        $totalGroups = $groups->count();
        $initialStep = max(1, min($requestedStep, max(1, $totalGroups)));

        $payloadGroups = $groups->values()->map(fn (DiscQuestionGroup $group, int $index): array => [
            'step' => $index + 1,
            'id' => $group->id,
            'group_number' => $group->group_number,
            'prompt_text' => $group->prompt_text ?: 'Pilih satu pernyataan yang PALING menggambarkan diri Anda (P) dan satu yang PALING TIDAK menggambarkan diri Anda (K).',
            'items' => $group->items->map(fn ($item): array => [
                'id' => $item->id,
                'statement_text' => $item->statement_text,
            ])->values()->all(),
        ])->all();

        return view('public.take', [
            'attempt' => $attempt,
            'groups' => $payloadGroups,
            'savedAnswers' => $savedAnswers,
            'initialStep' => $initialStep,
            'totalGroups' => $totalGroups,
        ]);
    }

    public function saveAnswer(SaveDiscAnswerRequest $request, DiscAttempt $attempt): JsonResponse
    {
        Gate::authorize('participate', $attempt);

        $group = DiscQuestionGroup::query()->findOrFail($request->validated('group_id'));

        $this->attemptService->saveAnswer(
            $attempt,
            $group,
            (int) $request->validated('most_item_id'),
            (int) $request->validated('least_item_id'),
            $request->validated('current_group_number') !== null
                ? (int) $request->validated('current_group_number')
                : null
        );

        $totalGroups = DiscQuestionGroup::query()
            ->where('disc_test_version_id', $attempt->disc_test_version_id)
            ->where('is_active', true)
            ->count();

        $answeredCount = $attempt->answers()->count();

        return response()->json([
            'saved' => true,
            'answered_count' => $answeredCount,
            'total_groups' => $totalGroups,
            'saved_at' => now()->format('H:i:s'),
        ]);
    }

    public function review(DiscAttempt $attempt): View|RedirectResponse
    {
        Gate::authorize('participate', $attempt);

        if ($attempt->isCompleted()) {
            return redirect()->route('result.show', $attempt);
        }

        $attempt->load(['test', 'version']);
        $summary = $this->attemptService->getReviewSummary($attempt);

        return view('public.review', [
            'attempt' => $attempt,
            'summary' => $summary,
        ]);
    }

    public function submit(DiscAttempt $attempt): RedirectResponse
    {
        Gate::authorize('participate', $attempt);

        try {
            $this->attemptService->submitAttempt($attempt);
        } catch (ValidationException $e) {
            return redirect()
                ->route('test.review', $attempt)
                ->withErrors($e->errors())
                ->with('error', 'Mohon lengkapi seluruh kelompok pertanyaan sebelum mengirim tes.');
        }

        return redirect()
            ->route('result.show', $attempt)
            ->with('success', 'Tes DISC Anda telah selesai diproses.');
    }

    private function resolveSelectedTest(?string $slug): ?DiscTest
    {
        $query = DiscTest::query()
            ->active()
            ->whereHas('versions', fn ($q) => $q->where('status', VersionStatus::Published->value))
            ->with('currentVersion');

        if ($slug !== null && $slug !== '') {
            $found = (clone $query)->where('slug', $slug)->first();
            if ($found) {
                return $found;
            }
        }

        return $query->orderByDesc('is_public_default')->orderBy('id')->first();
    }
}
