<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\ArchivePatient;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller {

    public function index(Request $request) {
        $departments = Department::all();

        // Build per-dept queue map keyed by dept code for the blade
        $deptQueues = [];
        foreach ($departments as $dept) {
            $deptQueues[$dept->code] = Patient::with('status')
                ->where('dept_id', $dept->id)
                ->orderBy('created_at')
                ->get();
        }

        $waiting   = Patient::where('status_id', 1)->count();
        $inProg    = Patient::where('status_id', 2)->count();
        $served    = Patient::where('status_id', 3)->count();
        $cancelled = Patient::where('status_id', 4)->count();
        $total     = $waiting + $inProg + $served + $cancelled;

        // Search
        $searchResults = collect();
        $q    = $request->input('q', '');
        $dept = $request->input('dept', '');

        if ($q || $dept) {
            $query = Patient::with(['department', 'status']);
            if ($q) {
                $query->where(function($qb) use ($q) {
                    $qb->where('queue_no', 'like', "%$q%")
                       ->orWhere('fname', 'like', "%$q%")
                       ->orWhere('lname', 'like', "%$q%");
                });
            }
            if ($dept) {
                $query->whereHas('department', fn($qb) => $qb->where('code', $dept));
            }
            $searchResults = $query->orderBy('created_at')->get();
        }

        return view('dashboard', compact(
            'departments', 'deptQueues',
            'total', 'waiting', 'inProg', 'served', 'cancelled',
            'searchResults'
        ));
    }

    public function resetAll() {
        // Move Waiting/In Progress → Cancelled before archiving
        Patient::whereIn('status_id', [1, 2])->update(['status_id' => 4]);

        $patients = Patient::with(['department', 'status'])->get();

        foreach ($patients as $p) {
            ArchivePatient::create([
                'dept_id'   => $p->dept_id,
                'status_id' => $p->status_id,
                'queue_no'  => $p->queue_no,
                'fname'     => $p->fname,
                'mname'     => $p->mname,
                'lname'     => $p->lname,
                'gender'    => $p->gender,
                'served_at' => $p->status_id === 3 ? $p->updated_at : null,
            ]);
        }

        Patient::truncate();
        DB::table('queue_counter')->update([
            'counter'    => 0,
            'last_reset' => now()->toDateString(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Daily reset complete. All records archived.');
    }
}
