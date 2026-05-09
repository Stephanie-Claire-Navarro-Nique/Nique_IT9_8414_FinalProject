<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\DeptQrToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffQueueController extends Controller {

    public function index(Request $request) {
        $staff = Auth::guard('staff')->user();

        if (!$staff || !$staff->dept_id) {
            return redirect()->route('login')->with('error', 'No department assigned.');
        }

        $dept = $staff->department;

        $waiting = Patient::with('status')
            ->where('dept_id', $staff->dept_id)
            ->where('status_id', 1)
            ->orderBy('created_at')
            ->get();

        $serving = Patient::with('status')
            ->where('dept_id', $staff->dept_id)
            ->where('status_id', 2)
            ->orderByDesc('updated_at')
            ->first();

        // QR url for this department
        $qrToken = DeptQrToken::where('dept_id', $staff->dept_id)->first();
        $qrUrl   = null;
        $baseUrl = null;

        if ($qrToken) {
            $host   = $request->getHost();
            $scheme = $request->getScheme();
            $port   = $request->getPort();

            $isLocal = in_array(strtolower($host), ['localhost', '127.0.0.1', '::1'], true);
            if ($isLocal) {
                $lanIp = env('LAN_IP', '');
                if ($lanIp) {
                    $portSuffix = ($port && !in_array((int)$port, [80, 443], true)) ? ":$port" : '';
                    $host = $lanIp . $portSuffix;
                }
            }
            $baseUrl = "$scheme://$host";
            $qrUrl   = $baseUrl . route('qr.register', ['token' => $qrToken->token], false);
        }

        return view('staff.queue', compact('waiting', 'serving', 'dept', 'staff', 'qrUrl', 'baseUrl'));
    }
}
