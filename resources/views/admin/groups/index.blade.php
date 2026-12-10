@extends('layouts.admin')

@section('title', 'Kelompok & Item Pertanyaan')
@section('page_title', 'Bank Soal: ' . $version->test->title . ' (v' . $version->version_number . ')')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div class="d-flex flex-wrap align-items-center gap-2 small">
            <span class="badge text-bg-dark">Kelompok: {{ $groups->count() }} / {{ $version->expected_group_count }}</span>
            <span class="badge text-bg-light border text-dark">Target Item/Kelompok: {{ $version->items_per_group }}</span>
            @if($isLocked)
                <span class="badge text-bg-danger-subtle text-danger border border-danger-subtle">
                    <i class="fa-solid fa-lock me-1"></i> Terkunci (Sudah Ada Peserta)
                </span>
            @endif
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.tests.show', $version->test) }}" class="btn btn-outline-dark btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Versi
            </a>
            @if(!$isLocked)
                <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addGroupModal">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Kelompok
                </button>
            @endif
        </div>
    </div>

    @if($isLocked)
        <div class="alert alert-warning small d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
            <div>
                <i class="fa-solid fa-shield-halved me-1"></i>
                Versi ini tidak dapat diubah karena sudah digunakan dalam sesi peserta. Kloning versi untuk mengedit bank pertanyaan secara aman.
            </div>
            <button type="button" class="btn btn-dark btn-sm flex-shrink-0" data-bs-toggle="modal" data-bs-target="#cloneQuickModal">
                Kloning ke Versi Baru
            </button>
        </div>

        <div class="modal fade" id="cloneQuickModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('admin.versions.clone', $version) }}" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title h6 fw-bold">Kloning Versi v{{ $version->version_number }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nomor Versi Baru</label>
                            <input type="text" name="version_number" class="form-control" placeholder="1.1.0" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-semibold">Catatan</label>
                            <textarea name="notes" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-dark btn-sm">Kloning Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($groups->isEmpty())
        <div class="admin-card p-5 text-center text-secondary small">
            Belum ada kelompok pertanyaan pada versi ini. Klik <strong>Tambah Kelompok</strong> untuk mulai menyusun bank pertanyaan.
        </div>
    @else
        <div class="vstack gap-3">
            @foreach($groups as $group)
                <div class="admin-card p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 pb-3 mb-3 border-bottom">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-bold text-dark">Kelompok #{{ $group->group_number }}</span>
                                <span class="badge {{ $group->is_active ? 'text-bg-success-subtle text-success-emphasis' : 'text-bg-secondary' }}">
                                    {{ $group->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                <span class="badge text-bg-light border text-dark">{{ $group->items->count() }} item</span>
                            </div>
                            @if($group->prompt_text)
                                <div class="small text-secondary mt-1">{{ $group->prompt_text }}</div>
                            @endif
                        </div>

                        @if(!$isLocked)
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-sm btn-dark" data-bs-toggle="modal" data-bs-target="#addItemModal-{{ $group->id }}">
                                    <i class="fa-solid fa-plus me-1"></i> Tambah Item
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#editGroupModal-{{ $group->id }}">
                                    Edit Kelompok
                                </button>
                                <form method="POST" action="{{ route('admin.versions.groups.destroy', [$version, $group]) }}" onsubmit="return confirm('Hapus kelompok pertanyaan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">Urutan</th>
                                    <th>Pernyataan</th>
                                    <th style="width: 110px;">Dimensi MOST</th>
                                    <th style="width: 110px;">Dimensi LEAST</th>
                                    <th style="width: 70px;" class="text-center">Bobot</th>
                                    <th style="width: 85px;" class="text-center">Status</th>
                                    @if(!$isLocked)
                                        <th style="width: 120px;" class="text-end">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($group->items as $item)
                                    <tr>
                                        <td>{{ $item->sort_order }}</td>
                                        <td class="fw-medium text-dark">{{ $item->statement_text }}</td>
                                        <td>
                                            @if($item->dimension)
                                                <span class="badge" style="background-color: {{ $item->dimension->bg_soft_hex }}; color: {{ $item->dimension->color_hex }}; border: 1px solid {{ $item->dimension->color_hex }}33;">
                                                    {{ $item->dimension->code }} — {{ $item->dimension->name }}
                                                </span>
                                            @else
                                                <span class="text-secondary">Netral</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php $leastDim = $item->leastDimension ?? $item->dimension; @endphp
                                            @if($leastDim)
                                                <span class="badge text-bg-light border text-dark">{{ $leastDim->code }}</span>
                                            @else
                                                <span class="text-secondary">Netral</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $item->weight }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $item->is_active ? 'text-bg-success-subtle text-success-emphasis' : 'text-bg-secondary' }}">
                                                {{ $item->is_active ? 'Aktif' : 'Off' }}
                                            </span>
                                        </td>
                                        @if(!$isLocked)
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1">
                                                    <button type="button" class="btn btn-xs btn-outline-dark py-0 px-2" data-bs-toggle="modal" data-bs-target="#editItemModal-{{ $item->id }}">Edit</button>
                                                    <form method="POST" action="{{ route('admin.versions.items.destroy', [$version, $item]) }}" onsubmit="return confirm('Hapus pernyataan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-xs btn-outline-danger py-0 px-2">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>

                                    @if(!$isLocked)
                                        <div class="modal fade" id="editItemModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form method="POST" action="{{ route('admin.versions.items.update', [$version, $item]) }}" class="modal-content">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="disc_question_group_id" value="{{ $group->id }}">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title h6 fw-bold">Edit Pernyataan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body vstack gap-3">
                                                        <div>
                                                            <label class="form-label small fw-semibold">Teks Pernyataan</label>
                                                            <textarea name="statement_text" rows="2" class="form-control" required>{{ $item->statement_text }}</textarea>
                                                        </div>
                                                        <div class="row g-2">
                                                            <div class="col-6">
                                                                <label class="form-label small fw-semibold">Dimensi Utama / MOST</label>
                                                                <select name="disc_dimension_id" class="form-select">
                                                                    <option value="">-- Netral (N) --</option>
                                                                    @foreach($dimensions as $dim)
                                                                        <option value="{{ $dim->id }}" @selected($item->disc_dimension_id === $dim->id)>{{ $dim->code }} - {{ $dim->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-6">
                                                                <label class="form-label small fw-semibold">Dimensi LEAST (Opsional)</label>
                                                                <select name="least_dimension_id" class="form-select">
                                                                    <option value="">Sama dengan MOST</option>
                                                                    @foreach($dimensions as $dim)
                                                                        <option value="{{ $dim->id }}" @selected($item->least_dimension_id === $dim->id)>{{ $dim->code }} - {{ $dim->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="row g-2">
                                                            <div class="col-4">
                                                                <label class="form-label small fw-semibold">Urutan</label>
                                                                <input type="number" name="sort_order" value="{{ $item->sort_order }}" class="form-control" required>
                                                            </div>
                                                            <div class="col-4">
                                                                <label class="form-label small fw-semibold">Bobot</label>
                                                                <input type="number" step="0.1" name="weight" value="{{ $item->weight }}" class="form-control" required>
                                                            </div>
                                                            <div class="col-4 d-flex align-items-end pb-1">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($item->is_active)>
                                                                    <label class="form-check-label small">Aktif</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-dark btn-sm">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-secondary py-3">Belum ada item pernyataan di kelompok ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if(!$isLocked)
                    {{-- Add Item Modal --}}
                    <div class="modal fade" id="addItemModal-{{ $group->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('admin.versions.items.store', $version) }}" class="modal-content">
                                @csrf
                                <input type="hidden" name="disc_question_group_id" value="{{ $group->id }}">
                                <div class="modal-header">
                                    <h5 class="modal-title h6 fw-bold">Tambah Item ke Kelompok #{{ $group->group_number }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body vstack gap-3">
                                    <div>
                                        <label class="form-label small fw-semibold">Teks Pernyataan</label>
                                        <textarea name="statement_text" rows="2" class="form-control" required></textarea>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label small fw-semibold">Dimensi MOST</label>
                                            <select name="disc_dimension_id" class="form-select">
                                                <option value="">-- Netral (N) --</option>
                                                @foreach($dimensions as $dim)
                                                    <option value="{{ $dim->id }}">{{ $dim->code }} - {{ $dim->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small fw-semibold">Dimensi LEAST (Opsional)</label>
                                            <select name="least_dimension_id" class="form-select">
                                                <option value="">Sama dengan MOST</option>
                                                @foreach($dimensions as $dim)
                                                    <option value="{{ $dim->id }}">{{ $dim->code }} - {{ $dim->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-4">
                                            <label class="form-label small fw-semibold">Urutan</label>
                                            <input type="number" name="sort_order" value="{{ $group->items->count() + 1 }}" class="form-control" required>
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label small fw-semibold">Bobot</label>
                                            <input type="number" step="0.1" name="weight" value="1.0" class="form-control" required>
                                        </div>
                                        <div class="col-4 d-flex align-items-end pb-1">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                                <label class="form-check-label small">Aktif</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-dark btn-sm">Simpan Item</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Edit Group Modal --}}
                    <div class="modal fade" id="editGroupModal-{{ $group->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('admin.versions.groups.update', [$version, $group]) }}" class="modal-content">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title h6 fw-bold">Edit Kelompok #{{ $group->group_number }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body vstack gap-3">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label small fw-semibold">Nomor Kelompok</label>
                                            <input type="number" name="group_number" value="{{ $group->group_number }}" class="form-control" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small fw-semibold">Urutan Tampil</label>
                                            <input type="number" name="sort_order" value="{{ $group->sort_order }}" class="form-control" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="form-label small fw-semibold">Teks Instruksi Kelompok</label>
                                        <input type="text" name="prompt_text" value="{{ $group->prompt_text }}" class="form-control">
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($group->is_active)>
                                        <label class="form-check-label small">Kelompok Aktif</label>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-dark btn-sm">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif

    @if(!$isLocked)
        {{-- Add Group Modal --}}
        <div class="modal fade" id="addGroupModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('admin.versions.groups.store', $version) }}" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title h6 fw-bold">Tambah Kelompok Pertanyaan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body vstack gap-3">
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Nomor Kelompok</label>
                                <input type="number" name="group_number" value="{{ $groups->count() + 1 }}" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Urutan Tampil</label>
                                <input type="number" name="sort_order" value="{{ $groups->count() + 1 }}" class="form-control" required>
                            </div>
                        </div>
                        <div>
                            <label class="form-label small fw-semibold">Teks Instruksi (Opsional)</label>
                            <input type="text" name="prompt_text" class="form-control" placeholder="Pilih satu pernyataan paling sesuai dan paling tidak sesuai">
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label small">Aktif</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-dark btn-sm">Tambah Kelompok</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
