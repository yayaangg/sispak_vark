@extends('layouts.admin')

@section('title', 'Dashboard Admin - Sistem Pakar VARK')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl">
        <div class="card p-3 h-100">
            <div class="small text-muted">Total Pengguna</div>
            <div class="fs-3 fw-bold">{{ $stats['total_users'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card p-3 h-100">
            <div class="small text-muted">Total Siswa</div>
            <div class="fs-3 fw-bold text-primary">{{ $stats['total_students'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card p-3 h-100">
            <div class="small text-muted">Total Pertanyaan</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['total_questions'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-6 col-xl">
        <div class="card p-3 h-100">
            <div class="small text-muted">Total Pilihan Jawaban</div>
            <div class="fs-3 fw-bold text-warning">{{ $stats['total_options'] }}</div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl">
        <div class="card p-3 h-100">
            <div class="small text-muted">Total Diagnosis</div>
            <div class="fs-3 fw-bold text-danger">{{ $stats['total_diagnoses'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4 h-100">
            <h2 class="h5 fw-bold mb-3">Distribusi Gaya Belajar Dominan</h2>
            @php
                $totalDistribution = max(1, $distribution->sum('total'));
            @endphp
            <div class="d-grid gap-3">
                @foreach($distribution as $item)
                    @php
                        $cat = $item['category'];
                        $count = $item['total'];
                        $meta = config("vark.category_meta.{$cat->kode}", ['color' => 'secondary']);
                        $pct = $stats['total_diagnoses'] > 0 ? round(($count / $totalDistribution) * 100, 1) : 0;
                    @endphp
                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ $cat->kode }} - {{ $cat->nama_kategori }}</span>
                            <span>{{ $count }} ({{ $pct }}%)</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-{{ $meta['color'] }}" style="width: {{ $pct }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Diagnosis Terbaru</h2>
                <a href="{{ route('admin.diagnoses.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            @if($recentDiagnoses->isEmpty())
                <p class="text-muted mb-0">Belum ada data diagnosis.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Siswa</th>
                                <th>Tanggal</th>
                                <th>Dominan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentDiagnoses as $diag)
                                <tr>
                                    <td>{{ $diag->user->name }}</td>
                                    <td class="small text-muted">{{ $diag->tanggal_diagnosa->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @foreach($diag->highestResults() as $res)
                                            <x-vark-badge :kode="$res->category->kode" />
                                        @endforeach
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.diagnoses.show', $diag) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
