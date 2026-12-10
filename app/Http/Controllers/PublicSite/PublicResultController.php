<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\DiscAttempt;
use App\Services\DiscReportService;
use App\Services\DiscResultService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PublicResultController extends Controller
{
    public function __construct(
        private DiscResultService $resultService,
        private DiscReportService $reportService
    ) {}

    public function show(DiscAttempt $attempt): View|RedirectResponse
    {
        Gate::authorize('viewResult', $attempt);

        if (! $attempt->isCompleted() || ! $attempt->result()->exists()) {
            return redirect()
                ->route('test.take', $attempt)
                ->with('info', 'Selesaikan seluruh pertanyaan terlebih dahulu untuk melihat hasil.');
        }

        return view('public.result', $this->resultService->buildResultViewData($attempt));
    }

    public function print(DiscAttempt $attempt): View|RedirectResponse
    {
        Gate::authorize('viewResult', $attempt);

        if (! $attempt->isCompleted() || ! $attempt->result()->exists()) {
            return redirect()->route('test.take', $attempt);
        }

        return view('public.result-print', $this->reportService->buildPrintableReportData($attempt));
    }

    public function pdf(DiscAttempt $attempt): Response|RedirectResponse
    {
        Gate::authorize('viewResult', $attempt);

        if (! $attempt->isCompleted() || ! $attempt->result()->exists()) {
            return redirect()->route('test.take', $attempt);
        }

        $data = $this->reportService->buildPrintableReportData($attempt);

        return Pdf::loadView('public.result-pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions(['defaultFont' => 'sans-serif'])
            ->download("laporan-disc-{$attempt->attempt_token}.pdf");
    }
}
