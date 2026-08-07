<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\BankStatement;
use App\Models\BankStatementLine;
use App\Models\ContractPayment;
use App\Models\Expense;
use App\Models\Payroll;
use App\Models\Posho;
use Illuminate\Support\Collection;

class ReconciliationService
{
    public function systemTransactions(BankAccount $bankAccount, string $statementMonth): Collection
    {
        $month = $statementMonth;
        $year = (int) substr($month, 0, 4);

        $payments = ContractPayment::with('contract.client')
            ->where('status', 'verified')
            ->where(fn($q) => $q
                ->where('bank_account_id', $bankAccount->id)
                ->orWhereHas('channel', fn($c) => $c->where('bank_account_id', $bankAccount->id)))
            ->whereYear('payment_date', $year)
            ->whereMonth('payment_date', (int) substr($month, 5, 2))
            ->get()
            ->map(fn($p) => [
                'source' => 'payment',
                'label' => $p->reference_number ?: 'Payment',
                'description' => $p->contract?->contract_number,
                'date' => $p->payment_date->toDateString(),
                'amount' => (float) $p->amount,
                'direction' => 'in',
                'model' => $p,
            ]);

        $expenses = Expense::with('branch')
            ->where(fn($q) => $q
                ->where('bank_account_id', $bankAccount->id)
                ->orWhereHas('channel', fn($c) => $c->where('bank_account_id', $bankAccount->id)))
            ->whereYear('incurred_date', $year)
            ->whereMonth('incurred_date', (int) substr($month, 5, 2))
            ->get()
            ->map(fn($e) => [
                'source' => 'expense',
                'label' => $e->category,
                'description' => $e->description,
                'date' => $e->incurred_date->toDateString(),
                'amount' => (float) $e->amount,
                'direction' => 'out',
                'model' => $e,
            ]);

        $payroll = Payroll::with('employee')
            ->where('status', 'paid')
            ->where(fn($q) => $q
                ->where('bank_account_id', $bankAccount->id)
                ->orWhereHas('channel', fn($c) => $c->where('bank_account_id', $bankAccount->id)))
            ->where('period', $month)
            ->get()
            ->map(fn($p) => [
                'source' => 'payroll',
                'label' => 'Salary',
                'description' => ($p->employee?->full_name ?? 'Employee') . ' — ' . $p->period,
                'date' => $p->paid_at?->toDateString() ?? now()->toDateString(),
                'amount' => (float) $p->net_pay,
                'direction' => 'out',
                'model' => $p,
            ]);

        $posho = Posho::with('employee')
            ->where('status', 'paid')
            ->where(fn($q) => $q
                ->whereHas('channel', fn($c) => $c->where('bank_account_id', $bankAccount->id)))
            ->whereYear('paid_date', $year)
            ->whereMonth('paid_date', (int) substr($month, 5, 2))
            ->get()
            ->map(fn($p) => [
                'source' => 'posho',
                'label' => 'Posho',
                'description' => $p->purpose . ($p->employee ? ' — ' . $p->employee->full_name : ($p->recipient_name ? ' — ' . $p->recipient_name : '')),
                'date' => $p->paid_date->toDateString(),
                'amount' => (float) $p->amount,
                'direction' => 'out',
                'model' => $p,
            ]);

        return collect()
            ->merge($payments)
            ->merge($expenses)
            ->merge($payroll)
            ->merge($posho)
            ->values();
    }

    public function autoMatch(BankStatement $statement, Collection $systemTransactions): int
    {
        $matched = 0;
        $unmatchedLines = $statement->lines()->where('status', 'unmatched')->get();

        foreach ($unmatchedLines as $line) {
            $lineAmount = (float) $line->credit > 0 ? (float) $line->credit : -(float) $line->debit;
            $candidate = $systemTransactions
                ->where('status', null)
                ->filter(function ($tx) use ($lineAmount, $line) {
                    $txAmount = $tx['direction'] === 'in' ? (float) $tx['amount'] : -(float) $tx['amount'];
                    if (abs($txAmount - $lineAmount) > 0.01) {
                        return false;
                    }
                    $dateDiff = abs(strtotime($line->transaction_date->toDateString()) - strtotime($tx['date'])) / 86400;
                    return $dateDiff <= 7;
                })
                ->first();

            if ($candidate) {
                $this->matchLine($line, $candidate['model']);
                $systemTransactions = $systemTransactions->reject(fn($tx) => $tx['model']->getKey() === $candidate['model']->getKey());
                $matched++;
            }
        }

        $this->recalculate($statement);
        return $matched;
    }

    public function matchLine(BankStatementLine $line, object $model): void
    {
        $line->update([
            'status' => 'matched',
            'matchable_type' => $model::class,
            'matchable_id' => $model->getKey(),
            'matched_at' => now(),
        ]);
        $this->recalculate($line->bankStatement);
    }

    public function unmatchLine(BankStatementLine $line): void
    {
        $line->update([
            'status' => 'unmatched',
            'matchable_type' => null,
            'matchable_id' => null,
            'matched_at' => null,
        ]);
        $this->recalculate($line->bankStatement);
    }

    public function excludeLine(BankStatementLine $line): void
    {
        $line->update([
            'status' => 'excluded',
            'matchable_type' => null,
            'matchable_id' => null,
            'matched_at' => null,
        ]);
        $this->recalculate($line->bankStatement);
    }

    public function recalculate(BankStatement $statement): void
    {
        $total = $statement->lines()->count();
        $matched = $statement->lines()->where('status', 'matched')->count();

        $statement->update([
            'total_lines' => $total,
            'matched_lines' => $matched,
            'status' => $total > 0 && $matched === $total ? 'reconciled' : ($matched > 0 ? 'partially_reconciled' : 'pending'),
            'reconciled_at' => $total > 0 && $matched === $total ? now() : $statement->reconciled_at,
        ]);
    }

    public function statementSummary(BankStatement $statement): array
    {
        $lines = $statement->lines;
        $totalCredits = $lines->sum('credit');
        $totalDebits = $lines->sum('debit');

        return [
            'opening_balance' => (float) $statement->opening_balance,
            'closing_balance' => (float) $statement->closing_balance,
            'total_credits' => (float) $totalCredits,
            'total_debits' => (float) $totalDebits,
            'net_movement' => (float) $totalCredits - $totalDebits,
            'computed_closing' => (float) $statement->opening_balance + $totalCredits - $totalDebits,
            'difference' => (float) $statement->closing_balance - ((float) $statement->opening_balance + $totalCredits - $totalDebits),
            'matched_count' => $statement->matched_lines,
            'unmatched_count' => $statement->total_lines - $statement->matched_lines,
        ];
    }
}
