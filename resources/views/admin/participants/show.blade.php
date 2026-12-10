@extends('layouts.admin')

@section('title', 'Detail Peserta — ' . $attempt->participant_name)
@section('page_title', 'Detail Peserta')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.participants.index') }}" class="btn btn-outline-dark btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Data Peserta
        </a>
    </div>

    {{-- Identity Card --}}
    <div class="admin-card p-4 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <h2 class="h5 fw-bold text-dark mb-0">{{ $attempt->participant_name }}</h2>
                    <span class="badge {{
                        $attempt->isCompleted() ? 'text-bg-success-subtle text-success-emphasis'
                        : ($attempt->status?->value === 'SUBMITTED' ? 'text-bg-info-subtle text-info-emphasis' : 'text-bg-warning-subtle text-warning-emphasis')
                    }}">
                        {{ $attempt->status?->label() }}
                    </span>
                    @if($attempt->result?->dominant_profile)
                        <span class="badge text-bg-dark">Profil: {{ $attempt->result->dominant_profile }}</span>
                    @endif
                </div>
                <div class="small text-secondary">
                    <div><i class="fa-regular fa-envelope me-1"></i> {{ $attempt->participant_email ?: 'Tanpa email' }}</div>
                    <div><i class="fa-solid fa-clipboard-list me-1"></i> {{ $attempt->test?->title ?? '-' }} — versi {{ $attempt->instrument_version_snapshot }} ({{ $attempt->algorithm_version_snapshot }})</div>
                    <div><i class="fa-regular fa-clock me-1"></i> Mulai {{ $attempt->started_at?->format('d/m/Y H:i') ?? '-' }} • Dikirim {{ $attempt->submitted_at?->format('d/m/Y H:i') ?? '-' }} • Selesai {{ $attempt->completed_at?->format('d/m/Y H:i') ?? '-' }}</div>
                    <div class="text-break"><i class="fa-solid fa-key me-1"></i> Token: <code>{{ $attempt->attempt_token }}</code></div>
                </div>
            </div>

            @if($attempt->isCompleted())
                <a href="{{ route('result.print', $attempt) }}" target="_blank" class="btn btn-dark btn-sm flex-shrink-0">
                    <i class="fa-solid fa-print me-1"></i> Cetak Laporan
                </a>
            @endif
        </div>
    </div>

    @if(! $attempt->isCompleted())
        <div class="alert alert-warning small">
            <i class="fa-solid fa-triangle-exclamation me-1"></i>
            Sesi ini belum selesai diproses, sehingga belum ada hasil skor untuk ditampilkan.
        </div>
    @endif

    @if($resultData)
        {{-- Score Summary --}}
        <div class="row g-3 mb-4">
            @foreach($resultData['dimensions'] as $dimension)
                <div class="col-6 col-lg-3">
                    <div class="admin-card p-3 h-100" style="border-top: 3px solid {{ $dimension->color_hex }};">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold font-display" style="color: {{ $dimension->color_hex }};">{{ $dimension->code }}</span>
                            @php
                                $changeValue = (float) ($resultData['rawChange'][$dimension->code] ?? 0);
                            @endphp
                            <span class="badge text-bg-light border text-dark">CHANGE {{ $changeValue > 0 ? '+' . $changeValue : $changeValue }}</span>
                        </div>
                        <div class="small text-secondary mt-1">{{ $dimension->name }}</div>
                        <div class="small mt-2">
                            <span class="fw-semibold">MOST {{ $resultData['rawMost'][$dimension->code] ?? 0 }}</span> •
                            <span class="fw-semibold">LEAST {{ $resultData['rawLeast'][$dimension->code] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($resultData['patternDetail'])
            <div class="admin-card p-4 mb-4" style="border-left: 4px solid #0f172a;">
                <div class="small text-secondary fw-semibold text-uppercase mb-1">Ringkasan Pola</div>
                <h3 class="h6 fw-bold text-dark mb-2">{{ $resultData['patternDetail']['title'] ?? $resultData['patternDetail']['name'] }} ({{ $resultData['patternDetail']['code'] }})</h3>
                <p class="small text-secondary mb-0">{{ $resultData['patternDetail']['summary'] }}</p>
            </div>
        @endif
    @endif

    {{-- Answers --}}
    <div class="admin-card p-3 p-md-4">
        <h3 class="h6 fw-bold text-dark mb-3">Rincian Jawaban per Kelompok</h3>
        <div class="table-responsive">
            <table class="table table-sm align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 90px;">Kelompok</th>
                        <th>P (MOST) — Paling Menggambarkan</th>
                        <th>Dim.</th>
                        <th>K (LEAST) — Paling Tidak Menggambarkan</th>
                        <th>Dim.</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempt->answers->sortBy('questionGroup.sort_order') as $answer)
                        <tr>
                            <td class="fw-semibold text-dark">#{{ $answer->questionGroup?->group_number ?? '-' }}</td>
                            <td>{{ $answer->mostItem?->statement_text ?? '-' }}</td>
                            <td>
                                @if($answer->mostItem?->dimension)
                                    <span class="badge" style="background-color: {{ $answer->mostItem->dimension->bg_soft_hex }}; color: {{ $answer->mostItem->dimension->color_hex }}; border: 1px solid {{ $answer->mostItem->dimension->color_hex }}33;">
                                        {{ $answer->mostItem->dimension->code }}
                                    </span>
                                @endif
                            </td>
                            <td>{{ $answer->leastItem?->statement_text ?? '-' }}</td>
                            <td>
                                @if($answer->leastItem?->dimension)
                                    <span class="badge" style="background-color: {{ $answer->leastItem->dimension->bg_soft_hex }}; color: {{ $answer->leastItem->dimension->color_hex }}; border: 1px solid {{ $answer->leastItem->dimension->color_hex }}33;">
                                        {{ $answer->leastItem->dimension->code }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-3">Belum ada jawaban tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="small text-secondary mt-3">
            Kode dimensi hanya ditampilkan untuk administrator dan tidak pernah disampaikan kepada peserta.
        </div>
    </div>
@endsection
