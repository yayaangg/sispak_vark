@extends('layouts.admin')

@section('title', 'Tambah Kategori - Admin')
@section('page-title', 'Tambah Kategori VARK')

@section('content')
<div class="card p-4" style="max-width: 640px;">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="kode" class="form-label">Kode Kategori</label>
            <input type="text" name="kode" id="kode" value="{{ old('kode') }}" class="form-control" maxlength="10" required>
        </div>
        <div class="mb-3">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori" id="nama_kategori" value="{{ old('nama_kategori') }}" class="form-control" required>
        </div>
        <div class="mb-4">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi') }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
