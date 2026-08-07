<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\BankStatement;
use App\Models\BankStatementLine;
use App\Services\BankStatementImporter;
use App\Services\ReconciliationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReconciliationController extends Controller
{
    protected ReconciliationService $reconciliation;

    public function __construct(ReconciliationService $reconciliation)
    {
        $this->reconciliation = $reconciliation;
    }

    public function index()
    {
        return Inertia::render('Finance/Reconciliation/Index', [
            'statements' => BankStatement::with('bankAccount', 'uploader')
                ->orderBy('statement_month', 'desc')
                ->paginate(10),
            'bankAccounts' => BankAccount::with('chartAccount')->orderBy('bank_name')->get(),
        ]);
    }

    public function store(Request $request, BankStatementImporter $importer)
    {
        $data = $request->validate([
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'statement_month' => 'required|date_format:Y-m',
            'statement_date' => 'required|date',
            'opening_balance' => 'nullable|numeric',
            'closing_balance' => 'nullable|numeric',
            'notes' => 'nullable|string|max:1000',
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $statement = BankStatement::create([
            'bank_account_id' => $data['bank_account_id'],
            'statement_month' => $data['statement_month'],
            'statement_date' => $data['statement_date'],
            'opening_balance' => $data['opening_balance'] ?? 0,
            'closing_balance' => $data['closing_balance'] ?? 0,
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
            'uploaded_by' => auth()->id(),
        ]);

        try {
            $importer->import($request->file('file'), $statement, 'bank');
            $system = $this->reconciliation->systemTransactions($statement->bankAccount, $data['statement_month']);
            $matched = $this->reconciliation->autoMatch($statement, $system);
        } catch (\Throwable $e) {
            $statement->delete();
            return back()->with('flash.error', 'Import failed: ' . $e->getMessage());
        }

        return redirect("/finance/reconciliation/{$statement->id}")
            ->with('flash.success', "Statement imported with {$statement->total_lines} lines. {$matched} auto-matched.");
    }

    public function show(BankStatement $statement)
    {
        $statement->load('bankAccount.chartAccount', 'uploader');

        $lines = BankStatementLine::where('bank_statement_id', $statement->id)
            ->with('matchable')
            ->orderBy('transaction_date')
            ->get();

        $system = $this->reconciliation->systemTransactions($statement->bankAccount, $statement->statement_month);
        $summary = $this->reconciliation->statementSummary($statement);

        return Inertia::render('Finance/Reconciliation/Show', [
            'statement' => $statement,
            'lines' => $lines,
            'system' => $system,
            'summary' => $summary,
        ]);
    }

    public function match(BankStatementLine $line, Request $request)
    {
        $request->validate(['matchable' => 'required|string']);

        [$type, $id] = explode(':', $request->matchable);
        $model = $this->resolveMatchable($type);
        $instance = $model::findOrFail($id);

        $this->reconciliation->matchLine($line, $instance);
        return back()->with('flash.success', 'Line matched.');
    }

    public function autoMatch(BankStatement $statement)
    {
        $system = $this->reconciliation->systemTransactions($statement->bankAccount, $statement->statement_month);
        $matched = $this->reconciliation->autoMatch($statement, $system);
        return back()->with('flash.success', "{$matched} lines auto-matched.");
    }

    public function unmatch(BankStatementLine $line)
    {
        $this->reconciliation->unmatchLine($line);
        return back()->with('flash.success', 'Line unmatched.');
    }

    public function exclude(BankStatementLine $line)
    {
        $this->reconciliation->excludeLine($line);
        return back()->with('flash.success', 'Line excluded.');
    }

    public function destroy(BankStatement $statement)
    {
        $statement->lines()->delete();
        $statement->delete();
        return redirect('/finance/reconciliation')->with('flash.success', 'Statement deleted.');
    }

    protected function resolveMatchable(string $type): string
    {
        return match ($type) {
            'payment' => \App\Models\ContractPayment::class,
            'expense' => \App\Models\Expense::class,
            'payroll' => \App\Models\Payroll::class,
            'posho' => \App\Models\Posho::class,
            default => throw new \InvalidArgumentException('Unknown matchable type.'),
        };
    }
}
