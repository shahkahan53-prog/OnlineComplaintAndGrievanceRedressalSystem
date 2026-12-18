<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'OCGRS') }} - @yield('title')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-body-tertiary">
<div class="dashboard-shell d-flex">
    <aside class="sidebar p-3 text-white">
        <div class="mb-4">
            <h5 class="mb-1"><i class="bi bi-shield-check me-2 text-info"></i>OCGRS</h5>
            <small class="text-white-50">{{ auth()->user()->isAdmin() ? 'Admin Panel' : 'User Panel' }}</small>
        </div>

        <nav class="nav flex-column">
            @if(auth()->user()->isAdmin())
                <div class="text-uppercase text-white-50 fw-bold px-3 pt-2 pb-1 small" style="font-size: 0.72rem; letter-spacing: 0.05em;">Admin Controls</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>Admin Dashboard</a>
                <a href="{{ route('admin.complaints.index') }}" class="nav-link {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}"><i class="bi bi-card-list me-2"></i>All Complaints</a>
                <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}"><i class="bi bi-graph-up me-2"></i>Reports</a>

                <div class="text-uppercase text-white-50 fw-bold px-3 pt-3 pb-1 small" style="font-size: 0.72rem; letter-spacing: 0.05em;">User Portal</div>
                <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"><i class="bi bi-grid me-2"></i>User Dashboard</a>
                <a href="{{ route('user.complaints.create') }}" class="nav-link {{ request()->routeIs('user.complaints.create') ? 'active' : '' }}"><i class="bi bi-plus-square me-2"></i>Submit Complaint</a>
                <a href="{{ route('user.complaints.index') }}" class="nav-link {{ request()->routeIs('user.complaints.index') ? 'active' : '' }}"><i class="bi bi-folder2-open me-2"></i>My Complaints</a>
            @else
                <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                <a href="{{ route('user.complaints.create') }}" class="nav-link {{ request()->routeIs('user.complaints.create') ? 'active' : '' }}"><i class="bi bi-plus-square me-2"></i>Submit Complaint</a>
                <a href="{{ route('user.complaints.index') }}" class="nav-link {{ request()->routeIs('user.complaints.index') ? 'active' : '' }}"><i class="bi bi-card-list me-2"></i>My Complaints</a>
            @endif

            <a href="{{ route('logout') }}" class="nav-link mt-4"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a>
        </nav>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </aside>

    <div class="content-area d-flex flex-column">
        <header class="topbar px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">@yield('page_title')</h5>
            <div class="text-muted small">
                <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
            </div>
        </header>

        <main class="p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
