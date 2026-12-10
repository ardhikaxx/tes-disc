@extends('layouts.admin')

@section('title', 'Detail Instrumen — ' . $test->title)
@section('page_title', $test->title)

@section('content')
    <div class="admin-card p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge {{ $test->is_active ? 'text-bg-success-subtle text-success-emphasis' : 'text-bg-secondary' }}">
                        {{ $test->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    @if($test->is_public_default)
                        <span class="badge text-bg-dark">Default Halaman Publik</span>
                    @endif
                    <span class="badge text-bg-light border text-dark">Estimasi {{ $test->estimated_minutes }} Menit</span>
                    <span class="badge text-bg-light border text-dark">{{ $test->require_email ? 'Email Wajib' : 'Email Opsional' }}</span>
                </div>
                <p class="small text-secondary mb-0">{{ $test->description }}</p>
            </div>
            <div class="d-flex gap-2 flex-shrink-0">
                <a href="{{ route('admin.tests.edit', $test) }}" class="btn btn-outline-dark btn-sm">Edit Info</a>
                <a href="{{ route('admin.tests.index') }}" class="btn btn-outline-secondary btn-sm">Semua Instrumen</a>
            </div>
        </div>
    </div>

    <div class="admin-card p-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold mb-0">Daftar Versi Instrumen</h2>
                <span class="small text-secondary">Versi yang sudah memiliki peserta akan otomatis terkunci. Gunakan <strong>Kloning Versi</strong> untuk membuat revisi baru tanpa merusak hasil historis.</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Versi</th>
                        <th>Algoritma</th>
                        <th class="text-center">Kelompok</th>
                        <th class="text-center">Peserta</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($test->versions as $version)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">v{{ $version->version_number }}</div>
                                <div class="text-secondary">{{ $version->notes ?: $version->instrument_source }}</div>
                            </td>
                            <td>
                                <span class="badge text-bg-light border text-dark">{{ $version->algorithm_version }}</span>
                                <div class="text-secondary mt-1">{{ $version->has_official_norms ? 'Norma Resmi Aktif' : 'Skor Mentah Transparan' }}</div>
                            </td>
                            <td class="text-center">{{ $version->question_groups_count }} / {{ $version->expected_group_count }}</td>
                            <td class="text-center">
                                {{ $version->attempts_count }}
                                @if($version->attempts_count > 0)
                                    <i class="fa-solid fa-lock text-secondary ms-1" title="Terkunci karena sudah digunakan peserta"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($version->status === \App\Enums\VersionStatus::Published)
                                    <span class="badge text-bg-success-subtle text-success-emphasis">Dipublikasikan</span>
                                @elseif($version->status === \App\Enums\VersionStatus::Draft)
                                    <span class="badge text-bg-warning-subtle text-warning-emphasis">Draf</span>
                                @else
                                    <span class="badge text-bg-secondary-subtle text-secondary">Diarsipkan</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                    <a href="{{ route('admin.versions.groups.index', $version) }}" class="btn btn-sm btn-dark">
                                        Kelompok &amp; Soal
                                    </a>
                                    <a href="{{ route('admin.versions.scoring.show', $version) }}" class="btn btn-sm btn-outline-dark">
                                        Aturan Skor
                                    </a>
                                    @if($version->status !== \App\Enums\VersionStatus::Published)
                                        <form method="POST" action="{{ route('admin.versions.publish', $version) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">Publikasikan</button>
                                        </form>
                                    @endif
                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#cloneModal-{{ $version->id }}">
                                        Kloning
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- Clone Modal --}}
                        <div class="modal fade" id="cloneModal-{{ $version->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('admin.versions.clone', $version) }}" class="modal-content">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title h6 fw-bold">Kloning Versi v{{ $version->version_number }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p class="small text-secondary">Semua kelompok pertanyaan, item pernyataan, aturan skor, dan pola dari versi ini akan disalin ke versi draf baru.</p>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Nomor Versi Baru <span class="text-danger">*</span></label>
                                            <input type="text" name="version_number" class="form-control" placeholder="Contoh: 1.1.0" required>
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label small fw-semibold">Catatan Perubahan</label>
                                            <textarea name="notes" rows="2" class="form-control" placeholder="Alasan pembuatan versi baru"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-dark btn-sm">Buat Versi Kloning</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
