@extends('layouts.public')

@section('title', $appSettings['site_name'] ?? 'DISC Insight')

@section('content')
    {{-- Hero Section --}}
    <section class="py-5 py-lg-6 border-bottom" style="background-color: #ffffff;">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="section-eyebrow d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill border bg-light mb-3">
                        <i class="fa-solid fa-layer-group text-dark"></i>
                        Asesmen Gaya Perilaku Forced Choice
                    </span>
                    <h1 class="display-5 fw-bold text-dark mb-3" style="line-height: 1.15;">
                        Kenali Gaya Perilaku dan Potensi Dirimu
                    </h1>
                    <p class="lead text-secondary mb-4" style="max-width: 600px;">
                        {{ $appSettings['site_description'] ?? 'Tes Kepribadian DISC membantu Anda memahami kecenderungan cara merespons tantangan, berinteraksi dengan orang lain, menjaga stabilitas kerja, dan mengelola standar ketelitian.' }}
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                        <a href="{{ route('test.instructions') }}" class="btn btn-ink btn-lg px-4">
                            Mulai Tes DISC <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                        <a href="#cara-kerja" class="btn btn-outline-ink btn-lg px-4">
                            Pelajari Cara Kerja
                        </a>
                    </div>

                    <div class="d-flex flex-wrap gap-4 pt-2 text-secondary small">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-regular fa-clock text-dark"></i>
                            <span>Estimasi {{ $featuredTest?->estimated_minutes ?? ($appSettings['default_estimated_minutes'] ?? 10) }} menit</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-regular fa-rectangle-list text-dark"></i>
                            <span>{{ $featuredTest?->currentVersion?->expected_group_count ?? 24 }} kelompok pernyataan</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-regular fa-user text-dark"></i>
                            <span>Tanpa perlu registrasi akun</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="editorial-card p-4 p-md-4 bg-light bg-opacity-50">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small fw-semibold text-dark">Empat Dimensi Perilaku</span>
                            <span class="badge text-bg-light border text-secondary">Model DISC</span>
                        </div>
                        <div class="row g-3">
                            @foreach($dimensions as $dimension)
                                <div class="col-6">
                                    <div class="editorial-card p-3 h-100" style="border-top: 3px solid {{ $dimension->color_hex }};">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="fw-bold fs-4 font-display" style="color: {{ $dimension->color_hex }};">{{ $dimension->code }}</span>
                                            <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background-color: {{ $dimension->color_hex }};"></span>
                                        </div>
                                        <div class="fw-semibold text-dark small mb-1">{{ $dimension->name }}</div>
                                        <div class="text-secondary" style="font-size: 0.78rem;">{{ $dimension->tagline }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4 Dimensions Explanation --}}
    <section class="py-5" style="background-color: #f8fafc;">
        <div class="container py-lg-3">
            <div class="mb-4 pb-2" style="max-width: 680px;">
                <span class="section-eyebrow">Kerangka Empat Dimensi</span>
                <h2 class="h2 fw-bold text-dark mt-2 mb-2">Memahami Spektrum Gaya Perilaku DISC</h2>
                <p class="text-secondary mb-0">
                    Setiap individu memiliki kombinasi unik dari keempat dimensi berikut. Tidak ada dimensi yang lebih baik atau lebih buruk—masing-masing merepresentasikan gaya adaptasi dan kontribusi yang berbeda.
                </p>
            </div>

            <div class="row g-4">
                @foreach($dimensions as $dimension)
                    <div class="col-md-6 col-lg-3">
                        <div class="editorial-card editorial-card-hover p-4 h-100 d-flex flex-column">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-3 fw-bold font-display mb-3"
                                 style="width: 48px; height: 48px; background-color: {{ $dimension->bg_soft_hex }}; color: {{ $dimension->color_hex }}; font-size: 1.25rem; border: 1px solid {{ $dimension->color_hex }}33;">
                                {{ $dimension->code }}
                            </div>
                            <h3 class="h5 fw-bold text-dark mb-1">{{ $dimension->name }}</h3>
                            <p class="small fw-medium mb-3" style="color: {{ $dimension->color_hex }};">{{ $dimension->tagline }}</p>
                            <p class="text-secondary small mb-0 flex-grow-1">{{ $dimension->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section id="cara-kerja" class="py-5 border-top border-bottom" style="background-color: #ffffff;">
        <div class="container py-lg-3">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5">
                    <span class="section-eyebrow">Alur Asesmen</span>
                    <h2 class="h2 fw-bold text-dark mt-2 mb-3">Bagaimana Tes DISC Ini Bekerja</h2>
                    <p class="text-secondary mb-4">
                        Platform ini menggunakan pendekatan <strong>Forced Choice</strong>: pada setiap kelompok pernyataan, Anda diminta menentukan perilaku yang <strong>PALING menggambarkan diri Anda (MOST/P)</strong> dan yang <strong>PALING TIDAK menggambarkan diri Anda (LEAST/K)</strong>.
                    </p>
                    <div class="editorial-card p-3 bg-light border">
                        <div class="d-flex gap-3">
                            <i class="fa-solid fa-shield-halved text-dark mt-1"></i>
                            <div class="small text-secondary">
                                <strong class="text-dark d-block mb-1">Catatan Batasan Instrumen</strong>
                                {{ $appSettings['instrument_disclaimer'] ?? 'Hasil tes merupakan gambaran kecenderungan perilaku berdasarkan pilihan Anda, bukan diagnosis psikologis, psikiatris, ataupun medis.' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="editorial-card p-4 h-100">
                                <div class="text-secondary fw-bold small mb-2">01 / PERSIAPAN</div>
                                <h3 class="h6 fw-bold text-dark mb-2">Baca Instruksi &amp; Isi Identitas</h3>
                                <p class="small text-secondary mb-0">
                                    Pahami aturan pemilihan MOST dan LEAST lalu masukkan nama Anda untuk membuat sesi pengerjaan yang aman.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="editorial-card p-4 h-100">
                                <div class="text-secondary fw-bold small mb-2">02 / PENGERJAAN</div>
                                <h3 class="h6 fw-bold text-dark mb-2">Pilih P &amp; K Secara Jujur</h3>
                                <p class="small text-secondary mb-0">
                                    Jawab setiap kelompok pernyataan sesuai perilaku alami sehari-hari. Jawaban tersimpan otomatis di setiap langkah.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="editorial-card p-4 h-100">
                                <div class="text-secondary fw-bold small mb-2">03 / LAPORAN</div>
                                <h3 class="h6 fw-bold text-dark mb-2">Tinjau Profil &amp; Cetak Hasil</h3>
                                <p class="small text-secondary mb-0">
                                    Dapatkan grafik Radar, perbandingan MOST/LEAST/CHANGE, interpretasi dimensi, kekuatan, dan saran pengembangan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="editorial-card p-4 mt-4">
                        <h3 class="h6 fw-bold text-dark mb-3">Apa yang Akan Anda Peroleh Setelah Selesai?</h3>
                        <div class="row g-3 small text-secondary">
                            <div class="col-sm-6 d-flex gap-2">
                                <i class="fa-solid fa-check text-dark mt-1"></i>
                                <span>Visualisasi Grafik Radar &amp; Grafik Batang untuk D, I, S, dan C</span>
                            </div>
                            <div class="col-sm-6 d-flex gap-2">
                                <i class="fa-solid fa-check text-dark mt-1"></i>
                                <span>Pemisahan data skor MOST, LEAST, dan CHANGE secara transparan</span>
                            </div>
                            <div class="col-sm-6 d-flex gap-2">
                                <i class="fa-solid fa-check text-dark mt-1"></i>
                                <span>Analisis gaya pengambilan keputusan, komunikasi, dan lingkungan kerja nyaman</span>
                            </div>
                            <div class="col-sm-6 d-flex gap-2">
                                <i class="fa-solid fa-check text-dark mt-1"></i>
                                <span>Ringkasan potensi kekuatan, tantangan, saran pengembangan, dan opsi Cetak PDF</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-5" style="background-color: #f8fafc;">
        <div class="container">
            <div class="editorial-card p-4 p-md-5 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                <div>
                    <span class="section-eyebrow">Siap Memulai?</span>
                    <h2 class="h3 fw-bold text-dark mt-1 mb-2">Mulai Kenali Kecenderungan Perilaku Anda</h2>
                    <p class="text-secondary mb-0">Luangkan sekitar {{ $featuredTest?->estimated_minutes ?? 10 }} menit di tempat yang tenang untuk hasil yang paling merepresentasikan diri Anda.</p>
                </div>
                <div class="flex-shrink-0">
                    <a href="{{ route('test.instructions') }}" class="btn btn-ink btn-lg px-4">
                        Mulai Tes DISC <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
