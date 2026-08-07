<?php

use App\Http\Controllers\AccountingController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BulkImportController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\JournalEntryController;
use App\Http\Controllers\ClientPortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\NotificationPreferenceController;
use App\Http\Controllers\PaymentChannelController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PoshoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReconciliationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController as SettingsUserController;
use App\Models\Activity;
use App\Models\BankAccount;
use App\Models\Branch;
use App\Models\Client;
use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Lead;
use App\Models\PaymentChannel;
use App\Models\Project;
use App\Models\Property;
use App\Models\PropertyType;
use App\Models\SiteVisit;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\NumberGeneratorService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Home — marketing site for guests, role-based dashboard for users
Route::get('/', [PublicController::class, 'home'])->name('home');

// Public marketing site
Route::get('/about', [PublicController::class, 'about'])->name('public.about');
Route::get('/activities', [PublicController::class, 'activities'])->name('public.activities');
Route::get('/blog', [PublicController::class, 'blog'])->name('public.blog');
Route::get('/contact', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/contact/inquiry', [PublicController::class, 'contactStore'])->name('contact.inquiry');
Route::get('/our-projects', [PublicController::class, 'projects'])->name('public.projects');
Route::get('/our-projects/{id}', [PublicController::class, 'projectShow'])->name('public.projects.show');
Route::get('/our-properties', [PublicController::class, 'properties'])->name('public.properties');
Route::get('/our-properties/{id}', [PublicController::class, 'propertyShow'])->name('public.properties.show');

// Auth-protected routes
Route::middleware(['auth', 'verified', 'scope.branch', 'module.access'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Clients
    Route::get('/clients', function (Request $r) {
        $clients = Client::when($r->search, fn($q, $s) => $q->where(function($q) use ($s) {
            $q->where('first_name', 'like', "%{$s}%")->orWhere('last_name', 'like', "%{$s}%")
              ->orWhere('email', 'like', "%{$s}%")->orWhere('phone', 'like', "%{$s}%");
        }))->orderBy('created_at', 'desc')->get();
        return Inertia::render('Clients/Index', ['clients' => $clients, 'filters' => $r->only('search')]);
    })->name('clients.index');

    Route::post('/clients/import', [BulkImportController::class, 'importClients'])->name('clients.import');

    Route::get('/clients/create', fn() => Inertia::render('Clients/Create'))->name('clients.create');

    Route::post('/clients', function (Request $r) {
        $data = $r->validate(['first_name' => 'required', 'last_name' => 'required', 'email' => 'nullable|email', 'phone' => 'required', 'region' => 'nullable', 'city' => 'nullable', 'national_id' => 'nullable', 'status' => 'nullable']);
        Client::create($data);
        return redirect('/clients')->with('flash.success', 'Client created successfully.');
    })->name('clients.store');

    Route::get('/clients/{id}', function ($id) {
        $client = Client::with([
            'user', 'branch',
            'contracts' => fn ($q) => $q->with(['property', 'plots', 'payments', 'installmentPlan.installments'])->orderByDesc('created_at'),
            'reservations.property',
            'siteVisits.property',
            'tickets.replies.user',
            'inquiries',
            'documents',
            'savedProperties.property',
            'offers.property',
            'routeBookings.visitRoute.property',
        ])->findOrFail($id);

        return Inertia::render('Clients/Show', ['client' => $client]);
    })->name('clients.show');

    // Create a portal account for a client that does not have one yet
    Route::post('/clients/{id}/portal-account', function (Request $r, $id) {
        $client = Client::findOrFail($id);
        if ($client->user) {
            return redirect("/clients/{$id}")->with('flash.error', 'This client already has a portal account.');
        }
        $data = $r->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);
        $user = User::create([
            'name' => $client->full_name,
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'client',
            'is_active' => true,
            'branch_id' => $client->branch_id,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();
        $user->assignRole('client');
        $client->update(['user_id' => $user->id]);

        return redirect("/clients/{$id}")->with('flash.success', "Portal account created for {$data['email']}.");
    })->name('clients.portal-account');

    // Reset the password of the client's portal account
    Route::post('/clients/{id}/reset-password', function (Request $r, $id) {
        $client = Client::with('user')->findOrFail($id);
        if (!$client->user) {
            return redirect("/clients/{$id}")->with('flash.error', 'This client has no portal account yet. Create one first.');
        }
        $data = $r->validate(['password' => 'required|string|min:8']);
        $client->user->update(['password' => $data['password']]);

        return redirect("/clients/{$id}")->with('flash.success', "Password reset for {$client->user->email}. Share the new password with the client.");
    })->name('clients.reset-password');

    // Activate / deactivate the client's portal account
    Route::post('/clients/{id}/toggle-active', function ($id) {
        $client = Client::with('user')->findOrFail($id);
        if (!$client->user) {
            return redirect("/clients/{$id}")->with('flash.error', 'This client has no portal account yet.');
        }
        $user = $client->user;
        $user->update(['is_active' => !$user->is_active]);

        return redirect("/clients/{$id}")->with('flash.success', $user->is_active ? 'Portal account activated.' : 'Portal account deactivated.');
    })->name('clients.toggle-active');

    Route::get('/clients/{id}/edit', function ($id) {
        $client = Client::findOrFail($id);
        return Inertia::render('Clients/Edit', ['client' => $client]);
    })->name('clients.edit');

    Route::put('/clients/{id}', function (Request $r, $id) {
        $client = Client::findOrFail($id);
        $data = $r->validate(['first_name' => 'required', 'last_name' => 'required', 'email' => 'nullable|email', 'phone' => 'required', 'region' => 'nullable', 'city' => 'nullable', 'national_id' => 'nullable', 'status' => 'nullable']);
        $client->update($data);
        return redirect("/clients/{$id}")->with('flash.success', 'Client updated successfully.');
    })->name('clients.update');

    Route::delete('/clients/{id}', function ($id) {
        Client::findOrFail($id)->delete();
        return redirect('/clients')->with('flash.success', 'Client deleted successfully.');
    })->name('clients.destroy');

    // Properties
    Route::get('/properties', function () {
        return Inertia::render('Properties/Index', ['properties' => Property::with('project', 'propertyType')->orderBy('created_at', 'desc')->get()]);
    })->name('properties.index');

    Route::post('/properties/import', [BulkImportController::class, 'importProperties'])->name('properties.import');

    Route::get('/properties/create', function () {
        return Inertia::render('Properties/Create', ['propertyTypes' => PropertyType::all(), 'projects' => Project::where('status', 'active')->get()]);
    })->name('properties.create');

    Route::post('/properties', function (Request $r) {
        $data = $r->validate(['name' => 'required', 'category' => 'required', 'property_type_id' => 'nullable|exists:property_types,id', 'price' => 'required|numeric', 'price_per_sqm' => 'nullable|numeric', 'is_gift' => 'nullable|boolean', 'project_id' => 'nullable|exists:projects,id', 'region' => 'required', 'district' => 'required', 'ward' => 'nullable', 'plot_number' => 'nullable', 'size' => 'nullable|numeric', 'size_unit' => 'nullable', 'bedrooms' => 'nullable|integer', 'bathrooms' => 'nullable|integer', 'description' => 'nullable']);
        $data['listed_by'] = auth()->id();
        if (($data['is_gift'] ?? false)) $data['price'] = 0;
        $data['property_id'] = app(NumberGeneratorService::class)->propertyId();
        Property::create($data);
        return redirect('/properties')->with('flash.success', 'Property created successfully.');
    })->name('properties.store');

    Route::get('/properties/{id}', function ($id) {
        return Inertia::render('Properties/Show', ['property' => Property::with('project', 'propertyType', 'images')->findOrFail($id)]);
    })->name('properties.show');

    Route::get('/properties/{id}/edit', function ($id) {
        return Inertia::render('Properties/Edit', [
            'property' => Property::findOrFail($id),
            'propertyTypes' => PropertyType::all(),
            'projects' => Project::where('status', 'active')->get(),
        ]);
    })->name('properties.edit');

    Route::put('/properties/{id}', function (Request $r, $id) {
        $property = Property::findOrFail($id);
        $data = $r->validate(['name' => 'required', 'category' => 'required', 'property_type_id' => 'nullable|exists:property_types,id', 'price' => 'required|numeric', 'price_per_sqm' => 'nullable|numeric', 'is_gift' => 'nullable|boolean', 'project_id' => 'nullable|exists:projects,id', 'region' => 'required', 'district' => 'required', 'ward' => 'nullable', 'plot_number' => 'nullable', 'size' => 'nullable|numeric', 'size_unit' => 'nullable', 'bedrooms' => 'nullable|integer', 'bathrooms' => 'nullable|integer', 'description' => 'nullable']);
        if (($data['is_gift'] ?? false)) $data['price'] = 0;
        $property->update($data);
        return redirect("/properties/{$id}")->with('flash.success', 'Property updated successfully.');
    })->name('properties.update');

    Route::delete('/properties/{id}', function ($id) {
        Property::findOrFail($id)->delete();
        return redirect('/properties')->with('flash.success', 'Property deleted successfully.');
    })->name('properties.destroy');

    // Contracts
    Route::get('/contracts', function () {
        return Inertia::render('Contracts/Index', ['contracts' => Contract::with('client', 'property')->orderBy('created_at', 'desc')->get()]);
    })->name('contracts.index');

    Route::get('/contracts/create', function () {
        return Inertia::render('Contracts/Create', [
            'clients' => Client::where('status', 'active')->get(),
            'properties' => Property::where('status', 'available')->with('project')->get(),
            'propertyTypes' => PropertyType::all(),
        ]);
    })->name('contracts.create');

    Route::post('/contracts', function (Request $r) {
        $data = $r->validate([
            'client_id' => 'required|exists:clients,id',
            'property_id' => 'required|exists:properties,id',
            'property_ids' => 'nullable|array',
            'property_ids.*' => 'exists:properties,id',
            'type' => 'nullable',
            'total_amount' => 'required|numeric',
            'deposit_amount' => 'required|numeric',
            'start_date' => 'required|date',
        ]);
        $data['contract_number'] = app(NumberGeneratorService::class)->contractNumber();
        $data['created_by'] = auth()->id();
        $contract = Contract::create($data);
        $contract->syncPlots($r->input('property_ids') ?? [$data['property_id']]);
        return redirect("/contracts/{$contract->id}")->with('flash.success', 'Contract created successfully.');
    })->name('contracts.store');

    Route::get('/contracts/{id}', function ($id) {
        $contract = Contract::with(['client', 'property', 'payments', 'installmentPlan.installments', 'plots'])->findOrFail($id);
        $contract->append('plot_list', 'balance');
        return Inertia::render('Contracts/Show', [
            'contract' => $contract,
            'channels' => PaymentChannel::where('is_active', true)->orderBy('name')->get(),
            'bankAccounts' => BankAccount::where('is_active', true)->orderBy('bank_name')->get(),
        ]);
    })->name('contracts.show');

    Route::get('/contracts/{id}/pdf', function ($id) {
        $contract = Contract::with('property', 'client', 'plots')->findOrFail($id);
        $pdf = Pdf::loadView('pdf.contract', compact('contract'));
        return $pdf->download('contract-' . $contract->contract_number . '.pdf');
    })->name('contracts.download');

    // Contract status workflow
    Route::post('/contracts/{id}/status', function (Request $r, $id) {
        $contract = Contract::findOrFail($id);
        $valid = ['draft', 'pending_approval', 'active', 'completed', 'cancelled', 'expired'];
        $data = $r->validate(['status' => 'required|in:' . implode(',', $valid)]);
        $now = now();

        $update = ['status' => $data['status']];
        if ($data['status'] === 'active') {
            $update['signed_date'] = $contract->signed_date ?? $now;
            $update['signed_by_owner'] = true;
            $update['signed_by_client'] = true;
            $update['approved_by'] = auth()->id();
            $update['approved_at'] = $now;
        }
        $contract->update($update);

        \App\Models\Activity::create([
            'user_id' => auth()->id(),
            'branch_id' => auth()->user()?->branch_id,
            'description' => "Contract {$contract->contract_number} moved to {$data['status']}",
            'type' => 'contract_status_change',
            'logable_type' => Contract::class,
            'logable_id' => $contract->id,
        ]);

        return redirect("/contracts/{$id}")->with('flash.success', 'Contract status updated to ' . $data['status'] . '.');
    })->name('contracts.status');

    Route::get('/contracts/{id}/edit', function ($id) {
        return Inertia::render('Contracts/Edit', [
            'contract' => Contract::with('plots')->findOrFail($id),
            'clients' => Client::where('status', 'active')->get(),
            'properties' => Property::whereIn('status', ['available', 'sold', 'under_contract'])->with('project')->get(),
            'propertyTypes' => PropertyType::all(),
        ]);
    })->name('contracts.edit');

    Route::put('/contracts/{id}', function (Request $r, $id) {
        $contract = Contract::findOrFail($id);
        $data = $r->validate([
            'client_id' => 'required|exists:clients,id',
            'property_id' => 'required|exists:properties,id',
            'property_ids' => 'nullable|array',
            'property_ids.*' => 'exists:properties,id',
            'type' => 'nullable',
            'total_amount' => 'required|numeric',
            'deposit_amount' => 'required|numeric',
            'start_date' => 'required|date',
        ]);
        $contract->update($data);
        $contract->syncPlots($r->input('property_ids') ?? [$data['property_id']]);
        return redirect("/contracts/{$id}")->with('flash.success', 'Contract updated successfully.');
    })->name('contracts.update');

    Route::delete('/contracts/{id}', function ($id) {
        Contract::findOrFail($id)->delete();
        return redirect('/contracts')->with('flash.success', 'Contract deleted successfully.');
    })->name('contracts.destroy');

    // Quotations
    Route::get('/quotations', function () {
        $quotations = App\Models\Quotation::with('client', 'property', 'createdBy')->orderBy('created_at', 'desc')->get();
        $stats = [
            'total' => $quotations->count(),
            'draft' => $quotations->where('status', 'draft')->count(),
            'sent' => $quotations->where('status', 'sent')->count(),
            'accepted' => $quotations->where('status', 'accepted')->count(),
            'rejected' => $quotations->where('status', 'rejected')->count(),
            'expired' => $quotations->where('status', 'expired')->count(),
        ];
        return \Inertia\Inertia::render('Quotations/Index', ['quotations' => $quotations, 'stats' => $stats]);
    })->name('quotations.index');

    Route::get('/quotations/create', function () {
        return \Inertia\Inertia::render('Quotations/Create', [
            'clients' => App\Models\Client::where('status', 'active')->get(),
            'properties' => App\Models\Property::whereIn('status', ['available', 'under_contract'])->get(),
        ]);
    })->name('quotations.create');

    Route::post('/quotations', function (Request $r) {
        $data = $r->validate([
            'client_id' => 'required|exists:clients,id',
            'property_id' => 'required|exists:properties,id',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'items' => 'nullable|json',
            'terms' => 'nullable|string',
            'valid_until' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'grand_total' => 'required|numeric|min:0',
        ]);
        $data['quotation_number'] = app(NumberGeneratorService::class)->quotationNumber();
        $data['created_by'] = auth()->id();
        $data['items'] = json_decode($data['items'] ?? '[]', true);
        $quotation = App\Models\Quotation::create($data);
        return redirect("/quotations/{$quotation->id}")->with('flash.success', 'Quotation created successfully.');
    })->name('quotations.store');

    Route::get('/quotations/{id}', function ($id) {
        return \Inertia\Inertia::render('Quotations/Show', ['quotation' => App\Models\Quotation::with('client', 'property', 'createdBy')->findOrFail($id)]);
    })->name('quotations.show');

    Route::get('/quotations/{id}/edit', function ($id) {
        return \Inertia\Inertia::render('Quotations/Edit', [
            'quotation' => App\Models\Quotation::findOrFail($id),
            'clients' => App\Models\Client::where('status', 'active')->get(),
            'properties' => App\Models\Property::whereIn('status', ['available', 'under_contract'])->get(),
        ]);
    })->name('quotations.edit');

    Route::put('/quotations/{id}', function (Request $r, $id) {
        $quotation = App\Models\Quotation::findOrFail($id);
        $data = $r->validate([
            'client_id' => 'required|exists:clients,id',
            'property_id' => 'required|exists:properties,id',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'items' => 'nullable|json',
            'terms' => 'nullable|string',
            'valid_until' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'grand_total' => 'required|numeric|min:0',
        ]);
        $data['items'] = json_decode($data['items'] ?? '[]', true);
        $quotation->update($data);
        return redirect("/quotations/{$id}")->with('flash.success', 'Quotation updated successfully.');
    })->name('quotations.update');

    Route::delete('/quotations/{id}', function ($id) {
        App\Models\Quotation::findOrFail($id)->delete();
        return redirect('/quotations')->with('flash.success', 'Quotation deleted successfully.');
    })->name('quotations.destroy');

    Route::post('/quotations/{id}/send', function ($id) {
        $q = App\Models\Quotation::with('client')->findOrFail($id);
        $q->update(['status' => 'sent', 'sent_at' => now()]);
        app(\App\Services\ActivityService::class)->log('Quotation ' . $q->quotation_number . ' sent to client', $q);
        \App\Events\QuotationSent::dispatch($q);
        return redirect()->back()->with('flash.success', 'Quotation sent successfully.');
    })->name('quotations.send');

    Route::post('/quotations/{id}/accept', function ($id) {
        $q = App\Models\Quotation::findOrFail($id);
        $q->update(['status' => 'accepted', 'accepted_at' => now()]);
        app(\App\Services\ActivityService::class)->log('Quotation ' . $q->quotation_number . ' accepted', $q);
        return redirect()->back()->with('flash.success', 'Quotation accepted.');
    })->name('quotations.accept');

    Route::post('/quotations/{id}/reject', function (Request $r, $id) {
        $q = App\Models\Quotation::findOrFail($id);
        $q->update(['status' => 'rejected', 'rejected_at' => now()]);
        app(\App\Services\ActivityService::class)->log('Quotation ' . $q->quotation_number . ' rejected: ' . $r->reason, $q);
        return redirect()->back()->with('flash.success', 'Quotation rejected.');
    })->name('quotations.reject');

    Route::get('/quotations/{id}/pdf', function ($id) {
        $q = App\Models\Quotation::with('client', 'property', 'createdBy')->findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.quotation', ['quotation' => $q]);
        return $pdf->download("quotation-{$q->quotation_number}.pdf");
    })->name('quotations.pdf');

    // Payments
    Route::get('/payments', function () {
        $payments = ContractPayment::with('contract.client')->orderBy('created_at', 'desc')->get();
        $total = $payments->where('status', 'verified')->sum('amount');
        $pending = $payments->where('status', 'pending')->sum('amount');
        return Inertia::render('Payments/Index', ['payments' => $payments, 'stats' => ['total_collected' => $total, 'pending' => $pending, 'overdue' => 0]]);
    })->name('payments.index');

    // Manual payment recording
    Route::post('/payments', function (Request $r) {
        $data = $r->validate([
            'contract_id' => 'required|exists:contracts,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:mobile_money,bank_transfer,card,cash,cheque',
            'payment_channel_id' => 'nullable|exists:payment_channels,id',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'payment_date' => 'required|date',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);
        $payment = app(\App\Services\PaymentService::class)->record([
            'contract_id' => $data['contract_id'],
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'],
            'payment_channel_id' => $data['payment_channel_id'] ?? null,
            'bank_account_id' => $data['bank_account_id'] ?? null,
            'payment_date' => $data['payment_date'],
            'reference_number' => $data['reference_number'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);
        \App\Events\PaymentReceived::dispatch($payment, $data['payment_method']);
        return redirect("/payments/{$payment->id}")->with('flash.success', 'Payment recorded successfully.');
    })->name('payments.store');

    Route::get('/payments/create', function () {
        return Inertia::render('Payments/Create', [
            'contracts' => App\Models\Contract::with('client', 'property')->orderBy('created_at', 'desc')->get(),
            'channels' => App\Models\PaymentChannel::where('is_active', true)->orderBy('name')->get(),
            'bankAccounts' => App\Models\BankAccount::where('is_active', true)->orderBy('bank_name')->get(),
        ]);
    })->name('payments.create');

    Route::get('/payments/{id}/edit', function ($id) {
        return Inertia::render('Payments/Edit', [
            'payment' => App\Models\ContractPayment::with('contract.client', 'contract.property')->findOrFail($id),
            'contracts' => App\Models\Contract::with('client', 'property')->orderBy('created_at', 'desc')->get(),
            'channels' => App\Models\PaymentChannel::where('is_active', true)->orderBy('name')->get(),
            'bankAccounts' => App\Models\BankAccount::where('is_active', true)->orderBy('bank_name')->get(),
        ]);
    })->name('payments.edit');

    Route::put('/payments/{id}', function (Request $r, $id) {
        $data = $r->validate([
            'contract_id' => 'required|exists:contracts,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:mobile_money,bank_transfer,card,cash,cheque',
            'payment_channel_id' => 'nullable|exists:payment_channels,id',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'payment_date' => 'required|date',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);
        $payment = App\Models\ContractPayment::findOrFail($id);
        $original = $payment->only(array_keys($data));
        $payment->update($data);
        app(\App\Services\AuditService::class)->log('payment_updated', $payment, $original, $payment->only(array_keys($data)));
        app(\App\Services\ActivityService::class)->log("Payment of {$payment->amount} updated for contract {$payment->contract->contract_number}", $payment);
        return redirect("/payments/{$payment->id}")->with('flash.success', 'Payment updated successfully.');
    })->name('payments.update');

    // Leads
    Route::get('/leads', function () {
        return Inertia::render('Leads/Index', ['leads' => Lead::with('assignedTo')->orderBy('created_at', 'desc')->get()]);
    })->name('leads.index');

    Route::post('/leads/import', [BulkImportController::class, 'importLeads'])->name('leads.import');

    Route::get('/leads/create', function () {
        return Inertia::render('Leads/Create');
    })->name('leads.create');

    Route::post('/leads', function (Request $r) {
        $data = $r->validate(['first_name' => 'required', 'last_name' => 'required', 'phone' => 'required', 'email' => 'nullable|email', 'source' => 'nullable', 'stage' => 'nullable', 'budget_min' => 'nullable|numeric', 'budget_max' => 'nullable|numeric', 'notes' => 'nullable']);
        Lead::create($data);
        return redirect('/leads')->with('flash.success', 'Lead created successfully.');
    })->name('leads.store');

    Route::get('/leads/kanban', function () {
        $stages = ['new', 'contacted', 'interested', 'site_visit_scheduled', 'negotiating', 'reserved', 'sold', 'lost'];
        $leadsByStage = [];
        foreach ($stages as $stage) {
            $leadsByStage[$stage] = \App\Models\Lead::where('stage', $stage)
                ->with('assignedTo')
                ->orderBy('updated_at', 'desc')
                ->get()
                ->map(fn($l) => [
                    'id' => $l->id,
                    'first_name' => $l->first_name,
                    'last_name' => $l->last_name,
                    'phone' => $l->phone,
                    'email' => $l->email,
                    'source' => $l->source,
                    'stage' => $l->stage,
                    'assigned_to' => $l->assignedTo?->name,
                    'budget_min' => $l->budget_min,
                    'budget_max' => $l->budget_max,
                    'notes' => $l->notes,
                    'created_at' => $l->created_at->diffForHumans(),
                    'property_interests' => $l->property_interests,
                ]);
        }
        $agents = \App\Models\User::whereIn('role', ['super_admin', 'ceo', 'branch_manager', 'site_officer', 'sales_officer'])
            ->orderBy('name')->get(['id', 'name']);
        return \Inertia\Inertia::render('Leads/Kanban', [
            'leadsByStage' => $leadsByStage,
            'agents' => $agents,
        ]);
    })->name('leads.kanban');

    Route::get('/leads/{id}', function ($id) {
        return Inertia::render('Leads/Show', ['lead' => Lead::with('assignedTo')->findOrFail($id)]);
    })->name('leads.show');

    Route::get('/leads/{id}/edit', function ($id) {
        return Inertia::render('Leads/Edit', ['lead' => Lead::with('assignedTo')->findOrFail($id)]);
    })->name('leads.edit');

    Route::put('/leads/{id}', function (Request $r, $id) {
        $lead = Lead::findOrFail($id);
        $data = $r->validate(['first_name' => 'required', 'last_name' => 'required', 'phone' => 'required', 'email' => 'nullable|email', 'source' => 'nullable', 'stage' => 'nullable', 'budget_min' => 'nullable|numeric', 'budget_max' => 'nullable|numeric', 'notes' => 'nullable']);
        $lead->update($data);
        return redirect("/leads/{$id}")->with('flash.success', 'Lead updated successfully.');
    })->name('leads.update');

    Route::delete('/leads/{id}', function ($id) {
        Lead::findOrFail($id)->delete();
        return redirect('/leads')->with('flash.success', 'Lead deleted successfully.');
    })->name('leads.destroy');

    Route::put('/leads/{id}/stage', function (\Illuminate\Http\Request $r, $id) {
        $lead = \App\Models\Lead::findOrFail($id);
        $r->validate(['stage' => 'required|in:new,contacted,interested,site_visit_scheduled,negotiating,reserved,sold,lost']);
        $oldStage = $lead->stage;
        $lead->update(['stage' => $r->stage]);
        \App\Models\Activity::create([
            'user_id' => auth()->id(),
            'branch_id' => auth()->user()?->branch_id,
            'description' => "Lead {$lead->full_name} moved from {$oldStage} to {$r->stage}",
            'type' => 'lead_stage_change',
            'logable_type' => \App\Models\Lead::class,
            'logable_id' => $lead->id,
        ]);
        return redirect()->back()->with('flash.success', 'Lead stage updated.');
    })->name('leads.stage');

    // Website Inquiries (from public + client portal forms)
    Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/{id}', [InquiryController::class, 'show'])->name('inquiries.show');
    Route::put('/inquiries/{id}', [InquiryController::class, 'update'])->name('inquiries.update');
    Route::delete('/inquiries/{id}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');


    // Site Visits
    Route::get('/site-visits', function () {
        return Inertia::render('SiteVisits/Index', ['visits' => SiteVisit::with('client', 'property', 'assignedOfficer')->orderBy('scheduled_date', 'desc')->get()]);
    })->name('site-visits.index');

    Route::get('/site-visits/create', function () {
        return Inertia::render('SiteVisits/Create', [
            'clients' => Client::where('status', 'active')->get(),
            'properties' => Property::all(),
            'users' => User::whereIn('role', ['site_officer', 'sales_officer', 'branch_manager'])->get(),
        ]);
    })->name('site-visits.create');

    Route::post('/site-visits', function (Request $r) {
        $data = $r->validate(['client_id' => 'required|exists:clients,id', 'property_id' => 'required|exists:properties,id', 'scheduled_date' => 'required|date', 'scheduled_time' => 'required', 'assigned_officer' => 'required|exists:users,id', 'notes' => 'nullable']);
        $data['scheduled_by'] = auth()->id();
        $data['visit_number'] = app(NumberGeneratorService::class)->visitNumber();
        $data['status'] = 'scheduled';
        $visit = SiteVisit::create($data);
        \App\Events\SiteVisitScheduled::dispatch($visit);
        return redirect('/site-visits')->with('flash.success', 'Site visit scheduled successfully.');
    })->name('site-visits.store');

    Route::get('/site-visits/{id}', function ($id) {
        return Inertia::render('SiteVisits/Show', ['visit' => SiteVisit::with('client', 'property', 'assignedOfficer', 'scheduledBy')->findOrFail($id)]);
    })->name('site-visits.show');

    Route::get('/site-visits/{id}/edit', function ($id) {
        return Inertia::render('SiteVisits/Edit', [
            'visit' => SiteVisit::findOrFail($id),
            'clients' => Client::where('status', 'active')->get(),
            'properties' => Property::all(),
            'users' => User::whereIn('role', ['site_officer', 'sales_officer', 'branch_manager'])->get(),
        ]);
    })->name('site-visits.edit');

    Route::put('/site-visits/{id}', function (Request $r, $id) {
        $visit = SiteVisit::findOrFail($id);
        $data = $r->validate(['client_id' => 'required|exists:clients,id', 'property_id' => 'required|exists:properties,id', 'scheduled_date' => 'required|date', 'scheduled_time' => 'required', 'assigned_officer' => 'required|exists:users,id', 'notes' => 'nullable', 'status' => 'nullable']);
        $visit->update($data);
        return redirect("/site-visits/{$id}")->with('flash.success', 'Site visit updated successfully.');
    })->name('site-visits.update');

    Route::delete('/site-visits/{id}', function ($id) {
        SiteVisit::findOrFail($id)->delete();
        return redirect('/site-visits')->with('flash.success', 'Site visit deleted successfully.');
    })->name('site-visits.destroy');

    // Reservations
    Route::get('/reservations', function () {
        $reservations = App\Models\Reservation::with('client', 'property')->orderBy('created_at', 'desc')->get();
        $stats = [
            'total' => $reservations->count(),
            'pending' => $reservations->where('status', 'pending')->count(),
            'confirmed' => $reservations->where('status', 'confirmed')->count(),
            'cancelled' => $reservations->where('status', 'cancelled')->count(),
            'expired' => $reservations->where('status', 'expired')->count(),
        ];
        return \Inertia\Inertia::render('Reservations/Index', ['reservations' => $reservations, 'stats' => $stats]);
    })->name('reservations.index');

    Route::get('/reservations/create', function () {
        return \Inertia\Inertia::render('Reservations/Create', [
            'clients' => App\Models\Client::where('status', 'active')->get(),
            'properties' => App\Models\Property::whereIn('status', ['available', 'under_contract'])->get(),
        ]);
    })->name('reservations.create');

    Route::post('/reservations', function (Request $r) {
        $data = $r->validate([
            'client_id' => 'required|exists:clients,id',
            'property_id' => 'required|exists:properties,id',
            'reservation_fee' => 'required|numeric|min:0',
            'expires_at' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        $data['reservation_number'] = app(NumberGeneratorService::class)->reservationNumber();
        $data['processed_by'] = auth()->id();
        $reservation = App\Models\Reservation::create($data);
        return redirect("/reservations/{$reservation->id}")->with('flash.success', 'Reservation created successfully.');
    })->name('reservations.store');

    Route::get('/reservations/{id}', function ($id) {
        return \Inertia\Inertia::render('Reservations/Show', ['reservation' => App\Models\Reservation::with('client', 'property')->findOrFail($id)]);
    })->name('reservations.show');

    Route::get('/reservations/{id}/edit', function ($id) {
        return \Inertia\Inertia::render('Reservations/Edit', [
            'reservation' => App\Models\Reservation::with('client', 'property')->findOrFail($id),
            'clients' => App\Models\Client::where('status', 'active')->get(),
            'properties' => App\Models\Property::whereIn('status', ['available', 'under_contract', 'reserved', 'sold'])->get(),
        ]);
    })->name('reservations.edit');

    Route::put('/reservations/{id}', function (Request $r, $id) {
        $data = $r->validate([
            'client_id' => 'required|exists:clients,id',
            'property_id' => 'required|exists:properties,id',
            'reservation_fee' => 'required|numeric|min:0',
            'expires_at' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        $reservation = App\Models\Reservation::findOrFail($id);
        $reservation->update($data);
        app(\App\Services\ActivityService::class)->log('Reservation ' . $reservation->reservation_number . ' updated', $reservation);
        return redirect("/reservations/{$reservation->id}")->with('flash.success', 'Reservation updated successfully.');
    })->name('reservations.update');

    Route::post('/reservations/{id}/confirm', function ($id) {
        $r = App\Models\Reservation::with('client', 'property')->findOrFail($id);
        $r->update(['status' => 'confirmed', 'confirmed_at' => now()]);
        app(\App\Services\ActivityService::class)->log('Reservation ' . $r->reservation_number . ' confirmed', $r);
        \App\Events\ReservationConfirmed::dispatch($r);
        return redirect()->back()->with('flash.success', 'Reservation confirmed.');
    })->name('reservations.confirm');

    Route::post('/reservations/{id}/cancel', function (Request $rq, $id) {
        $r = App\Models\Reservation::findOrFail($id);
        $data = ['status' => 'cancelled', 'cancelled_at' => now()];
        if ($rq->reason) $data['cancellation_reason'] = $rq->reason;
        $r->update($data);
        app(\App\Services\ActivityService::class)->log('Reservation ' . $r->reservation_number . ' cancelled', $r);
        return redirect()->back()->with('flash.success', 'Reservation cancelled.');
    })->name('reservations.cancel');

    Route::post('/reservations/{id}/convert-to-contract', function ($id) {
        $res = App\Models\Reservation::with('client', 'property')->findOrFail($id);
        $contract = App\Models\Contract::create([
            'contract_number' => app(NumberGeneratorService::class)->contractNumber(),
            'property_id' => $res->property_id,
            'client_id' => $res->client_id,
            'type' => 'sale',
            'status' => 'draft',
            'total_amount' => $res->property->price ?? 0,
            'deposit_amount' => $res->reservation_fee,
            'start_date' => now(),
            'created_by' => auth()->id(),
        ]);
        app(\App\Services\ActivityService::class)->log('Contract ' . $contract->contract_number . ' created from reservation ' . $res->reservation_number, $contract);
        return redirect("/contracts/{$contract->id}")->with('flash.success', 'Contract created from reservation.');
    })->name('reservations.convert-to-contract');

    // Payments
    Route::get('/payments/{id}', function ($id) {
        $payment = ContractPayment::with(
            'contract.client',
            'contract.property',
            'contract.installmentPlan.installments',
            'contract.payments',
            'receivedBy',
            'verifiedBy',
            'channel',
            'bankAccount'
        )->findOrFail($id);
        $contract = $payment->contract;
        return Inertia::render('Payments/Show', [
            'payment' => $payment,
            'contractStats' => [
                'total_amount' => $contract->total_amount,
                'total_paid' => $contract->payments->where('status', 'verified')->sum('amount'),
                'balance' => max(0, $contract->total_amount - $contract->payments->where('status', 'verified')->sum('amount')),
                'installment_count' => $contract->installmentPlan ? $contract->installmentPlan->installments->count() : 0,
                'next_installment' => $contract->installmentPlan?->installments->where('status', 'pending')->sortBy('due_date')->first(),
            ],
        ]);
    })->name('payments.show');

    Route::post('/payments/{id}/verify', function ($id) {
        $payment = ContractPayment::findOrFail($id);
        if ($payment->status !== 'pending') {
            return redirect()->back()->with('flash.error', 'Only pending payments can be verified.');
        }
        app(\App\Services\PaymentService::class)->verify($payment);
        return redirect("/payments/{$payment->id}")->with('flash.success', 'Payment verified successfully.');
    })->name('payments.verify');

    Route::post('/payments/{id}/receipt', function ($id) {
        $payment = ContractPayment::with('contract.client', 'contract.property')->findOrFail($id);
        app(\App\Services\ActivityService::class)->log('Payment receipt downloaded', $payment);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.payment_receipt', compact('payment'));
        return $pdf->download('receipt-' . ($payment->reference_number ?? 'payment-' . $payment->id) . '.pdf');
    })->name('payments.receipt');

    Route::delete('/payments/{id}', function ($id) {
        ContractPayment::findOrFail($id)->delete();
        return redirect('/payments')->with('flash.success', 'Payment deleted successfully.');
    })->name('payments.destroy');

    // Projects (admin)
    Route::get('/projects', function () {
        $projects = Project::with('branch')->withCount('properties')->orderBy('created_at', 'desc')->paginate(9);
        return Inertia::render('Projects/Index', [
            'projects' => $projects,
            'totalProjects' => Project::count(),
            'activeProjects' => Project::where('status', 'active')->count(),
            'completedProjects' => Project::where('status', 'completed')->count(),
        ]);
    })->name('projects.index');

    Route::get('/projects/create', function () {
        return Inertia::render('Projects/Create', ['branches' => Branch::orderBy('name')->get()]);
    })->name('projects.create');

    Route::post('/projects', function (Request $r) {
        $data = $r->validate(['name' => 'required', 'description' => 'nullable', 'region' => 'required', 'district' => 'required', 'status' => 'nullable', 'branch_id' => 'nullable|exists:branches,id', 'start_date' => 'nullable|date', 'end_date' => 'nullable|date']);
        Project::create($data);
        return redirect('/projects')->with('flash.success', 'Project created successfully.');
    })->name('projects.store');

    Route::get('/projects/{id}', function ($id) {
        $project = Project::with('branch', 'properties.propertyType', 'properties.images', 'mapSections')->findOrFail($id);
        $plots = $project->properties->map(fn($p) => [
            'id' => $p->id,
            'plot_number' => $p->plot_number,
            'name' => $p->name,
            'size' => $p->size,
            'size_unit' => $p->size_unit,
            'price' => $p->price,
            'status' => $p->status,
            'latitude' => $p->latitude,
            'longitude' => $p->longitude,
            'boundary_coordinates' => $p->boundary_coordinates,
            'type' => $p->propertyType?->name,
            'category' => $p->category,
            'featured_image' => $p->featured_image,
            'images' => $p->images->map(fn($i) => $i->path)->values(),
        ])->values();
        return Inertia::render('Projects/Show', [
            'project' => $project,
            'plots' => $plots,
        ]);
    })->name('projects.show');

    Route::get('/projects/{id}/edit', function ($id) {
        return Inertia::render('Projects/Edit', [
            'project' => Project::findOrFail($id),
            'branches' => Branch::orderBy('name')->get(),
        ]);
    })->name('projects.edit');

    Route::put('/projects/{id}', function (Request $r, $id) {
        $project = Project::findOrFail($id);
        $data = $r->validate(['name' => 'required', 'description' => 'nullable', 'region' => 'required', 'district' => 'required', 'status' => 'nullable', 'branch_id' => 'nullable|exists:branches,id', 'start_date' => 'nullable|date', 'end_date' => 'nullable|date']);
        $project->update($data);
        return redirect("/projects/{$id}")->with('flash.success', 'Project updated successfully.');
    })->name('projects.update');

    Route::delete('/projects/{id}', function ($id) {
        Project::findOrFail($id)->delete();
        return redirect('/projects')->with('flash.success', 'Project deleted successfully.');
    })->name('projects.destroy');

    Route::post('/projects/{id}/map-sections', [\App\Http\Controllers\ProjectMapSectionController::class, 'store'])->name('projects.map-sections.store');
    Route::put('/projects/{id}/map-sections/{section}', [\App\Http\Controllers\ProjectMapSectionController::class, 'update'])->name('projects.map-sections.update');
    Route::delete('/projects/{id}/map-sections/{section}', [\App\Http\Controllers\ProjectMapSectionController::class, 'destroy'])->name('projects.map-sections.destroy');

    // Branches
    Route::get('/branches', function () {
        return Inertia::render('Branches/Index', ['branches' => Branch::orderBy('name')->paginate(9)]);
    })->name('branches.index');

    Route::get('/branches/create', function () {
        return Inertia::render('Branches/Create');
    })->name('branches.create');

    Route::post('/branches', function (Request $r) {
        $data = $r->validate(['name' => 'required', 'type' => 'nullable', 'region' => 'required', 'district' => 'required', 'phone' => 'nullable', 'email' => 'nullable|email']);
        Branch::create($data);
        return redirect('/branches')->with('flash.success', 'Branch created successfully.');
    })->name('branches.store');

    Route::get('/branches/{id}', function ($id) {
        $branch = Branch::with('projects.properties', 'projects.assignments.employee', 'users')
            ->findOrFail($id);
        return Inertia::render('Branches/Show', [
            'branch' => $branch,
            'projects' => $branch->projects,
        ]);
    })->name('branches.show');

    Route::get('/branches/{id}/edit', function ($id) {
        return Inertia::render('Branches/Edit', ['branch' => Branch::findOrFail($id)]);
    })->name('branches.edit');

    Route::put('/branches/{id}', function (Request $r, $id) {
        $branch = Branch::findOrFail($id);
        $data = $r->validate(['name' => 'required', 'type' => 'nullable', 'region' => 'required', 'district' => 'required', 'phone' => 'nullable', 'email' => 'nullable|email']);
        $branch->update($data);
        return redirect("/branches/{$id}")->with('flash.success', 'Branch updated successfully.');
    })->name('branches.update');

    Route::delete('/branches/{id}', function ($id) {
        Branch::findOrFail($id)->delete();
        return redirect('/branches')->with('flash.success', 'Branch deleted successfully.');
    })->name('branches.destroy');

    // Support Tickets
    Route::get('/tickets', function () {
        return Inertia::render('Tickets/Index', ['tickets' => SupportTicket::with('client')->orderBy('created_at', 'desc')->get()]);
    })->name('tickets.index');

    Route::get('/tickets/create', function () {
        return Inertia::render('Tickets/Create', ['clients' => Client::where('status', 'active')->get()]);
    })->name('tickets.create');

    Route::post('/tickets', function (Request $r) {
        $data = $r->validate(['client_id' => 'required|exists:clients,id', 'subject' => 'required', 'message' => 'required', 'priority' => 'nullable']);
        $ticket = SupportTicket::create($data);
        $ticket->replies()->create(['user_id' => auth()->id(), 'message' => $data['message']]);
        return redirect("/tickets/{$ticket->id}")->with('flash.success', 'Ticket created successfully.');
    })->name('tickets.store');

    Route::get('/tickets/{id}', function ($id) {
        return Inertia::render('Tickets/Show', ['ticket' => SupportTicket::with('client', 'replies.user')->findOrFail($id)]);
    })->name('tickets.show');

    Route::post('/tickets/{id}/reply', function (Request $r, $id) {
        $ticket = SupportTicket::findOrFail($id);
        $message = $r->validate(['message' => 'required']);
        $ticket->replies()->create(['user_id' => auth()->id(), 'message' => $message['message']]);
        $ticket->update(['status' => 'in_progress']);
        return back()->with('flash.success', 'Reply sent.');
    })->name('tickets.reply');

    Route::get('/tickets/{id}/edit', function ($id) {
        return Inertia::render('Tickets/Edit', [
            'ticket' => SupportTicket::with('client')->findOrFail($id),
            'clients' => Client::where('status', 'active')->get(),
        ]);
    })->name('tickets.edit');

    Route::put('/tickets/{id}', function (Request $r, $id) {
        $ticket = SupportTicket::findOrFail($id);
        $data = $r->validate(['client_id' => 'required|exists:clients,id', 'subject' => 'required', 'priority' => 'nullable', 'status' => 'nullable']);
        $ticket->update($data);
        return redirect("/tickets/{$id}")->with('flash.success', 'Ticket updated successfully.');
    })->name('tickets.update');

    Route::delete('/tickets/{id}', function ($id) {
        SupportTicket::findOrFail($id)->delete();
        return redirect('/tickets')->with('flash.success', 'Ticket deleted successfully.');
    })->name('tickets.destroy');
});

    // Client Portal
    Route::prefix('client')->name('client.')->middleware(['auth', 'verified', 'role:client'])->group(function () {
        Route::get('/dashboard', [ClientPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [ClientPortalController::class, 'profile'])->name('profile');
        Route::post('/profile', [ClientPortalController::class, 'profileUpdate'])->name('profile.update');
        Route::get('/properties/{id}', [ClientPortalController::class, 'propertyDetail'])->name('properties.detail');
        Route::get('/properties', [ClientPortalController::class, 'properties'])->name('properties');
        Route::get('/contracts', [ClientPortalController::class, 'contracts'])->name('contracts');
        Route::get('/contracts/{id}', [ClientPortalController::class, 'contractDetail'])->name('contracts.detail');
        Route::get('/contracts/{id}/pdf', [ClientPortalController::class, 'contractDownloadPdf'])->name('contracts.pdf');
        Route::get('/payments/{id}/receipt', [ClientPortalController::class, 'paymentReceipt'])->name('payments.receipt');
        Route::get('/documents', [ClientPortalController::class, 'documents'])->name('documents');
        Route::post('/documents/upload', [ClientPortalController::class, 'documentUpload'])->name('documents.upload');
        Route::get('/tickets', [ClientPortalController::class, 'tickets'])->name('tickets');
        Route::get('/tickets/create', [ClientPortalController::class, 'ticketCreate'])->name('tickets.create');
        Route::post('/tickets', [ClientPortalController::class, 'ticketStore'])->name('tickets.store');
        Route::get('/visits', [ClientPortalController::class, 'siteVisits'])->name('visits');
        Route::post('/visits/{id}/cancel', [ClientPortalController::class, 'visitCancel'])->name('visits.cancel');
        Route::post('/visits/{id}/reschedule', [ClientPortalController::class, 'visitReschedule'])->name('visits.reschedule');
        Route::get('/routes', [ClientPortalController::class, 'routes'])->name('routes');
        Route::post('/routes/subscribe', [ClientPortalController::class, 'routeSubscribe'])->name('routes.subscribe');
        Route::post('/routes/{id}/unsubscribe', [ClientPortalController::class, 'routeUnsubscribe'])->name('routes.unsubscribe');
        Route::get('/routes/ticket/{booking}', [ClientPortalController::class, 'downloadTicket'])->name('routes.ticket');
        Route::post('/pay', [ClientPortalController::class, 'pay'])->name('pay');
        Route::post('/book-visit', [ClientPortalController::class, 'bookVisit'])->name('book-visit');
        Route::post('/properties/{id}/save', [ClientPortalController::class, 'toggleSaveProperty'])->name('properties.save');
        Route::post('/reservations', [ClientPortalController::class, 'reservationStore'])->name('reservations.store');
        Route::post('/offers', [ClientPortalController::class, 'offerStore'])->name('offers.store');
        Route::post('/offers/{id}/accept-counter', [ClientPortalController::class, 'acceptCounter'])->name('offers.accept-counter');
        Route::get('/offers', [ClientPortalController::class, 'offers'])->name('offers');
        Route::get('/projects/{id}', [ClientPortalController::class, 'projectDetail'])->name('projects.detail');

        // Redirects for removed pages
        Route::redirect('/payments', '/client/contracts')->name('payments');
        Route::get('/reservations', [ClientPortalController::class, 'reservations'])->name('reservations');
        Route::redirect('/quotations', '/client/contracts')->name('quotations');
        Route::redirect('/saved', '/client/properties')->name('saved');
        Route::redirect('/quotations/{id}/respond', '/client/contracts')->name('quotations.respond');
    });

    // Public ticket verification (scan QR code)
    Route::get('/ticket/verify/{ticket}', function ($ticket) {
        $booking = \App\Models\RouteBooking::where('ticket_number', $ticket)
            ->with('visitRoute.property', 'client')
            ->first();
        if (!$booking) {
            return Inertia::render('Public/TicketVerify', ['valid' => false, 'message' => 'Invalid ticket number.']);
        }

        $isExpired = $booking->visitRoute && $booking->visitRoute->scheduled_date?->isPast();
        $displayStatus = $isExpired ? 'expired' : $booking->status;

        return Inertia::render('Public/TicketVerify', [
            'valid' => true,
            'booking' => [
                'ticket_number' => $booking->ticket_number,
                'status' => $displayStatus,
                'is_expired' => $isExpired,
                'client_name' => $booking->client?->full_name ?? $booking->client?->first_name ?? 'N/A',
                'client_email' => $booking->client?->email ?? 'N/A',
                'client_phone' => $booking->client?->phone ?? $booking->client?->phone_number ?? 'N/A',
                'route_title' => $booking->visitRoute->title ?? 'N/A',
                'property_name' => $booking->visitRoute->property->name ?? 'N/A',
                'scheduled_date' => $booking->visitRoute->scheduled_date?->format('d M Y'),
                'scheduled_time' => $booking->visitRoute->scheduled_time?->format('H:i'),
                'pickup_point' => $booking->visitRoute->pickup_point ?? 'N/A',
                'pickup_time' => $booking->visitRoute->pickup_time?->format('H:i'),
            ],
        ]);
    })->name('ticket.verify');

    // Admin backend (staff roles only)
    Route::middleware(['auth', 'verified', 'scope.branch', 'module.access'])->group(function () {

    // Settings
    Route::get('/settings/profile', [ProfileController::class, 'edit'])->name('settings.profile');
    Route::put('/settings/profile', [ProfileController::class, 'update'])->name('settings.profile.update');
    Route::get('/settings/users', [SettingsUserController::class, 'index'])->name('settings.users.index');
    Route::get('/settings/users/create', [SettingsUserController::class, 'create'])->name('settings.users.create');
    Route::post('/settings/users', [SettingsUserController::class, 'store'])->name('settings.users.store');
    Route::get('/settings/users/{id}/edit', [SettingsUserController::class, 'edit'])->name('settings.users.edit');
    Route::put('/settings/users/{id}', [SettingsUserController::class, 'update'])->name('settings.users.update');
    Route::delete('/settings/users/{id}', [SettingsUserController::class, 'destroy'])->name('settings.users.destroy');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/contracts', [ReportController::class, 'contracts'])->name('reports.contracts');
    Route::get('/reports/payments', [ReportController::class, 'payments'])->name('reports.payments');
    Route::get('/reports/leads', [ReportController::class, 'leads'])->name('reports.leads');
    Route::get('/reports/advanced', [\App\Http\Controllers\AdvancedReportController::class, 'index'])->name('reports.advanced');

    // Customer Chart (plots / mikataba per client)
    Route::get('/reports/customer-chart', [\App\Http\Controllers\ReportController::class, 'customerChart'])->name('reports.customer-chart');
    Route::get('/reports/customer-chart/pdf', [\App\Http\Controllers\ReportController::class, 'customerChartPdf'])->name('reports.customer-chart.pdf');
    Route::get('/reports/customer-chart/csv', [\App\Http\Controllers\ReportController::class, 'customerChartCsv'])->name('reports.customer-chart.csv');

    // Advanced Analytics data endpoints (session auth, not API tokens)
    Route::get('/reports-api/branch-pnl', [\App\Http\Controllers\AdvancedReportController::class, 'branchPnl']);
    Route::get('/reports-api/agent-performance', [\App\Http\Controllers\AdvancedReportController::class, 'agentPerformance']);
    Route::get('/reports-api/sales-forecast', [\App\Http\Controllers\AdvancedReportController::class, 'salesForecast']);
    Route::get('/reports-api/property-analytics', [\App\Http\Controllers\AdvancedReportController::class, 'propertyAnalytics']);

    // Notifications
    Route::get('/settings/notifications', [NotificationPreferenceController::class, 'index'])->name('settings.notifications');
    Route::put('/settings/notifications', [NotificationPreferenceController::class, 'update'])->name('settings.notifications.update');

    // WhatsApp Settings
    Route::get('/settings/whatsapp', function () {
        return \Inertia\Inertia::render('Settings/WhatsApp', [
            'configured' => config('services.whatsapp.token') && config('services.whatsapp.phone_number_id'),
        ]);
    })->name('settings.whatsapp');

    Route::post('/settings/whatsapp/test', function (\Illuminate\Http\Request $r) {
        $r->validate(['phone' => 'required', 'message' => 'required']);
        $whatsapp = new \App\Services\WhatsAppService();
        $result = $whatsapp->sendMessage($r->phone, $r->message);
        return redirect()->back()->with('flash.success', $result['status'] === 'sent' ? 'Message sent!' : 'Message skipped (not configured).');
    })->name('settings.whatsapp.test');

    // Activity Log
    Route::get('/activity-log', function () {
        $user = auth()->user();
        return \Inertia\Inertia::render('ActivityLog', [
            'activities' => \App\Models\Activity::with('user')
                ->when(
                    $user->branch_id && !in_array($user->role, ['super_admin', 'ceo', 'director']),
                    fn ($q) => $q->where('branch_id', $user->branch_id)
                )->latest()->paginate(20),
        ]);
    })->name('activity-log');

    // Settings - Roles
    Route::get('/settings/roles', [RoleController::class, 'index'])->name('settings.roles.index');
    Route::get('/settings/roles/{id}/edit', [RoleController::class, 'edit'])->name('settings.roles.edit');
    Route::put('/settings/roles/{id}', [RoleController::class, 'update'])->name('settings.roles.update');

    // Settings - Blog Posts
    Route::get('/settings/blog', [BlogController::class, 'index'])->name('settings.blog.index');
    Route::get('/settings/blog/create', [BlogController::class, 'create'])->name('settings.blog.create');
    Route::post('/settings/blog', [BlogController::class, 'store'])->name('settings.blog.store');
    Route::get('/settings/blog/{id}/edit', [BlogController::class, 'edit'])->name('settings.blog.edit');
    Route::put('/settings/blog/{id}', [BlogController::class, 'update'])->name('settings.blog.update');
    Route::delete('/settings/blog/{id}', [BlogController::class, 'destroy'])->name('settings.blog.destroy');

    // Settings: Payment Channels
    Route::get('/settings/channels', [PaymentChannelController::class, 'index'])->name('settings.channels.index');
    Route::get('/settings/channels/create', [PaymentChannelController::class, 'create'])->name('settings.channels.create');
    Route::post('/settings/channels', [PaymentChannelController::class, 'store'])->name('settings.channels.store');
    Route::get('/settings/channels/{channel}/edit', [PaymentChannelController::class, 'edit'])->name('settings.channels.edit');
    Route::put('/settings/channels/{channel}', [PaymentChannelController::class, 'update'])->name('settings.channels.update');
    Route::delete('/settings/channels/{channel}', [PaymentChannelController::class, 'destroy'])->name('settings.channels.destroy');

    // Settings: Bank Accounts
    Route::get('/settings/banks', [BankAccountController::class, 'index'])->name('settings.banks.index');
    Route::get('/settings/banks/create', [BankAccountController::class, 'create'])->name('settings.banks.create');
    Route::post('/settings/banks', [BankAccountController::class, 'store'])->name('settings.banks.store');
    Route::get('/settings/banks/{bankAccount}/edit', [BankAccountController::class, 'edit'])->name('settings.banks.edit');
    Route::put('/settings/banks/{bankAccount}', [BankAccountController::class, 'update'])->name('settings.banks.update');
    Route::delete('/settings/banks/{bankAccount}', [BankAccountController::class, 'destroy'])->name('settings.banks.destroy');

    // HR: Employees
    Route::get('/hr/employees', [EmployeeController::class, 'index'])->name('hr.employees.index');
    Route::get('/hr/employees/create', [EmployeeController::class, 'create'])->name('hr.employees.create');
    Route::post('/hr/employees', [EmployeeController::class, 'store'])->name('hr.employees.store');
    Route::get('/hr/employees/{id}', [EmployeeController::class, 'show'])->name('hr.employees.show');
    Route::get('/hr/employees/{id}/edit', [EmployeeController::class, 'edit'])->name('hr.employees.edit');
    Route::put('/hr/employees/{id}', [EmployeeController::class, 'update'])->name('hr.employees.update');
    Route::delete('/hr/employees/{id}', [EmployeeController::class, 'destroy'])->name('hr.employees.destroy');
    Route::post('/hr/employees/{id}/documents', [EmployeeController::class, 'uploadDocument'])->name('hr.employees.documents.upload');

    // HR: Attendance
    Route::get('/hr/attendance', [AttendanceController::class, 'index'])->name('hr.attendance.index');
    Route::post('/hr/attendance', [AttendanceController::class, 'store'])->name('hr.attendance.store');

    // HR: Leave
    Route::get('/hr/leaves', [LeaveController::class, 'index'])->name('hr.leaves.index');
    Route::get('/hr/leaves/create', [LeaveController::class, 'create'])->name('hr.leaves.create');
    Route::post('/hr/leaves', [LeaveController::class, 'store'])->name('hr.leaves.store');
    Route::post('/hr/leaves/{id}/approve', [LeaveController::class, 'approve'])->name('hr.leaves.approve');
    Route::post('/hr/leaves/{id}/reject', [LeaveController::class, 'reject'])->name('hr.leaves.reject');

    // HR: Payroll
    Route::get('/hr/payroll', [PayrollController::class, 'index'])->name('hr.payroll.index');
    Route::get('/hr/payroll/reports', [PayrollController::class, 'summary'])->name('hr.payroll.reports');
    Route::get('/hr/payroll/bank-export', [PayrollController::class, 'bankExport'])->name('hr.payroll.bank-export');
    Route::post('/hr/payroll/generate', [PayrollController::class, 'generate'])->name('hr.payroll.generate');
    Route::get('/hr/payroll/{id}', [PayrollController::class, 'show'])->name('hr.payroll.show');
    Route::get('/hr/payroll/{id}/pdf', [PayrollController::class, 'downloadPayslip'])->name('hr.payroll.pdf');
    Route::put('/hr/payroll/{id}', [PayrollController::class, 'update'])->name('hr.payroll.update');
    Route::post('/hr/payroll/{id}/mark-paid', [PayrollController::class, 'markPaid'])->name('hr.payroll.mark-paid');

    // Expenses
    Route::get('/expenses', function (Request $r) {
        $query = App\Models\Expense::with('branch');
        if ($search = $r->search) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }
        if ($cat = $r->category) $query->where('category', $cat);
        if ($branch = $r->branch) $query->where('branch_id', $branch);
        $expenses = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        $allExpenses = App\Models\Expense::all();
        $stats = ['total' => $allExpenses->count(), 'total_amount' => $allExpenses->sum('amount'), 'this_month' => $allExpenses->where('incurred_date', '>=', now()->startOfMonth())->sum('amount'), 'categories' => $allExpenses->pluck('category')->unique()->count()];
        $categories = \App\Models\Expense::distinct()->pluck('category')->filter()->values();
        return \Inertia\Inertia::render('Expenses/Index', ['expenses' => $expenses, 'stats' => $stats, 'categories' => $categories, 'branches' => \App\Models\Branch::orderBy('name')->get(), 'filters' => $r->only('search', 'category', 'branch')]);
    })->name('expenses.index');

    Route::get('/expenses/create', function () {
        return \Inertia\Inertia::render('Expenses/Create', [
            'branches' => \App\Models\Branch::orderBy('name')->get(),
            'categories' => ['Marketing', 'Utilities', 'Transport', 'Office Supplies', 'Salaries', 'Maintenance', 'Food & Entertainment', 'Other'],
            'channels' => \App\Models\PaymentChannel::where('is_active', true)->orderBy('name')->get(),
            'bankAccounts' => \App\Models\BankAccount::where('is_active', true)->orderBy('bank_name')->get(),
        ]);
    })->name('expenses.create');

    Route::post('/expenses', function (Request $r) {
        $data = $r->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'category' => 'required',
            'description' => 'required',
            'amount' => 'required|numeric|min:0',
            'incurred_date' => 'required|date',
            'payment_channel_id' => 'nullable|exists:payment_channels,id',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'reference_number' => 'nullable|string|max:255',
        ]);
        $data['created_by'] = auth()->id();
        $expense = \App\Models\Expense::create($data);
        app(\App\Services\JournalAutoPoster::class)->postExpense($expense);
        return redirect('/expenses')->with('flash.success', 'Expense recorded successfully.');
    })->name('expenses.store');

    Route::get('/expenses/{id}', function ($id) {
        $expense = App\Models\Expense::with('branch', 'createdBy', 'approvedBy', 'channel', 'bankAccount')->findOrFail($id);
        return \Inertia\Inertia::render('Expenses/Show', ['expense' => $expense]);
    })->name('expenses.show');

    Route::get('/expenses/{id}/edit', function ($id) {
        $expense = App\Models\Expense::with('channel', 'bankAccount')->findOrFail($id);
        return \Inertia\Inertia::render('Expenses/Edit', [
            'expense' => $expense,
            'branches' => \App\Models\Branch::orderBy('name')->get(),
            'categories' => ['Marketing', 'Utilities', 'Transport', 'Office Supplies', 'Salaries', 'Maintenance', 'Food & Entertainment', 'Other'],
            'channels' => \App\Models\PaymentChannel::where('is_active', true)->orderBy('name')->get(),
            'bankAccounts' => \App\Models\BankAccount::where('is_active', true)->orderBy('bank_name')->get(),
        ]);
    })->name('expenses.edit');

    Route::put('/expenses/{id}', function (Request $r, $id) {
        $expense = App\Models\Expense::findOrFail($id);
        $data = $r->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'category' => 'required',
            'description' => 'required',
            'amount' => 'required|numeric|min:0',
            'incurred_date' => 'required|date',
            'payment_channel_id' => 'nullable|exists:payment_channels,id',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'reference_number' => 'nullable|string|max:255',
        ]);
        $expense->update($data);
        app(\App\Services\JournalAutoPoster::class)->postExpense($expense);
        return redirect("/expenses/{$id}")->with('flash.success', 'Expense updated successfully.');
    })->name('expenses.update');

    Route::delete('/expenses/{id}', function ($id) {
        \App\Models\Expense::findOrFail($id)->delete();
        return redirect('/expenses')->with('flash.success', 'Expense deleted.');
    })->name('expenses.destroy');

    // Commissions
    Route::get('/commissions', function () {
        $commissions = App\Models\Commission::with('employee', 'approvedBy', 'deal')->orderBy('created_at', 'desc')->get()->map(fn($c) => [
            'id' => $c->id,
            'employee_id' => $c->employee_id,
            'deal_type' => $c->deal_type ? class_basename($c->deal_type) : '-',
            'deal_id' => $c->deal_id,
            'deal_reference' => $c->deal?->contract_number ?? $c->deal?->reservation_number ?? $c->deal?->quotation_number ?? $c->deal?->id ?? '-',
            'commission_rate' => $c->commission_rate,
            'commission_amount' => $c->commission_amount,
            'status' => $c->status,
            'employee' => $c->employee,
        ]);
        $stats = ['total' => $commissions->count(), 'pending_amount' => $commissions->whereIn('status', ['pending', 'approved'])->sum('commission_amount'), 'paid_amount' => $commissions->where('status', 'paid')->sum('commission_amount'), 'agents' => $commissions->pluck('employee_id')->unique()->count()];
        $employees = \App\Models\Employee::orderBy('first_name')->get(['id', 'first_name', 'last_name']);
        return \Inertia\Inertia::render('Commissions/Index', ['commissions' => $commissions, 'stats' => $stats, 'employees' => $employees]);
    })->name('commissions.index');

    Route::post('/commissions/{id}/approve', function ($id) {
        $c = \App\Models\Commission::findOrFail($id);
        $c->update(['status' => 'approved', 'approved_by' => auth()->id()]);
        return redirect()->back()->with('flash.success', 'Commission approved.');
    })->name('commissions.approve');

    Route::post('/commissions/{id}/pay', function ($id) {
        $c = \App\Models\Commission::findOrFail($id);
        $c->update(['status' => 'paid', 'paid_at' => now()]);
        return redirect()->back()->with('flash.success', 'Commission marked as paid.');
    })->name('commissions.pay');

    // Installments
    Route::get('/contracts/{id}/installments', function ($id) {
        $contract = \App\Models\Contract::findOrFail($id);
        $plan = \App\Models\InstallmentPlan::where('contract_id', $id)->first();
        $installments = $plan ? \App\Models\Installment::where('installment_plan_id', $plan->id)->orderBy('installment_number')->get() : [];
        return \Inertia\Inertia::render('Installments/Index', ['contract' => $contract, 'plan' => $plan, 'installments' => $installments]);
    })->name('contracts.installments');

    // Accounting
    Route::prefix('accounting')->name('accounting.')->group(function () {
        Route::get('/', [AccountingController::class, 'index'])->name('index');
        Route::get('/profit-loss', [AccountingController::class, 'profitLoss'])->name('profit-loss');
        Route::get('/balance-sheet', [AccountingController::class, 'balanceSheet'])->name('balance-sheet');
        Route::get('/trial-balance', [AccountingController::class, 'trialBalance'])->name('trial-balance');
        Route::get('/cash-flow', [AccountingController::class, 'cashFlow'])->name('cash-flow');

        // Report PDF download
        Route::get('/reports/{type}/pdf', [AccountingController::class, 'downloadPdf'])->name('reports.pdf');

        // Chart of Accounts
        Route::get('/accounts', [ChartOfAccountController::class, 'index'])->name('accounts.index');
        Route::get('/accounts/create', [ChartOfAccountController::class, 'create'])->name('accounts.create');
        Route::post('/accounts', [ChartOfAccountController::class, 'store']);
        Route::get('/accounts/{account}/edit', [ChartOfAccountController::class, 'edit'])->name('accounts.edit');
        Route::put('/accounts/{account}', [ChartOfAccountController::class, 'update']);
        Route::delete('/accounts/{account}', [ChartOfAccountController::class, 'destroy']);

        // Journal Entries
        Route::get('/journal-entries', [JournalEntryController::class, 'index'])->name('journal-entries.index');
        Route::get('/journal-entries/create', [JournalEntryController::class, 'create'])->name('journal-entries.create');
        Route::post('/journal-entries', [JournalEntryController::class, 'store']);
        Route::get('/journal-entries/{entry}', [JournalEntryController::class, 'show'])->name('journal-entries.show');
        Route::delete('/journal-entries/{entry}', [JournalEntryController::class, 'destroy']);
    });

    // Finance: Posho
    Route::prefix('finance')->name('finance.')->group(function () {
        Route::get('/posho', [\App\Http\Controllers\PoshoController::class, 'index'])->name('posho.index');
        Route::get('/posho/create', [\App\Http\Controllers\PoshoController::class, 'create'])->name('posho.create');
        Route::post('/posho', [\App\Http\Controllers\PoshoController::class, 'store'])->name('posho.store');
        Route::post('/posho/{posho}/mark-paid', [\App\Http\Controllers\PoshoController::class, 'markPaid'])->name('posho.mark-paid');
        Route::delete('/posho/{posho}', [\App\Http\Controllers\PoshoController::class, 'destroy'])->name('posho.destroy');

        // Reconciliation
        Route::get('/reconciliation', [\App\Http\Controllers\ReconciliationController::class, 'index'])->name('reconciliation.index');
        Route::post('/reconciliation', [\App\Http\Controllers\ReconciliationController::class, 'store'])->name('reconciliation.store');
        Route::get('/reconciliation/{statement}', [\App\Http\Controllers\ReconciliationController::class, 'show'])->name('reconciliation.show');
        Route::post('/reconciliation/{statement}/auto-match', [\App\Http\Controllers\ReconciliationController::class, 'autoMatch'])->name('reconciliation.auto-match');
        Route::post('/reconciliation/lines/{line}/match', [\App\Http\Controllers\ReconciliationController::class, 'match'])->name('reconciliation.match');
        Route::post('/reconciliation/lines/{line}/unmatch', [\App\Http\Controllers\ReconciliationController::class, 'unmatch'])->name('reconciliation.unmatch');
        Route::post('/reconciliation/lines/{line}/exclude', [\App\Http\Controllers\ReconciliationController::class, 'exclude'])->name('reconciliation.exclude');
        Route::delete('/reconciliation/{statement}', [\App\Http\Controllers\ReconciliationController::class, 'destroy'])->name('reconciliation.destroy');
    });

    // ─── Branch Portal ───
    Route::prefix('branch')->name('branch.')->middleware('scope.branch')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Branch\BranchController::class, 'dashboard'])->name('dashboard');

        // Projects
        Route::get('/projects', [\App\Http\Controllers\Branch\BranchController::class, 'projects'])->name('projects');
        Route::get('/projects/create', [\App\Http\Controllers\Branch\BranchController::class, 'projectCreate'])->name('projects.create');
        Route::post('/projects', [\App\Http\Controllers\Branch\BranchController::class, 'projectStore'])->name('projects.store');
        Route::get('/projects/{id}', [\App\Http\Controllers\Branch\BranchController::class, 'projectShow'])->name('projects.show');
        Route::get('/projects/{id}/edit', [\App\Http\Controllers\Branch\BranchController::class, 'projectEdit'])->name('projects.edit');
        Route::put('/projects/{id}', [\App\Http\Controllers\Branch\BranchController::class, 'projectUpdate'])->name('projects.update');
        Route::delete('/projects/{id}', [\App\Http\Controllers\Branch\BranchController::class, 'projectDestroy'])->name('projects.destroy');
        Route::post('/projects/{id}/map-image', [\App\Http\Controllers\Branch\BranchController::class, 'projectMapUpdate'])->name('projects.map-image');
        Route::delete('/projects/{id}/map-image', [\App\Http\Controllers\Branch\BranchController::class, 'projectMapDelete'])->name('projects.map-image.delete');
        Route::post('/projects/{id}/map-sections', [\App\Http\Controllers\ProjectMapSectionController::class, 'store'])->name('projects.map-sections.store');
        Route::put('/projects/{id}/map-sections/{section}', [\App\Http\Controllers\ProjectMapSectionController::class, 'update'])->name('projects.map-sections.update');
        Route::delete('/projects/{id}/map-sections/{section}', [\App\Http\Controllers\ProjectMapSectionController::class, 'destroy'])->name('projects.map-sections.destroy');
        Route::post('/projects/{id}/plots', [\App\Http\Controllers\Branch\BranchController::class, 'projectStorePlot'])->name('projects.plots.store');

        // Properties
        Route::get('/properties', [\App\Http\Controllers\Branch\BranchController::class, 'properties'])->name('properties');
        Route::get('/properties/create', [\App\Http\Controllers\Branch\BranchController::class, 'propertyCreate'])->name('properties.create');
        Route::post('/properties', [\App\Http\Controllers\Branch\BranchController::class, 'propertyStore'])->name('properties.store');
        Route::get('/properties/{id}', [\App\Http\Controllers\Branch\BranchController::class, 'propertyShow'])->name('properties.show');
        Route::get('/properties/{id}/edit', [\App\Http\Controllers\Branch\BranchController::class, 'propertyEdit'])->name('properties.edit');
        Route::put('/properties/{id}', [\App\Http\Controllers\Branch\BranchController::class, 'propertyUpdate'])->name('properties.update');
        Route::delete('/properties/{id}', [\App\Http\Controllers\Branch\BranchController::class, 'propertyDestroy'])->name('properties.destroy');

        // Property Core Engine
        Route::post('/properties/{propertyId}/documents', [\App\Http\Controllers\Branch\BranchController::class, 'documentUpload'])->name('properties.documents.upload');
        Route::delete('/properties/documents/{id}', [\App\Http\Controllers\Branch\BranchController::class, 'documentDelete'])->name('properties.documents.delete');
        Route::post('/properties/{propertyId}/assignments', [\App\Http\Controllers\Branch\BranchController::class, 'assignmentStore'])->name('properties.assignments.store');
        Route::delete('/properties/assignments/{id}', [\App\Http\Controllers\Branch\BranchController::class, 'assignmentDestroy'])->name('properties.assignments.destroy');
        Route::post('/properties/offers/{id}/respond', [\App\Http\Controllers\Branch\BranchController::class, 'offerRespond'])->name('properties.offers.respond');
        Route::put('/properties/{propertyId}/boundary', [\App\Http\Controllers\Branch\BranchController::class, 'boundaryUpdate'])->name('properties.boundary.update');

        // Project Agents
        Route::post('/projects/{projectId}/assignments', [\App\Http\Controllers\Branch\BranchController::class, 'projectAssignmentStore'])->name('projects.assignments.store');
        Route::delete('/projects/assignments/{id}', [\App\Http\Controllers\Branch\BranchController::class, 'projectAssignmentDestroy'])->name('projects.assignments.destroy');

        Route::get('/clients', [\App\Http\Controllers\Branch\BranchController::class, 'clients'])->name('clients');
        Route::get('/contracts', [\App\Http\Controllers\Branch\BranchController::class, 'contracts'])->name('contracts');
        Route::get('/payments', [\App\Http\Controllers\Branch\BranchController::class, 'payments'])->name('payments');
        Route::get('/leads', [\App\Http\Controllers\Branch\BranchController::class, 'leads'])->name('leads');
        Route::get('/visits', [\App\Http\Controllers\Branch\BranchController::class, 'visits'])->name('visits');

        // Visit Routes (Events)
        Route::get('/visit-routes', [\App\Http\Controllers\Branch\BranchController::class, 'visitRoutes'])->name('visit-routes');
        Route::get('/visit-routes/create', [\App\Http\Controllers\Branch\BranchController::class, 'visitRouteCreate'])->name('visit-routes.create');
        Route::post('/visit-routes', [\App\Http\Controllers\Branch\BranchController::class, 'visitRouteStore'])->name('visit-routes.store');
        Route::get('/visit-routes/{id}/edit', [\App\Http\Controllers\Branch\BranchController::class, 'visitRouteEdit'])->name('visit-routes.edit');
        Route::put('/visit-routes/{id}', [\App\Http\Controllers\Branch\BranchController::class, 'visitRouteUpdate'])->name('visit-routes.update');
        Route::delete('/visit-routes/{id}', [\App\Http\Controllers\Branch\BranchController::class, 'visitRouteDestroy'])->name('visit-routes.destroy');
        Route::get('/employees', [\App\Http\Controllers\Branch\BranchController::class, 'employees'])->name('employees');
        Route::get('/attendance', [\App\Http\Controllers\Branch\BranchController::class, 'attendance'])->name('attendance');
        Route::get('/leave', [\App\Http\Controllers\Branch\BranchController::class, 'leave'])->name('leave');
        Route::get('/tickets', [\App\Http\Controllers\Branch\BranchController::class, 'tickets'])->name('tickets');
        Route::get('/activity', [\App\Http\Controllers\Branch\BranchController::class, 'activity'])->name('activity');
    });

    // Map
    Route::get('/map', function () {
        $properties = \App\Models\Property::with(['project.branch', 'images', 'propertyType'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'latitude' => (float) $p->latitude,
                'longitude' => (float) $p->longitude,
                'price' => $p->price,
                'status' => $p->status,
                'bedrooms' => $p->bedrooms,
                'image' => $p->images->first()?->path,
                'project' => $p->project?->name,
                'type' => $p->propertyType?->name,
            ]);
        return \Inertia\Inertia::render('Map/Index', [
            'properties' => $properties,
        ]);
    })->name('map');
});
