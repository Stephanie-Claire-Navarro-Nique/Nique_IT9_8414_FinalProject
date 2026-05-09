@extends('layouts.app')
@section('title', 'Edit Patient – TendeRushQ')
@section('content')

<h2 class="page-title" style="text-align:center;"><i class="fa-solid fa-pen-to-square"></i> Edit Patient</h2>

@if($errors->any())
<div class="alert-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="panel" style="max-width:480px;margin:0 auto;">
    <div class="panel-head"><h3><i class="fa-solid fa-pen-to-square"></i> Patient #{{ $patient->queue_no }}</h3></div>
    <div class="panel-body p24">
        <form method="POST" action="{{ route('patients.update', $patient) }}">
            @csrf @method('PUT')
            <div class="field">
                <label><i class="fa-solid fa-hashtag fa-xs"></i> Queue Number <span style="font-size:.75rem;color:var(--muted);font-weight:400;">(auto-generated)</span></label>
                <input type="text" value="{{ $patient->queue_no }}" readonly style="opacity:.7;cursor:not-allowed;"/>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <div class="field" style="flex:1;min-width:130px;">
                    <label><i class="fa-solid fa-user fa-xs"></i> First Name</label>
                    <input type="text" name="fname" value="{{ old('fname', $patient->fname) }}"/>
                </div>
                <div class="field" style="flex:1;min-width:100px;">
                    <label>Middle Name</label>
                    <input type="text" name="mname" value="{{ old('mname', $patient->mname) }}"/>
                </div>
                <div class="field" style="flex:1;min-width:130px;">
                    <label>Last Name</label>
                    <input type="text" name="lname" value="{{ old('lname', $patient->lname) }}"/>
                </div>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-venus-mars fa-xs"></i> Gender</label>
                <select name="gender">
                    @foreach(['Male','Female','Other'] as $g)
                    <option value="{{ $g }}" {{ old('gender', $patient->gender)===$g ? 'selected' : '' }}>{{ $g }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-building fa-xs"></i> Department <span style="font-size:.75rem;color:var(--muted);font-weight:400;">(cannot be changed)</span></label>
                <input type="text" value="{{ $patient->department->code }} – {{ $patient->department->label }}" readonly style="opacity:.7;cursor:not-allowed;"/>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-circle-dot fa-xs"></i> Status</label>
                <select name="status_id">
                    @foreach($statuses as $s)
                    <option value="{{ $s->id }}" {{ old('status_id', $patient->status_id)==$s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn-main"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                <a href="{{ route('patients.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
