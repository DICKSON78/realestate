<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Document;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EmployeeController extends Controller
{
    public function index()
    {
        return Inertia::render('HR/Employees/Index', [
            'employees' => Employee::with('branch', 'user')->orderBy('created_at', 'desc')->paginate(15),
        ]);
    }

    public function create()
    {
        return Inertia::render('HR/Employees/Create', [
            'branches' => Branch::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
            'departments' => ['Management', 'Sales', 'Finance', 'Legal', 'Support', 'Marketing', 'Operations', 'HR'],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees',
            'phone' => 'required|string|max:20',
            'department' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'branch_id' => 'nullable|exists:branches,id',
            'user_id' => 'nullable|exists:users,id',
            'tin' => 'nullable|string|max:50',
            'nssf_number' => 'nullable|string|max:50',
            'nhif_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:255',
            'bank_branch' => 'nullable|string|max:255',
            'housing_allowance' => 'nullable|numeric|min:0',
            'transport_allowance' => 'nullable|numeric|min:0',
            'medical_allowance' => 'nullable|numeric|min:0',
            'meal_allowance' => 'nullable|numeric|min:0',
            'other_allowances' => 'nullable|numeric|min:0',
        ]);

        $data['employee_number'] = 'EMP-' . now()->format('Ymd') . '-' . str_pad(Employee::max('id') + 1, 4, '0', STR_PAD_LEFT);
        $data['status'] = 'active';

        Employee::create($data);

        return redirect()->route('hr.employees.index')->with('flash.success', 'Employee created successfully.');
    }

    public function show($id)
    {
        return Inertia::render('HR/Employees/Show', [
            'employee' => Employee::with('branch', 'user', 'attendanceRecords', 'leaveRequests', 'payrolls', 'documents')->findOrFail($id),
        ]);
    }

    public function uploadDocument(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $request->validate(['file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120', 'type' => 'required|string', 'name' => 'nullable|string']);

        $path = $request->file('file')->store('employee-documents', 'public');

        \App\Models\Document::create([
            'documentable_type' => Employee::class,
            'documentable_id' => $employee->id,
            'name' => $request->name ?? $request->file('file')->getClientOriginalName(),
            'type' => $request->type,
            'path' => $path,
        ]);

        return back()->with('flash.success', 'Document uploaded successfully.');
    }

    public function edit($id)
    {
        return Inertia::render('HR/Employees/Edit', [
            'employee' => Employee::findOrFail($id),
            'branches' => Branch::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
            'departments' => ['Management', 'Sales', 'Finance', 'Legal', 'Support', 'Marketing', 'Operations', 'HR'],
        ]);
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email,' . $employee->id,
            'phone' => 'required|string|max:20',
            'department' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'branch_id' => 'nullable|exists:branches,id',
            'user_id' => 'nullable|exists:users,id',
            'status' => 'nullable|string',
            'tin' => 'nullable|string|max:50',
            'nssf_number' => 'nullable|string|max:50',
            'nhif_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:255',
            'bank_branch' => 'nullable|string|max:255',
            'housing_allowance' => 'nullable|numeric|min:0',
            'transport_allowance' => 'nullable|numeric|min:0',
            'medical_allowance' => 'nullable|numeric|min:0',
            'meal_allowance' => 'nullable|numeric|min:0',
            'other_allowances' => 'nullable|numeric|min:0',
        ]);

        $employee->update($data);

        return redirect()->route('hr.employees.index')->with('flash.success', 'Employee updated successfully.');
    }

    public function destroy($id)
    {
        Employee::findOrFail($id)->delete();

        return redirect()->route('hr.employees.index')->with('flash.success', 'Employee deleted successfully.');
    }
}
