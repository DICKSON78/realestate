<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inquiry::with(['property:id,name,region', 'client:id,first_name,last_name'])
            ->orderByRaw("CASE WHEN status = 'new' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc');

        if ($status = $request->status) {
            if ($status === 'all') {
                // no filter
            } else {
                $query->where('status', $status);
            }
        }

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        return Inertia::render('Inquiries/Index', [
            'inquiries' => $query->get(),
            'filters' => $request->only(['status', 'search']),
        ]);
    }

    public function show($id)
    {
        return Inertia::render('Inquiries/Show', [
            'inquiry' => Inquiry::with(['property:id,name,region,district,price', 'client:id,first_name,last_name,email,phone'])->findOrFail($id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $inquiry = Inquiry::findOrFail($id);

        $data = $request->validate([
            'status' => 'required|in:new,contacted,resolved,closed',
            'admin_notes' => 'nullable|string',
        ]);

        $inquiry->update([
            'status' => $data['status'],
            'admin_notes' => $data['admin_notes'] ?? $inquiry->admin_notes,
        ]);

        return redirect()->back()->with('flash.success', 'Inquiry updated.');
    }

    public function destroy($id)
    {
        Inquiry::findOrFail($id)->delete();

        return redirect('/inquiries')->with('flash.success', 'Inquiry deleted.');
    }
}
