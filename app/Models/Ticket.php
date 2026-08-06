<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ticket extends Model
{
    protected $fillable = [
        'name',
        'price',
        'quantity',
        'description',
        'user_id',
        'event_id',
    ];
    public function events(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
