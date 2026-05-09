@extends('layouts.app')
@section('title', 'Patient Queue – TendeRushQ')
@section('content')

<div class="page-header">
    <h2 class="page-title mb-0"><i class="fa-solid fa-table-list"></i> Patient Queue</h2>
    <a href="{{ route('patients.create') }}" class="btn-main"><i class="fa-solid fa-user-plus"></i> Register Patient</a>
</div>

<form class="search-bar" method="GET" action="{{ route('patients.index') }}">
    <input type="text" name="q" placeholder="Search by name or queue #..." value="{{ $search }}"/>
    <select name="dept" style="padding:9px 14px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);">
        <option value="">All Departments</option>
        @foreach($departments as $d)
        <option value="{{ $d->code }}" {{ $deptFilter===$d->code ? 'selected' : '' }}>{{ $d->code }} – {{ $d->label }}</option>
        @endforeach
    </select>
    <button class="btn-search" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
    @if($search || $deptFilter) <a href="{{ route('patients.index') }}" class="btn-cancel">Clear</a> @endif
</form>

<div class="panel">
    <div class="panel-head">
        <h3><i class="fa-solid fa-table-list"></i> All Patients</h3>
        <span style="font-size:.8rem;color:var(--muted);">{{ $patients->total() }} record(s)</span>
    </div>
    <div class="panel-body p0">
        @if($patients->isEmpty())
            <p class="no-data"><i class="fa-solid fa-inbox" style="font-size:2rem;display:block;margin-bottom:10px;opacity:.4;"></i>No patients found.</p>
        @else
        <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Queue #</th><th>Name</th><th>Gender</th>
                    <th>Dept</th><th>Time</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patients as $p)
                <tr>
                    <td class="qno">{{ $p->queue_no }}</td>
                    <td>{{ $p->full_name ?: '—' }}</td>
                    <td>{{ $p->gender }}</td>
                    <td><span class="badge b-dept">{{ $p->department->code }}</span></td>
                    <td style="color:var(--muted);font-size:.82rem;">{{ $p->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        @php
                            $sc = match($p->status->name) {
                                'Waiting'     => 'b-wait',
                                'Served'      => 'b-done',
                                'In Progress' => 'b-prog',
                                default       => 'b-cancel',
                            };
                        @endphp
                        <div class="dropdown">
                            <span class="badge {{ $sc }} dropdown-toggle" role="button"
                                  data-bs-toggle="dropdown">{{ $p->status->name }}</span>
                            <ul class="dropdown-menu">
                                @foreach(\App\Models\Status::all() as $s)
                                <li>
                                    <form method="POST" action="{{ route('patients.status', $p) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status_id" value="{{ $s->id }}"/>
                                        <button class="dropdown-item">{{ $s->name }}</button>
                                    </form>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('patients.edit', $p) }}" class="btn-action btn-edit" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('patients.destroy', $p) }}"
                                  onsubmit="return confirm('Delete this patient record?')">
                                @csrf @method('DELETE')
                                <button class="btn-action btn-del"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        <div class="pagination">{{ $patients->links() }}</div>
        @endif
    </div>
</div>
@endsection
