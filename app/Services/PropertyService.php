<?php

namespace App\Services;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Support\Str;

class PropertyService
{
    public function __construct(
        private NumberGeneratorService $numbers,
        private AuditService $audit,
        private ActivityService $activity
    ) {}

    public function create(array $data): Property
    {
        $data['property_id'] = $this->numbers->propertyId();
        $data['listed_by'] = auth()->id();

        $property = Property::create($data);

        if (request()->hasFile('featured_image')) {
            $property->update([
                'featured_image' => request()->file('featured_image')->store('properties/featured', 'public')
            ]);
        }

        if (request()->hasFile('images')) {
            foreach (request()->file('images') as $i => $image) {
                PropertyImage::create([
                    'property_id' => $property->id,
                    'path' => $image->store('properties/images', 'public'),
                    'is_primary' => $i === 0,
                    'sort_order' => $i,
                ]);
            }
        }

        $this->audit->log('property_created', $property);
        $this->activity->log("Property {$property->name} ({$property->property_id}) created", $property);

        return $property;
    }

    public function update(Property $property, array $data): Property
    {
        $original = $property->toArray();
        $property->update($data);
        $this->audit->logChanges($property, 'property_updated', $original, $data);
        $this->activity->log("Property {$property->name} updated", $property);
        return $property;
    }

    public function markAsSold(Property $property): Property
    {
        $property->update(['status' => 'sold']);
        $this->activity->log("Property {$property->name} marked as sold", $property);
        return $property;
    }

    public function getAvailableProperties()
    {
        return Property::with('project', 'primaryImage')
            ->available()
            ->latest()
            ->paginate(20);
    }

    public function search(array $filters)
    {
        $q = Property::with('project', 'primaryImage');

        if ($filters['region'] ?? false) $q->where('region', $filters['region']);
        if ($filters['district'] ?? false) $q->where('district', $filters['district']);
        if ($filters['project_id'] ?? false) $q->where('project_id', $filters['project_id']);
        if ($filters['min_price'] ?? false) $q->where('price', '>=', $filters['min_price']);
        if ($filters['max_price'] ?? false) $q->where('price', '<=', $filters['max_price']);
        if ($filters['status'] ?? false) $q->where('status', $filters['status']);
        if ($filters['category'] ?? false) $q->where('category', $filters['category']);
        if ($filters['search'] ?? false) {
            $s = $filters['search'];
            $q->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('plot_number', 'like', "%{$s}%")
                  ->orWhere('property_id', 'like', "%{$s}%");
            });
        }

        return $q->latest()->paginate(20);
    }
}
