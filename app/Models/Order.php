<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'invoice_code',
        'user_id',
        'customer_name',
        'payment_method',
        'total_amount',
        'cash_received',
        'change_amount',
        'status',
    ];

    // Kasir atau owner yang mencatat order
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    } 
}
