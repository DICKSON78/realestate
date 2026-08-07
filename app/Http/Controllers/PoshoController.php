<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\PaymentChannel;
use App\Models\Posho;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PoshoController extends Controller
{
    public function index()
    {
        $posho = Posho::with('employee', 'channel', 'creator', 'payer')
            ->orderBy('paid_date', 'desc')
            ->paginate(15);

        $all = Posho::all();
        $stats = [
            'total' => $all->count(),
            'total_amount' => (float) $all->sum('amount'),
            'pending' => $all->where('status', 'pending')->sum('amount'),
            'this_month' => (float) $all->where('paid_date', '>=', now()->startOfMonth())->sum('amount'),
        ];

        return Inertia::render('Finance/Posho/Index', [
            'posho' => $posho,
            'stats' => $stats,
        ]);
    }

    public function create()
    {
        return Inertia::render('Finance/Posho/Create', [
            'employees' => Employee::orderBy('first_name')->get(),
            'channels' => PaymentChannel::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'purpose' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'paid_date' => 'required|date',
            'payment_channel_id' => 'nullable|exists:payment_channels,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $data['status'] = 'pending';
        $data['created_by'] = auth()->id();

        Posho::create($data);
        return redirect('/finance/posho')->with('flash.success', 'Posho request recorded.');
    }

    public function markPaid(Posho $posho)
    {
        if ($posho->status === 'paid') {
            return back()->with('flash.success', 'Posho already marked as paid.');
        }

        $posho->update([
            'status' => 'paid',
            'paid_at' => now(),
            'paid_by' => auth()->id(),
        ]);

        app(\App\Services\JournalAutoPoster::class)->postPosho($posho);
        return back()->with('flash.success', 'Posho marked as paid and posted to ledger.');
    }

    public function destroy(Posho $posho)
    {
        $posho->delete();
        return redirect('/finance/posho')->with('flash.success', 'Posho record deleted.');
    }
}
