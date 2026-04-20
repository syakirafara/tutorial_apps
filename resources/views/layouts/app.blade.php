<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tutorial App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

{{-- NAVBAR --}}
<nav class="app-navbar d-flex align-items-center">
    <a href="{{ route('dashboard') }}" class="navbar-brand-custom me-3">
        <div class="brand-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">
                <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                <path d="M2 17l10 5 10-5"/>
                <path d="M2 12l10 5 10-5"/>
            </svg>
        </div>
        TutorialApp
    </a>

    @if(session('refreshToken'))
    <div class="d-flex gap-1">
        <a href="{{ route('dashboard') }}"
           class="nav-pill {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('tutorials.index') }}"
           class="nav-pill {{ request()->routeIs('tutorials.*') ? 'active' : '' }}">Master Tutorial</a>
    </div>
    @endif

    <div class="ms-auto d-flex align-items-center gap-2">
        @if(session('refreshToken'))
            <span class="badge-email d-none d-md-inline">{{ session('user_email') }}</span>
            <div class="avatar-circle">
                {{ strtoupper(substr(session('user_email', 'U'), 0, 2)) }}
            </div>
            <a href="{{ route('logout') }}" class="btn-outline-custom btn-sm">Logout</a>
        @endif
    </div>
</nav>

{{-- FLASH MESSAGES --}}
<div class="container-lg py-2">
    @if(session('success'))
        <div class="alert-custom alert-success-custom mt-3">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22,4 12,14.01 9,11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert-custom alert-danger-custom mt-3">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ session('error') }}
        </div>
    @endif
</div>

{{-- CONTENT --}}
@yield('content')

</body>
</html>