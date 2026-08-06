<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Project;
use App\Models\PropertyType;
use App\Models\PropertyDocument;
use App\Models\PropertyAssignment;
use App\Models\PropertyPriceHistory;
use App\Models\Offer;
use App\Models\Client;
use App\Models\Contract;
use App\Models\Lead;
use App\Models\SiteVisit;
use App\Models\Employee;
use App\Models\AttendanceRecord;
use App\Models\LeaveRequest;
use App\Models\ContractPayment;
use App\Models\SupportTicket;
use App\Models\Activity;
use App\Models\PropertyActivityLog;
use App\Models\ProjectAssignment;
use App\Models\VisitRoute;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class BranchController extends Controller
{
    protected function branchId(Request $request)
    {
        return $request->attributes->get('branch_id', auth()->user()->branch_id);
    }

    protected function logActivity($property, string $action, ?string $description = null, $oldValues = null, $newValues = null)
    {
        PropertyActivityLog::create([
            'property_id' => $property->id,
            'action' => $action,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'user_id' => auth()->id(),
        ]);
    }

    // ─── Dashboard ───

    public function dashboard(Request $request)
    {
        $branchId = $this->branchId($request);
        $user = auth()->user();

        $stats = [
            'properties' => Property::whereHas('project', fn($q) => $q->where('branch_id', $branchId))->count(),
            'clients' => Client::where('branch_id', $branchId)->count(),
            'contracts' => Contract::whereHas('property.project', fn($q) => $q->where('branch_id', $branchId))->count(),
            'leads' => Lead::whereHas('assignedTo', fn($q) => $q->where('branch_id', $branchId))->count(),
            'visits' => SiteVisit::whereHas('property.project', fn($q) => $q->where('branch_id', $branchId))->count(),
            'employees' => Employee::where('branch_id', $branchId)->count(),
            'revenue' => ContractPayment::whereHas('contract.property.project', fn($q) => $q->where('branch_id', $branchId))
                ->where('status', 'verified')->sum('amount'),
        ];

        return Inertia::render('Branch/Dashboard', [
            'stats' => $stats,
            'recentLeads' => Lead::whereHas('assignedTo', fn($q) => $q->where('branch_id', $branchId))
                ->with('assignedTo')->latest()->take(5)->get(),
            'recentVisits' => SiteVisit::whereHas('property.project', fn($q) => $q->where('branch_id', $branchId))
                ->with('property', 'client')->latest()->take(5)->get(),
        ]);
    }

    // ─── Projects ───

    public function projects(Request $request)
    {
        $branchId = $this->branchId($request);
        $projects = Project::where('branch_id', $branchId)
            ->withCount('properties')
            ->latest()->paginate(15);
        return Inertia::render('Branch/Projects', ['projects' => $projects]);
    }

    public function projectCreate()
    {
        $regions = Region::with('districts')->orderBy('name')->get(['id', 'name']);
        return Inertia::render('Branch/ProjectCreate', ['regions' => $regions]);
    }

    public function projectStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'region' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'ward' => 'nullable|string|max:255',
            'status' => 'required|in:active,completed,on_hold,cancelled',
            'is_featured' => 'boolean',
        ]);

        $branchId = $this->branchId($request);
        $validated['branch_id'] = $branchId;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();

        Project::create($validated);

        return redirect('/branch/projects')->with('flash.success', 'Project created successfully.');
    }

    public function projectEdit($id)
    {
        $project = Project::findOrFail($id);
        return Inertia::render('Branch/ProjectEdit', ['project' => $project]);
    }

    public function projectUpdate(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'region' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'ward' => 'nullable|string|max:255',
            'status' => 'required|in:active,completed,on_hold,cancelled',
            'is_featured' => 'boolean',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        if ($project->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();
        }
        $project->update($validated);

        return redirect('/branch/projects')->with('flash.success', 'Project updated successfully.');
    }

    public function projectDestroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        return redirect('/branch/projects')->with('flash.success', 'Project deleted.');
    }

    public function projectMapUpdate(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'map_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'map_corners' => 'nullable|json',
        ]);

        if ($request->hasFile('map_image')) {
            $path = $request->file('map_image')->store('project-maps', 'public');
            $project->map_image_path = $path;
        }

        if ($request->filled('map_corners')) {
            $project->map_corners = json_decode($request->map_corners, true);
        }

        $project->save();
        return back()->with('flash.success', 'Map image updated successfully.');
    }

    public function projectMapDelete($id)
    {
        $project = Project::findOrFail($id);
        $project->map_image_path = null;
        $project->save();
        return back()->with('flash.success', 'Map image removed.');
    }

    public function projectShow(Request $request, $id)
    {
        $branchId = $this->branchId($request);
        $project = Project::where('branch_id', $branchId)
            ->with('assignments.employee', 'mapSections')
            ->withCount('properties')
            ->findOrFail($id);

        $plots = Property::where('project_id', $id)
            ->with('propertyType')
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
                'type' => $p->propertyType?->name,
                'category' => $p->category,
                'featured_image' => $p->featured_image,
            ]);

        $stats = [
            'total' => $plots->count(),
            'available' => $plots->where('status', 'available')->count(),
            'sold' => $plots->where('status', 'sold')->count(),
            'reserved' => $plots->where('status', 'reserved')->count(),
        ];

        $employees = Employee::where('branch_id', $branchId)->where('status', 'active')
            ->get(['id', 'first_name', 'last_name', 'employee_number', 'position']);

        return Inertia::render('Branch/ProjectShow', [
            'project' => $project,
            'plots' => $plots,
            'stats' => $stats,
            'employees' => $employees,
        ]);
    }

    // ─── Properties ───

    public function properties(Request $request)
    {
        $branchId = $this->branchId($request);
        $properties = Property::whereHas('project', fn($q) => $q->where('branch_id', $branchId))
            ->with('project', 'propertyType')
            ->latest()->paginate(15);
        return Inertia::render('Branch/Properties', ['properties' => $properties]);
    }

    public function propertyCreate(Request $request)
    {
        $branchId = $this->branchId($request);
        $projects = Project::where('branch_id', $branchId)->where('status', 'active')->get(['id', 'name']);
        $propertyTypes = PropertyType::orderBy('name')->get(['id', 'name']);
        return Inertia::render('Branch/PropertyCreate', [
            'projects' => $projects,
            'propertyTypes' => $propertyTypes,
        ]);
    }

    public function propertyStore(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'property_type_id' => 'nullable|exists:property_types,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:land,house,apartment,commercial',
            'status' => 'required|in:available,sold,reserved,blocked',
            'price' => 'required|numeric|min:0',
            'size' => 'nullable|numeric|min:0',
            'size_unit' => 'nullable|string|max:50',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'region' => 'required|string|max:255',
            'district' => 'nullable|string|max:255',
            'ward' => 'nullable|string|max:255',
            'plot_number' => 'nullable|string|max:255',
            'features' => 'nullable|json',
            'owner_name' => 'nullable|string|max:255',
            'owner_phone' => 'nullable|string|max:255',
            'ownership_status' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if (isset($validated['features']) && is_string($validated['features'])) {
            $validated['features'] = json_decode($validated['features'], true);
        }

        $validated['listed_by'] = auth()->id();
        Property::create($validated);

        return redirect('/branch/properties')->with('flash.success', 'Property created successfully.');
    }

    public function propertyEdit(Request $request, $id)
    {
        $property = Property::with('project', 'propertyType')->findOrFail($id);
        $branchId = $this->branchId($request);
        $projects = Project::where('branch_id', $branchId)->where('status', 'active')->get(['id', 'name']);
        $propertyTypes = PropertyType::orderBy('name')->get(['id', 'name']);
        return Inertia::render('Branch/PropertyEdit', [
            'property' => $property,
            'projects' => $projects,
            'propertyTypes' => $propertyTypes,
        ]);
    }

    public function propertyShow(Request $request, $id)
    {
        $property = Property::with([
            'project', 'propertyType', 'images', 'listedBy',
            'propertyDocuments' => fn($q) => $q->with('uploader')->latest(),
            'assignments' => fn($q) => $q->with('employee'),
            'offers' => fn($q) => $q->with('client', 'responder')->latest(),
            'priceHistory' => fn($q) => $q->with('changer')->latest(),
            'activityLogs' => fn($q) => $q->with('user')->latest(),
            'soldToClient',
        ])->findOrFail($id);

        $branchId = $this->branchId($request);
        $employees = Employee::where('branch_id', $branchId)->where('status', 'active')
            ->get(['id', 'first_name', 'last_name', 'employee_number', 'position']);

        return Inertia::render('Branch/PropertyShow', [
            'property' => $property,
            'employees' => $employees,
        ]);
    }

    public function propertyUpdate(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'property_type_id' => 'nullable|exists:property_types,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:land,house,apartment,commercial',
            'status' => 'required|in:available,sold,reserved,blocked',
            'price' => 'required|numeric|min:0',
            'size' => 'nullable|numeric|min:0',
            'size_unit' => 'nullable|string|max:50',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'region' => 'required|string|max:255',
            'district' => 'nullable|string|max:255',
            'ward' => 'nullable|string|max:255',
            'plot_number' => 'nullable|string|max:255',
            'features' => 'nullable|json',
            'owner_name' => 'nullable|string|max:255',
            'owner_phone' => 'nullable|string|max:255',
            'ownership_status' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if (isset($validated['features']) && is_string($validated['features'])) {
            $validated['features'] = json_decode($validated['features'], true);
        }

        // Track status changes — auto-set sold fields
        if (($validated['status'] ?? null) === 'sold' && $property->status !== 'sold') {
            $validated['sold_at'] = now();
        }

        $property->update($validated);

        return redirect('/branch/properties')->with('flash.success', 'Property updated successfully.');
    }

    public function propertyDestroy($id)
    {
        $property = Property::findOrFail($id);
        $property->delete();
        return redirect('/branch/properties')->with('flash.success', 'Property deleted.');
    }

    // ─── Existing methods ───

    public function clients(Request $request)
    {
        $branchId = $this->branchId($request);
        $clients = Client::where('branch_id', $branchId)->latest()->paginate(15);
        return Inertia::render('Branch/Clients', ['clients' => $clients]);
    }

    public function contracts(Request $request)
    {
        $branchId = $this->branchId($request);
        $contracts = Contract::whereHas('property.project', fn($q) => $q->where('branch_id', $branchId))
            ->with('property', 'client', 'payments')
            ->latest()->paginate(15);
        return Inertia::render('Branch/Contracts', ['contracts' => $contracts]);
    }

    public function payments(Request $request)
    {
        $branchId = $this->branchId($request);
        $payments = ContractPayment::whereHas('contract.property.project', fn($q) => $q->where('branch_id', $branchId))
            ->with('contract.property', 'contract.client')
            ->latest()->paginate(15);
        return Inertia::render('Branch/Payments', ['payments' => $payments]);
    }

    public function leads(Request $request)
    {
        $branchId = $this->branchId($request);
        $leads = Lead::whereHas('assignedTo', fn($q) => $q->where('branch_id', $branchId))
            ->with('assignedTo')
            ->latest()->paginate(15);
        return Inertia::render('Branch/Leads', ['leads' => $leads]);
    }

    public function visits(Request $request)
    {
        $branchId = $this->branchId($request);
        $visits = SiteVisit::whereHas('property.project', fn($q) => $q->where('branch_id', $branchId))
            ->with('property', 'client')
            ->latest()->paginate(15);
        return Inertia::render('Branch/Visits', ['visits' => $visits]);
    }

    public function employees(Request $request)
    {
        $branchId = $this->branchId($request);
        $employees = Employee::where('branch_id', $branchId)->with('user')->latest()->paginate(15);
        return Inertia::render('Branch/Employees', ['employees' => $employees]);
    }

    public function attendance(Request $request)
    {
        $branchId = $this->branchId($request);
        $records = AttendanceRecord::whereHas('employee', fn($q) => $q->where('branch_id', $branchId))
            ->with('employee')->latest()->paginate(15);
        return Inertia::render('Branch/Attendance', ['records' => $records]);
    }

    public function leave(Request $request)
    {
        $branchId = $this->branchId($request);
        $leaves = LeaveRequest::whereHas('employee', fn($q) => $q->where('branch_id', $branchId))
            ->with('employee')->latest()->paginate(15);
        return Inertia::render('Branch/Leave', ['leaves' => $leaves]);
    }

    public function tickets(Request $request)
    {
        $branchId = $this->branchId($request);
        $tickets = SupportTicket::whereHas('client', fn($q) => $q->where('branch_id', $branchId))
            ->with('client')->latest()->paginate(15);
        return Inertia::render('Branch/Tickets', ['tickets' => $tickets]);
    }

    public function activity(Request $request)
    {
        $branchId = $this->branchId($request);
        $activities = Activity::whereHas('causer', fn($q) => $q->where('branch_id', $branchId))
            ->latest()->take(50)->get();
        return Inertia::render('Branch/Activity', ['activities' => $activities]);
    }

    // ─── Visit Routes (Events) ───

    public function visitRoutes(Request $request)
    {
        $branchId = $this->branchId($request);
        $routes = VisitRoute::whereHas('property.project', fn($q) => $q->where('branch_id', $branchId))
            ->with('property:id,name')
            ->latest()
            ->paginate(15);
        return Inertia::render('Branch/VisitRoutes', ['routes' => $routes]);
    }

    public function visitRouteCreate(Request $request)
    {
        $branchId = $this->branchId($request);
        $properties = Property::whereHas('project', fn($q) => $q->where('branch_id', $branchId))
            ->where('status', 'available')
            ->get(['id', 'name']);
        return Inertia::render('Branch/VisitRouteCreate', ['properties' => $properties]);
    }

    public function visitRouteStore(Request $request)
    {
        $branchId = $this->branchId($request);

        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'pickup_point' => 'required|string|max:255',
            'pickup_time' => 'required|date_format:H:i',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'scheduled_time' => 'required|date_format:H:i',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:scheduled,completed,cancelled',
        ]);

        $validated['branch_id'] = $branchId;
        $validated['booked_count'] = 0;
        VisitRoute::create($validated);

        return redirect('/branch/visit-routes')->with('flash.success', 'Visit route created successfully.');
    }

    public function visitRouteEdit(Request $request, $id)
    {
        $branchId = $this->branchId($request);
        $route = VisitRoute::findOrFail($id);
        $properties = Property::whereHas('project', fn($q) => $q->where('branch_id', $branchId))
            ->where('status', 'available')
            ->get(['id', 'name']);
        return Inertia::render('Branch/VisitRouteEdit', [
            'route' => $route,
            'properties' => $properties,
        ]);
    }

    public function visitRouteUpdate(Request $request, $id)
    {
        $route = VisitRoute::findOrFail($id);

        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'pickup_point' => 'required|string|max:255',
            'pickup_time' => 'required|date_format:H:i',
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'required|date_format:H:i',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:scheduled,completed,cancelled',
        ]);

        $validated['booked_count'] = min($route->booked_count, $validated['capacity']);

        $route->update($validated);

        return redirect('/branch/visit-routes')->with('flash.success', 'Visit route updated successfully.');
    }

    public function visitRouteDestroy($id)
    {
        $route = VisitRoute::findOrFail($id);
        $route->bookings()->delete();
        $route->delete();
        return redirect('/branch/visit-routes')->with('flash.success', 'Visit route deleted successfully.');
    }

    // ─── Property Documents ───

    public function documentUpload(Request $request, $propertyId)
    {
        $property = Property::findOrFail($propertyId);

        $validated = $request->validate([
            'document_type' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'notes' => 'nullable|string|max:1000',
        ]);

        $path = $request->file('file')->store('property-documents/' . $property->id, 'public');

        PropertyDocument::create([
            'property_id' => $property->id,
            'document_type' => $validated['document_type'],
            'name' => $validated['name'],
            'file_path' => $path,
            'notes' => $validated['notes'] ?? null,
            'uploaded_by' => auth()->id(),
        ]);

        $this->logActivity($property, 'document_uploaded', "Document {$validated['name']} uploaded");

        return back()->with('flash.success', 'Document uploaded successfully.');
    }

    public function documentDelete($id)
    {
        $doc = PropertyDocument::findOrFail($id);
        $property = $doc->property;
        Storage::disk('public')->delete($doc->file_path);
        $this->logActivity($property, 'document_deleted', "Document {$doc->name} deleted");
        $doc->delete();
        return back()->with('flash.success', 'Document deleted.');
    }

    // ─── Agent Assignments ───

    public function assignmentStore(Request $request, $propertyId)
    {
        $property = Property::findOrFail($propertyId);

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'role' => 'required|in:listing_agent,selling_agent,co_agent',
        ]);

        $assignment = PropertyAssignment::firstOrCreate(
            ['property_id' => $property->id, 'employee_id' => $validated['employee_id']],
            [
                'role' => $validated['role'],
                'assigned_by' => auth()->id(),
            ]
        );

        $emp = $assignment->employee()->withTrashed()->first();
        $this->logActivity($property, 'agent_assigned', "Agent {$emp?->first_name} {$emp?->last_name} assigned as {$validated['role']}");

        return back()->with('flash.success', 'Agent assigned successfully.');
    }

    public function assignmentDestroy($id)
    {
        $assignment = PropertyAssignment::with('property')->findOrFail($id);
        $property = $assignment->property;
        $this->logActivity($property, 'agent_unassigned', "Agent unassigned from property");
        $assignment->delete();
        return back()->with('flash.success', 'Agent unassigned.');
    }

    // ─── Offers ───

    public function offerRespond(Request $request, $id)
    {
        $offer = Offer::with('property', 'client')->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:accepted,rejected,countered',
            'counter_price' => 'nullable|numeric|min:0|required_if:status,countered',
            'agent_notes' => 'nullable|string|max:2000',
        ]);

        $data = [
            'status' => $validated['status'],
            'responded_by' => auth()->id(),
            'responded_at' => now(),
            'agent_notes' => $validated['agent_notes'] ?? null,
        ];

        if ($validated['status'] === 'countered') {
            $data['counter_price'] = $validated['counter_price'];
        }

        $offer->update($data);

        // Auto-workflow: accepted offer → property reserved → contract created
        if ($validated['status'] === 'accepted') {
            $property = $offer->property;
            $property->update(['status' => 'reserved']);

            $this->logActivity($property, 'offer_accepted', "Offer TSh {$offer->offered_price} accepted. Property reserved.");

            // Auto-create contract
            $contractPrice = $offer->counter_price ?? $offer->offered_price;
            $depositAmount = $contractPrice * 0.2;

            $contract = Contract::create([
                'contract_number' => 'CNT-' . strtoupper(uniqid()),
                'property_id' => $property->id,
                'client_id' => $offer->client_id,
                'total_amount' => $contractPrice,
                'deposit_amount' => $depositAmount,
                'status' => 'pending_approval',
                'created_by' => auth()->id(),
            ]);

            $this->logActivity($property, 'contract_created', "Contract {$contract->contract_number} auto-created from accepted offer");
        }

        if ($validated['status'] === 'rejected') {
            $this->logActivity($offer->property, 'offer_rejected', "Offer TSh {$offer->offered_price} rejected");
        }

        return back()->with('flash.success', 'Offer ' . $validated['status'] . ' successfully.');
    }

    // ─── Project Assignments ───

    public function projectAssignmentStore(Request $request, $projectId)
    {
        $project = Project::findOrFail($projectId);

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'role' => 'required|in:project_manager,project_agent,sales_agent',
        ]);

        ProjectAssignment::firstOrCreate(
            ['project_id' => $project->id, 'employee_id' => $validated['employee_id']],
            ['role' => $validated['role'], 'assigned_by' => auth()->id()]
        );

        return back()->with('flash.success', 'Agent assigned to project.');
    }

    public function projectAssignmentDestroy($id)
    {
        $assignment = ProjectAssignment::findOrFail($id);
        $assignment->delete();
        return back()->with('flash.success', 'Agent removed from project.');
    }

    // ─── Boundary ───

    public function boundaryUpdate(Request $request, $propertyId)
    {
        $property = Property::findOrFail($propertyId);

        $validated = $request->validate([
            'boundary_coordinates' => 'nullable',
        ]);

        $coords = $validated['boundary_coordinates'];
        if (is_string($coords)) {
            $coords = json_decode($coords, true);
        }

        $property->update([
            'boundary_coordinates' => $coords ?: null,
        ]);

        return back()->with('flash.success', 'Boundary saved successfully.');
    }
}
