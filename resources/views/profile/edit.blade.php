@extends('layouts.app')
@section('title', 'Profile – TendeRushQ')
@section('content')

@php
    $isAdmin = Auth::guard('admin')->check();
@endphp

<h2 class="page-title"><i class="fa-solid fa-{{ $isAdmin ? 'user-shield' : 'user' }}"></i>
    {{ $isAdmin ? 'Admin Profile' : 'My Profile' }}
</h2>

@if($errors->any())
    <div class="alert-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="profile-grid">
    <div class="panel profile-card">
        <div class="profile-banner"></div>
        <div class="profile-card-body">
            <div class="profile-avatar"><i class="fa-solid fa-{{ $isAdmin ? 'user-shield' : 'user' }}"></i></div>
            <h3 class="profile-name">{{ $user->full_name }}</h3>
            <p class="profile-email">{{ $user->email }}</p>
            <span class="badge {{ $isAdmin ? 'bg-danger' : 'bg-secondary' }}" style="font-size:.78rem;padding:5px 14px;">
                {{ $isAdmin ? 'Admin' : 'Staff' }}
            </span>
            @if($user->created_at)
            <div class="profile-meta">
                <div class="profile-meta-row">
                    <span><i class="fa-solid fa-calendar fa-xs"></i> Member Since</span>
                    <strong>{{ \Carbon\Carbon::parse($user->created_at)->format('F j, Y') }}</strong>
                </div>
            </div>
            @endif
        </div>
    </div>

    <div class="profile-right">
        <div class="panel" style="margin-bottom:20px;">
            <div class="panel-head"><h3><i class="fa-solid fa-pen-to-square"></i> Edit Profile</h3></div>
            <div class="panel-body p24">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PATCH')
                    <div class="d-flex gap-2 flex-wrap">
                        <div class="field" style="flex:1;min-width:130px;">
                            <label><i class="fa-solid fa-user fa-xs"></i> First Name</label>
                            <input type="text" name="fname" value="{{ old('fname', $user->fname) }}" required/>
                        </div>
                        <div class="field" style="flex:1;min-width:100px;">
                            <label>Middle Name <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                            <input type="text" name="mname" value="{{ old('mname', $user->mname) }}"/>
                        </div>
                        <div class="field" style="flex:1;min-width:130px;">
                            <label>Last Name</label>
                            <input type="text" name="lname" value="{{ old('lname', $user->lname) }}" required/>
                        </div>
                    </div>
                    <div class="field">
                        <label><i class="fa-solid fa-envelope fa-xs"></i> Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required/>
                    </div>
                    <div class="field">
                        <label><i class="fa-solid fa-lock fa-xs"></i> New Password
                            <span style="font-size:.75rem;color:var(--muted);font-weight:400;">(leave blank to keep current)</span>
                        </label>
                        <input type="password" name="password" placeholder="Enter new password"/>
                    </div>
                    <div class="btn-row">
                        <button type="submit" class="btn-main"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Admin cannot delete their own account. Staff accounts can be deleted by the admin from the Staff management page. --}}
    </div>
</div>
@endsection