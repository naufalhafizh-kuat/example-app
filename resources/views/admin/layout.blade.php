<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - Sistem Informasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .topbar { background: #ffc107; }
        .brand-text { line-height: 1.1; font-weight: 700; color: #212529; }
        .brand-text small { display: block; font-size: 11px; letter-spacing: .5px; }
        .sidebar { background: #343a40; min-height: calc(100vh - 62px); width: 240px; flex-shrink: 0; }
        .sidebar .menu-title { color: #adb5bd; font-size: 12px; font-weight: 700; letter-spacing: 1px; padding: 18px 16px 10px; }
        .sidebar a { display: block; color: #dee2e6; padding: 11px 16px; text-decoration: none; font-size: 14px; }
        .sidebar a:hover { background: #495057; color: #fff; }
        .sidebar a.active { background: #495057; color: #fff; }
    </style>
</head>
<body>

{{-- TOP BAR --}}
<nav class="topbar d-flex justify-content-between align-items-center px-3 py-2">
    <div class="d-flex align-items-center">
        <img src="{{ asset('images/logo-unpam.png') }}" alt="" height="40" class="me-2"
             onerror="this.style.display='none'">
        <div class="brand-text">
            <small>UNIVERSITAS PAMULANG</small>
            SISTEM INFORMASI
        </div>
    </div>

    <div class="d-flex align-items-center">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm fw-semibold me-2">Dashboard</a>
        <div class="dropdown">
            <button class="btn btn-sm dropdown-toggle fw-semibold" style="background:#ffd54f;"
                    type="button" data-bs-toggle="dropdown">
                {{ Auth::user()->name }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ url('/') }}">Lihat Website</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="d-flex">
    {{-- SIDEBAR --}}
   <div class="sidebar">
    <div class="menu-title">ADMIN MENU</div>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">Data Project</a>
    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Data Users</a>
</div>

    {{-- ISI --}}
    <div class="flex-grow-1 p-4">
        @yield('content')

        <hr class="mt-5">
        <p class="text-center text-muted small">&copy; 2026 MyProfile. All rights reserved.</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>