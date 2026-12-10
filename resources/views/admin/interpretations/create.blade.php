@extends('layouts.admin')

@section('title', 'Tambah Interpretasi')
@section('page_title', 'Tambah Interpretasi Hasil')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.interpretations.index') }}" class="btn btn-outline-dark btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    @include('admin.interpretations._form')
@endsection
