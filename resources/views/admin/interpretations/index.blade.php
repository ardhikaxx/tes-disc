@extends('layouts.admin')

@section('title', 'Interpretasi Hasil')
@section('page_title', 'Interpretasi Hasil')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <p class="text-secondary small mb-0">
            Kelola konten interpretasi yang tampil pada halaman hasil peserta: deskripsi dimensi, pola kombinasi profil, kekuatan, tantangan, dan saran pengembangan.
        </p>
        <a href="{{ route('admin.interpretations.create') }}" class="btn btn-dark btn-sm px-3">
            <i class="fa-solid fa-plus me-1"></i> Tambah Interpretasi
        </a>
    </div>

    <div class="admin-card p-3 p-md-4 mb-4">
        <form method="GET" action="{{ route('admin.interpretations.index') }}" class="row g-2 align-items-end">
            <div class="col-sm-5 col-lg-4">
                <label class="form-label small fw-semibold">Jenis Interpretasi</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    <option value="DIMENSION" @selected(request('type') === 'DIMENSION')>Dimensi (D/I/S/C)</option>
                    <option value="PATTERN" @selected(request('type') === 'PATTERN')>Pola / Kombinasi Profil</option>
                    <option value="SCORE_BAND" @selected(request('type') === 'SCORE_BAND')>Kelompok Skor</option>
                </select>
            </div>
            <div class="col-sm-5 col-lg-4">
                <label class="form-label small fw-semibold">Dimensi</label>
                <select name="dimension_id" class="form-select form-select-sm">
                    <option value="">Semua Dimensi</option>
                    @foreach($dimensions as $dimension)
                        <option value="{{ $dimension->id }}" @selected((string) request('dimension_id') === (string) $dimension->id)>
                            {{ $dimension->code }} — {{ $dimension->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-2 col-lg-4 d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.interpretations.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="admin-card p-3 p-md-4">
        @if($interpretations->isEmpty())
            <div class="text-center py-5 text-secondary small">
                <i class="fa-regular fa-book-open fa-2x mb-3 d-block"></i>
                Belum ada konten interpretasi. Klik <strong>Tambah Interpretasi</strong> untuk memulai.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Jenis</th>
                            <th>Dimensi / Pola</th>
                            <th>Band Skor</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($interpretations as $interpretation)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $interpretation->title }}</div>
                                    <div class="text-secondary text-truncate" style="max-width: 340px;">{{ $interpretation->summary }}</div>
                                </td>
                                <td>
                                    <span class="badge {{ $interpretation->interpretation_type === 'PATTERN' ? 'text-bg-dark' : 'text-bg-light border text-dark' }}">
                                        {{ $interpretation->interpretation_type }}
                                    </span>
                                </td>
                                <td>
                                    @if($interpretation->dimension)
                                        <span class="badge" style="background-color: {{ $interpretation->dimension->bg_soft_hex }}; color: {{ $interpretation->dimension->color_hex }}; border: 1px solid {{ $interpretation->dimension->color_hex }}33;">
                                            {{ $interpretation->dimension->code }} — {{ $interpretation->dimension->name }}
                                        </span>
                                    @elseif($interpretation->pattern)
                                        <span class="fw-semibold text-dark">{{ $interpretation->pattern->code }}</span>
                                        <span class="text-secondary">— {{ $interpretation->pattern->name }}</span>
                                    @else
                                        <span class="text-secondary">Global</span>
                                    @endif
                                    @if($interpretation->version)
                                        <div class="text-secondary mt-1">v{{ $interpretation->version->version_number }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($interpretation->min_score !== null || $interpretation->max_score !== null)
                                        {{ $interpretation->min_score ?? '−∞' }} — {{ $interpretation->max_score ?? '+∞' }}
                                    @else
                                        <span class="text-secondary">Semua skor</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $interpretation->is_active ? 'text-bg-success-subtle text-success-emphasis' : 'text-bg-secondary' }}">
                                        {{ $interpretation->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.interpretations.edit', $interpretation) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                        <form method="POST" action="{{ route('admin.interpretations.destroy', $interpretation) }}" onsubmit="return confirm('Hapus interpretasi ini? Konten yang sudah digunakan pada hasil lama tersimpan dalam snapshot masing-masing hasil.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $interpretations->links() }}</div>
        @endif
    </div>
@endsection
