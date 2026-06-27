<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Services\ContractService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function __construct(private ContractService $contractService) {}

    public function index(Request $request): JsonResponse
    {
        $q = Contract::with('client', 'property');
        if ($request->status) $q->where('status', $request->status);
        if ($request->type) $q->where('type', $request->type);
        if ($request->search) $q->where('contract_number', 'like', "%{$request->search}%");
        return response()->json($q->latest()->paginate($request->per_page ?? 20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id', 'client_id' => 'required|exists:clients,id',
            'type' => 'required|in:sale,rent,lease', 'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'total_amount' => 'required|numeric|min:0', 'deposit_amount' => 'nullable|numeric|min:0',
            'payment_terms' => 'nullable|array', 'terms_and_conditions' => 'nullable|string',
            'notes' => 'nullable|string', 'status' => 'nullable|in:draft,active',
        ]);
        return response()->json($this->contractService->create($data), 201);
    }

    public function show(Contract $contract): JsonResponse
    {
        return response()->json($contract->load(['client', 'property.images', 'payments', 'installmentPlan.installments', 'documents']));
    }

    public function update(Request $request, Contract $contract): JsonResponse
    {
        $data = $request->validate([
            'type' => 'sometimes|in:sale,rent,lease', 'start_date' => 'sometimes|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'total_amount' => 'sometimes|numeric|min:0', 'deposit_amount' => 'nullable|numeric|min:0',
            'terms_and_conditions' => 'nullable|string', 'notes' => 'nullable|string',
            'status' => 'nullable|in:draft,pending_approval,active,completed,cancelled,expired',
        ]);
        $contract->update($data);
        return response()->json($contract);
    }

    public function approve(Contract $contract): JsonResponse
    {
        return response()->json($this->contractService->approve($contract));
    }

    public function sign(Request $request, Contract $contract): JsonResponse
    {
        $data = $request->validate([
            'party' => 'required|in:owner,client',
            'signature' => 'required|string', // base64 or file path
        ]);
        return response()->json($this->contractService->sign($contract, $data['party'], $data['signature']));
    }

    public function completed(Contract $contract): JsonResponse
    {
        return response()->json($this->contractService->markCompleted($contract));
    }

    public function cancel(Contract $contract): JsonResponse
    {
        return response()->json($this->contractService->cancel($contract));
    }

    public function createInstallmentPlan(Request $request, Contract $contract): JsonResponse
    {
        $data = $request->validate([
            'down_payment' => 'nullable|numeric|min:0',
            'number_of_installments' => 'required|integer|min:1',
            'installment_amount' => 'required|numeric|min:0',
            'frequency' => 'nullable|in:monthly,quarterly,semi_annually,annually',
            'start_date' => 'required|date',
        ]);
        return response()->json($this->contractService->createInstallmentPlan($contract, $data), 201);
    }

    public function balance(Contract $contract): JsonResponse
    {
        $service = app(\App\Services\PaymentService::class);
        return response()->json($service->getContractBalance($contract));
    }
}
