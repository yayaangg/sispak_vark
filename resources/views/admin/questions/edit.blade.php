@extends('layouts.admin')

@section('title', 'Edit Pertanyaan - Admin')
@section('page-title', 'Edit Pertanyaan ' . $question->kode_pertanyaan)

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card p-4">
            <form action="{{ route('admin.questions.update', $question) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="kode_pertanyaan" class="form-label">Kode Pertanyaan</label>
                        <input type="text" name="kode_pertanyaan" id="kode_pertanyaan" value="{{ old('kode_pertanyaan', $question->kode_pertanyaan) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="urutan" class="form-label">Urutan</label>
                        <input type="number" name="urutan" id="urutan" value="{{ old('urutan', $question->urutan) }}" class="form-control" min="1" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="pertanyaan" class="form-label">Teks Pertanyaan</label>
                    <textarea name="pertanyaan" id="pertanyaan" rows="3" class="form-control" required>{{ old('pertanyaan', $question->pertanyaan) }}</textarea>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $question->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Aktif (membutuhkan tepat 4 pilihan jawaban aktif)</label>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Pilihan Jawaban Terkait</h2>
                <a href="{{ route('admin.pilihan-jawaban.index', ['question_id' => $question->id]) }}" class="btn btn-sm btn-outline-primary">Kelola Pilihan</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($question->pilihanJawaban as $opt)
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div>
                                <span class="badge text-bg-dark">{{ $opt->kode_ciri }}</span>
                                <x-vark-badge :kode="$opt->category->kode" />
                            </div>
                            <span class="fw-semibold small">CF Rule: {{ number_format($opt->cf_rule, 2) }}</span>
                        </div>
                        <div class="small text-muted">{{ $opt->teks_jawaban }}</div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada pilihan jawaban.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
