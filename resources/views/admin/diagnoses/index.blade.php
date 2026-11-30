@extends('layouts.admin')

@section('title', 'Riwayat Diagnosis Siswa - Admin')
@section('page-title', 'Riwayat Diagnosis Seluruh Siswa')

@section('content')
<div class="card p-3 mb-4">
    <form action="{{ route('admin.diagnoses.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="search" class="form-label small fw-semibold">Cari Nama / Email Siswa</label>
            <input type="text" name="search" id="search" value="{{ $search }}" class="form-control" placeholder="Nama siswa...">
        </div>
        <div class="col-md-3">
            <label for="date_from" class="form-label small fw-semibold">Dari Tanggal</label>
            <input type="date" name="date_from" id="date_from" value="{{ $dateFrom }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="date_to" class="form-label small fw-semibold">Sampai Tanggal</label>
            <input type="date" name="date_to" id="date_to" value="{{ $dateTo }}" class="form-control">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
            <a href="{{ route('admin.diagnoses.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama Siswa</th>
                    <th>Tanggal Diagnosis</th>
                    <th>Gaya Belajar Dominan</th>
                    <th>Nilai CF Tertinggi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($diagnoses as $diag)
                    @php
                        $highest = $diag->highestResults();
                        $firstHighest = $highest->first();
                    @endphp
                    <tr>
                        <td>#{{ $diag->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $diag->user->name }}</div>
                            <div class="small text-muted">{{ $diag->user->email }}</div>
                        </td>
                        <td>{{ $diag->tanggal_diagnosa->format('d M Y, H:i') }}</td>
                        <td>
                            @if($diag->hasAllNonPositiveResults())
                                <span class="badge text-bg-secondary me-1">Non-positif</span>
                            @endif
                            @foreach($highest as $res)
                                <x-vark-badge :kode="$res->category->kode" :nama="$res->category->nama_kategori" />
                            @endforeach
                        </td>
                        <td class="fw-semibold">
                            {{ number_format((float) ($firstHighest?->nilai_cf ?? 0), 4) }}
                            @if(($firstHighest?->persentase ?? null) !== null)
                                <small class="text-muted">({{ number_format((float) $firstHighest->persentase, 2) }}%)</small>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.diagnoses.show', $diag) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-calculator me-1"></i> Detail Proses CF
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data diagnosis.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $diagnoses->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
