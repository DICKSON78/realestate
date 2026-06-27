<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    protected $fillable = [
        'property_id', 'name', 'email', 'phone', 'message',
        'client_id', 'status', 'admin_notes',
    ];

    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
}
