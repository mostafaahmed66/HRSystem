<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title', 'Job Board') — Careers</title>
    <meta name="description" content="Browse open positions and apply online">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #f8fafc;
            --dark: #0f172a;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-400: #94a3b8;
            --gray-600: #475569;
            --gray-800: #1e293b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: var(--gray-100);
            color: var(--gray-800);
            min-height: 100vh;
        }

        /* ===== Navbar ===== */
        .job-navbar {
            background: var(--dark);
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .job-navbar .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .job-navbar .navbar-brand i {
            color: var(--primary-light);
        }
        .job-navbar .nav-link {
            color: var(--gray-400);
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .job-navbar .nav-link:hover,
        .job-navbar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.08);
        }

        /* ===== Hero ===== */
        .hero-section {
            background: linear-gradient(135deg, var(--dark) 0%, #1e1b4b 50%, var(--primary) 100%);
            padding: 4rem 0 3rem;
            color: #fff;
            text-align: center;
        }
        .hero-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }
        .hero-section p {
            color: var(--gray-400);
            font-size: 1.1rem;
            max-width: 500px;
            margin: 0 auto;
        }

        /* ===== Job Cards ===== */
        .job-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .job-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0,0,0,.08);
            border-color: var(--primary-light);
        }
        .job-card .job-title {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }
        .job-card .job-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            color: var(--gray-600);
            font-size: 0.875rem;
            margin-bottom: 0.75rem;
        }
        .job-card .job-meta span {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .job-type-badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-fulltime { background: #dbeafe; color: #1d4ed8; }
        .badge-parttime { background: #fef3c7; color: #92400e; }
        .badge-remote   { background: #d1fae5; color: #065f46; }
        .badge-contract { background: #fce7f3; color: #9d174d; }

        /* ===== Footer ===== */
        .job-footer {
            background: var(--dark);
            color: var(--gray-400);
            padding: 2rem 0;
            text-align: center;
            font-size: 0.875rem;
        }

        /* ===== Utilities ===== */
        .btn-apply {
            background: var(--primary);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .btn-apply:hover {
            background: #4338ca;
            color: #fff;
            transform: translateY(-1px);
        }
        .btn-outline-apply {
            border: 2px solid var(--primary);
            color: var(--primary);
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            background: transparent;
            transition: all 0.2s;
        }
        .btn-outline-apply:hover {
            background: var(--primary);
            color: #fff;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="job-navbar navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('job_board.index') }}">
                <i class="bi bi-briefcase-fill"></i> HireHub
            </a>
            <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#jobNav">
                <i class="bi bi-list fs-4"></i>
            </button>
            <div class="collapse navbar-collapse" id="jobNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('job_board.index') }}">
                            <i class="bi bi-search me-1"></i> Browse Jobs
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('job_board.my_applications') }}">
                                <i class="bi bi-file-earmark-text me-1"></i> My Applications
                            </a>
                        </li>
                         <li class="nav-item">
                            <a class="nav-link" href="{{ route('logout') }}">
                                <i class="bi bi-box-arrow-right me-1"></i> logout
                            </a>
                        </li>
                        <li class="nav-item">
                            @if(auth()->user()->role == 'admin' || auth()->user()->role == 'hr')
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                <i class="bi bi-grid me-1"></i> Dashboard
                            </a>
                            @endif
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="bi bi-person-plus me-1"></i> Sign Up
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Alerts -->
    <div class="container mt-3">
        @if (Session::has('done'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i>{{ Session::get('done') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (Session::has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-1"></i>{{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="job-footer">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} HireHub — Applicant Management System</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
