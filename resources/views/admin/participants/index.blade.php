@extends('layouts.admin')

@section('title', 'Data Peserta')
@section('page_title', 'Data Peserta &amp; Hasil Tes')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <p class="text-secondary small mb-0">
            Data pribadi peserta bersifat rahasia dan hanya dapat diakses oleh administrator. Gunakan filter untuk menelusuri sesi pengerjaan.
        </p>
        <a href="{{ route('admin.participants.export', request()->query()) }}" class="btn btn-outline-dark btn-sm">
            <i class="fa-solid fa-file-csv me-1"></i> Ekspor CSV
        </a>
    </div>

    <div class="admin-card p-3 p-md-4 mb-4">
        <form method="GET" action="{{ route('admin.participants.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Cari</label>
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Nama, email, atau token">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Instrumen</label>
                <select name="disc_test_id" class="form-select form-select-sm">
                    <option value="">Semua Instrumen</option>
                    @foreach($tests as $test)
                        <option value="{{ $test->id }}" @selected((string) request('disc_test_id') === (string) $test->id)>{{ $test->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Mulai Tanggal</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm">Terapkan Filter</button>
                <a href="{{ route('admin.participants.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="admin-card p-3 p-md-4">
        @if($attempts->isEmpty())
            <div class="text-center py-5 text-secondary small">
                <i class="fa-regular fa-users fa-2x mb-3 d-block"></i>
                Tidak ada data peserta yang cocok dengan filter.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Peserta</th>
                            <th>Instrumen</th>
                            <th>Status</th>
                            <th class="text-center">Profil</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attempts as $attempt)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $attempt->participant_name }}</div>
                                    <div class="text-secondary">{{ $attempt->participant_email ?: 'Tanpa email' }}</div>
                                </td>
                                <td>
                                    <div>{{ $attempt->test?->title ?? '-' }}</div>
                                    <div class="text-secondary">v{{ $attempt->instrument_version_snapshot }}</div>
                                </td>
                                <td>
                                    <span class="badge {{
                                        $attempt->isCompleted() ? 'text-bg-success-subtle text-success-emphasis'
                                        : ($attempt->status?->value === 'SUBMITTED' ? 'text-bg-info-subtle text-info-emphasis' : 'text-bg-warning-subtle text-warning-emphasis')
                                    }}">
                                        {{ $attempt->status?->label() }}
                                    </span>
                                </td>
                                <td class="text-center fw-bold">{{ $attempt->result?->dominant_profile ?? '-' }}</td>
                                <td class="text-secondary">{{ $attempt->started_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="text-secondary">{{ $attempt->completed_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.participants.show', $attempt) }}" class="btn btn-sm btn-outline-dark">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $attempts->links() }}</div>
        @endif
    </div>
@endsection
