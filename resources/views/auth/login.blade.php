@extends('layouts.auth')

@section('title', 'Login – TendeRushQ')
@section('auth-title', 'Welcome Back')
@section('auth-sub', 'Login to the Hospital Queue Portal')

@section('content')

    {{-- Session status --}}
    <x-auth-session-status class="mb-4" :status="session('status')"/>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="alert-err">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <label for="email">
                <i class="fa-solid fa-envelope fa-xs"></i> Email Address
            </label>
            <input
                id="email"
                type="email"
                name="email"
                placeholder="you@hospital.com"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
            />
        </div>

        <div class="field">
            <label for="password">
                <i class="fa-solid fa-lock fa-xs"></i> Password
            </label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Your password"
                required
                autocomplete="current-password"
            />
        </div>

        <div class="check-row">
            <input type="checkbox" name="remember" id="remember"/>
            <label for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn-main">
            Login <i class="fa-solid fa-arrow-right-to-bracket"></i>
        </button>
    </form>

    {{-- Demo credentials – compact, below the form --}}
    <div style="margin-top:20px;border-top:1px solid var(--border);padding-top:14px;">
        <p style="font-size:.7rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.6px;margin-bottom:8px;">
            <i class="fa-solid fa-circle-info fa-xs"></i> &nbsp;Demo Credentials
        </p>
        <table style="width:100%;border-collapse:collapse;font-size:.72rem;color:var(--text);line-height:1.8;">
            <thead>
                <tr style="color:var(--muted);font-size:.65rem;text-transform:uppercase;letter-spacing:.4px;border-bottom:1px solid var(--border);">
                    <th style="text-align:left;padding-bottom:4px;font-weight:600;">Role</th>
                    <th style="text-align:left;padding-bottom:4px;font-weight:600;">Email</th>
                    <th style="text-align:left;padding-bottom:4px;font-weight:600;">Password</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding-right:8px;white-space:nowrap;">
                        <span style="background:#e74c3c;color:#fff;border-radius:4px;padding:1px 5px;font-size:.65rem;font-weight:700;">Admin</span>
                    </td>
                    <td style="font-family:monospace;font-size:.7rem;padding-right:8px;">admin@tenderushq.com</td>
                    <td style="font-family:monospace;font-size:.7rem;">password</td>
                </tr>
                <tr>
                    <td>
                        <span style="background:#e74c3c;color:#fff;border-radius:4px;padding:1px 5px;font-size:.65rem;font-weight:700;">ER</span>
                    </td>
                    <td style="font-family:monospace;font-size:.7rem;padding-right:8px;">ana.mendoza@tenderushq.com</td>
                    <td style="font-family:monospace;font-size:.7rem;">password123</td>
                </tr>
                <tr>
                    <td>
                        <span style="background:#2980b9;color:#fff;border-radius:4px;padding:1px 5px;font-size:.65rem;font-weight:700;">OPD</span>
                    </td>
                    <td style="font-family:monospace;font-size:.7rem;padding-right:8px;">ramon.aquino@tenderushq.com</td>
                    <td style="font-family:monospace;font-size:.7rem;">password123</td>
                </tr>
                <tr>
                    <td>
                        <span style="background:#27ae60;color:#fff;border-radius:4px;padding:1px 5px;font-size:.65rem;font-weight:700;">Pedia</span>
                    </td>
                    <td style="font-family:monospace;font-size:.7rem;padding-right:8px;">rosa.espinosa@tenderushq.com</td>
                    <td style="font-family:monospace;font-size:.7rem;">password123</td>
                </tr>
            </tbody>
        </table>
    </div>

@endsection
