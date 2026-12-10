@extends('layouts.public')

@section('title', 'Kebijakan Privasi')

@section('content')
    <div class="container py-5">
        <div class="mx-auto" style="max-width: 780px;">
            <span class="section-eyebrow">Informasi Legal &amp; Data</span>
            <h1 class="h2 fw-bold text-dark mt-2 mb-4">Kebijakan Privasi</h1>

            <div class="editorial-card p-4 p-md-5">
                <div class="text-secondary" style="white-space: pre-line;">{{ $appSettings['privacy_policy_content'] ?? 'Kami menjaga kerahasiaan data peserta tes DISC. Nama, email opsional, dan jawaban tes hanya digunakan untuk memproses sesi asesmen serta menampilkan hasil kepada peserta yang bersangkutan dan administrator yang berwenang.' }}</div>

                <hr class="my-4">
                <div class="small text-secondary">
                    <strong class="text-dark">Perlindungan Sesi:</strong> Setiap sesi pengerjaan diikat ke token acak dan sesi browser peserta sehingga peserta lain tidak dapat mengakses hasil maupun jawaban Anda.
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('home') }}" class="btn btn-outline-ink btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
@endsection
