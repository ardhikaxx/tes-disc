<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan DISC — {{ $attempt->participant_name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            color: #0f172a;
            font-size: 13px;
            line-height: 1.55;
        }
        h1, h2, h3, h4, h5 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }
        .print-sheet {
            max-width: 900px;
            margin: 24px auto;
            background: #ffffff;
            padding: 36px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }
        .avoid-break {
            break-inside: avoid;
            page-break-inside: avoid;
        }
        @media print {
            body {
                background: #ffffff !important;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .print-sheet {
                margin: 0;
                padding: 0;
                border: none;
                border-radius: 0;
                max-width: 100%;
            }
            @page {
                size: A4 portrait;
                margin: 14mm;
            }
        }
    </style>
</head>
<body>
    <div class="container no-print pt-3">
        <div class="mx-auto d-flex justify-content-between align-items-center" style="max-width: 900px;">
            <a href="{{ route('result.show', $attempt) }}" class="btn btn-outline-dark btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Halaman Hasil
            </a>
            <a href="{{ route('result.pdf', $attempt) }}" class="btn btn-outline-primary btn-sm px-3 no-print">
                <i class="fa-solid fa-file-pdf me-1"></i> Unduh PDF
            </a>
            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm px-3">
                <i class="fa-solid fa-print me-1"></i> Cetak / Simpan sebagai PDF
            </button>
        </div>
    </div>

    <div class="print-sheet">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <div class="text-uppercase small fw-bold text-secondary">{{ $settings['site_name'] ?? 'DISC Insight' }}</div>
                <h1 class="h3 fw-bold mb-1">Laporan Hasil Asesmen DISC</h1>
                <div class="small text-secondary">{{ $attempt->test->title }} (Versi {{ $result->instrument_version }} • {{ $result->algorithm_version }})</div>
            </div>
            <div class="text-end">
                @if($result->dominant_profile)
                    <div class="small text-secondary">Profil Kecenderungan</div>
                    <div class="h2 fw-bold mb-0">{{ $result->dominant_profile }}</div>
                @endif
            </div>
        </div>

        {{-- Participant Meta --}}
        <div class="row g-3 mb-4 p-3 rounded-3 bg-light border avoid-break">
            <div class="col-6 col-md-4">
                <div class="text-secondary small">Nama Peserta</div>
                <div class="fw-bold">{{ $attempt->participant_name }}</div>
            </div>
            <div class="col-6 col-md-4">
                <div class="text-secondary small">Email</div>
                <div class="fw-semibold">{{ $attempt->participant_email ?: '-' }}</div>
            </div>
            <div class="col-12 col-md-4">
                <div class="text-secondary small">Tanggal Pengerjaan</div>
                <div class="fw-semibold">{{ $attempt->completed_at?->translatedFormat('d F Y, H:i') }}</div>
            </div>
        </div>

        {{-- Charts + Score Table --}}
        <div class="row g-4 mb-4 align-items-center avoid-break">
            <div class="col-md-5">
                <div class="border rounded-3 p-3">
                    <div class="fw-bold small mb-2">Grafik Radar DISC ({{ $result->has_official_norms ? 'Skor Konversi' : 'Skor CHANGE' }})</div>
                    <div style="height: 220px;">
                        <canvas id="printRadarChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="border rounded-3 p-3">
                    <div class="fw-bold small mb-2">Ringkasan Skor Mentah (MOST, LEAST, CHANGE)</div>
                    <table class="table table-sm table-bordered mb-2">
                        <thead class="table-light">
                            <tr>
                                <th>Dimensi</th>
                                <th class="text-center">MOST (P)</th>
                                <th class="text-center">LEAST (K)</th>
                                <th class="text-center">CHANGE</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dimensions as $dimension)
                                @php $chg = $rawChange[$dimension->code] ?? 0; @endphp
                                <tr>
                                    <td><strong style="color: {{ $dimension->color_hex }};">{{ $dimension->code }}</strong> — {{ $dimension->name }}</td>
                                    <td class="text-center">{{ $rawMost[$dimension->code] ?? 0 }}</td>
                                    <td class="text-center">{{ $rawLeast[$dimension->code] ?? 0 }}</td>
                                    <td class="text-center fw-bold">{{ $chg > 0 ? '+' . $chg : $chg }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="text-secondary" style="font-size: 11px;">
                        {{ $result->has_official_norms ? 'Menggunakan tabel konversi resmi.' : 'Ditampilkan menggunakan skor mentah (Raw Tally) tanpa konversi norma eksternal.' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Pattern Summary --}}
        @if($patternDetail)
            <div class="border rounded-3 p-3 mb-4 avoid-break" style="border-left: 4px solid #0f172a !important;">
                <h2 class="h6 fw-bold mb-1">Ringkasan Pola: {{ $patternDetail['title'] ?? $patternDetail['name'] }} ({{ $patternDetail['code'] }})</h2>
                <p class="small text-secondary mb-2">{{ $patternDetail['summary'] }}</p>

                <div class="row g-3 small">
                    @if(!empty($patternDetail['strengths']))
                        <div class="col-6">
                            <strong>Kekuatan Potensial:</strong>
                            <ul class="mb-0 ps-3 text-secondary">
                                @foreach($patternDetail['strengths'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(!empty($patternDetail['development_advice']))
                        <div class="col-6">
                            <strong>Area Pengembangan:</strong>
                            <ul class="mb-0 ps-3 text-secondary">
                                @foreach($patternDetail['development_advice'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Four Dimensions --}}
        <h2 class="h6 fw-bold text-uppercase text-secondary mb-3">Interpretasi Empat Dimensi</h2>
        <div class="row g-3 mb-4">
            @foreach($dimensions as $dimension)
                @php $detail = $dimensionDetails[$dimension->code] ?? null; @endphp
                @if($detail)
                    <div class="col-6 avoid-break">
                        <div class="border rounded-3 p-3 h-100" style="border-top: 3px solid {{ $dimension->color_hex }} !important;">
                            <div class="fw-bold mb-1" style="color: {{ $dimension->color_hex }};">{{ $dimension->code }} — {{ $dimension->name }}</div>
                            <p class="text-secondary mb-2" style="font-size: 12px;">{{ $detail['summary'] }}</p>
                            @if(!empty($detail['communication_style']))
                                <div style="font-size: 11px;"><strong>Komunikasi:</strong> {{ $detail['communication_style'] }}</div>
                            @endif
                            @if(!empty($detail['work_environment']))
                                <div style="font-size: 11px;"><strong>Lingkungan Kerja:</strong> {{ $detail['work_environment'] }}</div>
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        {{-- Disclaimer --}}
        <div class="border-top pt-3 small text-secondary avoid-break">
            <strong>Catatan Keterbatasan Instrumen:</strong> {{ $disclaimerText }}
            <div class="mt-1">Dicetak pada: {{ $generatedAt->translatedFormat('d F Y, H:i') }} • Token Sesi: {{ $attempt->attempt_token }}</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const chartData = @json($chartData);
            const ctx = document.getElementById('printRadarChart');
            if (!ctx) return;
            new Chart(ctx, {
                type: 'radar',
                data: {
                    labels: chartData.codes,
                    datasets: [{
                        data: chartData.radar,
                        backgroundColor: 'rgba(15, 23, 42, 0.14)',
                        borderColor: '#0f172a',
                        borderWidth: 2,
                        pointBackgroundColor: chartData.colors,
                        pointRadius: 4,
                    }],
                },
                options: {
                    animation: false,
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                },
            });
        });
    </script>
</body>
</html>
