<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
    <title>@yield('title', 'TendeRushQ')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"/>
    @stack('styles')
</head>
<body class="app-page">

@php
    $isAdmin = Auth::guard('admin')->check();
    $isStaff = Auth::guard('staff')->check();
    $authUser = $isAdmin ? Auth::guard('admin')->user() : Auth::guard('staff')->user();
@endphp

<header class="site-header">
    <div class="brand">Tende<em>RushQ</em></div>
    <nav class="d-flex align-items-center gap-2 flex-wrap">
        <span class="nav-user">Hello, <strong>{{ $authUser->full_name }}</strong>
            @if($isAdmin)
                <span class="badge bg-danger ms-1" style="font-size:.65rem;">Admin</span>
            @else
                <span class="badge ms-1" style="font-size:.65rem;background:{{ $authUser->department?->code ? '#2980b9' : '#888' }};">
                    {{ $authUser->department?->code ?? 'Staff' }}
                </span>
            @endif
        </span>

        @if($isAdmin)
            <a href="{{ route('dashboard') }}" class="nav-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
            <a href="{{ route('staff.index') }}" class="nav-btn {{ request()->routeIs('staff.*') && !request()->routeIs('staff.queue') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> Staffs
            </a>
            <a href="{{ route('qr.index') }}" class="nav-btn {{ request()->routeIs('qr.*') ? 'active' : '' }}">
                <i class="fa-solid fa-qrcode"></i> QR Codes
            </a>
            <a href="{{ route('report.index') }}" class="nav-btn {{ request()->routeIs('report.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-lines"></i> Report
            </a>
            <a href="{{ route('profile.edit') }}" class="nav-btn {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-shield"></i> Profile
            </a>
        @else
            <a href="{{ route('staff.queue') }}" class="nav-btn {{ request()->routeIs('staff.queue') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
            <a href="{{ route('profile.edit') }}" class="nav-btn {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user"></i> Profile
            </a>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="nav-btn danger" style="border:none;background:none;cursor:pointer;">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </nav>
</header>

<main class="main">
    @if(session('success'))
        <div class="alert-ok"><i class="fa-solid fa-circle-check"></i> {!! session('success') !!}</div>
    @endif
    @if(session('error'))
        <div class="alert-err">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
