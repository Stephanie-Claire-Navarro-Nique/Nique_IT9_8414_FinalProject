@extends('layouts.app')
@section('title', 'Admin Dashboard – TendeRushQ')
@section('content')

<div class="greeting">
    <h2><i class="fa-solid fa-gauge-high"></i> Admin Dashboard</h2>
    <p>Today's queue overview across all departments.</p>
</div>

{{-- General Report shortcut --}}
<div class="panel" style="margin-bottom:20px;border:1.5px solid #7c3aed33;">
    <div class="panel-head">
        <h3 style="color:#6c3da8;"><i class="fa-solid fa-file-lines"></i> General Report</h3>
    </div>
    <div class="panel-body p24" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
        <p style="font-size:.88rem;color:var(--muted);margin:0;flex:1;min-width:200px;">
            Download or print queue reports by day, week, month, or year — includes department breakdown, transaction log, and signature fields.
        </p>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('report.index', ['period'=>'daily']) }}"   class="btn-action btn-edit" style="font-size:.82rem;padding:8px 16px;"><i class="fa-solid fa-calendar-day"></i> Daily</a>
            <a href="{{ route('report.index', ['period'=>'weekly']) }}"  class="btn-action btn-edit" style="font-size:.82rem;padding:8px 16px;"><i class="fa-solid fa-calendar-week"></i> Weekly</a>
            <a href="{{ route('report.index', ['period'=>'monthly']) }}" class="btn-action btn-edit" style="font-size:.82rem;padding:8px 16px;"><i class="fa-solid fa-calendar"></i> Monthly</a>
            <a href="{{ route('report.index', ['period'=>'yearly']) }}"  class="btn-action btn-edit" style="font-size:.82rem;padding:8px 16px;"><i class="fa-solid fa-chart-line"></i> Yearly</a>
        </div>
    </div>
</div>

{{-- Stats --}}
<div class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:14px;margin-bottom:28px;">
    <div class="stat-card sc-1"><i class="fa-solid fa-users stat-icon"></i><div class="num">{{ $total }}</div><div class="lbl">Total Today</div></div>
    <div class="stat-card sc-2"><i class="fa-solid fa-clock stat-icon"></i><div class="num">{{ $waiting }}</div><div class="lbl">Waiting</div></div>
    <div class="stat-card" style="background:linear-gradient(135deg,#f39c12,#e67e22);border-radius:16px;padding:20px;text-align:center;color:#fff;">
        <i class="fa-solid fa-spinner stat-icon"></i><div class="num">{{ $inProg }}</div><div class="lbl">In Progress</div></div>
    <div class="stat-card sc-3"><i class="fa-solid fa-circle-check stat-icon"></i><div class="num">{{ $served }}</div><div class="lbl">Served</div></div>
    <div class="stat-card" style="background:linear-gradient(135deg,#95a5a6,#7f8c8d);border-radius:16px;padding:20px;text-align:center;color:#fff;">
        <i class="fa-solid fa-ban stat-icon"></i><div class="num">{{ $cancelled }}</div><div class="lbl">Cancelled</div></div>
</div>

