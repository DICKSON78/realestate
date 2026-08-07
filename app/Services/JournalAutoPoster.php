<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\ChartOfAccount;
use App\Models\ContractPayment;
use App\Models\Expense;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\Payroll;
use App\Models\PaymentChannel;
use App\Models\Posho;
use Illuminate\Support\Facades\DB;

class JournalAutoPoster
{
    public function postPayment(ContractPayment $payment): ?JournalEntry
    {
        if ($payment->status !== 'verified') {
            return null;
        }

        if ($this->hasEntry($payment)) {
            return null;
        }

        $channel = $payment->channel;
        $bankAccount = $payment->bankAccount ?? $channel?->bankAccount;
        $debitAccount = $this->resolveCashAccount($bankAccount, $channel);
        $creditAccount = $this->account('4000'); // Property Sales Revenue

        return $this->createEntry('receipt', $payment->payment_date, $payment->contract?->contract_number
            ? "Payment {$payment->reference_number} received for {$payment->contract->contract_number}"
            : "Payment received", $payment, [
            ['account' => $debitAccount, 'debit' => (float) $payment->amount, 'credit' => 0],
            ['account' => $creditAccount, 'debit' => 0, 'credit' => (float) $payment->amount],
        ]);
    }

    public function postExpense(Expense $expense): ?JournalEntry
    {
        if ($this->hasEntry($expense)) {
            return null;
        }

        $channel = $expense->channel;
        $bankAccount = $expense->bankAccount ?? $channel?->bankAccount;
        $creditAccount = $this->resolveCashAccount($bankAccount, $channel);
        $debitAccount = $this->resolveExpenseAccount($expense->category);

        return $this->createEntry('expense', $expense->incurred_date, $expense->description ?: 'Expense', $expense, [
            ['account' => $debitAccount, 'debit' => (float) $expense->amount, 'credit' => 0],
            ['account' => $creditAccount, 'debit' => 0, 'credit' => (float) $expense->amount],
        ]);
    }

    public function postPayroll(Payroll $payroll): ?JournalEntry
    {
        if ($payroll->status !== 'paid' || $this->hasEntry($payroll)) {
            return null;
        }

        $channel = $payroll->channel;
        $bankAccount = $payroll->bankAccount ?? $channel?->bankAccount;
        $cashAccount = $this->resolveCashAccount($bankAccount, $channel);
        $salaryAccount = $this->account('5100');
        $nssfPayable = $this->account('2210');
        $nhifPayable = $this->account('2220');
        $payePayable = $this->account('2230');

        $gross = (float) $payroll->gross_pay;
        $net = (float) $payroll->net_pay;
        $nssf = (float) $payroll->nssf_employee;
        $nhif = (float) $payroll->nhif;
        $paye = (float) $payroll->paye_tax;

        $items = [
            ['account' => $salaryAccount, 'debit' => $gross, 'credit' => 0],
            ['account' => $cashAccount, 'debit' => 0, 'credit' => $net],
        ];
        if ($nssf > 0) $items[] = ['account' => $nssfPayable, 'debit' => 0, 'credit' => $nssf];
        if ($nhif > 0) $items[] = ['account' => $nhifPayable, 'debit' => 0, 'credit' => $nhif];
        if ($paye > 0) $items[] = ['account' => $payePayable, 'debit' => 0, 'credit' => $paye];

        $employeeName = $employee?->full_name ?: 'employee';

        return $this->createEntry('payroll', now()->toDateString(),
            "Salary payment for {$employeeName} ({$payroll->period})", $payroll, $items);
    }

    public function postPosho(Posho $posho): ?JournalEntry
    {
        if ($posho->status !== 'paid' || $this->hasEntry($posho)) {
            return null;
        }

        $channel = $posho->channel;
        $bankAccount = $channel?->bankAccount;
        $creditAccount = $this->resolveCashAccount($bankAccount, $channel);
        $debitAccount = $this->account('5110'); // Staff Allowances

        return $this->createEntry('posho', $posho->paid_date, "Posho: {$posho->purpose}", $posho, [
            ['account' => $debitAccount, 'debit' => (float) $posho->amount, 'credit' => 0],
            ['account' => $creditAccount, 'debit' => 0, 'credit' => (float) $posho->amount],
        ]);
    }

    public function hasEntry(object $source): bool
    {
        return JournalEntry::where('reference_type', $source::class)
            ->where('reference_id', $source->id)
            ->exists();
    }

    protected function resolveCashAccount(?BankAccount $bankAccount, ?PaymentChannel $channel): ChartOfAccount
    {
        if ($bankAccount?->chart_account_id) {
            return $bankAccount->chartAccount;
        }

        $isMobile = $channel && in_array($channel->channel_type, ['mobile_money', 'card']);
        $code = $isMobile ? '1200' : ($bankAccount ? '1010' : '1000');

        return $this->account($code);
    }

    protected function resolveExpenseAccount(string $category): ChartOfAccount
    {
        $map = [
            'Marketing' => '5300',
            'Utilities' => '5400',
            'Transport' => '5500',
            'Office Supplies' => '5600',
            'Maintenance' => '5700',
            'Food & Entertainment' => '5800',
            'Salaries' => '5100',
        ];

        return $this->account($map[$category] ?? '5900');
    }

    protected function account(string $code): ChartOfAccount
    {
        return ChartOfAccount::firstOrCreate(
            ['code' => $code],
            ['name' => $code, 'type' => 'expense']
        );
    }

    protected function createEntry(
        string $type,
        string $date,
        string $description,
        object $source,
        array $items
    ): JournalEntry {
        return DB::transaction(function () use ($type, $date, $description, $source, $items) {
            $entry = JournalEntry::create([
                'entry_number' => $this->nextEntryNumber(),
                'date' => $date,
                'description' => $description,
                'type' => $type,
                'branch_id' => $this->branchId($source),
                'reference_type' => $source::class,
                'reference_id' => $source->id,
                'created_by' => auth()->id() ?? 1,
                'status' => 'posted',
            ]);

            foreach ($items as $item) {
                JournalEntryItem::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $item['account']->id,
                    'debit' => $item['debit'],
                    'credit' => $item['credit'],
                    'description' => $description,
                ]);
            }

            return $entry;
        });
    }

    protected function branchId(object $source): ?int
    {
        if (isset($source->branch_id)) {
            return $source->branch_id;
        }
        if (method_exists($source, 'contract') && $source->contract?->branch_id) {
            return $source->contract->branch_id;
        }
        return null;
    }

    protected function nextEntryNumber(): string
    {
        $year = now()->format('Y');
        $last = JournalEntry::where('entry_number', 'like', "JE-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();
        $seq = $last ? (int) explode('-', $last->entry_number)[2] + 1 : 1;
        return "JE-{$year}-" . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
