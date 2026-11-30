@extends('layouts.app')

@section('title', 'Dashboard Siswa - Sistem Pakar VARK')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card p-4 mb-4 bg-white">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h1 class="h4 fw-bold mb-1">Selamat Datang, {{ $user->name }}!</h1>
                    <p class="text-muted mb-0">
                        Aplikasi ini membantu mengidentifikasi kecenderungan gaya belajar Anda berdasarkan model <strong>VARK</strong> menggunakan metode <strong>Certainty Factor</strong> melalui {{ $activeQuestionCount }} pertanyaan.
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <a href="{{ route('student.diagnosis.create') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-play-circle-fill me-1"></i> Mulai Diagnosis
                    </a>
                </div>
            </div>
        </div>

        <h2 class="h5 fw-bold mb-3">Mengenal 4 Kategori Gaya Belajar VARK</h2>
        <div class="row g-3">
            @foreach($categories as $category)
                @php
                    $meta = config("vark.category_meta.{$category->kode}", ['icon' => 'bi-tag', 'color' => 'secondary']);
                @endphp
                <div class="col-md-6">
                    <div class="card h-100 p-3">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="rounded-3 bg-{{ $meta['color'] }} bg-opacity-10 text-{{ $meta['color'] }} p-2 fs-4">
                                <i class="bi {{ $meta['icon'] }}"></i>
                            </div>
                            <div>
                                <span class="badge text-bg-{{ $meta['color'] }}">{{ $category->kode }}</span>
                                <h3 class="h6 fw-bold mb-0 mt-1">{{ $category->nama_kategori }}</h3>
                            </div>
                        </div>
                        <p class="small text-muted mb-0">{{ $category->deskripsi }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4 h-100">
            <h2 class="h5 fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Diagnosis Terakhir</h2>
            @if($latestDiagnosis)
                @php
                    $highest = $latestDiagnosis->highestResults();
                    $allNonPositive = $latestDiagnosis->hasAllNonPositiveResults();
                @endphp
                <div class="mb-3">
                    <div class="small text-muted">Tanggal Diagnosis</div>
                    <div class="fw-semibold">{{ $latestDiagnosis->tanggal_diagnosa->format('d M Y, H:i') }}</div>
                </div>

                <div class="mb-3">
                    <div class="small text-muted mb-1">Gaya Belajar Dominan</div>
                    @if($allNonPositive)
                        <span class="badge text-bg-secondary">Tidak ada nilai CF positif</span>
                    @endif
                    <div class="d-flex flex-wrap gap-1 mt-1">
                        @foreach($highest as $res)
                            <x-vark-badge :kode="$res->category->kode" :nama="$res->category->nama_kategori" />
                        @endforeach
                    </div>
                </div>

                <div class="mb-4">
                    <div class="small text-muted">Nilai CF Tertinggi</div>
                    <div class="fs-4 fw-bold text-primary">
                        {{ number_format((float) ($highest->first()?->nilai_cf ?? 0), 4) }}
                        @if(($highest->first()?->persentase ?? null) !== null)
                            <span class="fs-6 text-muted fw-normal">({{ number_format((float) $highest->first()->persentase, 2) }}%)</span>
                        @endif
                    </div>
                </div>

                <div class="d-grid gap-2 mt-auto">
                    <a href="{{ route('student.diagnosis.show', $latestDiagnosis) }}" class="btn btn-outline-primary">
                        <i class="bi bi-file-earmark-text me-1"></i> Detail Hasil Terakhir
                    </a>
                    <a href="{{ route('student.history.index') }}" class="btn btn-light">
                        <i class="bi bi-list-ul me-1"></i> Lihat Semua Riwayat
                    </a>
                </div>
            @else
                <div class="text-center text-muted py-4 my-auto">
                    <i class="bi bi-clipboard2-x fs-1 d-block mb-2"></i>
                    <p class="small mb-3">Anda belum pernah melakukan diagnosis gaya belajar.</p>
                    <a href="{{ route('student.diagnosis.create') }}" class="btn btn-primary btn-sm">Mulai Sekarang</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
