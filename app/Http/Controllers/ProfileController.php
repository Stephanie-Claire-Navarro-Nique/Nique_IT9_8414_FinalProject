<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller {

    public function edit() {
        $user = Auth::guard('admin')->user() ?? Auth::guard('staff')->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request) {
        $isAdmin = Auth::guard('admin')->check();
        $guard   = $isAdmin ? 'admin' : 'staff';
        $user    = Auth::guard($guard)->user();

        $request->validate([
            'fname' => ['required', 'regex:/^[\p{L}\s]{2,}$/u'],
            'mname' => ['nullable', 'regex:/^[\p{L}\s]{2,}$/u'],
            'lname' => ['required', 'regex:/^[\p{L}\s]{2,}$/u'],
            'email' => ['required', 'email'],
        ]);

        $data = [
            'fname' => $request->fname,
            'mname' => $request->mname ?: null,
            'lname' => $request->lname,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return redirect()->route('profile.edit')->with('success', 'Profile updated.');
    }

    public function destroy(Request $request) {
        // Admin accounts can never be deleted through the profile page.
        // Staff accounts are deleted by the admin via the Staff management page (StaffController@destroy).
        if (Auth::guard('admin')->check()) {
            abort(403, 'Admin accounts cannot be deleted.');
        }

        $user = Auth::guard('staff')->user();

        Auth::guard('staff')->logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Account deleted.');
    }
}
