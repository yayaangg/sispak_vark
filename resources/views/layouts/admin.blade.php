<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - Sistem Pakar VARK')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .admin-sidebar {
            width: 260px;
            min-height: 100vh;
            background: #1e293b;
            color: #e2e8f0;
        }
        .admin-sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 0.5rem;
            padding: 0.65rem 0.9rem;
            margin-bottom: 0.25rem;
            font-size: 0.93rem;
        }
        .admin-sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #fff;
        }
        .admin-sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #fff;
            font-weight: 600;
        }
        .card {
            border: 0;
            box-shadow: 0 0.125rem 0.5rem rgba(15, 23, 42, 0.06);
            border-radius: 0.75rem;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .admin-content {
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex min-vh-100">
        <!-- Desktop Sidebar -->
        <aside class="admin-sidebar d-none d-lg-flex flex-column p-3 no-print">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-4 px-2">
                <i class="bi bi-mortarboard-fill fs-4 text-primary"></i>
                <div>
                    <div class="fw-bold lh-1">SisPak VARK</div>
                    <small class="text-secondary">Panel Admin</small>
                </div>
            </a>

            <nav class="nav flex-column flex-grow-1">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people me-2"></i> Pengguna
                </a>
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <i class="bi bi-tags me-2"></i> Kategori VARK
                </a>
                <a class="nav-link {{ request()->routeIs('admin.questions.*') ? 'active' : '' }}" href="{{ route('admin.questions.index') }}">
                    <i class="bi bi-question-circle me-2"></i> Pertanyaan
                </a>
                <a class="nav-link {{ request()->routeIs('admin.pilihan-jawaban.*') ? 'active' : '' }}" href="{{ route('admin.pilihan-jawaban.index') }}">
                    <i class="bi bi-list-check me-2"></i> Pilihan Jawaban &amp; CF
                </a>
                <a class="nav-link {{ request()->routeIs('admin.diagnoses.*') ? 'active' : '' }}" href="{{ route('admin.diagnoses.index') }}">
                    <i class="bi bi-journal-medical me-2"></i> Riwayat Diagnosis
                </a>
                <hr class="border-secondary my-3">
                <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <i class="bi bi-person-gear me-2"></i> Profil Akun
                </a>
            </nav>

            <form action="{{ route('logout') }}" method="POST" class="mt-auto">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </aside>

        <!-- Mobile Offcanvas Sidebar -->
        <div class="offcanvas offcanvas-start bg-dark text-white d-lg-none no-print" tabindex="-1" id="adminOffcanvas">
            <div class="offcanvas-header border-bottom border-secondary">
                <h5 class="offcanvas-title fw-bold">SisPak VARK Admin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column">
                <nav class="nav flex-column flex-grow-1 gap-1">
                    <a class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'bg-primary rounded' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="nav-link text-white {{ request()->routeIs('admin.users.*') ? 'bg-primary rounded' : '' }}" href="{{ route('admin.users.index') }}">Pengguna</a>
                    <a class="nav-link text-white {{ request()->routeIs('admin.categories.*') ? 'bg-primary rounded' : '' }}" href="{{ route('admin.categories.index') }}">Kategori VARK</a>
                    <a class="nav-link text-white {{ request()->routeIs('admin.questions.*') ? 'bg-primary rounded' : '' }}" href="{{ route('admin.questions.index') }}">Pertanyaan</a>
                    <a class="nav-link text-white {{ request()->routeIs('admin.pilihan-jawaban.*') ? 'bg-primary rounded' : '' }}" href="{{ route('admin.pilihan-jawaban.index') }}">Pilihan Jawaban &amp; CF</a>
                    <a class="nav-link text-white {{ request()->routeIs('admin.diagnoses.*') ? 'bg-primary rounded' : '' }}" href="{{ route('admin.diagnoses.index') }}">Riwayat Diagnosis</a>
                    <a class="nav-link text-white {{ request()->routeIs('profile.*') ? 'bg-primary rounded' : '' }}" href="{{ route('profile.edit') }}">Profil Akun</a>
                </nav>
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100">Keluar</button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1 d-flex flex-column admin-content">
            <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center no-print">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminOffcanvas">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h1 class="h5 mb-0 fw-semibold">@yield('page-title', 'Panel Admin')</h1>
                </div>
                <div class="d-flex align-items-center gap-2 small text-muted">
                    <i class="bi bi-person-badge"></i>
                    <span>{{ auth()->user()->name }}</span>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                @include('components.alerts')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
