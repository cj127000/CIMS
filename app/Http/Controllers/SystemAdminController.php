<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SystemAdminController extends Controller
{
    // Departments
    public function departments()
    {
        $departments = Department::withCount('users', 'tickets')->get();
        return view('system.departments', compact('departments'));
    }

    public function createDepartment(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:departments,name']);
        Department::create($request->only('name', 'description'));
        return back()->with('success', 'Department created.');
    }

    public function updateDepartment(Request $request, Department $department)
    {
        $request->validate(['name' => 'required|string|unique:departments,name,' . $department->department_id]);
        $department->update($request->only('name', 'description'));
        return back()->with('success', 'Department updated.');
    }

    public function deleteDepartment(Department $department)
    {
        $department->delete();
        return back()->with('success', 'Department deleted.');
    }

    // Users
    public function users()
    {
        $users = User::with('department')->paginate(20);
        $departments = Department::all();
        return view('system.users', compact('users', 'departments'));
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:user,dept_admin,system_admin',
            'department_id' => 'nullable|exists:departments,department_id',
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'department_id' => $request->department_id,
            'is_approved' => true,
        ]);
        return back()->with('success', 'User created.');
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:user,dept_admin,system_admin',
            'department_id' => 'nullable|exists:departments,department_id',
        ]);
        $user->role = $request->role;
        $user->department_id = $request->department_id;
        $user->is_approved = true;
        $user->save();
        return back()->with('success', 'User updated.');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) return back()->with('error', 'You cannot delete yourself.');
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}
