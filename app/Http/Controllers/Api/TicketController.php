<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\TicketReply;
use App\Services\NumberGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(private NumberGeneratorService $numbers) {}

    public function index(Request $request): JsonResponse
    {
        $q = SupportTicket::with('client', 'assignedTo');
        if ($request->status) $q->where('status', $request->status);
        if ($request->priority) $q->where('priority', $request->priority);
        if ($request->client_id) $q->where('client_id', $request->client_id);
        return response()->json($q->latest()->paginate($request->per_page ?? 20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id', 'subject' => 'required|string|max:255',
            'description' => 'required|string', 'priority' => 'nullable|in:low,medium,high,urgent',
        ]);
        $data['ticket_number'] = $this->numbers->ticketNumber();
        return response()->json(SupportTicket::create($data), 201);
    }

    public function show(SupportTicket $ticket): JsonResponse
    {
        return response()->json($ticket->load(['client', 'assignedTo', 'replies.user']));
    }

    public function reply(Request $request, SupportTicket $ticket): JsonResponse
    {
        $data = $request->validate(['message' => 'required|string', 'attachments' => 'nullable|array']);
        $reply = TicketReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $data['message'],
            'attachments' => $data['attachments'] ?? null,
        ]);
        if ($ticket->status === 'open') $ticket->update(['status' => 'in_progress']);
        return response()->json($reply->load('user'), 201);
    }

    public function assign(Request $request, SupportTicket $ticket): JsonResponse
    {
        $data = $request->validate(['assigned_to' => 'required|exists:users,id']);
        $ticket->update(['assigned_to' => $data['assigned_to'], 'status' => 'in_progress']);
        return response()->json($ticket);
    }

    public function resolve(SupportTicket $ticket): JsonResponse
    {
        $ticket->update(['status' => 'resolved', 'resolved_at' => now()]);
        return response()->json($ticket);
    }

    public function close(SupportTicket $ticket): JsonResponse
    {
        $ticket->update(['status' => 'closed']);
        return response()->json($ticket);
    }
}
