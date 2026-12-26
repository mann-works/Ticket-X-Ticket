<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionTicket extends Model
{
    protected $fillable = [
        'ticket_code',
        'name',
        'description',
        'price',
        'quantity',
        'transaction_id',
        'ticket_id',
        'status',
    ];
    protected $with = ['ticket', 'transaction'];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }


    // Each transaction item belongs to one product

    public function ticket()

    {
        return $this->belongsTo(Ticket::class);
    }
}
