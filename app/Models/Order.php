<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'total_price', 'status', 'prescription_file', 'verified_by', 'rejection_reason'];
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function getTotalAmount()
    {
        return $this->orderItems()->sum(function ($item) {
            return $item->quantity * $item->price;
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

}
