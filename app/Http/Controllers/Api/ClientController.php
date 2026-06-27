<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = Client::query();
        if ($s = $request->search) $q->where(function($q) use ($s) { $q->where('first_name', 'like', "%{$s}%")->orWhere('last_name', 'like', "%{$s}%")->orWhere('phone', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"); });
        if ($request->status) $q->where('status', $request->status);
        return response()->json($q->latest()->paginate($request->per_page ?? 20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255', 'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:clients,email', 'phone' => 'required|string|unique:clients,phone',
            'nida_number' => 'nullable|string', 'passport_number' => 'nullable|string',
            'address' => 'nullable|string', 'city' => 'nullable|string', 'region' => 'nullable|string',
        ]);
        return response()->json(Client::create($data), 201);
    }

    public function show(Client $client): JsonResponse
    {
        return response()->json($client->load(['contracts.property', 'reservations.property', 'siteVisits.property', 'tickets']));
    }

    public function update(Request $request, Client $client): JsonResponse
    {
        $data = $request->validate([
            'first_name' => 'sometimes|string|max:255', 'last_name' => 'sometimes|string|max:255',
            'email' => 'nullable|email|unique:clients,email,' . $client->id,
            'phone' => 'sometimes|string|unique:clients,phone,' . $client->id,
            'nida_number' => 'nullable|string', 'passport_number' => 'nullable|string',
            'address' => 'nullable|string', 'city' => 'nullable|string', 'region' => 'nullable|string',
            'status' => 'nullable|in:active,inactive,suspended',
        ]);
        $client->update($data);
        return response()->json($client);
    }
}
