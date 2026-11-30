@extends('layouts.admin')

@section('title', 'Edit Pilihan Jawaban - Admin')
@section('page-title', 'Edit Pilihan Jawaban ' . $option->kode_ciri)

@section('content')
<div class="card p-4" style="max-width: 720px;">
    <form action="{{ route('admin.pilihan-jawaban.update', $option) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="question_id" class="form-label">Pertanyaan</label>
                <select name="question_id" id="question_id" class="form-select" required>
                    @foreach($questions as $q)
                        <option value="{{ $q->id }}" {{ (string) old('question_id', $option->question_id) === (string) $q->id ? 'selected' : '' }}>
                            {{ $q->kode_pertanyaan }} - {{ \Illuminate\Support\Str::limit($q->pertanyaan, 50) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="category_id" class="form-label">Kategori VARK</label>
                <select name="category_id" id="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) old('category_id', $option->category_id) === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->kode }} - {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="kode_ciri" class="form-label">Kode Ciri</label>
                <input type="text" name="kode_ciri" id="kode_ciri" value="{{ old('kode_ciri', $option->kode_ciri) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="cf_rule" class="form-label">Nilai CF Rule (-1 sampai 1)</label>
                <input type="number" step="0.01" min="-1" max="1" name="cf_rule" id="cf_rule" value="{{ old('cf_rule', $option->cf_rule) }}" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="teks_jawaban" class="form-label">Teks Pilihan Jawaban</label>
            <textarea name="teks_jawaban" id="teks_jawaban" rows="3" class="form-control" required>{{ old('teks_jawaban', $option->teks_jawaban) }}</textarea>
        </div>

        <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $option->is_active) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Aktif</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.pilihan-jawaban.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
