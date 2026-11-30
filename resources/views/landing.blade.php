@extends('layouts.app')

@section('title', 'Sistem Pakar Diagnosis Gaya Belajar Siswa (VARK)')

@section('content')
<div class="row align-items-center g-4 py-4">
    <div class="col-lg-7">
        <span class="badge text-bg-primary mb-2 px-3 py-2">Model VARK &bull; Metode Certainty Factor</span>
        <h1 class="display-6 fw-bold mb-3">Sistem Pakar Diagnosis Gaya Belajar Siswa</h1>
        <p class="lead text-muted mb-4">
            Ketahui kecenderungan gaya belajar Anda melalui 16 pertanyaan terstruktur menggunakan metode Certainty Factor untuk mengidentifikasi dominasi Visual, Auditory, Read/Write, dan Kinesthetic.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">
                <i class="bi bi-person-plus me-2"></i> Daftar Sebagai Siswa
            </a>
            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4">
                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
            </a>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-4 bg-white">
            <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-primary me-2"></i>Tentang Diagnosis</h5>
            <ul class="list-unstyled mb-0 d-grid gap-3">
                <li class="d-flex gap-3">
                    <i class="bi bi-1-circle-fill text-primary fs-5"></i>
                    <div><strong>4 Kategori Gaya Belajar</strong><br><span class="text-muted small">Visual (V), Auditory (A), Read/Write (R), dan Kinesthetic (K).</span></div>
                </li>
                <li class="d-flex gap-3">
                    <i class="bi bi-2-circle-fill text-primary fs-5"></i>
                    <div><strong>16 Pertanyaan</strong><br><span class="text-muted small">Setiap pertanyaan memiliki 4 pilihan jawaban sesuai kecenderungan belajar.</span></div>
                </li>
                <li class="d-flex gap-3">
                    <i class="bi bi-3-circle-fill text-primary fs-5"></i>
                    <div><strong>Perhitungan Certainty Factor</strong><br><span class="text-muted small">Menghitung nilai CF tiap kategori dan menampilkan gaya belajar dominan beserta riwayatnya.</span></div>
                </li>
            </ul>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    @foreach($categories as $category)
        @php
            $meta = config("vark.category_meta.{$category->kode}", ['icon' => 'bi-tag', 'color' => 'secondary']);
        @endphp
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 p-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge text-bg-{{ $meta['color'] }} fs-6">{{ $category->kode }}</span>
                    <h2 class="h6 fw-bold mb-0">{{ $category->nama_kategori }}</h2>
                </div>
                <p class="small text-muted mb-0">{{ $category->deskripsi }}</p>
            </div>
        </div>
    @endforeach
</div>
@endsection
