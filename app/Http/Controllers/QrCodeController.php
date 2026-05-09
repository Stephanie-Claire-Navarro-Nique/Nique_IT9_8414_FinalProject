<?php
namespace App\Http\Controllers;

use App\Models\DeptQrToken;
use App\Models\Department;
use App\Models\Patient;
use App\Models\QueueCounter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QrCodeController extends Controller {

    private function getQrBaseUrl(Request $request): string {
        $host   = $request->getHost();
        $scheme = $request->getScheme();
        $port   = $request->getPort();

        $isLocal = in_array(strtolower($host), ['localhost', '127.0.0.1', '::1'], true);

        if ($isLocal) {
            $lanIp = env('LAN_IP', '');
            if ($lanIp) {
                $portSuffix = ($port && !in_array((int)$port, [80, 443], true))
                    ? ":$port" : '';
                $host = $lanIp . $portSuffix;
            }
        }

        return "$scheme://$host";
    }

    public function index(Request $request) {
        $tokens  = DeptQrToken::with('department')->get();
        $baseUrl = $this->getQrBaseUrl($request);
        return view('qr-codes.index', compact('tokens', 'baseUrl'));
    }

    public function showRegistration(Request $request, string $token) {
        $qr   = DeptQrToken::where('token', $token)->firstOrFail();
        $dept = $qr->department;
        return view('qr-codes.register', compact('dept', 'token'));
    }

    public function storeRegistration(Request $request, string $token) {
        $qr   = DeptQrToken::where('token', $token)->firstOrFail();
        $dept = $qr->department;

        $request->validate([
            'fname'  => ['nullable', 'regex:/^[\p{L}\s]{2,}$/u'],
            'mname'  => ['nullable', 'regex:/^[\p{L}\s]{2,}$/u'],
            'lname'  => ['nullable', 'regex:/^[\p{L}\s]{2,}$/u'],
            'gender' => ['required', 'in:Male,Female,Other'],
        ]);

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

        $patient = Patient::create([
            'dept_id'        => $dept->id,
            'status_id'      => 1,
            'queue_count_id' => $qc->id,
            'queue_no'       => $queueNo,
            'fname'          => $request->fname ?: null,
            'mname'          => $request->mname ?: null,
            'lname'          => $request->lname ?: null,
            'gender'         => $request->gender,
        ]);

        return redirect()->route('qr.patient_view', [
            'id'    => $patient->id,
            'token' => $token,
        ]);
    }

    public function patientView(Request $request, int $id) {
        $token = $request->query('token', '');

        $qr = DeptQrToken::where('token', $token)->first();
        if (!$qr) abort(403, 'Invalid or expired QR access.');

        $patient = Patient::with(['department', 'status'])->findOrFail($id);

        $currentNo = Patient::where('dept_id', $patient->dept_id)
            ->where('status_id', 2)
            ->orderByDesc('updated_at')
            ->value('queue_no') ?? '—';

        $aheadCount = Patient::where('dept_id', $patient->dept_id)
            ->where('status_id', 1)
            ->where('id', '<', $patient->id)
            ->count();

        return view('qr-codes.patient-view', compact('patient', 'currentNo', 'token', 'aheadCount'));
    }
}
