<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Department;
use App\Models\QueueCounter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller {

    public function index(Request $request) {
        $depts      = Department::all();
        $search     = $request->input('q', '');
        $deptFilter = $request->input('dept', '');

        $query = Patient::with(['department', 'status'])->orderBy('created_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('queue_no', 'like', "%$search%")
                  ->orWhere('fname', 'like', "%$search%")
                  ->orWhere('lname', 'like', "%$search%");
            });
        }
        if ($deptFilter) {
            $query->whereHas('department', fn($q) => $q->where('code', $deptFilter));
        }

        $patients = $query->paginate(20)->withQueryString();

        return view('patients.index', compact('patients', 'depts', 'search', 'deptFilter'));
    }

    public function create() {
        $departments = Department::all();
        return view('patients.create', compact('departments'));
    }

    public function store(Request $request) {
        $request->validate([
            'fname'   => ['nullable', 'regex:/^[\p{L}\s]{2,}$/u'],
            'mname'   => ['nullable', 'regex:/^[\p{L}\s]{2,}$/u'],
            'lname'   => ['nullable', 'regex:/^[\p{L}\s]{2,}$/u'],
            'gender'  => ['required', 'in:Male,Female,Other'],
            'dept_id' => ['required', 'exists:department,id'],
        ]);

        $dept = Department::findOrFail($request->dept_id);

        // Reset counter if new day
        DB::statement("
            UPDATE queue_counter SET counter = 0, last_reset = CURDATE()
            WHERE dept_id = ? AND last_reset < CURDATE()
        ", [$dept->id]);

        // Increment counter
        DB::statement("
            INSERT INTO queue_counter (dept_id, counter, last_reset)
            VALUES (?, 1, CURDATE())
            ON DUPLICATE KEY UPDATE counter = counter + 1
        ", [$dept->id]);

        $qc      = QueueCounter::where('dept_id', $dept->id)->firstOrFail();
        $queueNo = strtoupper($dept->code) . '-' . str_pad($qc->counter, 3, '0', STR_PAD_LEFT);

        Patient::create([
            'dept_id'        => $dept->id,
            'status_id'      => 1,
            'queue_count_id' => $qc->id,
            'queue_no'       => $queueNo,
            'fname'          => $request->fname ?: null,
            'mname'          => $request->mname ?: null,
            'lname'          => $request->lname ?: null,
            'gender'         => $request->gender,
        ]);

        // Redirect staff back to queue, admin to patients list
        if (Auth::guard('staff')->check()) {
            return redirect()->route('staff.queue')->with('success', 'Patient registered.');
        }
        return redirect()->route('patients.index')->with('success', 'Patient registered.');
    }

    public function edit(Patient $patient) {
        $departments = Department::all();
        $statuses    = DB::table('status')->get();
        return view('patients.edit', compact('patient', 'departments', 'statuses'));
    }

    public function update(Request $request, Patient $patient) {
        $request->validate([
            'fname'     => ['nullable', 'regex:/^[\p{L}\s]{2,}$/u'],
            'mname'     => ['nullable', 'regex:/^[\p{L}\s]{2,}$/u'],
            'lname'     => ['nullable', 'regex:/^[\p{L}\s]{2,}$/u'],
            'gender'    => ['required', 'in:Male,Female,Other'],
            'status_id' => ['required', 'exists:status,id'],
        ]);

        $patient->update([
            'fname'     => $request->fname ?: null,
            'mname'     => $request->mname ?: null,
            'lname'     => $request->lname ?: null,
            'gender'    => $request->gender,
            'status_id' => $request->status_id,
        ]);

        return redirect()->route('patients.index')->with('success', 'Patient updated.');
    }

    public function destroy(Patient $patient) {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient removed.');
    }

    // ── Queue actions (called by staff via routes) ─────────────────────────

    public function next(Request $request) {
        $staff = Auth::guard('staff')->user();

        if ($staff) {
            $deptId = $staff->dept_id;
        } else {
            // Admin calling next for a specific dept
            $deptId = $request->input('dept_id');
        }

        if (!$deptId) {
            return back()->with('error', 'No department specified.');
        }

        // Move current In Progress → Served
        Patient::where('dept_id', $deptId)
            ->where('status_id', 2)
            ->update(['status_id' => 3]);

        // Move next Waiting → In Progress
        $next = Patient::where('dept_id', $deptId)
            ->where('status_id', 1)
            ->orderBy('created_at')
            ->first();

        if ($next) {
            $next->update(['status_id' => 2]);
        }

        $redirect = Auth::guard('staff')->check() ? 'staff.queue' : 'patients.index';
        return redirect()->route($redirect)->with('success', 'Next patient called.');
    }

    public function skip(Request $request, Patient $patient) {
        $patient->update(['status_id' => 4]); // Cancelled

        $redirect = Auth::guard('staff')->check() ? 'staff.queue' : 'patients.index';
        return redirect()->route($redirect)->with('success', 'Patient skipped/cancelled.');
    }

    public function updateStatus(Request $request, Patient $patient) {
        $request->validate(['status_id' => ['required', 'exists:status,id']]);
        $patient->update(['status_id' => $request->status_id]);
        return redirect()->route('patients.index')->with('success', 'Status updated.');
    }
}
