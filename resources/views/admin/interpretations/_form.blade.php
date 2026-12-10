@php
    $editing = isset($interpretation);
    $currentType = old('interpretation_type', $editing ? $interpretation->interpretation_type : 'DIMENSION');
@endphp

<div class="admin-card p-4 p-md-5">
    <form method="POST" action="{{ $editing ? route('admin.interpretations.update', $interpretation) : route('admin.interpretations.store') }}">
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Jenis Interpretasi <span class="text-danger">*</span></label>
                <select name="interpretation_type" id="interpretation_type" class="form-select" required>
                    <option value="DIMENSION" @selected($currentType === 'DIMENSION')>Dimensi (D/I/S/C)</option>
                    <option value="PATTERN" @selected($currentType === 'PATTERN')>Pola / Kombinasi Profil</option>
                    <option value="SCORE_BAND" @selected($currentType === 'SCORE_BAND')>Kelompok Skor</option>
                </select>
            </div>

            <div class="col-md-4" id="dimensionField">
                <label class="form-label small fw-semibold">Dimensi</label>
                <select name="disc_dimension_id" class="form-select">
                    <option value="">— Pilih Dimensi —</option>
                    @foreach($dimensions as $dimension)
                        <option value="{{ $dimension->id }}" @selected(old('disc_dimension_id', $editing ? $interpretation->disc_dimension_id : null) == $dimension->id)>
                            {{ $dimension->code }} — {{ $dimension->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4" id="patternField">
                <label class="form-label small fw-semibold">Pola Profil</label>
                <select name="disc_pattern_id" class="form-select">
                    <option value="">— Pilih Pola —</option>
                    @foreach($patterns as $pattern)
                        <option value="{{ $pattern->id }}" @selected(old('disc_pattern_id', $editing ? $interpretation->disc_pattern_id : null) == $pattern->id)>
                            {{ $pattern->code }} — {{ $pattern->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Versi Instrumen (Opsional)</label>
                <select name="disc_test_version_id" class="form-select">
                    <option value="">Global (berlaku untuk semua versi)</option>
                    @foreach($versions as $version)
                        <option value="{{ $version->id }}" @selected(old('disc_test_version_id', $editing ? $interpretation->disc_test_version_id : null) == $version->id)>
                            {{ $version->test?->title }} — v{{ $version->version_number }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Label Band Skor</label>
                <input type="text" name="score_band" class="form-control" value="{{ old('score_band', $editing ? $interpretation->score_band : null) }}" placeholder="mis. Tinggi / Sedang / Rendah">
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-semibold">Skor Minimum</label>
                <input type="number" step="0.01" name="min_score" class="form-control" value="{{ old('min_score', $editing ? $interpretation->min_score : null) }}" placeholder="opsional">
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-semibold">Skor Maksimum</label>
                <input type="number" step="0.01" name="max_score" class="form-control" value="{{ old('max_score', $editing ? $interpretation->max_score : null) }}" placeholder="opsional">
            </div>

            <div class="col-12">
                <div class="alert alert-light border small mb-0">
                    Biarkan rentang skor kosong agar interpretasi berlaku untuk <strong>semua nilai skor</strong>. Isi hanya jika instrumen Anda memiliki pembatasan band skor yang terdokumentasi.
                </div>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Judul Interpretasi <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $editing ? $interpretation->title : null) }}" maxlength="180" required>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Ringkasan / Deskripsi Utama <span class="text-danger">*</span></label>
                <textarea name="summary" rows="3" class="form-control" required>{{ old('summary', $editing ? $interpretation->summary : null) }}</textarea>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Gaya Pengambilan Keputusan</label>
                <textarea name="decision_making" rows="3" class="form-control">{{ old('decision_making', $editing ? $interpretation->decision_making : null) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Pola Komunikasi</label>
                <textarea name="communication_style" rows="3" class="form-control">{{ old('communication_style', $editing ? $interpretation->communication_style : null) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Lingkungan Kerja Nyaman</label>
                <textarea name="work_environment" rows="3" class="form-control">{{ old('work_environment', $editing ? $interpretation->work_environment : null) }}</textarea>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kekuatan Potensial <span class="text-secondary fw-normal">(satu poin per baris)</span></label>
                <textarea name="strengths_text" rows="5" class="form-control">{{ old('strengths_text', $editing ? implode("\n", $interpretation->strengths ?? []) : null) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Potensi Tantangan <span class="text-secondary fw-normal">(satu poin per baris)</span></label>
                <textarea name="challenges_text" rows="5" class="form-control">{{ old('challenges_text', $editing ? implode("\n", $interpretation->challenges ?? []) : null) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Saran Pengembangan Diri <span class="text-secondary fw-normal">(satu poin per baris)</span></label>
                <textarea name="development_advice_text" rows="5" class="form-control">{{ old('development_advice_text', $editing ? implode("\n", $interpretation->development_advice ?? []) : null) }}</textarea>
            </div>

            <div class="col-md-8">
                <label class="form-label small fw-semibold">Referensi Sumber</label>
                <input type="text" name="source_reference" class="form-control" value="{{ old('source_reference', $editing ? $interpretation->source_reference : null) }}" placeholder="mis. Konten pengembangan mandiri, bab 3 manual instrumen">
            </div>
            <div class="col-md-4 d-flex align-items-end pb-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $editing ? $interpretation->is_active : true))>
                    <label class="form-check-label small" for="is_active">Aktif (tampil pada hasil)</label>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-dark px-4">
                <i class="fa-solid fa-floppy-disk me-1"></i> {{ $editing ? 'Simpan Perubahan' : 'Simpan Interpretasi' }}
            </button>
            <a href="{{ route('admin.interpretations.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const typeSelect = document.getElementById('interpretation_type');
        const dimensionField = document.getElementById('dimensionField');
        const patternField = document.getElementById('patternField');

        function syncFields() {
            const type = typeSelect.value;
            dimensionField.classList.toggle('d-none', type === 'PATTERN');
            patternField.classList.toggle('d-none', type !== 'PATTERN');
        }

        typeSelect.addEventListener('change', syncFields);
        syncFields();
    });
</script>
@endpush