{{-- Search / Filter --}}
<div class="panel" style="margin-bottom:20px;">
    <div class="panel-head"><h3><i class="fa-solid fa-magnifying-glass"></i> Search Queue</h3></div>
    <div class="panel-body p24">
        <form method="GET" action="{{ route('dashboard') }}" class="d-flex gap-2 flex-wrap align-items-center">
            <input type="text" name="q" placeholder="Search queue # or name..."
                   value="{{ request('q') }}"
                   style="flex:1;min-width:180px;padding:9px 14px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);"/>
            <select name="dept" style="padding:9px 14px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);">
                <option value="">All Departments</option>
                @foreach($departments as $d)
                <option value="{{ $d->code }}" {{ request('dept')===$d->code ? 'selected' : '' }}>
                    {{ $d->code }} – {{ $d->label }}
                </option>
                @endforeach
            </select>
            <button type="submit" class="btn-search"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
            @if(request('q') || request('dept'))
                <a href="{{ route('dashboard') }}" class="btn-cancel">Clear</a>
            @endif
        </form>

        @if(request('q') || request('dept'))
        <div class="table-wrap" style="margin-top:16px;max-height:300px;overflow-y:auto;">
            <table>
                <thead><tr><th>Queue #</th><th>Name</th><th>Gender</th><th>Dept</th><th>Status</th><th>Time</th></tr></thead>
                <tbody>
                @forelse($searchResults as $r)
                @php $sc = match($r->status->name) {'Waiting'=>'b-wait','Served'=>'b-done','In Progress'=>'b-prog',default=>'b-cancel'}; @endphp
                <tr>
                    <td class="qno">{{ $r->queue_no }}</td>
                    <td>{{ $r->full_name ?: '—' }}</td>
                    <td>{{ $r->gender }}</td>
                    <td><span class="badge b-dept">{{ $r->department->code }}</span></td>
                    <td><span class="badge {{ $sc }}">{{ $r->status->name }}</span></td>
                    <td style="font-size:.8rem;color:var(--muted);">{{ $r->created_at->format('Y-m-d H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:20px;">No records found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

{{-- Department Queue Panels --}}
@php $deptColors=['ER'=>'#e74c3c','OPD'=>'#2980b9','Pedia'=>'#27ae60']; @endphp
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;margin-bottom:28px;">
@foreach($departments as $d)
@php $qlist = $deptQueues[$d->code] ?? collect(); $dc = $deptColors[$d->code] ?? '#8e44ad'; @endphp
<div class="panel">
    <div class="panel-head" style="border-left:4px solid {{ $dc }};padding-left:14px;">
        <h3 style="color:{{ $dc }};"><i class="fa-solid fa-building-user"></i> {{ $d->code }}</h3>
        <span style="font-size:.8rem;color:var(--muted);">{{ $d->label }} · {{ $qlist->count() }} patients</span>
    </div>
    <div class="panel-body p0" style="max-height:260px;overflow-y:auto;">
        @if($qlist->isEmpty())
            <p style="text-align:center;color:var(--muted);padding:20px;font-size:.88rem;">No patients today.</p>
        @else
        <table>
            <thead><tr><th>Queue #</th><th>Name</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($qlist as $q)
            @php $sc = match($q->status->name) {'Waiting'=>'b-wait','Served'=>'b-done','In Progress'=>'b-prog',default=>'b-cancel'}; @endphp
            <tr>
                <td class="qno">{{ $q->queue_no }}</td>
                <td style="font-size:.85rem;">{{ $q->full_name ?: '—' }}</td>
                <td><span class="badge {{ $sc }}">{{ $q->status->name }}</span></td>
            </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endforeach
</div>

{{-- Daily Reset --}}
<div class="panel" style="border:2px solid #e74c3c22;">
    <div class="panel-head">
        <h3 style="color:#c0304a;"><i class="fa-solid fa-rotate-left"></i> Daily Reset</h3>
        <a href="{{ route('archive.index') }}" class="btn-action btn-edit" style="font-size:.82rem;padding:6px 14px;">
            <i class="fa-solid fa-box-archive"></i> View Archive
        </a>
    </div>
    <div class="panel-body p24">
        <p style="font-size:.88rem;color:var(--muted);margin-bottom:16px;">
            Clicking <strong>Reset Now</strong> will move all current patients (Served &amp; Cancelled) to the Archive.
            Any <em>Waiting</em> or <em>In Progress</em> patients will be automatically marked as <strong>Cancelled</strong> before archiving.
            Queue counters will restart from 001.
        </p>
        <form method="POST" action="{{ route('dashboard.reset') }}"
              onsubmit="return confirm('Perform daily reset? All current queue records will be archived and counters reset.');">
            @csrf
            <button type="submit" class="btn-danger-full" style="max-width:220px;">
                <i class="fa-solid fa-rotate-left"></i> Reset Now (Daily Reset)
            </button>
        </form>
    </div>
</div>

@endsection
