<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Expense;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'total_contracts' => Contract::count(),
            'total_revenue' => ContractPayment::where('status', 'verified')->sum('amount'),
            'total_properties' => Property::count(),
            'total_employees' => Employee::count(),
            'total_expenses' => Expense::sum('amount'),
            'pending_payments' => ContractPayment::where('status', 'pending')->sum('amount'),
        ];

        return Inertia::render('Reports/Index', ['stats' => $stats]);
    }

    public function contracts()
    {
        $contracts = Contract::with('client', 'property')->latest()->get();

        $rows = [];
        foreach ($contracts as $i => $c) {
            $rows[] = [
                '<td class="text-center">' . ($i + 1) . '</td>',
                '<td>' . e($c->contract_number) . '</td>',
                '<td>' . e($c->client?->full_name ?? 'N/A') . '</td>',
                '<td>' . e($c->property?->name ?? 'N/A') . '</td>',
                '<td class="text-right">' . number_format($c->total_amount, 0) . '</td>',
                '<td>' . e(ucfirst($c->status)) . '</td>',
                '<td>' . e($c->start_date?->format('d M Y') ?? '') . '</td>',
            ];
        }

        return Pdf::loadView('pdf.list_report', [
            'title' => 'Contracts Report',
            'columns' => ['#', 'Contract No', 'Client', 'Property', 'Amount', 'Status', 'Date'],
            'rows' => $rows,
        ])->download('contracts-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function payments()
    {
        $payments = ContractPayment::with('contract.client')->latest()->get();

        $rows = [];
        foreach ($payments as $i => $p) {
            $rows[] = [
                '<td class="text-center">' . ($i + 1) . '</td>',
                '<td>' . e($p->contract?->contract_number ?? 'N/A') . '</td>',
                '<td>' . e($p->contract?->client?->full_name ?? 'N/A') . '</td>',
                '<td class="text-right">' . number_format($p->amount, 0) . '</td>',
                '<td>' . e(ucfirst($p->payment_method ?? 'N/A')) . '</td>',
                '<td>' . e(ucfirst($p->status)) . '</td>',
                '<td>' . e($p->payment_date?->format('d M Y') ?? '') . '</td>',
            ];
        }

        return Pdf::loadView('pdf.list_report', [
            'title' => 'Payments Report',
            'columns' => ['#', 'Contract', 'Client', 'Amount', 'Method', 'Status', 'Date'],
            'rows' => $rows,
        ])->download('payments-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function leads()
    {
        $leads = Lead::with('assignedTo')->latest()->get();

        $rows = [];
        foreach ($leads as $i => $l) {
            $rows[] = [
                '<td class="text-center">' . ($i + 1) . '</td>',
                '<td>' . e($l->full_name) . '</td>',
                '<td>' . e($l->phone) . '</td>',
                '<td>' . e($l->email ?? 'N/A') . '</td>',
                '<td>' . e(ucfirst($l->source ?? 'N/A')) . '</td>',
                '<td>' . e(ucfirst(str_replace('_', ' ', $l->stage))) . '</td>',
                '<td>' . e($l->assignedTo?->name ?? 'Unassigned') . '</td>',
            ];
        }

        return Pdf::loadView('pdf.list_report', [
            'title' => 'Leads Report',
            'columns' => ['#', 'Name', 'Phone', 'Email', 'Source', 'Stage', 'Assigned To'],
            'rows' => $rows,
        ])->download('leads-report-' . now()->format('Y-m-d') . '.pdf');
    }
}
