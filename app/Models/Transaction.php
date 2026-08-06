<?php

namespace App\Models;

use App\Enums\TransactionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'price',
        'status',
        'snap_token',
    ];
    protected $with = ['tickets', 'events'];

    protected function casts(): array
    {
        return [
            'status' => TransactionStatus::class,
        ];
    }
    public function tickets()
    {
        return $this->belongsToMany(Ticket::class, 'transaction_tickets')
            ->withPivot('quantity', 'price', 'ticket_code', 'status')
            ->withTimestamps();
    }
    public function events()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}
