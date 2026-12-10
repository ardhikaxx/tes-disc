@extends('layouts.admin')

@section('title', 'Buat Instrumen Tes DISC')
@section('page_title', 'Tambah Instrumen Tes Baru')

@section('content')
    <div class="admin-card p-4 p-md-5" style="max-width: 820px;">
        <form method="POST" action="{{ route('admin.tests.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Judul Instrumen <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Slug URL</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" class="form-control" placeholder="otomatis-dari-judul">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Subjudul Singkat</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle') }}" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Deskripsi Instrumen</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Ringkasan Instruksi Khusus</label>
                    <textarea name="instructions_summary" rows="2" class="form-control">{{ old('instructions_summary') }}</textarea>
                </div>

                <hr class="my-2">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Versi Awal <span class="text-danger">*</span></label>
                    <input type="text" name="version_number" value="{{ old('version_number', '1.0.0') }}" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Target Kelompok <span class="text-danger">*</span></label>
                    <input type="number" name="expected_group_count" value="{{ old('expected_group_count', 24) }}" min="1" max="100" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Pernyataan / Kelompok <span class="text-danger">*</span></label>
                    <input type="number" name="items_per_group" value="{{ old('items_per_group', 4) }}" min="2" max="8" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Estimasi Menit <span class="text-danger">*</span></label>
                    <input type="number" name="estimated_minutes" value="{{ old('estimated_minutes', 10) }}" min="1" max="180" class="form-control" required>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Sumber / Dokumentasi Instrumen</label>
                    <input type="text" name="instrument_source" value="{{ old('instrument_source', 'Instrumen Pengembangan Mandiri (Skor Mentah MOST/LEAST/CHANGE)') }}" class="form-control">
                </div>

                <div class="col-md-4">
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', true))>
                        <label class="form-check-label small" for="is_active">Aktifkan Instrumen</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="is_public_default" value="1" id="is_public_default" @checked(old('is_public_default'))>
                        <label class="form-check-label small" for="is_public_default">Jadikan Default Publik</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="require_email" value="1" id="require_email" @checked(old('require_email'))>
                        <label class="form-check-label small" for="require_email">Wajibkan Email Peserta</label>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-dark px-4">Simpan Instrumen</button>
                <a href="{{ route('admin.tests.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
