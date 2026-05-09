@extends('layouts.app')
@section('title', 'General Report – TendeRushQ')
@push('styles')
<style>
.screen-only{}
@media print{
  .screen-only{display:none!important;}
  body{background:#fff!important;color:#000!important;font-size:11pt;}
  .report-page{box-shadow:none!important;border:none!important;padding:18mm 20mm!important;}
  .stat-box{border:1.5px solid #ccc!important;background:#fff!important;color:#000!important;}
  .stat-box .s-num{color:#000!important;}
  table th{background:#333!important;color:#fff!important;-webkit-print-color-adjust:exact;print-color-adjust:exact;}
  .dept-header{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
  .trend-badge{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
}
.report-shell{max-width:900px;margin:0 auto;padding:32px 20px 60px;}
.report-page{background:#fff;color:#1a1a2e;border-radius:16px;box-shadow:0 4px 30px rgba(0,0,0,.12);padding:48px 52px 52px;margin-bottom:28px;}
body.dark .report-page{background:#1e1730;color:#e8e0f5;}
.rpt-header{display:flex;align-items:flex-start;justify-content:space-between;border-bottom:3px solid #6c3da8;padding-bottom:20px;margin-bottom:28px;gap:16px;flex-wrap:wrap;}
.rpt-brand{font-size:1.8rem;font-weight:900;color:#6c3da8;letter-spacing:-1px;}
.rpt-brand em{font-style:normal;color:#c060e0;}
.rpt-meta{text-align:right;font-size:.78rem;color:#666;line-height:1.7;}
.rpt-title{font-size:1.35rem;font-weight:800;margin-bottom:4px;color:#1a1a2e;}
.rpt-sub{font-size:.85rem;color:#888;margin-bottom:28px;}
.stats-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:14px;margin-bottom:32px;}
.stat-box{border-radius:12px;padding:18px 14px;text-align:center;border:1.5px solid #e5dff5;background:#f8f4ff;}
.stat-box .s-num{font-size:2rem;font-weight:900;line-height:1;color:#6c3da8;}
.stat-box .s-lbl{font-size:.72rem;color:#888;text-transform:uppercase;letter-spacing:.8px;margin-top:5px;}
.stat-box.green .s-num{color:#1a7a40;} .stat-box.red .s-num{color:#c0304a;} .stat-box.blue .s-num{color:#1a5fa8;} .stat-box.orange .s-num{color:#c07010;}
.sec-title{font-size:1rem;font-weight:700;color:#6c3da8;border-left:4px solid #6c3da8;padding-left:10px;margin:28px 0 14px;}
.rpt-table{width:100%;border-collapse:collapse;font-size:.84rem;margin-bottom:8px;}
.rpt-table th{background:#3a1a5e;color:#fff;padding:9px 12px;text-align:left;font-weight:600;font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;}
.rpt-table td{padding:9px 12px;border-bottom:1px solid #ede8f8;}
.rpt-table tbody tr:hover{background:#f3eeff;}
.rpt-table tfoot td{font-weight:700;background:#f3eeff;border-top:2px solid #6c3da8;}
.dept-header{padding:6px 12px;border-radius:8px;display:inline-block;font-weight:700;font-size:.82rem;color:#fff;-webkit-print-color-adjust:exact;print-color-adjust:exact;}
.trend-badge{display:inline-block;padding:2px 8px;border-radius:50px;font-size:.72rem;font-weight:700;-webkit-print-color-adjust:exact;print-color-adjust:exact;}
.tb-good{background:#d4f5e2;color:#155724;} .tb-warn{background:#fff3cd;color:#856404;} .tb-neutral{background:#e8e0f8;color:#4a2e80;}
.rpt-footer{border-top:1.5px solid #ede8f8;margin-top:40px;padding-top:16px;font-size:.72rem;color:#aaa;display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;}
.filter-bar{background:var(--card);border-radius:16px;padding:20px 24px;margin-bottom:24px;box-shadow:0 2px 12px #0001;display:flex;flex-wrap:wrap;align-items:flex-end;gap:14px;}
.filter-bar label{font-size:.78rem;color:var(--muted);margin-bottom:5px;display:block;font-weight:600;}
.filter-bar select,.filter-bar input[type=date]{padding:9px 13px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);font-size:.85rem;min-width:130px;}
.btn-filter{background:linear-gradient(135deg,#7c3aed,#9f1ed6);color:#fff;border:none;border-radius:10px;padding:10px 22px;font-weight:700;font-size:.88rem;cursor:pointer;transition:.2s;display:inline-flex;align-items:center;gap:7px;}
.btn-filter:hover{opacity:.88;transform:translateY(-1px);}
.btn-print{background:linear-gradient(135deg,#1a5fa8,#0e3c78);color:#fff;border:none;border-radius:10px;padding:10px 22px;font-weight:700;font-size:.88rem;cursor:pointer;transition:.2s;display:inline-flex;align-items:center;gap:7px;text-decoration:none;}
.btn-print:hover{opacity:.88;transform:translateY(-1px);color:#fff;}
.live-dot{width:8px;height:8px;border-radius:50%;background:#2ecc71;display:inline-block;animation:pulse 1.4s infinite;}
@keyframes pulse{0%,100%{opacity:1;}50%{opacity:.3;}}
.sig-row{display:grid;grid-template-columns:1fr 1fr 1fr;gap:32px;margin-top:40px;}
.sig-block{text-align:center;}
.sig-line{border-top:1.5px solid #6c3da8;margin-bottom:6px;}
.sig-label{font-size:.72rem;color:#888;}
.sig-name{font-size:.82rem;font-weight:700;color:#3a1a5e;}
</style>
@endpush
@section('content')

<div class="screen-only">
    <div class="greeting" style="margin-bottom:18px;">
        <h2><i class="fa-solid fa-file-lines"></i> General Report</h2>
        <p>Queue statistics across all departments — printable &amp; PDF-ready.</p>
    </div>
    <div class="filter-bar">
        <form method="GET" action="{{ route('report.index') }}" id="report-filter-form" class="d-flex flex-wrap align-items-end gap-3" style="width:100%;">
            <div>
                <label>Report Period</label>
                <select name="period" onchange="this.form.submit()">
                    <option value="daily"   {{ $period==='daily'  ?'selected':'' }}>Daily</option>
                    <option value="weekly"  {{ $period==='weekly' ?'selected':'' }}>Weekly</option>
                    <option value="monthly" {{ $period==='monthly'?'selected':'' }}>Monthly</option>
                    <option value="yearly"  {{ $period==='yearly' ?'selected':'' }}>Yearly</option>
                    <option value="custom"  {{ $period==='custom' ?'selected':'' }}>Custom Range</option>
                </select>
            </div>
            @if($period === 'custom')
            <div>
                <label>Date From</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" onchange="this.form.submit()"/>
            </div>
            <div>
                <label>Date To</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" onchange="this.form.submit()"/>
            </div>
            @endif
            <div>
                <label>Department</label>
                <select name="dept_id" onchange="this.form.submit()">
                    <option value="0">All Departments</option>
                    @foreach($depts as $d)
                    <option value="{{ $d->id }}" {{ $deptId===$d->id?'selected':'' }}>{{ $d->code }} – {{ $d->label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" class="btn-print ms-auto" onclick="window.print()">
                <i class="fa-solid fa-print"></i> Print / Save PDF
            </button>
        </form>
    </div>
</div>

<div class="report-shell">
<div class="report-page">
    <div class="rpt-header">
        <div>
            <div class="rpt-brand">Tende<em>RushQ</em></div>
            <div style="font-size:.78rem;color:#888;margin-top:2px;">Hospital Queue Management System</div>
        </div>
        <div class="rpt-meta">
            <strong>GENERAL REPORT</strong><br/>
            Generated: {{ now()->format('F j, Y  h:i A') }}<br/>
            Prepared by: {{ $user->full_name }} (Admin)<br/>
            Department: {{ $selDept ? $selDept->code.' – '.$selDept->label : 'All Departments' }}<br/>
            Period: {{ \Carbon\Carbon::parse($dateFrom)->format('M j, Y') }} – {{ \Carbon\Carbon::parse($dateTo)->format('M j, Y') }}
        </div>
    </div>

    <div class="rpt-title">{{ $periodLabel }}</div>
    <div class="rpt-sub"><i class="fa-solid fa-circle-info fa-xs"></i> Data pulled from archived transactions. Today's live data is shown separately below.</div>

    <div class="sec-title"><i class="fa-solid fa-chart-bar fa-xs"></i> Summary Overview</div>
    @php $rate = $totals->grand_total > 0 ? round(($totals->grand_served / $totals->grand_total) * 100, 1) : 0; @endphp
    <div class="stats-row">
        <div class="stat-box"><div class="s-num">{{ number_format($totals->grand_total) }}</div><div class="s-lbl">Total Queues</div></div>
        <div class="stat-box green"><div class="s-num">{{ number_format($totals->grand_served) }}</div><div class="s-lbl">Served</div></div>
        <div class="stat-box red"><div class="s-num">{{ number_format($totals->grand_cancelled) }}</div><div class="s-lbl">Cancelled</div></div>
        <div class="stat-box blue"><div class="s-num">{{ $rate }}%</div><div class="s-lbl">Service Rate</div></div>
        <div class="stat-box orange"><div class="s-num">{{ $dailyTrend->count() }}</div><div class="s-lbl">Active Days</div></div>
    </div>

    <div class="sec-title"><i class="fa-solid fa-building-user fa-xs"></i> Department Breakdown</div>
    @php $deptColors=['ER'=>'#c0304a','OPD'=>'#1a5fa8','Pedia'=>'#1a7a40']; @endphp
    @if($deptStats->isEmpty())
        <p style="color:var(--muted);font-size:.85rem;padding:16px 0;">No archived records found for the selected period.</p>
    @else
    <table class="rpt-table">
        <thead><tr><th>Department</th><th style="text-align:center;">Total</th><th style="text-align:center;">Served</th><th style="text-align:center;">Cancelled</th><th style="text-align:center;">Service Rate</th><th style="text-align:center;">By Staff</th><th style="text-align:center;">Self-Reg</th></tr></thead>
        <tbody>
        @foreach($deptStats as $ds)
        @php $dc=$deptColors[$ds->department->code]??'#6c3da8'; $sr=$ds->total>0?round(($ds->served/$ds->total)*100,1):0; @endphp
        <tr>
            <td><span class="dept-header" style="background:{{ $dc }};">{{ $ds->department->code }}</span> <span style="font-size:.78rem;color:#888;margin-left:6px;">{{ $ds->department->label }}</span></td>
            <td style="text-align:center;font-weight:700;">{{ number_format($ds->total) }}</td>
            <td style="text-align:center;color:#1a7a40;font-weight:600;">{{ number_format($ds->served) }}</td>
            <td style="text-align:center;color:#c0304a;">{{ number_format($ds->cancelled) }}</td>
            <td style="text-align:center;"><span class="trend-badge {{ $sr>=80?'tb-good':($sr>=50?'tb-warn':'tb-neutral') }}">{{ $sr }}%</span></td>
            <td style="text-align:center;">{{ number_format($ds->by_staff) }}</td>
            <td style="text-align:center;">{{ number_format($ds->by_patient) }}</td>
        </tr>
        @endforeach
        </tbody>
        <tfoot><tr><td><strong>TOTAL</strong></td><td style="text-align:center;">{{ number_format($totals->grand_total) }}</td><td style="text-align:center;color:#1a7a40;">{{ number_format($totals->grand_served) }}</td><td style="text-align:center;color:#c0304a;">{{ number_format($totals->grand_cancelled) }}</td><td style="text-align:center;">{{ $rate }}%</td><td style="text-align:center;">–</td><td style="text-align:center;">–</td></tr></tfoot>
    </table>
    @endif

    @if($dailyTrend->isNotEmpty())
    <div class="sec-title" style="margin-top:32px;"><i class="fa-solid fa-calendar-days fa-xs"></i> Daily Transaction Log</div>
    <table class="rpt-table">
        <thead><tr><th>Date</th><th style="text-align:center;">Total</th><th style="text-align:center;">Served</th><th style="text-align:center;">Cancelled</th><th style="text-align:center;">Rate</th><th>Performance</th></tr></thead>
        <tbody>
        @foreach($dailyTrend as $day)
        @php $dr=$day->total>0?round(($day->served/$day->total)*100,1):0; @endphp
        <tr>
            <td style="font-weight:600;">{{ \Carbon\Carbon::parse($day->day)->format('D, M j, Y') }}</td>
            <td style="text-align:center;font-weight:700;">{{ number_format($day->total) }}</td>
            <td style="text-align:center;color:#1a7a40;">{{ number_format($day->served) }}</td>
            <td style="text-align:center;color:#c0304a;">{{ number_format($day->cancelled) }}</td>
            <td style="text-align:center;">{{ $dr }}%</td>
            <td><div style="background:#e8e0f8;border-radius:50px;height:8px;width:120px;overflow:hidden;"><div style="background:{{ $dr>=80?'#1a7a40':($dr>=50?'#c07010':'#c0304a') }};height:100%;width:{{ $dr }}%;border-radius:50px;-webkit-print-color-adjust:exact;print-color-adjust:exact;"></div></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @endif

    <div class="sec-title" style="margin-top:32px;"><span class="live-dot screen-only"></span> <i class="fa-solid fa-bolt fa-xs"></i> Today's Live Queue Status</div>
    <div class="stats-row">
        <div class="stat-box"><div class="s-num">{{ $live->total ?? 0 }}</div><div class="s-lbl">Live Total</div></div>
        <div class="stat-box orange"><div class="s-num">{{ $live->waiting ?? 0 }}</div><div class="s-lbl">Waiting</div></div>
        <div class="stat-box blue"><div class="s-num">{{ $live->in_progress ?? 0 }}</div><div class="s-lbl">In Progress</div></div>
        <div class="stat-box green"><div class="s-num">{{ $live->served ?? 0 }}</div><div class="s-lbl">Served</div></div>
        <div class="stat-box red"><div class="s-num">{{ $live->cancelled ?? 0 }}</div><div class="s-lbl">Cancelled</div></div>
    </div>

    <div class="sig-row">
        <div class="sig-block"><div style="height:40px;"></div><div class="sig-line"></div><div class="sig-name">Prepared by</div><div class="sig-label">{{ $user->full_name }} – Admin</div></div>
        <div class="sig-block"><div style="height:40px;"></div><div class="sig-line"></div><div class="sig-name">Reviewed by</div><div class="sig-label">Department Head / Supervisor</div></div>
        <div class="sig-block"><div style="height:40px;"></div><div class="sig-line"></div><div class="sig-name">Approved by</div><div class="sig-label">Hospital Administrator</div></div>
    </div>

    <div class="rpt-footer">
        <span>TendeRushQ – Hospital Queue Management System &copy; {{ date('Y') }}</span>
        <span>Report generated on {{ now()->format('F j, Y  h:i A') }}</span>
    </div>
</div>
</div>
@endsection
