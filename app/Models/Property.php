<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use SoftDeletes, HasBranchScope;

    protected $branchScopeStrategy = 'project';

    protected $fillable = [
        'property_id', 'plot_number', 'project_id', 'property_type_id', 'name', 'description',
        'region', 'district', 'ward', 'street', 'latitude', 'longitude', 'boundary_coordinates',
        'category', 'status', 'price', 'price_per_sqm', 'is_gift', 'price_unit', 'size', 'size_unit',
        'bedrooms', 'bathrooms', 'features', 'owner_name', 'owner_phone', 'owner_email',
        'ownership_status', 'listed_by', 'is_featured', 'featured_image', 'video_url',
        'sold_at', 'sold_price', 'sold_to_client_id',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'json',
            'boundary_coordinates' => 'json',
            'is_featured' => 'boolean',
            'price' => 'decimal:2',
            'price_per_sqm' => 'decimal:2',
            'is_gift' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'sold_at' => 'datetime',
            'sold_price' => 'decimal:2',
        ];
    }

    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function propertyType(): BelongsTo { return $this->belongsTo(PropertyType::class); }
    public function images(): HasMany { return $this->hasMany(PropertyImage::class); }
    public function primaryImage(): HasOne { return $this->hasOne(PropertyImage::class)->where('is_primary', true); }
    public function boundary(): HasOne { return $this->hasOne(PropertyBoundary::class); }
    public function contracts(): HasMany { return $this->hasMany(Contract::class); }
    public function contractPivots(): BelongsToMany { return $this->belongsToMany(Contract::class, 'contract_property')->withPivot(['area_sqm', 'price_per_sqm', 'subtotal', 'is_gift']); }
    public function reservations(): HasMany { return $this->hasMany(Reservation::class); }
    public function siteVisits(): HasMany { return $this->hasMany(SiteVisit::class); }
    public function listedBy(): BelongsTo { return $this->belongsTo(User::class, 'listed_by'); }
    public function documents(): HasMany { return $this->morphMany(Document::class, 'documentable'); }
    public function savedBy(): HasMany { return $this->hasMany(SavedProperty::class); }
    public function visitRoutes(): HasMany { return $this->hasMany(VisitRoute::class); }
    public function propertyDocuments(): HasMany { return $this->hasMany(PropertyDocument::class); }
    public function assignments(): HasMany { return $this->hasMany(PropertyAssignment::class); }
    public function offers(): HasMany { return $this->hasMany(Offer::class); }
    public function priceHistory(): HasMany { return $this->hasMany(PropertyPriceHistory::class); }
    public function soldToClient(): BelongsTo { return $this->belongsTo(Client::class, 'sold_to_client_id'); }
    public function agents(): HasMany { return $this->hasMany(PropertyAssignment::class)->with('employee'); }
    public function activityLogs(): HasMany { return $this->hasMany(PropertyActivityLog::class)->latest(); }

    public function scopeAvailable($q) { return $q->where('status', 'available'); }
    public function scopeByRegion($q, $r) { return $q->where('region', $r); }

    protected static function booted()
    {
        static::created(function ($property) {
            PropertyActivityLog::create([
                'property_id' => $property->id,
                'action' => 'created',
                'description' => "Property {$property->name} ({$property->property_id}) created",
                'user_id' => auth()->id(),
            ]);
        });

        static::updated(function ($property) {
            $changes = [];

            if ($property->isDirty('name')) $changes[] = 'name';
            if ($property->isDirty('status')) {
                $old = $property->getOriginal('status');
                $changes[] = "status: {$old} → {$property->status}";
            }
            if ($property->isDirty('price')) {
                $old = $property->getOriginal('price');
                $changes[] = 'price';
                PropertyPriceHistory::create([
                    'property_id' => $property->id,
                    'old_price' => $old,
                    'new_price' => $property->price,
                    'changed_by' => auth()->id(),
                    'created_at' => now(),
                ]);
            }
            if ($property->isDirty('category')) $changes[] = 'category';
            if ($property->isDirty('region')) $changes[] = 'region';
            if ($property->isDirty('size')) $changes[] = 'size';
            if ($property->isDirty('plot_number')) $changes[] = 'plot_number';
            if ($property->isDirty('latitude') || $property->isDirty('longitude')) $changes[] = 'coordinates';

            if ($changes) {
                PropertyActivityLog::create([
                    'property_id' => $property->id,
                    'action' => 'updated',
                    'description' => 'Updated: ' . implode(', ', $changes),
                    'old_values' => json_encode($property->getOriginal()),
                    'new_values' => json_encode($property->getChanges()),
                    'user_id' => auth()->id(),
                ]);
            }
        });

        static::deleted(function ($property) {
            PropertyActivityLog::create([
                'property_id' => $property->id,
                'action' => 'deleted',
                'description' => "Property {$property->name} ({$property->property_id}) deleted",
                'user_id' => auth()->id(),
            ]);
        });
    }
}
