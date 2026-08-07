<?php

namespace App\Services;

use App\Models\BankStatement;
use App\Models\BankStatementLine;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;

class BankStatementImporter
{
    public function import(UploadedFile $file, BankStatement $statement, string $bankName): void
    {
        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) {
            throw new \RuntimeException('Could not read the uploaded file.');
        }

        $header = fgetcsv($handle);
        $cols = $this->mapColumns($header ?? []);
        if (!$cols) {
            throw new \RuntimeException(
                'Could not detect columns. Expected columns like Date, Description, Reference, Debit, Credit, Balance.'
            );
        }

        $lines = [];
        $openingBalance = null;
        $opening = $statement->opening_balance;
        while (($row = fgetcsv($handle)) !== false) {
            if ($this->isRowEmpty($row)) {
                continue;
            }

            $transactionDate = $this->parseDate($row[$cols['date']] ?? null);
            if (!$transactionDate) {
                continue;
            }

            $description = trim((string) ($row[$cols['description']] ?? ''));
            $reference = trim((string) ($row[$cols['reference'] ?? $cols['description']] ?? ''));
            $debit = $this->parseAmount($row[$cols['debit']] ?? 0);
            $credit = $this->parseAmount($row[$cols['credit']] ?? 0);
            $balance = isset($cols['balance']) ? $this->parseAmount($row[$cols['balance']] ?? 0) : null;

            if ($debit === 0 && $credit === 0) {
                continue;
            }

            if ($opening === null && $balance !== null && $credit > 0) {
                $opening = (float) $balance - (float) $credit + (float) $debit;
                $statement->opening_balance = $opening;
                $openingBalance = $opening;
            }

            $lines[] = [
                'transaction_date' => $transactionDate,
                'description' => $description,
                'reference' => $reference,
                'debit' => $debit,
                'credit' => $credit,
                'balance' => $balance ?? 0,
            ];
        }

        fclose($handle);

        foreach ($lines as $line) {
            BankStatementLine::create(array_merge($line, ['bank_statement_id' => $statement->id]));
        }

        $statement->total_lines = count($lines);
        $statement->closing_balance = $lines ? end($lines)['balance'] : ($statement->closing_balance ?? 0);
        if (count($lines) === 0) {
            $statement->closing_balance = $opening ?? $statement->opening_balance;
        }
        $statement->save();
    }

    protected function mapColumns(array $header): ?array
    {
        $map = [];
        foreach ($header as $index => $col) {
            $key = strtolower(trim((string) $col));
            $key = preg_replace('/[^a-z]/', '', $key);
            if (in_array($key, ['date', 'transactiondate', 'valuedate', 'posteddate'])) {
                $map['date'] = $index;
            } elseif (in_array($key, ['description', 'narrative', 'details', 'particulars', 'transactiondetails', 'remarks'])) {
                $map['description'] = $index;
            } elseif (in_array($key, ['reference', 'ref', 'referenceno', 'referencenumber', 'receiptno'])) {
                $map['reference'] = $index;
            } elseif (in_array($key, ['debit', 'withdrawal', 'withdrawals', 'moneyout', 'amountout', 'out'])) {
                $map['debit'] = $index;
            } elseif (in_array($key, ['credit', 'deposit', 'deposits', 'moneyin', 'amountin', 'in'])) {
                $map['credit'] = $index;
            } elseif (in_array($key, ['balance', 'runningbalance', 'closingbalance', 'bal'])) {
                $map['balance'] = $index;
            }
        }

        if (!isset($map['date']) || (!isset($map['debit']) && !isset($map['credit']))) {
            return null;
        }

        $map['description'] ??= null;
        $map['reference'] ??= null;
        $map['balance'] ??= null;

        return $map;
    }

    protected function parseDate(mixed $value): ?string
    {
        if (!$value) {
            return null;
        }
        $value = trim((string) $value);
        if (is_numeric($value)) {
            if (preg_match('/^\d{8}$/', $value)) {
                return Carbon::createFromFormat('Ymd', $value)?->format('Y-m-d');
            }
            if ((float) $value > 30000 && (float) $value < 60000) {
                return Carbon::createFromFormat('Ymd', (string) ((int) $value + 19000000))?->format('Y-m-d');
            }
            if ((float) $value > 10000 && (float) $value < 100000) {
                return null;
            }
        }
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    protected function parseAmount(mixed $value): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }
        if (is_numeric($value)) {
            return (float) $value;
        }
        $clean = preg_replace('/[^\d.,-]/', '', (string) $value);
        if ($clean === '') {
            return 0.0;
        }
        $negative = str_starts_with($clean, '-');
        $clean = ltrim($clean, '-');
        if (substr_count($clean, ',') > 1 || (substr_count($clean, '.') === 0 && substr_count($clean, ',') === 1)) {
            $clean = str_replace(',', '', $clean);
        } elseif (str_ends_with($clean, ',00') || str_ends_with($clean, '.00')) {
            $clean = str_replace(',', '', $clean);
        } else {
            $clean = str_replace(['.', ','], ['', ''], $clean);
        }
        return $negative ? -(float) $clean : (float) $clean;
    }

    protected function isRowEmpty(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }
        return true;
    }
}
