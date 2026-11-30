@extends('layouts.admin')

@section('title', 'Tambah Pertanyaan - Admin')
@section('page-title', 'Tambah Pertanyaan')

@section('content')
<div class="card p-4" style="max-width: 720px;">
    <form action="{{ route('admin.questions.store') }}" method="POST">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="kode_pertanyaan" class="form-label">Kode Pertanyaan</label>
                <input type="text" name="kode_pertanyaan" id="kode_pertanyaan" value="{{ old('kode_pertanyaan') }}" class="form-control" placeholder="Contoh: Q17" required>
            </div>
            <div class="col-md-6">
                <label for="urutan" class="form-label">Urutan</label>
                <input type="number" name="urutan" id="urutan" value="{{ old('urutan', $nextOrder) }}" class="form-control" min="1" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="pertanyaan" class="form-label">Teks Pertanyaan</label>
            <textarea name="pertanyaan" id="pertanyaan" rows="3" class="form-control" required>{{ old('pertanyaan') }}</textarea>
        </div>
        <div class="alert alert-info small">
            Pertanyaan baru dibuat dalam status <strong>Nonaktif</strong>. Tambahkan tepat 4 pilihan jawaban aktif terlebih dahulu sebelum mengaktifkannya.
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
