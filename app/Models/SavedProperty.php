<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavedProperty extends Model
{
    protected $fillable = ['client_id', 'property_id'];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
}
