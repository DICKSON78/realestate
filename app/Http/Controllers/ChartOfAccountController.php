<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
    public function index(Request $request)
    {
        $accounts = ChartOfAccount::orderBy('code')->get();

        if ($request->wantsJson()) {
            return response()->json(['accounts' => $accounts]);
        }

        return redirect()->route('accounting.index');
    }

    public function create()
    {
        return inertia('Accounting/Accounts/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:chart_of_accounts,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:asset,liability,equity,revenue,expense',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $account = ChartOfAccount::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['account' => $account, 'message' => 'Account created']);
        }

        return redirect()->route('accounting.accounts.index');
    }

    public function edit(ChartOfAccount $account)
    {
        return inertia('Accounting/Accounts/Edit', ['account' => $account]);
    }

    public function update(Request $request, ChartOfAccount $account)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:chart_of_accounts,code,' . $account->id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:asset,liability,equity,revenue,expense',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $account->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['account' => $account, 'message' => 'Account updated']);
        }

        return redirect()->route('accounting.accounts.index');
    }

    public function destroy(ChartOfAccount $account)
    {
        if ($account->journalItems()->exists()) {
            return response()->json(['message' => 'Cannot delete account with journal entries'], 422);
        }
        $account->delete();
        return response()->json(['message' => 'Account deleted']);
    }
}
