<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Document;
use App\Models\Inquiry;
use App\Models\InstallmentPlan;
use App\Models\Property;
use App\Models\PropertyDocument;
use App\Models\Offer;
use App\Models\Quotation;
use App\Models\Reservation;
use App\Models\RouteBooking;
use App\Models\SavedProperty;
use App\Models\SiteVisit;
use App\Models\SupportTicket;
use App\Models\VisitRoute;
use App\Services\MobileMoneyService;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ClientPortalController extends Controller
{
    public function dashboard()
    {
        $client = auth()->user()->client;

        $featuredProperties = Property::where('status', 'available')
            ->with(['propertyType', 'project'])
            ->latest()->take(6)->get();

        $featuredProjects = \App\Models\Project::where('status', 'active')
            ->withCount('properties')
            ->latest()->take(6)->get();

        if (!$client) {
            return Inertia::render('Client/Dashboard', [
                'stats' => [
                    'total_properties' => Property::where('status', 'available')->count(),
                    'total_contracts' => 0,
                    'active_contracts' => 0,
                    'total_paid' => 0,
                    'pending_payments' => 0,
                    'documents_count' => 0,
                    'upcoming_visits' => 0,
                    'saved_count' => 0,
                ],
                'recent_contracts' => [],
                'recent_payments' => [],
                'featured_properties' => $featuredProperties,
                'featured_projects' => $featuredProjects,
            ]);
        }

        $contracts = Contract::where('client_id', $client->id)->with('property')->latest()->get();
        $payments = \App\Models\ContractPayment::whereHas('contract', fn($q) => $q->where('client_id', $client->id))
            ->latest()->take(5)->get();

        return Inertia::render('Client/Dashboard', [
            'stats' => [
                'total_properties' => Property::where('status', 'available')->count(),
                'total_contracts' => $contracts->count(),
                'active_contracts' => $contracts->where('status', 'active')->count(),
                'total_paid' => (float) $payments->where('status', 'verified')->sum('amount'),
                'pending_payments' => (float) $payments->where('status', 'pending')->sum('amount'),
                'documents_count' => Document::where('documentable_type', 'App\Models\Client')
                    ->where('documentable_id', $client->id)->count(),
                'upcoming_visits' => SiteVisit::where('client_id', $client->id)
                    ->where('scheduled_date', '>=', now())->count(),
                'saved_count' => SavedProperty::where('client_id', $client->id)->count(),
            ],
            'recent_contracts' => $contracts->take(3),
            'recent_payments' => $payments,
            'featured_properties' => $featuredProperties,
            'featured_projects' => $featuredProjects,
        ]);
    }

    public function properties(Request $request)
    {
        $client = auth()->user()->client;

        $query = Property::where('status', 'available')
            ->with(['images', 'propertyType', 'project.branch']);

        if ($search = $request->search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('region', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%")
                  ->orWhere('ward', 'like', "%{$search}%")
                  ->orWhereHas('project', fn($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($region = $request->region) {
            $query->where('region', $region);
        }

        if ($type = $request->type) {
            $query->where('category', $type);
        }

        if ($project_id = $request->project_id) {
            $query->where('project_id', $project_id);
        }

        if ($min_price = $request->min_price) {
            $query->where('price', '>=', $min_price);
        }

        if ($max_price = $request->max_price) {
            $query->where('price', '<=', $max_price);
        }

        $properties = $query->latest()->paginate(12)->withQueryString();

        $regions = Property::where('status', 'available')->distinct()->pluck('region')->filter()->values();
        $categories = Property::where('status', 'available')->distinct()->pluck('category')->filter()->values();
        $projects = \App\Models\Project::where('status', 'active')->get(['id', 'name']);

        return Inertia::render('Client/Properties', [
            'properties' => $properties,
            'regions' => $regions,
            'categories' => $categories,
            'projects' => $projects,
            'filters' => $request->only(['search', 'region', 'type', 'project_id', 'min_price', 'max_price']),
            'saved_ids' => $client ? SavedProperty::where('client_id', $client->id)->pluck('property_id') : [],
        ]);
    }

    public function contracts()
    {
        $client = auth()->user()->client;
        if (!$client) {
            return Inertia::render('Client/Contracts', ['contracts' => []]);
        }

        $contracts = Contract::where('client_id', $client->id)
            ->with(['property', 'payments', 'installmentPlan.installments'])
            ->latest()
            ->get();

        return Inertia::render('Client/Contracts', [
            'contracts' => $contracts,
        ]);
    }

    public function payments()
    {
        $client = auth()->user()->client;
        if (!$client) {
            return Inertia::render('Client/Payments', ['payments' => [], 'contracts' => []]);
        }

        $payments = ContractPayment::whereHas('contract', fn($q) => $q->where('client_id', $client->id))
            ->with('contract.property')
            ->latest()
            ->get();

        $contracts = Contract::where('client_id', $client->id)
            ->where('status', 'active')
            ->with('property')
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'contract_number' => $c->contract_number,
                'property_name' => $c->property?->name,
                'total_amount' => (float) $c->total_amount,
                'balance' => (float) ($c->total_amount - $c->payments()->where('status', 'verified')->sum('amount')),
            ]);

        return Inertia::render('Client/Payments', [
            'payments' => $payments,
            'contracts' => $contracts,
        ]);
    }

    public function documents()
    {
        $client = auth()->user()->client;
        if (!$client) {
            return Inertia::render('Client/Documents', ['documents' => []]);
        }

        $documents = Document::where(function($q) use ($client) {
            $q->where(function($q2) {
                $q2->where('documentable_type', 'App\Models\Client')
                   ->where('documentable_id', auth()->user()->client?->id);
            })->orWhere(function($q2) use ($client) {
                $q2->where('documentable_type', 'App\Models\Contract')
                   ->whereIn('documentable_id', Contract::where('client_id', $client->id)->pluck('id'));
            });
        })->latest()->get();

        return Inertia::render('Client/Documents', [
            'documents' => $documents,
        ]);
    }

    public function documentUpload(Request $request)
    {
        $client = auth()->user()->client;
        if (!$client) {
            return redirect()->back()->with('flash.error', 'Client profile not found.');
        }

        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'name' => 'required|string|max:255',
            'type' => 'required|in:identification,agreement,receipt,other',
        ]);

        $path = $request->file('file')->store('client-documents/' . $client->id, 'public');

        Document::create([
            'documentable_type' => 'App\Models\Client',
            'documentable_id' => $client->id,
            'name' => $request->name,
            'path' => $path,
            'type' => $request->type,
            'notes' => $request->notes,
            'uploaded_by' => auth()->id(),
        ]);

        return redirect()->back()->with('flash.success', 'Document uploaded successfully.');
    }

    public function tickets()
    {
        $client = auth()->user()->client;
        if (!$client) {
            return Inertia::render('Client/Tickets', ['tickets' => []]);
        }

        $tickets = SupportTicket::where('client_id', $client->id)
            ->with('replies')
            ->latest()
            ->get();

        return Inertia::render('Client/Tickets', [
            'tickets' => $tickets,
        ]);
    }

    public function ticketCreate()
    {
        return Inertia::render('Client/TicketCreate');
    }

    public function ticketStore(Request $request)
    {
        $client = auth()->user()->client;
        if (!$client) {
            return redirect()->back()->with('flash.error', 'Client profile not found.');
        }

        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'priority' => 'required|in:low,medium,high',
        ]);

        $ticket = SupportTicket::create([
            'client_id' => $client->id,
            'subject' => $data['subject'],
            'description' => $data['message'],
            'priority' => $data['priority'],
            'status' => 'open',
        ]);

        $ticket->replies()->create([
            'user_id' => auth()->id(),
            'message' => $data['message'],
        ]);

        return redirect()->route('client.tickets')->with('flash.success', 'Ticket created successfully.');
    }

    public function pay(Request $request)
    {
        $request->validate([
            'contract_id' => 'required|exists:contracts,id',
            'amount' => 'required|numeric|min:0',
            'phone' => 'required|string',
        ]);

        $client = auth()->user()->client;

        if (!$client) {
            return redirect()->back()->with('flash.error', 'Client profile not found.');
        }

        $contract = $client->contracts()->find($request->contract_id);

        if (!$contract) {
            return redirect()->back()->with('flash.error', 'Contract not found.');
        }

        $payment = ContractPayment::create([
            'contract_id' => $contract->id,
            'amount' => (float) $request->amount,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'mobile_money',
            'reference_number' => 'PAY-' . strtoupper(Str::random(8)),
            'status' => 'pending',
            'notes' => 'Client initiated via M-Pesa (' . $request->phone . ') - awaiting verification.',
        ]);

        try {
            $mobileMoney = app(MobileMoneyService::class);
            $result = $mobileMoney->initiatePayment(
                $request->phone,
                (float) $request->amount,
                'Contract Payment - ' . $contract->contract_number,
                'contract_payment',
                $contract
            );

            if ($result['success']) {
                $payment->update(['transaction_id' => $result['transaction_id'] ?? null]);
                return redirect()->back()->with('flash.success', 'Payment submitted. Check your phone for M-Pesa prompt.');
            }
        } catch (\Throwable $e) {
            // Payments not yet integrated - record is kept as pending for manual verification.
        }

        return redirect()->back()->with('flash.success', 'Payment submitted. It will be verified by our team shortly.');
    }

    public function propertyDetail($id)
    {
        $client = auth()->user()->client;
        $property = Property::with(['images', 'propertyType', 'project.branch'])->findOrFail($id);

        $related = Property::where('status', 'available')
            ->where('id', '!=', $id)
            ->where(function($q) use ($property) {
                if ($property->region) $q->orWhere('region', $property->region);
                if ($property->category) $q->orWhere('category', $property->category);
                if ($property->project_id) $q->orWhere('project_id', $property->project_id);
            })
            ->with(['propertyType', 'project'])
            ->latest()->take(10)->get();

        $visitRoutes = VisitRoute::where('property_id', $id)
            ->whereIn('status', ['scheduled'])
            ->orderBy('scheduled_date')
            ->get()
            ->map(fn($r) => [
                'id' => $r->id,
                'title' => $r->title,
                'scheduled_date' => $r->scheduled_date,
                'scheduled_time' => $r->scheduled_time?->format('H:i'),
                'pickup_point' => $r->pickup_point,
                'pickup_time' => $r->pickup_time?->format('H:i'),
                'capacity' => $r->capacity,
                'booked_count' => $r->booked_count,
                'available_spots' => $r->available_spots,
                'is_full' => $r->is_full,
                'status' => $r->status,
            ]);

        return Inertia::render('Client/PropertyDetail', [
            'property' => $property,
            'related' => $related,
            'is_saved' => $client ? SavedProperty::where('client_id', $client->id)->where('property_id', $id)->exists() : false,
            'visit_routes' => $visitRoutes,
            'my_bookings' => $client ? RouteBooking::where('client_id', $client->id)->whereIn('visit_route_id', $visitRoutes->pluck('id'))->pluck('visit_route_id') : [],
        ]);
    }

    public function projectDetail($id)
    {
        $project = Project::with(['branch', 'mapSections'])->findOrFail($id);
        $plots = Property::where('project_id', $id)
            ->orderBy('plot_number')
            ->get()
            ->map(fn($p) => [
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
                'category' => $p->category,
                'featured_image' => $p->featured_image,
            ]);

        $stats = [
            'total' => $plots->count(),
            'available' => $plots->where('status', 'available')->count(),
            'sold' => $plots->where('status', 'sold')->count(),
            'reserved' => $plots->where('status', 'reserved')->count(),
        ];

        return Inertia::render('Client/ProjectDetail', [
            'project' => $project,
            'plots' => $plots,
            'stats' => $stats,
        ]);
    }

    public function bookVisit(Request $request)
    {
        $client = auth()->user()->client;
        if (!$client) {
            return redirect()->back()->with('flash.error', 'Client profile not found.');
        }

        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'scheduled_date' => 'required|date|after:today',
            'scheduled_time' => 'required',
            'notes' => 'nullable|string',
        ]);

        SiteVisit::create([
            'client_id' => $client->id,
            'property_id' => $data['property_id'],
            'scheduled_date' => $data['scheduled_date'],
            'scheduled_time' => $data['scheduled_time'],
            'notes' => $data['notes'] ?? null,
            'status' => 'scheduled',
            'scheduled_by' => auth()->id(),
        ]);

        return redirect()->back()->with('flash.success', 'Site visit booked successfully.');
    }

    // --- Inquiry ---

    public function inquiry(Request $request)
    {
        $data = $request->validate([
            'property_id' => 'nullable|exists:properties,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        $client = auth()->user()->client;

        Inquiry::create([
            'property_id' => $data['property_id'] ?? null,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'],
            'client_id' => $client?->id,
            'status' => 'new',
        ]);

        return redirect()->back()->with('flash.success', 'Your inquiry has been submitted. We will get back to you shortly.');
    }

    // --- Profile ---

    public function profile()
    {
        $client = auth()->user()->client;
        return Inertia::render('Client/Profile', [
            'client' => $client,
        ]);
    }

    public function profileUpdate(Request $request)
    {
        $client = auth()->user()->client;
        if (!$client) {
            return redirect()->back()->with('flash.error', 'Client profile not found.');
        }

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:clients,email,' . $client->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'nida_number' => 'nullable|string|max:255',
            'passport_number' => 'nullable|string|max:255',
        ]);

        $client->update($data);

        return redirect()->back()->with('flash.success', 'Profile updated successfully.');
    }

    // --- Site Visits ---

    public function siteVisits()
    {
        $client = auth()->user()->client;
        if (!$client) {
            return Inertia::render('Client/SiteVisits', ['visits' => []]);
        }

        $visits = SiteVisit::where('client_id', $client->id)
            ->with('property')
            ->latest('scheduled_date')
            ->get();

        return Inertia::render('Client/SiteVisits', ['visits' => $visits]);
    }

    public function visitCancel($id)
    {
        $client = auth()->user()->client;
        $visit = SiteVisit::where('client_id', $client?->id)->findOrFail($id);
        $visit->update(['status' => 'cancelled', 'cancellation_reason' => 'Cancelled by client']);
        return redirect()->back()->with('flash.success', 'Site visit cancelled.');
    }

    public function visitReschedule(Request $request, $id)
    {
        $client = auth()->user()->client;
        $visit = SiteVisit::where('client_id', $client?->id)->findOrFail($id);

        $data = $request->validate([
            'scheduled_date' => 'required|date|after:today',
            'scheduled_time' => 'required',
        ]);

        $visit->update([
            'scheduled_date' => $data['scheduled_date'],
            'scheduled_time' => $data['scheduled_time'],
            'status' => 'rescheduled',
        ]);

        return redirect()->back()->with('flash.success', 'Site visit rescheduled.');
    }

    // --- Reservations ---

    public function reservations()
    {
        $client = auth()->user()->client;
        if (!$client) {
            return Inertia::render('Client/Reservations', ['reservations' => []]);
        }

        $reservations = Reservation::where('client_id', $client->id)
            ->with('property')
            ->latest()
            ->get();

        return Inertia::render('Client/Reservations', ['reservations' => $reservations]);
    }

    public function reservationStore(Request $request)
    {
        $client = auth()->user()->client;
        if (!$client) {
            return redirect()->back()->with('flash.error', 'Client profile not found.');
        }

        $data = $request->validate([
            'property_id' => 'required|exists:properties,id|unique:reservations,property_id,NULL,id,client_id,' . $client->id,
        ]);

        $property = Property::findOrFail($data['property_id']);

        Reservation::create([
            'client_id' => $client->id,
            'property_id' => $property->id,
            'reservation_fee' => $property->price * 0.02,
            'status' => 'pending',
            'expires_at' => now()->addDays(7),
        ]);

        return redirect()->back()->with('flash.success', 'Property reserved! Expires in 7 days.');
    }

    // --- Offers ---

    public function offerStore(Request $request)
    {
        $client = auth()->user()->client;
        if (!$client) {
            return redirect()->back()->with('flash.error', 'Client profile not found.');
        }

        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'offered_price' => 'required|numeric|min:1',
            'client_notes' => 'nullable|string|max:2000',
        ]);

        $existing = Offer::where('property_id', $data['property_id'])
            ->where('client_id', $client->id)
            ->whereIn('status', ['pending', 'countered'])
            ->first();

        if ($existing) {
            return redirect()->back()->with('flash.error', 'You already have a pending offer on this property.');
        }

        Offer::create([
            'property_id' => $data['property_id'],
            'client_id' => $client->id,
            'offered_price' => $data['offered_price'],
            'client_notes' => $data['client_notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('flash.success', 'Offer submitted successfully! Waiting for agent response.');
    }

    public function offers()
    {
        $client = auth()->user()->client;
        if (!$client) return redirect()->back();

        $offers = Offer::where('client_id', $client->id)
            ->with('property', 'responder')
            ->latest()
            ->get();

        return Inertia::render('Client/Offers', ['offers' => $offers]);
    }

    public function acceptCounter(Request $request, $id)
    {
        $client = auth()->user()->client;
        if (!$client) return back()->with('flash.error', 'Client profile not found.');

        $offer = Offer::where('client_id', $client->id)
            ->with('property')
            ->findOrFail($id);

        if ($offer->status !== 'countered') {
            return back()->with('flash.error', 'This offer is not in countered status.');
        }

        $offer->update(['status' => 'accepted', 'responded_at' => now()]);

        $property = $offer->property;
        $property->update(['status' => 'reserved']);

        $contractPrice = $offer->counter_price ?? $offer->offered_price;
        Contract::create([
            'contract_number' => 'CNT-' . strtoupper(uniqid()),
            'property_id' => $property->id,
            'client_id' => $client->id,
            'total_amount' => $contractPrice,
            'deposit_amount' => $contractPrice * 0.2,
            'status' => 'pending_approval',
            'created_by' => auth()->id(),
        ]);

        return redirect('/client/contracts')->with('flash.success', 'Counter offer accepted! Contract created.');
    }

    // --- Contracts Detail ---

    public function contractDetail($id)
    {
        $client = auth()->user()->client;
        if (!$client) {
            return redirect()->back();
        }

        $contract = Contract::where('client_id', $client->id)
            ->with(['property', 'payments', 'installmentPlan.installments', 'documents'])
            ->findOrFail($id);

        return Inertia::render('Client/ContractDetail', [
            'contract' => $contract,
        ]);
    }

    public function contractDownloadPdf($id)
    {
        $client = auth()->user()->client;
        $contract = Contract::where('client_id', $client?->id)
            ->with('property', 'client', 'plots')
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.contract', compact('contract'));
        return $pdf->download('contract-' . $contract->contract_number . '.pdf');
    }

    // --- Quotations ---

    public function quotations()
    {
        $client = auth()->user()->client;
        if (!$client) {
            return Inertia::render('Client/Quotations', ['quotations' => []]);
        }

        $quotations = Quotation::where('client_id', $client->id)
            ->with('property')
            ->latest()
            ->get();

        return Inertia::render('Client/Quotations', ['quotations' => $quotations]);
    }

    public function quotationRespond(Request $request, $id)
    {
        $client = auth()->user()->client;
        $quotation = Quotation::where('client_id', $client?->id)->findOrFail($id);

        $action = $request->validate(['action' => 'required|in:accepted,rejected'])['action'];

        $quotation->update([
            'status' => $action,
            ($action === 'accepted' ? 'accepted_at' : 'rejected_at') => now(),
        ]);

        return redirect()->back()->with('flash.success', 'Quotation ' . $action . '.');
    }

    // --- Saved Properties ---

    public function toggleSaveProperty($id)
    {
        $client = auth()->user()->client;
        if (!$client) {
            return redirect()->back()->with('flash.error', 'Login required.');
        }

        $saved = SavedProperty::where('client_id', $client->id)->where('property_id', $id)->first();

        if ($saved) {
            $saved->delete();
            return redirect()->back()->with('flash.success', 'Property removed from saved.');
        }

        SavedProperty::create(['client_id' => $client->id, 'property_id' => $id]);
        return redirect()->back()->with('flash.success', 'Property saved!');
    }

    public function savedProperties()
    {
        $client = auth()->user()->client;
        if (!$client) {
            return Inertia::render('Client/SavedProperties', ['properties' => []]);
        }

        $properties = Property::whereHas('savedBy', fn($q) => $q->where('client_id', $client->id))
            ->with('propertyType')
            ->latest()
            ->get();

        return Inertia::render('Client/SavedProperties', ['properties' => $properties]);
    }

    // --- Payment Receipt ---

    public function paymentReceipt($id)
    {
        $client = auth()->user()->client;
        $payment = ContractPayment::whereHas('contract', fn($q) => $q->where('client_id', $client?->id))
            ->with('contract.property', 'contract.client')
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.payment_receipt', compact('payment'));
        return $pdf->download('receipt-' . $payment->reference_number . '.pdf');
    }

    // --- Visit Routes ---

    public function routes()
    {
        $client = auth()->user()->client;
        $today = now()->toDateString();
        $routes = VisitRoute::where('status', 'scheduled')
            ->where('scheduled_date', '>=', $today)
            ->with('property')
            ->orderBy('scheduled_date')
            ->get()
            ->map(fn($r) => [
                'id' => $r->id,
                'title' => $r->title,
                'property_name' => $r->property?->name,
                'property_id' => $r->property_id,
                'scheduled_date' => $r->scheduled_date,
                'scheduled_time' => $r->scheduled_time?->format('H:i'),
                'pickup_point' => $r->pickup_point,
                'pickup_time' => $r->pickup_time?->format('H:i'),
                'capacity' => $r->capacity,
                'booked_count' => $r->booked_count,
                'available_spots' => $r->available_spots,
                'is_full' => $r->is_full,
                'status' => $r->status,
                'notes' => $r->notes,
                'is_mine' => $client ? RouteBooking::where('client_id', $client->id)->where('visit_route_id', $r->id)->exists() : false,
                'my_ticket' => $client ? RouteBooking::where('client_id', $client->id)->where('visit_route_id', $r->id)->value('ticket_number') : null,
                'my_booking_id' => $client ? RouteBooking::where('client_id', $client->id)->where('visit_route_id', $r->id)->value('id') : null,
            ]);

        $myBookings = $client ? RouteBooking::where('client_id', $client->id)
            ->with('visitRoute.property')
            ->latest()
            ->get()
            ->map(fn($b) => [
                'id' => $b->id,
                'visit_route_id' => $b->visit_route_id,
                'ticket_number' => $b->ticket_number,
                'status' => $b->status,
                'is_expired' => $b->visitRoute && $b->visitRoute->scheduled_date?->isPast(),
                'visit_route' => $b->visitRoute ? [
                    'title' => $b->visitRoute->title,
                    'scheduled_date' => $b->visitRoute->scheduled_date,
                    'scheduled_time' => $b->visitRoute->scheduled_time?->format('H:i'),
                    'property' => $b->visitRoute->property ? ['name' => $b->visitRoute->property->name] : null,
                ] : null,
            ]) : [];

        return Inertia::render('Client/VisitRoutes', [
            'routes' => $routes,
            'my_bookings' => $myBookings,
        ]);
    }

    public function routeSubscribe(Request $request)
    {
        $client = auth()->user()->client;
        if (!$client) {
            return redirect()->back()->with('flash.error', 'Client profile not found.');
        }

        $request->validate(['visit_route_id' => 'required|exists:visit_routes,id']);

        $route = VisitRoute::findOrFail($request->visit_route_id);

        if ($route->is_full) {
            return redirect()->back()->with('flash.error', 'This route is already full.');
        }

        $existing = RouteBooking::where('client_id', $client->id)->where('visit_route_id', $route->id)->first();
        if ($existing) {
            return redirect()->back()->with('flash.error', 'You are already subscribed to this route.');
        }

        $ticketNumber = 'RT-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -4));

        RouteBooking::create([
            'visit_route_id' => $route->id,
            'client_id' => $client->id,
            'ticket_number' => $ticketNumber,
            'status' => 'confirmed',
        ]);

        $route->increment('booked_count');

        return redirect()->back()->with('flash.success', "Subscribed! Your ticket: {$ticketNumber}");
    }

    public function routeUnsubscribe($id)
    {
        $client = auth()->user()->client;
        $booking = RouteBooking::where('client_id', $client?->id)->where('visit_route_id', $id)->first();

        if (!$booking) {
            return redirect()->back()->with('flash.error', 'Booking not found.');
        }

        $booking->update(['status' => 'cancelled']);
        VisitRoute::find($id)?->decrement('booked_count');

        return redirect()->back()->with('flash.success', 'Subscription cancelled.');
    }

    public function downloadTicket(RouteBooking $booking)
    {
        $client = auth()->user()->client;
        if (!$client || $booking->client_id !== $client->id) {
            abort(403);
        }

        $booking->load('visitRoute.property');
        $isExpired = $booking->visitRoute->scheduled_date?->isPast();

        $qrCode = null;
        try {
            $qr = new QrCode(
                data: route('ticket.verify', $booking->ticket_number),
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::High,
                size: 200,
                margin: 0,
                roundBlockSizeMode: RoundBlockSizeMode::Margin,
                foregroundColor: new Color(0, 34, 95),
                backgroundColor: new Color(255, 255, 255),
            );

            $writer = new PngWriter();
            $result = $writer->write($qr);
            $qrCode = $result->getDataUri();
        } catch (\Exception $e) {
            \Log::warning('QR generation failed: ' . $e->getMessage());
        }

        $pdf = Pdf::loadView('pdf.ticket', [
            'booking' => $booking,
            'client' => $client,
            'qrCode' => $qrCode,
            'isExpired' => $isExpired,
        ]);

        return $pdf->download('ticket-' . $booking->ticket_number . '.pdf');
    }
}
