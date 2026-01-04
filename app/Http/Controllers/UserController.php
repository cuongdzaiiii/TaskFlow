<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Departments;
use App\Models\Role;
use App\Models\Roles;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private UserService $userService)
    {
    }
    public function index()
    {
        $users = $this->userService->paginateWithRelations(10);
        $departments = Departments::orderBy('name')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Roles::orderBy('name')->get();
        $departments = Departments::orderBy('name')->get();

        return view('users.create', compact('roles', 'departments'));
    }

    public function createPost(Request $request)
    {
        $validated = $request->validate([
            'employee_code' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'gender' => 'nullable|in:0,1,2', // 0: Nữ, 1: Nam, 2: Khác (tuỳ bạn)
            'date_of_birth' => 'nullable|date',
            'phone' => 'nullable|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'nullable|string|min:6|confirmed', // trống => 123456
            'address' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'role_id' => 'nullable|exists:roles,id',
            'degree' => 'nullable|string|max:255',
            'avatar_url' => 'nullable|url|max:255',
            'status' => 'required|in:0,1', // 0 khóa, 1 hoạt động
        ]);

        $this->userService->create($validated);

        return redirect()->route('user.index')->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        $user = $this->userService->findOrFail((int) $id);
        $roles = Roles::orderBy('name')->get();
        $departments = Departments::orderBy('name')->get();

        return view('users.edit', compact('user', 'roles', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $user = $this->userService->findOrFail((int) $id);

        $validated = $request->validate([
            'employee_code' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'gender' => 'nullable|in:0,1,2',
            'date_of_birth' => 'nullable|date',
            'phone' => 'nullable|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'address' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'role_id' => 'nullable|exists:roles,id',
            'degree' => 'nullable|string|max:255',
            'avatar_url' => 'nullable|url|max:255',
            'status' => 'required|in:0,1',
        ]);

        $this->userService->update($user, $validated);

        return redirect()->route('user.index')->with('success', 'User updated successfully.');
    }
    public function delete($id)
    {
        $user = $this->userService->findOrFail((int) $id);
        $user->delete();

        return redirect()->route('user.index')->with('success', 'Xóa thành công.');
    }
}
