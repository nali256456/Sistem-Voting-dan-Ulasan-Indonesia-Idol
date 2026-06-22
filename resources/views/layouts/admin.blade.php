<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — Indonesia Idol</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
            --white:        #ffffff;
            --gray-100:     #f1f5ff;
            --gray-200:     #e2eaf8;
            --sidebar-w:    260px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--gray-100);
            color: #1e2d4d;
            margin: 0;
        }

        /* SIDEBAR */
        .admin-sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: linear-gradient(180deg, var(--blue-deep) 0%, var(--blue-dark) 60%, var(--blue-mid) 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 200;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0,0,0,0.3);
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-brand-text {
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--gold);
        }

        .sidebar-brand-sub {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.4);
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar-nav { padding: 1rem 0.75rem; flex: 1; }

        .sidebar-label {
            font-size: 0.65rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            padding: 0.75rem 0.75rem 0.35rem;
            font-weight: 600;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.65rem 0.85rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(255,255,255,0.1);
            color: var(--white);
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, var(--blue-primary), var(--blue-bright));
            color: white;
            box-shadow: 0 4px 12px rgba(41,121,216,0.3);
        }

        .sidebar-link i { font-size: 1rem; width: 20px; text-align: center; }

        .sidebar-badge {
            margin-left: auto;
            background: var(--gold);
            color: var(--blue-deep);
            font-size: 0.65rem;
            font-weight: 800;
            padding: 0.15rem 0.5rem;
            border-radius: 20px;
        }

        .sidebar-user {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-user-name {
            color: white;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .sidebar-user-role {
            color: var(--gold);
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* MAIN CONTENT */
        .admin-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            background: white;
            padding: 1rem 1.75rem;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(30,86,176,0.06);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-page-title {
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--blue-deep);
            margin: 0;
        }

        .admin-content { padding: 1.75rem; flex: 1; }

        /* STATS CARDS */
        .stat-card {
            border: none;
            border-radius: 16px;
            padding: 1.35rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -20px; right: -20px;
            width: 100px; height: 100px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }

        .stat-card-blue   { background: linear-gradient(135deg, var(--blue-primary), var(--blue-bright)); }
        .stat-card-navy   { background: linear-gradient(135deg, var(--blue-deep), var(--blue-mid)); }
        .stat-card-gold   { background: linear-gradient(135deg, #c47e00, var(--gold)); color: var(--blue-deep); }
        .stat-card-teal   { background: linear-gradient(135deg, #0d6efd, #0dcaf0); }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 800;
            line-height: 1;
        }

        .stat-label { font-size: 0.8rem; opacity: 0.85; margin-top: 0.25rem; font-weight: 500; }
        .stat-icon  { font-size: 2rem; opacity: 0.3; }

        /* TABLES */
        .table-idol thead th {
            background: var(--blue-deep);
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            border: none;
            padding: 0.85rem 1rem;
        }

        .table-idol thead th:first-child { border-radius: 10px 0 0 0; }
        .table-idol thead th:last-child  { border-radius: 0 10px 0 0; }

        .table-idol tbody td {
            vertical-align: middle;
            font-size: 0.875rem;
            border-color: var(--gray-200);
            padding: 0.85rem 1rem;
        }

        .table-idol tbody tr:hover { background: var(--gray-100); }

        /* CARD */
        .card-admin {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(30,86,176,0.07);
        }

        .card-admin .card-header {
            background: white;
            border-bottom: 1px solid var(--gray-200);
            border-radius: 16px 16px 0 0 !important;
            padding: 1rem 1.25rem;
            font-weight: 700;
            color: var(--blue-deep);
        }

        /* BTN */
        .btn-primary-idol {
            background: linear-gradient(135deg, var(--blue-primary), var(--blue-bright));
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .btn-primary-idol:hover {
            background: linear-gradient(135deg, var(--blue-bright), var(--blue-light));
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(41,121,216,0.35);
        }

        /* BADGE STATUS */
        .badge-pending  { background: #fff3cd; color: #856404; }
        .badge-approved { background: #d1e7dd; color: #0f5132; }
        .badge-rejected { background: #f8d7da; color: #842029; }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-text">🎤 Indonesia Idol</div>
        <div class="sidebar-brand-sub">Admin Panel</div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-label">Menu Utama</div>
        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="sidebar-label mt-2">Manajemen</div>
        <a href="{{ route('admin.contestants') }}"
           class="sidebar-link {{ request()->routeIs('admin.contestants*') ? 'active' : '' }}">
            <i class="bi bi-person-badge-fill"></i> Kontestan
        </a>
        <a href="{{ route('admin.votes') }}"
           class="sidebar-link {{ request()->routeIs('admin.votes') ? 'active' : '' }}">
            <i class="bi bi-hand-thumbs-up-fill"></i> Data Voting
        </a>
        <a href="{{ route('admin.reviews') }}"
           class="sidebar-link {{ request()->routeIs('admin.reviews') ? 'active' : '' }}">
            <i class="bi bi-chat-square-text-fill"></i> Ulasan
            @php $pending = \App\Models\Review::where('status','pending')->count(); @endphp
            @if($pending > 0)
                <span class="sidebar-badge">{{ $pending }}</span>
            @endif
        </a>
        <a href="{{ route('admin.voters') }}"
           class="sidebar-link {{ request()->routeIs('admin.voters') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Pemirsa
        </a>

        <div class="sidebar-label mt-2">Pengaturan</div>
        <a href="{{ route('admin.voting.settings') }}"
           class="sidebar-link {{ request()->routeIs('admin.voting.settings*') ? 'active' : '' }}">
            <i class="bi bi-calendar-range-fill"></i> Tenggat Voting
            @php $vOpen = \App\Models\VotingSetting::isVotingOpen(); @endphp
            @if(!$vOpen)
                <span class="sidebar-badge" style="background:#dc3545;">Tutup</span>
            @endif
        </a>

        <div class="sidebar-label mt-2">Aksi</div>
        <a href="{{ route('voter.home') }}" class="sidebar-link" target="_blank">
            <i class="bi bi-box-arrow-up-right"></i> Lihat Website
        </a>
    </nav>

    <div class="sidebar-user">
        <div class="d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--blue-primary),var(--blue-light));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:0.9rem;flex-shrink:0;">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <div class="sidebar-user-name">{{ Str::limit(Auth::user()->name, 18) }}</div>
                <div class="sidebar-user-role">Administrator</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-2">
            @csrf
            <button class="sidebar-link w-100 border-0 bg-transparent text-start" type="submit"
                    style="color:rgba(255,100,100,0.8);">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</aside>

<!-- MAIN -->
<div class="admin-main">
    <div class="admin-topbar">
        <h1 class="admin-page-title">@yield('page-title', 'Dashboard')</h1>
        <div class="d-flex align-items-center gap-3">
            <span style="font-size:0.85rem;color:#5b6e9a;">
                <i class="bi bi-calendar3 me-1"></i>
                {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
            </span>
        </div>
    </div>

    <div class="admin-content">
        @if(session('success'))
            <div class="alert alert-success border-0 rounded-3 alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 rounded-3 alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
