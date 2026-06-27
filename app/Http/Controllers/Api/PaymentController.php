<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContractPayment;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    public function index(Request $request): JsonResponse
    {
        $q = ContractPayment::with('contract.client', 'receivedBy');
        if ($request->contract_id) $q->where('contract_id', $request->contract_id);
        if ($request->status) $q->where('status', $request->status);
        return response()->json($q->latest()->paginate($request->per_page ?? 20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'contract_id' => 'required|exists:contracts,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'nullable|in:mobile_money,bank_transfer,card,cash,cheque',
            'reference_number' => 'nullable|string|max:255',
            'transaction_id' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);
        return response()->json($this->paymentService->record($data), 201);
    }

    public function show(ContractPayment $payment): JsonResponse
    {
        return response()->json($payment->load('contract.client', 'receivedBy', 'verifiedBy'));
    }

    public function verify(ContractPayment $payment): JsonResponse
    {
        return response()->json($this->paymentService->verify($payment));
    }

    public function destroy(ContractPayment $payment): JsonResponse
    {
        $payment->delete();
        return response()->json(['message' => 'Payment deleted']);
    }
}
