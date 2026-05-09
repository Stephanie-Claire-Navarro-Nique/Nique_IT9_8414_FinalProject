@extends('layouts.app')
@section('title', 'Register Patient – TendeRushQ')
@section('content')

<h2 class="page-title" style="text-align:center;"><i class="fa-solid fa-user-plus"></i> Register Patient</h2>
<p class="page-sub" style="text-align:center;">Fill in the form to assign a queue number to a new patient.</p>

@if($errors->any())
<div class="alert-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="panel" style="max-width:480px;margin:0 auto;">
    <div class="panel-head"><h3><i class="fa-solid fa-pen-to-square"></i> Patient Details</h3></div>
    <div class="panel-body p24">
        <form method="POST" action="{{ route('patients.store') }}">
            @csrf
            <div class="d-flex gap-2 flex-wrap">
                <div class="field" style="flex:1;min-width:130px;">
                    <label><i class="fa-solid fa-user fa-xs"></i> First Name <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                    <input type="text" name="fname" placeholder="e.g. Juan" value="{{ old('fname') }}"/>
                </div>
                <div class="field" style="flex:1;min-width:130px;">
                    <label>Last Name <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                    <input type="text" name="lname" placeholder="e.g. Dela Cruz" value="{{ old('lname') }}"/>
                </div>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-venus-mars fa-xs"></i> Gender</label>
                <select name="gender">
                    <option value="Male"   {{ old('gender')==='Male'   ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender')==='Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other"  {{ old('gender')==='Other'  ? 'selected' : '' }}>Other / Prefer not to say</option>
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
            <div class="btn-row">
                <button type="submit" class="btn-main"><i class="fa-solid fa-ticket"></i> Get Queue Number</button>
                <a href="{{ route('patients.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
