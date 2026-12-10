<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AttemptStatus;
use App\Http\Controllers\Controller;
use App\Models\DiscAttempt;
use App\Models\DiscTest;
use App\Services\DiscReportService;
use App\Services\DiscResultService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DiscParticipantController extends Controller
{
    public function __construct(
        private DiscResultService $resultService,
        private DiscReportService $reportService
    ) {}

    public function index(Request $request): View
    {
        $query = $this->filteredQuery($request);

        $attempts = $query
            ->with(['test', 'version', 'result'])
            ->orderByDesc('started_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $tests = DiscTest::query()->orderBy('title')->get(['id', 'title']);

        return view('admin.participants.index', [
            'attempts' => $attempts,
            'tests' => $tests,
            'statuses' => AttemptStatus::cases(),
        ]);
    }

    public function show(DiscAttempt $attempt): View
    {
        $attempt->load([
            'test',
            'version',
            'answers.questionGroup',
            'answers.mostItem.dimension',
            'answers.leastItem.dimension',
            'answers.leastItem.leastDimension',
            'result.pattern',
        ]);

        $resultData = $attempt->result
            ? $this->resultService->buildResultViewData($attempt)
            : null;

        return view('admin.participants.show', [
            'attempt' => $attempt,
            'resultData' => $resultData,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        return $this->reportService->streamParticipantsCsv($this->filteredQuery($request));
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = DiscAttempt::query();

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function (Builder $q) use ($search): void {
                $q->where('participant_name', 'like', "%{$search}%")
                    ->orWhere('participant_email', 'like', "%{$search}%")
                    ->orWhere('attempt_token', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('disc_test_id')) {
            $query->where('disc_test_id', $request->integer('disc_test_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('started_at', '>=', $request->string('date_from')->toString());
        }

        if ($request->filled('date_to')) {
            $query->whereDate('started_at', '<=', $request->string('date_to')->toString());
        }

        return $query;
    }
}
