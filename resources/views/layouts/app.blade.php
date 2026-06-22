<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Indonesia Idol Voting')</title>
    <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --blue-deep:    #0a1628;
            --blue-dark:    #0d2045;
            --blue-mid:     #1a3a6b;
            --blue-primary: #1e56b0;
            --blue-bright:  #2979d8;
            --blue-light:   #4d9fff;
            --blue-pale:    #dbeafe;
            --gold:         #f4c430;
            --gold-light:   #fde68a;
            --white:        #ffffff;
            --gray-100:     #f1f5ff;
            --gray-200:     #e2eaf8;
            --gray-600:     #5b6e9a;
            --gray-800:     #1e2d4d;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--gray-100);
            color: var(--gray-800);
            min-height: 100vh;
        }

        /* ===== NAVBAR ===== */
        .navbar-idol {
            background: linear-gradient(135deg, var(--blue-deep) 0%, var(--blue-mid) 100%);
            padding: 0.75rem 0;
            box-shadow: 0 4px 20px rgba(10,22,40,0.4);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--gold) !important;
            letter-spacing: 0.5px;
        }

        .navbar-brand-text span {
            color: var(-- #e5a800);
        }

        .nav-link-idol {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .nav-link-idol:hover,
        .nav-link-idol.active {
            color: var(--white) !important;
            background: rgba(255,255,255,0.1);
        }

        .btn-nav-vote {
            background: linear-gradient(135deg, var(--gold), #e5a800);
            color: var(--blue-deep) !important;
            font-weight: 700;
            padding: 0.45rem 1.2rem !important;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .btn-nav-vote:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(244,196,48,0.4);
        }

        /* ===== ALERTS ===== */
        .alert-idol {
            border: none;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* ===== CARDS ===== */
        .card-idol {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(30,86,176,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-idol:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(30,86,176,0.15);
        }

        /* ===== BUTTONS ===== */
        .btn-primary-idol {
            background: linear-gradient(135deg, var(--blue-primary), var(--blue-bright));
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 10px;
            padding: 0.65rem 1.5rem;
            transition: all 0.2s;
        }

        .btn-primary-idol:hover {
            background: linear-gradient(135deg, var(--blue-bright), var(--blue-light));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(41,121,216,0.35);
        }

        .btn-gold {
            background: linear-gradient(135deg, var(--gold), #e5a800);
            border: none;
            color: var(--blue-deep);
            font-weight: 700;
            border-radius: 10px;
            padding: 0.65rem 1.5rem;
            transition: all 0.2s;
        }

        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(244,196,48,0.4);
            color: var(--blue-deep);
        }

        /* ===== BADGE ===== */
        .badge-rank {
            background: linear-gradient(135deg, var(--gold), #e5a800);
            color: var(--blue-deep);
            font-weight: 800;
            font-size: 0.75rem;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
        }

        /* ===== FOOTER ===== */
        .footer-idol {
            background: linear-gradient(135deg, var(--blue-deep) 0%, var(--blue-dark) 100%);
            color: rgba(255,255,255,0.6);
            padding: 2rem 0 1.5rem;
            margin-top: auto;
            font-size: 0.875rem;
        }

        .footer-idol a { color: var(--blue-light); text-decoration: none; }

        /* ===== STAR RATING ===== */
        .stars { color: var(--gold); font-size: 1rem; }
        .stars-empty { color: var(--gray-200); }

        /* ===== SECTION TITLE ===== */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            color: var(--blue-deep);
        }

        /* ===== PROGRESS BAR ===== */
        .progress-idol {
            height: 10px;
            border-radius: 20px;
            background: var(--gray-200);
        }

        .progress-idol .progress-bar {
            background: linear-gradient(90deg, var(--blue-primary), var(--blue-light));
            border-radius: 20px;
        }

        @yield('styles')
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-idol">
        <div class="container">
            <a class="navbar-brand navbar-brand-text" href="{{ route('voter.home') }}">
                🎤 Indonesia<span> Idol</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span style="color:white;font-size:1.3rem;">☰</span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto ms-3 gap-1">
                    <li class="nav-item">
                        <a class="nav-link-idol {{ request()->routeIs('voter.home') ? 'active' : '' }}"
                           href="{{ route('voter.home') }}">
                            <i class="bi bi-house-fill me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-idol {{ request()->routeIs('voter.contestants*') ? 'active' : '' }}"
                           href="{{ route('voter.contestants') }}">
                            <i class="bi bi-people-fill me-1"></i> Kontestan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-idol {{ request()->routeIs('voter.results') ? 'active' : '' }}"
                           href="{{ route('voter.results') }}">
                            <i class="bi bi-bar-chart-fill me-1"></i> Hasil Voting
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav gap-2 align-items-center">
                    @auth
                        @if(Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link-idol" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Admin Panel
                            </a>
                        </li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link-idol dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>
                                {{ Str::limit(Auth::user()->name, 15) }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" style="border-radius:12px;border:none;box-shadow:0 8px 30px rgba(0,0,0,0.15);">
                                @if(!Auth::user()->isAdmin())
                                <li>
                                    <a class="dropdown-item" href="{{ route('voter.profile') }}">
                                        <i class="bi bi-person me-2"></i> Profil Saya
                                    </a>
                                </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-danger" type="submit">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link-idol" href="{{ route('login') }}">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-idol btn-nav-vote" href="{{ route('register') }}">Daftar Gratis</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- FLASH MESSAGES -->
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-idol alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-idol alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-idol alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer-idol mt-5">
        <div class="container text-center">
            <p class="mb-1" style="font-family:'Playfair Display',serif;color:var(--gold);font-size:1.1rem;font-weight:700;">
                🎤 Indonesia Idol Voting System
            </p>
            <p class="mb-0">© {{ date('Y') }} Sistem Voting & Ulasan Pemirsa Indonesia Idol. Dikembangkan dengan Laravel.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
