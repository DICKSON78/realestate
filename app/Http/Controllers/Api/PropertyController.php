<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\PropertyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function __construct(private PropertyService $propertyService) {}

    public function index(Request $request): JsonResponse
    {
        $properties = $this->propertyService->search($request->all());
        return response()->json($properties);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255', 'plot_number' => 'nullable|string',
            'project_id' => 'nullable|exists:projects,id', 'property_type_id' => 'nullable|exists:property_types,id',
            'description' => 'nullable|string', 'region' => 'required|string', 'district' => 'required|string',
            'ward' => 'nullable|string', 'street' => 'nullable|string',
            'latitude' => 'nullable|numeric', 'longitude' => 'nullable|numeric',
            'category' => 'required|in:land,house,apartment,commercial,other',
            'price' => 'required|numeric|min:0', 'price_unit' => 'nullable|in:sale,rent,lease',
            'size' => 'nullable|numeric', 'size_unit' => 'nullable|string',
            'bedrooms' => 'nullable|integer', 'bathrooms' => 'nullable|integer',
            'features' => 'nullable|array', 'ownership_status' => 'nullable|in:freehold,leasehold,customary,government',
            'owner_name' => 'nullable|string', 'owner_phone' => 'nullable|string', 'owner_email' => 'nullable|email',
        ]);

        return response()->json($this->propertyService->create($data), 201);
    }

    public function show(Property $property): JsonResponse
    {
        return response()->json($property->load(['project', 'propertyType', 'images', 'boundary', 'listedBy']));
    }

    public function update(Request $request, Property $property): JsonResponse
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255', 'plot_number' => 'nullable|string',
            'project_id' => 'nullable|exists:projects,id', 'description' => 'nullable|string',
            'region' => 'sometimes|string', 'district' => 'sometimes|string',
            'ward' => 'nullable|string', 'latitude' => 'nullable|numeric', 'longitude' => 'nullable|numeric',
            'category' => 'sometimes|in:land,house,apartment,commercial,other',
            'status' => 'nullable|in:available,reserved,sold,blocked,under_verification',
            'price' => 'sometimes|numeric|min:0', 'size' => 'nullable|numeric',
            'bedrooms' => 'nullable|integer', 'bathrooms' => 'nullable|integer',
            'features' => 'nullable|array', 'ownership_status' => 'nullable|in:freehold,leasehold,customary,government',
        ]);

        return response()->json($this->propertyService->update($property, $data));
    }

    public function available(): JsonResponse
    {
        return response()->json($this->propertyService->getAvailableProperties());
    }

    public function mapData(): JsonResponse
    {
        $properties = Property::with('boundary', 'project')
            ->select('id', 'property_id', 'name', 'latitude', 'longitude', 'status', 'price', 'region', 'district')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        return response()->json($properties);
    }
}
