@extends('layouts.app')
@section('title', 'Add Staff – TendeRushQ')
@section('content')

<h2 class="page-title" style="text-align:center;"><i class="fa-solid fa-user-plus"></i> Add New Staff</h2>

@if($errors->any())
<div class="alert-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="panel" style="max-width:560px;margin:0 auto;">
    <div class="panel-head"><h3><i class="fa-solid fa-users"></i> New Staff Account</h3></div>
    <div class="panel-body p24">
        <form method="POST" action="{{ route('staff.store') }}">
            @csrf

            {{-- First Name & Last Name side by side --}}
            <div style="display:flex;gap:12px;">
                <div class="field" style="flex:1;">
                    <label><i class="fa-solid fa-user fa-xs"></i> First Name</label>
                    <input type="text" name="fname" placeholder="e.g. Maria" value="{{ old('fname') }}" required/>
                </div>
                <div class="field" style="flex:1;">
                    <label>Last Name</label>
                    <input type="text" name="lname" placeholder="e.g. Santos" value="{{ old('lname') }}" required/>
                </div>
            </div>

            {{-- Middle Name full width with inline (optional) --}}
            <div class="field">
                <label>Middle Name &nbsp;<span style="font-size:.75rem;color:var(--muted);font-weight:400;">(optional)</span></label>
                <input type="text" name="mname" placeholder="e.g. Cruz" value="{{ old('mname') }}"/>
            </div>

            <div class="field">
                <label><i class="fa-solid fa-envelope fa-xs"></i> Email Address</label>
                <input type="email" name="email" placeholder="staff@hospital.com" value="{{ old('email') }}" required/>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-venus-mars fa-xs"></i> Gender</label>
                <select name="gender">
                    <option value="Male"   {{ old('gender')==='Male'   ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender')==='Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other"  {{ old('gender')==='Other'  ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-building fa-xs"></i> Department</label>
                <select name="dept_id" required>
                    <option value="">— Select Department —</option>
                    @foreach($departments as $d)
                    <option value="{{ $d->id }}" {{ old('dept_id')==$d->id ? 'selected' : '' }}>{{ $d->code }} – {{ $d->label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-lock fa-xs"></i> Password</label>
                <input type="password" name="password" placeholder="Minimum 6 characters" required/>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn-main"><i class="fa-solid fa-user-plus"></i> Create Staff</button>
                <a href="{{ route('staff.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
