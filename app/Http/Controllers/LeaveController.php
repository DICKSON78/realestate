<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LeaveController extends Controller
{
    public function index()
    {
        return Inertia::render('HR/Leave/Index', [
            'leaveRequests' => LeaveRequest::with('employee', 'approvedBy')->latest()->paginate(15),
            'pendingCount' => LeaveRequest::where('status', 'pending')->count(),
            'approvedCount' => LeaveRequest::where('status', 'approved')->count(),
            'rejectedCount' => LeaveRequest::where('status', 'rejected')->count(),
        ]);
    }

    public function create()
    {
        return Inertia::render('HR/Leave/Create', [
            'employees' => Employee::where('status', 'active')
                ->withCount(['leaveRequests as approved_annual' => fn($q) => $q->where('type', 'annual')->where('status', 'approved')])
                ->withCount(['leaveRequests as approved_sick' => fn($q) => $q->where('type', 'sick')->where('status', 'approved')])
                ->orderBy('first_name')
                ->get()
                ->map(fn($e) => [
                    'id' => $e->id,
                    'first_name' => $e->first_name,
                    'last_name' => $e->last_name,
                    'department' => $e->department,
                    'annual_leave_days' => $e->annual_leave_days,
                    'sick_leave_days' => $e->sick_leave_days,
                    'remaining_annual' => $e->remaining_annual_leave,
                    'remaining_sick' => $e->remaining_sick_leave,
                ]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
        ]);

        $data['status'] = 'pending';

        LeaveRequest::create($data);

        return redirect()->route('hr.leaves.index')->with('flash.success', 'Leave request submitted successfully.');
    }

    public function approve($id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('flash.success', 'Leave request approved.');
    }

    public function reject(Request $request, $id)
    {
        $data = $request->validate(['rejection_reason' => 'required|string']);

        $leave = LeaveRequest::findOrFail($id);
        $leave->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_reason' => $data['rejection_reason'],
        ]);

        return back()->with('flash.success', 'Leave request rejected.');
    }
}
