@extends('layouts.test')

@section('title', 'Review Jawaban Tes DISC')

@section('topbar_right')
    <a href="{{ route('test.take', $attempt) }}" class="btn btn-outline-dark btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Soal
    </a>
@endsection

@section('content')
<div class="container">
    <div class="mx-auto" style="max-width: 900px;">
        <div class="workspace-card p-4 p-md-5 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-4 border-bottom mb-4">
                <div>
                    <span class="small fw-semibold text-uppercase text-secondary" style="letter-spacing: 0.06em;">Konfirmasi Akhir</span>
                    <h1 class="h3 fw-bold text-dark mt-1 mb-1">Review Kelengkapan Jawaban</h1>
                    <p class="text-secondary small mb-0">
                        Pastikan seluruh {{ $summary['total_groups'] }} kelompok pertanyaan telah terisi sebelum mengirim jawaban untuk diproses.
                    </p>
                </div>
                <div class="text-md-end">
                    <div class="fs-4 fw-bold text-dark">{{ $summary['answered_count'] }} / {{ $summary['total_groups'] }}</div>
                    <div class="small {{ $summary['is_ready_to_submit'] ? 'text-success fw-semibold' : 'text-danger fw-semibold' }}">
                        {{ $summary['is_ready_to_submit'] ? 'Semua kelompok lengkap' : 'Masih ada kelompok belum lengkap' }}
                    </div>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!$summary['is_ready_to_submit'])
                <div class="alert alert-warning border-warning-subtle small d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4">
                    <div>
                        <i class="fa-solid fa-triangle-exclamation me-1"></i>
                        Kelompok berikut belum lengkap:
                        <strong>{{ implode(', ', $summary['missing_groups']) }}</strong>
                    </div>
                    <a href="{{ route('test.take', ['attempt' => $attempt, 'kelompok' => $summary['missing_groups'][0]]) }}" class="btn btn-dark btn-sm flex-shrink-0">
                        Lengkapi Kelompok #{{ $summary['missing_groups'][0] }}
                    </a>
                </div>
            @endif

            <div class="row g-3 mb-4">
                @foreach($summary['groups'] as $item)
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border h-100 {{ $item['is_answered'] ? 'bg-white border-secondary-subtle' : 'bg-danger-subtle bg-opacity-25 border-danger-subtle' }}">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold small text-dark">Kelompok {{ str_pad((string) $item['step_number'], 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="d-flex align-items-center gap-2">
                                    @if($item['is_answered'])
                                        <span class="badge text-bg-success-subtle text-success-emphasis border border-success-subtle">Terjawab</span>
                                    @else
                                        <span class="badge text-bg-danger-subtle text-danger border border-danger-subtle">Belum Lengkap</span>
                                    @endif
                                    <a href="{{ route('test.take', ['attempt' => $attempt, 'kelompok' => $item['step_number']]) }}" class="small text-decoration-none fw-medium text-dark">
                                        Ubah
                                    </a>
                                </div>
                            </div>

                            @if($item['is_answered'])
                                <div class="small text-secondary">
                                    <div class="mb-1"><span class="badge text-bg-dark me-1">P</span> {{ $item['most_statement'] }}</div>
                                    <div><span class="badge text-bg-secondary me-1">K</span> {{ $item['least_statement'] }}</div>
                                </div>
                            @else
                                <div class="small text-danger">Silakan pilih pernyataan P (MOST) dan K (LEAST).</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 pt-3 border-top">
                <a href="{{ route('test.take', $attempt) }}" class="btn btn-outline-dark">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Pengerjaan
                </a>

                <form id="submitAttemptForm" method="POST" action="{{ route('test.submit', $attempt) }}">
                    @csrf
                    <button type="submit"
                            id="finalSubmitBtn"
                            class="btn btn-dark btn-lg px-4"
                            @disabled(!$summary['is_ready_to_submit'])>
                        <i class="fa-solid fa-paper-plane me-2"></i> Kirim &amp; Lihat Hasil Tes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('submitAttemptForm');
        const btn = document.getElementById('finalSubmitBtn');
        if (!form || !btn) return;

        form.addEventListener('submit', (e) => {
            if (btn.dataset.confirmed === 'true') {
                return;
            }
            e.preventDefault();

            Swal.fire({
                title: 'Kirim Jawaban Tes DISC?',
                text: 'Setelah dikirim, jawaban akan dikunci dan diproses untuk menampilkan profil kecenderungan perilaku Anda.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Kirim Sekarang',
                cancelButtonText: 'Periksa Lagi',
                confirmButtonColor: '#0f172a',
            }).then((res) => {
                if (res.isConfirmed) {
                    btn.dataset.confirmed = 'true';
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Memproses Skor...';
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
