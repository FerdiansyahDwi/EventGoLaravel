<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'event_id', 'buyer_name', 'buyer_email', 
        'quantity', 'total_price', 'status'
    ];

    // Relasi: Satu Order milik Satu Event
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }
}