@extends('layouts.public')

@section('title', 'Instruksi Pengerjaan Tes DISC')

@section('content')
    <div class="container py-5">
        <div class="mx-auto" style="max-width: 860px;">
            <div class="mb-4">
                <span class="section-eyebrow">Panduan Peserta</span>
                <h1 class="h2 fw-bold text-dark mt-2 mb-2">Instruksi Pengerjaan Tes DISC</h1>
                <p class="text-secondary mb-0">
                    Mohon baca petunjuk singkat berikut sebelum memulai agar pengisian berjalan lancar dan hasilnya akurat menggambarkan kecenderungan perilaku Anda.
                </p>
            </div>

            <div class="editorial-card p-4 p-md-5 mb-4">
                <h2 class="h5 fw-bold text-dark mb-3">Aturan Pengisian Forced Choice</h2>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-light h-100">
                            <div class="fw-bold text-dark mb-1">
                                <span class="badge text-bg-dark me-1">P</span> MOST — Paling Menggambarkan
                            </div>
                            <p class="small text-secondary mb-0">
                                Dari 4 pernyataan pada setiap kelompok, pilih <strong>tepat satu</strong> pernyataan yang <strong>PALING menggambarkan</strong> perilaku Anda sehari-hari.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-light h-100">
                            <div class="fw-bold text-dark mb-1">
                                <span class="badge text-bg-secondary me-1">K</span> LEAST — Paling Tidak Menggambarkan
                            </div>
                            <p class="small text-secondary mb-0">
                                Dari 3 pernyataan tersisa, pilih <strong>tepat satu</strong> pernyataan yang <strong>PALING TIDAK menggambarkan</strong> diri Anda. Pilihan P dan K <strong>tidak boleh sama</strong>.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="alert alert-light border d-flex gap-3 align-items-start mb-4">
                    <i class="fa-regular fa-lightbulb text-dark mt-1"></i>
                    <div class="small text-secondary">
                        <strong class="text-dark d-block mb-1">Jawablah Berdasarkan Perilaku Alami Sehari-hari</strong>
                        Tidak ada jawaban benar atau salah. Jangan memilih berdasarkan perilaku yang dianggap paling ideal, paling sopan, atau diharapkan orang lain—pilihlah apa yang paling natural bagi diri Anda dalam situasi kerja dan keseharian.
                    </div>
                </div>

                <h3 class="h6 fw-bold text-dark mb-3">Ilustrasi Contoh Pengisian</h3>
                <div class="border rounded-3 p-3 p-md-4 bg-light bg-opacity-50">
                    <div class="small text-secondary fw-medium mb-3">Contoh Kelompok Pertanyaan:</div>

                    <div class="vstack gap-2">
                        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 p-3 bg-white border rounded-3 border-dark">
                            <span class="small fw-medium text-dark">1. Mudah memulai percakapan dan membangun antusiasme di dalam tim.</span>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <span class="badge bg-dark text-white px-2 py-2"><i class="fa-solid fa-check me-1"></i> P (MOST)</span>
                                <span class="badge bg-light text-muted border px-2 py-2">K</span>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 p-3 bg-white border rounded-3">
                            <span class="small text-secondary">2. Berani mengambil keputusan cepat saat menghadapi tenggat waktu ketat.</span>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <span class="badge bg-light text-muted border px-2 py-2">P</span>
                                <span class="badge bg-light text-muted border px-2 py-2">K</span>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 p-3 bg-white border rounded-3">
                            <span class="small text-secondary">3. Konsisten menjaga ritme kerja yang tenang dan suportif bagi rekan.</span>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <span class="badge bg-light text-muted border px-2 py-2">P</span>
                                <span class="badge bg-light text-muted border px-2 py-2">K</span>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 p-3 bg-white border rounded-3 border-secondary">
                            <span class="small fw-medium text-dark">4. Memeriksa detail aturan dan data secara sistematis sebelum bertindak.</span>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <span class="badge bg-light text-muted border px-2 py-2">P</span>
                                <span class="badge bg-secondary text-white px-2 py-2"><i class="fa-solid fa-xmark me-1"></i> K (LEAST)</span>
                            </div>
                        </div>
                    </div>

                    <p class="small text-secondary mt-3 mb-0">
                        Pada contoh di atas, peserta memilih pernyataan <strong>#1 sebagai P (MOST)</strong> dan pernyataan <strong>#4 sebagai K (LEAST)</strong>, sedangkan dua pernyataan lainnya dibiarkan kosong.
                    </p>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                <a href="{{ route('home') }}" class="btn btn-outline-ink">
                    <i class="fa-solid fa-arrow-left me-2"></i> Kembali
                </a>

                @if($test)
                    <a href="{{ route('test.identity', ['test' => $test->slug]) }}" class="btn btn-ink btn-lg px-4">
                        Saya Mengerti, Mulai Tes <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                @else
                    <div class="alert alert-warning mb-0 small">
                        Belum ada instrumen tes aktif yang dipublikasikan. Silakan hubungi administrator.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
