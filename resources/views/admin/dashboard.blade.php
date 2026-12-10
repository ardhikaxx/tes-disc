@extends('layouts.admin')

@section('title', 'Dashboard Administrator')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
    {{-- KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-4 h-100">
                <div class="text-secondary small fw-medium mb-1">Total Sesi Peserta</div>
                <div class="h2 fw-bold mb-0">{{ number_format($stats['total_attempts']) }}</div>
                <div class="small text-secondary mt-2"><i class="fa-solid fa-users me-1"></i> Seluruh pengerjaan tes</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-4 h-100">
                <div class="text-secondary small fw-medium mb-1">Tes Selesai</div>
                <div class="h2 fw-bold text-success mb-0">{{ number_format($stats['completed_attempts']) }}</div>
                <div class="small text-secondary mt-2"><i class="fa-solid fa-circle-check me-1"></i> Sudah menghasilkan profil</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-4 h-100">
                <div class="text-secondary small fw-medium mb-1">Sedang Berlangsung</div>
                <div class="h2 fw-bold text-warning-emphasis mb-0">{{ number_format($stats['in_progress_attempts']) }}</div>
                <div class="small text-secondary mt-2"><i class="fa-regular fa-clock me-1"></i> Status IN_PROGRESS</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-4 h-100">
                <div class="text-secondary small fw-medium mb-1">Instrumen Aktif</div>
                <div class="h2 fw-bold mb-0">{{ number_format($stats['active_tests']) }}</div>
                <div class="small text-secondary mt-2"><i class="fa-solid fa-code-branch me-1"></i> {{ $stats['published_versions'] }} versi dipublikasikan</div>
            </div>
        </div>
    </div>

    {{-- Chart + Profile Distribution --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-0">Aktivitas Pengerjaan Tes (14 Hari Terakhir)</h2>
                        <span class="small text-secondary">Jumlah sesi tes baru per hari</span>
                    </div>
                </div>
                <div style="height: 260px;">
                    <canvas id="adminActivityChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-4 h-100">
                <h2 class="h6 fw-bold mb-3">Distribusi Profil Terbanyak</h2>
                @if($profileDistribution->isEmpty())
                    <div class="text-center py-5 text-secondary small">
                        <i class="fa-regular fa-chart-bar fa-2x mb-2 d-block"></i>
                        Belum ada data tes selesai.
                    </div>
                @else
                    <div class="vstack gap-2">
                        @foreach($profileDistribution as $row)
                            <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light border">
                                <span class="fw-bold small">{{ $row->dominant_profile }}</span>
                                <span class="badge text-bg-dark">{{ $row->total }} peserta</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="admin-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0">Aktivitas Peserta Terbaru</h2>
            <a href="{{ route('admin.participants.index') }}" class="btn btn-outline-dark btn-sm">Lihat Semua</a>
        </div>

        @if($recentAttempts->isEmpty())
            <div class="text-center py-4 text-secondary small">
                Belum ada peserta yang mengerjakan tes.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Peserta</th>
                            <th>Instrumen</th>
                            <th>Status</th>
                            <th>Profil</th>
                            <th>Waktu Mulai</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentAttempts as $attempt)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $attempt->participant_name }}</div>
                                    <div class="text-secondary">{{ $attempt->participant_email ?: '-' }}</div>
                                </td>
                                <td>{{ $attempt->test?->title ?? '-' }} <span class="text-secondary">(v{{ $attempt->instrument_version_snapshot }})</span></td>
                                <td>
                                    <span class="badge {{ $attempt->isCompleted() ? 'text-bg-success-subtle text-success-emphasis' : 'text-bg-warning-subtle text-warning-emphasis' }}">
                                        {{ $attempt->status?->label() }}
                                    </span>
                                </td>
                                <td class="fw-bold">{{ $attempt->result?->dominant_profile ?? '-' }}</td>
                                <td class="text-secondary">{{ $attempt->started_at?->format('d/m/Y H:i') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.participants.show', $attempt) }}" class="btn btn-sm btn-outline-dark">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('adminActivityChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($activityLabels),
            datasets: [{
                label: 'Sesi Tes',
                data: @json($activityCounts),
                borderColor: '#0f172a',
                backgroundColor: 'rgba(15, 23, 42, 0.08)',
                fill: true,
                tension: 0.3,
                pointRadius: 4,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } },
            },
        },
    });
});
</script>
@endpush
