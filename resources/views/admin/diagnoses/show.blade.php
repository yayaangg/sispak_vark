@extends('layouts.admin')

@section('title', 'Detail Proses Diagnosis #' . $diagnosis->id)
@section('page-title', 'Detail Proses Diagnosis #' . $diagnosis->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <div>
        <div class="small text-muted">Siswa: <strong>{{ $diagnosis->user->name }}</strong> ({{ $diagnosis->user->email }})</div>
        <div class="small text-muted">Tanggal: <strong>{{ $diagnosis->tanggal_diagnosa->format('d F Y, H:i') }}</strong></div>
    </div>
    <div class="d-flex gap-2">
        <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-printer me-1"></i> Cetak
        </button>
        <a href="{{ route('admin.diagnoses.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

<!-- Ringkasan Hasil 4 Kategori -->
<div class="card p-4 mb-4">
    <h2 class="h5 fw-bold mb-3">Hasil Akhir Empat Kategori VARK</h2>
    @if($diagnosis->hasAllNonPositiveResults())
        <div class="alert alert-warning">
            Tidak terdapat nilai CF positif pada diagnosis ini. Kategori dominan ditentukan berdasarkan nilai CF tertinggi secara langsung.
        </div>
    @endif
    <div class="row g-3">
        @foreach($orderedResults as $res)
            <div class="col-md-6 col-xl-3">
                <div class="border rounded-3 p-3 h-100 {{ $res->is_highest ? 'border-primary bg-primary bg-opacity-10' : '' }}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <x-vark-badge :kode="$res->category->kode" :nama="$res->category->nama_kategori" />
                        @if($res->is_highest)
                            <span class="badge text-bg-primary">Dominan</span>
                        @endif
                    </div>
                    <div class="fs-4 fw-bold">{{ number_format($res->nilai_cf, 6) }}</div>
                    @if($res->persentase !== null)
                        <div class="small text-muted">Skala CF: {{ number_format($res->persentase, 2) }}%</div>
                    @elseif($res->nilai_cf < 0)
                        <div class="small text-danger">Nilai CF negatif</div>
                    @else
                        <div class="small text-muted">Nilai CF netral (0)</div>
                    @endif
                    @if($res->tingkat_keyakinan)
                        <div class="small text-info mt-1">{{ $res->tingkat_keyakinan }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Detail Jawaban & CF Evidence -->
<div class="card p-4 mb-4">
    <h2 class="h5 fw-bold mb-3">Detail Jawaban Siswa &amp; CF Evidence</h2>
    <div class="table-responsive">
        <table class="table table-sm table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Pertanyaan</th>
                    <th>Kode Ciri</th>
                    <th>Kategori</th>
                    <th>Jawaban Dipilih</th>
                    <th class="text-end">CF Rule</th>
                    <th class="text-end">CF User</th>
                    <th class="text-end">CF Evidence</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orderedAnswers as $answer)
                    <tr>
                        <td class="fw-semibold">{{ $answer->question->kode_pertanyaan }}</td>
                        <td><span class="badge text-bg-dark">{{ $answer->pilihanJawaban->kode_ciri }}</span></td>
                        <td><x-vark-badge :kode="$answer->pilihanJawaban->category->kode" /></td>
                        <td class="small">{{ $answer->pilihanJawaban->teks_jawaban }}</td>
                        <td class="text-end">{{ number_format($answer->pilihanJawaban->cf_rule, 2) }}</td>
                        <td class="text-end">{{ number_format($answer->cf_user, 2) }}</td>
                        <td class="text-end fw-semibold">{{ number_format($answer->cf_hasil, 4) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Proses Kombinasi CF Per Kategori -->
<div class="card p-4">
    <h2 class="h5 fw-bold mb-3">Transparansi Proses Kombinasi CF Per Kategori</h2>
    <div class="row g-4">
        @foreach($calculationTrace as $item)
            @php
                $cat = $item['category'];
            @endphp
            <div class="col-lg-6">
                <div class="border rounded-3 p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <x-vark-badge :kode="$cat->kode" :nama="$cat->nama_kategori" />
                        <span class="fw-bold">CF Akhir: {{ number_format($item['final_cf'], 6) }}</span>
                    </div>

                    <div class="small fw-semibold mb-1">Evidence Terpilih ({{ count($item['evidences']) }}):</div>
                    @if(empty($item['evidences']))
                        <p class="small text-muted">Tidak ada jawaban pada kategori ini (CF = 0.000000).</p>
                    @else
                        <ul class="list-inline small mb-3">
                            @foreach($item['evidences'] as $ev)
                                <li class="list-inline-item badge text-bg-light border text-dark">
                                    {{ $ev['kode_pertanyaan'] }} / {{ $ev['kode_ciri'] }}: {{ number_format($ev['cf_hasil'], 2) }}
                                </li>
                            @endforeach
                        </ul>

                        @if(empty($item['steps']))
                            <p class="small text-muted mb-0">Hanya 1 evidence, sehingga CF Akhir = {{ number_format($item['final_cf'], 6) }}.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered small mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tahap</th>
                                            <th>CF Lama</th>
                                            <th>CF Baru</th>
                                            <th>Kasus</th>
                                            <th>CF Combine</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($item['steps'] as $step)
                                            <tr>
                                                <td>#{{ $step['step'] }}</td>
                                                <td>{{ number_format($step['cf_lama'], 6) }}</td>
                                                <td>{{ number_format($step['cf_baru'], 6) }}</td>
                                                <td><span class="badge text-bg-secondary">{{ $step['formula'] }}</span></td>
                                                <td class="fw-semibold">{{ number_format($step['cf_combine'], 6) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
