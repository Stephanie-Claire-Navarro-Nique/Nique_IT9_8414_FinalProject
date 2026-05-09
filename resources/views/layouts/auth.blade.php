<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', config('app.name', 'TendeRushQ'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"/>
</head>
<body class="auth-page">

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>

<header class="site-header auth-header">
    <div class="brand">Tende<em>RushQ</em></div>
    <div class="d-flex align-items-center gap-2">
        @yield('header-links')
    </div>
</header>

<div class="auth-wrap">
    <div class="gradient-bar"></div>
    <div class="auth-card">
        <div class="icon-wrap">
            <i class="fa-solid fa-hospital"></i>
        </div>
        <h1 class="auth-title">@yield('auth-title', 'Welcome Back')</h1>
        <p class="auth-sub">@yield('auth-sub', 'Sign in to your account')</p>

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
