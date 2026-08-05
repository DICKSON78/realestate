<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Property;
use App\Models\Expense;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Inertia\Inertia;
use Illuminate\Support\Facades\Response;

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

    public function customerChart()
    {
        $query = Contract::with(['client', 'plots', 'payments']);
        $projectId = request('project_id');
        if ($projectId) {
            $query->whereHas('plots', fn ($q) => $q->where('project_id', $projectId));
        }

        $rows = $this->chartRows($query->orderBy('id')->get());

        return Inertia::render('Reports/CustomerChart', [
            'rows' => $rows,
            'projects' => Project::orderBy('name')->get(['id', 'name']),
            'filters' => request()->only('project_id'),
        ]);
    }

    public function customerChartPdf()
    {
        $query = Contract::with(['client', 'plots', 'payments']);
        $projectId = request('project_id');
        if ($projectId) {
            $query->whereHas('plots', fn ($q) => $q->where('project_id', $projectId));
        }

        $rows = $this->chartRows($query->orderBy('id')->get());

        $out = [];
        foreach ($rows as $i => $r) {
            $out[] = [
                '<td class="text-center">' . ($i + 1) . '</td>',
                '<td>' . e($r['client']) . '</td>',
                '<td>' . e($r['plots']) . '</td>',
                '<td class="text-right">' . number_format($r['area'], 0) . '</td>',
                '<td class="text-right">' . ($r['price_per_sqm'] !== null ? number_format($r['price_per_sqm'], 0) : '-') . '</td>',
                '<td class="text-right">' . ($r['is_gift'] ? '<b>ZAWADI</b>' : number_format($r['total'], 0)) . '</td>',
                '<td>' . e($r['time_frame'] ?? '-') . '</td>',
                '<td class="text-right">' . number_format($r['paid'], 0) . '</td>',
                '<td class="text-right">' . number_format($r['remained'], 0) . '</td>',
            ];
        }

        return Pdf::loadView('pdf.list_report', [
            'title' => $projectId ? 'Kikwe Customer Chart' : 'Customer Chart Report',
            'columns' => ['#', 'Client', 'Plot No', 'Area (SQM)', 'Price/Sqm', 'Total Price', 'Time frame', 'Amount Paid', 'Amount Remained'],
            'rows' => $out,
        ])->download('customer-chart-' . now()->format('Y-m-d') . '.pdf');
    }

    public function customerChartCsv()
    {
        $query = Contract::with(['client', 'plots', 'payments']);
        $projectId = request('project_id');
        if ($projectId) {
            $query->whereHas('plots', fn ($q) => $q->where('project_id', $projectId));
        }

        $rows = $this->chartRows($query->orderBy('id')->get());

        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, ['S/N', "Client's Name", 'Plot No', 'Area (SQM)', 'Price Per Sqm', 'Total Price', 'Time frame', 'Amount Paid', 'Amount Remained']);
        foreach ($rows as $i => $r) {
            fputcsv($stream, [
                $i + 1,
                $r['client'],
                $r['plots'],
                $r['area'],
                $r['price_per_sqm'] ?? '',
                $r['is_gift'] ? 'Zawadi' : $r['total'],
                $r['time_frame'] ?? '',
                $r['paid'],
                $r['remained'],
            ]);
        }
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="customer-chart-' . now()->format('Y-m-d') . '.csv"',
        ]);
    }

    private function chartRows($contracts): array
    {
        $rows = [];
        foreach ($contracts as $c) {
            $plots = $c->plot_list;
            if (empty($plots)) {
                continue;
            }

            $area = array_sum(array_map(fn ($p) => (float) ($p['area_sqm'] ?? 0), $plots));
            $firstWithPps = collect($plots)->first(fn ($p) => ($p['price_per_sqm'] ?? null) !== null);
            $pps = $firstWithPps['price_per_sqm'] ?? null;
            $isGift = (bool) collect($plots)->every(fn ($p) => $p['is_gift']);
            $total = (float) $c->total_amount;
            $paid = (float) ($c->payments ?? collect())
                ->where('status', 'verified')
                ->sum(fn ($pmt) => (float) $pmt->amount);

            $rows[] = [
                'client' => $c->client?->full_name ?? 'N/A',
                'plots' => implode(', ', array_map(fn ($p) => $p['plot_number'] ?? $p['name'], $plots)),
                'area' => round($area, 2),
                'price_per_sqm' => $pps !== null ? round((float) $pps, 2) : null,
                'total' => $total,
                'is_gift' => $isGift,
                'time_frame' => $c->notes ? str_replace('Time frame: ', '', $c->notes) : null,
                'paid' => $paid,
                'remained' => max(0, $total - $paid),
                'contract_number' => $c->contract_number,
            ];
        }
        return $rows;
    }
}
