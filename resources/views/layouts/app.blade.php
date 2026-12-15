
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EventKampus') - EventKampus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #4f46e5;
            --sidebar: #111827;
            --background: #f5f6fa;
        }

        body {
            background: var(--background);
            font-family: Arial, sans-serif;
            color: #1f2937;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: var(--sidebar);
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 16px;
            z-index: 1000;
        }

        .brand {
            color: white;
            font-size: 21px;
            font-weight: 700;
            padding: 0 12px;
            margin-bottom: 35px;
        }

        .brand span {
            color: #818cf8;
        }

        .sidebar-label {
            color: #9ca3af;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 0 12px;
            margin: 22px 0 10px;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--primary);
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 28px;
        }

        .topbar {
            background: white;
            padding: 16px 22px;
            border-radius: 12px;
            margin-bottom: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.03);
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 14px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 12px;
            font-size: 22px;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: #4338ca;
            border-color: #4338ca;
        }

        .table th {
            background: #f8fafc;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
        }

        .table td {
            vertical-align: middle;
            padding: 14px 10px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 0;
                padding: 0 12px;
            }

            .brand span {
                font-size: 20px;
            }

            .sidebar-label,
            .sidebar .nav-link span {
                display: none;
            }

            .sidebar .nav-link {
                justify-content: center;
                font-size: 20px;
            }

            .main-content {
                margin-left: 70px;
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            EVENT<span>KAMPUS</span>
        </div>

        <div class="sidebar-label">MENU UTAMA</div>

        <nav class="nav flex-column">

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('peserta.index') }}"
               class="nav-link {{ request()->routeIs('peserta.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Peserta</span>
            </a>

            <a href="{{ route('badge.index') }}"
               class="nav-link {{ request()->routeIs('badge.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i>
                <span>Badge Peserta</span>
            </a>

            <a href="{{ route('workshop.index') }}"
               class="nav-link {{ request()->routeIs('workshop.*') ? 'active' : '' }}">
                <i class="bi bi-easel"></i>
                <span>Workshop</span>
            </a>

            <a href="{{ route('registrasi.index') }}"
               class="nav-link {{ request()->routeIs('registrasi.*') ? 'active' : '' }}">
                <i class="bi bi-card-checklist"></i>
                <span>Registrasi</span>
            </a>

        </nav>

        <div class="sidebar-label">INFORMASI</div>

        <div class="text-secondary small px-3">
            Sistem Manajemen Event
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="topbar">

            <div>
                <h5 class="mb-1 fw-bold">@yield('page-title', 'Dashboard')</h5>
                <small class="text-secondary">
                    Sistem Manajemen Event dan Workshop
                </small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="bg-primary-subtle rounded-circle p-2 text-primary">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <div class="fw-semibold small">Administrator</div>
                    <small class="text-secondary">EventKampus</small>
                </div>
            </div>

        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

        <footer class="text-center text-secondary small mt-5">
            &copy; {{ date('Y') }} EventKampus. All rights reserved.
        </footer>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
