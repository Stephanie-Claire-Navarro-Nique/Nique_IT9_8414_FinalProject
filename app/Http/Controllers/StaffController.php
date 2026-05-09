<?php
namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller {

    public function index(Request $request) {
        $search = $request->input('q', '');

        $query = Staff::with('department');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('fname', 'like', "%$search%")
                  ->orWhere('lname', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }
        // Order by id ASC so the # column is sequential and never jumbled
        $staff = $query->orderBy('id', 'asc')->paginate(20)->withQueryString();

        return view('staff.index', compact('staff', 'search'));
    }

    public function create() {
        $departments = Department::all();
        return view('staff.create', compact('departments'));
    }

    public function store(Request $request) {
        $request->validate([
            'fname'   => ['required', 'regex:/^[\p{L}\s]{2,}$/u'],
            'mname'   => ['nullable', 'regex:/^[\p{L}\s]{2,}$/u'],
            'lname'   => ['required', 'regex:/^[\p{L}\s]{2,}$/u'],
            'email'   => ['required', 'email', 'unique:staff,email'],
            'gender'  => ['required', 'in:Male,Female,Other'],
            'dept_id' => ['required', 'exists:department,id'],
            'password'=> ['required', 'min:6'],
        ]);

        Staff::create([
            'fname'    => $request->fname,
            'mname'    => $request->mname ?: null,
            'lname'    => $request->lname,
            'email'    => $request->email,
            'gender'   => $request->gender,
            'dept_id'  => $request->dept_id,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('staff.index')->with('success', 'Staff created.');
    }

    public function edit(Staff $staff) {
        $departments = Department::all();
        return view('staff.edit', compact('staff', 'departments'));
    }

    public function update(Request $request, Staff $staff) {
        $request->validate([
            'fname'   => ['required', 'regex:/^[\p{L}\s]{2,}$/u'],
            'mname'   => ['nullable', 'regex:/^[\p{L}\s]{2,}$/u'],
            'lname'   => ['required', 'regex:/^[\p{L}\s]{2,}$/u'],
            'email'   => ['required', 'email', 'unique:staff,email,' . $staff->id],
            'gender'  => ['required', 'in:Male,Female,Other'],
            'dept_id' => ['required', 'exists:department,id'],
        ]);

        $data = [
            'fname'   => $request->fname,
            'mname'   => $request->mname ?: null,
            'lname'   => $request->lname,
            'email'   => $request->email,
            'gender'  => $request->gender,
            'dept_id' => $request->dept_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $staff->update($data);
        return redirect()->route('staff.index')->with('success', 'Staff updated.');
    }

    public function destroy(Staff $staff) {
        $staff->delete();
        return redirect()->route('staff.index')->with('success', 'Staff removed.');
    }
}
