@extends('layouts.app')

@section('title', 'Riwayat Diagnosis Saya - Sistem Pakar VARK')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Riwayat Diagnosis Saya</h1>
        <p class="text-muted mb-0">Daftar hasil diagnosis gaya belajar VARK yang pernah Anda lakukan.</p>
    </div>
    <a href="{{ route('student.diagnosis.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Diagnosis Baru
    </a>
</div>

<div class="card p-3">
    @if($diagnoses->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            <p class="mb-3">Belum ada riwayat diagnosis.</p>
            <a href="{{ route('student.diagnosis.create') }}" class="btn btn-primary">Mulai Diagnosis Sekarang</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal Diagnosis</th>
                        <th>Gaya Belajar Dominan</th>
                        <th>Nilai CF Tertinggi</th>
                        <th>Tingkat Keyakinan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($diagnoses as $diagnosis)
                        @php
                            $highest = $diagnosis->highestResults();
                            $firstHighest = $highest->first();
                        @endphp
                        <tr>
                            <td>{{ $diagnoses->firstItem() + $loop->index }}</td>
                            <td>{{ $diagnosis->tanggal_diagnosa->format('d M Y, H:i') }}</td>
                            <td>
                                @if($diagnosis->hasAllNonPositiveResults())
                                    <span class="badge text-bg-secondary me-1">Non-positif</span>
                                @endif
                                @foreach($highest as $res)
                                    <x-vark-badge :kode="$res->category->kode" :nama="$res->category->nama_kategori" />
                                @endforeach
                            </td>
                            <td>
                                <span class="fw-semibold">{{ number_format((float) ($firstHighest?->nilai_cf ?? 0), 4) }}</span>
                                @if(($firstHighest?->persentase ?? null) !== null)
                                    <small class="text-muted">({{ number_format((float) $firstHighest->persentase, 2) }}%)</small>
                                @endif
                            </td>
                            <td>
                                {{ $firstHighest?->tingkat_keyakinan ?? '-' }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('student.diagnosis.show', $diagnosis) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i> Detail Hasil
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $diagnoses->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
