<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\DiscAttempt;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DiscReportService
{
    public function __construct(
        private DiscResultService $resultService
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function buildPrintableReportData(DiscAttempt $attempt): array
    {
        $viewData = $this->resultService->buildResultViewData($attempt);
        $settings = AppSetting::allKeyed();

        return array_merge($viewData, [
            'settings' => $settings,
            'generatedAt' => now(),
            'disclaimerText' => $settings['instrument_disclaimer'] ?? 'Laporan ini menyajikan gambaran kecenderungan perilaku berdasarkan jawaban yang diberikan peserta pada instrumen DISC dan bukan merupakan diagnosis psikologis atau medis.',
        ]);
    }

    public function streamParticipantsCsv(Builder $query): StreamedResponse
    {
        $filename = 'laporan-peserta-disc-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($query): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM for clean Excel opening
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Token Sesi',
                'Nama Peserta',
                'Email',
                'Instrumen',
                'Versi',
                'Status',
                'Profil Dominan',
                'Skor MOST (D/I/S/C)',
                'Skor LEAST (D/I/S/C)',
                'Skor CHANGE (D/I/S/C)',
                'Mulai',
                'Selesai',
            ]);

            $query->with(['test', 'result'])
                ->orderByDesc('started_at')
                ->chunk(200, function ($attempts) use ($handle): void {
                    foreach ($attempts as $attempt) {
                        $result = $attempt->result;
                        $most = $result?->raw_most_scores;
                        $least = $result?->raw_least_scores;
                        $change = $result?->raw_change_scores;

                        fputcsv($handle, [
                            $this->sanitizeCsvCell($attempt->attempt_token),
                            $this->sanitizeCsvCell($attempt->participant_name),
                            $this->sanitizeCsvCell($attempt->participant_email ?? '-'),
                            $this->sanitizeCsvCell($attempt->test?->title ?? '-'),
                            $this->sanitizeCsvCell($attempt->instrument_version_snapshot),
                            $this->sanitizeCsvCell($attempt->status?->label() ?? ''),
                            $this->sanitizeCsvCell($result?->dominant_profile ?? '-'),
                            $most ? "{$most['D']}/{$most['I']}/{$most['S']}/{$most['C']}" : '-',
                            $least ? "{$least['D']}/{$least['I']}/{$least['S']}/{$least['C']}" : '-',
                            $change ? "{$change['D']}/{$change['I']}/{$change['S']}/{$change['C']}" : '-',
                            $attempt->started_at?->format('Y-m-d H:i:s') ?? '-',
                            $attempt->completed_at?->format('Y-m-d H:i:s') ?? '-',
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function sanitizeCsvCell(string $value): string
    {
        if (preg_match('/^[=+\-@\t\r]/', $value) === 1) {
            return "'".$value;
        }

        return $value;
    }
}
