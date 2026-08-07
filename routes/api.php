<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BranchController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\ContractController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\SiteVisitController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {

    // Public
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::get('/whatsapp/webhook', [\App\Http\Controllers\Api\WhatsAppWebhookController::class, 'verify']);
    Route::post('/whatsapp/webhook', [\App\Http\Controllers\Api\WhatsAppWebhookController::class, 'handle']);
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::get('properties/available', [PropertyController::class, 'available']);
    Route::get('properties/map-data', [PropertyController::class, 'mapData']);
    Route::apiResource('properties', PropertyController::class)->only(['index', 'show']);

    // Mobile Money Callback (no auth — M-Pesa servers call this)
    Route::post('payments/mpesa/callback', function (\Illuminate\Http\Request $r) {
        $service = app(\App\Services\MobileMoneyService::class);

        if (!$service->verifyCallbackSignature($r->getContent(), $r->header('Signature'))) {
            \Illuminate\Support\Facades\Log::warning('Rejected M-Pesa callback with invalid signature');

            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Invalid signature'], 403);
        }

        $result = $service->handleCallback($r->all());
        \Illuminate\Support\Facades\Log::info('M-Pesa callback', $result);

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
    });

    // Authenticated (staff only; client role is served by the web client portal)
    Route::middleware(['auth:sanctum', 'scope.branch', 'api.access'])->group(function () {
        // Auth
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/user', [AuthController::class, 'user']);

        // Dashboard
        Route::get('dashboard/executive', [DashboardController::class, 'executive']);

        // Core Resources
        Route::apiResource('branches', BranchController::class);
        Route::apiResource('users', UserController::class);
        Route::apiResource('clients', ClientController::class);
        Route::apiResource('projects', ProjectController::class);
        Route::get('projects/{project}/stats', [ProjectController::class, 'stats']);
        Route::apiResource('properties', PropertyController::class)->except(['index', 'show']);
        Route::apiResource('contracts', ContractController::class);
        Route::apiResource('payments', PaymentController::class);
        Route::apiResource('reservations', ReservationController::class);
        Route::apiResource('leads', LeadController::class);
        Route::apiResource('site-visits', SiteVisitController::class);

        // Contracts
        Route::post('contracts/{contract}/approve', [ContractController::class, 'approve']);
        Route::post('contracts/{contract}/sign', [ContractController::class, 'sign']);
        Route::post('contracts/{contract}/completed', [ContractController::class, 'completed']);
        Route::post('contracts/{contract}/cancel', [ContractController::class, 'cancel']);
        Route::post('contracts/{contract}/installment-plan', [ContractController::class, 'createInstallmentPlan']);
        Route::get('contracts/{contract}/balance', [ContractController::class, 'balance']);

        // Payments
        Route::post('payments/{payment}/verify', [PaymentController::class, 'verify']);

        // Mobile Money
        Route::post('payments/mobile/initiate', function (\Illuminate\Http\Request $r) {
            $data = $r->validate([
                'phone' => 'required|string',
                'amount' => 'required|numeric|min:100',
                'reference' => 'required|string',
                'description' => 'required|string',
                'payable_type' => 'nullable|string',
                'payable_id' => 'nullable|integer',
            ]);
            $service = app(\App\Services\MobileMoneyService::class);
            $payable = null;
            if ($data['payable_type'] && $data['payable_id']) {
                if (!in_array($data['payable_type'], config('services.payables', []))) {
                    return response()->json(['message' => 'Invalid payable type.'], 422);
                }
                $payable = $data['payable_type']::find($data['payable_id']);
                if (!$payable) {
                    return response()->json(['message' => 'Payable not found.'], 422);
                }
            }
            $result = $service->initiatePayment($data['phone'], $data['amount'], $data['reference'], $data['description'], $payable);
            return response()->json($result);
        });
        Route::post('payments/mobile/status', function (\Illuminate\Http\Request $r) {
            $service = app(\App\Services\MobileMoneyService::class);
            $result = $service->checkStatus($r->checkout_request_id);
            return response()->json($result);
        });

        // Reservations
        Route::post('reservations/{reservation}/confirm', [ReservationController::class, 'confirm']);
        Route::post('reservations/{reservation}/cancel', [ReservationController::class, 'cancel']);

        // Site Visits
        Route::post('site-visits/{visit}/check-in', [SiteVisitController::class, 'checkIn']);
        Route::post('site-visits/{visit}/complete', [SiteVisitController::class, 'complete']);
        Route::get('site-visits/upcoming', [SiteVisitController::class, 'upcoming']);

        // Leads
        Route::get('leads/pipeline', [LeadController::class, 'pipeline']);

        // Tickets
        Route::get('tickets', [TicketController::class, 'index']);
        Route::post('tickets', [TicketController::class, 'store']);
        Route::get('tickets/{ticket}', [TicketController::class, 'show']);
        Route::post('tickets/{ticket}/reply', [TicketController::class, 'reply']);
        Route::post('tickets/{ticket}/assign', [TicketController::class, 'assign']);
        Route::post('tickets/{ticket}/resolve', [TicketController::class, 'resolve']);
        Route::post('tickets/{ticket}/close', [TicketController::class, 'close']);

        // Documents
        Route::post('documents', [DocumentController::class, 'store']);
        Route::get('documents/{document}/download', [DocumentController::class, 'download']);
        Route::delete('documents/{document}', [DocumentController::class, 'destroy']);

        // Reports
        Route::get('reports/sales', [ReportController::class, 'sales']);
        Route::get('reports/branch-performance', [ReportController::class, 'branchPerformance']);
        Route::get('reports/executive-summary', [ReportController::class, 'executiveSummary']);
        Route::get('reports/branch-pnl', [\App\Http\Controllers\AdvancedReportController::class, 'branchPnl']);
        Route::get('reports/agent-performance', [\App\Http\Controllers\AdvancedReportController::class, 'agentPerformance']);
        Route::get('reports/sales-forecast', [\App\Http\Controllers\AdvancedReportController::class, 'salesForecast']);
        Route::get('reports/property-analytics', [\App\Http\Controllers\AdvancedReportController::class, 'propertyAnalytics']);
    });
});
