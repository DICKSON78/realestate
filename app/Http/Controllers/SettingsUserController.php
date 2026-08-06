<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class SettingsUserController extends Controller
{
    public function index()
    {
        return Inertia::render('Settings/Users/Index', [
            'users' => User::with('branch', 'roles')->orderBy('name')->paginate(20),
        ]);
    }

    public function create()
    {
        return Inertia::render('Settings/Users/Create', [
            'branches' => Branch::orderBy('name')->get(),
            'roles' => Role::all()->pluck('name'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|string',
            'branch_id' => $this->branchIdRule($request->input('role')),
            'password' => 'required|string|min:8|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;

        $user = User::create($data);
        $user->assignRole($data['role']);

        return redirect()->route('settings.users.index')->with('flash.success', 'User created successfully.');
    }

    public function edit($id)
    {
        return Inertia::render('Settings/Users/Edit', [
            'user' => User::with('roles')->findOrFail($id),
            'branches' => Branch::orderBy('name')->get(),
            'roles' => Role::all()->pluck('name'),
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|string',
            'branch_id' => $this->branchIdRule($request->input('role')),
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->syncRoles($data['role']);

        return redirect()->route('settings.users.index')->with('flash.success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('settings.users.index')->with('flash.success', 'User deleted successfully.');
    }

    private function branchIdRule(?string $role): array
    {
        $globalRoles = ['super_admin', 'ceo', 'director', 'accountant', 'legal_officer', 'marketing_manager', 'sales_manager'];

        return in_array($role, $globalRoles)
            ? ['nullable', 'exists:branches,id']
            : ['required', 'exists:branches,id'];
    }
}
