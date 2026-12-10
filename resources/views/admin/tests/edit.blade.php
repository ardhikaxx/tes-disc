@extends('layouts.admin')

@section('title', 'Edit Instrumen Tes')
@section('page_title', 'Edit Informasi Instrumen: ' . $test->title)

@section('content')
    <div class="admin-card p-4 p-md-5" style="max-width: 820px;">
        <form method="POST" action="{{ route('admin.tests.update', $test) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Judul Instrumen <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $test->title) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Slug URL <span class="text-danger">*</span></label>
                    <input type="text" name="slug" value="{{ old('slug', $test->slug) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Subjudul</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $test->subtitle) }}" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $test->description) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Ringkasan Instruksi</label>
                    <textarea name="instructions_summary" rows="2" class="form-control">{{ old('instructions_summary', $test->instructions_summary) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Estimasi Menit <span class="text-danger">*</span></label>
                    <input type="number" name="estimated_minutes" value="{{ old('estimated_minutes', $test->estimated_minutes) }}" min="1" max="180" class="form-control" required>
                </div>
                <div class="col-md-8 d-flex flex-wrap align-items-end gap-4 pb-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $test->is_active))>
                        <label class="form-check-label small" for="is_active">Aktif</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_public_default" value="1" id="is_public_default" @checked(old('is_public_default', $test->is_public_default))>
                        <label class="form-check-label small" for="is_public_default">Default Publik</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="require_email" value="1" id="require_email" @checked(old('require_email', $test->require_email))>
                        <label class="form-check-label small" for="require_email">Wajibkan Email</label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark px-4">Simpan Perubahan</button>
                    <a href="{{ route('admin.tests.show', $test) }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </div>
        </form>
    </div>
@endsection
