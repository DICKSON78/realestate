<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JournalEntryController extends Controller
{
    public function index(Request $request)
    {
        $entries = JournalEntry::with('items.account', 'creator')
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate($request->per_page ?? 50);

        if ($request->wantsJson()) {
            return response()->json(['entries' => $entries]);
        }

        return redirect()->route('accounting.index');
    }

    public function create()
    {
        $accounts = ChartOfAccount::where('is_active', true)->orderBy('code')->get();
        return inertia('Accounting/JournalEntries/Create', ['accounts' => $accounts]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'description' => 'required|string',
            'items' => 'required|array|min:2',
            'items.*.account_id' => 'required|exists:chart_of_accounts,id',
            'items.*.debit' => 'required|numeric|min:0',
            'items.*.credit' => 'required|numeric|min:0',
            'items.*.description' => 'nullable|string',
        ]);

        $totalDebit = collect($validated['items'])->sum('debit');
        $totalCredit = collect($validated['items'])->sum('credit');
        if (abs($totalDebit - $totalCredit) > 0.01) {
            return response()->json(['message' => 'Total debits must equal total credits'], 422);
        }

        $entry = DB::transaction(function () use ($validated) {
            $entry = JournalEntry::create([
                'entry_number' => $this->nextEntryNumber(),
                'date' => $validated['date'],
                'description' => $validated['description'],
                'created_by' => auth()->id(),
                'status' => 'posted',
            ]);

            foreach ($validated['items'] as $item) {
                $entry->items()->create([
                    'account_id' => $item['account_id'],
                    'debit' => $item['debit'],
                    'credit' => $item['credit'],
                    'description' => $item['description'] ?? null,
                ]);
            }

            return $entry->load('items.account', 'creator');
        });

        if ($request->wantsJson()) {
            return response()->json(['entry' => $entry, 'message' => 'Journal entry posted']);
        }

        return redirect()->route('accounting.journal-entries.index');
    }

    public function show(Request $request, JournalEntry $entry)
    {
        $entry->load('items.account', 'creator');

        if ($request->wantsJson()) {
            return response()->json(['entry' => $entry]);
        }

        return inertia('Accounting/JournalEntries/Show', ['entry' => $entry]);
    }

    public function destroy(JournalEntry $entry)
    {
        $entry->items()->delete();
        $entry->delete();
        return response()->json(['message' => 'Entry deleted']);
    }

    private function nextEntryNumber(): string
    {
        $year = now()->format('Y');
        $last = JournalEntry::withoutGlobalScope('branch')->where('entry_number', 'like', "JE-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();
        $seq = $last ? (int) explode('-', $last->entry_number)[2] + 1 : 1;
        return "JE-{$year}-" . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
