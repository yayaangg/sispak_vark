@extends('layouts.app')

@section('title', 'Hasil Diagnosis Gaya Belajar VARK')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Hasil Diagnosis Gaya Belajar VARK</h1>
        <p class="text-muted mb-0">
            Tanggal Diagnosis: <strong>{{ $diagnosis->tanggal_diagnosa->format('d F Y, H:i') }}</strong>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2 no-print">
        <button type="button" onclick="window.print()" class="btn btn-outline-primary">
            <i class="bi bi-printer me-1"></i> Cetak Hasil
        </button>
        <a href="{{ route('student.history.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-clock-history me-1"></i> Lihat Riwayat
        </a>
        <a href="{{ route('student.dashboard') }}" class="btn btn-primary">
            <i class="bi bi-house-door me-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<!-- Ringkasan Gaya Belajar Dominan -->
<div class="card p-4 mb-4 border-start border-4 border-primary">
    @if($allNonPositive)
        <div class="alert alert-warning mb-3">
            <i class="bi bi-info-circle-fill me-2"></i>
            <strong>Keterangan:</strong> Tidak terdapat nilai CF positif pada hasil diagnosis ini. Nilai tertinggi ditampilkan berdasarkan perbandingan langsung nilai CF.
        </div>
    @endif

    <div class="row align-items-center g-3">
        <div class="col-md-8">
            <div class="text-muted small text-uppercase fw-semibold mb-1">
                Gaya Belajar Dominan {{ $highestResults->count() > 1 ? '(Hasil Seri)' : '' }}
            </div>
            <h2 class="h3 fw-bold mb-2">
                @foreach($highestResults as $res)
                    <span class="me-2">{{ $res->category->nama_kategori }} ({{ $res->category->kode }})</span>@if(!$loop->last)<span class="text-muted">&amp;</span>@endif
                @endforeach
            </h2>
            @if($highestResults->first()?->tingkat_keyakinan)
                <div class="mb-2">
                    <span class="badge text-bg-info">Tingkat Keyakinan: {{ $highestResults->first()->tingkat_keyakinan }}</span>
                </div>
            @endif
        </div>
        <div class="col-md-4 text-md-end">
            <div class="small text-muted">Nilai CF Tertinggi</div>
            <div class="display-6 fw-bold text-primary">
                {{ number_format((float) ($highestResults->first()?->nilai_cf ?? 0), 4) }}
            </div>
            @if(($highestResults->first()?->persentase ?? null) !== null)
                <div class="text-muted small">
                    Representasi Skala CF: <strong>{{ number_format((float) $highestResults->first()->persentase, 2) }}%</strong>
                </div>
            @endif
        </div>
    </div>

    <hr class="my-3">

    <div class="d-grid gap-3">
        @foreach($highestResults as $res)
            <div>
                <div class="fw-semibold mb-1">
                    <x-vark-badge :kode="$res->category->kode" :nama="$res->category->nama_kategori" />
                </div>
                <p class="mb-0 text-secondary">{{ $res->category->deskripsi }}</p>
            </div>
        @endforeach
    </div>
</div>

<!-- Nilai CF Keempat Kategori -->
<div class="card p-4 mb-4">
    <h3 class="h5 fw-bold mb-3">Perbandingan Nilai CF Keempat Kategori VARK</h3>
    <div class="row g-3">
        @foreach($orderedResults as $res)
            @php
                $meta = config("vark.category_meta.{$res->category->kode}", ['icon' => 'bi-tag', 'color' => 'secondary']);
                $isPositive = $res->nilai_cf > 0;
                $barWidth = $isPositive ? min(100, max(0, round($res->nilai_cf * 100, 2))) : 0;
            @endphp
            <div class="col-md-6">
                <div class="border rounded-3 p-3 h-100 {{ $res->is_highest ? 'border-primary bg-primary bg-opacity-10' : '' }}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge text-bg-{{ $meta['color'] }}">{{ $res->category->kode }}</span>
                            <span class="fw-bold">{{ $res->category->nama_kategori }}</span>
                            @if($res->is_highest)
                                <span class="badge text-bg-primary">Dominan</span>
                            @endif
                        </div>
                        <div class="text-end">
                            <span class="fw-bold {{ $res->nilai_cf < 0 ? 'text-danger' : 'text-dark' }}">
                                CF: {{ number_format($res->nilai_cf, 4) }}
                            </span>
                            @if($res->persentase !== null)
                                <small class="text-muted d-block">Skala: {{ number_format($res->persentase, 2) }}%</small>
                            @elseif($res->nilai_cf < 0)
                                <small class="text-danger d-block">Nilai CF negatif</small>
                            @else
                                <small class="text-muted d-block">Nilai CF netral (0)</small>
                            @endif
                        </div>
                    </div>

                    @if($isPositive)
                        <div class="progress" style="height: 12px;">
                            <div class="progress-bar bg-{{ $meta['color'] }}" role="progressbar" style="width: {{ $barWidth }}%;" aria-valuenow="{{ $barWidth }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    @else
                        <div class="progress bg-light border" style="height: 12px;">
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    @endif

                    @if($res->tingkat_keyakinan)
                        <div class="small text-muted mt-2">Tingkat Keyakinan: {{ $res->tingkat_keyakinan }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
    <p class="small text-muted mt-3 mb-0">
        <i class="bi bi-info-circle me-1"></i>
        Persentase merupakan representasi skala nilai CF positif (Nilai CF &times; 100), bukan probabilitas statistik. Nilai CF negatif ditampilkan secara langsung tanpa diubah menjadi persentase keyakinan positif.
    </p>
</div>
@endsection
