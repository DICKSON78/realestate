<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\NumberGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(private NumberGeneratorService $numbers) {}

    public function index(Request $request): JsonResponse
    {
        $q = Reservation::with('client', 'property');
        if ($request->status) $q->where('status', $request->status);
        if ($request->client_id) $q->where('client_id', $request->client_id);
        return response()->json($q->latest()->paginate($request->per_page ?? 20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id', 'client_id' => 'required|exists:clients,id',
            'reservation_fee' => 'nullable|numeric|min:0', 'notes' => 'nullable|string',
        ]);
        $data['reservation_number'] = $this->numbers->reservationNumber();
        $data['expires_at'] = now()->addDays(7);
        $reservation = Reservation::create($data);
        $reservation->property()->update(['status' => 'reserved']);
        return response()->json($reservation->load('client', 'property'), 201);
    }

    public function show(Reservation $reservation): JsonResponse
    {
        return response()->json($reservation->load('client', 'property'));
    }

    public function confirm(Reservation $reservation): JsonResponse
    {
        $reservation->update(['status' => 'confirmed', 'confirmed_at' => now(), 'processed_by' => auth()->id()]);
        return response()->json($reservation);
    }

    public function cancel(Reservation $reservation): JsonResponse
    {
        $reservation->update(['status' => 'cancelled']);
        $reservation->property()->update(['status' => 'available']);
        return response()->json($reservation);
    }
}
