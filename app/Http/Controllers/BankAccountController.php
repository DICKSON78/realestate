<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BankAccountController extends Controller
{
    public function index()
    {
        $accounts = BankAccount::with('chartAccount', 'branch', 'creator')
            ->orderBy('bank_name')->get();

        $accounts->each(function ($account) {
            $account->system_in = (float) $account->contractPayments()->where('status', 'verified')->sum('amount');
            $posho = \App\Models\Posho::where('status', 'paid')
                ->whereHas('channel', fn($q) => $q->where('bank_account_id', $account->id))
                ->sum('amount');
            $account->system_out = (float) $account->expenses()->sum('amount')
                + (float) $account->payrolls()->where('status', 'paid')->sum('net_pay')
                + (float) $posho;
            $account->computed_balance = (float) $account->opening_balance + $account->system_in - $account->system_out;
        });

        return Inertia::render('Settings/Banks/Index', [
            'accounts' => $accounts,
        ]);
    }

    public function create()
    {
        return Inertia::render('Settings/Banks/Create', [
            'chartAccounts' => ChartOfAccount::where('type', 'asset')->where('is_active', true)->orderBy('code')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_name' => 'nullable|string|max:255',
            'account_number' => 'required|string|max:50|unique:bank_accounts,account_number',
            'account_type' => 'required|in:current,savings,fixed_deposit',
            'branch_name' => 'nullable|string|max:255',
            'currency' => 'nullable|string|max:3',
            'opening_balance' => 'nullable|numeric|min:0',
            'chart_account_id' => 'nullable|exists:chart_of_accounts,id',
            'is_active' => 'nullable|boolean',
        ]);

        $data['opening_balance'] = $data['opening_balance'] ?? 0;
        $data['currency'] = $data['currency'] ?? 'TZS';
        $data['is_active'] = $data['is_active'] ?? true;
        $data['created_by'] = auth()->id();

        BankAccount::create($data);
        return redirect('/settings/banks')->with('flash.success', 'Bank account created.');
    }

    public function edit(BankAccount $bankAccount)
    {
        return Inertia::render('Settings/Banks/Edit', [
            'account' => $bankAccount,
            'chartAccounts' => ChartOfAccount::where('type', 'asset')->where('is_active', true)->orderBy('code')->get(),
        ]);
    }

    public function update(Request $request, BankAccount $bankAccount)
    {
        $data = $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_name' => 'nullable|string|max:255',
            'account_number' => 'required|string|max:50|unique:bank_accounts,account_number,' . $bankAccount->id,
            'account_type' => 'required|in:current,savings,fixed_deposit',
            'branch_name' => 'nullable|string|max:255',
            'currency' => 'nullable|string|max:3',
            'opening_balance' => 'nullable|numeric|min:0',
            'chart_account_id' => 'nullable|exists:chart_of_accounts,id',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $data['is_active'] ?? false;
        $bankAccount->update($data);
        return redirect('/settings/banks')->with('flash.success', 'Bank account updated.');
    }

    public function destroy(BankAccount $bankAccount)
    {
        $bankAccount->delete();
        return redirect('/settings/banks')->with('flash.success', 'Bank account deleted.');
    }
}
