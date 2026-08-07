<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\PaymentChannel;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PaymentChannelController extends Controller
{
    public function index()
    {
        return Inertia::render('Settings/Channels/Index', [
            'channels' => PaymentChannel::with('bankAccount', 'creator')->orderBy('channel_type')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Settings/Channels/Create', [
            'channelTypes' => ['mobile_money', 'bank_transfer', 'card', 'cash', 'cheque'],
            'bankAccounts' => BankAccount::where('is_active', true)->orderBy('bank_name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'channel_type' => 'required|in:mobile_money,bank_transfer,card,cash,cheque',
            'provider' => 'nullable|string|max:255',
            'account_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'is_active' => 'nullable|boolean',
            'description' => 'nullable|string|max:500',
        ]);

        $data['is_active'] = $data['is_active'] ?? true;
        $data['created_by'] = auth()->id();

        PaymentChannel::create($data);
        return redirect('/settings/channels')->with('flash.success', 'Payment channel created.');
    }

    public function edit(PaymentChannel $channel)
    {
        return Inertia::render('Settings/Channels/Edit', [
            'channel' => $channel,
            'channelTypes' => ['mobile_money', 'bank_transfer', 'card', 'cash', 'cheque'],
            'bankAccounts' => BankAccount::where('is_active', true)->orderBy('bank_name')->get(),
        ]);
    }

    public function update(Request $request, PaymentChannel $channel)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'channel_type' => 'required|in:mobile_money,bank_transfer,card,cash,cheque',
            'provider' => 'nullable|string|max:255',
            'account_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'is_active' => 'nullable|boolean',
            'description' => 'nullable|string|max:500',
        ]);

        $data['is_active'] = $data['is_active'] ?? false;
        $channel->update($data);
        return redirect('/settings/channels')->with('flash.success', 'Payment channel updated.');
    }

    public function destroy(PaymentChannel $channel)
    {
        $channel->delete();
        return redirect('/settings/channels')->with('flash.success', 'Payment channel deleted.');
    }
}
