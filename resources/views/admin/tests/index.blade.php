@extends('layouts.admin')

@section('title', 'Instrumen Tes DISC')
@section('page_title', 'Pengelolaan Instrumen Tes DISC')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <p class="text-secondary small mb-0">Kelola daftar instrumen tes DISC, versi bank pertanyaan, serta instrumen default yang tampil di halaman publik.</p>
        <a href="{{ route('admin.tests.create') }}" class="btn btn-dark btn-sm px-3">
            <i class="fa-solid fa-plus me-1"></i> Tambah Instrumen
        </a>
    </div>

    <div class="admin-card p-3 p-md-4">
        @if($tests->isEmpty())
            <div class="text-center py-5 text-secondary small">Belum ada instrumen tes DISC.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Instrumen</th>
                            <th>Versi Aktif</th>
                            <th class="text-center">Estimasi</th>
                            <th class="text-center">Sesi</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tests as $test)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">
                                        {{ $test->title }}
                                        @if($test->is_public_default)
                                            <span class="badge text-bg-dark ms-1">Default Publik</span>
                                        @endif
                                    </div>
                                    <div class="text-secondary">{{ $test->subtitle ?: $test->slug }}</div>
                                </td>
                                <td>
                                    @if($test->currentVersion)
                                        <span class="badge text-bg-light border text-dark">v{{ $test->currentVersion->version_number }}</span>
                                        <span class="text-secondary">({{ $test->currentVersion->expected_group_count }} kelompok)</span>
                                    @else
                                        <span class="text-secondary">Belum dipublikasi ({{ $test->versions_count }} draf)</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $test->estimated_minutes }} mnt</td>
                                <td class="text-center">{{ $test->attempts_count }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $test->is_active ? 'text-bg-success-subtle text-success-emphasis' : 'text-bg-secondary-subtle text-secondary' }}">
                                        {{ $test->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.tests.show', $test) }}" class="btn btn-sm btn-dark">Kelola Versi &amp; Soal</a>
                                        <a href="{{ route('admin.tests.edit', $test) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                        @if(!$test->is_public_default && $test->is_active)
                                            <form method="POST" action="{{ route('admin.tests.set-default', $test) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Jadikan Default Publik">Set Default</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $tests->links() }}</div>
        @endif
    </div>
@endsection
