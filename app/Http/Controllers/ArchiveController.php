<?php
namespace App\Http\Controllers;

use App\Models\ArchivePatient;
use App\Models\Department;
use Illuminate\Http\Request;

class ArchiveController extends Controller {

    public function index(Request $request) {
        $departments  = Department::all();
        $depts        = $departments;
        $search       = $request->input('q', '');
        $statusFilter = $request->input('status', '');
        $deptFilter   = $request->input('dept', '');   // ← was missing
        $dateFilter   = $request->input('date', '');

        // Build distinct dates list for the filter dropdown
        $dates = ArchivePatient::selectRaw('DATE(created_at) as d')
            ->orderByDesc('d')
            ->distinct()
            ->pluck('d');

        $query = ArchivePatient::with(['department', 'status']);

        // Filter by department code (matches the view's `dept` param)
        if ($deptFilter) {
            $query->whereHas('department', fn($q) => $q->where('code', $deptFilter));
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('queue_no', 'like', "%$search%")
                  ->orWhere('fname',    'like', "%$search%")
                  ->orWhere('lname',    'like', "%$search%");
            });
        }
        if ($statusFilter) {
            $query->whereHas('status', fn($q) => $q->where('name', $statusFilter));
        }
        if ($dateFilter) {
            $query->whereDate('created_at', $dateFilter);
        }

        $records    = $query->orderByDesc('created_at')->paginate(30)->withQueryString();
        $totalCount = ArchivePatient::count();

        return view('archive.index', compact(
            'records', 'departments', 'depts', 'totalCount',
            'search', 'statusFilter', 'deptFilter', 'dateFilter', 'dates'
        ));
    }

    public function destroy(Request $request) {
        $request->validate(['archive_id' => 'required|exists:archive_patient,id']);
        ArchivePatient::findOrFail($request->archive_id)->delete();
        return redirect()->route('archive.index')->with('success', 'Record deleted.');
    }

    public function destroyAll() {
        ArchivePatient::truncate();
        return redirect()->route('archive.index')->with('success', 'All archive records deleted.');
    }
}
