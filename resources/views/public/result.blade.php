@extends('layouts.public')

@section('title', 'Hasil Tes DISC — ' . $attempt->participant_name)

@section('content')
<div class="container py-5">
    <div class="mx-auto" style="max-width: 1080px;">
        {{-- Completion Banner --}}
        <div class="editorial-card p-4 p-md-5 mb-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-4">
                <div>
                    <span class="badge rounded-pill text-bg-dark px-3 py-2 mb-3">
                        <i class="fa-solid fa-circle-check me-1"></i> Tes DISC Selesai Diproses
                    </span>
                    <h1 class="h2 fw-bold text-dark mb-2">Laporan Kecenderungan Gaya Perilaku DISC</h1>
                    <p class="text-secondary mb-3">
                        Terima kasih, <strong class="text-dark">{{ $attempt->participant_name }}</strong>. Berikut adalah ringkasan hasil asesmen Anda pada instrumen <strong>{{ $attempt->test->title }}</strong>.
                    </p>

                    <div class="d-flex flex-wrap gap-3 small text-secondary">
                        <span><i class="fa-regular fa-calendar me-1"></i> Tanggal: <strong class="text-dark">{{ $attempt->completed_at?->translatedFormat('d F Y, H:i') }}</strong></span>
                        <span><i class="fa-solid fa-code-branch me-1"></i> Versi Instrumen: <strong class="text-dark">{{ $result->instrument_version }}</strong> ({{ $result->algorithm_version }})</span>
                    </div>
                </div>

                <div class="d-flex flex-column align-items-lg-end gap-3 flex-shrink-0">
                    @if($result->dominant_profile)
                        <div class="p-3 px-4 rounded-3 border bg-light text-lg-end">
                            <div class="small text-secondary text-uppercase fw-semibold" style="letter-spacing: 0.06em;">Kecenderungan Profil</div>
                            <div class="display-6 fw-bold font-display text-dark mb-0">{{ $result->dominant_profile }}</div>
                            @if($patternDetail)
                                <div class="small fw-medium text-secondary">{{ $patternDetail['name'] ?? '' }}</div>
                            @endif
                        </div>
                    @endif

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('result.print', $attempt) }}" target="_blank" class="btn btn-ink">
                            <i class="fa-solid fa-print me-2"></i> Cetak Hasil / PDF
                        </a>
                        <a href="{{ route('test.instructions') }}" class="btn btn-outline-ink">
                            Tes Ulang
                        </a>
                    </div>
                </div>
            </div>

            @if(!$result->has_official_norms)
                <div class="alert alert-light border mt-4 mb-0 small text-secondary d-flex gap-2 align-items-start">
                    <i class="fa-solid fa-circle-info text-dark mt-1"></i>
                    <div>
                        <strong class="text-dark">Transparansi Skor:</strong>
                        Instrumen ini menggunakan <strong>skor mentah (Raw Tally)</strong> untuk pilihan MOST, LEAST, dan selisih CHANGE (MOST − LEAST) tanpa konversi persentil/norma komersial eksternal.
                        @if($attempt->version?->instrument_source)
                            Sumber: {{ $attempt->version->instrument_source }}.
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- Charts Section --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="editorial-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h6 fw-bold text-dark mb-0">Grafik Radar Profil DISC</h2>
                            <span class="small text-secondary">
                                {{ $result->has_official_norms ? 'Berdasarkan Skor Konversi' : 'Berdasarkan Skor Mentah CHANGE (MOST − LEAST)' }}
                            </span>
                        </div>
                        <span class="badge text-bg-light border">Radar</span>
                    </div>
                    <div style="position: relative; height: 300px;">
                        <canvas id="discRadarChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="editorial-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h6 fw-bold text-dark mb-0">Perbandingan Skor Akhir D, I, S, C</h2>
                            <span class="small text-secondary">
                                {{ $result->has_official_norms ? 'Skor Konversi' : 'Skor Mentah CHANGE' }}
                            </span>
                        </div>
                        <span class="badge text-bg-light border">Bar</span>
                    </div>
                    <div style="position: relative; height: 300px;">
                        <canvas id="discBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- MOST / LEAST / CHANGE Separated View --}}
        <div class="editorial-card p-4 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-bold text-dark mb-0">Rincian Skor Mentah: MOST, LEAST, dan CHANGE</h2>
                    <p class="small text-secondary mb-0">
                        MOST (P) = frekuensi pilihan paling menggambarkan diri; LEAST (K) = frekuensi pilihan paling tidak menggambarkan diri; CHANGE = MOST − LEAST.
                    </p>
                </div>
                <span class="badge text-bg-light border">Skor Mentah (Raw Tally)</span>
            </div>

            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <div style="position: relative; height: 260px;">
                        <canvas id="discMostLeastChart"></canvas>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Dimensi</th>
                                    <th class="text-center">MOST (P)</th>
                                    <th class="text-center">LEAST (K)</th>
                                    <th class="text-center">CHANGE</th>
                                    @if($result->has_official_norms && isset($convertedScores['CHANGE']))
                                        <th class="text-center">Konversi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dimensions as $dimension)
                                    <tr>
                                        <td>
                                            <span class="fw-bold me-1" style="color: {{ $dimension->color_hex }};">{{ $dimension->code }}</span>
                                            <span class="text-secondary">{{ $dimension->name }}</span>
                                        </td>
                                        <td class="text-center fw-semibold">{{ $rawMost[$dimension->code] ?? 0 }}</td>
                                        <td class="text-center fw-semibold">{{ $rawLeast[$dimension->code] ?? 0 }}</td>
                                        <td class="text-center fw-bold text-dark">
                                            @php $chg = $rawChange[$dimension->code] ?? 0; @endphp
                                            {{ $chg > 0 ? '+' . $chg : $chg }}
                                        </td>
                                        @if($result->has_official_norms && isset($convertedScores['CHANGE']))
                                            <td class="text-center fw-bold">{{ $convertedScores['CHANGE'][$dimension->code] ?? '-' }}</td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pattern / Dominant Combination Interpretation --}}
        @if($patternDetail)
            <div class="editorial-card p-4 p-md-5 mb-4" style="border-left: 4px solid #0f172a;">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge text-bg-dark">{{ $patternDetail['code'] }}</span>
                    <span class="small text-secondary fw-semibold text-uppercase">Ringkasan Pola Kecenderungan</span>
                </div>
                <h2 class="h4 fw-bold text-dark mb-3">{{ $patternDetail['title'] ?? $patternDetail['name'] }}</h2>
                <p class="text-secondary mb-4">{{ $patternDetail['summary'] }}</p>

                <div class="row g-4">
                    @if(!empty($patternDetail['strengths']))
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <h3 class="h6 fw-bold text-dark mb-2"><i class="fa-solid fa-star me-1"></i> Kekuatan Potensial</h3>
                                <ul class="small text-secondary mb-0 ps-3">
                                    @foreach($patternDetail['strengths'] as $point)
                                        <li class="mb-1">{{ $point }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @if(!empty($patternDetail['challenges']))
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-light border h-100">
                                <h3 class="h6 fw-bold text-dark mb-2"><i class="fa-solid fa-triangle-exclamation me-1"></i> Potensi Tantangan</h3>
                                <ul class="small text-secondary mb-0 ps-3">
                                    @foreach($patternDetail['challenges'] as $point)
                                        <li class="mb-1">{{ $point }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @if(!empty($patternDetail['work_environment']))
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 border h-100">
                                <h3 class="h6 fw-bold text-dark mb-2"><i class="fa-regular fa-building me-1"></i> Lingkungan Kerja yang Cenderung Nyaman</h3>
                                <p class="small text-secondary mb-0">{{ $patternDetail['work_environment'] }}</p>
                            </div>
                        </div>
                    @endif

                    @if(!empty($patternDetail['communication_style']))
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 border h-100">
                                <h3 class="h6 fw-bold text-dark mb-2"><i class="fa-regular fa-comments me-1"></i> Pola Komunikasi</h3>
                                <p class="small text-secondary mb-0">{{ $patternDetail['communication_style'] }}</p>
                            </div>
                        </div>
                    @endif

                    @if(!empty($patternDetail['development_advice']))
                        <div class="col-12">
                            <div class="p-3 rounded-3 bg-light border">
                                <h3 class="h6 fw-bold text-dark mb-2"><i class="fa-solid fa-compass me-1"></i> Saran Pengembangan Diri</h3>
                                <ul class="small text-secondary mb-0 ps-3">
                                    @foreach($patternDetail['development_advice'] as $point)
                                        <li class="mb-1">{{ $point }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- 4 Individual Dimension Interpretations --}}
        <div class="mb-3">
            <span class="section-eyebrow">Interpretasi Masing-Masing Dimensi</span>
            <h2 class="h4 fw-bold text-dark mt-1">Analisis Detail Empat Dimensi DISC</h2>
        </div>

        <div class="vstack gap-4 mb-4">
            @foreach($dimensions as $dimension)
                @php
                    $detail = $dimensionDetails[$dimension->code] ?? null;
                    $chgScore = $rawChange[$dimension->code] ?? 0;
                @endphp
                @if($detail)
                    <div class="editorial-card p-4" style="border-top: 4px solid {{ $dimension->color_hex }};">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-3 mb-3 border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-3 fw-bold font-display"
                                      style="width: 44px; height: 44px; background-color: {{ $dimension->bg_soft_hex }}; color: {{ $dimension->color_hex }}; border: 1px solid {{ $dimension->color_hex }}33;">
                                    {{ $dimension->code }}
                                </span>
                                <div>
                                    <h3 class="h5 fw-bold text-dark mb-0">{{ $detail['title'] }}</h3>
                                    <div class="small text-secondary">{{ $dimension->name }} — {{ $dimension->tagline }}</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <span class="badge text-bg-light border text-dark">MOST: {{ $rawMost[$dimension->code] ?? 0 }}</span>
                                <span class="badge text-bg-light border text-dark">LEAST: {{ $rawLeast[$dimension->code] ?? 0 }}</span>
                                <span class="badge text-bg-dark">CHANGE: {{ $chgScore > 0 ? '+' . $chgScore : $chgScore }}</span>
                            </div>
                        </div>

                        <p class="text-secondary small mb-3">{{ $detail['summary'] }}</p>

                        <div class="row g-3 small">
                            @if(!empty($detail['decision_making']))
                                <div class="col-md-4">
                                    <div class="p-3 rounded-3 bg-light border h-100">
                                        <div class="fw-bold text-dark mb-1">Pengambilan Keputusan</div>
                                        <div class="text-secondary">{{ $detail['decision_making'] }}</div>
                                    </div>
                                </div>
                            @endif

                            @if(!empty($detail['communication_style']))
                                <div class="col-md-4">
                                    <div class="p-3 rounded-3 bg-light border h-100">
                                        <div class="fw-bold text-dark mb-1">Kecenderungan Komunikasi</div>
                                        <div class="text-secondary">{{ $detail['communication_style'] }}</div>
                                    </div>
                                </div>
                            @endif

                            @if(!empty($detail['work_environment']))
                                <div class="col-md-4">
                                    <div class="p-3 rounded-3 bg-light border h-100">
                                        <div class="fw-bold text-dark mb-1">Lingkungan Kerja Nyaman</div>
                                        <div class="text-secondary">{{ $detail['work_environment'] }}</div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if(!empty($detail['strengths']) || !empty($detail['challenges']) || !empty($detail['development_advice']))
                            <div class="row g-3 small mt-1">
                                @if(!empty($detail['strengths']))
                                    <div class="col-md-4">
                                        <div class="fw-bold text-dark mb-1">Kekuatan Potensial</div>
                                        <ul class="text-secondary ps-3 mb-0">
                                            @foreach($detail['strengths'] as $s)
                                                <li>{{ $s }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if(!empty($detail['challenges']))
                                    <div class="col-md-4">
                                        <div class="fw-bold text-dark mb-1">Potensi Tantangan</div>
                                        <ul class="text-secondary ps-3 mb-0">
                                            @foreach($detail['challenges'] as $c)
                                                <li>{{ $c }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if(!empty($detail['development_advice']))
                                    <div class="col-md-4">
                                        <div class="fw-bold text-dark mb-1">Saran Pengembangan</div>
                                        <ul class="text-secondary ps-3 mb-0">
                                            @foreach($detail['development_advice'] as $a)
                                                <li>{{ $a }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>

        {{-- Disclaimer Box --}}
        <div class="editorial-card p-4 bg-light">
            <h3 class="h6 fw-bold text-dark mb-2"><i class="fa-solid fa-scale-balanced me-1"></i> Catatan Keterbatasan &amp; Penggunaan Hasil</h3>
            <p class="small text-secondary mb-0">
                {{ $appSettings['instrument_disclaimer'] ?? 'Hasil tes ini menggambarkan kecenderungan gaya perilaku berdasarkan respons Anda saat mengisi instrumen. Hasil ini tidak bersifat mutlak, dapat dipengaruhi oleh konteks peran maupun situasi saat pengisian, dan bukan merupakan diagnosis psikologis atau medis.' }}
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const chartData = @json($chartData);

    const radarCtx = document.getElementById('discRadarChart');
    if (radarCtx) {
        new Chart(radarCtx, {
            type: 'radar',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: chartData.has_converted ? 'Skor Konversi' : 'Skor CHANGE (MOST - LEAST)',
                    data: chartData.radar,
                    backgroundColor: 'rgba(15, 23, 42, 0.12)',
                    borderColor: '#0f172a',
                    borderWidth: 2,
                    pointBackgroundColor: chartData.colors,
                    pointBorderColor: '#ffffff',
                    pointRadius: 5,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        grid: { color: '#e2e8f0' },
                        angleLines: { color: '#e2e8f0' },
                        ticks: { backdropColor: 'transparent', font: { size: 11 } },
                        pointLabels: { font: { size: 12, weight: '600' } },
                    },
                },
                plugins: {
                    legend: { display: false },
                },
            },
        });
    }

    const barCtx = document.getElementById('discBarChart');
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: chartData.has_converted ? 'Skor Konversi' : 'Skor CHANGE',
                    data: chartData.radar,
                    backgroundColor: chartData.colors,
                    borderRadius: 8,
                    barThickness: 36,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } },
                },
            },
        });
    }

    const mlCtx = document.getElementById('discMostLeastChart');
    if (mlCtx) {
        new Chart(mlCtx, {
            type: 'bar',
            data: {
                labels: chartData.codes,
                datasets: [
                    {
                        label: 'MOST (P)',
                        data: chartData.most,
                        backgroundColor: '#0f172a',
                        borderRadius: 6,
                    },
                    {
                        label: 'LEAST (K)',
                        data: chartData.least,
                        backgroundColor: '#94a3b8',
                        borderRadius: 6,
                    },
                    {
                        label: 'CHANGE (MOST - LEAST)',
                        data: chartData.change,
                        backgroundColor: '#2563eb',
                        borderRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } },
                },
            },
        });
    }
});
</script>
@endpush
