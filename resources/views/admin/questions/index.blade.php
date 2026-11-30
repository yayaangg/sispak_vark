@extends('layouts.admin')

@section('title', 'Manajemen Pertanyaan - Admin')
@section('page-title', 'Manajemen Pertanyaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted small mb-0">Pertanyaan aktif wajib memiliki tepat 4 pilihan jawaban aktif.</p>
    <a href="{{ route('admin.questions.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pertanyaan
    </a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Urutan</th>
                    <th>Kode</th>
                    <th>Pertanyaan</th>
                    <th>Pilihan Aktif</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($questions as $question)
                    <tr>
                        <td>{{ $question->urutan }}</td>
                        <td><span class="badge text-bg-dark">{{ $question->kode_pertanyaan }}</span></td>
                        <td>{{ $question->pertanyaan }}</td>
                        <td>
                            <span class="badge text-bg-{{ $question->active_options_count === 4 ? 'info' : 'warning' }}">
                                {{ $question->active_options_count }} / {{ $question->pilihan_jawaban_count }}
                            </span>
                        </td>
                        <td>
                            <span class="badge text-bg-{{ $question->is_active ? 'success' : 'secondary' }}">
                                {{ $question->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <form action="{{ route('admin.questions.toggle', $question) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-{{ $question->is_active ? 'warning' : 'success' }}">
                                    {{ $question->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <a href="{{ route('admin.questions.edit', $question) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.questions.destroy', $question) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pertanyaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $questions->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
