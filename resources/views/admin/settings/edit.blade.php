@extends('layouts.admin')

@section('title', 'Pengaturan Aplikasi')
@section('page_title', 'Pengaturan Aplikasi')

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card p-4 p-md-5">
                <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <h2 class="h6 fw-bold text-dark mb-3">Informasi Umum</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Website <span class="text-danger">*</span></label>
                            <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $values['site_name'] ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tagline Platform</label>
                            <input type="text" name="site_tagline" class="form-control" value="{{ old('site_tagline', $values['site_tagline'] ?? '') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi Platform</label>
                            <textarea name="site_description" rows="3" class="form-control">{{ old('site_description', $values['site_description'] ?? '') }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Estimasi Waktu Tes Default (Menit) <span class="text-danger">*</span></label>
                            <input type="number" name="default_estimated_minutes" min="1" max="180" class="form-control" value="{{ old('default_estimated_minutes', $values['default_estimated_minutes'] ?? 10) }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Logo Website</label>
                            <input type="file" name="site_logo" class="form-control" accept="image/png,image/jpeg,image/webp">
                            <div class="form-text small">Format PNG/JPG/WEBP, maksimal 2 MB. Kosongkan untuk mempertahankan logo saat ini.</div>
                            @if(!empty($values['site_logo']))
                                <div class="d-flex align-items-center gap-3 mt-2">
                                    <img src="{{ asset('storage/' . $values['site_logo']) }}" alt="Logo" height="48" class="rounded border bg-white">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="remove_logo">
                                        <label class="form-check-label small text-danger" for="remove_logo">Hapus logo saat ini</label>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <h2 class="h6 fw-bold text-dark mb-3">Footer &amp; Kontak</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email Kontak</label>
                            <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $values['contact_email'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Teks Hak Cipta</label>
                            <input type="text" name="copyright_text" class="form-control" value="{{ old('copyright_text', $values['copyright_text'] ?? '') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Informasi Footer</label>
                            <textarea name="footer_text" rows="2" class="form-control">{{ old('footer_text', $values['footer_text'] ?? '') }}</textarea>
                        </div>
                    </div>

                    <h2 class="h6 fw-bold text-dark mb-3">Legal &amp; Keterbatasan Instrumen</h2>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Kebijakan Privasi</label>
                            <textarea name="privacy_policy_content" rows="6" class="form-control">{{ old('privacy_policy_content', $values['privacy_policy_content'] ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Catatan Keterbatasan Instrumen</label>
                            <textarea name="instrument_disclaimer" rows="3" class="form-control">{{ old('instrument_disclaimer', $values['instrument_disclaimer'] ?? '') }}</textarea>
                            <div class="form-text small">Teks ini ditampilkan pada halaman hasil dan laporan cetak sebagai pengingat bahwa hasil bukan diagnosis.</div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-dark px-4">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Pengaturan
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-4 mb-4">
                <h2 class="h6 fw-bold text-dark mb-3">Ringkasan Nilai Saat Ini</h2>
                <div class="vstack gap-2 small">
                    @forelse($settings as $setting)
                        <div class="p-2 px-3 rounded-3 border bg-light">
                            <div class="fw-semibold text-dark">{{ $setting->label }}</div>
                            <div class="text-secondary text-truncate" title="{{ $setting->value }}">
                                {{ \Illuminate\Support\Str::limit($setting->value ?? '-', 70) }}
                            </div>
                        </div>
                    @empty
                        <div class="text-secondary">Belum ada pengaturan tersimpan.</div>
                    @endforelse
                </div>
            </div>

            <div class="admin-card p-4">
                <h2 class="h6 fw-bold text-dark mb-2">Catatan</h2>
                <p class="small text-secondary mb-0">
                    Perubahan pengaturan langsung diterapkan ke seluruh halaman publik dan laporan cetak. Logo yang diunggah disimpan pada disk publik Laravel (<code>storage/app/public</code>).
                </p>
            </div>
        </div>
    </div>
@endsection
