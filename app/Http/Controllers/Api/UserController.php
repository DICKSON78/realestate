<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = User::with('branch');
        if ($request->role) $q->where('role', $request->role);
        if ($request->branch_id) $q->where('branch_id', $request->branch_id);
        return response()->json($q->latest()->paginate($request->per_page ?? 20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255', 'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string', 'role' => 'required|in:super_admin,ceo,director,branch_manager,sales_manager,sales_officer,site_officer,legal_officer,accountant,customer_support,marketing_manager,property_manager,agent,receptionist,inspector,valuer,surveyor,client',
            'branch_id' => 'nullable|exists:branches,id', 'nida_number' => 'nullable|string',
            'passport_number' => 'nullable|string', 'password' => 'required|string|min:8',
        ]);
        $data['password'] = Hash::make($data['password']);
        return response()->json(User::create($data), 201);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json($user->load('branch'));
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255', 'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string', 'role' => 'sometimes|in:super_admin,ceo,director,branch_manager,sales_manager,sales_officer,site_officer,legal_officer,accountant,customer_support,marketing_manager,property_manager,agent,receptionist,inspector,valuer,surveyor,client',
            'branch_id' => 'nullable|exists:branches,id', 'is_active' => 'nullable|boolean',
        ]);
        $user->update($data);
        return response()->json($user);
    }
}
