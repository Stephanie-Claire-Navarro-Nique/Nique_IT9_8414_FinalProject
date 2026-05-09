<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthenticatedSessionController extends Controller {

    public function create() {
        return view('auth.login');
    }

    public function store(Request $request) {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Try admin first
        $admin = Admin::where('email', $request->email)->first();
        if ($admin && Hash::check($request->password, $admin->password)) {
            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        // Try staff
        $staff = Staff::where('email', $request->email)->first();
        if ($staff && Hash::check($request->password, $staff->password)) {
            if (!$staff->dept_id) {
                return back()->withErrors(['email' => 'No department assigned to your account.']);
            }
            Auth::guard('staff')->login($staff);
            $request->session()->regenerate();
            return redirect()->route('staff.queue');
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }

    public function destroy(Request $request) {
        Auth::guard('admin')->logout();
        Auth::guard('staff')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}