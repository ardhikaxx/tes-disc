@extends('layouts.admin')

@section('title', 'Aturan Skor — v' . $version->version_number)
@section('page_title', 'Aturan Penilaian: ' . $version->test->title . ' (v' . $version->version_number . ')')

@section('content')
    @if($version->isLocked())
        <div class="alert alert-warning small d-flex justify-content-between align-items-center mb-4">
            <div>
                <i class="fa-solid fa-lock me-1"></i>
                Versi ini sudah memiliki riwayat peserta sehingga konfigurasi skornya dikunci. Silakan kloning versi terlebih dahulu untuk mengubah aturan.
            </div>
            <a href="{{ route('admin.tests.show', $version->test) }}" class="btn btn-dark btn-sm">Kembali ke Daftar Versi</a>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="admin-card p-4">
                <h2 class="h6 fw-bold mb-3">Konfigurasi Instrumen &amp; Aturan Penilaian</h2>
                <form method="POST" action="{{ route('admin.versions.scoring.update', $version) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jumlah Kelompok Target</label>
                            <input type="number" name="expected_group_count" value="{{ old('expected_group_count', $version->expected_group_count) }}" class="form-control" @disabled($version->isLocked()) required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jumlah Pernyataan / Kelompok</label>
                            <input type="number" name="items_per_group" value="{{ old('items_per_group', $version->items_per_group) }}" class="form-control" @disabled($version->isLocked()) required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Versi Algoritma</label>
                            <input type="text" name="algorithm_version" value="{{ old('algorithm_version', $version->algorithm_version) }}" class="form-control" @disabled($version->isLocked()) required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Aturan</label>
                            <input type="text" name="rule_name" value="{{ old('rule_name', $rule?->rule_name ?? 'Forced-Choice MOST/LEAST/CHANGE Tally') }}" class="form-control" @disabled($version->isLocked()) required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Bobot MOST</label>
                            <input type="number" step="0.1" name="most_weight" value="{{ old('most_weight', $rule?->most_weight ?? 1.0) }}" class="form-control" @disabled($version->isLocked()) required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Bobot LEAST</label>
                            <input type="number" step="0.1" name="least_weight" value="{{ old('least_weight', $rule?->least_weight ?? 1.0) }}" class="form-control" @disabled($version->isLocked()) required>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="compute_change" value="1" id="compute_change" @checked(old('compute_change', $rule?->compute_change ?? true)) @disabled($version->isLocked())>
                                <label class="form-check-label small" for="compute_change">Hitung CHANGE = MOST − LEAST</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Sumber Instrumen</label>
                            <input type="text" name="instrument_source" value="{{ old('instrument_source', $version->instrument_source) }}" class="form-control" @disabled($version->isLocked())>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Referensi Aturan Skor</label>
                            <textarea name="source_reference" rows="2" class="form-control" @disabled($version->isLocked())>{{ old('source_reference', $rule?->source_reference) }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        @if(!$version->isLocked())
                            <button type="submit" class="btn btn-dark">Simpan Aturan Skor</button>
                        @endif
                        <a href="{{ route('admin.tests.show', $version->test) }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="admin-card p-4">
                <h2 class="h6 fw-bold mb-2">Pola Profil Aktif ({{ $version->patterns->isNotEmpty() ? 'Khusus Versi' : 'Global' }})</h2>
                <p class="small text-secondary mb-3">Digunakan oleh <code>DiscScoringService</code> untuk menentukan profil dominan atau kombinasi dua dimensi secara deterministik.</p>

                <div class="vstack gap-2 small">
                    @foreach(($version->patterns->isNotEmpty() ? $version->patterns : $globalPatterns) as $pattern)
                        <div class="p-2 px-3 rounded-3 border bg-light d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold text-dark">{{ $pattern->code }}</span> — {{ $pattern->name }}
                                <div class="text-secondary" style="font-size: 0.75rem;">
                                    Tipe: {{ $pattern->pattern_type }} • Prioritas: {{ $pattern->priority }}
                                    @if($pattern->max_gap !== null) • Maks Selisih: {{ $pattern->max_gap }} @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
