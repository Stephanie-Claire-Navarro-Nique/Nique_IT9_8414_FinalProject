<?php
namespace App\Http\Controllers;

use App\Models\ArchivePatient;
use App\Models\Patient;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller {

    public function index(Request $request) {

        // ── 1. Period ─────────────────────────────────────────────────────
        $period = $request->input('period', 'daily');

        [$dateFrom, $dateTo] = match ($period) {
            'weekly'  => [
                now()->startOfWeek()->toDateString(),
                now()->endOfWeek()->toDateString(),
            ],
            'monthly' => [
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString(),
            ],
            'yearly'  => [
                now()->startOfYear()->toDateString(),
                now()->endOfYear()->toDateString(),
            ],
            'custom'  => [
                $request->input('date_from', now()->toDateString()),
                $request->input('date_to',   now()->toDateString()),
            ],
            default   => [now()->toDateString(), now()->toDateString()], // daily
        };

        $periodLabel = match ($period) {
            'weekly'  => 'Weekly Report (' . Carbon::parse($dateFrom)->format('M j') . ' – ' . Carbon::parse($dateTo)->format('M j, Y') . ')',
            'monthly' => 'Monthly Report – ' . now()->format('F Y'),
            'yearly'  => 'Yearly Report – ' . now()->format('Y'),
            'custom'  => 'Custom Report (' . Carbon::parse($dateFrom)->format('M j, Y') . ' – ' . Carbon::parse($dateTo)->format('M j, Y') . ')',
            default   => 'Daily Report – ' . Carbon::parse($dateFrom)->format('F j, Y'),
        };

        // ── 2. Department filter ──────────────────────────────────────────
        $depts   = Department::all();
        $deptId  = (int) $request->input('dept_id', 0);
        $selDept = $deptId ? $depts->firstWhere('id', $deptId) : null;

        // ── 3. Department breakdown (from archive_patient) ────────────────
        $deptStats = ArchivePatient::with('department')
            ->select(
                'dept_id',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status_id = 3 THEN 1 ELSE 0 END) as served'),
                DB::raw('SUM(CASE WHEN status_id = 4 THEN 1 ELSE 0 END) as cancelled'),
                DB::raw('SUM(CASE WHEN served_at IS NOT NULL THEN 1 ELSE 0 END) as by_staff'),
                DB::raw('SUM(CASE WHEN served_at IS NULL THEN 1 ELSE 0 END) as by_patient')
            )
            ->whereBetween(DB::raw('DATE(created_at)'), [$dateFrom, $dateTo])
            ->when($deptId, fn($q) => $q->where('dept_id', $deptId))
            ->groupBy('dept_id')
            ->get();

        // ── 4. Grand totals ───────────────────────────────────────────────
        $totals = (object) [
            'grand_total'     => $deptStats->sum('total'),
            'grand_served'    => $deptStats->sum('served'),
            'grand_cancelled' => $deptStats->sum('cancelled'),
        ];

        // ── 5. Daily trend ────────────────────────────────────────────────
        $dailyTrend = ArchivePatient::select(
                DB::raw('DATE(created_at) as day'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status_id = 3 THEN 1 ELSE 0 END) as served'),
                DB::raw('SUM(CASE WHEN status_id = 4 THEN 1 ELSE 0 END) as cancelled')
            )
            ->whereBetween(DB::raw('DATE(created_at)'), [$dateFrom, $dateTo])
            ->when($deptId, fn($q) => $q->where('dept_id', $deptId))
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // ── 6. Today's live queue counts ──────────────────────────────────
        $liveAll = Patient::when($deptId, fn($q) => $q->where('dept_id', $deptId))->get();

        $live = (object) [
            'total'       => $liveAll->count(),
            'waiting'     => $liveAll->where('status_id', 1)->count(),
            'in_progress' => $liveAll->where('status_id', 2)->count(),
            'served'      => $liveAll->where('status_id', 3)->count(),
            'cancelled'   => $liveAll->where('status_id', 4)->count(),
        ];

        // ── 7. Admin user ─────────────────────────────────────────────────
        $user = Auth::guard('admin')->user();

        return view('report.index', compact(
            'period', 'dateFrom', 'dateTo', 'periodLabel',
            'depts', 'deptId', 'selDept',
            'deptStats', 'totals', 'dailyTrend',
            'live', 'user'
        ));
    }
}
