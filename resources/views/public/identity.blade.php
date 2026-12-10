@extends('layouts.public')

@section('title', 'Identitas Peserta Tes DISC')

@section('content')
    <div class="container py-5">
        <div class="mx-auto" style="max-width: 620px;">
            <div class="mb-4">
                <span class="section-eyebrow">Langkah Awal</span>
                <h1 class="h2 fw-bold text-dark mt-2 mb-2">Identitas Peserta</h1>
                <p class="text-secondary mb-0">
                    Masukkan informasi singkat berikut untuk membuat sesi pengerjaan tes yang terhubung khusus dengan Anda. Tidak perlu membuat akun.
                </p>
            </div>

            @if($activeTests->isEmpty())
                <div class="editorial-card p-4 text-center">
                    <i class="fa-regular fa-folder-open fa-2x text-secondary mb-3"></i>
                    <h2 class="h5 fw-bold text-dark">Belum Ada Instrumen Aktif</h2>
                    <p class="text-secondary small mb-3">Saat ini belum ada instrumen tes DISC yang dipublikasikan oleh administrator.</p>
                    <a href="{{ route('home') }}" class="btn btn-outline-ink btn-sm">Kembali ke Beranda</a>
                </div>
            @else
                <div class="editorial-card p-4 p-md-5">
                    <form method="POST" action="{{ route('test.start') }}" novalidate>
                        @csrf

                        @if($activeTests->count() > 1)
                            <div class="mb-4">
                                <label for="disc_test_id" class="form-label fw-semibold small text-dark">Pilih Instrumen Tes</label>
                                <select name="disc_test_id" id="disc_test_id" class="form-select @error('disc_test_id') is-invalid @enderror">
                                    @foreach($activeTests as $itemTest)
                                        <option value="{{ $itemTest->id }}"
                                                data-require-email="{{ $itemTest->require_email ? '1' : '0' }}"
                                                @selected(old('disc_test_id', $selectedTest?->id) == $itemTest->id)>
                                            {{ $itemTest->title }} ({{ $itemTest->currentVersion?->expected_group_count ?? 24 }} Kelompok • ~{{ $itemTest->estimated_minutes }} mnt)
                                        </option>
                                    @endforeach
                                </select>
                                @error('disc_test_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @else
                            <input type="hidden" name="disc_test_id" value="{{ $selectedTest->id }}">
                            <div class="p-3 rounded-3 bg-light border mb-4">
                                <div class="small text-secondary">Instrumen Terpilih</div>
                                <div class="fw-bold text-dark">{{ $selectedTest->title }}</div>
                                <div class="small text-secondary mt-1">
                                    Versi {{ $selectedTest->currentVersion?->version_number ?? '1.0.0' }} •
                                    {{ $selectedTest->currentVersion?->expected_group_count ?? 24 }} Kelompok Pernyataan •
                                    Estimasi {{ $selectedTest->estimated_minutes }} Menit
                                </div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="participant_name" class="form-label fw-semibold small text-dark">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control form-control-lg @error('participant_name') is-invalid @enderror"
                                   id="participant_name"
                                   name="participant_name"
                                   value="{{ old('participant_name') }}"
                                   placeholder="Contoh: Ardhika Pratama"
                                   required
                                   autofocus>
                            @error('participant_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="participant_email" class="form-label fw-semibold small text-dark">
                                Alamat Email
                                <span id="emailRequirementBadge" class="text-secondary fw-normal">
                                    ({{ $selectedTest?->require_email ? 'Wajib' : 'Opsional' }})
                                </span>
                            </label>
                            <input type="email"
                                   class="form-control form-control-lg @error('participant_email') is-invalid @enderror"
                                   id="participant_email"
                                   name="participant_email"
                                   value="{{ old('participant_email') }}"
                                   placeholder="nama@domain.com">
                            @error('participant_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text small">Digunakan hanya sebagai identitas tambahan pada laporan hasil Anda.</div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-ink btn-lg">
                                Mulai Pengerjaan Tes <i class="fa-solid fa-play ms-2"></i>
                            </button>
                            <a href="{{ route('test.instructions') }}" class="btn btn-link text-secondary text-decoration-none btn-sm mt-1">
                                <i class="fa-solid fa-arrow-left me-1"></i> Baca Kembali Instruksi
                            </a>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const select = document.getElementById('disc_test_id');
        const badge = document.getElementById('emailRequirementBadge');
        if (!select || !badge) return;

        select.addEventListener('change', () => {
            const opt = select.options[select.selectedIndex];
            const required = opt && opt.dataset.requireEmail === '1';
            badge.textContent = required ? '(Wajib)' : '(Opsional)';
        });
    });
</script>
@endpush
