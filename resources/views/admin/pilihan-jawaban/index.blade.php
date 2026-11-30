@extends('layouts.admin')

@section('title', 'Manajemen Pilihan Jawaban & CF Rule - Admin')
@section('page-title', 'Pilihan Jawaban & Nilai CF Rule')

@section('content')
<div class="card p-3 mb-4">
    <form action="{{ route('admin.pilihan-jawaban.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="question_id" class="form-label small fw-semibold">Filter Pertanyaan</label>
            <select name="question_id" id="question_id" class="form-select">
                <option value="">Semua Pertanyaan</option>
                @foreach($questions as $q)
                    <option value="{{ $q->id }}" {{ (string) $selectedQuestionId === (string) $q->id ? 'selected' : '' }}>
                        {{ $q->kode_pertanyaan }} - {{ \Illuminate\Support\Str::limit($q->pertanyaan, 45) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label for="category_id" class="form-label small fw-semibold">Filter Kategori</label>
            <select name="category_id" id="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) $selectedCategoryId === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->kode }} - {{ $cat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i> Filter</button>
            <a href="{{ route('admin.pilihan-jawaban.index') }}" class="btn btn-outline-secondary">Reset</a>
            <a href="{{ route('admin.pilihan-jawaban.create') }}" class="btn btn-success ms-auto"><i class="bi bi-plus-lg me-1"></i> Tambah</a>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Pertanyaan</th>
                    <th>Kode Ciri</th>
                    <th>Kategori</th>
                    <th>Teks Pilihan Jawaban</th>
                    <th>CF Rule</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($options as $option)
                    <tr>
                        <td><span class="badge text-bg-secondary">{{ $option->question->kode_pertanyaan }}</span></td>
                        <td><span class="fw-bold">{{ $option->kode_ciri }}</span></td>
                        <td><x-vark-badge :kode="$option->category->kode" :nama="$option->category->nama_kategori" /></td>
                        <td class="small">{{ $option->teks_jawaban }}</td>
                        <td class="fw-semibold {{ $option->cf_rule < 0 ? 'text-danger' : ($option->cf_rule > 0 ? 'text-success' : 'text-muted') }}">
                            {{ number_format($option->cf_rule, 1) }}
                        </td>
                        <td>
                            <span class="badge text-bg-{{ $option->is_active ? 'success' : 'secondary' }}">
                                {{ $option->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <form action="{{ route('admin.pilihan-jawaban.toggle', $option) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-{{ $option->is_active ? 'warning' : 'success' }}">
                                    {{ $option->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <a href="{{ route('admin.pilihan-jawaban.edit', $option) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.pilihan-jawaban.destroy', $option) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pilihan jawaban ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada pilihan jawaban.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $options->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
