@extends('layouts.app')
@section('title', 'Archive – TendeRushQ')
@section('content')

<div class="page-header">
    <h2 class="page-title mb-0"><i class="fa-solid fa-box-archive"></i> Archive</h2>
    @if($totalCount > 0)
    <form method="POST" action="{{ route('archive.destroyAll') }}"
          onsubmit="return confirm('Delete ALL archive records permanently?');">
        @csrf
        <button type="submit" class="btn-danger-full" style="max-width:180px;font-size:.82rem;padding:8px 16px;">
            <i class="fa-solid fa-trash"></i> Delete All Records
        </button>
    </form>
    @endif
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('archive.index') }}" class="panel" style="margin-bottom:20px;">
    <div class="panel-head"><h3><i class="fa-solid fa-filter"></i> Filter Records</h3></div>
    <div class="panel-body p24">
        <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
            <div style="flex:1;min-width:160px;">
                <label style="font-size:.75rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;">Search</label>
                <input type="text" name="q" placeholder="Queue # or Name" value="{{ $search }}"
                    style="width:100%;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);margin-top:4px;"/>
            </div>
            <div style="flex:1;min-width:140px;">
                <label style="font-size:.75rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;">Department</label>
                <select name="dept" style="width:100%;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);margin-top:4px;">
                    <option value="">All</option>
                    @foreach($depts as $d)
                    <option value="{{ $d->code }}" {{ $deptFilter===$d->code ? 'selected' : '' }}>{{ $d->code }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:1;min-width:140px;">
                <label style="font-size:.75rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;">Status</label>
                <select name="status" style="width:100%;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);margin-top:4px;">
                    <option value="">All</option>
                    <option value="Served"    {{ $statusFilter==='Served'    ? 'selected' : '' }}>Served</option>
                    <option value="Cancelled" {{ $statusFilter==='Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div style="flex:1;min-width:160px;">
                <label style="font-size:.75rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;">Date</label>
                <select name="date" style="width:100%;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);margin-top:4px;">
                    <option value="">All Dates</option>
                    @foreach($dates as $dt)
                    <option value="{{ $dt }}" {{ $dateFilter===$dt ? 'selected' : '' }}>{{ $dt }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn-search"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
                <a href="{{ route('archive.index') }}" class="btn-cancel">Clear</a>
            </div>
        </div>
    </div>
</form>

<div class="panel">
    <div class="panel-head">
        <h3><i class="fa-solid fa-table-list"></i> Archived Records</h3>
        <span style="font-size:.8rem;color:var(--muted);">{{ $records->total() }} record(s)</span>
    </div>
    <div class="panel-body p0">
        @if($records->isEmpty())
            <p class="no-data"><i class="fa-solid fa-box-archive" style="font-size:2rem;display:block;margin-bottom:10px;opacity:.4;"></i>No archived records found.</p>
        @else

        {{-- Scrollable table container --}}
        <div style="max-height:480px;overflow-y:auto;border-radius:0 0 16px 16px;">
            <table style="width:100%;border-collapse:collapse;">
                <thead style="position:sticky;top:0;z-index:2;background:var(--card);">
                    <tr>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Queue #</th>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Name</th>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Gender</th>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Dept</th>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Final Status</th>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Archived On</th>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($records as $r)
                @php $sc = $r->final_status === 'Served' ? 'b-done' : 'b-cancel'; @endphp
                <tr style="border-bottom:1px solid var(--border);transition:background .15s;">
                    <td class="qno" style="padding:10px 14px;">{{ $r->queue_no }}</td>
                    <td style="padding:10px 14px;">{{ $r->full_name ?: '—' }}</td>
                    <td style="padding:10px 14px;font-size:.85rem;">{{ $r->gender }}</td>
                    <td style="padding:10px 14px;"><span class="badge b-dept">{{ $r->department->code }}</span></td>
                    <td style="padding:10px 14px;"><span class="badge {{ $sc }}">{{ $r->final_status }}</span></td>
                    <td style="padding:10px 14px;font-size:.8rem;color:var(--muted);">{{ $r->archived_at }}</td>
                    <td style="padding:10px 14px;">
                        <form method="POST" action="{{ route('archive.destroy') }}" style="display:inline;"
                              onsubmit="return confirm('Permanently delete this record?');">
                            @csrf
                            <input type="hidden" name="archive_id" value="{{ $r->id }}"/>
                            <button type="submit" class="btn-action btn-del" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{-- Scroll-based pagination info --}}
        @if($records->hasPages())
        <div style="padding:12px 20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;border-top:1px solid var(--border);">
            <span style="font-size:.8rem;color:var(--muted);">
                Showing {{ $records->firstItem() }}–{{ $records->lastItem() }} of {{ $records->total() }} records
            </span>
            <div style="display:flex;gap:6px;align-items:center;">
                @if($records->onFirstPage())
                    <span style="padding:6px 12px;border-radius:8px;border:1.5px solid var(--border);font-size:.82rem;color:var(--muted);cursor:not-allowed;">
                        <i class="fa-solid fa-chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $records->previousPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
                       style="padding:6px 12px;border-radius:8px;border:1.5px solid var(--border);font-size:.82rem;text-decoration:none;color:var(--text);background:var(--bg);">
                        <i class="fa-solid fa-chevron-left"></i>
                    </a>
                @endif

                <span style="font-size:.82rem;color:var(--muted);padding:0 6px;">
                    Page {{ $records->currentPage() }} of {{ $records->lastPage() }}
                </span>

                @if($records->hasMorePages())
                    <a href="{{ $records->nextPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
                       style="padding:6px 12px;border-radius:8px;border:1.5px solid var(--border);font-size:.82rem;text-decoration:none;color:var(--text);background:var(--bg);">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                @else
                    <span style="padding:6px 12px;border-radius:8px;border:1.5px solid var(--border);font-size:.82rem;color:var(--muted);cursor:not-allowed;">
                        <i class="fa-solid fa-chevron-right"></i>
                    </span>
                @endif
            </div>
        </div>
        @endif

        @endif
    </div>
</div>
@endsection