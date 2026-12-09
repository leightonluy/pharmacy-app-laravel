<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = ['name', 'generic_name', 'dosage', 'form', 'description', 'price', 'is_prescription'];

    public function batches()
    {
        return $this->hasMany(Batch::class);
    }
    

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getAvailableStock()
    {
        return $this->batches()->sum('quantity');
    }  

    public function getTotalStockValue()
    {
        return $this->batches()->sum(function ($batch) {
            return $batch->quantity * $this->price;
        });
    }
}

