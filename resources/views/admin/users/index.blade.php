@extends('layouts.admin')

@section('title', 'Manajemen Pengguna - Admin')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="card p-3 mb-4">
    <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="search" class="form-label small fw-semibold">Cari Nama / Email</label>
            <input type="text" name="search" id="search" value="{{ $search }}" class="form-control" placeholder="Cari nama atau email...">
        </div>
        <div class="col-md-3">
            <label for="role" class="form-label small fw-semibold">Filter Peran</label>
            <select name="role" id="role" class="form-select">
                <option value="">Semua Peran</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="siswa" {{ $role === 'siswa' ? 'selected' : '' }}>Siswa</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i> Filter</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Reset</a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-success ms-auto"><i class="bi bi-plus-lg me-1"></i> Tambah</a>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Jumlah Diagnosis</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="fw-semibold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge text-bg-{{ $user->isAdmin() ? 'dark' : 'primary' }}">
                                {{ strtoupper($user->role) }}
                            </span>
                        </td>
                        <td>{{ $user->diagnoses_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Tidak ada pengguna ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
